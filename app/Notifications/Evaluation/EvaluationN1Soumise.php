<?php

namespace App\Notifications\Evaluation;

/** → RH (application seulement) : l'évaluation N+1 est soumise, la fiche passe au contrôle RH. */
class EvaluationN1Soumise extends AbstractFicheNotification
{
    protected function type(): string { return 'evaluation_n1_soumise'; }
    protected function couleur(): string { return 'success'; }
    protected function envoyerParMail(object $notifiable): bool { return false; }
    protected function envoyerParPush(object $notifiable): bool { return false; }

    protected function titre(object $notifiable): string
    {
        return 'Évaluation N+1 soumise';
    }

    protected function message(object $notifiable): string
    {
        return "L'évaluation de {$this->fiche->nom_complet} par son N+1 est terminée.";
    }
}
