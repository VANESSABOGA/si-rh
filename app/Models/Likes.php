<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Likes extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'user_id',
        'page',
        'ip_address',
        'element_id',
    ];

    public function actualite()
    {
        return $this->belongsTo(Actualites::class, 'element_id', 'id');
    }

    /**
     * Relation vers l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'agent_id', 'id');
    }

    public function auteur()
    {
        // return $this->belongsTo(User::class, 'agent_id', 'id');
        return $this->belongsTo(Agent::class, 'auteur_id', 'id');
    }
}
