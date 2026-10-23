@extends('layouts.main')

@section('content')
    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-green-light: #e8f2ec;
            --yako-gold: #F9B233;
            --yako-gold-dark: #c98a0a;
            --yako-bg: #f5f7f6;
            --yako-border: #e2e8e5;
            --yako-text: #24332b;
            --yako-muted: #718096;
            --yako-white: #ffffff;
            --yako-danger: #dc3545;
            --yako-success: #198754;
            --yako-info: #0d6efd;
            --yako-shadow: 0 8px 30px rgba(3, 63, 31, .08);
        }

        body {
            background: var(--yako-bg);
        }

        /* ==========================================================
                                                   PAGE
                                                ========================================================== */

        .career-page {
            padding: 20px 0 40px;
        }

        .career-title {
            font-size: 24px;
            font-weight: 800;
            color: var(--yako-green);
            margin-bottom: 4px;
        }

        .career-subtitle {
            color: var(--yako-muted);
            font-size: 14px;
        }

        /* ==========================================================
                                                   CARDS
                                                ========================================================== */

        .rh-card {
            background: var(--yako-white);
            border: 1px solid var(--yako-border);
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(3, 63, 31, .05);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .rh-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--yako-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .rh-card-title {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: var(--yako-green);
        }

        .rh-card-title i {
            color: var(--yako-gold-dark);
            margin-right: 7px;
        }

        .rh-card-body {
            padding: 22px;
        }

        /* ==========================================================
                                                   SELECTION AGENT
                                                ========================================================== */

        .agent-selection-card {
            background: white;
            border: 1px solid var(--yako-border);
            border-radius: 16px;
            padding: 22px;
            box-shadow: var(--yako-shadow);
            margin-bottom: 20px;
        }

        .agent-selection-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--yako-green);
            margin-bottom: 5px;
        }

        .agent-selection-description {
            color: var(--yako-muted);
            font-size: 12px;
            margin-bottom: 18px;
        }

        #agent_id {
            min-height: 50px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 10px;
        }

        /* ==========================================================
                                                   HEADER AGENT
                                                ========================================================== */

        .career-header {
            background: linear-gradient(135deg,
                    var(--yako-green),
                    var(--yako-green-dark));

            border-radius: 18px;
            padding: 25px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: var(--yako-shadow);
        }

        .career-header::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            border: 35px solid rgba(249, 178, 51, .08);
            right: -80px;
            top: -80px;
            pointer-events: none;
        }

        .career-agent-photo {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(249, 178, 51, .9);
            background: white;
        }

        .career-agent-placeholder {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .15);
            border: 4px solid rgba(249, 178, 51, .9);
            color: white;
            font-size: 27px;
            font-weight: 800;
        }

        .agent-name {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .agent-matricule {
            font-size: 13px;
            opacity: .8;
        }

        .agent-current-position {
            margin-top: 10px;
            font-size: 14px;
            color: rgba(255, 255, 255, .85);
        }

        /* ==========================================================
                                                   CURRENT INFORMATION
                                                ========================================================== */

        .current-item {
            padding: 15px;
            border: 1px solid var(--yako-border);
            border-radius: 12px;
            background: #fbfcfb;
            height: 100%;
            transition: .2s ease;
        }

        .current-item:hover {
            border-color: rgba(249, 178, 51, .6);
            transform: translateY(-2px);
        }

        .current-label {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--yako-muted);
            margin-bottom: 6px;
        }

        .current-value {
            font-size: 14px;
            font-weight: 700;
            color: var(--yako-text);
            word-break: break-word;
        }

        /* ==========================================================
                                                   STATUS
                                                ========================================================== */

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
        }

        .status-active {
            color: #087443;
            background: #e8f7ef;
        }

        .status-inactive {
            color: #9b1c1c;
            background: #fdecec;
        }

        .status-warning {
            color: #8a5b00;
            background: #fff5d9;
        }

        .status-neutral {
            color: #475569;
            background: #f1f5f9;
        }

        /* ==========================================================
                                                   FORM
                                                ========================================================== */

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--yako-text);
            margin-bottom: 7px;
        }

        .required {
            color: var(--yako-danger);
        }

        .form-control,
        .form-select {
            min-height: 45px;
            border-radius: 9px;
            border: 1px solid #dce3df;
            font-size: 13px;
            box-shadow: none !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--yako-gold);
            box-shadow: 0 0 0 3px rgba(249, 178, 51, .12) !important;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .section-label {
            font-size: 13px;
            font-weight: 800;
            color: var(--yako-green);
            border-left: 4px solid var(--yako-gold);
            padding-left: 10px;
            margin: 8px 0 18px;
        }

        /* ==========================================================
                                                   CAREER OPTIONS
                                                ========================================================== */

        .career-option {
            border: 1px solid var(--yako-border);
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            background: white;
            transition: .2s ease;
            height: 100%;
        }

        .career-option:hover {
            border-color: var(--yako-gold);
            background: #fffaf0;
            transform: translateY(-2px);
        }

        .career-option.active {
            border-color: var(--yako-green);
            background: var(--yako-green-light);
            box-shadow: 0 4px 15px rgba(3, 63, 31, .08);
        }

        .career-option-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--yako-green-light);
            color: var(--yako-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .career-option-title {
            font-size: 13px;
            font-weight: 800;
            color: var(--yako-green);
            margin-bottom: 3px;
        }

        .career-option-description {
            font-size: 11px;
            color: var(--yako-muted);
        }

        /* ==========================================================
                                                   CHANGE PREVIEW
                                                ========================================================== */

        .change-preview {
            background: linear-gradient(135deg,
                    #f8fbf9,
                    #fffaf0);

            border: 1px dashed rgba(3, 63, 31, .25);
            border-radius: 14px;
            padding: 18px;
        }

        .change-arrow {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--yako-gold);
            color: var(--yako-green-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
        }

        .change-old {
            color: var(--yako-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .change-new {
            color: var(--yako-green);
            font-weight: 800;
            font-size: 14px;
        }

        /* ==========================================================
                                                   BUTTONS
                                                ========================================================== */

        .rh-btn-gold {
            background: var(--yako-gold);
            border: 1px solid var(--yako-gold);
            color: var(--yako-green-dark);
            border-radius: 9px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 800;
            transition: .2s ease;
        }

        .rh-btn-gold:hover {
            background: var(--yako-gold-dark);
            border-color: var(--yako-gold-dark);
            color: white;
        }

        .rh-btn-outline {
            background: white;
            border: 1px solid var(--yako-border);
            color: var(--yako-green);
            border-radius: 9px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s ease;
        }

        .rh-btn-outline:hover {
            border-color: var(--yako-green);
            background: var(--yako-green-light);
            color: var(--yako-green);
        }

        /* ==========================================================
                                                   HISTORY
                                                ========================================================== */

        .history-wrapper {
            position: relative;
            padding-left: 28px;
        }

        .history-wrapper::before {
            content: "";
            position: absolute;
            left: 9px;
            top: 8px;
            bottom: 8px;
            width: 2px;
            background: #dce5df;
        }

        .history-item {
            position: relative;
            padding-bottom: 25px;
        }

        .history-dot {
            position: absolute;
            left: -28px;
            top: 4px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--yako-gold);
            border: 4px solid white;
            box-shadow: 0 0 0 1px rgba(249, 178, 51, .4);
        }

        .history-card {
            border: 1px solid var(--yako-border);
            border-radius: 12px;
            padding: 15px;
            background: #fff;
        }

        .history-date {
            color: var(--yako-gold-dark);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .history-title {
            color: var(--yako-green);
            font-size: 14px;
            font-weight: 800;
            margin: 4px 0 10px;
        }

        .history-detail {
            font-size: 12px;
            color: var(--yako-muted);
        }

        .history-detail strong {
            color: var(--yako-text);
        }

        /* ==========================================================
                                                   LOADING
                                                ========================================================== */

        .loading-overlay {
            display: none;
            padding: 15px;
            text-align: center;
            color: var(--yako-muted);
        }

        /* ==========================================================
                                                   EMPTY
                                                ========================================================== */

        .no-agent {
            padding: 50px 20px;
            text-align: center;
            background: white;
            border: 1px dashed var(--yako-border);
            border-radius: 15px;
            color: var(--yako-muted);
        }

        .no-agent i {
            font-size: 50px;
            color: #cbd5cf;
            display: block;
            margin-bottom: 10px;
        }

        /* ==========================================================
                                                   RESPONSIVE
                                                ========================================================== */

        @media (max-width: 767px) {

            .career-title {
                font-size: 20px;
            }

            .rh-card-body {
                padding: 16px;
            }

            .rh-card-header {
                padding: 15px 16px;
            }

            .career-header {
                padding: 18px;
            }

            .agent-name {
                font-size: 18px;
            }
        }
    </style>


    <div class="container-fluid career-page">

        {{-- ==========================================================
           TITRE
        ========================================================== --}}

        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">

            <div>

                <h1 class="career-title">
                    <i class="bx bx-briefcase me-1"></i>
                    Gestion de carrière
                </h1>

                <div class="career-subtitle">
                    Gestion des évolutions professionnelles et administratives des agents
                </div>

            </div>

            <div class="mt-2 mt-md-0">

                <a href="{{ url()->previous() }}" class="rh-btn-outline text-decoration-none">

                    <i class="bx bx-arrow-back me-1"></i>
                    Retour

                </a>

            </div>

        </div>


        {{-- ==========================================================
           SELECTION AGENT
        ========================================================== --}}

        <div class="agent-selection-card">

            <div class="agent-selection-title">

                <i class="bx bx-user-check me-1"></i>

                Sélectionner un agent

            </div>

            <div class="agent-selection-description">

                Sélectionnez l'agent dont vous souhaitez consulter ou modifier la carrière.

            </div>

            <div class="row align-items-end">

                <div class="col-lg-8">

                    <label for="agent_id" class="form-label">

                        Agent concerné

                        <span class="required">*</span>

                    </label>

                    <select id="agent_id" class="form-select">

                        <option value="">
                            -- Sélectionner un agent --
                        </option>

                        @foreach ($agents ?? [] as $agent)
                            <option value="{{ $agent->id }}">

                                {{ $agent->matricule }}
                                -
                                {{ $agent->nom }}
                                {{ $agent->prenom }}
                                {{ $agent->id }}

                            </option>
                        @endforeach

                    </select>

                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">

                    <div class="text-muted small">

                        <i class="bx bx-info-circle me-1"></i>

                        {{ count($agents ?? []) }}
                        agent(s) disponible(s)

                    </div>

                </div>

            </div>


            <div id="agentLoading" class="loading-overlay">

                <span class="spinner-border spinner-border-sm me-2"></span>

                Chargement des informations de l'agent...

            </div>

        </div>


        {{-- ==========================================================
           MESSAGE AUCUN AGENT
        ========================================================== --}}

        <div id="noAgentSelected" class="no-agent">

            <i class="bx bx-user-search"></i>

            <div class="fw-bold text-dark">

                Aucun agent sélectionné

            </div>

            <small>

                Sélectionnez un agent ci-dessus pour consulter sa situation
                et gérer son évolution de carrière.

            </small>

        </div>


        {{-- ==========================================================
           INFORMATIONS AGENT
        ========================================================== --}}

        <div id="agentInformation" style="display:none;">


            {{-- ======================================================
               HEADER AGENT
            ======================================================= --}}

            <div class="career-header mb-4">

                <div class="row align-items-center position-relative">

                    <div class="col-auto">

                        <div id="agentAvatarContainer">

                            <div
                                class="career-agent-placeholder
                                        d-flex
                                        align-items-center
                                        justify-content-center">

                                ?

                            </div>

                        </div>

                    </div>


                    <div class="col">

                        <div id="agentName" class="agent-name">

                            -

                        </div>

                        <div id="agentMatricule" class="agent-matricule">

                            Matricule : -

                        </div>

                        <div id="agentCurrentPosition" class="agent-current-position">

                            -

                        </div>

                    </div>


                    <div class="col-md-auto mt-3 mt-md-0">

                        <span id="agentStatusBadge" class="status-badge status-neutral">

                            <i class="bx bx-user"></i>

                            Non renseigné

                        </span>

                    </div>

                </div>

            </div>


            <div class="row">


                {{-- ==================================================
                   COLONNE GAUCHE
                =================================================== --}}

                <div class="col-xl-4">


                    {{-- ==================================================
                       SITUATION ACTUELLE
                    =================================================== --}}

                    <div class="rh-card">

                        <div class="rh-card-header">

                            <h5 class="rh-card-title">

                                <i class="bx bx-user-check"></i>

                                Situation actuelle

                            </h5>

                        </div>

                        <div class="rh-card-body">

                            <div class="row g-3">

                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Direction
                                        </div>

                                        <div id="currentDirection" class="current-value">

                                            Non renseignée

                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Département
                                        </div>

                                        <div id="currentDepartement" class="current-value">

                                            Non renseigné

                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Service
                                        </div>

                                        <div id="currentService" class="current-value">

                                            Non renseigné

                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Poste
                                        </div>

                                        <div id="currentPoste" class="current-value">

                                            Non renseigné

                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Supérieur hiérarchique
                                        </div>

                                        <div id="currentSuperieur" class="current-value">

                                            Non renseigné

                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Début de l'affectation
                                        </div>

                                        <div id="currentDateAffectation" class="current-value">

                                            Non renseigné

                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Ancienneté
                                        </div>

                                        <div id="currentAnciennete" class="current-value">

                                            Non renseignée

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ==================================================
                       INFORMATIONS PERSONNELLES
                    =================================================== --}}

                    <div class="rh-card">

                        <div class="rh-card-header">

                            <h5 class="rh-card-title">

                                <i class="bx bx-id-card"></i>

                                Informations personnelles

                            </h5>

                        </div>

                        <div class="rh-card-body">

                            <div class="row g-3">


                                <div class="col-md-6 col-xl-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Matricule
                                        </div>

                                        <div id="infoMatricule" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-xl-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Identifiant agent
                                        </div>

                                        <div id="infoIdentifiant" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-xl-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Sexe
                                        </div>

                                        <div id="infoSexe" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-xl-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Nom
                                        </div>

                                        <div id="infoNom" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-xl-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Prénom(s)
                                        </div>

                                        <div id="infoPrenom" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-xl-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Date de naissance
                                        </div>

                                        <div id="infoDateNaissance" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Lieu de naissance
                                        </div>

                                        <div id="infoLieuNaissance" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Nationalité
                                        </div>

                                        <div id="infoNationalite" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Situation familiale
                                        </div>

                                        <div id="infoSituationFamiliale" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Statut administratif
                                        </div>

                                        <div id="infoStatut" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ==================================================
                       COORDONNEES
                    =================================================== --}}

                    <div class="rh-card">

                        <div class="rh-card-header">

                            <h5 class="rh-card-title">

                                <i class="bx bx-phone"></i>

                                Coordonnées

                            </h5>

                        </div>

                        <div class="rh-card-body">

                            <div class="row g-3">

                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Téléphone professionnel
                                        </div>

                                        <div id="infoTelephonePro" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Téléphone personnel
                                        </div>

                                        <div id="infoTelephonePerso" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Email professionnel
                                        </div>

                                        <div id="infoEmailPro" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Email personnel
                                        </div>

                                        <div id="infoEmailPerso" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            WhatsApp
                                        </div>

                                        <div id="infoWhatsapp" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Ville / Commune
                                        </div>

                                        <div id="infoVille" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Adresse
                                        </div>

                                        <div id="infoAdresse" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ==================================================
                       CONTRAT
                    =================================================== --}}

                    <div class="rh-card">

                        <div class="rh-card-header">

                            <h5 class="rh-card-title">

                                <i class="bx bx-file"></i>

                                Contrat actuel

                            </h5>

                        </div>

                        <div class="rh-card-body">

                            <div class="row g-3">

                                <div class="col-md-6 col-xl-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Type de contrat
                                        </div>

                                        <div id="infoTypeContrat" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-xl-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Date de début
                                        </div>

                                        <div id="infoDateContrat" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-xl-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Date de fin
                                        </div>

                                        <div id="infoFinContrat" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-xl-12">

                                    <div class="current-item">

                                        <div class="current-label">
                                            Statut du contrat
                                        </div>

                                        <div id="infoStatutContrat" class="current-value">
                                            -
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- ==================================================
                   COLONNE DROITE
                =================================================== --}}

                <div class="col-xl-8">


                    {{-- ==================================================
                       OPTIONS CARRIERE
                    =================================================== --}}

                    <div class="rh-card">

                        <div class="rh-card-header">

                            <div>

                                <h5 class="rh-card-title">

                                    <i class="bx bx-trending-up"></i>

                                    Options de carrière

                                </h5>

                                <small class="text-muted">

                                    Sélectionnez le type d'évolution souhaité.

                                </small>

                            </div>

                        </div>

                        <div class="rh-card-body">

                            <div class="row g-3">


                                <div class="col-md-6 col-lg-4">

                                    <div class="career-option" data-career="promotion">

                                        <div class="career-option-icon">

                                            <i class="bx bx-up-arrow-alt"></i>

                                        </div>

                                        <div class="career-option-title">
                                            Promotion
                                        </div>

                                        <div class="career-option-description">
                                            Évolution vers un poste ou niveau supérieur.
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-lg-4">

                                    <div class="career-option" data-career="mutation">

                                        <div class="career-option-icon">

                                            <i class="bx bx-transfer-alt"></i>

                                        </div>

                                        <div class="career-option-title">
                                            Mutation
                                        </div>

                                        <div class="career-option-description">
                                            Changement de direction ou de département.
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-lg-4">

                                    <div class="career-option" data-career="changement_poste">

                                        <div class="career-option-icon">

                                            <i class="bx bx-briefcase"></i>

                                        </div>

                                        <div class="career-option-title">
                                            Changement de poste
                                        </div>

                                        <div class="career-option-description">
                                            Affectation à un nouveau poste.
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-lg-4">

                                    <div class="career-option" data-career="changement_role">

                                        <div class="career-option-icon">

                                            <i class="bx bx-user-badge"></i>

                                        </div>

                                        <div class="career-option-title">
                                            Changement de rôle
                                        </div>

                                        <div class="career-option-description">
                                            Modification des responsabilités ou du rôle.
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-lg-4">

                                    <div class="career-option" data-career="changement_statut">

                                        <div class="career-option-icon">

                                            <i class="bx bx-refresh"></i>

                                        </div>

                                        <div class="career-option-title">
                                            Changement de statut
                                        </div>

                                        <div class="career-option-description">
                                            Modification de la situation administrative.
                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6 col-lg-4">

                                    <div class="career-option" data-career="reorganisation">

                                        <div class="career-option-icon">

                                            <i class="bx bx-sitemap"></i>

                                        </div>

                                        <div class="career-option-title">
                                            Réorganisation
                                        </div>

                                        <div class="career-option-description">
                                            Nouvelle organisation ou restructuration.
                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- ==================================================
                               FORMULAIRE
                            =================================================== --}}

                            <form action="{{ route('agents.carriere.update') }}" method="POST" id="careerForm"
                                class="mt-4">

                                @csrf

                                {{-- @method('PUT') --}}

                                <input type="hidden" name="agent_id" id="form_agent_id">


                                <input type="hidden" name="type_carriere" id="type_carriere">


                                <div id="careerFormFields" style="display:none;">


                                    <div class="section-label">
                                        Nouvelle situation
                                    </div>


                                    <div class="row g-3">


                                        {{-- STATUT --}}

                                        <div class="col-md-6">

                                            <label for="statut" class="form-label">

                                                Statut

                                                <span class="required">*</span>

                                            </label>

                                            <select name="statut" id="statut" class="form-select" required>

                                                <option value="">
                                                    -- Sélectionner --
                                                </option>

                                                @foreach ($statuts as $statut)
                                                    <option value="{{ $statut['id'] }}">
                                                        {{ $statut['libelle'] }}
                                                    </option>
                                                @endforeach

                                            </select>

                                        </div>


                                        {{-- ROLE --}}

                                        <div class="col-md-6">
                                            <label for="role" class="form-label">
                                                Habilitation du compte
                                                <span class="required">*</span>

                                                {{-- <div class="fw-semibold text-dark mb-1"> Habilitation du compte  </div> --}}
                                            </label>


                                            <select name="role" id="role" class="form-select" required>
                                                <option value="">
                                                    -- Sélectionner --
                                                </option>
                                                @foreach ($roles ?? [] as $role)
                                                    <option value="{{ $role->id }}">
                                                        {{ $role->name ?? $role->libelle }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <span>{{ $roles }} </span>
                                            @forelse ($roles as $value => $label)
                                                <div class="col-md-6">

                                                    <label class="role-option d-flex align-items-center gap-3 mb-0">

                                                        <input type="radio" name="role" value="{{ $value }}"
                                                            {{ old('role', 'agent') == $value ? 'checked' : '' }}>

                                                        <div>

                                                            <div class="role-label fw-semibold fs-7">

                                                                {{ $label }}

                                                            </div>


                                                            @if ($value === 'agent')
                                                                <div class="role-description">
                                                                    Accès standard de l'agent
                                                                </div>
                                                            @elseif ($value === 'manager')
                                                                <div class="role-description">
                                                                    Accès de gestion et supervision
                                                                </div>
                                                            @elseif ($value === 'rh')
                                                                <div class="role-description">
                                                                    Accès aux fonctionnalités RH
                                                                </div>
                                                            @elseif ($value === 'admin')
                                                                <div class="role-description">
                                                                    Accès complet à l'administration
                                                                </div>
                                                            @else
                                                                <div class="role-description">
                                                                    Droits associés à ce rôle
                                                                </div>
                                                            @endif

                                                        </div>

                                                    </label>

                                                </div>

                                            @empty

                                                <div class="col-12">

                                                    <div class="alert alert-warning border-0 rounded-3 mb-0">

                                                        <i class="bx bx-error-circle me-2"></i>

                                                        Aucun rôle disponible pour le moment.

                                                    </div>

                                                </div>
                                            @endforelse
                                        </div>





                                        {{-- DIRECTION --}}

                                        <div class="col-md-6">

                                            <label for="direction_id" class="form-label">

                                                Direction

                                                <span class="required">*</span>

                                            </label>

                                            <select name="direction_id" id="direction_id" class="form-select" required>

                                                <option value="" selected disabled>
                                                    -- Sélectionner la direction --
                                                </option>

                                                @foreach ($directions ?? [] as $direction)
                                                    <option value="{{ $direction->id }}">

                                                        {{ $direction->libelle ?? $direction->nom }}

                                                    </option>
                                                @endforeach

                                            </select>

                                        </div>


                                        {{-- DEPARTEMENT --}}

                                        <div class="col-md-6">

                                            <label for="departement_id" class="form-label">

                                                Département

                                                <span class="required">*</span>

                                            </label>

                                            <select name="departement_id" id="departement_id" class="form-select"
                                                required disabled>

                                                <option value="">
                                                    -- Sélectionner d'abord la direction --
                                                </option>

                                                @foreach ($departements ?? [] as $departement)
                                                    <option value="{{ $departement->id }}"
                                                        data-direction="{{ $departement->direction_id }}">

                                                        {{ $departement->libelle ?? $departement->nom }}

                                                    </option>
                                                @endforeach

                                            </select>

                                        </div>


                                        {{-- SERVICE CACHE POUR LE BACKEND --}}

                                        <input type="hidden" name="service_id" id="service_id">


                                        {{-- POSTE --}}

                                        {{-- <div class="col-12">

                                            <label for="poste_id" class="form-label">

                                                Nouveau poste

                                                <span class="required">*</span>

                                            </label>

                                            <select name="poste_id" id="poste_id" class="form-select" required disabled>

                                                <option value="">
                                                    -- Sélectionner d'abord le département --
                                                </option>

                                                @foreach ($postes ?? [] as $poste)
                                                    <option value="{{ $poste->id }}"
                                                        data-direction="{{ $poste->departement_id ?? '' }}"
                                                        data-departement="{{ $poste->departement_id ?? '' }}">

                                                        {{ $poste->libelle ?? $poste->nom }}

                                                    </option>
                                                @endforeach

                                            </select>

                                        </div> --}}

                                        <div class="col-12">

                                            <label for="poste_id" class="form-label">
                                                Nouveau poste
                                                <span class="required">*</span>
                                            </label>

                                            <select name="poste_id" id="poste_id" class="form-select" required disabled>

                                                <option value="">
                                                    -- Sélectionner d'abord le département --
                                                </option>

                                            </select>

                                        </div>




                                        {{-- DATE EFFET --}}

                                        <div class="col-md-6">

                                            <label for="date_effet" class="form-label">

                                                Date d'effet

                                                <span class="required">*</span>

                                            </label>

                                            <input type="date" name="date_effet" id="date_effet" class="form-control"
                                                value="{{ now()->format('Y-m-d') }}" required>

                                        </div>


                                        {{-- MOTIF --}}

                                        <div class="col-md-6">

                                            <label for="motif" class="form-label">

                                                Motif

                                                <span class="required">*</span>

                                            </label>

                                            <select name="motif" id="motif" class="form-select" required>

                                                <option value="">
                                                    -- Sélectionner --
                                                </option>

                                                <option value="promotion">
                                                    Promotion
                                                </option>

                                                <option value="mutation">
                                                    Mutation
                                                </option>

                                                <option value="nomination">
                                                    Nomination
                                                </option>

                                                <option value="reorganisation">
                                                    Réorganisation
                                                </option>

                                                <option value="changement_poste">
                                                    Changement de poste
                                                </option>

                                                <option value="changement_role">
                                                    Changement de rôle
                                                </option>

                                                <option value="changement_statut">
                                                    Changement de statut
                                                </option>

                                                <option value="autre">
                                                    Autre
                                                </option>

                                            </select>

                                        </div>


                                        {{-- COMMENTAIRE --}}

                                        <div class="col-12">

                                            <label for="commentaire" class="form-label">

                                                Commentaire

                                            </label>

                                            <textarea name="commentaire" id="commentaire" class="form-control"
                                                placeholder="Observation ou précision concernant cette évolution..."></textarea>

                                        </div>

                                    </div>


                                    {{-- ==================================================
                                       NOTIFICATION
                                    =================================================== --}}
                                    {{-- <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="notification" id="notification" value="0">
                                        <label class="form-check-label" for="notification">Pas de notification</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="notification" id="notification" value="1">
                                        <label class="form-check-label" for="notification">Notification</label>
                                    </div> --}}

                                    {{-- ==================================================
                                       APERCU
                                    =================================================== --}}

                                    <div class="section-label mt-4">

                                        Aperçu de l'évolution

                                    </div>


                                    <div class="change-preview">

                                        <div class="row align-items-center g-3">


                                            <div class="col-md-5 text-center">

                                                <div class="current-label">

                                                    Situation actuelle

                                                </div>

                                                <div id="previewOldPoste" class="change-old">

                                                    -

                                                </div>

                                                <div id="previewOldDirection" class="small text-muted">

                                                    -

                                                </div>

                                                <div id="previewOldDepartement" class="small text-muted">

                                                    -

                                                </div>

                                            </div>


                                            <div class="col-md-2">

                                                <div class="change-arrow">

                                                    <i class="bx bx-right-arrow-alt"></i>

                                                </div>

                                            </div>


                                            <div class="col-md-5 text-center">

                                                <div class="current-label">

                                                    Nouvelle situation

                                                </div>

                                                <div id="previewNewPoste" class="change-new">

                                                    -

                                                </div>

                                                <div id="previewNewDirection" class="small text-muted">

                                                    -

                                                </div>

                                                <div id="previewNewDepartement" class="small text-muted">

                                                    -

                                                </div>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- ==================================================
                                       ACTION
                                    =================================================== --}}

                                    <div class="text-end mt-4">

                                        <button type="submit" class="rh-btn-gold" id="btnSubmitCareer">

                                            <i class="bx bx-save me-1"></i>

                                            Enregistrer l'évolution

                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>

                    </div>


                    {{-- ==================================================
                       HISTORIQUE
                    =================================================== --}}

                    <div class="rh-card">

                        <div class="rh-card-header">

                            <div>

                                <h5 class="rh-card-title">

                                    <i class="bx bx-history"></i>

                                    Historique de carrière

                                </h5>

                                <small class="text-muted">

                                    Historique des évolutions de l'agent sélectionné.

                                </small>

                            </div>

                        </div>

                        <div class="rh-card-body">


                            <div id="emptyHistory" class="no-agent">

                                <i class="bx bx-history"></i>

                                <div class="fw-bold">

                                    Aucun historique disponible

                                </div>

                                <small>

                                    Sélectionnez un agent pour afficher son historique.

                                </small>

                            </div>


                            <div id="historyContent" class="history-wrapper" style="display:none;">

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ==========================================================
       JAVASCRIPT
    ========================================================== --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* ======================================================
               ELEMENTS
            ====================================================== */

            const agentSelect =
                document.getElementById('agent_id');

            const agentInformation =
                document.getElementById('agentInformation');

            const agentLoading =
                document.getElementById('agentLoading');

            const noAgentSelected =
                document.getElementById('noAgentSelected');

            const careerFormFields =
                document.getElementById('careerFormFields');

            const formAgentId =
                document.getElementById('form_agent_id');

            const typeCarriere =
                document.getElementById('type_carriere');

            const directionSelect =
                document.getElementById('direction_id');

            const departementSelect =
                document.getElementById('departement_id');

            const posteSelect =
                document.getElementById('poste_id');

            const serviceInput =
                document.getElementById('service_id');


            let currentAgentData = null;


            /* ======================================================
               UTILITAIRE
            ====================================================== */

            function valeur(value, fallback = '-') {

                if (
                    value === null ||
                    value === undefined ||
                    value === ''
                ) {
                    return fallback;
                }

                return value;

            }


            function escapeHtml(value) {

                if (value === null || value === undefined) {
                    return '';
                }

                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');

            }


            /* ======================================================
               SELECTION AGENT
            ====================================================== */

            agentSelect.addEventListener('change', function() {

                const agentId = this.value;

                alert(agentId);


                /* Aucun agent */

                if (!agentId) {

                    agentInformation.style.display = 'none';

                    noAgentSelected.style.display = 'block';

                    careerFormFields.style.display = 'none';

                    formAgentId.value = '';

                    currentAgentData = null;

                    return;

                }


                /* Affichage loading */

                agentLoading.style.display = 'block';

                agentInformation.style.display = 'none';

                noAgentSelected.style.display = 'none';


                const url = "{{ route('carrieres.agent.info', ':id') }}".replace(':id', encodeURIComponent(
                    agentId));


                console.log("urlttttttttttttttttttttttttttttttttttt");
                console.log(url);


                fetch(url, {

                        method: 'GET',

                        headers: {

                            'Accept': 'application/json',

                            'X-Requested-With': 'XMLHttpRequest'

                        }

                    })

                    .then(function(response) {

                        if (!response.ok) {

                            throw new Error(
                                'Erreur HTTP ' + response.status
                            );

                        }

                        return response.json();

                    })

                    .then(function(data) {

                        console.log(
                            'Informations agent reçues :',
                            data
                        );

                        currentAgentData = data;

                        afficherAgent(data);

                        console.log("resulllllllllllllllllllllllll");
                        console.log(data);

                        formAgentId.value = data.agent.id;

                        agentInformation.style.display = 'block';

                        noAgentSelected.style.display = 'none';

                    })

                    .catch(function(error) {

                        console.error(
                            'Erreur chargement agent :',
                            error
                        );

                        agentInformation.style.display = 'none';

                        noAgentSelected.style.display = 'block';

                        alert(
                            'Impossible de récupérer les informations de l\'agent.'
                        );

                    })

                    .finally(function() {

                        agentLoading.style.display = 'none';

                    });

            });


            /* ======================================================
               AFFICHER AGENT
            ====================================================== */

            function afficherAgent(data) {

                const agent =
                    data.agent || {};

                const contact =
                    data.contact || {};

                const affectation =
                    data.affectation || {};

                const contrat =
                    data.contrat || {};


                /* ==================================================
                   IDENTITE
                ================================================== */

                const nom =
                    valeur(agent.nom, '');

                const prenom =
                    valeur(agent.prenom, '');

                const nomComplet =
                    `${nom} ${prenom}`.trim() || 'Agent';


                document.getElementById('agentName')
                    .textContent = nomComplet;


                document.getElementById('agentMatricule')
                    .textContent =
                    'Matricule : ' +
                    valeur(agent.matricule);


                document.getElementById('agentCurrentPosition')
                    .textContent =
                    valeur(affectation.poste, 'Poste non renseigné');


                /* ==================================================
                   SITUATION ACTUELLE
                ================================================== */

                document.getElementById('currentDirection')
                    .textContent =
                    valeur(
                        affectation.direction,
                        'Non renseignée'
                    );


                document.getElementById('currentDepartement')
                    .textContent =
                    valeur(
                        affectation.departement,
                        'Non renseigné'
                    );


                document.getElementById('currentService')
                    .textContent =
                    valeur(
                        affectation.service,
                        'Non renseigné'
                    );


                document.getElementById('currentPoste')
                    .textContent =
                    valeur(
                        affectation.poste,
                        'Non renseigné'
                    );


                document.getElementById('currentSuperieur')
                    .textContent =
                    valeur(
                        affectation.superieur,
                        'Non renseigné'
                    );


                document.getElementById('currentDateAffectation')
                    .textContent =
                    valeur(
                        affectation.date_affectation,
                        'Non renseignée'
                    );


                document.getElementById('currentAnciennete')
                    .textContent =
                    valeur(
                        affectation.anciennete,
                        'Non renseignée'
                    );


                /* ==================================================
                   INFORMATIONS PERSONNELLES
                ================================================== */

                document.getElementById('infoMatricule')
                    .textContent =
                    valeur(agent.matricule);


                document.getElementById('infoIdentifiant')
                    .textContent =
                    valeur(
                        agent.identifiant ||
                        agent.identifiant_agent ||
                        agent.id
                    );


                document.getElementById('infoSexe')
                    .textContent =
                    valeur(agent.sexe);


                document.getElementById('infoNom')
                    .textContent =
                    valeur(agent.nom);


                document.getElementById('infoPrenom')
                    .textContent =
                    valeur(agent.prenom);


                document.getElementById('infoDateNaissance')
                    .textContent =
                    valeur(agent.date_naissance);


                document.getElementById('infoLieuNaissance')
                    .textContent =
                    valeur(agent.lieu_naissance);


                document.getElementById('infoNationalite')
                    .textContent =
                    valeur(agent.nationalite);


                document.getElementById('infoSituationFamiliale')
                    .textContent =
                    valeur(
                        agent.situation_familiale
                    );


                document.getElementById('infoStatut')
                    .textContent =
                    valeur(agent.statut);


                /* ==================================================
                   CONTACTS
                ================================================== */

                document.getElementById('infoTelephonePro')
                    .textContent =
                    valeur(
                        contact.telephone_pro ||
                        agent.telephone_pro
                    );


                document.getElementById('infoTelephonePerso')
                    .textContent =
                    valeur(
                        contact.telephone_perso ||
                        agent.telephone_perso
                    );


                document.getElementById('infoEmailPro')
                    .textContent =
                    valeur(
                        contact.email_pro ||
                        agent.email_pro ||
                        agent.email
                    );


                document.getElementById('infoEmailPerso')
                    .textContent =
                    valeur(
                        contact.email_perso ||
                        agent.email_perso
                    );


                document.getElementById('infoWhatsapp')
                    .textContent =
                    valeur(
                        contact.whatsapp ||
                        agent.whatsapp
                    );


                document.getElementById('infoVille')
                    .textContent =
                    valeur(
                        contact.ville ||
                        agent.ville
                    );


                document.getElementById('infoAdresse')
                    .textContent =
                    valeur(
                        contact.adresse ||
                        agent.adresse
                    );


                /* ==================================================
                   CONTRAT
                ================================================== */

                document.getElementById('infoTypeContrat')
                    .textContent =
                    valeur(
                        contrat.type ||
                        contrat.type_contrat ||
                        agent.type_contrat
                    );


                document.getElementById('infoDateContrat')
                    .textContent =
                    valeur(
                        contrat.date_debut ||
                        contrat.date_debut_contrat
                    );


                document.getElementById('infoFinContrat')
                    .textContent =
                    valeur(
                        contrat.date_fin ||
                        contrat.date_fin_contrat
                    );


                document.getElementById('infoStatutContrat')
                    .textContent =
                    valeur(
                        contrat.statut ||
                        contrat.statut_contrat
                    );


                /* ==================================================
                   STATUT
                ================================================== */

                afficherStatut(
                    agent.statut ||
                    agent.statut_libelle ||
                    'Non renseigné'
                );


                /* ==================================================
                   PHOTO
                ================================================== */

                afficherPhoto(
                    agent,
                    nomComplet
                );


                /* ==================================================
                   APERCU ACTUEL
                ================================================== */

                document.getElementById('previewOldPoste')
                    .textContent =
                    valeur(
                        affectation.poste,
                        'Poste non renseigné'
                    );


                document.getElementById('previewOldDirection')
                    .textContent =
                    valeur(
                        affectation.direction,
                        'Direction non renseignée'
                    );


                document.getElementById('previewOldDepartement')
                    .textContent =
                    valeur(
                        affectation.departement,
                        'Département non renseigné'
                    );


                /* ==================================================
                   HISTORIQUE
                ================================================== */

                afficherHistorique(
                    data.historique ||
                    data.history || []
                );


                /* ==================================================
                   SCROLL
                ================================================== */

                setTimeout(function() {

                    agentInformation.scrollIntoView({

                        behavior: 'smooth',

                        block: 'start'

                    });

                }, 100);

            }


            /* ======================================================
               STATUT
            ====================================================== */

            function afficherStatut(statut) {

                const badge =
                    document.getElementById(
                        'agentStatusBadge'
                    );


                const texte =
                    valeur(statut, 'Non renseigné');


                const statutLower =
                    String(texte).toLowerCase();


                badge.className =
                    'status-badge status-neutral';


                let icon =
                    'bx bx-user';


                if (
                    statutLower.includes('actif') &&
                    !statutLower.includes('inactif')
                ) {

                    badge.className =
                        'status-badge status-active';

                    icon =
                        'bx bx-check-circle';

                } else if (
                    statutLower.includes('inactif')
                ) {

                    badge.className =
                        'status-badge status-inactive';

                    icon =
                        'bx bx-x-circle';

                } else if (
                    statutLower.includes('suspend')
                ) {

                    badge.className =
                        'status-badge status-warning';

                    icon =
                        'bx bx-error';

                }


                badge.innerHTML =
                    `<i class="${icon}"></i>
                     <span>${escapeHtml(texte)}</span>`;

            }


            /* ======================================================
               PHOTO
            ====================================================== */

            function afficherPhoto(agent, nomComplet) {

                const avatarContainer =
                    document.getElementById(
                        'agentAvatarContainer'
                    );


                const matricule = valeur(agent.matricule, '');


                const initiales =
                    (
                        valeur(agent.nom, '').substring(0, 1) +
                        valeur(agent.prenom, '').substring(0, 1)
                    ).toUpperCase();


                if (!matricule) {

                    avatarContainer.innerHTML = `

                        <div class="career-agent-placeholder
                                    d-flex
                                    align-items-center
                                    justify-content-center">

                            ${escapeHtml(initiales || '?')}

                        </div>

                    `;

                    return;

                }


                const photoUrl =
                    `/assets/images/agents/IMG_${encodeURIComponent(matricule)}.JPG`;


                avatarContainer.innerHTML = `

                    <img
                        src="${photoUrl}"
                        class="career-agent-photo"
                        alt="Photo de ${escapeHtml(nomComplet)}"
                        onerror="this.onerror=null; afficherPlaceholderPhoto(this, '${escapeHtml(initiales || '?')}');"
                    >

                `;

            }


            /* ======================================================
               PLACEHOLDER PHOTO
            ====================================================== */

            window.afficherPlaceholderPhoto =
                function(image, initiales) {

                    const parent =
                        image.parentElement;

                    parent.innerHTML = `

                        <div class="career-agent-placeholder
                                    d-flex
                                    align-items-center
                                    justify-content-center">

                            ${initiales || '?'}

                        </div>

                    `;

                };


            /* ======================================================
               OPTIONS CARRIERE
            ====================================================== */

            document.querySelectorAll('.career-option')
                .forEach(function(option) {

                    option.addEventListener(
                        'click',
                        function() {

                            document
                                .querySelectorAll(
                                    '.career-option'
                                )
                                .forEach(function(item) {

                                    item.classList.remove(
                                        'active'
                                    );

                                });


                            this.classList.add('active');


                            const type =
                                this.dataset.career;


                            typeCarriere.value =
                                type;


                            careerFormFields.style.display =
                                'block';


                            /* Synchroniser le motif */

                            const motif =
                                document.getElementById(
                                    'motif'
                                );


                            if (motif) {

                                const optionMotif =
                                    motif.querySelector(
                                        `option[value="${type}"]`
                                    );


                                if (optionMotif) {

                                    motif.value =
                                        type;

                                }

                            }


                            careerFormFields.scrollIntoView({

                                behavior: 'smooth',

                                block: 'start'

                            });

                        }
                    );

                });


            /* ======================================================
               DIRECTION -> DEPARTEMENT
            ====================================================== */

            directionSelect.addEventListener('change', function() {



                const directionId =
                    this.value;


                departementSelect.value = '';

                posteSelect.value = '';


                posteSelect.disabled = true;


                resetSelect(
                    posteSelect,
                    '-- Sélectionner d\'abord le département --'
                );


                if (!directionId) {

                    departementSelect.disabled = true;

                    resetSelect(
                        departementSelect,
                        '-- Sélectionner d\'abord la direction --'
                    );

                    return;

                }


                departementSelect.disabled = false;


                let count = 0;


                Array.from(
                    departementSelect.options
                ).forEach(function(option, index) {

                    if (index === 0) {
                        option.hidden = false;
                        return;
                    }


                    const optionDirection =
                        option.dataset.direction;


                    if (
                        optionDirection === directionId
                    ) {

                        option.hidden = false;

                        count++;

                    } else {

                        option.hidden = true;

                    }

                });


                if (count === 0) {

                    departementSelect.disabled = true;

                    resetSelect(
                        departementSelect,
                        '-- Aucun département disponible --'
                    );

                }

            });


            /* ======================================================
               DEPARTEMENT -> POSTE
            ====================================================== */

            // departementSelect.addEventListener('change',function() {

            //     const posts = @json($postes);

            //     console.log(posts);

            //     if (posts) {

            //         posts.map(function(post) {

            //             console.log(post.departement_id);

            //             const option = document.createElement('option');
            //             option.value = post.id;
            //             option.textContent = post.libelle;
            //             option.dataset.departement = post.departement_id;
            //             // option.dataset.direction = post.direction_id;
            //             posteSelect.appendChild(option);
            //         });
            //     }

            //         // const departementId = this.value;

            //         // alert(departementId);


            //         // posteSelect.value = '';


            //         // if (!departementId) {

            //         //     posteSelect.disabled = true;

            //         //     resetSelect(
            //         //         posteSelect,
            //         //         '-- Sélectionner d\'abord le département --'
            //         //     );

            //         //     mettreAJourApercu();

            //         //     return;

            //         // }


            //         // posteSelect.disabled = false;


            //         // let count = 0;


            //         // Array.from(
            //         //     posteSelect.options
            //         // ).forEach(function(option, index) {

            //         //     if (index === 0) {

            //         //         option.hidden = false;

            //         //         return;

            //         //     }


            //         //     const optionDepartement =
            //         //         option.dataset.departement;


            //         //     const optionDirection =
            //         //         option.dataset.direction;


            //         //     const directionId =
            //         //         directionSelect.value;


            //         //     const matchDepartement =
            //         //         optionDepartement ===
            //         //         departementId;


            //         //     const matchDirection = !optionDirection ||
            //         //         optionDirection ===
            //         //         directionId;


            //         //     if (
            //         //         matchDepartement &&
            //         //         matchDirection
            //         //     ) {

            //         //         option.hidden = false;

            //         //         count++;

            //         //     } else {

            //         //         option.hidden = true;

            //         //     }

            //         // });


            //         // if (count === 0) {

            //         //     posteSelect.disabled = true;

            //         //     resetSelect(
            //         //         posteSelect,
            //         //         '-- Aucun poste disponible --'
            //         //     );

            //         // }


            //         // mettreAJourApercu();

            //     }
            // );

            departementSelect.addEventListener('change', function() {

                const departementId = this.value;

                const posts = @json($postes ?? []);

                console.log('Département sélectionné :', departementId);
                console.log('Tous les postes :', posts);

                // Réinitialiser le select poste
                posteSelect.innerHTML = '';

                // Aucun département sélectionné
                if (!departementId) {

                    posteSelect.disabled = true;

                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = '-- Sélectionner d\'abord le département --';

                    posteSelect.appendChild(option);

                    return;
                }

                // Filtrer les postes du département sélectionné
                const postesFiltres = posts.filter(function(post) {

                    return String(post.departement_id) === String(departementId);

                });

                console.log('Postes du département :', postesFiltres);

                // Aucun poste trouvé
                if (postesFiltres.length === 0) {

                    posteSelect.disabled = true;

                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = '-- Aucun poste disponible --';

                    posteSelect.appendChild(option);

                    return;
                }

                // Option par défaut
                const defaultOption = document.createElement('option');

                defaultOption.value = '';
                defaultOption.textContent = '-- Sélectionner un poste --';

                posteSelect.appendChild(defaultOption);

                // Ajouter les postes filtrés
                postesFiltres.forEach(function(post) {

                    const option = document.createElement('option');

                    option.value = post.id;
                    option.textContent = post.libelle ?? post.nom;

                    posteSelect.appendChild(option);

                });

                // Activer le select
                posteSelect.disabled = false;

            });


            /* ======================================================
               POSTE -> APERCU
            ====================================================== */

            posteSelect.addEventListener(
                'change',
                function() {

                    mettreAJourApercu();

                }
            );


            directionSelect.addEventListener(
                'change',
                function() {

                    mettreAJourApercu();

                }
            );


            /* ======================================================
               APERCU NOUVELLE SITUATION
            ====================================================== */

            function mettreAJourApercu() {

                const directionText =
                    directionSelect.selectedOptions[0]
                    ?.textContent
                    ?.trim() || '-';


                const departementText =
                    departementSelect.selectedOptions[0]
                    ?.textContent
                    ?.trim() || '-';


                const posteText =
                    posteSelect.selectedOptions[0]
                    ?.textContent
                    ?.trim() || '-';


                document.getElementById(
                        'previewNewDirection'
                    ).textContent =
                    directionText;


                document.getElementById(
                        'previewNewDepartement'
                    ).textContent =
                    departementText;


                document.getElementById(
                        'previewNewPoste'
                    ).textContent =
                    posteText;

            }


            /* ======================================================
               RESET SELECT
            ====================================================== */

            function resetSelect(select, message) {

                select.innerHTML = '';

                const option =
                    document.createElement('option');

                option.value = '';

                option.textContent = message;

                option.selected = true;

                select.appendChild(option);

            }


            /* ======================================================
               HISTORIQUE
            ====================================================== */

            function afficherHistorique(historique) {

                const emptyHistory =
                    document.getElementById(
                        'emptyHistory'
                    );

                const historyContent =
                    document.getElementById(
                        'historyContent'
                    );


                if (
                    !Array.isArray(historique) ||
                    historique.length === 0
                ) {

                    emptyHistory.style.display =
                        'block';

                    historyContent.style.display =
                        'none';

                    historyContent.innerHTML =
                        '';

                    return;

                }


                emptyHistory.style.display =
                    'none';

                historyContent.style.display =
                    'block';


                historyContent.innerHTML =
                    historique
                    .map(function(item) {

                        const date =
                            valeur(
                                item.date_effet ||
                                item.date ||
                                item.created_at
                            );


                        const type =
                            valeur(
                                item.type_carriere ||
                                item.type ||
                                item.motif,
                                'Évolution'
                            );


                        const direction =
                            valeur(
                                item.direction
                            );


                        const departement =
                            valeur(
                                item.departement
                            );


                        const poste =
                            valeur(
                                item.poste
                            );


                        const commentaire =
                            valeur(
                                item.commentaire,
                                ''
                            );


                        return `

                                <div class="history-item">

                                    <div class="history-dot"></div>

                                    <div class="history-card">

                                        <div class="history-date">

                                            ${escapeHtml(date)}

                                        </div>

                                        <div class="history-title">

                                            ${escapeHtml(type)}

                                        </div>

                                        <div class="history-detail">

                                            ${direction !== '-' ?
                                                `<div>
                                                                                            <strong>Direction :</strong>
                                                                                            ${escapeHtml(direction)}
                                                                                        </div>` : ''
                                            }

                                            ${departement !== '-' ?
                                                `<div>
                                                                                            <strong>Département :</strong>
                                                                                            ${escapeHtml(departement)}
                                                                                        </div>` : ''
                                            }

                                            ${poste !== '-' ?
                                                `<div>
                                                                                            <strong>Poste :</strong>
                                                                                            ${escapeHtml(poste)}
                                                                                        </div>` : ''
                                            }

                                            ${commentaire ?
                                                `<div class="mt-2">
                                                                                            <strong>Commentaire :</strong>
                                                                                            ${escapeHtml(commentaire)}
                                                                                        </div>` : ''
                                            }

                                        </div>

                                    </div>

                                </div>

                            `;

                    })
                    .join('');

            }


            /* ======================================================
               VALIDATION FORMULAIRE
            ====================================================== */

            document.getElementById('careerForm')
                .addEventListener(
                    'submit',
                    function(event) {

                        const agentId =
                            formAgentId.value;

                        console.log("Agent ID:", agentId);


                        const type =
                            typeCarriere.value;


                        if (!agentId) {

                            event.preventDefault();

                            alert(
                                'Veuillez sélectionner un agent.'
                            );

                            return;

                        }


                        if (!type) {

                            event.preventDefault();

                            alert(
                                'Veuillez sélectionner une option de carrière.'
                            );

                            return;

                        }


                        if (!directionSelect.value) {

                            event.preventDefault();

                            alert(
                                'Veuillez sélectionner une direction.'
                            );

                            directionSelect.focus();

                            return;

                        }


                        if (!departementSelect.value) {

                            event.preventDefault();

                            alert(
                                'Veuillez sélectionner un département.'
                            );

                            departementSelect.focus();

                            return;

                        }


                        if (!posteSelect.value) {

                            event.preventDefault();

                            alert(
                                'Veuillez sélectionner un poste.'
                            );

                            posteSelect.focus();

                            return;

                        }


                        const button =
                            document.getElementById(
                                'btnSubmitCareer'
                            );


                        button.disabled = true;


                        button.innerHTML = `

                            <span
                                class="spinner-border spinner-border-sm me-1">
                            </span>

                            Enregistrement...

                        `;

                    }
                );


        });
    </script>
@endsection
