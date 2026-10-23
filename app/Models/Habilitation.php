<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Habilitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'numero_carte_professionnelle',
        'expiration_carte',
        'numero_permis_port_arme',
        'expiration_permis',
        'derniere_visite_medicale',
        'prochaine_visite_medicale',
    ];

    protected $casts = [
        'expiration_carte' => 'date',
        'expiration_permis' => 'date',
        'derniere_visite_medicale' => 'date',
        'prochaine_visite_medicale' => 'date',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}