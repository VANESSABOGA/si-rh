<?php

namespace App\Notifications\Evaluation;

use App\Models\Evaluation\Fiche;
use App\Notifications\BaseNotification;

/** Socle des notifications liées à une fiche d'objectifs. */
abstract class AbstractFicheNotification extends BaseNotification
{
    public function __construct(public Fiche $fiche)
    {
    }

    protected function icone(): string
    {
        return 'bx-target-lock';
    }

    protected function envoyerParPush(object $notifiable): bool
    {
        return true;
    }

    protected function details(object $notifiable): array
    {
        return [
            'Collaborateur' => $this->fiche->nom_complet . ($this->fiche->matricule ? " ({$this->fiche->matricule})" : ''),
            'Poste'         => $this->fiche->poste ?? '—',
            'Campagne'      => $this->fiche->campagne?->libelle ?? '—',
        ];
    }

    protected function url(object $notifiable): ?string
    {
        return route('evaluations.fiches.show', $this->fiche);
    }

    protected function donnees(object $notifiable): array
    {
        return ['fiche_id' => $this->fiche->id];
    }
}
