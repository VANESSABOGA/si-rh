<?php

namespace App\Notifications\Evaluation;

/** → N+1 : un collaborateur a soumis ses objectifs. */
class ObjectifsSoumis extends AbstractFicheNotification
{
    protected function type(): string { return 'objectifs_soumis'; }
    protected function couleur(): string { return 'warning'; }
    protected function texteAction(): string { return 'Valider ou renvoyer les objectifs'; }

    protected function titre(object $notifiable): string
    {
        return 'Objectifs à valider';
    }

    protected function sujetMail(object $notifiable): string
    {
        return "Objectifs à valider — {$this->fiche->nom_complet}";
    }

    protected function message(object $notifiable): string
    {
        return "{$this->fiche->nom_complet} vous a soumis ses objectifs pour l'exercice {$this->fiche->campagne?->exercice}.";
    }
}
