<?php

namespace App\Notifications;

use App\Notifications\Conges\AbstractCongeNotification;

/** → N+1 : une demande de congé attend sa validation. */
class DemandeCongeSoumise extends AbstractCongeNotification
{
    protected function type(): string { return 'conge_soumis'; }
    protected function couleur(): string { return 'warning'; }
    protected function texteAction(): string { return 'Valider ou rejeter la demande'; }

    protected function titre(object $notifiable): string
    {
        return 'Nouvelle demande de congé à valider';
    }

    protected function sujetMail(object $notifiable): string
    {
        return "Demande de congé à valider — {$this->nomAgent($this->demande->agent)} ({$this->demande->reference})";
    }

    protected function message(object $notifiable): string
    {
        return "{$this->nomAgent($this->demande->agent)} vous a soumis une demande de congé pour validation.";
    }

    protected function lignes(object $notifiable): array
    {
        return $this->demande->depassement_solde
            ? ['⚠️ Attention : cette demande dépasse le solde de congés disponible de l\'agent.']
            : [];
    }

    protected function details(object $notifiable): array
    {
        return parent::details($notifiable) + ['Motif' => $this->demande->motif];
    }

    protected function url(object $notifiable): ?string
    {
        return route('conges.validation-n1.show', $this->demande);
    }
}
