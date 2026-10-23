<?php

namespace App\Notifications;

use App\Models\Agent;

/** → nouvel agent : invitation à se connecter au SI-RH (remplace le HTML codé en dur). */
class BienvenueCompteAgent extends BaseNotification
{
    public function __construct(public Agent $agent) {}

    protected function type(): string { return 'bienvenue_agent'; }
    protected function icone(): string { return 'bx-party'; }
    protected function couleur(): string { return 'success'; }
    protected function texteAction(): string { return 'Se connecter à mon espace'; }

    protected function titre(object $notifiable): string
    {
        return 'Bienvenue chez YAKO AFRICA ASSURANCES VIE';
    }

    protected function sujetMail(object $notifiable): string
    {
        return 'Bienvenue dans le SI-RH YAKO AFRICA ASSURANCES VIE';
    }

    protected function message(object $notifiable): string
    {
        return 'Toute l\'équipe est ravie de vous accueillir. Votre espace agent est prêt : connectez-vous pour finaliser votre dossier administratif.';
    }

    protected function details(object $notifiable): array
    {
        return [
            'Matricule'          => $this->agent->matricule,
            'Identifiant (email)' => $notifiable->routeNotificationFor('mail', $this),
        ];
    }

    protected function lignes(object $notifiable): array
    {
        return [
            'Dès votre première connexion : vérifiez et complétez vos informations personnelles, renseignez vos contacts d\'urgence et consultez vos documents d\'intégration.',
            'En cas de difficulté de connexion, rapprochez-vous du département RH ou de votre responsable hiérarchique.',
        ];
    }

    protected function url(object $notifiable): ?string
    {
        return route('login');
    }
}
