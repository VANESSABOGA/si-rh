<?php

namespace App\Services;

use App\Enums\StatutDemandeConge;
use App\Models\DemandeConge;
use App\Models\JoursFeries;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Fiche PDF d'une demande de congé validée (N+1 puis RH).
 *
 * Le PDF est généré au moment de la validation RH et conservé dans
 * storage/app/conges (disque « local », non accessible publiquement).
 * Il n'est servi qu'à travers la route conges.pdf, protégée par la policy.
 */
class DemandeCongePdfService
{
    private const DISQUE = 'local';

    /** Fiche récapitulative SI-RH. */
    public const FICHE = 'fiche';

    /** Formulaire officiel Yako (départ en congé / autorisation d'absence) pré-rempli. */
    public const FORMULAIRE = 'formulaire';

    public const MODELES = [self::FICHE, self::FORMULAIRE];

    private const VUES = [
        self::FICHE      => 'conges.pdf.demande',
        self::FORMULAIRE => 'conges.pdf.formulaire',
    ];

    public function modele(?string $modele): string
    {
        return in_array($modele, self::MODELES, true) ? $modele : self::FICHE;
    }

    public function chemin(DemandeConge $demande, string $modele = self::FICHE): string
    {
        $prefixe = $modele === self::FORMULAIRE ? 'formulaire-conge-' : 'demande-conge-';

        return 'conges/' . $prefixe . Str::slug($demande->reference ?: (string) $demande->id) . '.pdf';
    }

    public function nomFichier(DemandeConge $demande, string $modele = self::FICHE): string
    {
        $prefixe = $modele === self::FORMULAIRE
            ? ($demande->typeConge?->code === \App\Models\TypeConge::CP ? 'Demande_depart_conge_' : 'Demande_autorisation_absence_')
            : 'Demande_de_conge_';

        return $prefixe . Str::slug($demande->reference ?: (string) $demande->id, '_')
            . '_' . Str::slug(trim(($demande->agent?->nom ?? '') . ' ' . ($demande->agent?->prenom ?? '')), '_')
            . '.pdf';
    }

    public function estDisponible(DemandeConge $demande): bool
    {
        return $demande->statut === StatutDemandeConge::VALIDEE_RH;
    }

    /**
     * Génère (ou régénère) les deux PDF de la demande.
     */
    public function genererTout(DemandeConge $demande): void
    {
        foreach (self::MODELES as $modele) {
            $this->generer($demande, $modele);
        }
    }

    /**
     * Génère (ou régénère) un PDF et l'enregistre. Retourne le chemin relatif au disque.
     */
    public function generer(DemandeConge $demande, string $modele = self::FICHE): string
    {
        $demande->loadMissing([
            'agent.affectationActuelle.poste',
            'agent.affectationActuelle.direction',
            'agent.affectationActuelle.departement',
            'agent.affectationActuelle.service',
            'agent.contrats',
            'typeConge',
            'manager.affectationActuelle.poste',
            'rh.affectationActuelle.poste',
        ]);

        $pdf = Pdf::loadView(self::VUES[$modele], [
            'demande'     => $demande,
            'dateReprise' => $this->dateReprise($demande),
            'logo'        => $this->logoBase64(),
            'genereLe'    => now(),
        ])->setPaper('a4');

        $chemin = $this->chemin($demande, $modele);
        Storage::disk(self::DISQUE)->put($chemin, $pdf->output());

        return $chemin;
    }

    /**
     * Contenu du PDF : celui enregistré à la validation, sinon généré à la volée
     * (demandes validées avant la mise en place de la fonctionnalité).
     */
    public function contenu(DemandeConge $demande, string $modele = self::FICHE): string
    {
        $disque = Storage::disk(self::DISQUE);
        $chemin = $this->chemin($demande, $modele);

        if (! $disque->exists($chemin)) {
            $this->generer($demande, $modele);
        }

        return $disque->get($chemin);
    }

    /**
     * Premier jour ouvrable (lundi → samedi, hors fériés) après la fin du congé.
     */
    public function dateReprise(DemandeConge $demande): ?Carbon
    {
        if (! $demande->date_fin) {
            return null;
        }

        $date = Carbon::parse($demande->date_fin)->addDay();

        if ($demande->typeConge && ! $demande->typeConge->decompte_jours_ouvres) {
            return $date;
        }

        $feries = JoursFeries::query()
            ->whereBetween('date', [$date->toDateString(), $date->copy()->addDays(15)->toDateString()])
            ->pluck('date')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->all();

        while ($date->dayOfWeek === Carbon::SUNDAY || in_array($date->toDateString(), $feries, true)) {
            $date->addDay();
        }

        return $date;
    }

    private function logoBase64(): ?string
    {
        $fichier = public_path('assets/images/logo-yako.png');

        return is_file($fichier)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($fichier))
            : null;
    }
}
