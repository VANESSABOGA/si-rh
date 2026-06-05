<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentConnexions extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'user_id',
        'login_at',
        'logout_at',
        'ip_address',
        'user_agent',
        'device',
        'platform',
        'statut',
        'session_id',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
