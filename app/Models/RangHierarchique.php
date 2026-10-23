<?php

namespace App\Models;

use App\Models\AgentAffectation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RangHierarchique extends Model
{
    use HasFactory;

    protected $table = 'rangs_hierarchiques';

    protected $fillable = [
        'code',
        'libelle',
        'niveau',
        'description',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    /**
     * Agents ayant ce rang.
     */
    public function agents()
    {
        return $this->hasMany(Agent::class);
    }

    public function affectations()
    {
        return $this->hasMany(AgentAffectation::class);
    }
}
