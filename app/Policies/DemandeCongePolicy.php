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

        if ((int) $demande->agent_id === (int) $agent->id) return true;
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

        return (int) $demande->agent_id === (int) $agent->id
            && $demande->statut === StatutDemandeConge::EN_ATTENTE_N1;
    }

    /**
     * Peut annuler : propriétaire + statut annulable.
     */
    public function annuler(User $user, DemandeConge $demande): bool
    {
        $agent = $user->agent;
        if (! $agent) return false;

        return (int) $demande->agent_id === (int) $agent->id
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
     * Peut consulter la demande dans l'écran de validation N+1.
     */
    public function voirCommeN1(User $user, DemandeConge $demande): bool
    {
        $agent = $user->agent;

        return $agent !== null && $this->estN1De($agent, $demande);
    }

    /**
     * Peut rejeter en tant que N+1.
     */
    public function rejeterN1(User $user, DemandeConge $demande): bool
    {
        return $this->validerN1($user, $demande);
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
     * Peut consulter / télécharger la fiche PDF : uniquement une fois la demande
     * validée par le N+1 et les RH. Demandeur, N+1 (celui qui a validé ou l'actuel),
     * RH ayant validé, et rôles rh/admin.
     */
    public function telechargerPdf(User $user, DemandeConge $demande): bool
    {
        if ($demande->statut !== StatutDemandeConge::VALIDEE_RH) return false;

        if ($user->hasAnyRole(['rh', 'admin'])) return true;

        $agent = $user->agent;
        if (! $agent) return false;

        return in_array((int) $agent->id, array_map('intval', array_filter([
                $demande->agent_id, $demande->manager_id, $demande->rh_id,
            ])), true)
            || $this->estN1De($agent, $demande);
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

        // Un dirigeant enregistré comme son propre supérieur ne valide pas ses propres congés
        return (int) $n1->id === (int) $candidat->id
            && (int) $agentDemandeur->id !== (int) $candidat->id;
    }
}