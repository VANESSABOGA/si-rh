<?php

namespace App\Notifications;

use App\Models\Agent;
use App\Models\Carriere;

/** → agent : un événement de carrière a été enregistré (promotion, mutation…). */
class CarriereMiseAJour extends BaseNotification
{
    public const LIBELLES = [
        'promotion'               => 'Promotion',
        'mutation'                => 'Mutation',
        'changement_poste'        => 'Changement de poste',
        'changement_role'         => 'Changement de rôle',
        'changement_statut'       => 'Changement de statut',
        'reorganisation'          => 'Réorganisation',
        'changement_type_contrat' => 'Changement de type de contrat',
        'formation'               => 'Formation',
        'certification'           => 'Certification',
        'detachement'             => 'Détachement',
    ];

    public function __construct(public Agent $agent, public Carriere $carriere) {}

    private function libelle(): string
    {
        return self::LIBELLES[$this->carriere->type_carriere]
            ?? ucfirst(str_replace('_', ' ', (string) $this->carriere->type_carriere));
    }

    protected function type(): string { return 'carriere_' . $this->carriere->type_carriere; }
    protected function icone(): string { return 'bx-trending-up'; }
    protected function couleur(): string { return 'success'; }
    protected function texteAction(): string { return 'Voir ma fiche agent'; }

    protected function titre(object $notifiable): string
    {
        return "Évolution de carrière : {$this->libelle()}";
    }

    protected function message(object $notifiable): string
    {
        return "Un événement de carrière ({$this->libelle()}) vous concernant a été enregistré par la Direction des Ressources Humaines.";
    }

    protected function details(object $notifiable): array
    {
        $c = $this->carriere->loadMissing(['direction', 'departement', 'poste']);

        return [
            'Type'          => $this->libelle(),
            'Direction'     => $c->direction?->libelle,
            'Département'   => $c->departement?->libelle,
            'Poste'         => $c->poste?->libelle,
            'Statut'        => $this->carriere->type_carriere === 'changement_statut' ? $c->statut : null,
            'Date d\'effet' => $this->date($c->date_effet),
        ];
    }

    protected function url(object $notifiable): ?string
    {
        return route('ficheAgent');
    }

    protected function donnees(object $notifiable): array
    {
        return ['agent_id' => $this->agent->id, 'carriere_id' => $this->carriere->id];
    }
}
