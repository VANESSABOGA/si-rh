<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use App\Services\WebPush\WebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Activation / désactivation des notifications push sur l'appareil de l'utilisateur.
 * Appelé en AJAX par le bloc « Notifications sur cet appareil » de la cloche.
 */
class PushAbonnementController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'endpoint'    => ['required', 'string', 'max:2000', 'starts_with:https://'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth'   => ['required', 'string', 'max:255'],
        ]);

        // Un même navigateur peut changer d'utilisateur : l'abonnement suit la personne connectée.
        PushSubscription::updateOrCreate(
            ['endpoint_hash' => PushSubscription::hash($donnees['endpoint'])],
            [
                'user_id'    => $request->user()->id,
                'endpoint'   => $donnees['endpoint'],
                'public_key' => $donnees['keys']['p256dh'],
                'auth_token' => $donnees['keys']['auth'],
                'navigateur' => mb_substr((string) $request->userAgent(), 0, 255),
            ]
        );

        return response()->json(['actif' => true]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->validate(['endpoint' => ['required', 'string', 'max:2000']]);

        PushSubscription::where('endpoint_hash', PushSubscription::hash($request->input('endpoint')))
            ->where('user_id', $request->user()->id)
            ->delete();

        return response()->json(['actif' => false]);
    }

    /**
     * Envoie une notification de test sur les appareils de l'utilisateur connecté.
     */
    public function test(Request $request, WebPushService $webPush): JsonResponse
    {
        $abonnements = PushSubscription::where('user_id', $request->user()->id)->get();

        $recus = $abonnements->filter(fn (PushSubscription $a) => $webPush->envoyer($a, [
            'title' => 'Notifications activées',
            'body'  => 'Vous recevrez ici les nouvelles actualités du SI-RH.',
            'url'   => route('actualites.index'),
            'icon'  => asset('assets/images/logo-yako.png'),
            'badge' => asset('assets/images/logo-yako.png'),
            'tag'   => 'sirh-test',
        ]))->count();

        return response()->json([
            'appareils' => $abonnements->count(),
            'envoyes'   => $recus,
        ], $recus > 0 ? 200 : 502);
    }
}
