<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentAffectation extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'direction_id',
        'departement_id',
        'service_id',
        'poste_id',
        'superieur_id',
        'date_debut',
        'date_fin',
        'statut',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function direction()
    {
        return $this->belongsTo(Direction::class);
    }

    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function poste()
    {
        return $this->belongsTo(Poste::class);
    }

    public function superviseur()
    {
        return $this->belongsTo(Agent::class, 'superieur_id');
    }
}