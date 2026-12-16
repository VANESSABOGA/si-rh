<?php

namespace App\Services\Evaluation;

use App\Models\Agent;
use App\Models\Evaluation\Campagne;
use App\Models\Evaluation\Fiche;
use App\Models\Evaluation\Historique;
use App\Models\Evaluation\Objectif;
use App\Models\User;
use App\Notifications\Evaluation\ObjectifsAFixer;
use App\Notifications\Evaluation\ObjectifsRenvoyes;
use App\Notifications\Evaluation\ObjectifsSoumis;
use App\Notifications\Evaluation\ObjectifsValides;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Fixation des objectifs (lot 2) : création des fiches, saisie, soumission, validation.
 * Règles : RG-04 (une fiche par collaborateur), RG-05 (1 à 3 objectifs par sous-dimension),
 * RG-06 (champs SMART, échéance dans l'exercice), RG-16 (journal), RG-18 (verrouillage), RG-20 (objectif imposé).
 */
class FicheService
{
    /** Contrats pris en compte pour la campagne (proposition par défaut, question DRT n° 8). */
    public const TYPES_CONTRAT = ['CDI', 'CDD'];

    public function __construct(private NotificationService $notifications)
    {
    }

    // ------------------------------------------------------------------
    //  Création des fiches
    // ------------------------------------------------------------------

    /** Agents actifs, sous CDI ou CDD en cours, avec une affectation active. */
    public function population(): Collection
    {
        return Agent::query()
            ->where('statut', 'actif')
            ->whereHas('contrats', fn ($q) => $q->where('statut', 'actif')->whereIn('type_contrat', self::TYPES_CONTRAT))
            ->whereHas('affectations', fn ($q) => $q->where('statut', 'actif'))
            ->with(['affectationActuelle.poste', 'affectationActuelle.direction', 'affectationActuelle.rangHierarchique'])
            ->orderBy('nom')
            ->get();
    }

    /**
     * Crée les fiches manquantes de la campagne (à l'ouverture, puis pour les arrivées en cours d'année).
     * Ne touche jamais une fiche existante (RG-04).
     *
     * @return array{creees: int, existantes: int, fiches: Collection}
     */
    public function genererFiches(Campagne $campagne, ?User $par = null, bool $notifier = true): array
    {
        $existantes = $campagne->fiches()->pluck('agent_id')->map(fn ($id) => (int) $id)->all();
        $creees = collect();

        DB::transaction(function () use ($campagne, $par, $existantes, $creees) {
            foreach ($this->population() as $agent) {
                if (in_array((int) $agent->id, $existantes, true)) {
                    continue;
                }
                $creees->push($this->creerFiche($campagne, $agent, $par));
            }
        });

        if ($notifier && $creees->isNotEmpty()) {
            $this->notifications->envoyer(
                $creees->map(fn (Fiche $f) => $f->agent)->filter(),
                new ObjectifsAFixer($campagne)
            );
        }

        return ['creees' => $creees->count(), 'existantes' => count($existantes), 'fiches' => $creees];
    }

    private function creerFiche(Campagne $campagne, Agent $agent, ?User $par): Fiche
    {
        $aff = $agent->affectationActuelle;
        $superieur = $aff?->superieur_id && (int) $aff->superieur_id !== (int) $agent->id ? (int) $aff->superieur_id : null;

        $fiche = Fiche::create([
            'campagne_id'       => $campagne->id,
            'agent_id'          => $agent->id,
            'evaluateur_id'     => $superieur,
            'matricule'         => $agent->matricule,
            'nom_complet'       => trim("{$agent->prenom} {$agent->nom}"),
            'poste'             => $aff?->poste?->libelle ?? $aff?->poste?->nom,
            'direction'         => $aff?->direction?->libelle,
            'categorie_poste'   => $aff?->rangHierarchique?->code,
            'categorie_libelle' => $aff?->rangHierarchique?->libelle,
            'statut'            => Fiche::OBJ_BROUILLON,
        ]);
        $fiche->setRelation('campagne', $campagne);
        $fiche->setRelation('agent', $agent);

        Historique::noter($fiche->id, 'fiche', $fiche->id, 'statut', null, Fiche::OBJ_BROUILLON, $par?->id, 'Création de la fiche à l\'ouverture de la campagne');
        $this->creerObjectifsImposes($fiche, $par);

        return $fiche;
    }

    /** RG-20 : objectifs imposés de la copie figée, selon la catégorie de poste figée sur la fiche. */
    public function creerObjectifsImposes(Fiche $fiche, ?User $par = null): int
    {
        $n = 0;
        foreach ($fiche->campagne->referentiel['objectifs_imposes'] ?? [] as $o) {
            if (! $fiche->categorie_poste || ! in_array($fiche->categorie_poste, $o['populations'] ?? [], true)) {
                continue;
            }
            if ($fiche->objectifs()->where('objectif_impose_code', $o['code'])->exists()) {
                continue;
            }

            $objectif = $fiche->objectifs()->create([
                'code'                 => $o['code'],
                'sous_dimension_code'  => $o['sous_dimension_code'],
                'axe_strategique_code' => $o['axe_strategique_code'],
                'impose'               => true,
                'objectif_impose_code' => $o['code'],
                'libelle'              => $o['libelle'],
                'indicateur'           => $o['indicateur'],
                'cible'                => $o['cible'],
                'echeance'             => $this->echeanceImposee($o['echeance'] ?? '31/12', $fiche->campagne->exercice),
                'cree_par'             => $par?->id,
            ]);
            Historique::noter($fiche->id, 'objectif', $objectif->id, 'creation', null, $objectif->resume(), $par?->id, 'Objectif imposé d\'office (RG-20)');
            $n++;
        }

        return $n;
    }

    private function echeanceImposee(string $jjmm, int $exercice): Carbon
    {
        [$j, $m] = array_map('intval', explode('/', $jjmm) + [1 => 12]);

        return Carbon::create($exercice, $m ?: 12, $j ?: 31);
    }

    // ------------------------------------------------------------------
    //  Saisie des objectifs
    // ------------------------------------------------------------------

    public function enregistrerObjectif(Fiche $fiche, array $donnees, User $par, ?Objectif $objectif = null): Objectif
    {
        if ($objectif?->impose) {
            throw ValidationException::withMessages(['objectif' => "Cet objectif est imposé d'office : il ne peut pas être modifié (RG-20)."]);
        }

        $this->verifierDonnees($fiche, $donnees);

        // RG-05 : pas plus de P_NB_OBJ_MAX objectifs dans la sous-dimension
        $max = (int) $fiche->parametre('P_NB_OBJ_MAX', 3);
        $dans = $fiche->objectifs()->where('sous_dimension_code', $donnees['sous_dimension_code'])
            ->when($objectif, fn ($q) => $q->where('id', '!=', $objectif->id))->count();
        if ($dans >= $max) {
            throw ValidationException::withMessages(['sous_dimension_code' => "La sous-dimension {$donnees['sous_dimension_code']} a déjà {$max} objectifs, le maximum autorisé (RG-05)."]);
        }

        $valeurs = [
            'sous_dimension_code'  => $donnees['sous_dimension_code'],
            'axe_strategique_code' => $donnees['axe_strategique_code'],
            'libelle'              => trim($donnees['libelle']),
            'indicateur'           => trim($donnees['indicateur']),
            'cible'                => trim($donnees['cible']),
            'echeance'             => $donnees['echeance'],
            'modifie_par'          => $par->id,
        ];

        return DB::transaction(function () use ($fiche, $objectif, $valeurs, $par) {
            if ($objectif) {
                $avant = $objectif->resume();
                $objectif->update($valeurs);
                $objectif->refresh();
                if ($avant !== $objectif->resume()) {
                    Historique::noter($fiche->id, 'objectif', $objectif->id, 'modification', $avant, $objectif->resume(), $par->id);
                }

                return $objectif;
            }

            $objectif = $fiche->objectifs()->create($valeurs + ['code' => $this->prochainCode($fiche), 'cree_par' => $par->id]);
            Historique::noter($fiche->id, 'objectif', $objectif->id, 'creation', null, $objectif->resume(), $par->id);

            return $objectif;
        });
    }

    public function supprimerObjectif(Fiche $fiche, Objectif $objectif, User $par): void
    {
        if ($objectif->impose) {
            throw ValidationException::withMessages(['objectif' => "Cet objectif est imposé d'office : il ne peut pas être supprimé (RG-20)."]);
        }

        DB::transaction(function () use ($fiche, $objectif, $par) {
            Historique::noter($fiche->id, 'objectif', $objectif->id, 'suppression', $objectif->resume(), null, $par->id);
            $objectif->delete();
        });
    }

    /** RG-06 : champs SMART obligatoires, références de la copie figée, échéance dans l'exercice. */
    private function verifierDonnees(Fiche $fiche, array $d): void
    {
        $exercice = $fiche->campagne->exercice;
        $validateur = validator($d, [
            'sous_dimension_code'  => ['required', 'in:' . $fiche->sousDimensions()->keys()->implode(',')],
            'axe_strategique_code' => ['required', 'in:' . $fiche->axes()->keys()->implode(',')],
            'libelle'              => ['required', 'string', 'min:10', 'max:500'],
            'indicateur'           => ['required', 'string', 'max:255'],
            'cible'                => ['required', 'string', 'max:150'],
            'echeance'             => ['required', 'date', "after_or_equal:{$exercice}-01-01", "before_or_equal:{$exercice}-12-31"],
        ], [
            'sous_dimension_code.in'    => 'Sous-dimension inconnue pour cette campagne.',
            'axe_strategique_code.in'   => 'Rattachement stratégique inconnu pour cette campagne.',
            'echeance.after_or_equal'   => "L'échéance doit être comprise dans l'exercice {$exercice} (RG-06).",
            'echeance.before_or_equal'  => "L'échéance doit être comprise dans l'exercice {$exercice} (RG-06).",
            'libelle.min'               => "Décrivez l'objectif en une phrase précise (10 caractères au moins).",
        ], [
            'sous_dimension_code'  => 'sous-dimension',
            'axe_strategique_code' => 'rattachement stratégique',
            'libelle'              => 'objectif SMART',
            'indicateur'           => 'indicateur (KPI)',
            'cible'                => 'cible',
            'echeance'             => 'échéance',
        ]);
        $validateur->validate();
    }

    private function prochainCode(Fiche $fiche): string
    {
        $max = $fiche->objectifs()->where('impose', false)->pluck('code')
            ->map(fn ($c) => (int) preg_replace('/\D/', '', $c))->max() ?? 0;

        return sprintf('OBJ-%02d', $max + 1);
    }

    // ------------------------------------------------------------------
    //  Contrôles et workflow
    // ------------------------------------------------------------------

    /**
     * RG-05 : nombre d'objectifs par sous-dimension.
     *
     * @return array{ok: bool, min: int, max: int, sous_dimensions: array, erreurs: array}
     */
    public function controle(Fiche $fiche): array
    {
        $min = (int) $fiche->parametre('P_NB_OBJ_MIN', 1);
        $max = (int) $fiche->parametre('P_NB_OBJ_MAX', 3);
        $compte = $fiche->objectifs()->selectRaw('sous_dimension_code, count(*) as n')->groupBy('sous_dimension_code')->pluck('n', 'sous_dimension_code');

        $parSd = [];
        $erreurs = [];
        foreach ($fiche->sousDimensions() as $code => $sd) {
            $n = (int) ($compte[$code] ?? 0);
            $parSd[$code] = ['n' => $n, 'ok' => $n >= $min && $n <= $max];
            if ($n < $min) {
                $erreurs[] = "{$code} — {$sd['libelle']} : " . ($min - $n) . ' objectif(s) manquant(s)';
            } elseif ($n > $max) {
                $erreurs[] = "{$code} — {$sd['libelle']} : {$n} objectifs, {$max} au maximum";
            }
        }

        return ['ok' => empty($erreurs), 'min' => $min, 'max' => $max, 'sous_dimensions' => $parSd, 'erreurs' => $erreurs];
    }

    public function soumettre(Fiche $fiche, User $par): Fiche
    {
        $this->exigerStatut($fiche, Fiche::OBJ_BROUILLON, 'soumise');

        if (! $fiche->evaluateur_id) {
            throw ValidationException::withMessages(['fiche' => "Aucun N+1 n'est rattaché à votre fiche. Contactez les RH pour qu'ils désignent votre évaluateur."]);
        }
        $controle = $this->controle($fiche);
        if (! $controle['ok']) {
            throw ValidationException::withMessages(['fiche' => array_merge(["La fiche ne peut pas être soumise (RG-05) :"], $controle['erreurs'])]);
        }

        $this->changerStatut($fiche, Fiche::OBJ_SOUMIS, $par, null, ['soumise_le' => now()]);
        $fiche->loadMissing('evaluateur', 'agent', 'campagne');
        $this->notifications->envoyer($fiche->evaluateur, new ObjectifsSoumis($fiche), [$par->id]);

        return $fiche;
    }

    public function valider(Fiche $fiche, User $par): Fiche
    {
        $this->exigerStatut($fiche, Fiche::OBJ_SOUMIS, 'validée');
        $controle = $this->controle($fiche);
        if (! $controle['ok']) {
            throw ValidationException::withMessages(['fiche' => array_merge(['Les objectifs ne respectent plus le nombre attendu par sous-dimension (RG-05) :'], $controle['erreurs'])]);
        }

        $this->changerStatut($fiche, Fiche::OBJ_VALIDES, $par, null, [
            'date_fixation' => today(),
            'validee_par'   => $par->id,
        ]);
        $fiche->loadMissing('agent', 'campagne');
        $this->notifications->envoyer($fiche->agent, new ObjectifsValides($fiche), [$par->id]);
        $this->notifications->envoyer($this->notifications->destinatairesRh(), new ObjectifsValides($fiche, pourRh: true), [$par->id]);

        return $fiche;
    }

    public function renvoyer(Fiche $fiche, User $par, string $commentaire): Fiche
    {
        $this->exigerStatut($fiche, Fiche::OBJ_SOUMIS, 'renvoyée');

        $this->changerStatut($fiche, Fiche::OBJ_BROUILLON, $par, $commentaire, [
            'renvoyee_le'        => now(),
            'commentaire_renvoi' => $commentaire,
        ]);
        $fiche->loadMissing('agent', 'campagne');
        $this->notifications->envoyer($fiche->agent, new ObjectifsRenvoyes($fiche), [$par->id]);

        return $fiche;
    }

    /** RH : remet une fiche soumise ou validée en saisie (correction d'objectifs), avec motif. */
    public function rouvrir(Fiche $fiche, User $par, string $motif): Fiche
    {
        if (! in_array($fiche->statut, [Fiche::OBJ_SOUMIS, Fiche::OBJ_VALIDES], true)) {
            throw ValidationException::withMessages(['fiche' => $fiche->statut === Fiche::OBJ_BROUILLON
                ? 'La fiche est déjà en cours de saisie.'
                : "L'évaluation a commencé : les objectifs ne peuvent plus être rouverts."]);
        }

        $this->changerStatut($fiche, Fiche::OBJ_BROUILLON, $par, $motif, [
            'date_fixation'      => null,
            'validee_par'        => null,
            'renvoyee_le'        => now(),
            'commentaire_renvoi' => $motif,
        ]);
        $fiche->loadMissing('agent', 'campagne');
        $this->notifications->envoyer($fiche->agent, new ObjectifsRenvoyes($fiche, parRh: true), [$par->id]);

        return $fiche;
    }

    public function changerEvaluateur(Fiche $fiche, ?Agent $evaluateur, User $par, ?string $motif = null): Fiche
    {
        if ($evaluateur && (int) $evaluateur->id === (int) $fiche->agent_id) {
            throw ValidationException::withMessages(['evaluateur_id' => 'Un collaborateur ne peut pas être son propre évaluateur.']);
        }
        $avant = $fiche->evaluateur;
        if ((int) ($avant?->id) === (int) ($evaluateur?->id)) {
            return $fiche;
        }

        DB::transaction(function () use ($fiche, $evaluateur, $avant, $par, $motif) {
            $fiche->update(['evaluateur_id' => $evaluateur?->id]);
            Historique::noter($fiche->id, 'fiche', $fiche->id, 'evaluateur', $this->nom($avant), $this->nom($evaluateur), $par->id, $motif);
        });
        $fiche->setRelation('evaluateur', $evaluateur);

        // Fiche déjà soumise : le nouvel évaluateur doit la traiter.
        if ($evaluateur && $fiche->statut === Fiche::OBJ_SOUMIS) {
            $this->notifications->envoyer($evaluateur, new ObjectifsSoumis($fiche->loadMissing('agent', 'campagne')), [$par->id]);
        }

        return $fiche;
    }

    private function exigerStatut(Fiche $fiche, string $statut, string $action): void
    {
        if ($fiche->statut !== $statut) {
            throw ValidationException::withMessages(['fiche' => "Cette fiche ne peut pas être {$action} dans son état actuel ({$fiche->libelle_statut})."]);
        }
        if ($fiche->campagne->statut !== Campagne::OUVERTE) {
            throw ValidationException::withMessages(['fiche' => "La campagne n'est pas ouverte."]);
        }
    }

    private function changerStatut(Fiche $fiche, string $statut, User $par, ?string $motif, array $autres = []): void
    {
        DB::transaction(function () use ($fiche, $statut, $par, $motif, $autres) {
            $avant = $fiche->statut;
            $fiche->update(['statut' => $statut] + $autres);
            Historique::noter($fiche->id, 'fiche', $fiche->id, 'statut', $avant, $statut, $par->id, $motif);
        });
    }

    private function nom(?Agent $agent): ?string
    {
        return $agent ? trim("{$agent->prenom} {$agent->nom}") : null;
    }
}
