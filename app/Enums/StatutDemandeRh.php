<?php

namespace App\Enums;

enum StatutDemandeRh: string
{
    case Soumise = 'soumise';
    case ATraiter = 'a_traiter';
    case EnCours = 'en_cours';
    case InfosDemandees = 'infos_demandees';
    case Validee = 'validee';
    case Rejetee = 'rejetee';
    case Cloturee = 'cloturee';

    public function libelle(): string
    {
        return match ($this) {
            self::Soumise => 'Soumise',
            self::ATraiter => 'À traiter',
            self::EnCours => 'En cours de traitement',
            self::InfosDemandees => 'Informations complémentaires demandées',
            self::Validee => 'Validée',
            self::Rejetee => 'Rejetée',
            self::Cloturee => 'Clôturée',
        };
    }

    /**
     * Couleur Bootstrap/badge à utiliser côté vue (charte rh-badge-*).
     */
    public function couleur(): string
    {
        return match ($this) {
            self::Soumise => 'secondary',
            self::ATraiter => 'info',
            self::EnCours => 'primary',
            self::InfosDemandees => 'warning',
            self::Validee => 'success',
            self::Rejetee => 'danger',
            self::Cloturee => 'dark',
        };
    }

    /**
     * Statuts considérés comme "actifs" (dossier non terminé), utile pour les compteurs dashboard.
     */
    public function estEnCours(): bool
    {
        return in_array($this, [
            self::Soumise,
            self::ATraiter,
            self::EnCours,
            self::InfosDemandees,
        ], true);
    }

    /**
     * Statuts terminaux : plus aucune action possible dessus.
     */
    public function estTerminal(): bool
    {
        return in_array($this, [self::Rejetee, self::Cloturee], true);
    }

    /**
     * Transitions de statut autorisées depuis l'état courant.
     * Centralise la machine à états pour éviter des changements de statut incohérents
     * dispersés dans plusieurs contrôleurs.
     *
     * @return StatutDemandeRh[]
     */
    public function transitionsAutorisees(): array
    {
        return match ($this) {
            self::Soumise => [self::ATraiter, self::Rejetee],
            self::ATraiter => [self::EnCours, self::InfosDemandees, self::Rejetee],
            self::EnCours => [self::InfosDemandees, self::Validee, self::Rejetee],
            self::InfosDemandees => [self::EnCours, self::Rejetee],
            self::Validee => [self::Cloturee],
            self::Rejetee => [],
            self::Cloturee => [],
        };
    }

    public function peutTransitionnerVers(self $nouveauStatut): bool
    {
        return in_array($nouveauStatut, $this->transitionsAutorisees(), true);
    }
}
