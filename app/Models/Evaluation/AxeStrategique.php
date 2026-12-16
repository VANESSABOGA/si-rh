<?php

namespace App\Models\Evaluation;

use Illuminate\Database\Eloquent\Model;

/** Objectif stratégique de l'exercice auquel chaque objectif individuel est rattaché (critère R). */
class AxeStrategique extends Model
{
    protected $table = 'eval_axes_strategiques';

    protected $fillable = ['code', 'exercice', 'axe', 'chantier', 'actif'];

    protected $casts = ['exercice' => 'integer', 'actif' => 'boolean'];

    public function getLibelleListeAttribute(): string
    {
        return "{$this->code} – {$this->chantier}";
    }
}
