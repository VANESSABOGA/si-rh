<?php

return [

    // Hash bcrypt du mot de passe admin. Ne JAMAIS mettre le mot de passe en clair ici.
    // Générer le hash avec : php artisan tinker
    //   >>> Hash::make('votre-mot-de-passe')
    // Hash::make('Yako!2026')
    // puis coller le résultat dans .env : BAROMETRE_ADMIN_PASSWORD_HASH="$2y$..."
    'admin_password_hash' => env('BAROMETRE_ADMIN_PASSWORD_HASH'),

    // Fichier de stockage des réponses (JSON Lines : une réponse par ligne)
    'storage_file' => storage_path('app/barometre/responses.jsonl'),

    // Structure du questionnaire. Utilisée à la fois pour générer le JS du
    // questionnaire (affichage, navigation, dépendances) et pour la
    // validation côté serveur (BarometreController::validateAnswers).
    'steps' => [
        [
            'id' => 'general',
            'eyebrow' => 'I. Informations générales',
            'title' => 'Quelques informations sur vous',
            'desc' => "Ces données restent anonymes et servent uniquement à analyser les résultats par catégorie.",
            'questions' => [
                ['id' => 'q1', 'label' => "Quelle est votre tranche d'âge ?", 'required' => false, 'type' => 'radio',
                    'options' => ['20 - 29 ans', '30 - 39 ans', '40 - 49 ans', '50 ans et +']],
                ['id' => 'q2', 'label' => 'Votre catégorie socioprofessionnelle ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Stagiaire', 'Employé(e)', 'Agent de maitrise', 'Cadre', 'Cadre Hors Catégorie']],
                ['id' => 'q3', 'label' => 'Quelle est votre direction/département ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Direction Générale', 'Direction du Développement Commercial', 'Direction Technique et Actuariat', 'Direction Financière et Comptable','Direction de l\'Audit et de la Conformité', "Direction Système d'information", 'Département Ressources Humaines', 'Département Moyens Généraux', 'Département Stratégie et Organisation']],
                ['id' => 'q4', 'label' => 'Depuis combien de temps travaillez-vous dans l’entreprise ?', 'required' => true, 'type' => 'radio',
                    'hint' => "Les réponses des collaborateurs ayant moins de 3 mois d'ancienneté ne sont pas incluses dans les statistiques, mais restent les bienvenues.",
                    'options' => ['3 mois et -', '3 - 12 mois', '1 - 3 ans', '3 - 5 ans', '5 ans et +']],
            ],
        ],
        [
            'id' => 'ambiance',
            'eyebrow' => 'II. Ambiance et relations de travail',
            'title' => 'L’ambiance au quotidien',
            'desc' => 'Parlons de votre équipe et de vos relations avec vos collègues.',
            'questions' => [
                ['id' => 'q5', 'label' => 'Comment évaluez-vous l’ambiance générale au sein de votre équipe ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Très bonne', 'Bonne', 'Moyenne', 'Mauvaise']],
                ['id' => 'q6', 'label' => 'Vous sentez-vous respecté(e) et écouté(e) par vos collègues ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Toujours', 'Souvent', 'Parfois', 'Rarement']],
                ['id' => 'q7', 'label' => 'Comment qualifieriez-vous la collaboration entre les services ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Excellente', 'Bonne', 'Moyenne', 'Faible']],
            ],
        ],
        [
            'id' => 'management',
            'eyebrow' => 'III. Management et communication',
            'title' => 'Management et communication',
            'desc' => 'Votre expérience avec votre hiérarchie et la communication interne.',
            'questions' => [
                ['id' => 'q8', 'label' => 'Votre supérieur hiérarchique communique-t-il clairement les attentes et objectifs ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Oui, tout à fait', 'Plutôt oui', 'Plutôt non', 'Pas du tout']],
                ['id' => 'q9', 'label' => 'Vous sentez-vous soutenu(e) et valorisé(e) par votre manager ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Toujours', 'Souvent', 'Parfois', 'Jamais']],
                ['id' => 'q_fb_reg', 'label' => 'Recevez-vous régulièrement un feedback de votre manager ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Jamais', 'Rarement', 'Souvent', 'Tout le temps']],
                ['id' => 'q_fb_mode', 'label' => 'Si oui, par quel mode ?', 'required' => true, 'type' => 'radio',
                    'options' => ['En entretien', 'Par courriel', 'Par message instantané'],
                    'dependsOn' => ['qid' => 'q_fb_reg', 'values' => ['Souvent', 'Tout le temps', 'Rarement']]],
                ['id' => 'q_fb_help', 'label' => 'Diriez-vous que ce feedback vous aide concrètement à progresser dans votre poste ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Pas du tout', 'Un peu', 'Beaucoup', 'Totalement'],
                    'dependsOn' => ['qid' => 'q_fb_reg', 'values' => ['Souvent', 'Tout le temps']]],
                ['id' => 'q_fb_wish', 'label' => 'Souhaiteriez-vous recevoir un feedback plus régulier de votre manager ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Oui', 'Non', 'Sans avis'],
                    'dependsOn' => ['qid' => 'q_fb_reg', 'values' => ['Jamais', 'Rarement']]],
                ['id' => 'q10', 'label' => 'La communication interne (RH, direction, notes, réunions, etc.) est-elle claire et efficace ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Oui, très bonne', 'Assez claire', 'Peu claire', 'Pas du tout']],
            ],
        ],
        [
            'id' => 'conditions',
            'eyebrow' => 'IV. Conditions de travail',
            'title' => 'Vos conditions de travail',
            'desc' => 'Votre environnement et les moyens mis à votre disposition.',
            'questions' => [
                ['id' => 'q11', 'label' => 'Êtes-vous satisfait(e) de votre environnement de travail (locaux, équipements, sécurité, etc.) ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Très satisfait(e)', 'Satisfait(e)', 'Peu satisfait(e)', 'Pas du tout satisfait(e)']],
                ['id' => 'q12', 'label' => 'Disposez-vous des moyens nécessaires pour bien accomplir vos missions ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Oui, toujours', 'La plupart du temps', 'Rarement', 'Jamais']],
                ['id' => 'q13', 'label' => 'Selon vous, qu’est-ce qui vous permettierait de mieux accomplir vos missions (temps, informations, données, documents, systèmes, etc.) ?', 'required' => true, 'type' => 'text'],
            ],
        ],
        [
            'id' => 'motivation',
            'eyebrow' => 'V. Motivation et reconnaissance',
            'title' => 'Motivation et reconnaissance',
            'desc' => '',
            'questions' => [
                ['id' => 'q14', 'label' => 'Vous sentez-vous motivé(e) à venir travailler chaque jour ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Oui, tout à fait', 'Plutôt oui', 'Plutôt non', 'Pas du tout']],
                ['id' => 'q15', 'label' => 'Pensez-vous que vos efforts et vos résultats sont reconnus à leur juste valeur ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Oui', 'Partiellement', 'Non']],
            ],
        ],
        [
            'id' => 'equilibre',
            'eyebrow' => 'VI. Équilibre vie professionnelle/personnelle',
            'title' => 'Équilibre vie pro / vie perso',
            'desc' => '',
            'questions' => [
                ['id' => 'q16', 'label' => 'Parvenez-vous à maintenir un bon équilibre entre votre vie professionnelle et personnelle ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Oui, très bien', 'Assez bien', 'Difficilement', 'Pas du tout']],
                ['id' => 'q17', 'label' => 'Votre charge de travail vous paraît-elle adaptée ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Oui', 'Moyennement', 'Non']],
            ],
        ],
        [
            'id' => 'satisfaction',
            'eyebrow' => 'VII. Satisfaction globale et suggestions',
            'title' => 'Satisfaction globale',
            'desc' => '',
            'questions' => [
                ['id' => 'q18', 'label' => 'Globalement, êtes-vous satisfait(e) de travailler au sein de cette entreprise ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Très satisfait(e)', 'Satisfait(e)', 'Peu satisfait(e)', 'Pas du tout satisfait(e)']],
                ['id' => 'q19', 'label' => 'À quel horizon vous projetez-vous en tant que salarié(e) au sein de Yako Africa ?', 'required' => true, 'type' => 'radio',
                    'options' => ['moins de 6 mois', '6 - 12 mois', '1 - 3 ans', '3 ans et +']],
                ['id' => 'q20', 'label' => 'Recommanderiez-vous cette entreprise à un proche comme un bon lieu de travail ?', 'required' => true, 'type' => 'radio',
                    'options' => ['Oui, sans hésiter', 'Oui, probablement', 'Non, pas vraiment', 'Non, jamais']],
            ],
        ],
        [
            'id' => 'suggestions',
            'eyebrow' => 'VIII. Suggestions',
            'title' => 'Vos suggestions',
            'desc' => 'Vos derniers mots comptent : ils orientent directement nos priorités.',
            'questions' => [
                ['id' => 'q21', 'label' => 'Selon vous, quels sont les 3 points forts de l’entreprise ?', 'required' => true, 'type' => 'text'],
                ['id' => 'q22', 'label' => 'Quels sont les axes d’amélioration prioritaires selon vous ?', 'required' => true, 'type' => 'text'],
                ['id' => 'q23', 'label' => 'Souhaitez-vous ajouter un commentaire ou une suggestion complémentaire ?', 'required' => false, 'type' => 'text'],
            ],
        ],
        ['type' => 'thanks'],
    ],

    // Définitions des indicateurs (KPI) affichés dans le tableau de bord admin
    'kpi_defs' => [
        ['id' => 'q18', 'title' => 'Satisfaction globale', 'positive' => ['Très satisfait(e)', 'Satisfait(e)']],
        ['id' => 'q20', 'title' => 'Recommandation de l’entreprise', 'positive' => ['Oui, sans hésiter', 'Oui, probablement']],
        ['id' => 'q5', 'title' => 'Ambiance d’équipe positive', 'positive' => ['Très bonne', 'Bonne']],
        ['id' => 'q9', 'title' => 'Soutien perçu du manager', 'positive' => ['Toujours', 'Souvent']],
        ['id' => 'q15', 'title' => 'Reconnaissance perçue', 'positive' => ['Oui', 'Partiellement']],
        ['id' => 'q16', 'title' => 'Équilibre vie pro/perso', 'positive' => ['Oui, très bien', 'Assez bien']],
    ],

];
