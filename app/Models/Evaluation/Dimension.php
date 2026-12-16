<?php

namespace App\Models\Evaluation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Dimension évaluée (VC, BO, PD) et sa pondération dans le score global. */
class Dimension extends Model
{
    protected $table = 'eval_dimensions';

    protected $fillable = ['code', 'libelle', 'definition', 'description', 'ponderation', 'ordre', 'actif'];

    protected $casts = ['ponderation' => 'float', 'actif' => 'boolean', 'ordre' => 'integer'];

    public function sousDimensions(): HasMany
    {
        return $this->hasMany(SousDimension::class, 'dimension_id')->orderBy('ordre');
    }
}
