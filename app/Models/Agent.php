<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'identifiant_agent',
        'matricule',
        'nom',
        'prenom',
        'sexe',
        'date_naissance',
        'lieu_naissance',
        'nationalite',
        'situation_familiale',
        'photo',
        'statut',
    ];

    public function contacts()
    {
        return $this->hasOne(AgentContact::class);
    }

    public function urgences()
    {
        return $this->hasMany(AgentUrgence::class);
    }

    public function affectations()
    {
        return $this->hasMany(AgentAffectation::class);
    }

    public function contrats()
    {
        return $this->hasMany(Contrat::class);
    }

    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    public function formations()
    {
        return $this->hasMany(Formation::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function connexions()
    {
        return $this->hasMany(AgentConnexions::class);
    }
}
