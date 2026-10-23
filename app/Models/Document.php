<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'type_document',
        'titre',
        'fichier',
        'date_expiration',
        'statut',

        // Signature
        'mention_signature',
        'signe_le',
        'signe_par',
        'nom_signataire',
        'prenom_signataire',
        'matricule_signataire',
        'email_signataire',
        'ip_signature',
        'user_agent_signature',
        'empreinte_signature',
        'code_verification',
        'version_document',
    ];

    protected $casts = [
        'date_expiration' => 'date',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id', 'id');
    }

    public function signataire()
    {
        return $this->belongsTo(Agent::class, 'signe_par');
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    public function getNomCompletSignataireAttribute(): string
    {
        return trim(
            ($this->nom_signataire ?? '') . ' ' . ($this->prenom_signataire ?? '')
        );
    }

    public function getEstSigneAttribute(): bool
    {
        return $this->statut === 'valide'
            && !empty($this->signe_le)
            && !empty($this->empreinte_signature);
    }
}
