<?php

namespace App\Models\Evaluation;

use Illuminate\Database\Eloquent\Model;

/** Tranche de performance, déterminée par sa borne basse sur le score global /100 (RG-13). */
class Tranche extends Model
{
    protected $table = 'eval_tranches';

    protected $fillable = ['code', 'libelle', 'borne_min', 'equivalence', 'ordre'];

    protected $casts = ['borne_min' => 'float', 'ordre' => 'integer'];
}
