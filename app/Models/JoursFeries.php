<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JoursFeries extends Model
{
    protected $table = 'jours_feries';

    protected $fillable = ['date', 'libelle', 'recurrent'];

    protected $casts = [
        'date'      => 'date',
        'recurrent' => 'boolean',
    ];
}
