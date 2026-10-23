<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poste extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'nom',
        'libelle',
        'description',
        'categorie',
        'description',
        'code',
        'niveau_hierarchique',
        'direction_id',
        'departement_id',
        'statut'
    ];

    // `id`, `nom`, `code`, `libelle`, `categorie`, `description`, `departement_id`, `direction_id`, `actif`, `created_at`, `updated_at`
    

    public function departement()
    {
        return $this->belongsTo(Departement::class, 'departement_id', 'id');
    }

    public function direction()
    {
        return $this->belongsTo(Direction::class, 'direction_id', 'id');
    }


}
