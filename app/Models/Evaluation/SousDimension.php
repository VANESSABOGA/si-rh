<?php

namespace App\Models\Evaluation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Sous-dimension (VC-01…PD-03) et son poids dans sa dimension. */
class SousDimension extends Model
{
    protected $table = 'eval_sous_dimensions';

    protected $fillable = ['code', 'dimension_id', 'libelle', 'description', 'poids', 'ordre', 'actif'];

    protected $casts = ['poids' => 'float', 'actif' => 'boolean', 'ordre' => 'integer'];

    public function dimension(): BelongsTo
    {
        return $this->belongsTo(Dimension::class, 'dimension_id');
    }
}
