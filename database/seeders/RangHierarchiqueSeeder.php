<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RangHierarchique;

class RangHierarchiqueSeeder extends Seeder
{
    public function run(): void
    {
        $rangs = [
            [
                'code' => 'STAGIAIRE',
                'libelle' => 'Stagiaire',
                'niveau' => 13,
                'description' => 'Personne en stage au sein de l’organisation',
            ],
            [
                'code' => 'CONTRACTUEL',
                'libelle' => 'Contractuel',
                'niveau' => 12,
                'description' => 'Employé sous contrat',
            ],
            [
                'code' => 'CONSULTANT',
                'libelle' => 'Consultant',
                'niveau' => 11,
                'description' => 'Consultant externe ou interne',
            ],
            [
                'code' => 'AGENT',
                'libelle' => 'Agent / Employé',
                'niveau' => 10,
                'description' => 'Employé ou collaborateur de base',
            ],
            [
                'code' => 'SUPERVISEUR',
                'libelle' => 'Superviseur',
                'niveau' => 9,
                'description' => 'Supervise une équipe ou des activités',
            ],
            [
                'code' => 'RESPONSABLE',
                'libelle' => 'Responsable',
                'niveau' => 8,
                'description' => 'Responsable d’une unité ou activité',
            ],
            [
                'code' => 'CHEF_SERVICE',
                'libelle' => 'Chef de Service',
                'niveau' => 7,
                'description' => 'Responsable d’un service',
            ],
            [
                'code' => 'CHEF_DEPARTEMENT',
                'libelle' => 'Chef de Département',
                'niveau' => 6,
                'description' => 'Responsable d’un département',
            ],
            [
                'code' => 'DIRECTEUR_ADJOINT',
                'libelle' => 'Directeur Adjoint',
                'niveau' => 5,
                'description' => 'Assiste un directeur',
            ],
            [
                'code' => 'DIRECTEUR',
                'libelle' => 'Directeur',
                'niveau' => 4,
                'description' => 'Responsable d’une direction',
            ],
            [
                'code' => 'DGA',
                'libelle' => 'Directeur Général Adjoint',
                'niveau' => 3,
                'description' => 'Assiste la Direction Générale',
            ],
            [
                'code' => 'DG',
                'libelle' => 'Directeur Général',
                'niveau' => 2,
                'description' => 'Responsable de la Direction Générale',
            ],
            [
                'code' => 'PDG',
                'libelle' => 'Président Directeur Général',
                'niveau' => 1,
                'description' => 'Plus haut niveau exécutif',
            ],
        ];

        foreach ($rangs as $rang) {
            RangHierarchique::updateOrCreate(
                ['code' => $rang['code']],
                $rang
            );
        }
    }
}
