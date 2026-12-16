<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Socle commun de toutes les notifications SI-RH.
 *
 *  - Canal "database" (cloche applicative) + canal "mail" (si une adresse existe).
 *  - Payload applicatif normalisé : title, message, icon, color, url, type.
 *  - Email au gabarit YAKO AFRICA (resources/views/emails/notification.blade.php).
 *
 * Les classes filles n'ont qu'à décrire le contenu (titre, message, détails, lien).
 *
 * ShouldQueue : avec QUEUE_CONNECTION=sync l'envoi reste immédiat ; avec
 * QUEUE_CONNECTION=database les emails partent en arrière-plan (recommandé).
 * Chaque canal est un job distinct : un échec SMTP n'empêche pas la
 * notification applicative d'être enregistrée.
 */
abstract class BaseNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /** Nombre de tentatives en cas d'échec (mode queue). */
    public int $tries = 3;

    // ------------------------------------------------------------------
    //  À définir par les classes filles
    // ------------------------------------------------------------------

    abstract protected function titre(object $notifiable): string;

    abstract protected function message(object $notifiable): string;

    abstract protected function url(object $notifiable): ?string;

    /** Identifiant fonctionnel (filtrage, statistiques). */
    abstract protected function type(): string;

    // ------------------------------------------------------------------
    //  Personnalisables
    // ------------------------------------------------------------------

    /** Icône Boxicons affichée dans la cloche. */
    protected function icone(): string
    {
        return 'bx-bell';
    }

    /** Couleur Bootstrap (primary, success, warning, danger, info…). */
    protected function couleur(): string
    {
        return 'primary';
    }

    /** Objet de l'email (par défaut : le titre). */
    protected function sujetMail(object $notifiable): string
    {
        return $this->titre($notifiable);
    }

    /** Tableau "libellé => valeur" affiché dans l'email. */
    protected function details(object $notifiable): array
    {
        return [];
    }

    /** Lignes de texte complémentaires dans l'email. */
    protected function lignes(object $notifiable): array
    {
        return [];
    }

    /** Libellé du bouton d'action dans l'email. */
    protected function texteAction(): string
    {
        return 'Consulter sur le SI-RH';
    }

    /** Sous-titre du bandeau vert de l'email. */
    protected function sousTitreMail(): string
    {
        return 'Système d\'Information RH';
    }

    /** Permet de désactiver l'email pour une notification purement applicative. */
    protected function envoyerParMail(object $notifiable): bool
    {
        return true;
    }

    /**
     * Notification push sur les appareils où l'utilisateur l'a activée
     * (désactivée par défaut : à activer notification par notification).
     */
    protected function envoyerParPush(object $notifiable): bool
    {
        return false;
    }

    /** Texte de la notification push (par défaut : le message). */
    protected function textePush(object $notifiable): string
    {
        return $this->message($notifiable);
    }

    /** Image affichée dans la notification push (URL absolue), si pertinent. */
    protected function imagePush(object $notifiable): ?string
    {
        return null;
    }

    /** Données métier additionnelles stockées dans la notification applicative. */
    protected function donnees(object $notifiable): array
    {
        return [];
    }

    // ------------------------------------------------------------------
    //  Mécanique Laravel
    // ------------------------------------------------------------------

    public function via(object $notifiable): array
    {
        $canaux = [];

        // Un destinataire "à la volée" (Notification::route) n'a pas de table notifications.
        if (! $notifiable instanceof AnonymousNotifiable) {
            $canaux[] = 'database';
        }

        if (
            config('sirh.notifications.mail_actif', true)
            && $this->envoyerParMail($notifiable)
            && filled($notifiable->routeNotificationFor('mail', $this))
        ) {
            $canaux[] = 'mail';
        }

        if (
            $notifiable instanceof \App\Models\User
            && $this->envoyerParPush($notifiable)
            && app(\App\Services\WebPush\WebPushService::class)->estConfigure()
            && $this->aDesAppareilsPush($notifiable)
        ) {
            $canaux[] = \App\Notifications\Channels\WebPushChannel::class;
        }

        return $canaux;
    }

    /**
     * Le push ne doit jamais empêcher la cloche et l'e-mail : si la table des abonnements
     * n'existe pas encore (migration non lancée), on l'ignore simplement.
     */
    private function aDesAppareilsPush(\App\Models\User $user): bool
    {
        try {
            return \App\Models\PushSubscription::where('user_id', $user->id)->exists();
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Contenu de la notification push, lu par le service worker (public/sw.js).
     */
    public function toWebPush(object $notifiable): array
    {
        return array_filter([
            'title' => $this->titre($notifiable),
            'body'  => \Illuminate\Support\Str::limit(trim(strip_tags($this->textePush($notifiable))), 180),
            'url'   => $this->url($notifiable) ?: url('/'),
            'icon'  => asset('assets/images/logo-yako.png'),
            'badge' => asset('assets/images/logo-yako.png'),
            'image' => $this->imagePush($notifiable),
            'tag'   => $this->type() . '-' . $this->id,
        ]);
    }

    public function toMail(object $notifiable): MailMessage
    {
        $nom = $this->nomDestinataire($notifiable);

        return (new MailMessage)
            ->subject($this->sujetMail($notifiable))
            ->view('emails.notification', [
                'headerSubtitle' => $this->sousTitreMail(),
                'titre'          => $this->titre($notifiable),
                'salutation'     => $nom ? "Bonjour {$nom}," : 'Bonjour,',
                'introduction'   => $this->message($notifiable),
                'lignes'         => $this->lignes($notifiable),
                'details'        => array_filter(
                    $this->details($notifiable),
                    static fn ($valeur) => $valeur !== null && $valeur !== ''
                ),
                'actionUrl'      => $this->url($notifiable),
                'actionTexte'    => $this->texteAction(),
                'couleur'        => $this->couleur(),
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return array_merge($this->donnees($notifiable), [
            'title'   => $this->titre($notifiable),
            'message' => $this->message($notifiable),
            'icon'    => $this->icone(),
            'color'   => $this->couleur(),
            'url'     => $this->url($notifiable),
            'type'    => $this->type(),
        ]);
    }

    // ------------------------------------------------------------------
    //  Helpers
    // ------------------------------------------------------------------

    protected function nomDestinataire(object $notifiable): ?string
    {
        if ($notifiable instanceof AnonymousNotifiable) {
            return null;
        }

        $agent = method_exists($notifiable, 'agent') ? $notifiable->agent : null;

        if ($agent) {
            return trim(($agent->prenom ?? '') . ' ' . ($agent->nom ?? '')) ?: null;
        }

        return $notifiable->name ?? null;
    }

    protected function date($valeur, string $format = 'd/m/Y'): ?string
    {
        if (! $valeur) {
            return null;
        }

        return $valeur instanceof \DateTimeInterface
            ? $valeur->format($format)
            : \Illuminate\Support\Carbon::parse($valeur)->format($format);
    }

    /** Le destinataire fait-il partie de l'équipe RH ? */
    protected function estRh(object $notifiable): bool
    {
        return method_exists($notifiable, 'hasAnyRole')
            && $notifiable->hasAnyRole(config('sirh.notifications.roles_rh', ['rh', 'admin']));
    }

    protected function nomAgent($agent): string
    {
        return $agent ? trim(($agent->prenom ?? '') . ' ' . ($agent->nom ?? '')) : '—';
    }
}
