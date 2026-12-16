<?php

namespace App\Models\Evaluation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** Objectif SMART d'une fiche (onglet 3). Un objectif imposé (RG-20) n'est modifiable par personne sur la fiche. */
class Objectif extends Model
{
    protected $table = 'eval_objectifs';

    protected $fillable = [
        'fiche_id', 'code', 'sous_dimension_code', 'axe_strategique_code', 'impose', 'objectif_impose_code',
        'libelle', 'indicateur', 'cible', 'echeance', 'cree_par', 'modifie_par',
    ];

    protected $casts = [
        'impose'   => 'boolean',
        'echeance' => 'date',
    ];

    public function fiche(): BelongsTo
    {
        return $this->belongsTo(Fiche::class);
    }

    public function evaluation(): HasOne
    {
        return $this->hasOne(EvaluationObjectif::class);
    }

    /** Résumé lisible pour le journal d'audit. */
    public function resume(): string
    {
        return "{$this->code} [{$this->sous_dimension_code}] {$this->libelle} — KPI : {$this->indicateur} — cible : {$this->cible} — échéance : "
            . optional($this->echeance)->format('d/m/Y') . ' — rattachement : ' . ($this->axe_strategique_code ?? '—');
    }
}
