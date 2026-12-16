<?php

namespace App\Models\Evaluation;

use Illuminate\Database\Eloquent\Model;

/** Cran du barème de notation (1 à 4). Les points sur 100 sont calculés (RG-19). */
class Bareme extends Model
{
    protected $table = 'eval_baremes';

    protected $fillable = ['note', 'libelle', 'lecture'];

    protected $casts = ['note' => 'integer'];
}
