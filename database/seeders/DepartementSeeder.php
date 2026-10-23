<?php

namespace Database\Seeders;

use App\Models\Departement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {


        $departements = [

            // DIRECTION GENERALE (1)
            ['libelle' => 'Direction Générale', 'code' => 'DG', 'direction_id' => 1],
            ['libelle' => 'Audit Interne', 'code' => 'AUDI', 'direction_id' => 1],
            ['libelle' => 'Contrôle Interne', 'code' => 'CINT', 'direction_id' => 1],
            ['libelle' => 'Relation Publique', 'code' => 'RELP', 'direction_id' => 1],

            // DIRECTION MARKETING, COMMUNICATION ET RELATIONS CLIENTS (2)
            ['libelle' => 'Marketing & Communication', 'code' => 'MKTG', 'direction_id' => 2],
            ['libelle' => 'Relation Client', 'code' => 'RELC', 'direction_id' => 2],
            ['libelle' => 'Digital & E-commerce', 'code' => 'DIGE', 'direction_id' => 2],


            // DIRECTION DU DEVELOPPEMENT COMMERCIAL (3)
            ['libelle' => 'Développement Commercial', 'code' => 'DEVCO', 'direction_id' => 3],
            ['libelle' => 'Particuliers', 'code' => 'DCOM', 'direction_id' => 3],
            ['libelle' => 'Direct Entreprise', 'code' => 'DENT', 'direction_id' => 3],
            ['libelle' => 'Bancassurance', 'code' => 'BANCASS', 'direction_id' => 3],
            ['libelle' => 'Courtiers', 'code' => 'COUR', 'direction_id' => 3],
            ['libelle' => 'Agent Generale', 'code' => 'AG', 'direction_id' => 3],


            // DIRECTION TECHNIQUE ET ACTUARIAT (4)
            ['libelle' => 'Gestion des Contrats Vie', 'code' => 'GCV', 'direction_id' => 4],
            ['libelle' => 'Gestion des Prestations', 'code' => 'GPRE', 'direction_id' => 4],
            ['libelle' => 'Gestion des Sinistres', 'code' => 'GSIN', 'direction_id' => 4],
            ['libelle' => 'Gestion des Portefeuilles', 'code' => 'GPOR', 'direction_id' => 4],
            ['libelle' => 'Back-Office', 'code' => 'BOFF', 'direction_id' => 4],
            ['libelle' => 'Front-Office', 'code' => 'FOFF', 'direction_id' => 4],
            ['libelle' => 'Actuariat Vie', 'code' => 'ACVI', 'direction_id' => 4],
            ['libelle' => 'Production', 'code' => 'ACPR', 'direction_id' => 4],
            ['libelle' => 'Actuariat Provisionnement', 'code' => 'ACPV', 'direction_id' => 4],
            ['libelle' => 'Gestion des Risques', 'code' => 'GRIS', 'direction_id' => 4],
            ['libelle' => 'Réassurance', 'code' => 'REAS', 'direction_id' => 4],

            // DIRECTION FINANCIERE ET COMPTABLE (5)
            ['libelle' => 'Comptabilité', 'code' => 'COMP', 'direction_id' => 5],
            ['libelle' => 'Contrôle de Gestion', 'code' => 'CDGE', 'direction_id' => 5],
            ['libelle' => 'Gestion des Placements', 'code' => 'GPLA', 'direction_id' => 5],
            ['libelle' => 'Gestion Actif-Passif (ALM)', 'code' => 'ALM', 'direction_id' => 5],
            ['libelle' => 'Trésorerie', 'code' => 'TRES', 'direction_id' => 5],
            
            // DIRECTION CONTROLE ET CONFORMITE (6)
            ['libelle' => 'Conformité & Compliance', 'code' => 'CONF', 'direction_id' => 6],
            ['libelle' => 'Lutte Anti-Blanchiment', 'code' => 'LCBF', 'direction_id' => 6],
            ['libelle' => 'Protection des Données (DPO)', 'code' => 'DPO', 'direction_id' => 6],
            ['libelle' => 'Contentieux', 'code' => 'CONT', 'direction_id' => 6],

            // DIRECTION DES RESSOURCES HUMAINES ET DE LA TRANSFORMATION (7)
            ['libelle' => 'Recrutement & Talent', 'code' => 'RECR', 'direction_id' => 7],
            ['libelle' => 'Formation & Développement', 'code' => 'FORM', 'direction_id' => 7],
            ['libelle' => 'Paie & Administration RH', 'code' => 'PAIE', 'direction_id' => 7],
            ['libelle' => 'Relations Sociales', 'code' => 'RELS', 'direction_id' => 7],
            ['libelle' => 'Transformation', 'code' => 'TDIG', 'direction_id' => 7],
            ['libelle' => 'Moyens generaux', 'code' => 'ACHA', 'direction_id' => 7],
            ['libelle' => 'Stratégie & Développement', 'code' => 'STRA', 'direction_id' => 7],

            // DIRECTION DES SYSTEMES D'INFORMATION (8)
            ['libelle' => 'Développement Applicatif', 'code' => 'DEVA', 'direction_id' => 8],
            ['libelle' => 'Infrastructure & Sécurité', 'code' => 'INFR', 'direction_id' => 8],
            ['libelle' => 'Data & Analytics', 'code' => 'DATA', 'direction_id' => 8],
            ['libelle' => 'Support & Gestion des Services', 'code' => 'SSGS', 'direction_id' => 8],
        ];

        foreach ($departements as $dept) {
            Departement::create(
                [
                    'libelle' => $dept['libelle'],
                    'code' => $dept['code'],
                    'direction_id' => $dept['direction_id']
                ]
            );
        }
    }
}
