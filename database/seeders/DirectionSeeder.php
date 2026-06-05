<?php

namespace Database\Seeders;

use App\Models\Direction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use PhpParser\Node\NullableType;

class DirectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
       
        $directions = [
            [
                'libelle' => 'DIRECTION GÉNÉRALE',
                'code' => 'DGEN',
                'description' => null
            ],
            [
                'libelle' => 'DIRECTION MARKETING, COMMUNICATION ET RELATIONS CLIENTS',
                'code' => 'DMRC',
                'description' => null
            ],
            [
                'libelle' => 'DIRECTION DU DÉVELOPPEMENT COMMERCIAL',
                'code' => 'DDC',
                'description' => null
            ],
            [
                'libelle' => 'DIRECTION TECHNIQUE ET ACTUARIAT',
                'code' => 'DTA',
                'description' => null
            ],
            [
                'libelle' => 'DIRECTION FINANCIÈRE ET COMPTABLE',
                'code' => 'DFC',
                'description' => null
            ],
            [
                'libelle' => 'DIRECTION CONTRÔLE ET CONFORMITÉ',
                'code' => 'DCC',
                'description' => null
            ],
            [
                'libelle' => 'DIRECTION DES RESSOURCES HUMAINES ET DE LA TRANSFORMATION',
                'code' => 'DRHT',
                'description' => null
            ],
            [
                'libelle' => 'DIRECTION DES SYSTÈMES D\'INFORMATION',
                'code' => 'DSI',
                'description' => null
            ],
        ];

        foreach ($directions as $direction) {
            Direction::create([
                'libelle' => trim(strtoupper($direction['libelle'])),
                'code' => trim($direction['code']),
                'description' => trim(ucfirst($direction['description'])),
            ]);
        }
    }
}
