@extends('layouts.main')

@section('content')
    {{-- ========================================================================
    CSS — Charte RH YAKO (#033f1f / #F9B233) + Sections Formations
========================================================================= --}}
    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-green-light: #f0f7f2;
            --yako-green-light-accent: #e1efe5;
            --yako-gold: #f9b233;
            --yako-gold-dark: #d99113;
            --yako-gold-light: #fff8eb;
            --yako-bg: #f8faf9;
            --yako-border: #e2e8f0;
            --yako-text: #1e293b;
            --yako-muted: #64748b;
            --yako-white: #ffffff;
            --yako-danger: #ef4444;
            --yako-success: #10b981;
            --yako-radius: 16px;
            --yako-radius-sm: 10px;
            --yako-shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.03);
            --yako-shadow: 0 10px 25px -5px rgba(3, 63, 31, 0.05), 0 8px 10px -6px rgba(3, 63, 31, 0.03);
            --yako-shadow-lg: 0 20px 25px -5px rgba(3, 63, 31, 0.08), 0 8px 10px -6px rgba(3, 63, 31, 0.04);
            --yako-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            background-color: var(--yako-bg);
            color: var(--yako-text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .career-page {
            padding: 24px 12px 48px;
        }

        .page-header-title {
            font-size: 26px;
            font-weight: 800;
            color: var(--yako-green);
            letter-spacing: -0.02em;
        }

        .career-subtitle {
            color: var(--yako-muted);
            font-size: 13.5px;
        }

        /* ---------- CARDS ---------- */
        .rh-card {
            background: var(--yako-white);
            border: 1px solid var(--yako-border);
            border-radius: var(--yako-radius);
            box-shadow: var(--yako-shadow-sm);
            transition: var(--yako-transition);
            margin-bottom: 24px;
            overflow: hidden;
        }

        .rh-card:hover {
            box-shadow: var(--yako-shadow);
        }

        .rh-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .rh-card-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: var(--yako-green-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rh-card-title i {
            font-size: 20px;
            color: var(--yako-gold-dark);
            background: var(--yako-gold-light);
            padding: 6px;
            border-radius: 8px;
        }

        .rh-card-body {
            padding: 24px;
        }

        /* ---------- SÉLECTION AGENT ---------- */
        .agent-selection-card {
            background: var(--yako-white);
            border: 1px solid var(--yako-border);
            border-radius: var(--yako-radius);
            padding: 24px;
            box-shadow: var(--yako-shadow);
            margin-bottom: 24px;
        }

        .agent-selection-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--yako-green);
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }

        .agent-selection-description {
            color: var(--yako-muted);
            font-size: 13px;
            margin-bottom: 16px;
        }

        /* ---------- HEADER PROFIL ---------- */
        .career-header {
            background: var(--yako-green);
            border-radius: var(--yako-radius);
            padding: 28px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: var(--yako-shadow-lg);
        }

        .career-header::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: transparent;
            right: -60px;
            top: -60px;
            pointer-events: none;
        }

        .career-agent-photo {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--yako-gold);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .career-agent-placeholder {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            border: 3px solid var(--yako-gold);
            color: white;
            font-size: 26px;
            font-weight: 800;
        }

        .agent-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.01em;
            margin-bottom: 2px;
        }

        .agent-matricule {
            font-size: 13px;
            opacity: 0.85;
            font-weight: 500;
        }

        .agent-current-position {
            margin-top: 8px;
            font-size: 14px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ---------- INFO ITEMS ---------- */
        .current-item {
            padding: 12px 16px;
            border: 1px solid #f1f5f9;
            border-radius: var(--yako-radius-sm);
            background: #f8faf9;
            height: 100%;
            transition: var(--yako-transition);
        }

        .current-item:hover {
            border-color: var(--yako-green-light-accent);
            background: var(--yako-white);
            box-shadow: var(--yako-shadow-sm);
        }

        .current-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--yako-muted);
            margin-bottom: 4px;
        }

        .current-value {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--yako-text);
            word-break: break-word;
        }

        /* ---------- BADGES ---------- */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-active {
            color: #065f46;
            background: #d1fae5;
        }

        .status-inactive {
            color: #991b1b;
            background: #fee2e2;
        }

        .status-warning {
            color: #92400e;
            background: #fef3c7;
        }

        .status-neutral {
            color: #334155;
            background: #f1f5f9;
        }

        /* ---------- FORMULAIRES ---------- */
        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--yako-text);
            margin-bottom: 6px;
        }

        .required {
            color: var(--yako-danger);
        }

        .form-control,
        .form-select {
            min-height: 44px;
            border-radius: var(--yako-radius-sm);
            border: 1px solid #cbd5e1;
            font-size: 13.5px;
            color: var(--yako-text);
            transition: var(--yako-transition);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--yako-green);
            box-shadow: 0 0 0 3px rgba(3, 63, 31, 0.12) !important;
        }

        /* ---------- CARTES OPTIONS ---------- */
        .section-label {
            font-size: 14px;
            font-weight: 800;
            color: var(--yako-green);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 20px 0 16px;
        }

        .section-label::before {
            content: "";
            display: inline-block;
            width: 4px;
            height: 16px;
            background: var(--yako-gold);
            border-radius: 2px;
        }

        .career-option {
            border: 1.5px solid var(--yako-border);
            border-radius: var(--yako-radius-sm);
            padding: 16px;
            cursor: pointer;
            background: white;
            transition: var(--yako-transition);
            height: 100%;
            position: relative;
        }

        .career-option:hover {
            border-color: var(--yako-gold);
            box-shadow: var(--yako-shadow);
        }

        .career-option.active {
            border-color: var(--yako-green);
            background: var(--yako-green-light);
            box-shadow: var(--yako-shadow-sm);
        }

        .career-option-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: var(--yako-green-light);
            color: var(--yako-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 12px;
            transition: var(--yako-transition);
        }

        .career-option.active .career-option-icon {
            background: var(--yako-green);
            color: white;
        }

        .career-option-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--yako-green-dark);
            margin-bottom: 2px;
        }

        .career-option-description {
            font-size: 11.5px;
            color: var(--yako-muted);
            line-height: 1.4;
        }

        /* ---------- CHANGE PREVIEW ---------- */
        .change-preview {
            background: #f8faf9;
            border: 1px dashed rgba(3, 63, 31, 0.2);
            border-radius: var(--yako-radius-sm);
            padding: 20px;
        }

        .change-arrow {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--yako-gold);
            color: var(--yako-green-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 18px;
            box-shadow: var(--yako-shadow-sm);
        }

        .change-old {
            color: var(--yako-muted);
            font-size: 13.5px;
            font-weight: 600;
        }

        .change-new {
            color: var(--yako-green);
            font-weight: 800;
            font-size: 14.5px;
        }

        /* ---------- BUTTONS ---------- */
        .rh-btn-gold {
            background: var(--yako-gold);
            border: none;
            color: var(--yako-green-dark);
            border-radius: var(--yako-radius-sm);
            padding: 11px 22px;
            font-size: 13.5px;
            font-weight: 800;
            transition: var(--yako-transition);
            box-shadow: 0 4px 12px rgba(249, 178, 51, 0.25);
        }

        .rh-btn-gold:hover {
            background: var(--yako-gold-dark);
            color: white;
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
        }

        .rh-btn-outline {
            background: white;
            border: 1px solid var(--yako-border);
            color: var(--yako-green);
            border-radius: var(--yako-radius-sm);
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 700;
            transition: var(--yako-transition);
        }

        .rh-btn-outline:hover {
            border-color: var(--yako-green);
            background: var(--yako-green-light);
            color: var(--yako-green);
        }

        /* ---------- TIMELINE ---------- */
        .history-wrapper {
            position: relative;
            padding-left: 24px;
        }

        .history-wrapper::before {
            content: "";
            position: absolute;
            left: 7px;
            top: 8px;
            bottom: 8px;
            width: 2px;
            background: #e2e8f0;
        }

        .history-item {
            position: relative;
            padding-bottom: 20px;
        }

        .history-dot {
            position: absolute;
            left: -24px;
            top: 4px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--yako-gold);
            border: 3px solid white;
            box-shadow: 0 0 0 1px var(--yako-gold);
        }

        .history-card {
            border: 1px solid var(--yako-border);
            border-radius: var(--yako-radius-sm);
            padding: 14px 16px;
            background: #fff;
        }

        .history-date {
            color: var(--yako-gold-dark);
            font-size: 11px;
            font-weight: 800;
        }

        .history-title {
            color: var(--yako-green);
            font-size: 14px;
            font-weight: 700;
            margin: 2px 0 8px;
        }

        .history-detail {
            font-size: 12px;
            color: var(--yako-muted);
            line-height: 1.5;
        }

        .history-detail strong {
            color: var(--yako-text);
        }

        /* ---------- UTILITAIRES ---------- */
        .loading-overlay {
            display: none;
            padding: 15px;
            text-align: center;
            color: var(--yako-muted);
        }

        .no-agent {
            padding: 48px 20px;
            text-align: center;
            background: white;
            border: 2px dashed var(--yako-border);
            border-radius: var(--yako-radius);
            color: var(--yako-muted);
        }

        .no-agent i {
            font-size: 48px;
            color: #cbd5e1;
            margin-bottom: 12px;
            display: inline-block;
        }

        .prefilled-info {
            display: none;
            margin-top: 6px;
            padding: 6px 10px;
            border-radius: 6px;
            background: var(--yako-green-light);
            color: var(--yako-green);
            font-size: 11px;
            font-weight: 700;
        }

        .form-select.prefilled {
            border-color: var(--yako-green);
            background-color: #f7fbf8;
        }

        /* ---------- NOUVEAU : TOP / RESPONSABLE ---------- */
        .top-switch-card {
            border: 1.5px solid var(--yako-border);
            border-radius: var(--yako-radius-sm);
            padding: 14px 16px;
            background: #fff;
            transition: var(--yako-transition);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .top-switch-card:hover {
            border-color: var(--yako-gold);
            background: var(--yako-gold-light);
        }

        .top-switch-card.active {
            border-color: var(--yako-green);
            background: var(--yako-green-light);
        }

        .top-switch-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--yako-gold-light);
            color: var(--yako-gold-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .top-switch-card.active .top-switch-icon {
            background: var(--yako-green);
            color: white;
        }

        .top-switch-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--yako-green-dark);
            margin: 0;
        }

        .top-switch-description {
            font-size: 11.5px;
            color: var(--yako-muted);
            margin: 0;
        }

        /* ---------- BADGE SPÉCIALISÉ ---------- */
        .career-option-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 9.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .career-option-badge.new {
            background: #fef3c7;
            color: #92400e;
        }

        .career-option-badge.soon {
            background: #e0e7ff;
            color: #3730a3;
        }

        @media (max-width: 767px) {
            .page-header-title {
                font-size: 20px;
            }

            .rh-card-body {
                padding: 16px;
            }

            .rh-card-header {
                padding: 14px 16px;
            }

            .career-header {
                padding: 20px;
            }

            .agent-name {
                font-size: 18px;
            }
        }
    </style>

    <div class="container-fluid career-page">

        {{-- ========== TITRE ========== --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
            <div>
                <h1 class="page-header-title mb-1">
                    <i class="bx bx-briefcase me-2 text-warning"></i>Gestion de carrière
                </h1>
                <div class="career-subtitle">
                    Suivi des évolutions, formations et parcours professionnels
                </div>
            </div>
            <div>
                <a href="{{ url()->previous() }}"
                    class="rh-btn-outline text-decoration-none d-inline-flex align-items-center">
                    <i class="bx bx-arrow-back me-1.5"></i> Retour
                </a>
            </div>
        </div>

        {{-- ========== MESSAGES ========== --}}
        @if (session('error'))
            <div class="alert alert-danger d-flex align-items-start gap-2 mb-4" role="alert">
                <i class="bx bx-error-circle fs-5"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger mb-4" role="alert">
                <div class="fw-semibold mb-1"><i class="bx bx-error-circle me-1"></i> L'évolution n'a pas été enregistrée :</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $erreur)
                        <li>{{ $erreur }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ========== SÉLECTION AGENT ========== --}}
        <div class="agent-selection-card">
            <div class="agent-selection-title">
                <i class="bx bx-user-check"></i> Sélectionner un agent
            </div>
            <div class="agent-selection-description">
                Sélectionnez l'agent dont vous souhaitez consulter la fiche ou modifier le parcours professionnel.
            </div>

            <div class="row align-items-end g-3">
                <div class="col-lg-8">
                    <label for="agent_id" class="form-label">
                        Agent concerné <span class="required">*</span>
                    </label>
                    <select id="agent_id" class="form-select">
                        <option value="">-- Sélectionner un agent --</option>
                        @foreach ($agents ?? [] as $a)
                            <option value="{{ $a->id }}">
                                {{ $a->nom }} {{ $a->prenom }} - {{ $a->matricule }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-4">
                    <div class="text-muted small d-flex align-items-center pb-2">
                        <i class="bx bx-info-circle me-1.5 fs-6"></i>
                        <span><strong>{{ count($agents ?? []) }}</strong> agent(s) disponible(s)</span>
                    </div>
                </div>
            </div>

            <div id="agentLoading" class="loading-overlay">
                <span class="spinner-border spinner-border-sm me-2 text-success"></span>
                Chargement des données de l'agent en cours...
            </div>
        </div>

        {{-- ========== PLACEHOLDER ========== --}}
        <div id="noAgentSelected" class="no-agent">
            <i class="bx bx-user-search"></i>
            <div class="fw-bold text-dark fs-6 mb-1">Aucun agent sélectionné</div>
            <small class="text-muted">Veuillez choisir un collaborateur dans le menu ci-dessus.</small>
        </div>

        {{-- ========== SECTION AGENT ========== --}}
        <div id="agentInformation" style="display:none;">

            {{-- HEADER PROFIL --}}
            <div class="career-header mb-4">
                <div class="row align-items-center position-relative g-3">
                    <div class="col-auto">
                        <div id="agentAvatarContainer">
                            <div class="career-agent-placeholder d-flex align-items-center justify-content-center">?</div>
                        </div>
                    </div>
                    <div class="col">
                        <div id="agentName" class="agent-name">-</div>
                        <div id="agentMatricule" class="agent-matricule">Matricule : -</div>
                        <div id="agentCurrentPosition" class="agent-current-position">
                            <i class="bx bx-building"></i> <span>-</span>
                        </div>
                    </div>
                    <div class="col-md-auto">
                        <span id="agentStatusBadge" class="status-badge status-neutral">
                            <i class="bx bx-user"></i> Non renseigné
                        </span>
                    </div>
                </div>
            </div>

            <div class="row g-4">

                {{-- ==================== COLONNE GAUCHE ==================== --}}
                <div class="col-xl-4">

                    {{-- SITUATION ACTUELLE --}}
                    <div class="rh-card">
                        <div class="rh-card-header">
                            <h5 class="rh-card-title"><i class="bx bx-id-card"></i> Situation actuelle</h5>
                        </div>
                        <div class="rh-card-body">
                            <div class="row g-2.5">
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Direction</div>
                                        <div id="currentDirection" class="current-value">Non renseignée</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Département</div>
                                        <div id="currentDepartement" class="current-value">Non renseigné</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Service</div>
                                        <div id="currentService" class="current-value">Non renseigné</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Poste</div>
                                        <div id="currentPoste" class="current-value">Non renseigné</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Responsable hiérarchique</div>
                                        <div id="currentSuperieur" class="current-value">Non renseigné</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Début d'affectation</div>
                                        <div id="currentDateAffectation" class="current-value">Non renseigné</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Ancienneté</div>
                                        <div id="currentAnciennete" class="current-value">Non renseignée</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- FORMATIONS SUIVIES --}}
                    <div class="rh-card">
                        <div class="rh-card-header">
                            <h5 class="rh-card-title"><i class="bx bx-book-reader"></i> Formations suivies</h5>
                            <span id="formationCountBadge" class="status-badge status-neutral">0</span>
                        </div>
                        <div class="rh-card-body">
                            <div id="emptyFormations" class="no-agent" style="padding: 24px 12px;">
                                <i class="bx bx-book" style="font-size: 32px;"></i>
                                <div class="fw-bold text-dark fs-6 mt-2">Aucune formation</div>
                                <small class="text-muted">Aucune formation enregistrée pour cet agent.</small>
                            </div>
                            <div id="formationsList" style="display:none;"></div>
                        </div>
                    </div>

                    {{-- INFOS PERSONNELLES --}}
                    <div class="rh-card">
                        <div class="rh-card-header">
                            <h5 class="rh-card-title"><i class="bx bx-user"></i> Infos personnelles</h5>
                        </div>
                        <div class="rh-card-body">
                            <div class="row g-2.5">
                                <div class="col-6">
                                    <div class="current-item">
                                        <div class="current-label">Matricule</div>
                                        <div id="infoMatricule" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="current-item">
                                        <div class="current-label">ID Agent</div>
                                        <div id="infoIdentifiant" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="current-item">
                                        <div class="current-label">Sexe</div>
                                        <div id="infoSexe" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="current-item">
                                        <div class="current-label">Nom</div>
                                        <div id="infoNom" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Prénom(s)</div>
                                        <div id="infoPrenom" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Date de naissance</div>
                                        <div id="infoDateNaissance" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Nationalité</div>
                                        <div id="infoNationalite" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Situation familiale</div>
                                        <div id="infoSituationFamiliale" class="current-value">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CONTRAT --}}
                    <div class="rh-card">
                        <div class="rh-card-header">
                            <h5 class="rh-card-title"><i class="bx bx-file"></i> Contrat actuel</h5>
                        </div>
                        <div class="rh-card-body">
                            <div class="row g-2.5">
                                <div class="col-6">
                                    <div class="current-item">
                                        <div class="current-label">Type</div>
                                        <div id="infoTypeContrat" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="current-item">
                                        <div class="current-label">Statut</div>
                                        <div id="infoStatutContrat" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="current-item">
                                        <div class="current-label">Date début</div>
                                        <div id="infoDateContrat" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="current-item">
                                        <div class="current-label">Date fin</div>
                                        <div id="infoFinContrat" class="current-value">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- ==================== COLONNE DROITE ==================== --}}
                <div class="col-xl-8">

                    {{-- FORMULAIRE CARRIÈRE --}}
                    <div class="rh-card">
                        <div class="rh-card-header">
                            <div>
                                <h5 class="rh-card-title"><i class="bx bx-trending-up"></i> Options de carrière</h5>
                                <small class="text-muted">Sélectionnez le type d'évolution à appliquer à l'agent.</small>
                            </div>
                        </div>
                        <div class="rh-card-body">

                            {{-- ========== CARTES CARRIÈRE ========== --}}
                            <div class="row g-3">
                                <div class="col-md-6 col-lg-4">
                                    <div class="career-option" data-career="promotion">
                                        <div class="career-option-icon"><i class="bx bx-up-arrow-alt"></i></div>
                                        <div class="career-option-title">Promotion</div>
                                        <div class="career-option-description">Évolution vers un poste ou niveau supérieur.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <div class="career-option" data-career="mutation">
                                        <div class="career-option-icon"><i class="bx bx-transfer-alt"></i></div>
                                        <div class="career-option-title">Mutation</div>
                                        <div class="career-option-description">Changement de direction ou département.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <div class="career-option" data-career="changement_poste">
                                        <div class="career-option-icon"><i class="bx bx-briefcase"></i></div>
                                        <div class="career-option-title">Changement de poste</div>
                                        <div class="career-option-description">Affectation à un nouveau poste.</div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <div class="career-option" data-career="changement_role">
                                        <div class="career-option-icon"><i class="bx bx-user-badge"></i></div>
                                        <div class="career-option-title">Changement de rôle</div>
                                        <div class="career-option-description">Modification des responsabilités.</div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <div class="career-option" data-career="changement_statut">
                                        <div class="career-option-icon"><i class="bx bx-refresh"></i></div>
                                        <div class="career-option-title">Changement de statut</div>
                                        <div class="career-option-description">Modification de la situation administrative.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <div class="career-option" data-career="reorganisation">
                                        <div class="career-option-icon"><i class="bx bx-sitemap"></i></div>
                                        <div class="career-option-title">Réorganisation</div>
                                        <div class="career-option-description">Nouvelle organisation ou restructuration.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <div class="career-option" data-career="changement_type_contrat">
                                        <div class="career-option-icon"><i class="bx bx-file-blank"></i></div>
                                        <div class="career-option-title">Changement de contrat</div>
                                        <div class="career-option-description">Modification du type ou des dates du
                                            contrat.</div>
                                    </div>
                                </div>

                                {{-- ========== NOUVELLES CARTES : FORMATION / CERTIFICATION / DÉTACHEMENT ========== --}}
                                <div class="col-md-6 col-lg-4">
                                    <div class="career-option" data-career="formation">
                                        <span class="career-option-badge new">Nouveau</span>
                                        <div class="career-option-icon"><i class="bx bx-book-reader"></i></div>
                                        <div class="career-option-title">Formation</div>
                                        <div class="career-option-description">Suivi d'une formation professionnelle.</div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <div class="career-option" data-career="certification">
                                        <span class="career-option-badge new">Nouveau</span>
                                        <div class="career-option-icon"><i class="bx bx-certification"></i></div>
                                        <div class="career-option-title">Certification</div>
                                        <div class="career-option-description">Obtention d'une certification ou diplôme.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <div class="career-option" data-career="detachement">
                                        <span class="career-option-badge new">Nouveau</span>
                                        <div class="career-option-icon"><i class="bx bx-link-external"></i></div>
                                        <div class="career-option-title">Détachement</div>
                                        <div class="career-option-description">Mission temporaire hors de la structure.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ========== FORMULAIRE ========== --}}
                            <form action="{{ route('admins.carrieres.update') }}" method="POST" id="careerForm"
                                class="mt-4">
                                @csrf
                                <input type="hidden" name="agent_id" id="form_agent_id">
                                <input type="hidden" name="type_carriere" id="type_carriere">

                                <div id="careerFormFields" style="display:none;">

                                    <div class="section-label">Nouvelle situation</div>

                                    <div class="row g-3">

                                        {{-- ---------- STATUT ---------- --}}
                                        <div class="col-md-6 career-field-group" data-group="statut">
                                            <label for="statut" class="form-label">Statut <span
                                                    class="required">*</span></label>
                                            <select name="statut" id="statut" class="form-select">
                                                <option value="">-- Sélectionner --</option>
                                                @foreach ($statuts ?? [] as $statut)
                                                    <option value="{{ $statut['id'] ?? $statut->id }}">
                                                        {{ $statut['libelle'] ?? $statut->libelle }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- ---------- RÔLE ---------- --}}
                                        <div class="col-md-6 career-field-group" data-group="role">
                                            <label for="role" class="form-label">Habilitation <span
                                                    class="required">*</span></label>
                                            <select name="role" id="role" class="form-select">
                                                <option value="">-- Sélectionner --</option>
                                                @forelse ($roles ?? [] as $role)
                                                    <option value="{{ $role->id }}">
                                                        {{ $role->name ?? $role->libelle }}</option>
                                                @empty
                                                    <option value="" disabled>Aucun rôle disponible</option>
                                                @endforelse
                                            </select>
                                        </div>

                                        {{-- ---------- DIRECTION ---------- --}}
                                        <div class="col-md-6 career-field-group" data-group="direction">
                                            <label for="direction_id" class="form-label">Direction <span
                                                    class="required">*</span></label>
                                            <select name="direction_id" id="direction_id" class="form-select">
                                                <option value="">-- Sélectionner la direction --</option>
                                                @foreach ($directions ?? [] as $direction)
                                                    <option value="{{ $direction->id }}">
                                                        {{ $direction->libelle ?? $direction->nom }}</option>
                                                @endforeach
                                            </select>
                                            <div id="directionPrefilled" class="prefilled-info">
                                                <i class="bx bx-check-circle me-1"></i> Direction actuelle de l'agent
                                            </div>
                                        </div>

                                        {{-- ---------- DÉPARTEMENT ---------- --}}
                                        <div class="col-md-6 career-field-group" data-group="departement">
                                            <label for="departement_id" class="form-label">Département</label>
                                            <select name="departement_id" id="departement_id" class="form-select"
                                                data-required="false" disabled>
                                                <option value="">-- Sélectionner d'abord la direction --</option>
                                            </select>
                                            <div id="departementPrefilled" class="prefilled-info">
                                                <i class="bx bx-check-circle me-1"></i> Département actuel de l'agent
                                            </div>
                                            <div class="form-text">Laisser vide pour un poste rattaché directement à la direction (directeur…).</div>
                                        </div>

                                        <input type="hidden" name="service_id" id="service_id">

                                        {{-- ---------- POSTE ---------- --}}
                                        <div class="col-12 career-field-group" data-group="poste">
                                            <label for="poste_id" class="form-label">Nouveau poste <span
                                                    class="required">*</span></label>
                                            <select name="poste_id" id="poste_id" class="form-select" disabled>
                                                <option value="">-- Sélectionner d'abord le département --</option>
                                            </select>
                                            <div id="postePrefilled" class="prefilled-info">
                                                <i class="bx bx-check-circle me-1"></i> Poste actuel de l'agent
                                            </div>
                                        </div>

                                        {{-- ---------- CATÉGORIE HIÉRARCHIQUE ---------- --}}
                                        <div class="col-md-6 career-field-group" data-group="rang">
                                            <label for="rang_hierarchique_id" class="form-label">Catégorie hiérarchique</label>
                                            <select name="rang_hierarchique_id" id="rang_hierarchique_id" class="form-select"
                                                data-required="false">
                                                <option value="">-- Inchangée --</option>
                                                @foreach ($rangs ?? [] as $rang)
                                                    <option value="{{ $rang->id }}">{{ $rang->libelle }}</option>
                                                @endforeach
                                            </select>
                                            <div class="form-text">Ex. : promotion d'un collaborateur au rang de chef de département.</div>
                                        </div>

                                        {{-- ========== RESPONSABLE HIÉRARCHIQUE (NOUVEAU) ========== --}}
                                        <div class="col-12 career-field-group" data-group="responsable">
                                            <label class="form-label">Responsable hiérarchique</label>

                                            {{-- Switch TOP --}}
                                            <div id="topSwitch" class="top-switch-card mb-3">
                                                <div class="top-switch-icon">
                                                    <i class="bx bx-crown"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <p class="top-switch-title">Je suis le top hiérarchique</p>
                                                    <p class="top-switch-description">
                                                        Aucun supérieur au-dessus — l'agent n'aura pas de N+1.
                                                    </p>
                                                </div>
                                                <div class="form-check form-switch ms-2">
                                                    {{-- Champ caché : envoie 0 quand la case n'est PAS cochée --}}
                                                    <input type="hidden" name="est_top" value="0" data-required="false">
                                                    {{-- Checkbox : envoie 1 quand cochée (écrase le hidden) --}}
                                                    <input class="form-check-input" type="checkbox" id="est_top_checkbox"
                                                        name="est_top" value="1">
                                                </div>
                                            </div>

                                            {{-- Sélecteur responsable --}}
                                            {{-- <div id="responsableWrapper">
                                                <select name="responsable_id" id="responsable_id" class="form-select">
                                                    <option value="">-- Sélectionner un responsable --</option>
                                                    @foreach ($responsables ?? ($agents ?? []) as $resp)
                                                        <option value="{{ $resp->id }}">
                                                            {{ $resp->nom }}
                                                            {{ $resp->prenom }}-{{ $resp->matricule }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div id="responsablePrefilled" class="prefilled-info">
                                                    <i class="bx bx-check-circle me-1"></i> Responsable actuel de l'agent
                                                </div>
                                            </div> --}}
                                            <div id="responsableWrapper">
                                                {{-- Pas de required en HTML — géré dynamiquement en JS --}}
                                                <select name="responsable_id" id="responsable_id" class="form-select">
                                                    <option value="">-- Proposé automatiquement --</option>
                                                    @foreach ($responsables ?? ($agents ?? []) as $resp)
                                                        <option value="{{ $resp->id }}">
                                                            {{ $resp->nom }} {{ $resp->prenom }} -
                                                            {{ $resp->matricule }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div id="responsablePrefilled" class="prefilled-info">
                                                    <i class="bx bx-check-circle me-1"></i> Responsable actuel de l'agent
                                                </div>
                                                <div class="form-text">
                                                    Laisser « Proposé automatiquement » : chef du département, sinon directeur de la direction,
                                                    sinon Directeur Général.
                                                </div>
                                            </div>

                                        </div>

                                        {{-- ========== CHAMPS CONTRAT ========== --}}
                                        <div class="col-md-4 career-field-group" data-group="contrat">
                                            <label for="nouveau_type_contrat" class="form-label">Nouveau type de contrat
                                                <span class="required">*</span></label>
                                            <select name="nouveau_type_contrat" id="nouveau_type_contrat"
                                                class="form-select">
                                                <option value="">-- Sélectionner --</option>
                                                <option value="CDI">CDI</option>
                                                <option value="CDD">CDD</option>
                                                <option value="Stage">Stage</option>
                                                <option value="Consultant">Consultant</option>
                                                <option value="Interim">Intérim</option>
                                                <option value="Autre">Autre</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4 career-field-group" data-group="contrat">
                                            <label for="nouvelle_date_debut_contrat" class="form-label">Date de début
                                                <span class="required">*</span></label>
                                            <input type="date" name="nouvelle_date_debut_contrat"
                                                id="nouvelle_date_debut_contrat" class="form-control">
                                        </div>

                                        <div class="col-md-4 career-field-group" data-group="contrat">
                                            <label for="nouvelle_date_fin_contrat" class="form-label">Date de fin (si
                                                applicable)</label>
                                            <input type="date" name="nouvelle_date_fin_contrat"
                                                id="nouvelle_date_fin_contrat" class="form-control"
                                                data-required="false">
                                        </div>

                                        {{-- ========== CHAMPS FORMATION (NOUVEAU) ========== --}}
                                        <div class="col-md-6 career-field-group" data-group="formation">
                                            <label for="formation_intitule" class="form-label">Intitulé de la formation
                                                <span class="required">*</span></label>
                                            <input type="text" name="formation_intitule" id="formation_intitule"
                                                class="form-control"
                                                placeholder="Ex: Management d'équipe, Excel avancé...">
                                        </div>

                                        <div class="col-md-6 career-field-group" data-group="formation">
                                            <label for="formation_organisme" class="form-label">Organisme / Établissement
                                                <span class="required">*</span></label>
                                            <input type="text" name="formation_organisme" id="formation_organisme"
                                                class="form-control" placeholder="Ex: CNAM, IFAC, ...">
                                        </div>

                                        <div class="col-md-4 career-field-group" data-group="formation">
                                            <label for="formation_duree" class="form-label">Durée (heures)</label>
                                            <input type="number" name="formation_duree" id="formation_duree"
                                                class="form-control" min="0" placeholder="Ex: 40" data-required="false">
                                        </div>

                                        <div class="col-md-4 career-field-group" data-group="formation">
                                            <label for="formation_date_debut" class="form-label">Date de début</label>
                                            <input type="date" name="formation_date_debut" id="formation_date_debut"
                                                class="form-control" data-required="false">
                                        </div>

                                        <div class="col-md-4 career-field-group" data-group="formation">
                                            <label for="formation_date_fin" class="form-label">Date de fin</label>
                                            <input type="date" name="formation_date_fin" id="formation_date_fin"
                                                class="form-control" data-required="false">
                                        </div>

                                        {{-- ========== CHAMPS CERTIFICATION (NOUVEAU) ========== --}}
                                        <div class="col-md-6 career-field-group" data-group="certification">
                                            <label for="certification_intitule" class="form-label">Intitulé de la
                                                certification <span class="required">*</span></label>
                                            <input type="text" name="certification_intitule"
                                                id="certification_intitule" class="form-control"
                                                placeholder="Ex: PMP, TOGAF, ...">
                                        </div>

                                        <div class="col-md-6 career-field-group" data-group="certification">
                                            <label for="certification_organisme" class="form-label">Organisme
                                                certificateur <span class="required">*</span></label>
                                            <input type="text" name="certification_organisme"
                                                id="certification_organisme" class="form-control"
                                                placeholder="Ex: PMI, ...">
                                        </div>

                                        <div class="col-md-4 career-field-group" data-group="certification">
                                            <label for="certification_numero" class="form-label">Numéro de
                                                certification</label>
                                            <input type="text" name="certification_numero" id="certification_numero"
                                                class="form-control" data-required="false">
                                        </div>

                                        <div class="col-md-4 career-field-group" data-group="certification">
                                            <label for="certification_date_obtention" class="form-label">Date
                                                d'obtention</label>
                                            <input type="date" name="certification_date_obtention"
                                                id="certification_date_obtention" class="form-control"
                                                data-required="false">
                                        </div>

                                        <div class="col-md-4 career-field-group" data-group="certification">
                                            <label for="certification_date_expiration" class="form-label">Date
                                                d'expiration</label>
                                            <input type="date" name="certification_date_expiration"
                                                id="certification_date_expiration" class="form-control"
                                                data-required="false">
                                        </div>

                                        {{-- ========== CHAMPS DÉTACHEMENT (NOUVEAU) ========== --}}
                                        <div class="col-md-6 career-field-group" data-group="detachement">
                                            <label for="detachement_structure" class="form-label">Structure d'accueil
                                                <span class="required">*</span></label>
                                            <input type="text" name="detachement_structure" id="detachement_structure"
                                                class="form-control" placeholder="Ex: Ministère, Partenaire...">
                                        </div>

                                        <div class="col-md-6 career-field-group" data-group="detachement">
                                            <label for="detachement_pays" class="form-label">Pays</label>
                                            <input type="text" name="detachement_pays" id="detachement_pays"
                                                class="form-control" data-required="false">
                                        </div>

                                        <div class="col-md-6 career-field-group" data-group="detachement">
                                            <label for="detachement_date_debut" class="form-label">Date de début <span
                                                    class="required">*</span></label>
                                            <input type="date" name="detachement_date_debut"
                                                id="detachement_date_debut" class="form-control">
                                        </div>

                                        <div class="col-md-6 career-field-group" data-group="detachement">
                                            <label for="detachement_date_fin" class="form-label">Date de fin prévue <span
                                                    class="required">*</span></label>
                                            <input type="date" name="detachement_date_fin" id="detachement_date_fin"
                                                class="form-control">
                                        </div>

                                        {{-- ========== CHAMPS COMMUNS ========== --}}
                                        <div class="col-md-6">
                                            <label for="date_effet" class="form-label">Date d'effet <span
                                                    class="required">*</span></label>
                                            <input type="date" name="date_effet" id="date_effet" class="form-control"
                                                value="{{ now()->format('Y-m-d') }}" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="motif" class="form-label">Motif <span
                                                    class="required">*</span></label>
                                            <select name="motif" id="motif" class="form-select" required>
                                                <option value="">-- Sélectionner --</option>
                                                <option value="promotion">Promotion</option>
                                                <option value="mutation">Mutation</option>
                                                <option value="nomination">Nomination</option>
                                                <option value="reorganisation">Réorganisation</option>
                                                <option value="changement_poste">Changement de poste</option>
                                                <option value="changement_role">Changement de rôle</option>
                                                <option value="changement_statut">Changement de statut</option>
                                                <option value="changement_type_contrat">Changement de type de contrat
                                                </option>
                                                <option value="formation">Formation</option>
                                                <option value="certification">Certification</option>
                                                <option value="detachement">Détachement</option>
                                                <option value="autre">Autre</option>
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <label for="commentaire" class="form-label">Commentaire</label>
                                            <textarea name="commentaire" id="commentaire" class="form-control" rows="3"
                                                placeholder="Observation ou précision..."></textarea>
                                        </div>

                                    </div>

                                    {{-- APERÇU --}}
                                    <div id="apercuSection">
                                        <div class="section-label mt-4">Aperçu des modifications</div>
                                        <div class="change-preview">
                                            <div class="row align-items-center g-3">
                                                <div class="col-md-5 text-center text-md-start">
                                                    <div class="current-label">Situation actuelle</div>
                                                    <div id="previewOldPoste" class="change-old">-</div>
                                                    <div id="previewOldDirection" class="small text-muted">-</div>
                                                    <div id="previewOldDepartement" class="small text-muted">-</div>
                                                </div>
                                                <div class="col-md-2 my-2 my-md-0">
                                                    <div class="change-arrow"><i class="bx bx-right-arrow-alt"></i></div>
                                                </div>
                                                <div class="col-md-5 text-center text-md-end">
                                                    <div class="current-label">Nouvelle situation</div>
                                                    <div id="previewNewPoste" class="change-new">-</div>
                                                    <div id="previewNewDirection" class="small text-muted">-</div>
                                                    <div id="previewNewDepartement" class="small text-muted">-</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-end mt-4">
                                        <button type="submit" class="rh-btn-gold" id="btnSubmitCareer">
                                            <i class="bx bx-save me-1"></i> Enregistrer l'évolution
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </div>
                    </div>

                    {{-- HISTORIQUE --}}
                    <div class="rh-card">
                        <div class="rh-card-header">
                            <div>
                                <h5 class="rh-card-title"><i class="bx bx-history"></i> Historique de carrière</h5>
                                <small class="text-muted">Parcours et changements enregistrés.</small>
                            </div>
                        </div>
                        <div class="rh-card-body">
                            <div id="emptyHistory" class="no-agent">
                                <i class="bx bx-history"></i>
                                <div class="fw-bold text-dark fs-6">Aucun historique à afficher</div>
                                <small class="text-muted">Sélectionnez un agent pour voir la chronologie.</small>
                            </div>
                            <div id="historyContent" class="history-wrapper" style="display:none;"></div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ==================== DONNÉES ==================== */
    const postesData = @json($postes ?? []);

    const agentSelect         = document.getElementById('agent_id');
    const agentInformation    = document.getElementById('agentInformation');
    const agentLoading        = document.getElementById('agentLoading');
    const noAgentSelected     = document.getElementById('noAgentSelected');
    const careerFormFields    = document.getElementById('careerFormFields');
    const formAgentId         = document.getElementById('form_agent_id');
    const typeCarriere        = document.getElementById('type_carriere');
    const directionSelect     = document.getElementById('direction_id');
    const departementSelect   = document.getElementById('departement_id');
    const posteSelect         = document.getElementById('poste_id');
    const serviceSelect       = document.getElementById('service_id');
    const directionPrefilled  = document.getElementById('directionPrefilled');
    const departementPrefilled = document.getElementById('departementPrefilled');
    const postePrefilled      = document.getElementById('postePrefilled');
    const responsableSelect   = document.getElementById('responsable_id');
    const responsablePrefilled = document.getElementById('responsablePrefilled');
    const topSwitch           = document.getElementById('topSwitch');

    // NOUVEAU : référence au checkbox (pas au champ caché)
    const estTopCheckbox      = document.getElementById('est_top_checkbox');
    const responsableWrapper  = document.getElementById('responsableWrapper');

    /* ==================== GROUPES DE CHAMPS PAR TYPE ==================== */
    const fieldGroupsByType = {
        promotion:               ['direction', 'departement', 'poste', 'rang', 'responsable'],
        mutation:                ['direction', 'departement', 'poste', 'rang', 'responsable'],
        changement_poste:        ['direction', 'departement', 'poste', 'rang', 'responsable'],
        changement_role:         ['role'],
        changement_statut:       ['statut'],
        reorganisation:          ['direction', 'departement', 'poste', 'rang', 'responsable'],
        changement_type_contrat: ['contrat'],
        formation:               ['formation'],
        certification:           ['certification'],
        detachement:             ['detachement'],
    };

    const apercuVisibleTypes = ['promotion', 'mutation', 'changement_poste', 'reorganisation'];

    /* ==================== HELPERS ==================== */
    function valeur(value, fallback = '-') {
        if (value === null || value === undefined || value === '') return fallback;
        return value;
    }

    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function resetSelect(select, message) {
        select.innerHTML = '';
        const opt = document.createElement('option');
        opt.value = '';
        opt.textContent = message;
        opt.selected = true;
        select.appendChild(opt);
    }

    /* ==================== RESET DU SWITCH TOP ==================== */
    /**
     * Réinitialise TOUJOURS le switch à "décoché" (état par défaut).
     * À appeler avant tout pré-remplissage ou changement d'agent.
     */
    function resetTopSwitch() {
        estTopCheckbox.checked = false;
        topSwitch.classList.remove('active');
        responsableWrapper.style.display = '';
        // Ne pas vider la valeur ici — laissé au pré-remplissage
    }

    /* ==================== TOGGLE DU SWITCH TOP ==================== */
    function applyTopState(isTop) {
        if (isTop) {
            estTopCheckbox.checked = true;
            topSwitch.classList.add('active');
            responsableWrapper.style.display = 'none';
            responsableSelect.removeAttribute('required');
            responsableSelect.value = '';
        } else {
            estTopCheckbox.checked = false;
            topSwitch.classList.remove('active');
            responsableWrapper.style.display = '';
        }
    }

    topSwitch.addEventListener('click', function (e) {
        // Éviter le double-toggle si on clique sur le checkbox directement
        if (e.target.tagName !== 'INPUT') {
            estTopCheckbox.checked = !estTopCheckbox.checked;
        }
        applyTopState(estTopCheckbox.checked);
    });

    estTopCheckbox.addEventListener('change', function () {
        applyTopState(this.checked);
    });

    let typeARouvrir = @json(old('type_carriere'));

    /* ==================== CHANGEMENT D'AGENT ==================== */
    agentSelect.addEventListener('change', function () {
        const agentId = this.value;

        // Reset cartes
        document.querySelectorAll('.career-option').forEach(i => i.classList.remove('active'));
        typeCarriere.value = '';
        careerFormFields.style.display = 'none';

        // RESET du switch TOP à chaque changement
        resetTopSwitch();
        responsableSelect.value = '';
        responsableSelect.classList.remove('prefilled');
        if (responsablePrefilled) responsablePrefilled.style.display = 'none';

        if (!agentId) {
            agentInformation.style.display = 'none';
            noAgentSelected.style.display = 'block';
            formAgentId.value = '';
            resetAffectationForm();
            return;
        }

        agentLoading.style.display = 'block';
        agentInformation.style.display = 'none';
        noAgentSelected.style.display = 'none';

        const url = "{{ route('admins.carrieres.agent.info', ':id') }}".replace(':id', encodeURIComponent(agentId));

        fetch(url, {
            method: 'GET',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
        .then(data => {
            afficherAgent(data);
            formAgentId.value = data.agent.id;
            preRemplirAffectation(data.affectation || {});
            afficherFormations(data.formations || []);

            agentInformation.style.display = 'block';
            noAgentSelected.style.display = 'none';

            // Retour après une erreur d'enregistrement : on rouvre le même type d'évolution
            if (typeARouvrir) {
                document.querySelector(`.career-option[data-career="${typeARouvrir}"]`)?.click();
                typeARouvrir = null;
            }
        })
        .catch(err => {
            console.error(err);
            agentInformation.style.display = 'none';
            noAgentSelected.style.display = 'block';
            alert("Impossible de récupérer les informations de l'agent.");
        })
        .finally(() => { agentLoading.style.display = 'none'; });
    });

    /* ==================== PRÉ-REMPLISSAGE ==================== */
    function preRemplirAffectation(affectation) {
        const directionId   = affectation.direction_id   || '';
        const departementId = affectation.departement_id || '';
        const posteId       = affectation.poste_id       || '';
        const serviceId     = affectation.service_id     || '';
        const responsableId = affectation.responsable_id || '';

        // Détection robuste de est_top (bool, int, string)
        const estTop = affectation.est_top === true
                    || affectation.est_top === 1
                    || affectation.est_top === '1';

        // RESET complet avant application
        resetTopSwitch();
        responsableSelect.value = '';
        responsableSelect.classList.remove('prefilled');
        if (responsablePrefilled) responsablePrefilled.style.display = 'none';

        // Appliquer l'état réel de l'agent
        if (estTop) {
            applyTopState(true);
        } else {
            applyTopState(false);
            if (responsableId) {
                responsableSelect.value = String(responsableId);
                responsableSelect.classList.add('prefilled');
                if (responsablePrefilled) responsablePrefilled.style.display = 'block';
            }
        }

        if (serviceSelect) serviceSelect.value = serviceId;

        const rangSelect = document.getElementById('rang_hierarchique_id');
        if (rangSelect) rangSelect.value = affectation.rang_hierarchique_id ? String(affectation.rang_hierarchique_id) : '';

        if (directionId) {
            directionSelect.value = String(directionId);
            directionSelect.classList.add('prefilled');
            if (directionPrefilled) directionPrefilled.style.display = 'block';
        }

        chargerDepartements(directionId, departementId, posteId);
    }

    /* ==================== CHARGEMENT DÉPARTEMENTS ==================== */
    function chargerDepartements(directionId, departementId = null, posteId = null) {
        departementSelect.innerHTML = '';

        if (!directionId) {
            departementSelect.disabled = true;
            departementSelect.appendChild(new Option("-- Sélectionner d'abord la direction --", ''));
            return;
        }

        departementSelect.appendChild(new Option('-- Sélectionner un département --', ''));

        let count = 0;
        const departementsData = @json($departements ?? []);

        departementsData.forEach(d => {
            if (String(d.direction_id) !== String(directionId)) return;
            const opt = new Option(d.libelle ?? d.nom, d.id);
            opt.dataset.direction = d.direction_id;
            departementSelect.appendChild(opt);
            count++;
        });

        if (count === 0) {
            departementSelect.disabled = true;
            resetSelect(departementSelect, '-- Aucun département dans cette direction --');
            chargerPostes('', posteId);
            return;
        }

        departementSelect.disabled = false;

        if (departementId) {
            const opt = Array.from(departementSelect.options).find(o => String(o.value) === String(departementId));
            if (opt) {
                departementSelect.value = String(departementId);
                departementSelect.classList.add('prefilled');
                if (departementPrefilled) departementPrefilled.style.display = 'block';
            }
        }
        chargerPostes(departementSelect.value, posteId);
        mettreAJourApercu();
    }

    /* ==================== CHARGEMENT POSTES ==================== */
    const directionDuDepartement = Object.fromEntries((@json($departements ?? [])).map(d => [String(d.id), String(d.direction_id)]));

    function chargerPostes(departementId, posteId = null) {
        posteSelect.innerHTML = '';
        const directionId = directionSelect.value;

        if (!departementId && !directionId) {
            posteSelect.disabled = true;
            posteSelect.appendChild(new Option("-- Sélectionner d'abord la direction --", ''));
            return;
        }

        // Département choisi : ses postes. Sinon : tous les postes de la direction
        // (cas d'un directeur, rattaché à la direction sans département).
        const postesFiltres = departementId
            ? postesData.filter(p => String(p.departement_id) === String(departementId))
            : postesData.filter(p => String(p.direction_id || directionDuDepartement[String(p.departement_id)] || '') === String(directionId));

        if (postesFiltres.length === 0) {
            posteSelect.disabled = true;
            posteSelect.appendChild(new Option(departementId
                ? '-- Aucun poste dans ce département --'
                : '-- Aucun poste dans cette direction --', ''));
            mettreAJourApercu();
            return;
        }

        posteSelect.appendChild(new Option('-- Sélectionner un poste --', ''));
        postesFiltres.forEach(p => posteSelect.appendChild(new Option(p.libelle ?? p.nom, p.id)));
        posteSelect.disabled = false;

        if (posteId) {
            const opt = Array.from(posteSelect.options).find(o => String(o.value) === String(posteId));
            if (opt) {
                posteSelect.value = String(posteId);
                posteSelect.classList.add('prefilled');
                if (postePrefilled) postePrefilled.style.display = 'block';
            }
        }
        mettreAJourApercu();
    }

    /* ==================== CASCADE ==================== */
    directionSelect.addEventListener('change', function () {
        const directionId = this.value;
        directionSelect.classList.remove('prefilled');
        if (directionPrefilled) directionPrefilled.style.display = 'none';
        departementSelect.classList.remove('prefilled');
        posteSelect.classList.remove('prefilled');
        if (departementPrefilled) departementPrefilled.style.display = 'none';
        if (postePrefilled) postePrefilled.style.display = 'none';

        posteSelect.innerHTML = '';
        posteSelect.disabled = true;
        resetSelect(posteSelect, "-- Sélectionner d'abord la direction --");

        if (!directionId) {
            departementSelect.disabled = true;
            resetSelect(departementSelect, "-- Sélectionner d'abord la direction --");
            mettreAJourApercu();
            return;
        }
        chargerDepartements(directionId);
    });

    departementSelect.addEventListener('change', function () {
        departementSelect.classList.remove('prefilled');
        if (departementPrefilled) departementPrefilled.style.display = 'none';
        posteSelect.classList.remove('prefilled');
        if (postePrefilled) postePrefilled.style.display = 'none';
        chargerPostes(this.value);
    });

    posteSelect.addEventListener('change', function () {
        posteSelect.classList.remove('prefilled');
        if (postePrefilled) postePrefilled.style.display = 'none';
        mettreAJourApercu();
    });

    /* ==================== TOGGLE GROUPES ==================== */
    function toggleFieldGroups(type) {
        const groupesActifs = fieldGroupsByType[type] || [];

        document.querySelectorAll('.career-field-group').forEach(function (group) {
            const groupName = group.dataset.group;
            const estActif = groupesActifs.includes(groupName);

            group.style.display = estActif ? '' : 'none';

            const champ = group.querySelector('input, select, textarea');
            if (champ) {
                if (estActif) {
                    if (champ.dataset.required !== 'false') {
                        champ.setAttribute('required', 'required');
                    }
                } else {
                    champ.removeAttribute('required');
                }
            }
        });

        // Réapplique l'état du switch TOP quand le groupe responsable devient actif
        if (groupesActifs.includes('responsable')) {
            applyTopState(estTopCheckbox.checked);
        }

        const apercuSection = document.getElementById('apercuSection');
        if (apercuSection) {
            apercuSection.style.display = apercuVisibleTypes.includes(type) ? '' : 'none';
        }
    }

    /* ==================== SÉLECTION TYPE CARRIÈRE ==================== */
    document.querySelectorAll('.career-option').forEach(function (option) {
        option.addEventListener('click', function () {
            document.querySelectorAll('.career-option').forEach(i => i.classList.remove('active'));
            this.classList.add('active');

            const type = this.dataset.career;
            typeCarriere.value = type;
            careerFormFields.style.display = 'block';

            toggleFieldGroups(type);

            const motif = document.getElementById('motif');
            if (motif) {
                const opt = motif.querySelector(`option[value="${type}"]`);
                if (opt) motif.value = type;
            }

            careerFormFields.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    /* ==================== APERÇU ==================== */
    function mettreAJourApercu() {
        const d  = directionSelect.selectedOptions[0]?.textContent?.trim() || '-';
        const dp = departementSelect.selectedOptions[0]?.textContent?.trim() || '-';
        const p  = posteSelect.selectedOptions[0]?.textContent?.trim() || '-';

        document.getElementById('previewNewDirection').textContent = d;
        document.getElementById('previewNewDepartement').textContent = dp;
        document.getElementById('previewNewPoste').textContent = p;
    }

    /* ==================== AFFICHAGE AGENT ==================== */
    function afficherAgent(data) {
        const agent = data.agent || {};
        const affectation = data.affectation || {};
        const contrat = data.contrat || {};

        const nom = valeur(agent.nom, '');
        const prenom = valeur(agent.prenom, '');
        const nomComplet = `${nom} ${prenom}`.trim() || 'Agent';

        document.getElementById('agentName').textContent = nomComplet;
        document.getElementById('agentMatricule').textContent = 'Matricule : ' + valeur(agent.matricule);
        document.getElementById('agentCurrentPosition').querySelector('span').textContent =
            valeur(affectation.poste, 'Poste non renseigné');

        document.getElementById('currentDirection').textContent       = valeur(affectation.direction, 'Non renseignée');
        document.getElementById('currentDepartement').textContent     = valeur(affectation.departement, 'Non renseigné');
        document.getElementById('currentService').textContent         = valeur(affectation.service, 'Non renseigné');
        document.getElementById('currentPoste').textContent           = valeur(affectation.poste, 'Non renseigné');
        document.getElementById('currentSuperieur').textContent       = valeur(affectation.superieur, 'Non renseigné');
        document.getElementById('currentDateAffectation').textContent = valeur(affectation.date_affectation, 'Non renseignée');
        document.getElementById('currentAnciennete').textContent      = valeur(affectation.anciennete, 'Non renseignée');

        document.getElementById('infoMatricule').textContent          = valeur(agent.matricule);
        document.getElementById('infoIdentifiant').textContent        = valeur(agent.identifiant || agent.identifiant_agent || agent.id);
        document.getElementById('infoSexe').textContent               = valeur(agent.sexe);
        document.getElementById('infoNom').textContent                = valeur(agent.nom);
        document.getElementById('infoPrenom').textContent             = valeur(agent.prenom);
        document.getElementById('infoDateNaissance').textContent      = valeur(agent.date_naissance);
        document.getElementById('infoNationalite').textContent        = valeur(agent.nationalite);
        document.getElementById('infoSituationFamiliale').textContent = valeur(agent.situation_familiale);

        document.getElementById('infoTypeContrat').textContent   = valeur(contrat.type || contrat.type_contrat);
        document.getElementById('infoDateContrat').textContent   = valeur(contrat.date_debut);
        document.getElementById('infoFinContrat').textContent    = valeur(contrat.date_fin);
        document.getElementById('infoStatutContrat').textContent = valeur(contrat.statut);

        afficherStatut(agent.statut || 'Non renseigné');
        afficherPhoto(agent, nomComplet);

        document.getElementById('previewOldPoste').textContent       = valeur(affectation.poste, 'Poste non renseigné');
        document.getElementById('previewOldDirection').textContent   = valeur(affectation.direction, 'Direction non renseignée');
        document.getElementById('previewOldDepartement').textContent = valeur(affectation.departement, 'Département non renseigné');

        afficherHistorique(data.historique || []);
    }

    function afficherStatut(statut) {
        const badge = document.getElementById('agentStatusBadge');
        const texte = valeur(statut, 'Non renseigné');
        const s = String(texte).toLowerCase();

        badge.className = 'status-badge status-neutral';
        let icon = 'bx bx-user';

        if (s.includes('actif') && !s.includes('inactif')) { badge.className = 'status-badge status-active'; icon = 'bx bx-check-circle'; }
        else if (s.includes('inactif')) { badge.className = 'status-badge status-inactive'; icon = 'bx bx-x-circle'; }
        else if (s.includes('suspend')) { badge.className = 'status-badge status-warning'; icon = 'bx bx-error'; }

        badge.innerHTML = `<i class="${icon}"></i> <span>${escapeHtml(texte)}</span>`;
    }

    function afficherPhoto(agent, nomComplet) {
        const avatarContainer = document.getElementById('agentAvatarContainer');
        const matricule = valeur(agent.matricule, '');
        const initiales = (valeur(agent.nom, '').substring(0, 1) + valeur(agent.prenom, '').substring(0, 1)).toUpperCase();

        if (!matricule) {
            avatarContainer.innerHTML = `<div class="career-agent-placeholder d-flex align-items-center justify-content-center">${escapeHtml(initiales || '?')}</div>`;
            return;
        }

        const photoUrl = `/assets/images/agents/IMG_${encodeURIComponent(matricule)}.JPG`;

        avatarContainer.innerHTML = `
            <img src="${photoUrl}" class="career-agent-photo" alt="Photo de ${escapeHtml(nomComplet)}"
                 onerror="this.onerror=null; afficherPlaceholderPhoto(this, '${escapeHtml(initiales || '?')}');">
        `;
    }

    window.afficherPlaceholderPhoto = function (image, initiales) {
        const parent = image.parentElement;
        parent.innerHTML = `<div class="career-agent-placeholder d-flex align-items-center justify-content-center">${initiales || '?'}</div>`;
    };

    /* ==================== FORMATIONS ==================== */
    function afficherFormations(formations) {
        const emptyFormations = document.getElementById('emptyFormations');
        const formationsList  = document.getElementById('formationsList');
        const countBadge      = document.getElementById('formationCountBadge');

        if (!Array.isArray(formations) || formations.length === 0) {
            emptyFormations.style.display = 'block';
            formationsList.style.display = 'none';
            formationsList.innerHTML = '';
            countBadge.textContent = '0';
            return;
        }

        countBadge.textContent = formations.length;
        emptyFormations.style.display = 'none';
        formationsList.style.display = 'block';

        formationsList.innerHTML = formations.map(f => {
            const intitule = f.intitule || f.libelle || 'Formation';
            const organisme = f.organisme || '';
            const dateDebut = f.date_debut || '';
            const dateFin = f.date_fin || '';
            const duree = f.duree ? `${f.duree}h` : '';
            const statut = f.statut || 'terminée';

            return `
                <div class="history-item" style="padding-bottom: 12px;">
                    <div class="history-dot"></div>
                    <div class="history-card">
                        <div class="history-date">
                            <i class="bx bx-calendar"></i> ${escapeHtml(dateDebut)}${dateFin ? ' → ' + escapeHtml(dateFin) : ''}
                        </div>
                        <div class="history-title">${escapeHtml(intitule)}</div>
                        <div class="history-detail">
                            ${organisme ? `<div><strong>Organisme :</strong> ${escapeHtml(organisme)}</div>` : ''}
                            ${duree ? `<div><strong>Durée :</strong> ${escapeHtml(duree)}</div>` : ''}
                            <div><strong>Statut :</strong> ${escapeHtml(statut)}</div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    /* ==================== RESET FORMULAIRE ==================== */
    function resetAffectationForm() {
        directionSelect.value = '';
        directionSelect.classList.remove('prefilled');
        departementSelect.disabled = true;
        resetSelect(departementSelect, "-- Sélectionner d'abord la direction --");
        posteSelect.disabled = true;
        resetSelect(posteSelect, "-- Sélectionner d'abord le département --");

        if (directionPrefilled) directionPrefilled.style.display = 'none';
        if (departementPrefilled) departementPrefilled.style.display = 'none';
        if (postePrefilled) postePrefilled.style.display = 'none';

        mettreAJourApercu();
    }

    /* ==================== HISTORIQUE ==================== */
    function afficherHistorique(historique) {
        const emptyHistory   = document.getElementById('emptyHistory');
        const historyContent = document.getElementById('historyContent');

        if (!Array.isArray(historique)) historique = [];

        if (historique.length === 0) {
            emptyHistory.style.display = 'block';
            historyContent.style.display = 'none';
            historyContent.innerHTML = '';
            return;
        }

        emptyHistory.style.display = 'none';
        historyContent.style.display = 'block';

        historyContent.innerHTML = historique.map(item => {
            const date        = item.date_effet || item.created_at || '-';
            const type        = item.type_carriere || item.motif || 'Évolution';
            const direction   = item.direction;
            const departement = item.departement;
            const poste       = item.poste;
            const statut      = item.statut;
            const commentaire = item.commentaire || '';

            return `
                <div class="history-item">
                    <div class="history-dot"></div>
                    <div class="history-card">
                        <div class="history-date"><i class="bx bx-calendar"></i> ${escapeHtml(date)}</div>
                        <div class="history-title">${escapeHtml(type)}</div>
                        <div class="history-detail">
                            ${direction   ? `<div><strong>Direction :</strong> ${escapeHtml(direction)}</div>` : ''}
                            ${departement ? `<div><strong>Département :</strong> ${escapeHtml(departement)}</div>` : ''}
                            ${poste       ? `<div><strong>Poste :</strong> ${escapeHtml(poste)}</div>` : ''}
                            ${statut      ? `<div><strong>Statut :</strong> ${escapeHtml(statut)}</div>` : ''}
                            ${commentaire ? `<div class="mt-2 text-dark"><strong>Observation :</strong> ${escapeHtml(commentaire)}</div>` : ''}
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    /* ==================== VALIDATION SOUMISSION ==================== */
    document.getElementById('careerForm').addEventListener('submit', function (event) {
        const agentId = formAgentId.value;
        const type = typeCarriere.value;

        if (!agentId) { event.preventDefault(); alert('Veuillez sélectionner un agent.'); return; }
        if (!type) { event.preventDefault(); alert('Veuillez sélectionner une option de carrière.'); return; }

        const groupesActifs = fieldGroupsByType[type] || [];

        if (groupesActifs.includes('direction') && !directionSelect.value) { event.preventDefault(); alert('Veuillez sélectionner une direction.'); directionSelect.focus(); return; }
        if (groupesActifs.includes('poste') && !posteSelect.value) { event.preventDefault(); alert('Veuillez sélectionner un poste.'); posteSelect.focus(); return; }
        if (groupesActifs.includes('role') && !document.getElementById('role').value) { event.preventDefault(); alert('Veuillez sélectionner une habilitation.'); document.getElementById('role').focus(); return; }
        if (groupesActifs.includes('statut') && !document.getElementById('statut').value) { event.preventDefault(); alert('Veuillez sélectionner un statut.'); document.getElementById('statut').focus(); return; }


        // Contrat
        if (groupesActifs.includes('contrat')) {
            const tc = document.getElementById('nouveau_type_contrat');
            const dc = document.getElementById('nouvelle_date_debut_contrat');
            if (!tc.value) { event.preventDefault(); alert('Veuillez sélectionner le nouveau type de contrat.'); tc.focus(); return; }
            if (!dc.value) { event.preventDefault(); alert('Veuillez indiquer la date de début du contrat.'); dc.focus(); return; }
        }

        // Formation
        if (groupesActifs.includes('formation')) {
            if (!document.getElementById('formation_intitule').value) { event.preventDefault(); alert("Veuillez saisir l'intitulé."); document.getElementById('formation_intitule').focus(); return; }
            if (!document.getElementById('formation_organisme').value) { event.preventDefault(); alert("Veuillez saisir l'organisme."); document.getElementById('formation_organisme').focus(); return; }
        }

        // Certification
        if (groupesActifs.includes('certification')) {
            if (!document.getElementById('certification_intitule').value) { event.preventDefault(); alert("Veuillez saisir l'intitulé."); document.getElementById('certification_intitule').focus(); return; }
            if (!document.getElementById('certification_organisme').value) { event.preventDefault(); alert("Veuillez saisir l'organisme."); document.getElementById('certification_organisme').focus(); return; }
        }

        // Détachement
        if (groupesActifs.includes('detachement')) {
            if (!document.getElementById('detachement_structure').value) { event.preventDefault(); alert("Veuillez saisir la structure d'accueil."); document.getElementById('detachement_structure').focus(); return; }
            if (!document.getElementById('detachement_date_debut').value) { event.preventDefault(); alert("Veuillez saisir la date de début."); document.getElementById('detachement_date_debut').focus(); return; }
            if (!document.getElementById('detachement_date_fin').value) { event.preventDefault(); alert("Veuillez saisir la date de fin."); document.getElementById('detachement_date_fin').focus(); return; }
        }

        const button = document.getElementById('btnSubmitCareer');
        button.disabled = true;
        button.innerHTML = `<span class="spinner-border spinner-border-sm me-1"></span> Enregistrement...`;
    });

    /* ==================== RETOUR APRÈS ERREUR ==================== */
    @if (old('agent_id'))
        agentSelect.value = @json((string) old('agent_id'));
        agentSelect.dispatchEvent(new Event('change'));
    @endif

});
</script>
@endsection
