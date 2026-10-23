<?php

namespace App\Enums;

enum PrioriteDemandeRh: string
{
    case Basse = 'basse';
    case Normale = 'normale';
    case Haute = 'haute';
    case Urgente = 'urgente';

    public function libelle(): string
    {
        return match ($this) {
            self::Basse => 'Basse',
            self::Normale => 'Normale',
            self::Haute => 'Haute',
            self::Urgente => 'Urgente',
        };
    }

    public function couleur(): string
    {
        return match ($this) {
            self::Basse => 'secondary',
            self::Normale => 'primary',
            self::Haute => 'warning',
            self::Urgente => 'danger',
        };
    }
}
