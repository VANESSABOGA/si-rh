<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeConge extends Model
{
    protected $table = 'types_conges';

    protected $fillable = [
        'code',
        'libelle',
        'nb_jours_par_an',
        'justificatif_requis',
        'decompte_jours_ouvres',
        'actif',
    ];

    protected $casts = [
        'justificatif_requis'   => 'boolean',
        'decompte_jours_ouvres' => 'boolean',
        'actif'                 => 'boolean',
    ];

    // Codes standards utilisés par la logique métier (voir DemandeCongeController)
    public const CP          = 'CP';
    public const MALADIE     = 'MALADIE';
    public const MATERNITE   = 'MATERNITE';
    public const PATERNITE   = 'PATERNITE';
    public const PERMISSIONS   = 'PERMISSIONS';
    public const AUTRES      = 'AUTRES';


    public function demandes(): HasMany
    {
        return $this->hasMany(DemandeConge::class, 'type_conge_id');
    }

    public function soldes(): HasMany
    {
        return $this->hasMany(SoldeConge::class, 'type_conge_id');
    }

    /** Un type "sans solde" (ex: maladie) n'est jamais bloqué par manque de jours */
    public function gereUnSolde(): bool
    {
        return !is_null($this->nb_jours_par_an);
    }
}
