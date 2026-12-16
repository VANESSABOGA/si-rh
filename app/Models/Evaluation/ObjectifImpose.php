<?php

namespace App\Models\Evaluation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Objectif créé d'office dans les fiches des populations ciblées (RG-20),
 * ni modifiable ni supprimable par le collaborateur ou le N+1.
 * populations = codes des catégories hiérarchiques (rangs_hierarchiques.code).
 */
class ObjectifImpose extends Model
{
    protected $table = 'eval_objectifs_imposes';

    protected $fillable = [
        'code', 'sous_dimension_id', 'axe_strategique_id', 'populations',
        'libelle', 'indicateur', 'cible', 'echeance', 'actif',
    ];

    protected $casts = ['populations' => 'array', 'actif' => 'boolean'];

    public function sousDimension(): BelongsTo
    {
        return $this->belongsTo(SousDimension::class, 'sous_dimension_id');
    }

    public function axeStrategique(): BelongsTo
    {
        return $this->belongsTo(AxeStrategique::class, 'axe_strategique_id');
    }
}
