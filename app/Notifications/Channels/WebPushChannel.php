<?php

namespace App\Notifications\Channels;

use App\Models\PushSubscription;
use App\Services\WebPush\WebPushService;
use Illuminate\Notifications\Notification;

/**
 * Canal « push navigateur » : envoie toWebPush() à tous les appareils
 * sur lesquels l'utilisateur a activé les notifications.
 */
class WebPushChannel
{
    public function __construct(private WebPushService $webPush)
    {
    }

    public function send(object $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toWebPush') || ! $this->webPush->estConfigure()) {
            return;
        }

        $message = $notification->toWebPush($notifiable);

        PushSubscription::query()
            ->where('user_id', $notifiable->getKey())
            ->get()
            ->each(fn (PushSubscription $abonnement) => $this->webPush->envoyer($abonnement, $message));
    }
}
