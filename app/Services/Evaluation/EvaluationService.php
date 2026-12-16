<?php

namespace App\Services\Evaluation;

use App\Models\Evaluation\Campagne;
use App\Models\Evaluation\EvaluationObjectif;
use App\Models\Evaluation\Fiche;
use App\Models\Evaluation\Historique;
use App\Models\User;
use App\Notifications\Evaluation\AutoevaluationSoumise;
use App\Notifications\Evaluation\EvaluationN1Soumise;
use App\Notifications\Evaluation\EvaluationOuverte;
use App\Services\NotificationService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Évaluation de fin d'année (lot 3) : ouverture, autoévaluation, évaluation N+1.
 * Règles : RG-07 (notes 1 à 4 du barème, commentaire obligatoire), RG-08 (l'autoévaluation
 * n'entre pas dans le calcul : elle est seulement conservée), RG-16 (journal de chaque changement).
 */
class EvaluationService
{
    public const DISQUE = 'local';

    public function __construct(private NotificationService $notifications)
    {
    }

    // ------------------------------------------------------------------
    //  Ouverture de l'évaluation (étape 5 du workflow)
    // ------------------------------------------------------------------

    /** Passe les fiches aux objectifs validés en autoévaluation. Renvoie le nombre de fiches ouvertes. */
    public function ouvrirEvaluation(Campagne $campagne, ?User $par = null): int
    {
        if ($campagne->statut !== Campagne::OUVERTE) {
            throw ValidationException::withMessages(['campagne' => "La campagne n'est pas ouverte."]);
        }

        $fiches = $campagne->fiches()->where('statut', Fiche::OBJ_VALIDES)->with('agent')->get();

        DB::transaction(function () use ($fiches, $par) {
            foreach ($fiches as $fiche) {
                $fiche->update(['statut' => Fiche::AUTOEVAL_EN_COURS, 'autoeval_ouverte_le' => now()]);
                Historique::noter($fiche->id, 'fiche', $fiche->id, 'statut', Fiche::OBJ_VALIDES, Fiche::AUTOEVAL_EN_COURS, $par?->id, "Ouverture de l'évaluation");
            }
        });

        if ($fiches->isNotEmpty()) {
            $this->notifications->envoyer($fiches->pluck('agent')->filter(), new EvaluationOuverte($campagne));
        }

        return $fiches->count();
    }

    // ------------------------------------------------------------------
    //  Autoévaluation (étape 6)
    // ------------------------------------------------------------------

    /** @param array<int, array{note?: mixed, commentaire?: mixed}> $saisie indexé par id d'objectif */
    public function enregistrerAutoevaluation(Fiche $fiche, array $saisie, User $par, bool $soumettre): Fiche
    {
        $this->exigerStatut($fiche, Fiche::AUTOEVAL_EN_COURS);
        $this->enregistrerNotes($fiche, $saisie, 'note_auto', 'commentaire_auto', $par);

        if ($soumettre) {
            $this->exigerComplet($fiche, 'note_auto', 'commentaire_auto', 'Votre autoévaluation');
            $this->changerStatut($fiche, Fiche::AUTOEVAL_SOUMISE, $par, ['autoeval_soumise_le' => now()]);
            $fiche->loadMissing('evaluateur', 'campagne');

            if ($fiche->evaluateur) {
                $this->notifications->envoyer($fiche->evaluateur, new AutoevaluationSoumise($fiche), [$par->id]);
            } else {
                $this->notifications->envoyer($this->notifications->destinatairesRh(), new AutoevaluationSoumise($fiche, sansEvaluateur: true), [$par->id]);
            }
        }

        return $fiche;
    }

    // ------------------------------------------------------------------
    //  Évaluation N+1 (étape 7)
    // ------------------------------------------------------------------

    /**
     * @param array<int, array{note?: mixed, commentaire?: mixed}> $saisie
     * @param array<int, UploadedFile> $pieces pièces jointes par id d'objectif (reporting DAICIC)
     */
    public function enregistrerEvaluationN1(Fiche $fiche, array $saisie, ?string $plan, array $pieces, User $par, bool $soumettre): Fiche
    {
        $this->exigerStatut($fiche, Fiche::AUTOEVAL_SOUMISE);
        $this->enregistrerNotes($fiche, $saisie, 'note_n1', 'commentaire_n1', $par);
        $this->enregistrerPieces($fiche, $pieces, $par);

        $plan = filled($plan) ? trim($plan) : null;
        if ($plan !== $fiche->plan_developpement) {
            Historique::noter($fiche->id, 'fiche', $fiche->id, 'plan_developpement', $fiche->plan_developpement, $plan, $par->id);
            $fiche->update(['plan_developpement' => $plan]);
        }

        if ($soumettre) {
            $this->exigerComplet($fiche, 'note_n1', 'commentaire_n1', "L'évaluation");
            $sansPiece = $fiche->objectifs()->where('impose', true)
                ->whereDoesntHave('evaluation', fn ($q) => $q->whereNotNull('piece_jointe'))->pluck('code');
            if ($sansPiece->isNotEmpty()) {
                throw ValidationException::withMessages(['pieces' => "Joignez le reporting du contrôleur permanent (DAICIC) pour l'objectif imposé : " . $sansPiece->implode(', ') . '.']);
            }

            $this->changerStatut($fiche, Fiche::EVAL_N1_SOUMISE, $par, [
                'eval_n1_soumise_le' => now(),
                'eval_n1_par'        => $par->id,
                'date_evaluation'    => today(),
            ]);
            $fiche->loadMissing('campagne');
            $this->notifications->envoyer($this->notifications->destinatairesRh(), new EvaluationN1Soumise($fiche), [$par->id]);
        }

        return $fiche;
    }

    public function cheminPiece(EvaluationObjectif $evaluation): ?string
    {
        return $evaluation->piece_jointe && Storage::disk(self::DISQUE)->exists($evaluation->piece_jointe) ? $evaluation->piece_jointe : null;
    }

    // ------------------------------------------------------------------
    //  Mécanique commune
    // ------------------------------------------------------------------

    private function enregistrerNotes(Fiche $fiche, array $saisie, string $champNote, string $champCommentaire, User $par): void
    {
        $notes = $fiche->bareme()->keys()->map(fn ($n) => (int) $n)->all();
        $objectifs = $fiche->objectifs()->with('evaluation')->get()->keyBy('id');

        $erreurs = [];
        foreach ($saisie as $id => $ligne) {
            $objectif = $objectifs[(int) $id] ?? null;
            if (! $objectif) {
                continue;
            }
            $note = $ligne['note'] ?? null;
            if (filled($note) && ! in_array((int) $note, $notes, true)) {
                $erreurs["evaluations.$id.note"] = "{$objectif->code} : la note doit être un entier de " . min($notes) . ' à ' . max($notes) . ' (RG-07).';
            }
            if (mb_strlen((string) ($ligne['commentaire'] ?? '')) > 2000) {
                $erreurs["evaluations.$id.commentaire"] = "{$objectif->code} : commentaire limité à 2 000 caractères.";
            }
        }
        if ($erreurs) {
            throw ValidationException::withMessages($erreurs);
        }

        DB::transaction(function () use ($fiche, $saisie, $objectifs, $champNote, $champCommentaire, $par) {
            foreach ($saisie as $id => $ligne) {
                $objectif = $objectifs[(int) $id] ?? null;
                if (! $objectif) {
                    continue;
                }
                $evaluation = $objectif->evaluation ?? new EvaluationObjectif(['objectif_id' => $objectif->id]);
                $nouvelles = [
                    $champNote        => filled($ligne['note'] ?? null) ? (int) $ligne['note'] : null,
                    $champCommentaire => filled($ligne['commentaire'] ?? null) ? trim($ligne['commentaire']) : null,
                ];
                foreach ($nouvelles as $champ => $valeur) {
                    $avant = $evaluation->{$champ};
                    if ((string) $avant !== (string) $valeur) {
                        Historique::noter($fiche->id, 'evaluation', $objectif->id, $champ, $avant, $valeur, $par->id, $objectif->code);
                    }
                }
                $evaluation->fill($nouvelles)->save();
            }
        });
    }

    private function enregistrerPieces(Fiche $fiche, array $pieces, User $par): void
    {
        $imposes = $fiche->objectifs()->where('impose', true)->with('evaluation')->get()->keyBy('id');

        foreach ($pieces as $id => $fichier) {
            $objectif = $imposes[(int) $id] ?? null;
            if (! $objectif || ! $fichier instanceof UploadedFile) {
                continue;
            }
            validator(['fichier' => $fichier], ['fichier' => ['file', 'max:10240', 'mimes:pdf,doc,docx,xls,xlsx,csv,png,jpg,jpeg']], [], ['fichier' => 'reporting DAICIC'])->validate();

            $evaluation = $objectif->evaluation ?? new EvaluationObjectif(['objectif_id' => $objectif->id]);
            $ancien = $evaluation->piece_jointe_nom;
            $chemin = $fichier->store("evaluations/{$fiche->campagne_id}/{$fiche->id}", self::DISQUE);
            if ($evaluation->piece_jointe) {
                Storage::disk(self::DISQUE)->delete($evaluation->piece_jointe);
            }
            $evaluation->fill(['piece_jointe' => $chemin, 'piece_jointe_nom' => $fichier->getClientOriginalName()])->save();
            Historique::noter($fiche->id, 'evaluation', $objectif->id, 'piece_jointe', $ancien, $evaluation->piece_jointe_nom, $par->id, $objectif->code);
        }
    }

    /** RG-07 : chaque objectif a une note et un commentaire. */
    private function exigerComplet(Fiche $fiche, string $champNote, string $champCommentaire, string $quoi): void
    {
        $manquants = $fiche->objectifs()->with('evaluation')->get()
            ->filter(fn ($o) => ! $o->evaluation || $o->evaluation->{$champNote} === null || blank($o->evaluation->{$champCommentaire}))
            ->pluck('code');

        if ($manquants->isNotEmpty()) {
            throw ValidationException::withMessages(['evaluations' => "{$quoi} ne peut pas être soumise : note et commentaire obligatoires pour chaque objectif (RG-07). Manquant : " . $manquants->implode(', ') . '.']);
        }
    }

    private function exigerStatut(Fiche $fiche, string $statut): void
    {
        if ($fiche->statut !== $statut || $fiche->campagne->statut !== Campagne::OUVERTE) {
            throw ValidationException::withMessages(['fiche' => "Cette action n'est pas possible dans l'état actuel de la fiche ({$fiche->libelle_statut})."]);
        }
    }

    private function changerStatut(Fiche $fiche, string $statut, User $par, array $autres = []): void
    {
        DB::transaction(function () use ($fiche, $statut, $par, $autres) {
            $avant = $fiche->statut;
            $fiche->update(['statut' => $statut] + $autres);
            Historique::noter($fiche->id, 'fiche', $fiche->id, 'statut', $avant, $statut, $par->id);
        });
    }
}
