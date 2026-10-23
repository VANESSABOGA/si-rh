<?php

namespace App\Notifications;

use App\Notifications\Conges\AbstractCongeNotification;

/** → agent (+ N+1 en information) : validation définitive. */
class DemandeCongeValideeRh extends AbstractCongeNotification
{
    protected function type(): string { return 'conge_valide'; }
    protected function couleur(): string { return 'success'; }
    protected function icone(): string { return 'bx-calendar-check'; }

    private function estAgent(object $notifiable): bool
    {
        return ($notifiable->agent->id ?? null) === $this->demande->agent_id;
    }

    protected function titre(object $notifiable): string
    {
        return $this->estAgent($notifiable)
            ? 'Votre demande de congé est validée'
            : "Congé validé : {$this->nomAgent($this->demande->agent)}";
    }

    protected function sujetMail(object $notifiable): string
    {
        return $this->titre($notifiable) . " ({$this->demande->reference})";
    }

    protected function message(object $notifiable): string
    {
        return $this->estAgent($notifiable)
            ? 'Votre demande de congé a été validée définitivement par le service RH. Bon congé !'
            : "Le congé de {$this->nomAgent($this->demande->agent)} a été validé définitivement par le service RH.";
    }

    protected function details(object $notifiable): array
    {
        $details = parent::details($notifiable) + ['Commentaire RH' => $this->demande->rh_commentaire];

        if ($this->estAgent($notifiable) && $this->demande->solde_apres !== null) {
            $details['Solde restant'] = rtrim(rtrim((string) $this->demande->solde_apres, '0'), '.') . ' jour(s)';
        }

        return $details;
    }

    protected function url(object $notifiable): ?string
    {
        return $this->estAgent($notifiable)
            ? route('conges.show', $this->demande)
            : route('conges.validation-n1.show', $this->demande);
    }
}
