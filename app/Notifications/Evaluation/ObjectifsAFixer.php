<?php

namespace App\Notifications\Evaluation;

use App\Models\Evaluation\Campagne;
use App\Notifications\BaseNotification;

/**
 * → chaque collaborateur à l'ouverture de la campagne : sa fiche d'objectifs est prête.
 * Envoi groupé à tout le personnel : notification dans l'application et push seulement, sans e-mail.
 */
class ObjectifsAFixer extends BaseNotification
{
    public function __construct(public Campagne $campagne)
    {
    }

    protected function type(): string { return 'objectifs_a_fixer'; }
    protected function icone(): string { return 'bx-target-lock'; }
    protected function couleur(): string { return 'info'; }
    protected function envoyerParMail(object $notifiable): bool { return false; }
    protected function envoyerParPush(object $notifiable): bool { return true; }

    protected function titre(object $notifiable): string
    {
        return "Fixez vos objectifs {$this->campagne->exercice}";
    }

    protected function message(object $notifiable): string
    {
        return "La campagne « {$this->campagne->libelle} » est ouverte. Saisissez vos objectifs et soumettez-les à votre N+1 avant le "
            . $this->campagne->date_cloture_objectifs->format('d/m/Y') . '.';
    }

    protected function url(object $notifiable): ?string
    {
        return route('evaluations.mes-objectifs');
    }
}
