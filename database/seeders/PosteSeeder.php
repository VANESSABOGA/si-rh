<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\Poste;
use Illuminate\Database\Seeder;

class PosteSeeder extends Seeder
{
    public function run(): void
    {
        // Récupération des départements sous la forme :
        // ['CODE_DEPARTEMENT' => ID]
        $departements = Departement::pluck('id', 'code');

        $postes = [

            // ============================================================
            // DIRECTION GENERALE
            // ============================================================
            [
                'nom' => 'Directeur Général',
                'libelle' => 'Directeur Général',
                'code' => 'DG',
                'categorie' => 'Direction',
                'departement_code' => 'DG',
            ],
            [
                'nom' => 'Directeur Général Adjoint',
                'libelle' => 'Directeur Général Adjoint',
                'code' => 'DGA',
                'categorie' => 'Direction',
                'departement_code' => 'DG',
            ],
            [
                'nom' => 'Secrétaire Général',
                'libelle' => 'Secrétaire Général',
                'code' => 'SEGEN',
                'categorie' => 'Direction',
                'departement_code' => 'DG',
            ],

            // ============================================================
            // AUDIT INTERNE
            // ============================================================
            [
                'nom' => 'Auditeur Interne',
                'libelle' => 'Auditeur Interne',
                'code' => 'AUDIT',
                'categorie' => 'Audit',
                'departement_code' => 'AUDI',
            ],

            // ============================================================
            // STRATEGIE
            // ============================================================
            [
                'nom' => 'Directeur Stratégie',
                'libelle' => 'Directeur Stratégie',
                'code' => 'DIRS',
                'categorie' => 'Stratégie',
                'departement_code' => 'STRA',
            ],
            [
                'nom' => 'Responsable Stratégie',
                'libelle' => 'Responsable Stratégie',
                'code' => 'RESS',
                'categorie' => 'Stratégie',
                'departement_code' => 'STRA',
            ],

            // ============================================================
            // MARKETING
            // ============================================================
            [
                'nom' => 'Directeur Marketing',
                'libelle' => 'Directeur Marketing',
                'code' => 'DIRMA',
                'categorie' => 'Marketing',
                'departement_code' => 'MKTG',
            ],
            [
                'nom' => 'Responsable Marketing',
                'libelle' => 'Responsable Marketing',
                'code' => 'RESMA',
                'categorie' => 'Marketing',
                'departement_code' => 'MKTG',
            ],

            // ============================================================
            // RELATION CLIENT
            // ============================================================
            [
                'nom' => 'Chargé de Clientèle',
                'libelle' => 'Chargé de Clientèle',
                'code' => 'CCLAS',
                'categorie' => 'Commercial',
                'departement_code' => 'RELC',
            ],
            [
                'nom' => 'Chargé d’Accueil',
                'libelle' => 'Chargé d’Accueil',
                'code' => 'ACCU',
                'categorie' => 'Commercial',
                'departement_code' => 'RELC',
            ],

            // ============================================================
            // DEVELOPPEMENT COMMERCIAL
            // ============================================================
            [
                'nom' => 'Responsable Commercial',
                'libelle' => 'Responsable Commercial',
                'code' => 'RESCOM',
                'categorie' => 'Commercial',
                'departement_code' => 'DEVCO',
            ],
            [
                'nom' => 'Chargé d’Affaires',
                'libelle' => 'Chargé d’Affaires',
                'code' => 'CHAFF',
                'categorie' => 'Commercial',
                'departement_code' => 'DEVCO',
            ],

            // ============================================================
            // CONTRATS VIE
            // ============================================================
            [
                'nom' => 'Gestionnaire de Contrats Vie',
                'libelle' => 'Gestionnaire de Contrats Vie',
                'code' => 'GCVIE',
                'categorie' => 'Opérationnel',
                'departement_code' => 'GCV',
            ],
            [
                'nom' => 'Technicien Assurance Vie',
                'libelle' => 'Technicien Assurance Vie',
                'code' => 'TASVI',
                'categorie' => 'Opérationnel',
                'departement_code' => 'GCV',
            ],

            // ============================================================
            // PRESTATIONS
            // ============================================================
            [
                'nom' => 'Gestionnaire de Prestations',
                'libelle' => 'Gestionnaire de Prestations',
                'code' => 'GPRES',
                'categorie' => 'Opérationnel',
                'departement_code' => 'GPRE',
            ],

            // ============================================================
            // SINISTRES
            // ============================================================
            [
                'nom' => 'Gestionnaire Sinistres',
                'libelle' => 'Gestionnaire Sinistres',
                'code' => 'GSINI',
                'categorie' => 'Opérationnel',
                'departement_code' => 'GSIN',
            ],
            [
                'nom' => 'Chargé de Liquidation',
                'libelle' => 'Chargé de Liquidation',
                'code' => 'CHLIQ',
                'categorie' => 'Opérationnel',
                'departement_code' => 'GSIN',
            ],

            // ============================================================
            // BACK OFFICE
            // ============================================================
            [
                'nom' => 'Gestionnaire Back-Office',
                'libelle' => 'Gestionnaire Back-Office',
                'code' => 'GBOFF',
                'categorie' => 'Opérationnel',
                'departement_code' => 'BOFF',
            ],

            // ============================================================
            // ACTUARIAT
            // ============================================================
            [
                'nom' => 'Actuaire',
                'libelle' => 'Actuaire',
                'code' => 'ACTUA',
                'categorie' => 'Actuariat',
                'departement_code' => 'ACVI',
            ],
            [
                'nom' => 'Responsable Actuariat',
                'libelle' => 'Responsable Actuariat',
                'code' => 'RESAC',
                'categorie' => 'Actuariat',
                'departement_code' => 'ACVI',
            ],
            [
                'nom' => 'Directeur Technique et Actuariat',
                'libelle' => 'Directeur Technique et Actuariat',
                'code' => 'DIRAC',
                'categorie' => 'Actuariat',
                'departement_code' => 'ACVI',
            ],

            // ============================================================
            // RISQUES
            // ============================================================
            [
                'nom' => 'Risk Manager',
                'libelle' => 'Risk Manager',
                'code' => 'RISK',
                'categorie' => 'Risques',
                'departement_code' => 'GRIS',
            ],

            // ============================================================
            // COMPTABILITE
            // ============================================================
            [
                'nom' => 'Assistant Comptable',
                'libelle' => 'Assistant Comptable',
                'code' => 'ASCO',
                'categorie' => 'Financier',
                'departement_code' => 'COMP',
            ],
            [
                'nom' => 'Comptable',
                'libelle' => 'Comptable',
                'code' => 'COMPT',
                'categorie' => 'Financier',
                'departement_code' => 'COMP',
            ],
            [
                'nom' => 'Chef Comptable',
                'libelle' => 'Chef Comptable',
                'code' => 'CHEFC',
                'categorie' => 'Financier',
                'departement_code' => 'COMP',
            ],

            // ============================================================
            // CONTROLE DE GESTION
            // ============================================================
            [
                'nom' => 'Contrôleur de Gestion',
                'libelle' => 'Contrôleur de Gestion',
                'code' => 'CDGE',
                'categorie' => 'Financier',
                'departement_code' => 'CDGE',
            ],

            // ============================================================
            // TRESORERIE
            // ============================================================
            [
                'nom' => 'Trésorier',
                'libelle' => 'Trésorier',
                'code' => 'TRESO',
                'categorie' => 'Financier',
                'departement_code' => 'TRES',
            ],

            // ============================================================
            // CONFORMITE
            // ============================================================
            [
                'nom' => 'Responsable Conformité',
                'libelle' => 'Responsable Conformité',
                'code' => 'CONFO',
                'categorie' => 'Juridique',
                'departement_code' => 'CONF',
            ],

            // ============================================================
            // CONTENTIEUX
            // ============================================================
            [
                'nom' => 'Juriste',
                'libelle' => 'Juriste',
                'code' => 'JURIS',
                'categorie' => 'Juridique',
                'departement_code' => 'CONT',
            ],
            [
                'nom' => 'Assistant Juridique',
                'libelle' => 'Assistant Juridique',
                'code' => 'ASJU',
                'categorie' => 'Juridique',
                'departement_code' => 'CONT',
            ],

            // ============================================================
            // RH
            // ============================================================
            [
                'nom' => 'DRH',
                'libelle' => 'DRH',
                'code' => 'DRH',
                'categorie' => 'Ressources Humaines',
                'departement_code' => 'RECR',
            ],
            [
                'nom' => 'Chargé de Recrutement',
                'libelle' => 'Chargé de Recrutement',
                'code' => 'CHREC',
                'categorie' => 'Ressources Humaines',
                'departement_code' => 'RECR',
            ],
            [
                'nom' => 'Chargé de Formation',
                'libelle' => 'Chargé de Formation',
                'code' => 'CHFOR',
                'categorie' => 'Ressources Humaines',
                'departement_code' => 'FORM',
            ],
            [
                'nom' => 'Gestionnaire de Paie',
                'libelle' => 'Gestionnaire de Paie',
                'code' => 'GPAIE',
                'categorie' => 'Ressources Humaines',
                'departement_code' => 'PAIE',
            ],

            // ============================================================
            // DSI
            // ============================================================
            [
                'nom' => 'Responsable Informatique',
                'libelle' => 'Responsable Informatique',
                'code' => 'DSI',
                'categorie' => 'Informatique',
                'departement_code' => 'DEVA',
            ],
            [
                'nom' => 'Développeur',
                'libelle' => 'Développeur',
                'code' => 'DEV',
                'categorie' => 'Informatique',
                'departement_code' => 'DEVA',
            ],
            [
                'nom' => 'Chef de Projet',
                'libelle' => 'Chef de Projet',
                'code' => 'CHPRI',
                'categorie' => 'Informatique',
                'departement_code' => 'DEVA',
            ],
            [
                'nom' => 'Administrateur Base de Données',
                'libelle' => 'Administrateur Base de Données',
                'code' => 'GDB',
                'categorie' => 'Informatique',
                'departement_code' => 'DATA',
            ],
            [
                'nom' => 'Data Analyst',
                'libelle' => 'Data Analyst',
                'code' => 'DATA',
                'categorie' => 'Informatique',
                'departement_code' => 'DATA',
            ],
            [
                'nom' => 'Technicien IT',
                'libelle' => 'Technicien IT',
                'code' => 'TECH',
                'categorie' => 'Informatique',
                'departement_code' => 'INFR',
            ],

            // ============================================================
            // LOGISTIQUE
            // ============================================================
            [
                'nom' => 'Responsable Logistique',
                'libelle' => 'Responsable Logistique',
                'code' => 'LOGO',
                'categorie' => 'Logistique',
                'departement_code' => 'ACHA',
            ],
            [
                'nom' => 'Chargé des Achats',
                'libelle' => 'Chargé des Achats',
                'code' => 'ACHA',
                'categorie' => 'Logistique',
                'departement_code' => 'ACHA',
            ],
        ];

        foreach ($postes as $poste) {

            // Vérification de l'existence du département
            if (!isset($departements[$poste['departement_code']])) {
                $this->command->warn(
                    "Département introuvable : {$poste['departement_code']} " .
                    "pour le poste {$poste['libelle']}"
                );

                continue;
            }

            Poste::updateOrCreate(
                [
                    'code' => $poste['code'],
                ],
                [
                    'nom' => $poste['nom'],
                    'libelle' => $poste['libelle'],
                    'categorie' => $poste['categorie'],
                    'departement_id' => (string) $departements[$poste['departement_code']],
                    'direction_id' => null,
                    'actif' => true,
                ]
            );
        }

        $this->command->info('Postes enregistrés avec succès.');
    }
}