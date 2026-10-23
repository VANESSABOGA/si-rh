<?php

namespace App\Notifications;

use App\Enums\StatutDemandeRh;
use App\Models\DemandeRh;

/**
 * Notifications du workflow « Demandes RH ».
 *
 * Événements :
 *  - creee_agent       → accusé de réception au collaborateur
 *  - creee_rh          → nouvelle demande à traiter (équipe RH)
 *  - prise_en_charge   → collaborateur
 *  - en_cours          → collaborateur
 *  - infos_demandees   → collaborateur (action requise)
 *  - validee           → collaborateur
 *  - rejetee           → collaborateur
 *  - cloturee          → collaborateur
 *  - affectee          → gestionnaire RH désigné
 *  - document_ajoute   → collaborateur
 *  - commentaire_agent → gestionnaire / équipe RH
 *  - commentaire_rh    → collaborateur
 */
class DemandeRhNotification extends BaseNotification
{
    public const EVENEMENTS = [
        'creee_agent', 'creee_rh', 'prise_en_charge', 'en_cours', 'infos_demandees',
        'validee', 'rejetee', 'cloturee', 'affectee', 'document_ajoute',
        'commentaire_agent', 'commentaire_rh',
    ];

    public function __construct(
        public DemandeRh $demande,
        public string $evenement,
        public ?string $commentaire = null,
    ) {
        if (! in_array($evenement, self::EVENEMENTS, true)) {
            throw new \InvalidArgumentException("Événement de demande RH inconnu : {$evenement}");
        }
    }

    private function versRh(): bool
    {
        return in_array($this->evenement, ['creee_rh', 'affectee', 'commentaire_agent'], true);
    }

    protected function type(): string
    {
        return 'demande_rh_' . $this->evenement;
    }

    protected function sousTitreMail(): string
    {
        return 'Demandes RH';
    }

    protected function icone(): string
    {
        return match ($this->evenement) {
            'validee', 'cloturee'                   => 'bx-check-circle',
            'rejetee'                               => 'bx-x-circle',
            'infos_demandees'                       => 'bx-help-circle',
            'document_ajoute'                       => 'bx-file',
            'commentaire_agent', 'commentaire_rh'   => 'bx-message-dots',
            default                                 => 'bx-folder-open',
        };
    }

    protected function couleur(): string
    {
        return match ($this->evenement) {
            'validee', 'cloturee'          => 'success',
            'rejetee'                      => 'danger',
            'infos_demandees', 'creee_rh'  => 'warning',
            default                        => 'info',
        };
    }

    protected function titre(object $notifiable): string
    {
        return match ($this->evenement) {
            'creee_agent'       => 'Votre demande RH a bien été enregistrée',
            'creee_rh'          => 'Nouvelle demande RH à traiter',
            'prise_en_charge'   => 'Votre demande RH a été prise en charge',
            'en_cours'          => 'Votre demande RH est en cours de traitement',
            'infos_demandees'   => 'Informations complémentaires demandées',
            'validee'           => 'Votre demande RH a été validée',
            'rejetee'           => 'Votre demande RH a été rejetée',
            'cloturee'          => 'Votre demande RH est clôturée',
            'affectee'          => 'Une demande RH vous a été affectée',
            'document_ajoute'   => 'Un document est disponible sur votre demande RH',
            'commentaire_agent' => 'Nouveau commentaire du collaborateur',
            'commentaire_rh'    => 'Nouveau commentaire du service RH',
        };
    }

    protected function sujetMail(object $notifiable): string
    {
        return $this->titre($notifiable) . ' — ' . $this->demande->reference;
    }

    protected function message(object $notifiable): string
    {
        $agent = $this->nomAgent($this->demande->agent);
        $type  = $this->demande->typeDemande?->libelle ?? 'demande RH';

        return match ($this->evenement) {
            'creee_agent'       => "Votre demande « {$type} » a été transmise au service RH. Vous serez informé(e) à chaque étape de son traitement.",
            'creee_rh'          => "{$agent} a soumis une nouvelle demande « {$type} ».",
            'prise_en_charge'   => "Votre demande « {$type} » a été prise en charge par un gestionnaire RH.",
            'en_cours'          => "Le traitement de votre demande « {$type} » a démarré.",
            'infos_demandees'   => "Le service RH a besoin d'informations complémentaires pour traiter votre demande « {$type} ».",
            'validee'           => "Votre demande « {$type} » a été validée.",
            'rejetee'           => "Votre demande « {$type} » n'a pas pu être acceptée.",
            'cloturee'          => "Votre demande « {$type} » est désormais clôturée.",
            'affectee'          => "La demande « {$type} » de {$agent} vous a été affectée pour traitement.",
            'document_ajoute'   => "Le service RH a déposé un ou plusieurs documents sur votre demande « {$type} ».",
            'commentaire_agent' => "{$agent} a ajouté un commentaire sur sa demande « {$type} ».",
            'commentaire_rh'    => "Le service RH a ajouté un commentaire sur votre demande « {$type} ».",
        };
    }

    protected function details(object $notifiable): array
    {
        $statut = $this->demande->statut instanceof StatutDemandeRh
            ? $this->demande->statut->libelle()
            : (string) $this->demande->statut;

        $libelleCommentaire = match ($this->evenement) {
            'rejetee'         => 'Motif du rejet',
            'infos_demandees' => 'Informations demandées',
            default           => 'Commentaire',
        };

        return [
            'Référence'            => $this->demande->reference,
            'Collaborateur'        => $this->versRh() ? $this->nomAgent($this->demande->agent) : null,
            'Type'                 => $this->demande->typeDemande?->libelle,
            'Objet'                => $this->demande->objet,
            'Statut'               => $statut,
            $libelleCommentaire    => $this->commentaire,
        ];
    }

    protected function texteAction(): string
    {
        return $this->versRh() ? 'Traiter la demande' : 'Consulter ma demande';
    }

    protected function url(object $notifiable): ?string
    {
        return $this->versRh()
            ? route('admin.demandes-rh.show', $this->demande->uuid)
            : route('mes-demandes-rh.show', $this->demande->uuid);
    }

    protected function donnees(object $notifiable): array
    {
        return [
            'demande_rh_id' => $this->demande->id,
            'reference'     => $this->demande->reference,
        ];
    }
}
