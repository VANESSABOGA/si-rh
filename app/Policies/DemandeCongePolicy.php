<?php

namespace App\Policies;

use App\Enums\StatutDemandeConge;
use App\Models\Agent;
use App\Models\DemandeConge;
use App\Models\User;

class DemandeCongePolicy
{
    /**
     * L'utilisateur peut voir la liste de ses propres demandes.
     */
    public function viewAny(User $user): bool
    {
        return $user->agent !== null;
    }

    /**
     * Peut voir la demande : propriétaire, N+1, ou RH/admin.
     */
    public function view(User $user, DemandeConge $demande): bool
    {
        $agent = $user->agent;
        if (! $agent) return false;

        if ($demande->agent_id === $agent->id) return true;
        if ($this->estN1De($agent, $demande))   return true;
        if ($user->hasAnyRole(['rh', 'admin'])) return true;

        return false;
    }

    /**
     * Peut créer une demande.
     */
    public function create(User $user): bool
    {
        return $user->agent !== null;
    }

    /**
     * Peut modifier : propriétaire + statut = EN_ATTENTE_N1.
     */
    public function update(User $user, DemandeConge $demande): bool
    {
        $agent = $user->agent;
        if (! $agent) return false;

        return $demande->agent_id === $agent->id
            && $demande->statut === StatutDemandeConge::EN_ATTENTE_N1;
    }

    /**
     * Peut annuler : propriétaire + statut annulable.
     */
    public function annuler(User $user, DemandeConge $demande): bool
    {
        $agent = $user->agent;
        if (! $agent) return false;

        return $demande->agent_id === $agent->id
            && $demande->est_annulable;
    }

    /**
     * Peut valider en tant que N+1.
     */
    public function validerN1(User $user, DemandeConge $demande): bool
    {
        $agent = $user->agent;
        if (! $agent) return false;

        return $this->estN1De($agent, $demande)
            && $demande->statut === StatutDemandeConge::EN_ATTENTE_N1;
    }

    /**
     * Peut valider en tant que RH (final).
     */
    public function validerRh(User $user, DemandeConge $demande): bool
    {
        if (! $user->hasAnyRole(['rh', 'admin'])) return false;

        return $demande->statut === StatutDemandeConge::VALIDEE_N1;
    }

    /**
     * Peut rejeter (N+1 sur EN_ATTENTE_N1, RH sur VALIDEE_N1).
     */
    public function rejeter(User $user, DemandeConge $demande): bool
    {
        $agent = $user->agent;

        // N+1
        if ($agent && $this->estN1De($agent, $demande)
            && $demande->statut === StatutDemandeConge::EN_ATTENTE_N1) {
            return true;
        }

        // RH
        if ($user->hasAnyRole(['rh', 'admin'])
            && $demande->statut === StatutDemandeConge::VALIDEE_N1) {
            return true;
        }

        return false;
    }

    /**
     * Helper : l'agent $candidat est-il le N+1 du demandeur de $demande ?
     */
    private function estN1De(Agent $candidat, DemandeConge $demande): bool
    {
        $agentDemandeur = $demande->agent;
        if (! $agentDemandeur) return false;

        $n1 = $agentDemandeur->affectationActuelle?->superieur;
        if (! $n1) return false;

        return $n1->id === $candidat->id;
    }
}