<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Models\Role;

class Carriere extends Model
{
    use HasFactory;

    protected $table = 'carrieres';

    protected $fillable = [
        'agent_id',
        'type_carriere',
        'statut',
        'direction_id',
        'departement_id',
        'service_id',
        'poste_id',
        'role_id',
        'date_effet',
        'motif',
        'commentaire',
    ];

    protected $casts = [
        'date_effet' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Agent
    |--------------------------------------------------------------------------
    */

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | Direction
    |--------------------------------------------------------------------------
    */

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class, 'direction_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | Département
    |--------------------------------------------------------------------------
    */

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class, 'departement_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | Service
    |--------------------------------------------------------------------------
    */

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | Poste
    |--------------------------------------------------------------------------
    */

    public function poste(): BelongsTo
    {
        return $this->belongsTo(Poste::class, 'poste_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | Rôle
    |--------------------------------------------------------------------------
    */

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

   
}