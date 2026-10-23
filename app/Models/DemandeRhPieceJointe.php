<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemandeRhPieceJointe extends Model
{
    protected $table = 'demande_rh_pieces_jointes';
    // Disque privé dédié — à déclarer dans config/filesystems.php,
    // ex: 'demandes_rh' => ['driver' => 'local', 'root' => storage_path('app/private/demandes-rh'), 'visibility' => 'private']
    public const DISQUE = 'demandes_rh';

    protected $fillable = [
        'demande_rh_id',
        'nom_original',
        'nom_stockage',
        'mime_type',
        'taille',
        'chemin',
        'depose_par_collaborateur',
        'uploaded_by',
    ];

    protected $casts = [
        'depose_par_collaborateur' => 'boolean',
        'taille' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $piece) {
            $piece->uuid ??= (string) Str::uuid();
        });
    }

    public function demandeRh(): BelongsTo
    {
        return $this->belongsTo(DemandeRh::class);
    }


    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'uploaded_by');
    }

    public function tailleLisible(): string
    {
        $unites = ['o', 'Ko', 'Mo', 'Go'];
        $taille = $this->taille;
        $i = 0;

        while ($taille >= 1024 && $i < count($unites) - 1) {
            $taille /= 1024;
            $i++;
        }

        return round($taille, 1) . ' ' . $unites[$i];
    }

    public function existeSurDisque(): bool
    {
        return Storage::disk(self::DISQUE)->exists($this->chemin);
    }



    /**
     * Demande RH à laquelle appartient la pièce jointe.
     */
    public function demande(): BelongsTo
    {
        return $this->belongsTo(DemandeRh::class, 'demande_rh_id', 'id');
    }

    /**
     * Utilisateur ayant déposé la pièce jointe.
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'id');
    }

    public function deposant()
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'id');
    }
}
