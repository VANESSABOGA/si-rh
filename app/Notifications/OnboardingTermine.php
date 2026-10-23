<?php

namespace App\Notifications;

use App\Models\Agent;

/** → équipe RH : un agent a signé le code de déontologie (onboarding terminé). */
class OnboardingTermine extends BaseNotification
{
    public function __construct(public Agent $agent) {}

    protected function type(): string { return 'onboarding_termine'; }
    protected function icone(): string { return 'bx-badge-check'; }
    protected function couleur(): string { return 'success'; }

    protected function envoyerParMail(object $notifiable): bool
    {
        return false;
    }

    protected function titre(object $notifiable): string
    {
        return 'Onboarding finalisé';
    }

    protected function message(object $notifiable): string
    {
        return "{$this->nomAgent($this->agent)} ({$this->agent->matricule}) a signé le code de déontologie et finalisé son onboarding.";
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
