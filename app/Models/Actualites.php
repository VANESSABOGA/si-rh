<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actualites extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'slug',
        'contenu',
        'image',
        'fichier_joint',
        'statut',
        'visibilite',
        'auteur_id',
        'validateur_id',
        'date_publication',
        'date_validation',
    ];

    public function auteur()
    {
        return $this->belongsTo(Agent::class, 'auteur_id', 'id');
    }


    public function commentaires()
    {
        return $this->hasMany(Commentaires::class, 'element_id')->latest();
    }

    public function likes()
    {
        return $this->hasMany(Likes::class, 'element_id');
    }

    public function validateur()
    {
        return $this->belongsTo(User::class, 'validateur_id', 'id');
    }

    public function estLikeePar()
    {
        return $this->belongsToMany(User::class, 'likes', 'element_id', 'agent_id');
    }


    // Accessors
    protected $appends = ['likes_count', 'commentaires_count', 'a_like'];

    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    public function getCommentairesCountAttribute()
    {
        return $this->commentaires()->count();
    }

    public function getALikeAttribute()
    {
        return auth()->check()
            && $this->likes()->where('agent_id', auth()->id())->exists();
    }
}
