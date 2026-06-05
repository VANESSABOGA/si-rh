<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\Poste;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PosteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // public function run(): void
    // {
    //     // $postes = [
    //     //     // Formation
    //     //     ['nom' => 'Stagiaire',          'code' => 'STAGE',   'categorie' => 'Formation', 'code_departement' => ''],
    //     //     ['nom' => 'Alternant',          'code' => 'ALTER',   'categorie' => 'Formation'],
    //     //     ['nom' => 'Assistant junior',   'code' => 'ASJR',    'categorie' => 'Formation'],

    //     //     // Opérationnel
    //     //     ['nom' => 'Assistant administratif', 'code' => 'ASAD', 'categorie' => 'Opérationnel'],
    //     //     ['nom' => 'Secrétaire',              'code' => 'SECR', 'categorie' => 'Opérationnel'],
    //     //     ['nom' => 'Secrétaire de direction', 'code' => 'SDIR', 'categorie' => 'Opérationnel'],
    //     //     ['nom' => 'Agent administratif',     'code' => 'AGAD', 'categorie' => 'Opérationnel'],
    //     //     ['nom' => 'Chargé d\'accueil',       'code' => 'ACCU', 'categorie' => 'Opérationnel'],
    //     //     ['nom' => 'Chargé de clientèle', 'code' => 'CCLAS', 'categorie' => 'Opérationnel'],
    //     //     ['nom' => 'Gestionnaire administratif', 'code' => 'GEAD', 'categorie' => 'Opérationnel'],
    //     //     ['nom' => 'Assistant RH',            'code' => 'ASRH', 'categorie' => 'Opérationnel'],
    //     //     ['nom' => 'Assistant comptable',     'code' => 'ASCO', 'categorie' => 'Opérationnel'],
    //     //     ['nom' => 'Assistant Juridique',     'code' => 'ASJU', 'categorie' => 'Opérationnel'],

    //     //     // RH
    //     //     ['nom' => 'Chargé de recrutement',  'code' => 'CHREC', 'categorie' => 'Ressources Humaines'],
    //     //     ['nom' => 'Gestionnaire de paie',   'code' => 'GPAIE', 'categorie' => 'Ressources Humaines'],
    //     //     ['nom' => 'Chargé de formation',    'code' => 'CHFOR', 'categorie' => 'Ressources Humaines'],
    //     //     ['nom' => 'Responsable RH',         'code' => 'RESRH', 'categorie' => 'Ressources Humaines'],
    //     //     ['nom' => 'DRH',                    'code' => 'DRH',   'categorie' => 'Ressources Humaines'],

    //     //     // Management
    //     //     ['nom' => 'Responsable administratif', 'code' => 'RESAD', 'categorie' => 'Management'],
    //     //     ['nom' => 'Chef de service',            'code' => 'CHSV',  'categorie' => 'Management'],
    //     //     ['nom' => 'Directeur administratif',    'code' => 'DIRAD', 'categorie' => 'Management'],
    //     //     ['nom' => 'Secrétaire général',         'code' => 'SEGEN', 'categorie' => 'Management'],
    //     //     ['nom' => 'Directeur général adjoint',  'code' => 'DGA',   'categorie' => 'Management'],
    //     //     ['nom' => 'Directeur général',          'code' => 'DG',    'categorie' => 'Management'],

    //     //     // Financier
    //     //     ['nom' => 'Comptable',              'code' => 'COMPT', 'categorie' => 'Financier'],
    //     //     ['nom' => 'Contrôleur de gestion',  'code' => 'CDGE',  'categorie' => 'Financier'],
    //     //     ['nom' => 'Responsable financier',  'code' => 'RESFI', 'categorie' => 'Financier'],
    //     //     ['nom' => 'Directeur financier',    'code' => 'DAF',   'categorie' => 'Financier'],
    //     //     ['nom' => 'Auditeur interne',        'code' => 'AUDIT', 'categorie' => 'Financier'],

    //     //     // Juridique
    //     //     ['nom' => 'Juriste',                'code' => 'JURIS', 'categorie' => 'Juridique'],
    //     //     ['nom' => 'Responsable conformité', 'code' => 'CONFO', 'categorie' => 'Juridique'],
    //     //     ['nom' => 'Responsable qualité',    'code' => 'QUALI', 'categorie' => 'Juridique'],

    //     //     // Marketing
    //     //     ['nom' => 'Responsable marketing',  'code' => 'RESMA', 'categorie' => 'Marketing'],
    //     //     ['nom' => 'Directeur marketing',    'code' => 'DIRMA', 'categorie' => 'Marketing'],

    //     //     //sTRATEGIE
    //     //     ['nom' => 'Responsable stratégie',  'code' => 'RESS', 'categorie' => 'Stratégie'],
    //     //     ['nom' => 'Directeur stratégie',    'code' => 'DIRS', 'categorie' => 'Stratégie'],

    //     //     ['nom' => 'Gestionnaire ALM',              'code' => 'GALM',  'categorie' => 'Financier'],
    //     //     ['nom' => 'Gestionnaire de portefeuille',  'code' => 'GPORTF', 'categorie' => 'Financier'],

    //     //     //ACTUARIAT
    //     //     ['nom' => 'Responsable Actuariat',  'code' => 'RESAC', 'categorie' => 'Actuariat'],
    //     //     ['nom' => 'Directeur Technique et Actuariat',    'code' => 'DIRAC', 'categorie' => 'Actuariat'],
    //     //     // Gestion contrats
    //     //     ['nom' => 'Gestionnaire de contrats vie',  'code' => 'GCVIE', 'categorie' => 'Actuariat'],
    //     //     ['nom' => 'Gestionnaire de prestations',   'code' => 'GPRES', 'categorie' => 'Actuariat'],
    //     //     ['nom' => 'Gestionnaire sinistres vie',     'code' => 'GSINI', 'categorie' => 'Actuariat'],
    //     //     ['nom' => 'Chargé de liquidation',         'code' => 'CHLIQ', 'categorie' => 'Actuariat'],
    //     //     ['nom' => 'Technicien en assurance vie',   'code' => 'TASVI', 'categorie' => 'Actuariat'],
    //     //     ['nom' => 'Gestionnaire back-office',      'code' => 'GBOFF', 'categorie' => 'Actuariat'],
    //     //     ['nom' => 'Gestionnaire de portefeuille',  'code' => 'GPORT', 'categorie' => 'Actuariat'],

    //     //     // IT / Logistique
    //     //     ['nom' => 'Responsable informatique', 'code' => 'DSI',  'categorie' => 'Informatique'],
    //     //     ['nom' => 'Responsable informatique Adjoint', 'code' => 'DSI-AD',  'categorie' => 'Informatique'],
    //     //     ['nom' => 'Technicien IT',   'code' => 'TECH', 'categorie' => 'Informatique'],
    //     //     ['nom' => 'Developpeur',   'code' => 'DEV', 'categorie' => 'Informatique'],
    //     //     ['nom' => 'Gestionnaire de base de données',   'code' => 'GDB', 'categorie' => 'Informatique'],
    //     //     ['nom' => 'Data Analyste',   'code' => 'DATA', 'categorie' => 'Informatique'],
    //     //     ['nom' => 'Chef de projet',   'code' => 'CHPRI', 'categorie' => 'Informatique'],
    //     //     ['nom' => 'Securité informatique',   'code' => 'SEC', 'categorie' => 'Informatique'],
    //     //     ['nom' => 'UX Designer',   'code' => 'UX', 'categorie' => 'Informatique'],



    //     //     ['nom' => 'Responsable logistique',    'code' => 'LOGO', 'categorie' => 'Logistique'],
    //     //     ['nom' => 'Chargé des achats',         'code' => 'ACHA', 'categorie' => 'Logistique'],

    //     // ];



    //     foreach ($postes as $poste) {
    //         Poste::create($poste);
    //     }
    // }

    public function run(): void
    {
        $departements = Departement::pluck('id', 'code');

        $postes = [

            // DIRECTION GENERALE
            [
                'libelle' => 'Directeur Général',
                'code' => 'DG',
                'departement_id' => $departements['DG'],
            ],
            [
                'libelle' => 'Directeur Général Adjoint',
                'code' => 'DGA',
                'departement_id' => $departements['DG'],
            ],
            [
                'libelle' => 'Secrétaire Général',
                'code' => 'SEGEN',
                'departement_id' => $departements['DG'],
            ],

            // AUDIT INTERNE
            [
                'libelle' => 'Auditeur Interne',
                'code' => 'AUDIT',
                'departement_id' => $departements['AUDI'],
            ],

            // STRATEGIE
            [
                'libelle' => 'Directeur Stratégie',
                'code' => 'DIRS',
                'departement_id' => $departements['STRA'],
            ],
            [
                'libelle' => 'Responsable Stratégie',
                'code' => 'RESS',
                'departement_id' => $departements['STRA'],
            ],

            // MARKETING
            [
                'libelle' => 'Directeur Marketing',
                'code' => 'DIRMA',
                'departement_id' => $departements['MKTG'],
            ],
            [
                'libelle' => 'Responsable Marketing',
                'code' => 'RESMA',
                'departement_id' => $departements['MKTG'],
            ],

            // RELATION CLIENT
            [
                'libelle' => 'Chargé de Clientèle',
                'code' => 'CCLAS',
                'departement_id' => $departements['RELC'],
            ],
            [
                'libelle' => 'Chargé d’Accueil',
                'code' => 'ACCU',
                'departement_id' => $departements['RELC'],
            ],

            // DEVELOPPEMENT COMMERCIAL
            [
                'libelle' => 'Responsable Commercial',
                'code' => 'RESCOM',
                'departement_id' => $departements['DEVCO'],
            ],
            [
                'libelle' => 'Chargé d’Affaires',
                'code' => 'CHAFF',
                'departement_id' => $departements['DEVCO'],
            ],

            // CONTRATS VIE
            [
                'libelle' => 'Gestionnaire de Contrats Vie',
                'code' => 'GCVIE',
                'departement_id' => $departements['GCV'],
            ],
            [
                'libelle' => 'Technicien Assurance Vie',
                'code' => 'TASVI',
                'departement_id' => $departements['GCV'],
            ],

            // PRESTATIONS
            [
                'libelle' => 'Gestionnaire de Prestations',
                'code' => 'GPRES',
                'departement_id' => $departements['GPRE'],
            ],

            // SINISTRES
            [
                'libelle' => 'Gestionnaire Sinistres',
                'code' => 'GSINI',
                'departement_id' => $departements['GSIN'],
            ],
            [
                'libelle' => 'Chargé de Liquidation',
                'code' => 'CHLIQ',
                'departement_id' => $departements['GSIN'],
            ],

            // BACK OFFICE
            [
                'libelle' => 'Gestionnaire Back-Office',
                'code' => 'GBOFF',
                'departement_id' => $departements['BOFF'],
            ],

            // ACTUARIAT
            [
                'libelle' => 'Actuaire',
                'code' => 'ACTUA',
                'departement_id' => $departements['ACVI'],
            ],
            [
                'libelle' => 'Responsable Actuariat',
                'code' => 'RESAC',
                'departement_id' => $departements['ACVI'],
            ],
            [
                'libelle' => 'Directeur Technique et Actuariat',
                'code' => 'DIRAC',
                'departement_id' => $departements['ACVI'],
            ],

            // RISQUES
            [
                'libelle' => 'Risk Manager',
                'code' => 'RISK',
                'departement_id' => $departements['GRIS'],
            ],

            // COMPTABILITE
            [
                'libelle' => 'Assistant Comptable',
                'code' => 'ASCO',
                'departement_id' => $departements['COMP'],
            ],
            [
                'libelle' => 'Comptable',
                'code' => 'COMPT',
                'departement_id' => $departements['COMP'],
            ],
            [
                'libelle' => 'Chef Comptable',
                'code' => 'CHEFC',
                'departement_id' => $departements['COMP'],
            ],

            // CONTROLE DE GESTION
            [
                'libelle' => 'Contrôleur de Gestion',
                'code' => 'CDGE',
                'departement_id' => $departements['CDGE'],
            ],

            // TRESORERIE
            [
                'libelle' => 'Trésorier',
                'code' => 'TRESO',
                'departement_id' => $departements['TRES'],
            ],

            // CONFORMITE
            [
                'libelle' => 'Responsable Conformité',
                'code' => 'CONFO',
                'departement_id' => $departements['CONF'],
            ],

            // CONTENTIEUX
            [
                'libelle' => 'Juriste',
                'code' => 'JURIS',
                'departement_id' => $departements['CONT'],
            ],
            [
                'libelle' => 'Assistant Juridique',
                'code' => 'ASJU',
                'departement_id' => $departements['CONT'],
            ],

            // RH
            [
                'libelle' => 'DRH',
                'code' => 'DRH',
                'departement_id' => $departements['RECR'],
            ],
            [
                'libelle' => 'Chargé de Recrutement',
                'code' => 'CHREC',
                'departement_id' => $departements['RECR'],
            ],
            [
                'libelle' => 'Chargé de Formation',
                'code' => 'CHFOR',
                'departement_id' => $departements['FORM'],
            ],
            [
                'libelle' => 'Gestionnaire de Paie',
                'code' => 'GPAIE',
                'departement_id' => $departements['PAIE'],
            ],

            // DSI
            [
                'libelle' => 'Responsable Informatique',
                'code' => 'DSI',
                'departement_id' => $departements['DEVA'],
            ],
            [
                'libelle' => 'Développeur',
                'code' => 'DEV',
                'departement_id' => $departements['DEVA'],
            ],
            [
                'libelle' => 'Chef de Projet',
                'code' => 'CHPRI',
                'departement_id' => $departements['DEVA'],
            ],
            [
                'libelle' => 'Administrateur Base de Données',
                'code' => 'GDB',
                'departement_id' => $departements['DATA'],
            ],
            [
                'libelle' => 'Data Analyst',
                'code' => 'DATA',
                'departement_id' => $departements['DATA'],
            ],
            [
                'libelle' => 'Technicien IT',
                'code' => 'TECH',
                'departement_id' => $departements['INFR'],
            ],

            // LOGISTIQUE
            [
                'libelle' => 'Responsable Logistique',
                'code' => 'LOGO',
                'departement_id' => $departements['ACHA'],
            ],
            [
                'libelle' => 'Chargé des Achats',
                'code' => 'ACHA',
                'departement_id' => $departements['ACHA'],
            ],
        ];

        foreach ($postes as $poste) {
            Poste::updateOrCreate(
                [
                    'code' => $poste['code'],
                    'libelle' => $poste['libelle'],
                    'nom' => $poste['libelle'],
                    'departement_id' => $poste['departement_id']
                ],

                $poste
            );
        }
    }
}
