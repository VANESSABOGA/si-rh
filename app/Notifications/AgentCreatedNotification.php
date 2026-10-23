<?php

namespace App\Notifications;

use App\Models\Agent;

/** → équipe RH : un nouvel agent a été créé (notification applicative uniquement). */
class AgentCreatedNotification extends BaseNotification
{
    public function __construct(public Agent $agent, public ?string $creePar = null) {}

    protected function type(): string { return 'agent_created'; }
    protected function icone(): string { return 'bx-user-plus'; }
    protected function couleur(): string { return 'success'; }

    protected function envoyerParMail(object $notifiable): bool
    {
        return false;
    }

    protected function titre(object $notifiable): string
    {
        return 'Nouvel agent créé';
    }

    protected function message(object $notifiable): string
    {
        $message = "L'agent {$this->nomAgent($this->agent)} ({$this->agent->matricule}) a été créé";

        return $message . ($this->creePar ? " par {$this->creePar}." : '.');
    }

    protected function url(object $notifiable): ?string
    {
        return route('admins.agents.show', $this->agent);
    }

    protected function donnees(object $notifiable): array
    {
        return ['agent_id' => $this->agent->id];
    }
}
