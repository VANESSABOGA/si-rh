<?php

/*
|--------------------------------------------------------------------------
| SI-RH — Paramètres des notifications (emails + applicatives)
|--------------------------------------------------------------------------
|
| Toutes les adresses étaient auparavant codées en dur dans les contrôleurs
| (rh@yakoafrica.com, vanessa.boga@..., perol.kouletio@...). Elles sont
| désormais centralisées ici et pilotées par le .env.
|
*/

$liste = static fn (?string $valeur): array => array_values(array_filter(
    array_map('trim', explode(',', (string) $valeur)),
    static fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL)
));

return [

    'notifications' => [

        // Désactive uniquement le canal email (les notifications applicatives restent actives).
        'mail_actif' => (bool) env('SIRH_NOTIFICATIONS_MAIL', true),

        // Rôles Spatie considérés comme "équipe RH" (destinataires des workflows RH).
        // Les rôles inexistants en base sont ignorés automatiquement.
        'roles_rh' => array_values(array_filter(array_map('trim', explode(',', env('SIRH_ROLES_RH', 'rh,admin'))))),

        // Rôles Spatie de la conformité (destinataires des déclarations de conflits).
        'roles_conformite' => array_values(array_filter(array_map('trim', explode(',', env('SIRH_ROLES_CONFORMITE', 'conformite,compliance'))))),

        // Nombre de notifications affichées dans la cloche du header.
        'limite_cloche' => (int) env('SIRH_NOTIFICATIONS_CLOCHE', 8),
    ],

    /*
    | Notifications push (navigateur). Clés générées par : php artisan sirh:webpush-cles
    | Le site doit être servi en HTTPS (ou sur localhost) pour que les navigateurs les acceptent.
    */
    'webpush' => [
        'actif'       => (bool) env('SIRH_WEBPUSH', true),
        'public_key'  => env('VAPID_PUBLIC_KEY'),
        'private_key' => env('VAPID_PRIVATE_KEY'),
        'subject'     => env('VAPID_SUBJECT', 'mailto:' . env('MAIL_FROM_ADDRESS', 'rh@yakoafricassur.com')),
        // Durée de conservation par le service push si l'appareil est hors ligne (secondes).
        'ttl'         => (int) env('SIRH_WEBPUSH_TTL', 86400),
    ],

    'emails' => [
        // Boîtes génériques (séparées par des virgules dans le .env).
        'rh'          => $liste(env('SIRH_EMAILS_RH', '')),
        'conformite'  => $liste(env('SIRH_EMAILS_CONFORMITE', '')),
        'contact_rh'  => $liste(env('SIRH_EMAIL_CONTACT_RH', env('SIRH_EMAILS_RH', ''))),

        // Copies du mail de bienvenue (onboarding).
        'bienvenue_cc'  => $liste(env('SIRH_EMAILS_BIENVENUE_CC', '')),
        'bienvenue_bcc' => $liste(env('SIRH_EMAILS_BIENVENUE_BCC', '')),

        // DEV / RECETTE UNIQUEMENT : si renseigné, TOUS les emails sont redirigés
        // vers cette adresse (remplace les adresses de test codées en dur).
        // Ignoré automatiquement en production.
        'rediriger_vers' => env('MAIL_REDIRECT_TO'),
    ],
];
