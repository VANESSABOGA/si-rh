@extends('layouts.main')

@section('content')

    {{-- ========================================================================
        CSS Scopé — Charte RH (#033f1f & #F9B233)
    ========================================================================= --}}
    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-light: rgba(3, 63, 31, 0.06);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-gold-light: rgba(249, 178, 51, 0.12);
            --rh-danger: #dc3545;
            --rh-success: #198754;
            --rh-info: #0d6efd;
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
            --rh-radius: 14px;
        }

        .ci-page-title {
            color: var(--rh-primary);
            font-weight: 700;
        }

        /* ============================================================
           HERO
        ============================================================ */
        .ci-hero {
            position: relative;
            border-radius: var(--rh-radius);
            padding: 1.75rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                        linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
            overflow: hidden;
        }

        .ci-hero h1 {
            color: #fff;
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0 0 .35rem;
        }

        .ci-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .82);
            font-size: .88rem;
        }

        .ci-hero .ci-badge-campagne {
            background: rgba(249, 178, 51, .2);
            color: var(--rh-gold);
            border: 1px solid rgba(249, 178, 51, .5);
            font-size: .72rem;
            font-weight: 700;
            padding: .35rem .85rem;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            margin-top: .75rem;
        }

        /* ============================================================
           BARRE DE PROGRESSION
        ============================================================ */
        .ci-progress-bar-container {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 1.15rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .03);
        }

        .ci-steps {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            position: relative;
        }

        .ci-step {
            flex: 1;
            text-align: center;
            position: relative;
            padding: 0 .35rem;
        }

        .ci-step-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .85rem;
            background: #f1f5f9;
            color: var(--rh-muted);
            border: 2px solid transparent;
            transition: all .3s ease;
            margin: 0 auto .5rem;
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
            font-size: .72rem;
            font-weight: 600;
            color: var(--rh-muted);
            line-height: 1.3;
        }

        .ci-step.active .ci-step-label {
            color: var(--rh-primary);
        }

        /* ============================================================
           CARTES
        ============================================================ */
        .ci-card {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            overflow: hidden;
            margin-bottom: 1.25rem;
            transition: box-shadow .2s ease;
        }

        .ci-card:hover {
            box-shadow: 0 4px 12px rgba(15, 23, 42, .06);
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
            padding: 1.5rem 1.5rem;
        }

        /* ============================================================
           CHAMPS
        ============================================================ */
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
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem var(--rh-primary-light);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
            line-height: 1.6;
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

        /* ============================================================
           RADIO OUI / NON — Style amélioré
        ============================================================ */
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

        .ci-radio input[type="radio"]:checked + label {
            border-color: var(--rh-primary);
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            box-shadow: 0 0 0 3px rgba(3, 63, 31, .08);
        }

        .ci-radio.ci-radio-oui input[type="radio"]:checked + label {
            border-color: var(--rh-danger);
            background: rgba(220, 53, 69, .06);
            color: var(--rh-danger);
        }

        /* ============================================================
           CHECKBOX NATURE — Style amélioré
        ============================================================ */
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

        /* ============================================================
           BLOCS DYNAMIQUES (avec animation)
        ============================================================ */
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
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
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

        /* ============================================================
           DÉCLARATION SUR L'HONNEUR
        ============================================================ */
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

        /* ============================================================
           CONSENTEMENT / NOTICE
        ============================================================ */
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

        .ci-notice::-webkit-scrollbar { width: 6px; }
        .ci-notice::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

        .ci-notice h5 {
            color: var(--rh-primary);
            font-size: .95rem;
            font-weight: 700;
            margin-bottom: .85rem;
        }

        .ci-notice h6 {
            color: var(--rh-primary);
            font-size: .82rem;
            font-weight: 700;
            margin: 1rem 0 .4rem;
        }

        .ci-notice p { margin-bottom: .55rem; }
        .ci-notice ul { padding-left: 1.25rem; margin-bottom: .55rem; }
        .ci-notice li { margin-bottom: .25rem; }

        /* Consentements */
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

        /* ============================================================
           BOUTONS
        ============================================================ */
        .ci-btn-primary {
            background: var(--rh-primary);
            color: #fff;
            border: 1px solid var(--rh-primary);
            font-weight: 700;
            padding: .8rem 1.75rem;
            border-radius: 10px;
            transition: all .2s ease;
            font-size: .9rem;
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
            border: 1px solid var(--rh-gold);
            font-weight: 700;
            padding: .8rem 1.75rem;
            border-radius: 10px;
            transition: all .2s ease;
            font-size: .9rem;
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
            border: 1px solid var(--rh-border);
            font-weight: 500;
            padding: .8rem 1.25rem;
            border-radius: 10px;
            transition: all .2s ease;
            text-decoration: none;
            font-size: .9rem;
        }

        .ci-btn-outline:hover {
            background: #f8fafc;
            color: #334155;
            border-color: #94a3b8;
        }

        /* ============================================================
           BADGE
        ============================================================ */
        .ci-badge-obligatoire {
            background: rgba(220, 53, 69, .08);
            color: var(--rh-danger);
            font-size: .68rem;
            font-weight: 700;
            padding: .2rem .55rem;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-left: .5rem;
        }

        /* ============================================================
           FIELDSet
        ============================================================ */
        fieldset.ci-fieldset {
            border: 0;
            padding: 0;
            margin: 0;
            min-width: 0;
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 768px) {
            .ci-hero { padding: 1.25rem 1.35rem; }
            .ci-hero h1 { font-size: 1.1rem; }
            .ci-card-body { padding: 1.15rem; }
            .ci-step-label { font-size: .65rem; }
            .ci-step-circle { width: 32px; height: 32px; font-size: .78rem; }
        }
    </style>

    @php
        $campagne = $campagne ?? null;
        $agent = $agent ?? auth()->user()?->agent;
        $contact = $agent?->contacts;

        $affectationActive = $agent?->affectations?->firstWhere('statut', 'active');
        $direction   = $affectationActive?->direction?->libelle ?? '—';
        $departement = $affectationActive?->departement?->libelle ?? '—';
        $fonction    = $affectationActive?->poste?->libelle ?? '—';
        $n1          = $affectationActive?->superviseur;
        $nomN1       = $n1 ? trim($n1->nom . ' ' . $n1->prenom) : '—';

        $dejaDeclare = isset($declaration) && $declaration !== null;

        $campagneFermee = (bool) ($campagne && (
            $campagne->date_ouverture?->isFuture() || $campagne->date_cloture?->isPast()
        ));

        $reponseQ1 = old('reponse_q1', $declaration->reponse_q1 ?? '');

        // Liste des agents pour les champs "interne"
        $agents = $agents ?? \App\Models\Agent::where('statut', 'actif')
            ->where('id', '!=', $agent?->id)
            ->with('affectationActuelle.direction')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();
    @endphp

    <div class="page-content">

        {{-- ====================================================================
            BREADCRUMB
        ===================================================================== --}}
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
                        <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                            Déclaration des conflits d'intérêts
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- ====================================================================
            HERO
        ===================================================================== --}}
        <div class="ci-hero mb-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                <div>
                    <h1 class="d-flex align-items-center gap-2">
                        <i class="bx bx-shield-quarter" style="color: var(--rh-gold);"></i>
                        Campagne de déclaration des conflits d'intérêts
                    </h1>
                    <p>
                        Campagne {{ $campagne?->code_campagne ?? 'CI-2026' }} —
                        du {{ $campagne?->date_ouverture?->format('d/m/Y à H\hi') ?? '08/10/2026 à 00h00' }}
                        au {{ $campagne?->date_cloture?->format('d/m/Y à H\hi') ?? '20/10/2026 à 23h59' }}
                    </p>
                    <span class="ci-badge-campagne">
                        <i class="bx bx-time-five"></i>
                        @if ($campagneFermee)
                            Campagne fermée
                        @else
                            {{ $campagne?->statut === 'OUVERTE' ? 'Campagne ouverte' : 'Campagne en cours' }}
                        @endif
                    </span>
                </div>
            </div>
        </div>

        {{-- ====================================================================
            MESSAGES D'ÉTAT
        ===================================================================== --}}
        @if ($campagneFermee)
            <div class="alert alert-warning d-flex align-items-center mb-4 border-0 rounded-3" role="alert">
                <i class="bx bx-lock-alt fs-4 me-2"></i>
                <div>
                    <strong>La campagne n'est pas ouverte.</strong>
                    La déclaration est possible du
                    {{ $campagne?->date_ouverture?->format('d/m/Y à H\hi') }}
                    au {{ $campagne?->date_cloture?->format('d/m/Y à H\hi') }}.
                </div>
            </div>
        @elseif ($dejaDeclare)
            <div class="alert alert-info d-flex align-items-center mb-4 border-0 rounded-3" role="alert">
                <i class="bx bx-info-circle fs-4 me-2"></i>
                <div>
                    <strong>Vous avez déjà soumis votre déclaration.</strong>
                    Vous pouvez la modifier jusqu'à la clôture de la campagne.
                </div>
            </div>
        @endif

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

        {{-- ====================================================================
            BARRE DE PROGRESSION
        ===================================================================== --}}
        <div class="ci-progress-bar-container">
            <div class="ci-steps">
                <div class="ci-step active" data-step="1">
                    <div class="ci-step-circle active">1</div>
                    <div class="ci-step-label">Identification</div>
                </div>
                <div class="ci-step" data-step="2">
                    <div class="ci-step-circle">2</div>
                    <div class="ci-step-label">Déclaration</div>
                </div>
                <div class="ci-step" data-step="3">
                    <div class="ci-step-circle">3</div>
                    <div class="ci-step-label">Consentement</div>
                </div>
                <div class="ci-step" data-step="4">
                    <div class="ci-step-circle">4</div>
                    <div class="ci-step-label">Engagement</div>
                </div>
            </div>
        </div>

        {{-- ====================================================================
            FORMULAIRE
        ===================================================================== --}}
        <form action="{{ $dejaDeclare ? route('conflits.update', $declaration->id) : route('conflits.store') }}"
              method="POST" id="formConflits" novalidate>
            @csrf
            @if ($dejaDeclare)
                @method('PUT')
            @endif

            <fieldset class="ci-fieldset" @disabled($campagneFermee)>

                {{-- ============================================================
                    SECTION 1 — IDENTIFICATION
                ============================================================= --}}
                <div class="ci-card" id="section1">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-user-circle"></i> 1. Identification du collaborateur</h6>
                        <span class="ci-step-badge">Étape 1</span>
                    </div>
                    <div class="ci-card-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="ci-label">Nom et Prénoms</label>
                                <input type="text" class="form-control ci-readonly"
                                       value="{{ $agent?->nom }} {{ $agent?->prenom }}" readonly>
                            </div>

                            <div class="col-md-3">
                                <label class="ci-label">Matricule</label>
                                <input type="text" class="form-control ci-readonly font-monospace"
                                       value="{{ $agent?->matricule ?? '—' }}" readonly>
                            </div>

                            <div class="col-md-3">
                                <label class="ci-label">Fonction</label>
                                <input type="text" class="form-control ci-readonly"
                                       value="{{ $fonction }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="ci-label">Direction</label>
                                <input type="text" class="form-control ci-readonly" value="{{ $direction }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="ci-label">Département</label>
                                <input type="text" class="form-control ci-readonly" value="{{ $departement }}" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="ci-label">Adresse e-mail professionnelle</label>
                                <input type="email" class="form-control ci-readonly"
                                       value="{{ $contact?->email_pro ?? '—' }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="ci-label">Nom et prénoms du N+1</label>
                                <input type="text" class="form-control ci-readonly" value="{{ $nomN1 }}" readonly>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ============================================================
                    SECTION 2 — DÉCLARATION
                ============================================================= --}}
                <div class="ci-card" id="section2">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-help-circle"></i> 2. Déclaration</h6>
                        <span class="ci-step-badge">Étape 2</span>
                    </div>
                    <div class="ci-card-body">

                        {{-- Question 1 --}}
                        <div class="mb-4">
                            <label class="ci-label d-block mb-3">
                                <span class="required">*</span>
                                Avez-vous actuellement connaissance d'une situation de conflit d'intérêts
                                réel, potentiel ou apparent à votre niveau ?
                            </label>

                            <div class="ci-radio-group">
                                <div class="ci-radio ci-radio-oui">
                                    <input type="radio" id="reponse_oui" name="reponse_q1" value="OUI"
                                           @checked($reponseQ1 === 'OUI')>
                                    <label for="reponse_oui">
                                        <i class="bx bx-check-circle"></i> Oui
                                    </label>
                                </div>
                                <div class="ci-radio">
                                    <input type="radio" id="reponse_non" name="reponse_q1" value="NON"
                                           @checked($reponseQ1 === 'NON')>
                                    <label for="reponse_non">
                                        <i class="bx bx-x-circle"></i> Non
                                    </label>
                                </div>
                            </div>
                            @error('reponse_q1')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- ====================================================
                            BLOC NON
                        ===================================================== --}}
                        <div id="blocNon" class="ci-section-hidden">
                            <div class="ci-dynamic-block">
                                <div class="ci-block-title">
                                    <i class="bx bx-check-shield"></i>
                                    Déclaration sur l'honneur
                                </div>

                                <div class="ci-honneur">
                                    <strong>Engagement du déclarant</strong>
                                    Je certifie sur l'honneur ne pas être en situation de conflit d'intérêts réel,
                                    potentiel ou apparent à la date de la présente déclaration et m'engage à signaler
                                    toute situation future pouvant constituer un conflit d'intérêts.
                                </div>

                                <div class="ci-consent-item">
                                    <input type="checkbox" id="certification_honneur"
                                           name="certification_honneur" value="1"
                                           @checked(old('certification_honneur', $declaration->declarationHonneur->certification_honneur ?? false))>
                                    <label for="certification_honneur">
                                        <span class="required">*</span>
                                        Je certifie sur l'honneur l'exactitude des informations déclarées ci-dessus.
                                    </label>
                                </div>
                                @error('certification_honneur')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- ====================================================
                            BLOC OUI
                        ===================================================== --}}
                        <div id="blocOui" class="ci-section-hidden">

                            {{-- Nature du conflit --}}
                            <div class="mb-4">
                                <label class="ci-label d-block mb-3">
                                    <span class="required">*</span>
                                    Nature du conflit d'intérêts
                                    <span class="ci-badge-obligatoire">Plusieurs choix possibles</span>
                                </label>

                                <div class="ci-checkbox-group">
                                    @php
                                        $natures = [
                                            'PARTICIPATION_FINANCIERE' => 'Participation financière dans une entreprise partenaire ou prestataire',
                                            'LIEN_FAMILIAL'            => 'Lien familial avec un client, fournisseur ou partenaire',
                                            'ACTIVITE_EXTERNE'         => 'Activité professionnelle externe',
                                            'FONCTION_ADMINISTRATEUR'  => 'Fonction d\'administrateur ou de dirigeant dans une autre structure',
                                            'RELATION_PERSONNELLE'     => 'Relation personnelle pouvant influencer une décision professionnelle',
                                            'CADEAUX_AVANTAGES'        => 'Cadeaux, avantages ou invitations reçus',
                                            'AUTRE'                    => 'Autre',
                                        ];
                                        $naturesSelectionnees = old('nature_conflit', $declaration->conflit->nature_conflit ?? []);
                                        if (is_string($naturesSelectionnees)) {
                                            $naturesSelectionnees = json_decode($naturesSelectionnees, true) ?? [];
                                        }
                                        $naturesSelectionnees = is_array($naturesSelectionnees) ? $naturesSelectionnees : [];
                                    @endphp

                                    @foreach ($natures as $key => $label)
                                        <label class="ci-checkbox" for="nature_{{ $key }}">
                                            <input type="checkbox" id="nature_{{ $key }}"
                                                   name="nature_conflit[]" value="{{ $key }}"
                                                   class="nature-checkbox" data-nature="{{ $key }}"
                                                   @checked(in_array($key, $naturesSelectionnees))>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('nature_conflit')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Bloc 1 : Société / organisation concernée --}}
                            <div id="blocSociete" class="ci-section-hidden">
                                <div class="ci-dynamic-block">
                                    <div class="ci-block-title">
                                        <i class="bx bx-buildings"></i>
                                        Société ou organisation concernée
                                    </div>
                                    <label for="personne_societe_concernee" class="ci-label">
                                        <span class="required">*</span>
                                        Nom de la société ou organisation
                                    </label>
                                    <input type="text" class="form-control" id="personne_societe_concernee"
                                           name="personne_societe_concernee" maxlength="255"
                                           value="{{ old('personne_societe_concernee', $declaration->conflit->personne_societe_concernee ?? '') }}"
                                           placeholder="Ex. Société ABC, Cabinet XYZ...">
                                    <div class="form-text">
                                        <i class="bx bx-info-circle"></i>
                                        Précisez la société ou l'organisation dans laquelle se situe la participation,
                                        l'activité ou la fonction.
                                    </div>
                                    @error('personne_societe_concernee')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Bloc 2 : Client / fournisseur / partenaire --}}
                            <div id="blocClientFournisseur" class="ci-section-hidden">
                                <div class="ci-dynamic-block">
                                    <div class="ci-block-title">
                                        <i class="bx bx-link"></i>
                                        Client, fournisseur ou partenaire concerné
                                    </div>
                                    <label for="client_fournisseur_partenaire" class="ci-label">
                                        <span class="required">*</span>
                                        Nom du client, fournisseur ou partenaire
                                    </label>
                                    <input type="text" class="form-control" id="client_fournisseur_partenaire"
                                           name="client_fournisseur_partenaire" maxlength="255"
                                           value="{{ old('client_fournisseur_partenaire', $declaration->conflit->client_fournisseur_partenaire ?? '') }}"
                                           placeholder="Ex. Client ABC, Fournisseur XYZ...">
                                    <div class="form-text">
                                        <i class="bx bx-info-circle"></i>
                                        Précisez le client, fournisseur ou partenaire avec lequel vous avez un lien familial.
                                    </div>
                                    @error('client_fournisseur_partenaire')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Bloc 3 : Relation personnelle --}}
                            <div id="blocRelationPersonnelle" class="ci-section-hidden">
                                <div class="ci-dynamic-block">
                                    <div class="ci-block-title">
                                        <i class="bx bx-user"></i>
                                        Relation personnelle — Personne concernée
                                    </div>

                                    <label class="ci-label d-block mb-2">
                                        <span class="required">*</span>
                                        La personne est-elle en interne ou en externe ?
                                    </label>

                                    <div class="ci-radio-group mb-3">
                                        <div class="ci-radio">
                                            <input type="radio" id="relation_interne" name="relation_type" value="INTERNE"
                                                   @checked(old('relation_type', $declaration->conflit->relation_type ?? '') === 'INTERNE')>
                                            <label for="relation_interne">
                                                <i class="bx bx-buildings"></i> En interne
                                            </label>
                                        </div>
                                        <div class="ci-radio">
                                            <input type="radio" id="relation_externe" name="relation_type" value="EXTERNE"
                                                   @checked(old('relation_type', $declaration->conflit->relation_type ?? '') === 'EXTERNE')>
                                            <label for="relation_externe">
                                                <i class="bx bx-world"></i> En externe
                                            </label>
                                        </div>
                                    </div>

                                    {{-- INTERNE --}}
                                    <div id="blocRelationInterne" class="ci-section-hidden">
                                        <label for="relation_agent_id" class="ci-label">
                                            <span class="required">*</span>
                                            Sélectionnez l'agent concerné
                                        </label>
                                        <select class="form-select" id="relation_agent_id" name="relation_agent_id">
                                            <option value="">— Sélectionner un agent —</option>
                                            @foreach ($agents ?? [] as $a)
                                                <option value="{{ $a->id }}"
                                                        @selected(old('relation_agent_id', $declaration->conflit->relation_agent_id ?? '') == $a->id)>
                                                    {{ $a->matricule }} — {{ $a->nom }} {{ $a->prenom }}
                                                    @if ($a->affectationActuelle?->direction)
                                                        ({{ $a->affectationActuelle->direction->libelle }})
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('relation_agent_id')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- EXTERNE --}}
                                    <div id="blocRelationExterne" class="ci-section-hidden">
                                        <label for="relation_nom_externe" class="ci-label">
                                            <span class="required">*</span>
                                            Nom et prénoms de la personne concernée
                                        </label>
                                        <input type="text" class="form-control" id="relation_nom_externe"
                                               name="relation_nom_externe" maxlength="255"
                                               value="{{ old('relation_nom_externe', $declaration->conflit->relation_nom_externe ?? '') }}"
                                               placeholder="Ex. M. KOUAME Jean">
                                        @error('relation_nom_externe')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Bloc 4 : Cadeaux / avantages --}}
                            <div id="blocCadeaux" class="ci-section-hidden">
                                <div class="ci-dynamic-block">
                                    <div class="ci-block-title">
                                        <i class="bx bx-gift"></i>
                                        Cadeaux, avantages ou invitations — Personne concernée
                                    </div>

                                    <label class="ci-label d-block mb-2">
                                        <span class="required">*</span>
                                        La personne est-elle en interne ou en externe ?
                                    </label>

                                    <div class="ci-radio-group mb-3">
                                        <div class="ci-radio">
                                            <input type="radio" id="cadeau_interne" name="cadeau_type" value="INTERNE"
                                                   @checked(old('cadeau_type', $declaration->conflit->cadeau_type ?? '') === 'INTERNE')>
                                            <label for="cadeau_interne">
                                                <i class="bx bx-buildings"></i> En interne
                                            </label>
                                        </div>
                                        <div class="ci-radio">
                                            <input type="radio" id="cadeau_externe" name="cadeau_type" value="EXTERNE"
                                                   @checked(old('cadeau_type', $declaration->conflit->cadeau_type ?? '') === 'EXTERNE')>
                                            <label for="cadeau_externe">
                                                <i class="bx bx-world"></i> En externe
                                            </label>
                                        </div>
                                    </div>

                                    {{-- INTERNE --}}
                                    <div id="blocCadeauInterne" class="ci-section-hidden">
                                        <label for="cadeau_agent_id" class="ci-label">
                                            <span class="required">*</span>
                                            Sélectionnez l'agent concerné
                                        </label>
                                        <select class="form-select" id="cadeau_agent_id" name="cadeau_agent_id">
                                            <option value="">— Sélectionner un agent —</option>
                                            @foreach ($agents ?? [] as $a)
                                                <option value="{{ $a->id }}"
                                                        @selected(old('cadeau_agent_id', $declaration->conflit->cadeau_agent_id ?? '') == $a->id)>
                                                    {{ $a->matricule }} — {{ $a->nom }} {{ $a->prenom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('cadeau_agent_id')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- EXTERNE --}}
                                    <div id="blocCadeauExterne" class="ci-section-hidden">
                                        <label for="cadeau_nom_externe" class="ci-label">
                                            <span class="required">*</span>
                                            Nom et prénoms de la personne concernée
                                        </label>
                                        <input type="text" class="form-control" id="cadeau_nom_externe"
                                               name="cadeau_nom_externe" maxlength="255"
                                               value="{{ old('cadeau_nom_externe', $declaration->conflit->cadeau_nom_externe ?? '') }}"
                                               placeholder="Ex. M. KONE Ibrahim">
                                        @error('cadeau_nom_externe')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Description détaillée --}}
                            <div class="mb-4">
                                <label for="description_detaillee" class="ci-label">
                                    <span class="required">*</span>
                                    Description détaillée
                                </label>
                                <textarea class="form-control" id="description_detaillee"
                                          name="description_detaillee" rows="4"
                                          placeholder="Décrivez précisément la situation : contexte, personnes impliquées, décisions concernées..."
                                          maxlength="2000">{{ old('description_detaillee', $declaration->conflit->description_detaillee ?? '') }}</textarea>
                                <div class="form-text">
                                    <i class="bx bx-info-circle"></i>
                                    Maximum 2000 caractères. Minimum 10 caractères.
                                </div>
                                @error('description_detaillee')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Date + Influence --}}
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="date_debut_situation" class="ci-label">
                                        Depuis quelle date cette situation existe-t-elle ?
                                        <span class="ci-optional">(optionnel)</span>
                                    </label>
                                    <input type="date" class="form-control" id="date_debut_situation"
                                           name="date_debut_situation"
                                           max="{{ date('Y-m-d') }}"
                                           value="{{ old('date_debut_situation', optional($declaration->conflit->date_debut_situation ?? null)->format('Y-m-d')) }}">
                                    @error('date_debut_situation')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="ci-label d-block mb-2">
                                        <span class="required">*</span>
                                        Cette situation influence-t-elle vos décisions professionnelles ?
                                    </label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="influence_decisions"
                                                   id="influence_oui" value="OUI"
                                                   @checked(old('influence_decisions', $declaration->conflit->influence_decisions ?? '') === 'OUI')>
                                            <label class="form-check-label ci-label" for="influence_oui">Oui</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="influence_decisions"
                                                   id="influence_non" value="NON"
                                                   @checked(old('influence_decisions', $declaration->conflit->influence_decisions ?? '') === 'NON')>
                                            <label class="form-check-label ci-label" for="influence_non">Non</label>
                                        </div>
                                    </div>
                                    @error('influence_decisions')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Mesures déjà prises --}}
                            <div class="mb-2">
                                <label for="mesures_prises" class="ci-label">
                                    Mesures déjà prises par le collaborateur
                                    <span class="ci-optional">(optionnel)</span>
                                </label>
                                <textarea class="form-control" id="mesures_prises" name="mesures_prises"
                                          rows="3" maxlength="1000"
                                          placeholder="Ex. J'ai informé mon supérieur hiérarchique, je me suis abstenu de participer à la décision...">{{ old('mesures_prises', $declaration->conflit->mesures_prises ?? '') }}</textarea>
                                @error('mesures_prises')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ============================================================
                    SECTION 3 — NOTICE + CONSENTEMENT
                ============================================================= --}}
                <div class="ci-card" id="section3">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-lock-alt"></i> 3. Notice de confidentialité et consentement</h6>
                        <span class="ci-step-badge">Étape 3</span>
                    </div>
                    <div class="ci-card-body">

                        <div class="ci-consent-box">
                            <div class="ci-notice">
                                <h5>Notice de confidentialité — Campagne de déclaration des conflits d'intérêts</h5>

                                <p>
                                    Dans le cadre de son dispositif de gouvernance, d'éthique et de conformité, la société
                                    procède à une campagne de déclaration des conflits d'intérêts destinée à l'ensemble de
                                    son personnel.
                                </p>
                                <p>
                                    Les informations recueillies dans le présent formulaire ont pour finalité de détecter,
                                    prévenir et gérer les situations de conflits d'intérêts réelles, potentielles ou
                                    apparentes pouvant affecter l'intégrité, l'objectivité ou l'indépendance des décisions
                                    prises dans le cadre des activités professionnelles.
                                </p>

                                <h6>Confidentialité des informations</h6>
                                <p>Les informations communiquées dans le cadre de cette campagne sont <strong>strictement confidentielles</strong>.</p>
                                <p>L'accès aux déclarations est exclusivement limité aux personnes habilitées suivantes :</p>
                                <ul>
                                    <li>Le Responsable Conformité ;</li>
                                    <li>La Directrice des Ressources Humaines ;</li>
                                    <li>L'administrateur technique de la plateforme, uniquement dans le cadre de la gestion technique de l'outil et sans intervention dans l'analyse des déclarations.</li>
                                </ul>
                                <p>Les managers, responsables hiérarchiques et autres collaborateurs ne disposent d'aucun accès aux informations déclarées.</p>

                                <h6>Utilisation des données</h6>
                                <p>Les données collectées seront utilisées uniquement pour :</p>
                                <ul>
                                    <li>L'analyse des situations déclarées ;</li>
                                    <li>L'évaluation des risques de conflits d'intérêts ;</li>
                                    <li>La mise en œuvre, le cas échéant, de mesures de prévention ou de gestion adaptées ;</li>
                                    <li>Le respect des exigences réglementaires, de gouvernance et de contrôle interne applicables à l'entreprise.</li>
                                </ul>
                                <p>Les informations fournies ne seront utilisées à aucune autre fin sans motif légitime ou obligation réglementaire.</p>

                                <h6>Conservation des données</h6>
                                <p>
                                    Les déclarations seront conservées dans un environnement sécurisé et accessibles
                                    uniquement aux personnes dûment autorisées pendant la durée nécessaire au traitement
                                    et au suivi des dossiers, conformément aux règles internes de conservation des données
                                    de l'entreprise.
                                </p>

                                <h6>Engagement du déclarant</h6>
                                <p>
                                    Chaque collaborateur est tenu de fournir des informations exactes, complètes et
                                    sincères. Toute évolution ultérieure de sa situation susceptible de constituer un
                                    conflit d'intérêts devra faire l'objet d'une mise à jour ou d'une nouvelle déclaration.
                                </p>

                                <h6>Consentement</h6>
                                <p>
                                    En soumettant ce formulaire, vous reconnaissez avoir pris connaissance de la présente
                                    notice de confidentialité et acceptez que les informations communiquées soient
                                    traitées dans les conditions décrites ci-dessus.
                                </p>
                            </div>

                            <div class="ci-consent-item">
                                <input type="checkbox" id="lecture_notice" name="lecture_notice" value="1"
                                       @checked(old('lecture_notice', $declaration->consentement->lecture_notice ?? false))>
                                <label for="lecture_notice">
                                    <span class="required">*</span>
                                    J'ai lu et j'accepte la présente notice de confidentialité.
                                </label>
                            </div>
                            @error('lecture_notice')
                                <div class="text-danger small mt-1 mb-2">{{ $message }}</div>
                            @enderror

                            <div class="ci-consent-item">
                                <input type="checkbox" id="autorisation_traitement" name="autorisation_traitement" value="1"
                                       @checked(old('autorisation_traitement', $declaration->consentement->autorisation_traitement ?? false))>
                                <label for="autorisation_traitement">
                                    <span class="required">*</span>
                                    J'autorise le traitement de mes données dans le cadre de la gestion des conflits
                                    d'intérêts au sein de YAKO AFRICA ASSURANCE VIE.
                                </label>
                            </div>
                            @error('autorisation_traitement')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- ============================================================
                    SECTION 4 — DÉCLARATION ET ENGAGEMENT
                ============================================================= --}}
                <div class="ci-card" id="section4">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-check-shield"></i> 4. Déclaration et engagement</h6>
                        <span class="ci-step-badge">Étape 4</span>
                    </div>
                    <div class="ci-card-body ci-engagement">

                        <div class="ci-honneur">
                            <strong>Engagement final</strong>
                            En soumettant cette déclaration, je reconnais avoir pris connaissance de la politique
                            de gestion des conflits d'intérêts de l'entreprise et je certifie sincères les informations
                            communiquées.
                        </div>

                        <div class="ci-consent-item">
                            <input type="checkbox" id="engagement_declarant" name="engagement_declarant" value="1"
                                   @checked(old('engagement_declarant', $declaration->consentement->engagement_declarant ?? false))>
                            <label for="engagement_declarant">
                                <span class="required">*</span>
                                Je reconnais avoir pris connaissance de la politique de gestion des conflits
                                d'intérêts de l'entreprise et certifie sincères les informations communiquées.
                            </label>
                        </div>
                        @error('engagement_declarant')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- ============================================================
                    ACTIONS
                ============================================================= --}}
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mb-5">
                    <a href="{{ url('/') }}" class="ci-btn-outline w-100 w-sm-auto text-center">
                        <i class="bx bx-x me-1"></i> Annuler
                    </a>

                    @unless ($campagneFermee)
                        <div class="d-flex gap-2 w-100 w-sm-auto">
                            @if ($dejaDeclare)
                                <button type="submit" class="ci-btn-gold flex-fill">
                                    <i class="bx bx-refresh me-1"></i> Mettre à jour ma déclaration
                                </button>
                            @else
                                <button type="submit" class="ci-btn-primary flex-fill">
                                    <i class="bx bx-send me-1"></i> Soumettre ma déclaration
                                </button>
                            @endif
                        </div>
                    @endunless
                </div>

            </fieldset>
        </form>

    </div>

    {{-- ========================================================================
        JavaScript
    ========================================================================= --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        // ============================================================
        // 1. Affichage Oui / Non
        // ============================================================
        const blocOui = document.getElementById('blocOui');
        const blocNon = document.getElementById('blocNon');
        const radios  = document.querySelectorAll('input[name="reponse_q1"]');

        function toggleSections() {
            const selected = document.querySelector('input[name="reponse_q1"]:checked');
            const value    = selected ? selected.value : null;

            blocOui.classList.add('ci-section-hidden');
            blocNon.classList.add('ci-section-hidden');

            if (value === 'OUI') {
                blocOui.classList.remove('ci-section-hidden');
            } else if (value === 'NON') {
                blocNon.classList.remove('ci-section-hidden');
            }
        }

        radios.forEach(r => r.addEventListener('change', toggleSections));
        toggleSections();

        // ============================================================
        // 2. Affichage conditionnel selon NATURE cochée
        // ============================================================
        const checkboxes = document.querySelectorAll('.nature-checkbox');

        const blocSociete             = document.getElementById('blocSociete');
        const blocClientFournisseur   = document.getElementById('blocClientFournisseur');
        const blocRelationPersonnelle = document.getElementById('blocRelationPersonnelle');
        const blocCadeaux             = document.getElementById('blocCadeaux');

        function toggleNatureBlocs() {
            const cochees = Array.from(checkboxes)
                .filter(c => c.checked)
                .map(c => c.dataset.nature);

            const afficherSociete =
                cochees.includes('PARTICIPATION_FINANCIERE') ||
                cochees.includes('ACTIVITE_EXTERNE') ||
                cochees.includes('FONCTION_ADMINISTRATEUR');

            const afficherClient   = cochees.includes('LIEN_FAMILIAL');
            const afficherRelation = cochees.includes('RELATION_PERSONNELLE');
            const afficherCadeaux  = cochees.includes('CADEAUX_AVANTAGES');

            toggleBloc(blocSociete, afficherSociete);
            toggleBloc(blocClientFournisseur, afficherClient);
            toggleBloc(blocRelationPersonnelle, afficherRelation);
            toggleBloc(blocCadeaux, afficherCadeaux);

            disableFields(blocSociete, !afficherSociete);
            disableFields(blocClientFournisseur, !afficherClient);
            disableFields(blocRelationPersonnelle, !afficherRelation);
            disableFields(blocCadeaux, !afficherCadeaux);
        }

        function toggleBloc(bloc, afficher) {
            if (!bloc) return;
            if (afficher) {
                bloc.classList.remove('ci-section-hidden');
            } else {
                bloc.classList.add('ci-section-hidden');
            }
        }

        function disableFields(bloc, disable) {
            if (!bloc) return;
            bloc.querySelectorAll('input, select, textarea').forEach(el => {
                el.disabled = disable;
            });
        }

        checkboxes.forEach(c => c.addEventListener('change', toggleNatureBlocs));
        toggleNatureBlocs();

        // ============================================================
        // 3. Relation personnelle — Interne / Externe
        // ============================================================
        const relationRadios = document.querySelectorAll('input[name="relation_type"]');
        const blocRelInterne = document.getElementById('blocRelationInterne');
        const blocRelExterne = document.getElementById('blocRelationExterne');

        function toggleRelationType() {
            const val = document.querySelector('input[name="relation_type"]:checked')?.value;

            toggleBloc(blocRelInterne, val === 'INTERNE');
            toggleBloc(blocRelExterne, val === 'EXTERNE');

            disableFields(blocRelInterne, val !== 'INTERNE');
            disableFields(blocRelExterne, val !== 'EXTERNE');
        }

        relationRadios.forEach(r => r.addEventListener('change', toggleRelationType));
        toggleRelationType();

        // ============================================================
        // 4. Cadeaux — Interne / Externe
        // ============================================================
        const cadeauRadios   = document.querySelectorAll('input[name="cadeau_type"]');
        const blocCadInterne = document.getElementById('blocCadeauInterne');
        const blocCadExterne = document.getElementById('blocCadeauExterne');

        function toggleCadeauType() {
            const val = document.querySelector('input[name="cadeau_type"]:checked')?.value;

            toggleBloc(blocCadInterne, val === 'INTERNE');
            toggleBloc(blocCadExterne, val === 'EXTERNE');

            disableFields(blocCadInterne, val !== 'INTERNE');
            disableFields(blocCadExterne, val !== 'EXTERNE');
        }

        cadeauRadios.forEach(r => r.addEventListener('change', toggleCadeauType));
        toggleCadeauType();

        // ============================================================
        // 5. Validation avant soumission
        // ============================================================
        const form = document.getElementById('formConflits');

        form.addEventListener('submit', function (e) {
            const reponse = document.querySelector('input[name="reponse_q1"]:checked');

            if (!reponse) {
                e.preventDefault();
                alert('Veuillez répondre à la question 1.');
                return;
            }

            if (reponse.value === 'NON') {
                if (!document.getElementById('certification_honneur').checked) {
                    e.preventDefault();
                    alert('Veuillez certifier votre déclaration sur l\'honneur.');
                    return;
                }
            }

            if (reponse.value === 'OUI') {
                const natures = document.querySelectorAll('input[name="nature_conflit[]"]:checked');
                if (natures.length === 0) {
                    e.preventDefault();
                    alert('Veuillez sélectionner au moins une nature de conflit.');
                    return;
                }

                const naturesCochees = Array.from(natures).map(c => c.value);

                if (['PARTICIPATION_FINANCIERE', 'ACTIVITE_EXTERNE', 'FONCTION_ADMINISTRATEUR'].some(n => naturesCochees.includes(n))) {
                    if (!document.getElementById('personne_societe_concernee').value.trim()) {
                        e.preventDefault();
                        alert('Veuillez préciser la société ou l\'organisation concernée.');
                        return;
                    }
                }

                if (naturesCochees.includes('LIEN_FAMILIAL')) {
                    if (!document.getElementById('client_fournisseur_partenaire').value.trim()) {
                        e.preventDefault();
                        alert('Veuillez préciser le client, fournisseur ou partenaire concerné.');
                        return;
                    }
                }

                if (naturesCochees.includes('RELATION_PERSONNELLE')) {
                    const type = document.querySelector('input[name="relation_type"]:checked')?.value;
                    if (!type) {
                        e.preventDefault();
                        alert('Veuillez préciser si la relation personnelle est en interne ou en externe.');
                        return;
                    }
                    if (type === 'INTERNE' && !document.getElementById('relation_agent_id').value) {
                        e.preventDefault();
                        alert('Veuillez sélectionner l\'agent concerné par la relation personnelle.');
                        return;
                    }
                    if (type === 'EXTERNE' && !document.getElementById('relation_nom_externe').value.trim()) {
                        e.preventDefault();
                        alert('Veuillez préciser le nom et prénoms de la personne concernée.');
                        return;
                    }
                }

                if (naturesCochees.includes('CADEAUX_AVANTAGES')) {
                    const type = document.querySelector('input[name="cadeau_type"]:checked')?.value;
                    if (!type) {
                        e.preventDefault();
                        alert('Veuillez préciser si les cadeaux/avantages sont en interne ou en externe.');
                        return;
                    }
                    if (type === 'INTERNE' && !document.getElementById('cadeau_agent_id').value) {
                        e.preventDefault();
                        alert('Veuillez sélectionner l\'agent concerné.');
                        return;
                    }
                    if (type === 'EXTERNE' && !document.getElementById('cadeau_nom_externe').value.trim()) {
                        e.preventDefault();
                        alert('Veuillez préciser le nom et prénoms de la personne concernée.');
                        return;
                    }
                }

                if (document.getElementById('description_detaillee').value.trim().length < 10) {
                    e.preventDefault();
                    alert('Veuillez fournir une description détaillée (minimum 10 caractères).');
                    return;
                }

                if (!document.querySelector('input[name="influence_decisions"]:checked')) {
                    e.preventDefault();
                    alert('Veuillez préciser si la situation influence vos décisions professionnelles.');
                    return;
                }
            }

            if (!document.getElementById('lecture_notice').checked) {
                e.preventDefault();
                alert('Veuillez accepter la notice de confidentialité.');
                return;
            }
            if (!document.getElementById('autorisation_traitement').checked) {
                e.preventDefault();
                alert('Veuillez autoriser le traitement de vos données.');
                return;
            }
            if (!document.getElementById('engagement_declarant').checked) {
                e.preventDefault();
                alert('Veuillez cocher la case de déclaration et d\'engagement.');
                return;
            }
        });

        // ============================================================
        // 6. Mise à jour de la barre de progression
        // ============================================================
        function majProgression() {
            const reponse = document.querySelector('input[name="reponse_q1"]:checked')?.value;

            const step1 = document.querySelector('[data-step="1"] .ci-step-circle');
            const step2 = document.querySelector('[data-step="2"] .ci-step-circle');
            const step3 = document.querySelector('[data-step="3"] .ci-step-circle');
            const step4 = document.querySelector('[data-step="4"] .ci-step-circle');

            // Étape 1 : toujours OK (identification pré-remplie)
            step1.classList.add('done');
            step1.innerHTML = '✓';

            // Étape 2 : active si réponse donnée
            if (reponse) {
                step2.classList.add('done');
                step2.innerHTML = '✓';
                step3.classList.add('active');
            } else {
                step2.classList.add('active');
            }

            // Étape 3 : active si notice + autorisation cochées
            if (document.getElementById('lecture_notice').checked &&
                document.getElementById('autorisation_traitement').checked) {
                step3.classList.remove('active');
                step3.classList.add('done');
                step3.innerHTML = '✓';
                step4.classList.add('active');
            }

            // Étape 4 : active si engagement coché
            if (document.getElementById('engagement_declarant').checked) {
                step4.classList.remove('active');
                step4.classList.add('done');
                step4.innerHTML = '✓';
            }
        }

        // Écouter les changements pour la progression
        document.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(el => {
            el.addEventListener('change', majProgression);
        });

        majProgression();
    });
    </script>
@endsection
