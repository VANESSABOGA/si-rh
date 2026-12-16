<?php

namespace App\Services\Evaluation;

use App\Models\Evaluation\Campagne;
use App\Models\Evaluation\Fiche;
use App\Models\User;

/**
 * Droits sur une fiche (onglet 7, « Droits de visibilité »).
 *  - Collaborateur : saisit ses objectifs tant que la fiche est en brouillon, puis la soumet ;
 *    remplit son autoévaluation ; ne voit jamais la note N+1 avant le rating final (lot 5).
 *  - N+1 (évaluateur de la fiche) : saisit aussi les objectifs, valide ou renvoie ;
 *    voit l'autoévaluation une fois soumise, puis évalue.
 *  - RH / admin : lecture de tout, choix de l'évaluateur, réouverture, ouverture de l'évaluation.
 */
class FicheAcces
{
    public function estCollaborateur(User $user, Fiche $fiche): bool
    {
        return $user->agent && (int) $user->agent->id === (int) $fiche->agent_id;
    }

    public function estEvaluateur(User $user, Fiche $fiche): bool
    {
        return $user->agent && $fiche->evaluateur_id && (int) $user->agent->id === (int) $fiche->evaluateur_id;
    }

    public function estRh(User $user): bool
    {
        return $user->hasAnyRole(['rh', 'admin']);
    }

    public function peutVoir(User $user, Fiche $fiche): bool
    {
        return $this->estCollaborateur($user, $fiche) || $this->estEvaluateur($user, $fiche) || $this->estRh($user);
    }

    private function campagneOuverte(Fiche $fiche): bool
    {
        return $fiche->campagne->statut === Campagne::OUVERTE;
    }

    /** RG-18 : plus aucune saisie une fois les objectifs validés. */
    public function peutModifierObjectifs(User $user, Fiche $fiche): bool
    {
        if (! $this->campagneOuverte($fiche)) {
            return false;
        }

        return match ($fiche->statut) {
            Fiche::OBJ_BROUILLON => $this->estCollaborateur($user, $fiche) || $this->estEvaluateur($user, $fiche),
            Fiche::OBJ_SOUMIS    => $this->estEvaluateur($user, $fiche),   // le N+1 peut ajuster avant de valider
            default              => false,
        };
    }

    public function peutSoumettre(User $user, Fiche $fiche): bool
    {
        return $this->campagneOuverte($fiche) && $fiche->statut === Fiche::OBJ_BROUILLON && $this->estCollaborateur($user, $fiche);
    }

    public function peutValider(User $user, Fiche $fiche): bool
    {
        return $this->campagneOuverte($fiche) && $fiche->statut === Fiche::OBJ_SOUMIS && $this->estEvaluateur($user, $fiche);
    }

    public function peutGerer(User $user, Fiche $fiche): bool
    {
        return $this->campagneOuverte($fiche) && $this->estRh($user);
    }

    public function peutAutoEvaluer(User $user, Fiche $fiche): bool
    {
        return $this->campagneOuverte($fiche) && $fiche->statut === Fiche::AUTOEVAL_EN_COURS && $this->estCollaborateur($user, $fiche);
    }

    public function peutEvaluerN1(User $user, Fiche $fiche): bool
    {
        return $this->campagneOuverte($fiche) && $fiche->statut === Fiche::AUTOEVAL_SOUMISE && $this->estEvaluateur($user, $fiche);
    }

    /** Le N+1 ne voit l'autoévaluation qu'une fois soumise. */
    public function voitAutoevaluation(User $user, Fiche $fiche): bool
    {
        if ($this->estCollaborateur($user, $fiche) || $this->estRh($user)) {
            return true;
        }

        return $this->estEvaluateur($user, $fiche) && $fiche->autoeval_soumise_le !== null
            && ! in_array($fiche->statut, [Fiche::OBJ_BROUILLON, Fiche::OBJ_SOUMIS, Fiche::OBJ_VALIDES, Fiche::AUTOEVAL_EN_COURS], true);
    }

    /**
     * Le collaborateur ne voit pas la note N+1 avant la restitution (RATING_FINAL, lot 5),
     * même s'il a le rôle RH : sa propre fiche reste fermée.
     */
    public function voitEvaluationN1(User $user, Fiche $fiche): bool
    {
        if ($this->estCollaborateur($user, $fiche)) {
            return false;
        }

        return $this->estEvaluateur($user, $fiche) || $this->estRh($user);
    }

    public function peutTelechargerPiece(User $user, Fiche $fiche): bool
    {
        return $this->voitEvaluationN1($user, $fiche);
    }
}
