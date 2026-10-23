<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoldeConge extends Model
{
    protected $table = 'soldes_conges';

    protected $fillable = [
        'agent_id',
        'type_conge_id',
        'annee',
        'solde_initial',
        'solde_utilise',
        'solde_reporte',
    ];

    protected $casts = [
        'solde_initial' => 'decimal:1',
        'solde_utilise' => 'decimal:1',
        'solde_reporte' => 'decimal:1',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    public function typeConge(): BelongsTo
    {
        return $this->belongsTo(TypeConge::class, 'type_conge_id');
    }

    public function getSoldeRestantAttribute(): float
    {
        return (float) ($this->solde_initial + $this->solde_reporte - $this->solde_utilise);
    }
}
