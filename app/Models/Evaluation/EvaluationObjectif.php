<?php

namespace App\Models\Evaluation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Notes et commentaires d'un objectif (onglet 4) : autoévaluation, évaluation N+1, pièce jointe DAICIC. */
class EvaluationObjectif extends Model
{
    protected $table = 'eval_evaluations_objectifs';

    protected $fillable = [
        'objectif_id', 'note_auto', 'commentaire_auto', 'note_n1', 'commentaire_n1', 'piece_jointe', 'piece_jointe_nom',
    ];

    protected $casts = [
        'note_auto' => 'integer',
        'note_n1'   => 'integer',
    ];

    public function objectif(): BelongsTo
    {
        return $this->belongsTo(Objectif::class);
    }
}
