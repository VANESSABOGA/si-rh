<?php

namespace App\Notifications;

use App\Notifications\Conges\AbstractCongeNotification;
use App\Models\DemandeConge;

/**
 * Validation N+1.
 *  - $pourRh = true  → RH : validation finale attendue.
 *  - $pourRh = false → agent : information « transmise aux RH ».
 */
class DemandeCongeValideeN1 extends AbstractCongeNotification
{
    public function __construct(DemandeConge $demande, public bool $pourRh = true)
    {
        parent::__construct($demande);
    }

    protected function type(): string { return $this->pourRh ? 'conge_a_valider_rh' : 'conge_valide_n1'; }
    protected function couleur(): string { return $this->pourRh ? 'warning' : 'info'; }

    protected function texteAction(): string
    {
        return $this->pourRh ? 'Procéder à la validation finale' : 'Suivre ma demande';
    }

    protected function titre(object $notifiable): string
    {
        return $this->pourRh
            ? 'Congé validé par le N+1 — validation RH attendue'
            : 'Votre demande de congé a été validée par votre manager';
    }

    protected function sujetMail(object $notifiable): string
    {
        return $this->titre($notifiable) . " ({$this->demande->reference})";
    }

    protected function message(object $notifiable): string
    {
        $manager = $this->nomAgent($this->demande->manager);

        return $this->pourRh
            ? "La demande de congé de {$this->nomAgent($this->demande->agent)} a été validée par {$manager} et attend votre validation finale."
            : "Votre demande a été validée par {$manager}. Elle est transmise au service RH pour validation finale.";
    }

    protected function details(object $notifiable): array
    {
        return parent::details($notifiable) + ['Commentaire du manager' => $this->demande->manager_commentaire];
    }

    protected function url(object $notifiable): ?string
    {
        return $this->pourRh
            ? route('admin.conges.show', $this->demande)
            : route('conges.show', $this->demande);
    }
}
