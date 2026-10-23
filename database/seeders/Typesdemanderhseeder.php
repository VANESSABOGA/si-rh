<?php

namespace Database\Seeders;

use App\Models\TypeDemandeRh;
use Illuminate\Database\Seeder;

class TypesDemandeRhSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'code' => TypeDemandeRh::ATTESTATION_TRAVAIL,
                'libelle' => "Demande d'attestation de travail",
                'description' => "Attestation simple confirmant l'emploi du collaborateur.",
                'necessite_validation' => false,
                'delai_traitement' => 2,
            ],
            [
                'code' => TypeDemandeRh::CERTIFICAT_TRAVAIL,
                'libelle' => 'Demande de certificat de travail',
                'description' => "Certificat détaillant la période et la nature de l'emploi.",
                'necessite_validation' => true,
                'delai_traitement' => 3,
            ],
            [
                'code' => TypeDemandeRh::BULLETINS_PAIE,
                'libelle' => 'Demande de copies de bulletins de paie',
                'description' => 'Copie d\'un ou plusieurs bulletins de paie (mois, année ou période).',
                'necessite_validation' => false,
                'delai_traitement' => 1,
            ],
            [
                'code' => TypeDemandeRh::COURRIER_ADMINISTRATIF,
                'libelle' => 'Sollicitation de courrier administratif',
                'description' => 'Courrier administratif divers (banque, ambassade, organisme, etc.).',
                'necessite_validation' => true,
                'delai_traitement' => 5,
            ],
            [
                'code' => TypeDemandeRh::DOCUMENT_RH,
                'libelle' => 'Demande de document RH',
                'description' => 'Catégorie extensible pour tout autre document mis à disposition par le RH.',
                'necessite_validation' => false,
                'delai_traitement' => 3,
            ],
            [
                'code' => TypeDemandeRh::MODIFICATION_INFOS_PERSONNELLES,
                'libelle' => "Modification d'informations personnelles",
                'description' => 'Mise à jour téléphone, adresse, situation familiale, coordonnées bancaires, etc.',
                'necessite_validation' => true,
                'delai_traitement' => 5,
            ],
            [
                'code' => TypeDemandeRh::AUTRE,
                'libelle' => 'Autre demande RH',
                'description' => 'Formulaire générique pour tout besoin non couvert par les catégories ci-dessus.',
                'necessite_validation' => true,
                'delai_traitement' => 5,
            ],
        ];

        foreach ($types as $type) {
            TypeDemandeRh::updateOrCreate(
                ['code' => $type['code']],
                $type
            );
        }
    }
}
