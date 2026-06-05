<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contrat extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'reference',
        'type_contrat',
        'date_debut',
        'date_fin',
        'salaire_base',
        'statut',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function avenants()
    {
        return $this->hasMany(Avenant::class);
    }
}
