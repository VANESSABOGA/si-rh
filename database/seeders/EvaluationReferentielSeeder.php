<?php

namespace Database\Seeders;

use App\Models\Evaluation\AxeStrategique;
use App\Models\Evaluation\Bareme;
use App\Models\Evaluation\Dimension;
use App\Models\Evaluation\ObjectifImpose;
use App\Models\Evaluation\Parametre;
use App\Models\Evaluation\SousDimension;
use App\Models\Evaluation\Tranche;
use Illuminate\Database\Seeder;

/**
 * Valeurs initiales du module Objectifs & Évaluation, reprises du template DRT
 * du 01/12/2026 (onglet 1-Paramètres). Ré-exécutable : met à jour par code.
 *
 *   php artisan db:seed --class=EvaluationReferentielSeeder
 */
class EvaluationReferentielSeeder extends Seeder
{
    public function run(): void
    {
        // A. Paramètres généraux
        foreach ([
            ['P_NOTE_MIN', 'Note minimale du barème', 1, 'Repris du barème.'],
            ['P_NOTE_MAX', 'Note maximale du barème', 4, 'Conversion en points : points = note × 100 / P_NOTE_MAX.'],
            ['P_SEUIL_ECART', "Seuil d'alerte écart autoévaluation / N+1 (points sur 100)", 25, '25 points = 1 cran du barème. Alerte au contrôle qualité RH.'],
            ['P_NB_OBJ_MIN', "Nombre minimum d'objectifs par sous-dimension", 1, 'Proposition — à valider par la DRT.'],
            ['P_NB_OBJ_MAX', "Nombre maximum d'objectifs par sous-dimension", 3, 'Proposition — à valider par la DRT.'],
        ] as [$code, $libelle, $valeur, $commentaire]) {
            Parametre::updateOrCreate(['code' => $code], compact('libelle', 'valeur', 'commentaire'));
        }

        // B. Dimensions
        $dimensions = [
            ['VC', 'Créateur de Valeur (Value Creator)', 0.50, 1,
             "Capacité à générer de la valeur durable pour l'entreprise et ses parties prenantes en orientant les décisions vers l'impact business et l'avenir.",
             "Identifie et active les leviers de croissance et de rentabilité. Anticipe les évolutions du marché, priorise les initiatives à fort impact, arbitre les investissements et transforme la stratégie en résultats. Contribution à la performance globale et à l'innovation."],
            ['BO', 'Excellence Opérationnelle (Business Operator)', 0.30, 2,
             "Capacité à piloter l'activité quotidienne avec rigueur afin d'atteindre les objectifs de performance, de qualité, de coûts et de conformité.",
             "Garantit l'exécution efficace de la stratégie sur le terrain. Maîtrise les processus, les indicateurs de performance et les risques. Optimise les ressources et assure la continuité des opérations. Rigueur et efficacité dans l'exécution des tâches opérationnelles."],
            ['PD', 'People Developer', 0.20, 3,
             "Capacité à développer les compétences, l'engagement et le potentiel des collaborateurs pour soutenir une performance durable.",
             "Fait grandir les talents par le coaching, le feedback et la responsabilisation. Crée un climat de confiance et d'exigence, développe les compétences clés, donne du sens au travail et prépare la relève. Qualité des interactions, leadership et transmission des savoirs."],
        ];
        $ids = [];
        foreach ($dimensions as [$code, $libelle, $ponderation, $ordre, $definition, $description]) {
            $ids[$code] = Dimension::updateOrCreate(['code' => $code],
                compact('libelle', 'ponderation', 'ordre', 'definition', 'description') + ['actif' => true])->id;
        }

        // C. Sous-dimensions (poids égaux : 1/3 chacune)
        $tiers = round(1 / 3, 6);
        $sousDimensions = [
            ['VC-01', 'VC', 'Orientation résultats', "Contribution directe aux indicateurs de performance de l'équipe ou du service (atteinte des objectifs, impact concret)."],
            ['VC-02', 'VC', 'Amélioration continue et innovation', "Proposition d'idées, optimisation des processus, modernisation des outils ou méthodes (propositions, initiatives)."],
            ['VC-03', 'VC', "Vision d'ensemble et alignement stratégique", "Compréhension des enjeux globaux de l'entreprise et cohérence des actions individuelles avec les objectifs stratégiques."],
            ['BO-01', 'BO', 'Fiabilité et conformité opérationnelle', 'Respect des procédures, qualité des livrables, application des normes et règles internes (ponctualité, horaires, tenue, sécurité, etc.).'],
            ['BO-02', 'BO', 'Maîtrise des délais et sens des priorités', 'Respect des échéances, capacité à gérer les urgences sans compromettre la qualité.'],
            ['BO-03', 'BO', 'Efficience et autonomie', 'Capacité à produire de manière efficace, à anticiper les besoins et à travailler de façon autonome.'],
            ['PD-01', 'PD', 'Transmission des savoirs', 'Accompagnement, tutorat, coaching, partage de compétences.'],
            ['PD-02', 'PD', 'Collaboration et posture collective', 'Esprit d\'équipe, respect des autres, participation active à la dynamique de groupe.'],
            ['PD-03', 'PD', 'Leadership positif et mobilisateur', 'Capacité à entraîner les autres, à responsabiliser et à créer une dynamique constructive.'],
        ];
        foreach ($sousDimensions as $i => [$code, $dim, $libelle, $description]) {
            SousDimension::updateOrCreate(['code' => $code], [
                'dimension_id' => $ids[$dim], 'libelle' => $libelle, 'description' => $description,
                'poids' => $tiers, 'ordre' => $i + 1, 'actif' => true,
            ]);
        }

        // D. Barème
        foreach ([
            [1, 'Inférieur aux attentes', 'Objectif non atteint, écart significatif.'],
            [2, 'Partiellement conforme', 'Objectif partiellement atteint.'],
            [3, 'Conforme aux attentes', 'Objectif atteint.'],
            [4, 'Supérieur aux attentes', 'Objectif dépassé, contribution remarquable.'],
        ] as [$note, $libelle, $lecture]) {
            Bareme::updateOrCreate(['note' => $note], compact('libelle', 'lecture'));
        }

        // E. Tranches (bornes = équivalence exacte de l'ancienne échelle /12)
        foreach ([
            ['NP', 'Ne progresse pas', 25, '3 à 4', 1],
            ['RES', 'En progrès (Réserves)', 41.666667, '5 à 6', 2],
            ['POT', 'En progrès (Potentiels)', 58.333333, '7 à 8', 3],
            ['TP', 'Talent Prioritaire', 75, '9 à 10', 4],
            ['PROMO', 'Promotion', 91.666667, '11 à 12', 5],
        ] as [$code, $libelle, $borne_min, $equivalence, $ordre]) {
            Tranche::updateOrCreate(['code' => $code], compact('libelle', 'borne_min', 'equivalence', 'ordre'));
        }

        // F. Objectif stratégique de l'exercice
        $axe = AxeStrategique::updateOrCreate(['code' => 'PBT-01'], [
            'exercice' => 2027,
            'axe'      => 'Création de valeur et performance financière',
            'chantier' => 'Cap sur le milliard de PBT',
            'actif'    => true,
        ]);

        // H. Objectif imposé DAICIC (RG-20)
        ObjectifImpose::updateOrCreate(['code' => 'OBJ-IMP-01'], [
            'sous_dimension_id'  => SousDimension::where('code', 'BO-01')->value('id'),
            'axe_strategique_id' => $axe->id,
            'populations'        => ['DIRECTEUR', 'DIRECTEUR_ADJOINT', 'CHEF_DEPARTEMENT', 'RESPONSABLE'],
            'libelle'            => 'Réaliser 100 % des contrôles et déclarer 100 % des incidents demandés par le contrôleur permanent (DAICIC), dans les délais impartis.',
            'indicateur'         => '% contrôles réalisés et incidents déclarés dans les délais (reporting DAICIC)',
            'cible'              => '100 %',
            'echeance'           => '31/12',
            'actif'              => true,
        ]);
    }
}
