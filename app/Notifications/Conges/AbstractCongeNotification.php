<?php

namespace App\Notifications\Conges;

use App\Models\DemandeConge;
use App\Notifications\BaseNotification;

abstract class AbstractCongeNotification extends BaseNotification
{
    public function __construct(public DemandeConge $demande) {}

    protected function details(object $notifiable): array
    {
        $d = $this->demande->loadMissing(['agent', 'typeConge']);

        return [
            'Référence'        => $d->reference,
            'Agent'            => $this->nomAgent($d->agent) . ($d->agent?->matricule ? " ({$d->agent->matricule})" : ''),
            'Type de congé'    => $d->typeConge?->libelle,
            'Période'          => 'Du ' . $this->date($d->date_debut) . ' au ' . $this->date($d->date_fin),
            'Nombre de jours'  => $d->nb_jours !== null ? rtrim(rtrim((string) $d->nb_jours, '0'), '.') . ' jour(s)' : null,
        ];
    }

    protected function donnees(object $notifiable): array
    {
        return [
            'demande_id' => $this->demande->id,
            'reference'  => $this->demande->reference,
        ];
    }

    protected function icone(): string
    {
        return 'bx-calendar';
    }

    protected function sousTitreMail(): string
    {
        return 'Gestion des congés';
    }
}
