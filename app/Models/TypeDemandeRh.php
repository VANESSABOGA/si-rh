<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class TypeDemandeRh extends Model
{
    use HasFactory;

    protected $table = 'types_demandes_rh';
    // Codes techniques stables — à référencer dans le code plutôt que le libellé,
    // qui peut être modifié en base sans casser la logique métier.
    public const ATTESTATION_TRAVAIL = 'attestation_travail';
    public const CERTIFICAT_TRAVAIL = 'certificat_travail';
    public const BULLETINS_PAIE = 'bulletins_paie';
    public const COURRIER_ADMINISTRATIF = 'courrier_administratif';
    public const DOCUMENT_RH = 'document_rh';
    public const MODIFICATION_INFOS_PERSONNELLES = 'modification_infos_personnelles';
    public const AUTRE = 'autre';

    protected $fillable = [
        'code',
        'libelle',
        'description',
        'service_id',
        'necessite_validation',
        'delai_traitement',
        'actif',
    ];

    protected $casts = [
        'necessite_validation' => 'boolean',
        'actif' => 'boolean',
        'delai_traitement' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $type) {
            $type->uuid ??= (string) Str::uuid();
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function demandes(): HasMany
    {
        return $this->hasMany(DemandeRh::class, 'type_demande_id');
    }

    public function scopeActifs($query)
    {
        return $query->where('actif', true);
    }
}
