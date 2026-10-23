<?php

namespace App\Models;

use App\Enums\StatutDemandeConge;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class DemandeConge extends Model
{
    use SoftDeletes;

    protected $table = 'demandes_conges';

    protected $fillable = [
        // 'uuid',
        'reference',
        'agent_id', 'type_conge_id',
        'date_debut', 'date_fin',
        'nb_jours',
        'depassement_solde',
        'solde_avant',
        'solde_apres',
        'motif',
        'piece_jointe',
        'statut',

        // Validation N+1
        'manager_id', 'manager_valide_le', 'manager_commentaire',

        // Validation RH
        'rh_id', 'rh_valide_le', 'rh_commentaire',

        // Rejet
        'rejete_par_id', 'rejete_le', 'motif_rejet',

        // Annulation
        'annule_le', 'motif_annulation',
    ];

    protected $casts = [
        'date_debut'         => 'date',
        'date_fin'           => 'date',
        'nb_jours'           => 'decimal:1',
        'solde_avant'        => 'decimal:1',
        'solde_apres'        => 'decimal:1',
        'depassement_solde'  => 'boolean',
        'manager_valide_le'  => 'datetime',
        'rh_valide_le'       => 'datetime',
        'rejete_le'          => 'datetime',
        'annule_le'          => 'datetime',
        'statut'             => StatutDemandeConge::class,
    ];

    protected static function booted(): void
    {
        static::creating(function (self $d) {
            $d->uuid      ??= (string) Str::uuid();
            $d->reference ??= 'CONGE-' . date('Y') . '-' . str_pad(
                (self::whereYear('created_at', date('Y'))->count() + 1),
                4, '0', STR_PAD_LEFT
            );
        });
    }

    // ---------- Relations ----------

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    public function typeConge(): BelongsTo
    {
        return $this->belongsTo(TypeConge::class, 'type_conge_id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'manager_id');
    }

    public function rh(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'rh_id');
    }

    public function rejetePar(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'rejete_par_id');
    }

    // ---------- Scopes ----------

    public function scopeEnAttente($q)
    {
        return $q->whereIn('statut', [
            StatutDemandeConge::EN_ATTENTE_N1->value,
            StatutDemandeConge::VALIDEE_N1->value,
        ]);
    }

    public function scopePourAgent($q, int $agentId)
    {
        return $q->where('agent_id', $agentId);
    }

    // ---------- Accessors ----------

    public function getEstModifiableAttribute(): bool
    {
        return $this->statut === StatutDemandeConge::EN_ATTENTE_N1;
    }

    public function getEstAnnulableAttribute(): bool
    {
        return in_array($this->statut, [
            StatutDemandeConge::EN_ATTENTE_N1,
            StatutDemandeConge::VALIDEE_N1,
        ]);
    }
}
