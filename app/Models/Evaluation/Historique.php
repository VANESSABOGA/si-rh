<?php

namespace App\Models\Evaluation;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * Journal d'audit du module (RG-16) : une ligne par changement de statut, d'objectif ou d'évaluateur.
 * Les lignes ne peuvent être ni modifiées ni supprimées depuis l'application.
 */
class Historique extends Model
{
    protected $table = 'eval_historique';

    public const UPDATED_AT = null;

    protected $fillable = [
        'fiche_id', 'entite', 'entite_id', 'champ', 'ancienne_valeur', 'nouvelle_valeur', 'user_id', 'motif',
    ];

    protected $casts = ['created_at' => 'datetime'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException("Le journal d'audit n'est pas modifiable (RG-16)."));
        static::deleting(fn () => throw new LogicException("Le journal d'audit n'est pas modifiable (RG-16)."));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function noter(?int $ficheId, string $entite, ?int $entiteId, string $champ, $ancienne, $nouvelle, ?int $userId, ?string $motif = null): self
    {
        return self::create([
            'fiche_id'        => $ficheId,
            'entite'          => $entite,
            'entite_id'       => $entiteId,
            'champ'           => $champ,
            'ancienne_valeur' => $ancienne,
            'nouvelle_valeur' => $nouvelle,
            'user_id'         => $userId,
            'motif'           => $motif,
        ]);
    }
}
