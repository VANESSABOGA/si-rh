@extends('layouts.main')

@section('content')

    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-light: rgba(3, 63, 31, 0.06);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-gold-light: rgba(249, 178, 51, 0.12);
            --rh-danger: #dc3545;
            --rh-danger-light: rgba(220, 53, 69, 0.08);
            --rh-success: #198754;
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
            --rh-radius: 14px;
        }

        * {
            box-sizing: border-box;
        }

        .page-content {
            max-width: 1000px;
            margin: 0 auto;
            padding: 1.5rem 1rem;
        }

        .ci-page-title {
            color: var(--rh-primary);
            font-weight: 700;
        }

        /* HERO */
        .ci-hero {
            border-radius: var(--rh-radius);
            padding: 1.75rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
            margin-bottom: 1.5rem;
        }

        .ci-hero h1 {
            color: #fff;
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0 0 .35rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .ci-hero h1 i {
            color: var(--rh-gold);
        }

        .ci-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .82);
            font-size: .88rem;
        }

        /* BANDEAU INFO */
        .ci-alert-warn {
            background: var(--rh-gold-light);
            border-left: 4px solid var(--rh-gold);
            border-radius: 10px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: .85rem;
            font-size: .85rem;
            color: #334155;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .ci-alert-warn i {
            color: var(--rh-gold-hover);
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        /* STEPPER */
        .ci-progress-bar-container {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 1.5rem 1.5rem 1rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .03);
        }

        .ci-steps {
            display: flex;
            justify-content: space-between;
            gap: .5rem;
        }

        .ci-step {
            flex: 1;
            text-align: center;
            padding: 0 .35rem;
            position: relative;
        }

        .ci-step::after {
            content: '';
            position: absolute;
            top: 19px;
            left: calc(50% + 24px);
            right: calc(-50% + 24px);
            height: 2px;
            background: #e5e9ef;
            z-index: 0;
            transition: background .3s ease;
        }

        .ci-step:last-child::after {
            display: none;
        }

        .ci-step.completed::after {
            background: var(--rh-gold);
        }

        .ci-step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .9rem;
            background: #f1f5f9;
            color: var(--rh-muted);
            border: 2px solid transparent;
            transition: all .3s ease;
            margin: 0 auto .5rem;
            position: relative;
            z-index: 1;
        }

        .ci-step-circle.active {
            background: var(--rh-primary);
            color: #fff;
            box-shadow: 0 0 0 4px rgba(3, 63, 31, .1);
        }

        .ci-step-circle.done {
            background: var(--rh-gold);
            color: var(--rh-primary);
        }

        .ci-step-label {
            font-size: .74rem;
            font-weight: 600;
            color: var(--rh-muted);
            line-height: 1.3;
        }

        .ci-step.active .ci-step-label,
        .ci-step.done .ci-step-label {
            color: var(--rh-primary);
        }

        .ci-progress-line {
            height: 4px;
            background: #e5e9ef;
            border-radius: 4px;
            margin-top: 1rem;
            overflow: hidden;
        }

        .ci-progress-line-fill {
            height: 100%;
            width: 33%;
            background: linear-gradient(90deg, var(--rh-primary), var(--rh-gold));
            border-radius: 4px;
            transition: width .4s ease;
        }

        /* CARD */
        .ci-card {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            overflow: hidden;
            margin-bottom: 1.25rem;
        }

        .ci-card-header {
            background: linear-gradient(90deg, #f8fafc 0%, #fff 100%);
            border-bottom: 1px solid var(--rh-border);
            padding: .95rem 1.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .ci-card-header h6 {
            color: var(--rh-primary);
            font-weight: 700;
            text-transform: uppercase;
            font-size: .78rem;
            letter-spacing: .06em;
            display: flex;
            align-items: center;
            margin: 0;
        }

        .ci-card-header h6 i {
            color: var(--rh-gold);
            font-size: 1.2rem;
            margin-right: .55rem;
        }

        .ci-card-header .ci-step-badge {
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            font-size: .68rem;
            font-weight: 700;
            padding: .25rem .65rem;
            border-radius: 50rem;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .ci-card-body {
            padding: 1.5rem;
        }

        /* FORM */
        .ci-label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: .4rem;
            line-height: 1.4;
        }

        .ci-label .required {
            color: var(--rh-danger);
            font-weight: 700;
            margin-left: .1rem;
        }

        .ci-label .ci-optional {
            color: var(--rh-muted);
            font-weight: 400;
            font-size: .72rem;
            font-style: italic;
            margin-left: .3rem;
        }

        .form-control,
        .form-select {
            font-size: .88rem;
            border: 1px solid var(--rh-border);
            border-radius: 10px;
            padding: .65rem .9rem;
            transition: border-color .2s ease, box-shadow .2s ease;
            min-height: 44px;
            width: 100%;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem var(--rh-primary-light);
            outline: none;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
            line-height: 1.6;
            font-family: inherit;
        }

        .ci-readonly {
            background: #f8fafc !important;
            color: #475569 !important;
            cursor: not-allowed;
            border-style: dashed !important;
        }

        .form-text {
            font-size: .72rem;
            color: var(--rh-muted);
            margin-top: .35rem;
            display: flex;
            align-items: flex-start;
            gap: .3rem;
        }

        .form-text i {
            margin-top: .15rem;
            flex-shrink: 0;
        }

        .ci-char-count {
            font-size: .72rem;
            color: var(--rh-muted);
            text-align: right;
            margin-top: .25rem;
        }

        .ci-char-count.warn {
            color: var(--rh-danger);
        }

        /* RADIO CARDS */
        .ci-radio-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: .85rem;
        }

        .ci-radio {
            position: relative;
        }

        .ci-radio input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .ci-radio label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            padding: 1rem 1.15rem;
            border: 2px solid var(--rh-border);
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: .88rem;
            color: var(--rh-muted);
            transition: all .2s ease;
            background: #fff;
            text-align: center;
            height: 100%;
            margin: 0;
        }

        .ci-radio label i {
            font-size: 1.35rem;
        }

        .ci-radio:hover label {
            border-color: var(--rh-gold);
            background: var(--rh-gold-light);
        }

        .ci-radio input[type="radio"]:checked+label {
            border-color: var(--rh-primary);
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            box-shadow: 0 0 0 3px rgba(3, 63, 31, .08);
        }

        .ci-radio.ci-radio-oui input[type="radio"]:checked+label {
            border-color: var(--rh-danger);
            background: var(--rh-danger-light);
            color: var(--rh-danger);
        }

        /* CHECKBOX CARDS */
        .ci-checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: .65rem;
        }

        .ci-checkbox {
            display: flex;
            align-items: flex-start;
            gap: .65rem;
            padding: .85rem 1rem;
            border: 2px solid var(--rh-border);
            border-radius: 10px;
            cursor: pointer;
            transition: all .2s ease;
            background: #fff;
            font-size: .84rem;
            color: #334155;
            margin: 0;
            line-height: 1.5;
        }

        .ci-checkbox:hover {
            border-color: var(--rh-gold);
            background: var(--rh-gold-light);
            transform: translateY(-1px);
        }

        .ci-checkbox input[type="checkbox"] {
            margin-top: .15rem;
            accent-color: var(--rh-primary);
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .ci-checkbox:has(input:checked) {
            border-color: var(--rh-primary);
            background: var(--rh-primary-light);
            box-shadow: 0 0 0 3px rgba(3, 63, 31, .06);
        }

        /* DYNAMIC BLOCKS */
        .ci-section-hidden {
            display: none !important;
        }

        .ci-dynamic-block {
            background: linear-gradient(135deg, #f8fafc 0%, #fff 100%);
            border: 1px solid var(--rh-border);
            border-left: 4px solid var(--rh-gold);
            border-radius: 12px;
            padding: 1.25rem 1.35rem;
            margin-bottom: 1.25rem;
            animation: slideDown .3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .ci-dynamic-block .ci-block-title {
            font-size: .78rem;
            font-weight: 700;
            color: var(--rh-primary);
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: .85rem;
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .ci-dynamic-block .ci-block-title i {
            color: var(--rh-gold);
            font-size: 1rem;
        }

        /* HONNEUR */
        .ci-honneur {
            background: linear-gradient(135deg, var(--rh-primary-light) 0%, #fff 100%);
            border-left: 4px solid var(--rh-primary);
            border-radius: 12px;
            padding: 1.15rem 1.35rem;
            font-size: .86rem;
            color: #334155;
            line-height: 1.7;
            font-style: italic;
            margin-bottom: 1rem;
        }

        .ci-honneur strong {
            font-style: normal;
            color: var(--rh-primary);
            display: block;
            margin-bottom: .35rem;
        }

        /* CONSENT BOX */
        .ci-consent-box {
            border: 2px dashed var(--rh-border);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            background: #fafbfc;
        }

        .ci-notice {
            font-size: .83rem;
            color: #334155;
            line-height: 1.7;
            max-height: 280px;
            overflow-y: auto;
            padding-right: .75rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid var(--rh-border);
            padding-bottom: 1rem;
        }

        .ci-notice::-webkit-scrollbar {
            width: 6px;
        }

        .ci-notice::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .ci-notice h5 {
            color: var(--rh-primary);
            font-size: .95rem;
            font-weight: 700;
            margin-bottom: .85rem;
        }

        .ci-notice p {
            margin-bottom: .55rem;
        }

        .ci-consent-item {
            display: flex;
            align-items: flex-start;
            gap: .65rem;
            padding: .85rem 1rem;
            border: 2px solid var(--rh-border);
            border-radius: 10px;
            margin-bottom: .6rem;
            cursor: pointer;
            transition: all .2s ease;
            background: #fff;
        }

        .ci-consent-item:hover {
            border-color: var(--rh-gold);
            background: var(--rh-gold-light);
        }

        .ci-consent-item:has(input:checked) {
            border-color: var(--rh-primary);
            background: var(--rh-primary-light);
        }

        .ci-consent-item input[type="checkbox"] {
            margin-top: .15rem;
            accent-color: var(--rh-primary);
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .ci-consent-item label {
            cursor: pointer;
            margin: 0;
            font-size: .83rem;
            color: #334155;
            line-height: 1.55;
        }

        /* BUTTONS */
        .ci-btn {
            font-weight: 700;
            padding: .8rem 1.75rem;
            border-radius: 10px;
            transition: all .2s ease;
            font-size: .9rem;
            border: 1px solid transparent;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .35rem;
            text-decoration: none;
        }

        .ci-btn-primary {
            background: var(--rh-primary);
            color: #fff;
            border-color: var(--rh-primary);
        }

        .ci-btn-primary:hover {
            background: var(--rh-primary-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(3, 63, 31, .2);
        }

        .ci-btn-gold {
            background: var(--rh-gold);
            color: var(--rh-primary);
            border-color: var(--rh-gold);
        }

        .ci-btn-gold:hover {
            background: var(--rh-gold-hover);
            color: var(--rh-primary);
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(249, 178, 51, .25);
        }

        .ci-btn-outline {
            background: #fff;
            color: var(--rh-muted);
            border-color: var(--rh-border);
            font-weight: 500;
        }

        .ci-btn-outline:hover {
            background: #f8fafc;
            color: #334155;
            border-color: #94a3b8;
        }

        .ci-btn:disabled {
            background: #cbd5e1 !important;
            border-color: #cbd5e1 !important;
            color: #64748b !important;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        /* STEP PANEL */
        .ci-step-panel {
            display: none;
            animation: fadeIn .35s ease;
        }

        .ci-step-panel.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(12px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* NAV BAR */
        .ci-nav-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            flex-wrap: wrap;
        }

        .ci-nav-info {
            font-size: .8rem;
            color: var(--rh-muted);
            font-weight: 600;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .ci-hero {
                padding: 1.25rem 1.35rem;
            }

            .ci-hero h1 {
                font-size: 1.1rem;
            }

            .ci-card-body {
                padding: 1.15rem;
            }

            .ci-step-label {
                font-size: .62rem;
            }

            .ci-step-circle {
                width: 32px;
                height: 32px;
                font-size: .78rem;
            }

            .ci-step::after {
                top: 15px;
                left: calc(50% + 18px);
                right: calc(-50% + 18px);
            }

            .ci-nav-bar {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .ci-nav-bar .ci-btn {
                width: 100%;
            }

            .ci-nav-bar .ci-nav-info {
                text-align: center;
                order: -1;
                margin-bottom: .5rem;
            }
        }
    </style>

    @php
        // ====== PRÉ-REMPLISSAGE ======
        $conflit = $declaration->conflit;
        $honneur = $declaration->declarationHonneur;

        // Natures sélectionnées (JSON stocké en base)
        $naturesSelected = old('nature_conflit', []);
        if (empty($naturesSelected) && $conflit?->nature_conflit) {
            $naturesSelected = is_string($conflit->nature_conflit)
                ? json_decode($conflit->nature_conflit, true) ?? []
                : $conflit->nature_conflit;
        }

        // Valeurs utilitaires
        $reponseQ1 = old('reponse_q1', $declaration->reponse_q1);
        $dateDebut = old(
            'date_debut_situation',
            $conflit?->date_debut_situation
                ? \Carbon\Carbon::parse($conflit->date_debut_situation)->format('Y-m-d')
                : null,
        );

        // Société requise si certaines natures
        $besoinSociete = !empty(
            array_intersect((array) $naturesSelected, [
                'PARTICIPATION_FINANCIERE',
                'ACTIVITE_EXTERNE',
                'FONCTION_ADMINISTRATEUR',
            ])
        );
        $besoinClient = in_array('LIEN_FAMILIAL', (array) $naturesSelected);
        $besoinRelation = in_array('RELATION_PERSONNELLE', (array) $naturesSelected);
        $besoinCadeaux = in_array('CADEAUX_AVANTAGES', (array) $naturesSelected);

        // Liste des natures (libellés)
        $natures = [
            'PARTICIPATION_FINANCIERE' => 'Participation financière dans une entreprise partenaire ou prestataire',
            'LIEN_FAMILIAL' => 'Lien familial avec un client, fournisseur ou partenaire',
            'ACTIVITE_EXTERNE' => 'Activité professionnelle externe',
            'FONCTION_ADMINISTRATEUR' => "Fonction d'administrateur ou de dirigeant dans une autre structure",
            'RELATION_PERSONNELLE' => 'Relation personnelle pouvant influencer une décision professionnelle',
            'CADEAUX_AVANTAGES' => 'Cadeaux, avantages ou invitations reçus',
            'AUTRE' => 'Autre',
        ];
    @endphp

    <div class="page-content">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 ci-page-title">CONFORMITÉ</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('conflits.index') }}" class="text-decoration-none"
                                style="color: var(--rh-primary);">
                                Mes déclarations
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('conflits.show', $declaration) }}" class="text-decoration-none"
                                style="color: var(--rh-primary);">
                                {{ $declaration->reference }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                            Modification
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- HERO --}}
        <div class="ci-hero">
            <h1><i class="bx bx-edit"></i> Modification de la déclaration</h1>
            <p>
                Référence : <strong>{{ $declaration->reference }}</strong> —
                Dernière modification :
                {{ $declaration->date_derniere_modif
                    ? \Carbon\Carbon::parse($declaration->date_derniere_modif)->format('d/m/Y à H:i')
                    : '—' }}
            </p>
        </div>

        {{-- BANDEAU INFO --}}
        <div class="ci-alert-warn">
            <i class="bx bx-info-circle"></i>
            <div>
                <strong>Information :</strong> Vous pouvez modifier votre déclaration tant qu'elle n'a pas été
                traitée par la cellule Conformité. Toute modification sera horodatée et l'agent traitant en sera informé.
            </div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success mb-4 border-0 rounded-3" role="alert">
                <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger mb-4 border-0 rounded-3" role="alert">
                <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger mb-4 border-0 rounded-3" role="alert">
                <i class="bx bx-error-circle me-1"></i>
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- STEPPER (3 étapes — Identification étant en lecture seule) --}}
        <div class="ci-progress-bar-container">
            <div class="ci-steps" id="stepperEdit"></div>
            <div class="ci-progress-line">
                <div class="ci-progress-line-fill" id="progressFillEdit"></div>
            </div>
        </div>

        {{-- FORMULAIRE --}}
        <form id="formEdit" action="{{ route('conflits.update', $declaration) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            {{-- ============================================================
             ÉTAPE 1 — IDENTIFICATION (lecture seule)
        ============================================================ --}}
            <div class="ci-step-panel active" data-step="1">
                <div class="ci-card">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-user-circle"></i> 1. Identification (lecture seule)</h6>
                        <span class="ci-step-badge">Étape 1 / 3</span>
                    </div>
                    <div class="ci-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="ci-label">Nom et Prénoms</label>
                                <input type="text" class="form-control ci-readonly"
                                    value="{{ $declaration->nom_prenoms }}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="ci-label">Matricule</label>
                                <input type="text" class="form-control ci-readonly"
                                    value="{{ $declaration->matricule }}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="ci-label">Fonction</label>
                                <input type="text" class="form-control ci-readonly"
                                    value="{{ $declaration->fonction ?? '—' }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="ci-label">Direction</label>
                                <input type="text" class="form-control ci-readonly"
                                    value="{{ $declaration->direction ?? '—' }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="ci-label">Département</label>
                                <input type="text" class="form-control ci-readonly"
                                    value="{{ $declaration->departement ?? '—' }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="ci-label">Adresse e-mail professionnelle</label>
                                <input type="email" class="form-control ci-readonly"
                                    value="{{ $declaration->email_pro ?? '—' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="ci-label">Nom et prénoms du N+1</label>
                                <input type="text" class="form-control ci-readonly"
                                    value="{{ $declaration->nom_n1 ?? '—' }}" readonly>
                            </div>
                        </div>
                        <div class="form-text mt-3">
                            <i class="bx bx-lock-alt"></i>
                            Les informations d'identification ne sont pas modifiables. Contactez la cellule Conformité en
                            cas d'erreur.
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================================
             ÉTAPE 2 — DÉCLARATION
        ============================================================ --}}
            <div class="ci-step-panel" data-step="2">
                <div class="ci-card">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-help-circle"></i> 2. Déclaration</h6>
                        <span class="ci-step-badge">Étape 2 / 3</span>
                    </div>
                    <div class="ci-card-body">

                        {{-- Q1 --}}
                        <div class="mb-4">
                            <label class="ci-label d-block mb-3">
                                <span class="required">*</span>
                                Avez-vous actuellement connaissance d'une situation de conflit d'intérêts réel,
                                potentiel ou apparent à votre niveau ?
                            </label>
                            <div class="ci-radio-group">
                                <div class="ci-radio ci-radio-oui">
                                    <input type="radio" id="edit_oui" name="reponse_q1" value="OUI"
                                        @checked($reponseQ1 === 'OUI')>
                                    <label for="edit_oui"><i class="bx bx-check-circle"></i> Oui</label>
                                </div>
                                <div class="ci-radio">
                                    <input type="radio" id="edit_non" name="reponse_q1" value="NON"
                                        @checked($reponseQ1 === 'NON')>
                                    <label for="edit_non"><i class="bx bx-x-circle"></i> Non</label>
                                </div>
                            </div>
                            @error('reponse_q1')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- BLOC NON --}}
                        <div id="edit_blocNon" class="ci-section-hidden">
                            <div class="ci-dynamic-block">
                                <div class="ci-block-title"><i class="bx bx-check-shield"></i> Déclaration sur l'honneur
                                </div>
                                <div class="ci-honneur">
                                    <strong>Engagement du déclarant</strong>
                                    Je certifie sur l'honneur ne pas être en situation de conflit d'intérêts réel,
                                    potentiel ou apparent à la date de la présente déclaration et m'engage à signaler
                                    toute situation future pouvant constituer un conflit d'intérêts.
                                </div>
                                <div class="ci-consent-item">
                                    <input type="checkbox" id="edit_certification" name="certification_honneur"
                                        value="1" @checked(old('certification_honneur', $honneur?->certification_honneur ?? false))>
                                    <label for="edit_certification">
                                        <span class="required">*</span> Je certifie sur l'honneur l'exactitude des
                                        informations déclarées ci-dessus.
                                    </label>
                                </div>
                                @error('certification_honneur')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- BLOC OUI --}}
                        <div id="edit_blocOui" class="ci-section-hidden">

                            {{-- Natures --}}
                            <div class="mb-4">
                                <label class="ci-label d-block mb-3">
                                    <span class="required">*</span> Nature du conflit d'intérêts
                                    <span
                                        style="background:var(--rh-danger-light);color:var(--rh-danger);font-size:.68rem;font-weight:700;padding:.2rem .55rem;border-radius:4px;text-transform:uppercase;margin-left:.5rem;">
                                        Plusieurs choix possibles
                                    </span>
                                </label>
                                <div class="ci-checkbox-group">
                                    @foreach ($natures as $key => $label)
                                        <label class="ci-checkbox">
                                            <input type="checkbox" name="nature_conflit[]" value="{{ $key }}"
                                                class="nature-checkbox" data-nature="{{ $key }}"
                                                @checked(in_array($key, (array) $naturesSelected))>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('nature_conflit')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Société --}}
                            <div id="edit_blocSociete" class="ci-section-hidden">
                                <div class="ci-dynamic-block">
                                    <div class="ci-block-title"><i class="bx bx-buildings"></i> Société ou organisation
                                        concernée</div>
                                    <label class="ci-label"><span class="required">*</span> Nom de la société ou
                                        organisation</label>
                                    <input type="text" class="form-control" name="personne_societe_concernee"
                                        maxlength="255"
                                        value="{{ old('personne_societe_concernee', $conflit?->personne_societe_concernee) }}"
                                        placeholder="Ex. Société ABC, Cabinet XYZ...">
                                    @error('personne_societe_concernee')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Client / fournisseur --}}
                            <div id="edit_blocClient" class="ci-section-hidden">
                                <div class="ci-dynamic-block">
                                    <div class="ci-block-title"><i class="bx bx-link"></i> Client, fournisseur ou
                                        partenaire concerné</div>
                                    <label class="ci-label"><span class="required">*</span> Nom du client, fournisseur ou
                                        partenaire</label>
                                    <input type="text" class="form-control" name="client_fournisseur_partenaire"
                                        maxlength="255"
                                        value="{{ old('client_fournisseur_partenaire', $conflit?->client_fournisseur_partenaire) }}"
                                        placeholder="Ex. Client ABC...">
                                    @error('client_fournisseur_partenaire')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Relation personnelle --}}
                            <div id="edit_blocRelation" class="ci-section-hidden">
                                <div class="ci-dynamic-block">
                                    <div class="ci-block-title"><i class="bx bx-user"></i> Relation personnelle — Personne
                                        concernée</div>
                                    <label class="ci-label d-block mb-2"><span class="required">*</span> La personne
                                        est-elle en interne ou en externe ?</label>
                                    <div class="ci-radio-group mb-3">
                                        <div class="ci-radio">
                                            <input type="radio" id="edit_rel_int" name="relation_type" value="INTERNE"
                                                @checked(old('relation_type', $conflit?->relation_type) === 'INTERNE')>
                                            <label for="edit_rel_int"><i class="bx bx-buildings"></i> En interne</label>
                                        </div>
                                        <div class="ci-radio">
                                            <input type="radio" id="edit_rel_ext" name="relation_type" value="EXTERNE"
                                                @checked(old('relation_type', $conflit?->relation_type) === 'EXTERNE')>
                                            <label for="edit_rel_ext"><i class="bx bx-world"></i> En externe</label>
                                        </div>
                                    </div>
                                    <div id="edit_rel_interne" class="ci-section-hidden">
                                        <label class="ci-label"><span class="required">*</span> Sélectionnez l'agent
                                            concerné</label>
                                        <select class="form-select" name="relation_agent_id">
                                            <option value="">— Sélectionner un agent —</option>
                                            @foreach ($agents as $a)
                                                <option value="{{ $a->id }}" @selected(old('relation_agent_id', $conflit?->relation_agent_id) == $a->id)>
                                                    {{ $a->matricule }} — {{ $a->nom }} {{ $a->prenom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('relation_agent_id')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div id="edit_rel_externe" class="ci-section-hidden">
                                        <label class="ci-label"><span class="required">*</span> Nom et prénoms de la
                                            personne</label>
                                        <input type="text" class="form-control" name="relation_nom_externe"
                                            maxlength="255"
                                            value="{{ old('relation_nom_externe', $conflit?->relation_nom_externe) }}"
                                            placeholder="Ex. M. KOUAME Jean">
                                        @error('relation_nom_externe')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Cadeaux --}}
                            <div id="edit_blocCadeaux" class="ci-section-hidden">
                                <div class="ci-dynamic-block">
                                    <div class="ci-block-title"><i class="bx bx-gift"></i> Cadeaux, avantages ou
                                        invitations</div>
                                    <label class="ci-label d-block mb-2"><span class="required">*</span> Interne ou
                                        externe ?</label>
                                    <div class="ci-radio-group mb-3">
                                        <div class="ci-radio">
                                            <input type="radio" id="edit_cad_int" name="cadeau_type" value="INTERNE"
                                                @checked(old('cadeau_type', $conflit?->cadeau_type) === 'INTERNE')>
                                            <label for="edit_cad_int"><i class="bx bx-buildings"></i> En interne</label>
                                        </div>
                                        <div class="ci-radio">
                                            <input type="radio" id="edit_cad_ext" name="cadeau_type" value="EXTERNE"
                                                @checked(old('cadeau_type', $conflit?->cadeau_type) === 'EXTERNE')>
                                            <label for="edit_cad_ext"><i class="bx bx-world"></i> En externe</label>
                                        </div>
                                    </div>
                                    <div id="edit_cad_interne" class="ci-section-hidden">
                                        <label class="ci-label"><span class="required">*</span> Agent concerné</label>
                                        <select class="form-select" name="cadeau_agent_id">
                                            <option value="">— Sélectionner —</option>
                                            @foreach ($agents as $a)
                                                <option value="{{ $a->id }}" @selected(old('cadeau_agent_id', $conflit?->cadeau_agent_id) == $a->id)>
                                                    {{ $a->matricule }} — {{ $a->nom }} {{ $a->prenom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('cadeau_agent_id')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div id="edit_cad_externe" class="ci-section-hidden">
                                        <label class="ci-label"><span class="required">*</span> Nom et prénoms</label>
                                        <input type="text" class="form-control" name="cadeau_nom_externe"
                                            maxlength="255"
                                            value="{{ old('cadeau_nom_externe', $conflit?->cadeau_nom_externe) }}"
                                            placeholder="Ex. M. KONE Ibrahim">
                                        @error('cadeau_nom_externe')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="mb-4">
                                <label class="ci-label"><span class="required">*</span> Description détaillée</label>
                                <textarea class="form-control" name="description_detaillee" rows="4" maxlength="2000"
                                    placeholder="Décrivez précisément la situation...">{{ old('description_detaillee', $conflit?->description_detaillee) }}</textarea>
                                <div class="ci-char-count"><span class="count">0</span> / 2000 caractères (min. 10)</div>
                                @error('description_detaillee')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Date + influence --}}
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="ci-label">Depuis quelle date cette situation existe-t-elle ? <span
                                            class="ci-optional">(optionnel)</span></label>
                                    <input type="date" class="form-control" name="date_debut_situation"
                                        value="{{ $dateDebut }}" max="{{ date('Y-m-d') }}">
                                    @error('date_debut_situation')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="ci-label d-block mb-2"><span class="required">*</span> Cette situation
                                        influence-t-elle vos décisions professionnelles ?</label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="influence_decisions"
                                                id="edit_inf_oui" value="OUI" @checked(old('influence_decisions', $conflit?->influence_decisions) === 'OUI')>
                                            <label class="form-check-label ci-label" for="edit_inf_oui">Oui</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="influence_decisions"
                                                id="edit_inf_non" value="NON" @checked(old('influence_decisions', $conflit?->influence_decisions) === 'NON')>
                                            <label class="form-check-label ci-label" for="edit_inf_non">Non</label>
                                        </div>
                                    </div>
                                    @error('influence_decisions')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Mesures --}}
                            <div class="mb-2">
                                <label class="ci-label">Mesures déjà prises <span
                                        class="ci-optional">(optionnel)</span></label>
                                <textarea class="form-control" name="mesures_prises" rows="3" maxlength="1000"
                                    placeholder="Ex. J'ai informé mon supérieur...">{{ old('mesures_prises', $conflit?->mesures_prises) }}</textarea>
                                @error('mesures_prises')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================================
             ÉTAPE 3 — CONSENTEMENT & ENGAGEMENT
        ============================================================ --}}
            <div class="ci-step-panel" data-step="3">
                <div class="ci-card">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-lock-alt"></i> 3. Consentement et engagement</h6>
                        <span class="ci-step-badge">Étape 3 / 3</span>
                    </div>
                    <div class="ci-card-body">
                        <div class="ci-consent-box">
                            <div class="ci-notice">
                                <h5>Notice de confidentialité — Modification de déclaration</h5>
                                <p>En modifiant votre déclaration, vous confirmez que les nouvelles informations sont
                                    exactes, complètes et sincères. La modification sera horodatée et l'agent traitant
                                    en sera notifié.</p>
                                <p>Les données recueillies restent traitées de manière confidentielle, dans le cadre de
                                    la politique interne de gestion des conflits d'intérêts.</p>
                            </div>

                            <div class="ci-consent-item">
                                <input type="checkbox" id="edit_lecture" name="lecture_notice" value="1"
                                    @checked(old('lecture_notice', true))>
                                <label for="edit_lecture">
                                    <span class="required">*</span> J'ai lu et j'accepte la présente notice de
                                    confidentialité.
                                </label>
                            </div>
                            @error('lecture_notice')
                                <div class="text-danger small mt-1 mb-2">{{ $message }}</div>
                            @enderror

                            <div class="ci-consent-item">
                                <input type="checkbox" id="edit_autorisation" name="autorisation_traitement"
                                    value="1" @checked(old('autorisation_traitement', true))>
                                <label for="edit_autorisation">
                                    <span class="required">*</span> J'autorise le traitement de mes données dans le cadre
                                    de la gestion des conflits d'intérêts.
                                </label>
                            </div>
                            @error('autorisation_traitement')
                                <div class="text-danger small mt-1 mb-2">{{ $message }}</div>
                            @enderror

                            <div class="ci-honneur mt-3">
                                <strong>Engagement final</strong>
                                En validant cette modification, je reconnais avoir pris connaissance de la politique
                                de gestion des conflits d'intérêts et je certifie sincères les informations communiquées.
                            </div>

                            <div class="ci-consent-item">
                                <input type="checkbox" id="edit_engagement" name="engagement_declarant" value="1"
                                    @checked(old('engagement_declarant', true))>
                                <label for="edit_engagement">
                                    <span class="required">*</span> Je reconnais avoir pris connaissance de la politique et
                                    certifie sincères les informations communiquées.
                                </label>
                            </div>
                            @error('engagement_declarant')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- NAVIGATION --}}
            <div class="ci-nav-bar">
                <button type="button" class="ci-btn ci-btn-outline" data-action="prev">
                    <i class="bx bx-chevron-left"></i> Précédent
                </button>
                <div class="ci-nav-info" data-info>Étape 1 sur 3</div>
                <div class="d-flex gap-2">
                    <a href="{{ route('conflits.show', $declaration) }}"
                        class="ci-btn ci-btn-outline d-none d-sm-inline-flex">
                        <i class="bx bx-x"></i> Annuler
                    </a>
                    <button type="button" class="ci-btn ci-btn-primary" data-action="next">
                        Suivant <i class="bx bx-chevron-right"></i>
                    </button>
                    <button type="submit" class="ci-btn ci-btn-gold ci-section-hidden" data-action="submit">
                        <i class="bx bx-save"></i> Enregistrer les modifications
                    </button>
                </div>
            </div>
        </form>

    </div>

    <script>
        /* ====================================================================
       EDIT — Wizard multi-étapes (3 étapes)
       ==================================================================== */
        document.addEventListener('DOMContentLoaded', function() {

            const TOTAL_STEPS = 3;
            const STEPS = [{
                    label: 'Identification'
                },
                {
                    label: 'Déclaration'
                },
                {
                    label: 'Engagement'
                }
            ];

            const form = document.getElementById('formEdit');
            const panels = form.querySelectorAll('.ci-step-panel');
            const progressFill = document.getElementById('progressFillEdit');
            const info = form.querySelector('[data-info]');
            const btnPrev = form.querySelector('[data-action="prev"]');
            const btnNext = form.querySelector('[data-action="next"]');
            const btnSubmit = form.querySelector('[data-action="submit"]');

            let currentStep = 1;

            /* ---------- CONSTRUCTION STEPPER ---------- */
            const stepper = document.getElementById('stepperEdit');
            stepper.innerHTML = '';
            STEPS.forEach((s, i) => {
                const step = i + 1;
                const div = document.createElement('div');
                div.className = 'ci-step';
                div.dataset.step = step;
                div.innerHTML =
                    `<div class="ci-step-circle">${step}</div><div class="ci-step-label">${s.label}</div>`;
                div.addEventListener('click', () => {
                    if (step < currentStep) {
                        currentStep = step;
                        updateStepper();
                    } else if (step > currentStep) {
                        for (let i = currentStep; i < step; i++) {
                            const errs = validateStep(i);
                            if (errs.length) {
                                alert(errs.join('\n'));
                                return;
                            }
                        }
                        currentStep = step;
                        updateStepper();
                    }
                });
                stepper.appendChild(div);
            });

            /* ---------- MISE À JOUR VISUELLE ---------- */
            function updateStepper() {
                stepper.querySelectorAll('.ci-step').forEach(el => {
                    const step = parseInt(el.dataset.step);
                    const circle = el.querySelector('.ci-step-circle');
                    el.classList.remove('active', 'done', 'completed');
                    if (step < currentStep) {
                        el.classList.add('done', 'completed');
                        circle.classList.add('done');
                        circle.innerHTML = '<i class="bx bx-check"></i>';
                    } else if (step === currentStep) {
                        el.classList.add('active');
                        circle.classList.add('active');
                        circle.textContent = step;
                    } else {
                        circle.classList.remove('active', 'done');
                        circle.textContent = step;
                    }
                });

                progressFill.style.width = ((currentStep / TOTAL_STEPS) * 100) + '%';
                info.textContent = `Étape ${currentStep} sur ${TOTAL_STEPS}`;

                btnPrev.disabled = currentStep === 1;
                if (currentStep === TOTAL_STEPS) {
                    btnNext.classList.add('ci-section-hidden');
                    btnSubmit.classList.remove('ci-section-hidden');
                } else {
                    btnNext.classList.remove('ci-section-hidden');
                    btnSubmit.classList.add('ci-section-hidden');
                }

                panels.forEach(p => p.classList.toggle('active', parseInt(p.dataset.step) === currentStep));
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            /* ---------- VALIDATION ---------- */
            function validateStep(step) {
                const errors = [];
                const $ = (sel) => form.querySelector(sel);

                if (step === 2) {
                    const rep = form.querySelector('input[name="reponse_q1"]:checked');
                    if (!rep) {
                        errors.push('Veuillez répondre à la question principale.');
                        return errors;
                    }

                    if (rep.value === 'NON') {
                        if (!$('#edit_certification').checked)
                            errors.push("Veuillez certifier votre déclaration sur l'honneur.");
                    } else {
                        const natures = Array.from(form.querySelectorAll('.nature-checkbox:checked')).map(c => c
                            .value);
                        if (!natures.length) {
                            errors.push('Veuillez sélectionner au moins une nature de conflit.');
                            return errors;
                        }

                        const besoinSociete = ['PARTICIPATION_FINANCIERE', 'ACTIVITE_EXTERNE',
                                'FONCTION_ADMINISTRATEUR'
                            ]
                            .some(n => natures.includes(n));
                        const besoinClient = natures.includes('LIEN_FAMILIAL');
                        const besoinRelation = natures.includes('RELATION_PERSONNELLE');
                        const besoinCadeaux = natures.includes('CADEAUX_AVANTAGES');

                        if (besoinSociete && !$('input[name="personne_societe_concernee"]').value.trim())
                            errors.push("Veuillez préciser la société ou l'organisation concernée.");
                        if (besoinClient && !$('input[name="client_fournisseur_partenaire"]').value.trim())
                            errors.push('Veuillez préciser le client, fournisseur ou partenaire.');

                        if (besoinRelation) {
                            const relType = form.querySelector('input[name="relation_type"]:checked')?.value;
                            if (!relType) errors.push('Veuillez préciser si la relation est interne ou externe.');
                            else if (relType === 'INTERNE' && !$('select[name="relation_agent_id"]').value)
                                errors.push("Veuillez sélectionner l'agent concerné.");
                            else if (relType === 'EXTERNE' && !$('input[name="relation_nom_externe"]').value.trim())
                                errors.push('Veuillez préciser le nom et prénoms de la personne.');
                        }

                        if (besoinCadeaux) {
                            const cadType = form.querySelector('input[name="cadeau_type"]:checked')?.value;
                            if (!cadType) errors.push(
                            'Veuillez préciser si les cadeaux sont internes ou externes.');
                            else if (cadType === 'INTERNE' && !$('select[name="cadeau_agent_id"]').value)
                                errors.push("Veuillez sélectionner l'agent concerné.");
                            else if (cadType === 'EXTERNE' && !$('input[name="cadeau_nom_externe"]').value.trim())
                                errors.push('Veuillez préciser le nom et prénoms de la personne.');
                        }

                        if ($('textarea[name="description_detaillee"]').value.trim().length < 10)
                            errors.push('Description détaillée : minimum 10 caractères.');
                        if (!form.querySelector('input[name="influence_decisions"]:checked'))
                            errors.push('Veuillez préciser si la situation influence vos décisions.');
                    }
                }

                if (step === 3) {
                    if (!$('#edit_lecture').checked) errors.push('Veuillez accepter la notice de confidentialité.');
                    if (!$('#edit_autorisation').checked) errors.push(
                        'Veuillez autoriser le traitement des données.');
                    if (!$('#edit_engagement').checked) errors.push("Veuillez cocher la case d'engagement.");
                }

                return errors;
            }

            /* ---------- LIENS DYNAMIQUES ---------- */
            function initDynamicLinks() {
                // OUI / NON
                const blocOui = document.getElementById('edit_blocOui');
                const blocNon = document.getElementById('edit_blocNon');
                const radios = form.querySelectorAll('input[name="reponse_q1"]');
                const toggleReponse = () => {
                    const v = form.querySelector('input[name="reponse_q1"]:checked')?.value;
                    blocOui.classList.toggle('ci-section-hidden', v !== 'OUI');
                    blocNon.classList.toggle('ci-section-hidden', v !== 'NON');
                };
                radios.forEach(r => r.addEventListener('change', toggleReponse));
                toggleReponse();

                // Natures
                const checkboxes = form.querySelectorAll('.nature-checkbox');
                const blocSociete = document.getElementById('edit_blocSociete');
                const blocClient = document.getElementById('edit_blocClient');
                const blocRelation = document.getElementById('edit_blocRelation');
                const blocCadeaux = document.getElementById('edit_blocCadeaux');

                const toggleNatures = () => {
                    const checked = Array.from(checkboxes).filter(c => c.checked).map(c => c.dataset.nature);
                    const show = (el, cond) => {
                        if (!el) return;
                        el.classList.toggle('ci-section-hidden', !cond);
                        el.querySelectorAll('input, select, textarea').forEach(i => i.disabled = !cond);
                    };
                    show(blocSociete, ['PARTICIPATION_FINANCIERE', 'ACTIVITE_EXTERNE',
                        'FONCTION_ADMINISTRATEUR'].some(n => checked.includes(n)));
                    show(blocClient, checked.includes('LIEN_FAMILIAL'));
                    show(blocRelation, checked.includes('RELATION_PERSONNELLE'));
                    show(blocCadeaux, checked.includes('CADEAUX_AVANTAGES'));
                };
                checkboxes.forEach(c => c.addEventListener('change', toggleNatures));
                toggleNatures();

                // Relation type
                const relRadios = form.querySelectorAll('input[name="relation_type"]');
                const relInt = document.getElementById('edit_rel_interne');
                const relExt = document.getElementById('edit_rel_externe');
                const toggleRel = () => {
                    const v = form.querySelector('input[name="relation_type"]:checked')?.value;
                    relInt.classList.toggle('ci-section-hidden', v !== 'INTERNE');
                    relExt.classList.toggle('ci-section-hidden', v !== 'EXTERNE');
                    relInt.querySelectorAll('input, select').forEach(i => i.disabled = v !== 'INTERNE');
                    relExt.querySelectorAll('input, select').forEach(i => i.disabled = v !== 'EXTERNE');
                };
                relRadios.forEach(r => r.addEventListener('change', toggleRel));
                toggleRel();

                // Cadeau type
                const cadRadios = form.querySelectorAll('input[name="cadeau_type"]');
                const cadInt = document.getElementById('edit_cad_interne');
                const cadExt = document.getElementById('edit_cad_externe');
                const toggleCad = () => {
                    const v = form.querySelector('input[name="cadeau_type"]:checked')?.value;
                    cadInt.classList.toggle('ci-section-hidden', v !== 'INTERNE');
                    cadExt.classList.toggle('ci-section-hidden', v !== 'EXTERNE');
                    cadInt.querySelectorAll('input, select').forEach(i => i.disabled = v !== 'INTERNE');
                    cadExt.querySelectorAll('input, select').forEach(i => i.disabled = v !== 'EXTERNE');
                };
                cadRadios.forEach(r => r.addEventListener('change', toggleCad));
                toggleCad();

                // Compteurs de caractères
                form.querySelectorAll('textarea[maxlength]').forEach(ta => {
                    const counter = ta.parentElement.querySelector('.ci-char-count .count');
                    if (!counter) return;
                    const update = () => {
                        counter.textContent = ta.value.length;
                        const max = parseInt(ta.maxLength);
                        counter.parentElement.classList.toggle('warn', ta.value.length > max * 0.9);
                    };
                    ta.addEventListener('input', update);
                    update();
                });
            }

            /* ---------- NAVIGATION ---------- */
            btnPrev.addEventListener('click', () => {
                if (currentStep > 1) {
                    currentStep--;
                    updateStepper();
                }
            });

            btnNext.addEventListener('click', () => {
                const errs = validateStep(currentStep);
                if (errs.length) {
                    alert(errs.join('\n'));
                    return;
                }
                if (currentStep < TOTAL_STEPS) {
                    currentStep++;
                    updateStepper();
                }
            });

            form.addEventListener('submit', (e) => {
                for (let i = 1; i <= TOTAL_STEPS; i++) {
                    const errs = validateStep(i);
                    if (errs.length) {
                        e.preventDefault();
                        alert(errs.join('\n'));
                        currentStep = i;
                        updateStepper();
                        return;
                    }
                }
            });

            /* ---------- INIT ---------- */
            initDynamicLinks();
            updateStepper();
        });
    </script>

@endsection
