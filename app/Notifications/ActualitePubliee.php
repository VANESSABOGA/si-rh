<?php

namespace App\Notifications;

use App\Models\Actualites;
use Illuminate\Support\Str;

/**
 * Nouvelle actualité publiée : cloche applicative + notification push.
 * Pas d'email (une actualité peut concerner tout le personnel).
 */
class ActualitePubliee extends BaseNotification
{
    public function __construct(public Actualites $actualite)
    {
    }

    protected function titre(object $notifiable): string
    {
        return 'Nouvelle actualité';
    }

    protected function message(object $notifiable): string
    {
        return $this->actualite->titre;
    }

    protected function textePush(object $notifiable): string
    {
        $extrait = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $this->actualite->contenu))), 110);

        return $this->actualite->titre . ($extrait !== '' ? "\n" . $extrait : '');
    }

    protected function imagePush(object $notifiable): ?string
    {
        return $this->actualite->image
            ? asset('assets/images/actualites/' . $this->actualite->image)
            : null;
    }

    protected function url(object $notifiable): ?string
    {
        return route('actualites.show', $this->actualite->id);
    }

    protected function type(): string
    {
        return 'actualite';
    }

    protected function icone(): string
    {
        return 'bx-news';
    }

    protected function couleur(): string
    {
        return 'info';
    }

    protected function envoyerParMail(object $notifiable): bool
    {
        return false;
    }

    protected function envoyerParPush(object $notifiable): bool
    {
        return true;
    }

    protected function donnees(object $notifiable): array
    {
        return ['actualite_id' => $this->actualite->id];
    }
}
