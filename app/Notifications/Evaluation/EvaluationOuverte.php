<?php

namespace App\Notifications\Evaluation;

use App\Models\Evaluation\Campagne;
use App\Notifications\BaseNotification;

/** → chaque collaborateur : son autoévaluation est ouverte (envoi groupé : application et push, sans e-mail). */
class EvaluationOuverte extends BaseNotification
{
    public function __construct(public Campagne $campagne)
    {
    }

    protected function type(): string { return 'evaluation_ouverte'; }
    protected function icone(): string { return 'bx-target-lock'; }
    protected function couleur(): string { return 'info'; }
    protected function envoyerParMail(object $notifiable): bool { return false; }
    protected function envoyerParPush(object $notifiable): bool { return true; }

    protected function titre(object $notifiable): string
    {
        return "Votre autoévaluation {$this->campagne->exercice} est ouverte";
    }

    protected function message(object $notifiable): string
    {
        return "Notez chacun de vos objectifs de 1 à 4 avec un commentaire, puis soumettez votre autoévaluation à votre N+1 avant le "
            . $this->campagne->date_cloture_eval->format('d/m/Y') . '.';
    }

    protected function url(object $notifiable): ?string
    {
        return route('evaluations.mes-objectifs');
    }
}
