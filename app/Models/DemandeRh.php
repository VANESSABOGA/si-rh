<?php

namespace App\Models;

use App\Enums\PrioriteDemandeRh;
use App\Enums\StatutDemandeRh;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;

class DemandeRh extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'demandes_rh';



    protected $fillable = [
        'agent_id',
        'type_demande_id',
        'objet',
        'description',
        'donnees',
        'statut',
        'priorite',
        'date_demande',
        'date_prise_en_charge',
        'date_traitement',
        'date_cloture',
        'service_responsable_id',
        'traite_par',
        'valide_par',
        'motif_rejet',
        'commentaire_rh',
    ];

    protected $casts = [
        'donnees' => 'array',
        'statut' => StatutDemandeRh::class,
        'priorite' => PrioriteDemandeRh::class,
        'date_demande' => 'datetime',
        'date_prise_en_charge' => 'datetime',
        'date_traitement' => 'datetime',
        'date_cloture' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $demande) {
            $demande->uuid ??= (string) Str::uuid();
            $demande->reference ??= self::genererReference();
            $demande->statut ??= StatutDemandeRh::Soumise;
            $demande->priorite ??= PrioriteDemandeRh::Normale;
            $demande->date_demande ??= now();
        });
    }

    /**
     * Génère une référence métier unique du type DRH-2026-000001.
     * Utilise un verrou de table pour éviter toute collision en cas de créations concurrentes.
     */
    public static function genererReference(): string
    {
        $annee = now()->format('Y');

        return DB::transaction(function () use ($annee) {
            $dernierNumero = self::withTrashed()
                ->where('reference', 'like', "DRH-{$annee}-%")
                ->lockForUpdate()
                ->selectRaw("MAX(CAST(SUBSTRING(reference, -6) AS UNSIGNED)) as max_num")
                ->value('max_num');

            $prochainNumero = ($dernierNumero ?? 0) + 1;

            return sprintf('DRH-%s-%06d', $annee, $prochainNumero);
        });
    }


    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id', 'id');
    }

    public function typeDemande(): BelongsTo
    {
        return $this->belongsTo(TypeDemandeRh::class, 'type_demande_id');
    }

    public function serviceResponsable(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_responsable_id');
    }

    public function traitePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traite_par','id');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par','id');
    }

    public function historiques(): HasMany
    {
        return $this->hasMany(DemandeRhHistorique::class)->orderByDesc('created_at');
    }

    public function piecesJointes(): HasMany
    {
        return $this->hasMany(DemandeRhPieceJointe::class, 'demande_rh_id');
    }

    public function piecesJointesCollaborateur(): HasMany
    {
        return $this->piecesJointes()->where('depose_par_collaborateur', true);
    }

    public function piecesJointesRh(): HasMany
    {
        return $this->piecesJointes()->where('depose_par_collaborateur', false);
    }

    public function estEnCours(): bool
    {
        return $this->statut->estEnCours();
    }

    public function estEnRetard(): bool
    {
        if (!$this->statut->estEnCours() || !$this->typeDemande?->delai_traitement) {
            return false;
        }

        return $this->date_demande
            ->addDays($this->typeDemande->delai_traitement)
            ->isPast();
    }

    public function scopePourAgent($query, int $agentId)
    {
        return $query->where('agent_id', $agentId);
    }

    public function scopeAvecStatut($query, StatutDemandeRh $statut)
    {
        return $query->where('statut', $statut);
    }
}
