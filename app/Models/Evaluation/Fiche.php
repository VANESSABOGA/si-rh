<?php

namespace App\Models\Evaluation;

use App\Models\Agent;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Fiche d'objectifs et d'évaluation d'un collaborateur pour une campagne (onglets 3 et 4).
 * Les statuts suivent l'onglet 7 du template ; le lot 2 couvre la fixation des objectifs.
 */
class Fiche extends Model
{
    protected $table = 'eval_fiches';

    public const OBJ_BROUILLON = 'OBJ_BROUILLON';
    public const OBJ_SOUMIS    = 'OBJ_SOUMIS';
    public const OBJ_VALIDES   = 'OBJ_VALIDES';
    public const AUTOEVAL_EN_COURS = 'AUTOEVAL_EN_COURS';
    public const AUTOEVAL_SOUMISE  = 'AUTOEVAL_SOUMISE';
    public const EVAL_N1_SOUMISE   = 'EVAL_N1_SOUMISE';

    /** Statuts de la phase d'évaluation (lot 3). */
    public const PHASE_EVALUATION = [self::AUTOEVAL_EN_COURS, self::AUTOEVAL_SOUMISE, self::EVAL_N1_SOUMISE];

    public const LIBELLES_STATUT = [
        self::OBJ_BROUILLON     => 'Objectifs en cours de saisie',
        self::OBJ_SOUMIS        => 'Objectifs soumis au N+1',
        self::OBJ_VALIDES       => 'Objectifs validés',
        self::AUTOEVAL_EN_COURS => 'Autoévaluation en cours',
        self::AUTOEVAL_SOUMISE  => 'Autoévaluation soumise, évaluation N+1 en cours',
        self::EVAL_N1_SOUMISE   => 'Évaluation N+1 soumise',
    ];

    public const LIBELLES_COURTS = [
        self::OBJ_BROUILLON     => 'En saisie',
        self::OBJ_SOUMIS        => 'Soumise au N+1',
        self::OBJ_VALIDES       => 'Objectifs validés',
        self::AUTOEVAL_EN_COURS => 'Autoévaluation',
        self::AUTOEVAL_SOUMISE  => 'Évaluation N+1',
        self::EVAL_N1_SOUMISE   => 'Évaluée',
    ];

    protected $fillable = [
        'campagne_id', 'agent_id', 'evaluateur_id', 'matricule', 'nom_complet', 'poste', 'direction',
        'categorie_poste', 'categorie_libelle', 'statut', 'soumise_le', 'renvoyee_le', 'commentaire_renvoi',
        'date_fixation', 'validee_par',
        'autoeval_ouverte_le', 'autoeval_soumise_le', 'eval_n1_soumise_le', 'eval_n1_par', 'date_evaluation', 'plan_developpement',
    ];

    protected $casts = [
        'soumise_le'    => 'datetime',
        'renvoyee_le'   => 'datetime',
        'date_fixation'       => 'date',
        'autoeval_ouverte_le' => 'datetime',
        'autoeval_soumise_le' => 'datetime',
        'eval_n1_soumise_le'  => 'datetime',
        'date_evaluation'     => 'date',
    ];

    public function campagne(): BelongsTo
    {
        return $this->belongsTo(Campagne::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function evaluateur(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'evaluateur_id');
    }

    public function valideePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validee_par');
    }

    public function objectifs(): HasMany
    {
        return $this->hasMany(Objectif::class)->orderBy('id');
    }

    public function historique(): HasMany
    {
        return $this->hasMany(Historique::class)->orderByDesc('id');
    }

    public function getLibelleStatutAttribute(): string
    {
        return self::LIBELLES_STATUT[$this->statut] ?? $this->statut;
    }

    public function getLibelleCourtAttribute(): string
    {
        return self::LIBELLES_COURTS[$this->statut] ?? $this->statut;
    }

    public function objectifsVerrouilles(): bool
    {
        return ! in_array($this->statut, [self::OBJ_BROUILLON, self::OBJ_SOUMIS], true);   // RG-18
    }

    public function enEvaluation(): bool
    {
        return in_array($this->statut, self::PHASE_EVALUATION, true);
    }

    public function evalN1Par(): BelongsTo
    {
        return $this->belongsTo(User::class, 'eval_n1_par');
    }

    /** Barème de la copie figée : note => [libelle, lecture, points]. */
    public function bareme(): Collection
    {
        return collect($this->campagne->referentiel['bareme'] ?? [])->keyBy('note');
    }

    /** Dimensions de la copie figée de la campagne, avec leurs sous-dimensions. */
    public function dimensions(): array
    {
        return $this->campagne->referentiel['dimensions'] ?? [];
    }

    /** Sous-dimensions de la copie figée, indexées par code, enrichies de leur dimension. */
    public function sousDimensions(): Collection
    {
        return collect($this->dimensions())->flatMap(fn ($d) => collect($d['sous_dimensions'])->map(fn ($s) => $s + [
            'dimension_code'    => $d['code'],
            'dimension_libelle' => $d['libelle'],
        ]))->keyBy('code');
    }

    /** Objectifs stratégiques de la copie figée, indexés par code. */
    public function axes(): Collection
    {
        return collect($this->campagne->referentiel['axes_strategiques'] ?? [])->keyBy('code');
    }

    public function parametre(string $code, float $defaut): float
    {
        return (float) ($this->campagne->referentiel['parametres'][$code] ?? $defaut);
    }

    public function scopeDeLaCampagneOuverte($query)
    {
        return $query->whereHas('campagne', fn ($q) => $q->where('statut', Campagne::OUVERTE));
    }
}
