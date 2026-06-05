<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentUrgence extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'nom',
        'telephone',
        'lien_parente',
        'adresse',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
