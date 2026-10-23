<?php

namespace Database\Seeders;

use App\Models\TypeConge;
use Illuminate\Database\Seeder;

class TypesCongesSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'code'                  => TypeConge::CP,
                'libelle'               => 'Congé payé',
                'nb_jours_par_an'       => 26, // à ajuster selon la convention collective
                'justificatif_requis'   => false,
                'decompte_jours_ouvres' => true,
            ],
            [
                'code'                  => TypeConge::MALADIE,
                'libelle'               => 'Congé maladie',
                'nb_jours_par_an'       => null, // pas de solde, justificatif obligatoire
                'justificatif_requis'   => true,
                'decompte_jours_ouvres' => false,
            ],
            [
                'code'                  => TypeConge::MATERNITE,
                'libelle'               => 'Congé maternité',
                'nb_jours_par_an'       => null,
                'justificatif_requis'   => true,
                'decompte_jours_ouvres' => false,
            ],
            [
                'code'                  => TypeConge::PATERNITE,
                'libelle'               => 'Congé paternité',
                'nb_jours_par_an'       => null,
                'justificatif_requis'   => true,
                'decompte_jours_ouvres' => false,
            ],
            
            [
                'code'                  => TypeConge::PERMISSIONS,
                'libelle'               => 'Autorisation d\'absence',
                'nb_jours_par_an'       => null,
                'justificatif_requis'   => false,
                'decompte_jours_ouvres' => false,
            ],
              [
                'code'                  => TypeConge::AUTRES,
                'libelle'               => 'Autres types d\'absence',
                'nb_jours_par_an'       => null,
                'justificatif_requis'   => false,
                'decompte_jours_ouvres' => false,
            ],
        ];

        foreach ($types as $type) {
            TypeConge::updateOrCreate(['code' => $type['code']], $type);
        }
    }
}