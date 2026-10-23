<?php

namespace App\Notifications;

use App\Notifications\Conges\AbstractCongeNotification;

/** → N+1 (et RH si déjà validée N+1) : l'agent a annulé sa demande. */
class DemandeCongeAnnulee extends AbstractCongeNotification
{
    protected function type(): string { return 'conge_annule'; }
    protected function couleur(): string { return 'info'; }
    protected function icone(): string { return 'bx-calendar-minus'; }

    protected function titre(object $notifiable): string
    {
        return "Demande de congé annulée par {$this->nomAgent($this->demande->agent)}";
    }

    protected function message(object $notifiable): string
    {
        return "{$this->nomAgent($this->demande->agent)} a annulé sa demande de congé. Aucune action n'est requise de votre part.";
    }

    protected function details(object $notifiable): array
    {
        return parent::details($notifiable) + ['Motif d\'annulation' => $this->demande->motif_annulation];
    }

    protected function url(object $notifiable): ?string
    {
        return $this->estRh($notifiable)
            ? route('admin.conges.show', $this->demande)
            : route('conges.validation-n1.show', $this->demande);
    }
}
