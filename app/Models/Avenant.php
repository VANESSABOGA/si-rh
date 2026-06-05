<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'contrat_id',
        'reference',
        'motif',
        'ancienne_valeur',
        'nouvelle_valeur',
        'date_effet',
    ];

    public function contrat()
    {
        return $this->belongsTo(Contrat::class);
    }
}
