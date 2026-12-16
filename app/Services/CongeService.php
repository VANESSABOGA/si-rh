<?php

namespace App\Services;

use App\Notifications\DemandeCongeSoumise;
use App\Notifications\DemandeCongeValideeN1;
use App\Notifications\DemandeCongeValideeRh;
use App\Notifications\DemandeCongeRejetee;
use App\Notifications\DemandeCongeAnnulee;
use Illuminate\Support\Facades\Log;

use App\Enums\StatutDemandeConge;
use App\Models\Agent;
use App\Models\DemandeConge;
use App\Models\JoursFeries;
use App\Models\SoldeConge;
use App\Models\TypeConge;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Services\NotificationService;

class CongeService
{
    /**
     * Calcule le nombre de jours ouvrables (lun → sam) hors fériés.
     */
    public function calculerJoursOuvrables(Carbon $debut, Carbon $fin, TypeConge $type): float
    {
        if (! $type->decompte_jours_ouvres) {
            return (float) ($debut->diffInDays($fin) + 1);
        }

        $feries = JoursFeries::query()
            ->whereBetween('date', [$debut->toDateString(), $fin->toDateString()])
            ->pluck('date')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->all();

        $jours = 0;
        foreach (CarbonPeriod::create($debut, $fin) as $date) {
            if ($date->dayOfWeek === Carbon::SUNDAY) continue;                 // jour ouvrable = lun-sam
            if (in_array($date->toDateString(), $feries, true)) continue;      // hors fériés
            $jours++;
        }

        return (float) $jours;
    }

    /**
     * Récupère (ou crée) le solde de l'agent pour l'année donnée.
     */
    public function soldePour(Agent $agent, TypeConge $type, int $annee): ?SoldeConge
    {
        if (! $type->gereUnSolde()) return null;

        return SoldeConge::firstOrCreate(
            [
                'agent_id'      => $agent->id,
                'type_conge_id' => $type->id,
                'annee'         => $annee,
            ],
            [
                'solde_initial' => $type->nb_jours_par_an ?? 0,
                'solde_utilise' => 0,
                'solde_reporte' => 0,
            ]
        );
    }

    public function depasseSolde(?SoldeConge $solde, float $joursDemandes): bool
    {
        if (! $solde) return false;
        return $joursDemandes > $solde->solde_restant;
    }

    /**
     * Crée une demande (statut EN_ATTENTE_N1).
     */
    public function creer(Agent $agent, TypeConge $type, array $data): DemandeConge
    {
        $debut   = Carbon::parse($data['date_debut']);
        $fin     = Carbon::parse($data['date_fin']);
        $annee   = $debut->year;

        $nbJours = $this->calculerJoursOuvrables($debut, $fin, $type);
        $solde   = $this->soldePour($agent, $type, $annee);
        $depasse = $this->depasseSolde($solde, $nbJours);

        $demande =  DemandeConge::create([
            'agent_id'          => $agent->id,
            'type_conge_id'     => $type->id,
            'date_debut'        => $debut,
            'date_fin'          => $fin,
            'nb_jours'          => $nbJours,
            'depassement_solde' => $depasse,
            'solde_avant'       => $solde?->solde_restant,
            'motif'             => $data['motif'] ?? null,
            'piece_jointe'      => $data['piece_jointe'] ?? null,
            'statut'            => StatutDemandeConge::EN_ATTENTE_N1->value,
        ]);

        $this->notifierN1($demande);
        return $demande;
    }

    /**
     * Validation N+1.
     */
    public function validerN1(DemandeConge $demande, Agent $n1, ?string $commentaire = null): void
    {
        $demande->update([
            'statut'              => StatutDemandeConge::VALIDEE_N1->value,
            'manager_id'          => $n1->id,
            'manager_valide_le'   => now(),
            'manager_commentaire' => $commentaire,
        ]);

        $this->notifierRh($demande);
    }

    /**
     * Validation RH finale → débit définitif du solde.
     */
    public function validerRh(DemandeConge $demande, Agent $rh, ?string $commentaire = null): void
    {
        $solde = $this->soldePour($demande->agent, $demande->typeConge, $demande->date_debut->year);

        if ($solde) {
            $solde->increment('solde_utilise', $demande->nb_jours);
            $demande->solde_apres = $solde->fresh()->solde_restant;
        }

        $demande->update([
            'statut'         => StatutDemandeConge::VALIDEE_RH->value,
            'rh_id'          => $rh->id,
            'rh_valide_le'   => now(),
            'rh_commentaire' => $commentaire,
            'solde_apres'    => $demande->solde_apres,
        ]);

        // Fiche PDF + formulaire officiel pré-rempli (consultables par le demandeur, le N+1 et les RH).
        // Un échec de génération ne doit pas bloquer la validation : le PDF sera
        // régénéré à la première consultation.
        try {
            app(DemandeCongePdfService::class)->genererTout($demande);
        } catch (\Throwable $e) {
            Log::error('Génération du PDF de congé impossible', [
                'demande' => $demande->reference,
                'erreur'  => $e->getMessage(),
            ]);
        }

        $this->notifierAgent($demande);
    }

    /**
     * Rejet (N+1 ou RH).
     */
    public function rejeter(DemandeConge $demande, Agent $par, string $motif, bool $parN1 = true): void
    {
        $statut = $parN1
            ? StatutDemandeConge::REJETEE_N1
            : StatutDemandeConge::REJETEE_RH;

        $demande->update([
            'statut'        => $statut->value,
            'motif_rejet'   => $motif,
            'rejete_par_id' => $par->id,
            'rejete_le'     => now(),
        ]);

        $this->notifierAgentRejet($demande, $parN1);
    }

    /**
     * Annulation par l'agent.
     */
    public function annuler(DemandeConge $demande, ?string $motif = null): void
    {
        $ancienStatut = $demande->statut;

        $demande->update([
            'statut'           => StatutDemandeConge::ANNULEE->value,
            'annule_le'        => now(),
            'motif_annulation' => $motif,
        ]);

        $this->notifierAnnulation($demande, $ancienStatut);
    }


    // ============================================================
    //  NOTIFICATIONS (applicatives + email) — ne bloquent jamais le flux
    // ============================================================

    private function notifications(): NotificationService
    {
        return app(NotificationService::class);
    }

    /** creer() : le N+1 doit valider. Sans N+1, la demande part directement aux RH. */
    private function notifierN1(DemandeConge $demande): void
    {
        $demande->loadMissing(['agent.affectationActuelle.superieur.user', 'typeConge']);
        $n1 = $this->notifications()->superieur($demande->agent);

        if ($n1) {
            $this->notifications()->envoyer($n1, new DemandeCongeSoumise($demande));
            return;
        }

        Log::warning('Congé : aucun N+1 trouvé, notification envoyée aux RH', ['demande_id' => $demande->id]);
        $this->notifications()->envoyer($this->notifications()->destinatairesRh(), new DemandeCongeSoumise($demande));
    }

    /** validerN1() : RH pour validation finale + agent informé. */
    private function notifierRh(DemandeConge $demande): void
    {
        $demande->loadMissing(['agent.user', 'typeConge', 'manager']);

        $this->notifications()->envoyer(
            $this->notifications()->destinatairesRh(),
            new DemandeCongeValideeN1($demande, pourRh: true),
            exclureUserIds: array_filter([auth()->id()])
        );

        $this->notifications()->envoyer($demande->agent, new DemandeCongeValideeN1($demande, pourRh: false));
    }

    /** validerRh() : agent + N+1 informés de la validation définitive. */
    private function notifierAgent(DemandeConge $demande): void
    {
        $demande->loadMissing(['agent.user', 'typeConge', 'manager.user']);

        $destinataires = array_filter([$demande->agent, $demande->manager]);
        $this->notifications()->envoyer($destinataires, new DemandeCongeValideeRh($demande), array_filter([auth()->id()]));
    }

    /** rejeter() : agent informé avec le motif. */
    private function notifierAgentRejet(DemandeConge $demande, bool $parN1): void
    {
        $demande->loadMissing(['agent.user', 'typeConge']);

        $this->notifications()->envoyer(
            $demande->agent,
            new DemandeCongeRejetee($demande, $parN1 ? 'N+1' : 'le service RH')
        );
    }

    /** annuler() : N+1 (et RH si la demande était déjà validée par le N+1). */
    private function notifierAnnulation(DemandeConge $demande, StatutDemandeConge|string|null $ancienStatut): void
    {
        $demande->loadMissing(['agent.affectationActuelle.superieur.user', 'typeConge']);

        $destinataires = collect([$this->notifications()->superieur($demande->agent)])->filter();

        $ancien = $ancienStatut instanceof StatutDemandeConge ? $ancienStatut->value : $ancienStatut;
        if ($ancien === StatutDemandeConge::VALIDEE_N1->value) {
            $destinataires = $destinataires->concat($this->notifications()->destinatairesRh());
        }

        $this->notifications()->envoyer($destinataires, new DemandeCongeAnnulee($demande));
    }
}
