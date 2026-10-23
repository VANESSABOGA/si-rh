<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemandeRhHistorique extends Model
{
    public $timestamps = false; // seule created_at existe (pas d'updated_at, un historique ne se modifie pas)

    protected $fillable = [
        'demande_rh_id',
        'ancien_statut',
        'nouveau_statut',
        'action',
        'commentaire',
        'user_id',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $historique) {
            $historique->created_at ??= now();
        });
    }

    public function demandeRh(): BelongsTo
    {
        return $this->belongsTo(DemandeRh::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
