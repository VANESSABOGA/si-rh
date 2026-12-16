<?php

namespace App\Models\Evaluation;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Campagne annuelle d'objectifs et d'évaluation.
 * referentiel = copie figée des paramètres à l'ouverture (RG-03) : les calculs de la
 * campagne lisent toujours cette copie, jamais les référentiels en cours.
 */
class Campagne extends Model
{
    protected $table = 'eval_campagnes';

    public const PREPARATION = 'PREPARATION';
    public const OUVERTE     = 'OUVERTE';
    public const CLOTUREE    = 'CLOTUREE';

    public const LIBELLES_STATUT = [
        self::PREPARATION => 'En préparation',
        self::OUVERTE     => 'Ouverte',
        self::CLOTUREE    => 'Clôturée',
    ];

    protected $fillable = [
        'exercice', 'libelle',
        'date_ouverture_objectifs', 'date_cloture_objectifs', 'date_ouverture_eval', 'date_cloture_eval',
        'statut', 'referentiel', 'ouverte_le', 'ouverte_par', 'cloturee_le', 'cloturee_par',
    ];

    protected $casts = [
        'exercice'                 => 'integer',
        'date_ouverture_objectifs' => 'date',
        'date_cloture_objectifs'   => 'date',
        'date_ouverture_eval'      => 'date',
        'date_cloture_eval'        => 'date',
        'referentiel'              => 'array',
        'ouverte_le'               => 'datetime',
        'cloturee_le'              => 'datetime',
    ];

    public function ouvertePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ouverte_par');
    }

    public function clotureePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cloturee_par');
    }

    public function fiches(): HasMany
    {
        return $this->hasMany(Fiche::class);
    }

    public function estModifiable(): bool
    {
        return $this->statut === self::PREPARATION;
    }

    public function getLibelleStatutAttribute(): string
    {
        return self::LIBELLES_STATUT[$this->statut] ?? $this->statut;
    }
}
