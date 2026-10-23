<?php

namespace App\Notifications;

use App\Models\DemandeConge;
use App\Notifications\Conges\AbstractCongeNotification;

/** → agent : rejet par le N+1 ou par le service RH. */
class DemandeCongeRejetee extends AbstractCongeNotification
{
    public function __construct(DemandeConge $demande, public string $rejetePar = 'N+1')
    {
        parent::__construct($demande);
    }

    protected function type(): string { return 'conge_rejete'; }
    protected function couleur(): string { return 'danger'; }
    protected function icone(): string { return 'bx-calendar-x'; }
    protected function texteAction(): string { return 'Voir ma demande'; }

    protected function titre(object $notifiable): string
    {
        return 'Votre demande de congé a été rejetée';
    }

    protected function sujetMail(object $notifiable): string
    {
        return "Demande de congé rejetée ({$this->demande->reference})";
    }

    protected function message(object $notifiable): string
    {
        $libelle = $this->rejetePar === 'N+1' ? 'votre manager (N+1)' : $this->rejetePar;

        return "Votre demande de congé a été rejetée par {$libelle}.";
    }

    protected function details(object $notifiable): array
    {
        return parent::details($notifiable) + ['Motif du rejet' => $this->demande->motif_rejet];
    }

    protected function url(object $notifiable): ?string
    {
        return route('conges.show', $this->demande);
    }
}
