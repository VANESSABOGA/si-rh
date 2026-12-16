<?php

namespace App\Models\Evaluation;

use Illuminate\Database\Eloquent\Model;

/** Paramètre général du module (P_NOTE_MAX, P_SEUIL_ECART…). */
class Parametre extends Model
{
    protected $table = 'eval_parametres';

    protected $fillable = ['code', 'libelle', 'valeur', 'commentaire'];

    protected $casts = ['valeur' => 'float'];

    public const NOTE_MIN   = 'P_NOTE_MIN';
    public const NOTE_MAX   = 'P_NOTE_MAX';
    public const SEUIL_ECART = 'P_SEUIL_ECART';
    public const NB_OBJ_MIN = 'P_NB_OBJ_MIN';
    public const NB_OBJ_MAX = 'P_NB_OBJ_MAX';

    public static function valeur(string $code, float $defaut = 0): float
    {
        return (float) (static::where('code', $code)->value('valeur') ?? $defaut);
    }
}
