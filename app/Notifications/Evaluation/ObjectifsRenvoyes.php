<?php

namespace App\Notifications\Evaluation;

use App\Models\Evaluation\Fiche;

/** → collaborateur : objectifs renvoyés en saisie par le N+1 (ou rouverts par les RH), avec le commentaire. */
class ObjectifsRenvoyes extends AbstractFicheNotification
{
    public function __construct(Fiche $fiche, public bool $parRh = false)
    {
        parent::__construct($fiche);
    }

    protected function type(): string { return 'objectifs_renvoyes'; }
    protected function couleur(): string { return 'danger'; }
    protected function texteAction(): string { return 'Reprendre mes objectifs'; }

    protected function titre(object $notifiable): string
    {
        return 'Objectifs à reprendre';
    }

    protected function message(object $notifiable): string
    {
        return $this->parRh
            ? 'Les RH ont rouvert votre fiche d\'objectifs pour correction.'
            : 'Votre N+1 vous a renvoyé vos objectifs avec un commentaire.';
    }

    protected function details(object $notifiable): array
    {
        return parent::details($notifiable) + ['Commentaire' => $this->fiche->commentaire_renvoi ?? '—'];
    }
}
