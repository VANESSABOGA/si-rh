<?php

namespace App\Enums;

enum StatutDemandeConge: string
{
    case EN_ATTENTE_N1 = 'EN_ATTENTE_N1';
    case VALIDEE_N1    = 'VALIDEE_N1';
    case VALIDEE_RH    = 'VALIDEE_RH';
    case REJETEE_N1    = 'REJETEE_N1';
    case REJETEE_RH    = 'REJETEE_RH';
    case ANNULEE       = 'ANNULEE';

    public function label(): string
    {
        return match($this) {
            self::EN_ATTENTE_N1 => 'En attente N+1',
            self::VALIDEE_N1    => 'Validée N+1',
            self::VALIDEE_RH    => 'Validée RH',
            self::REJETEE_N1    => 'Rejetée N+1',
            self::REJETEE_RH    => 'Rejetée RH',
            self::ANNULEE       => 'Annulée',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::EN_ATTENTE_N1, self::VALIDEE_N1 => 'warning',
            self::VALIDEE_RH                      => 'success',
            self::REJETEE_N1, self::REJETEE_RH    => 'danger',
            self::ANNULEE                         => 'secondary',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [
            self::VALIDEE_RH, self::REJETEE_N1, self::REJETEE_RH, self::ANNULEE
        ]);
    }
}
