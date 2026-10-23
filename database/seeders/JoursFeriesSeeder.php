<?php

namespace Database\Seeders;

use App\Models\JoursFeries;
use Illuminate\Database\Seeder;

class JoursFeriesSeeder extends Seeder
{
    public function run(): void
    {
        $feries = [
            // Fériés fixes (recurrent = true)
            ['date' => '2026-01-01', 'libelle' => "Jour de l'An",             'recurrent' => true],
            ['date' => '2026-05-01', 'libelle' => 'Fête du Travail',           'recurrent' => true],
            ['date' => '2026-08-07', 'libelle' => 'Fête Nationale',            'recurrent' => true],
            ['date' => '2026-08-15', 'libelle' => 'Assomption',                'recurrent' => true],
            ['date' => '2026-11-01', 'libelle' => 'Toussaint',                 'recurrent' => true],
            ['date' => '2026-11-15', 'libelle' => 'Journée Nationale de Paix', 'recurrent' => true],
            ['date' => '2026-12-25', 'libelle' => 'Noël',                      'recurrent' => true],

            // Fériés mobiles 2026 (recurrent = false, saisis manuellement)
            ['date' => '2026-04-06', 'libelle' => 'Lundi de Pâques',           'recurrent' => false],
            ['date' => '2026-05-14', 'libelle' => 'Ascension',                 'recurrent' => false],
            ['date' => '2026-05-25', 'libelle' => 'Lundi de Pentecôte',        'recurrent' => false],
        ];

        foreach ($feries as $f) {
            JoursFeries::updateOrCreate(['date' => $f['date']], $f);
        }
    }
}
