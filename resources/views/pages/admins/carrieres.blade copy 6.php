@extends('layouts.main')

@section('content')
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

        /* Carte de sélection Agent */
        .agent-selection-card {
            background: var(--yako-white);
            border: 1px solid var(--yako-border);
            border-radius: var(--yako-radius);
            padding: 24px;
            box-shadow: var(--yako-shadow);
            margin-bottom: 24px;
            position: relative;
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

        /* Header Agent Profil */
        .career-header {
            background: linear-gradient(135deg, var(--yako-green) 0%, var(--yako-green-dark) 100%);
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
            background: radial-gradient(circle, rgba(249, 178, 51, 0.15) 0%, rgba(255, 255, 255, 0) 70%);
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
            backdrop-filter: blur(8px);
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

        /* Éléments de Données / Grilles */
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

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            backdrop-filter: blur(4px);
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

        /* Formulaires */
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

        /* Modificateurs Carrière Card Options */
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
            transform: translateY(-2px);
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

        /* Change Preview Card */
        .change-preview {
            background: linear-gradient(135deg, #f8faf9 0%, #fffbf0 100%);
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

        /* Buttons */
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
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(249, 178, 51, 0.35);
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

        /* Timeline Historique */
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
            letter-spacing: 0.03em;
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

        /* Utilitaires */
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

        {{-- TITRE DE LA PAGE --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
            <div>
                <h1 class="page-header-title mb-1">
                    <i class="bx bx-briefcase me-2 text-warning"></i>Gestion de carrière
                </h1>
                <div class="career-subtitle">
                    Suivi et gestion des évolutions professionnelles de vos collaborateurs
                </div>
            </div>

            <div>
                <a href="{{ url()->previous() }}"
                    class="rh-btn-outline text-decoration-none d-inline-flex align-items-center">
                    <i class="bx bx-arrow-back me-1.5"></i> Retour
                </a>
            </div>
        </div>


        {{-- SELECTION AGENT --}}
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
                        @foreach ($agents ?? [] as $agent)
                            <option value="{{ $agent->id }}">
                                {{ $agent->matricule }} - {{ $agent->nom }} {{ $agent->prenom }}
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


        {{-- PLACEHOLDER SANS AGENT --}}
        <div id="noAgentSelected" class="no-agent">
            <i class="bx bx-user-search"></i>
            <div class="fw-bold text-dark fs-6 mb-1">Aucun agent sélectionné</div>
            <small class="text-muted">Veuillez choisir un collaborateur dans le menu ci-dessus pour afficher ses
                informations.</small>
        </div>


        {{-- SECTION INFORMATIONS AGENT --}}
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

                {{-- COLONNE GAUCHE : DÉTAILS --}}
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
                                        <div class="current-label">Supérieur hiérarchique</div>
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

                    {{-- INFORMATIONS PERSONNELLES --}}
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
                                        <div class="current-label">Lieu de naissance</div>
                                        <div id="infoLieuNaissance" class="current-value">-</div>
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
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Statut administratif</div>
                                        <div id="infoStatut" class="current-value">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- COORDONNEES --}}
                    <div class="rh-card">
                        <div class="rh-card-header">
                            <h5 class="rh-card-title"><i class="bx bx-phone"></i> Coordonnées</h5>
                        </div>
                        <div class="rh-card-body">
                            <div class="row g-2.5">
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Téléphone Pro</div>
                                        <div id="infoTelephonePro" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Téléphone Perso</div>
                                        <div id="infoTelephonePerso" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Email Pro</div>
                                        <div id="infoEmailPro" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Email Perso</div>
                                        <div id="infoEmailPerso" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">WhatsApp</div>
                                        <div id="infoWhatsapp" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Ville / Commune</div>
                                        <div id="infoVille" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="current-item">
                                        <div class="current-label">Adresse</div>
                                        <div id="infoAdresse" class="current-value">-</div>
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
                                        <div class="current-label">Type de contrat</div>
                                        <div id="infoTypeContrat" class="current-value">-</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="current-item">
                                        <div class="current-label">Statut Contrat</div>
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


                {{-- COLONNE DROITE : ACTIONS & HISTORIQUE --}}
                <div class="col-xl-8">

                    {{-- FORMULAIRE ET OPTIONS --}}
                    <div class="rh-card">
                        <div class="rh-card-header">
                            <div>
                                <h5 class="rh-card-title"><i class="bx bx-trending-up"></i> Options de carrière</h5>
                                <small class="text-muted">Sélectionnez le type d'évolution à appliquer à l'agent.</small>
                            </div>
                        </div>

                        <div class="rh-card-body">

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
                                        <div class="career-option-description">Changement de direction ou de département.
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
                                        <div class="career-option-description">Modification des responsabilités ou du rôle.
                                        </div>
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
                                        <div class="career-option-title">Changement de type de contrat</div>
                                        <div class="career-option-description">Modification du type ou des dates du contrat
                                            de l'agent.</div>
                                    </div>
                                </div>
                            </div>


                            {{-- FORMULAIRE D'EVOLUTION{{ route('agents.carriere.update') }} --}}
                            <form action="{{ route('admins.carrieres.update') }}" method="POST" id="careerForm"
                                class="mt-4">
                                @csrf
                                <input type="hidden" name="agent_id" id="form_agent_id">
                                <input type="hidden" name="type_carriere" id="type_carriere">

                                <div id="careerFormFields" style="display:none;">

                                    <div class="section-label">Nouvelle situation</div>

                                    <div class="row g-3">

                                        <div class="col-md-6 career-field-group" data-group="statut">
                                            <label for="statut" class="form-label">Statut <span
                                                    class="required">*</span></label>
                                            <select name="statut" id="statut" class="form-select">
                                                <option value="">-- Sélectionner --</option>
                                                @foreach ($statuts as $statut)
                                                    <option value="{{ $statut['id'] }}">{{ $statut['libelle'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6 career-field-group" data-group="role">
                                            <label for="role" class="form-label">Habilitation du compte <span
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

                                        <div class="col-md-6 career-field-group" data-group="departement">
                                            <label for="departement_id" class="form-label">Département <span
                                                    class="required">*</span></label>
                                            <select name="departement_id" id="departement_id" class="form-select"
                                                disabled>
                                                <option value="">-- Sélectionner d'abord la direction --</option>
                                                @foreach ($departements ?? [] as $departement)
                                                    <option value="{{ $departement->id }}"
                                                        data-direction="{{ $departement->direction_id }}">
                                                        {{ $departement->libelle ?? $departement->nom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div id="departementPrefilled" class="prefilled-info">
                                                <i class="bx bx-check-circle me-1"></i> Département actuel de l'agent
                                            </div>
                                        </div>

                                        <input type="hidden" name="service_id" id="service_id">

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

                                        {{-- CHANGEMENT DE TYPE DE CONTRAT --}}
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
                                            <label for="nouvelle_date_debut_contrat" class="form-label">Date de début du
                                                contrat <span class="required">*</span></label>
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
                                                <option value="autre">Autre</option>
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <label for="commentaire" class="form-label">Commentaire</label>
                                            <textarea name="commentaire" id="commentaire" class="form-control" rows="3"
                                                placeholder="Observation ou précision concernant cette évolution..."></textarea>
                                        </div>

                                    </div>


                                    {{-- APERCU DE L'EVOLUTION (uniquement pertinent pour les motifs qui changent poste/direction/département) --}}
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
                                <small class="text-muted">Parcours et changements enregistrés pour l'agent.</small>
                            </div>
                        </div>

                        <div class="rh-card-body">
                            <div id="emptyHistory" class="no-agent">
                                <i class="bx bx-history"></i>
                                <div class="fw-bold text-dark fs-6">Aucun historique à afficher</div>
                                <small class="text-muted">Sélectionnez un agent pour voir la chronologie de ses
                                    évolutions.</small>
                            </div>

                            <div id="historyContent" class="history-wrapper" style="display:none;"></div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* ======================================================
               DONNEES & LOGIQUE JAVASCRIPT
            ====================================================== */

            const postesData = @json($postes ?? []);

            const agentSelect = document.getElementById('agent_id');
            const agentInformation = document.getElementById('agentInformation');
            const agentLoading = document.getElementById('agentLoading');
            const noAgentSelected = document.getElementById('noAgentSelected');
            const careerFormFields = document.getElementById('careerFormFields');
            const formAgentId = document.getElementById('form_agent_id');
            const typeCarriere = document.getElementById('type_carriere');
            const directionSelect = document.getElementById('direction_id');
            const departementSelect = document.getElementById('departement_id');
            const posteSelect = document.getElementById('poste_id');
            const serviceSelect = document.getElementById('service_id');
            const directionPrefilled = document.getElementById('directionPrefilled');
            const departementPrefilled = document.getElementById('departementPrefilled');
            const postePrefilled = document.getElementById('postePrefilled');

            /* ------------------------------------------------------
               Champs affichés / requis selon le motif sélectionné
            ------------------------------------------------------ */
            const fieldGroupsByType = {
                promotion: ['poste'],
                mutation: ['direction', 'departement', 'poste'],
                changement_poste: ['poste'],
                changement_role: ['role'],
                changement_statut: ['statut'],
                reorganisation: ['direction', 'departement', 'poste'],
                changement_type_contrat: ['contrat'],
            };

            // Motifs pour lesquels l'aperçu poste/direction/département a du sens
            const apercuVisibleTypes = ['promotion', 'mutation', 'changement_poste', 'reorganisation'];

            function toggleFieldGroups(type) {
                const groupesActifs = fieldGroupsByType[type] || [];

                document.querySelectorAll('.career-field-group').forEach(function(group) {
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

                const apercuSection = document.getElementById('apercuSection');
                if (apercuSection) {
                    apercuSection.style.display = apercuVisibleTypes.includes(type) ? '' : 'none';
                }
            }

            function valeur(value, fallback = '-') {
                if (value === null || value === undefined || value === '') {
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

            agentSelect.addEventListener('change', function() {
                const agentId = this.value;

                // On repart d'une sélection de motif vierge à chaque nouvel agent
                document.querySelectorAll('.career-option').forEach(function(item) {
                    item.classList.remove('active');
                });
                typeCarriere.value = '';
                careerFormFields.style.display = 'none';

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

                const url = "{{ route('admins.carrieres.agent.info', ':id') }}".replace(':id',
                    encodeURIComponent(agentId));

                fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(function(response) {
                        if (!response.ok) {
                            throw new Error('Erreur HTTP ' + response.status);
                        }
                        return response.json();
                    })
                    .then(function(data) {
                        afficherAgent(data);
                        formAgentId.value = data.agent.id;
                        preRemplirAffectation(data.affectation || {});

                        agentInformation.style.display = 'block';
                        noAgentSelected.style.display = 'none';
                    })
                    .catch(function(error) {
                        console.error('Erreur chargement agent :', error);
                        agentInformation.style.display = 'none';
                        noAgentSelected.style.display = 'block';
                        alert("Impossible de récupérer les informations de l'agent.");
                    })
                    .finally(function() {
                        agentLoading.style.display = 'none';
                    });
            });

            function preRemplirAffectation(affectation) {
                const directionId = affectation.direction_id || '';
                const departementId = affectation.departement_id || '';
                const posteId = affectation.poste_id || '';
                const serviceId = affectation.service_id || '';

                if (serviceSelect) {
                    serviceSelect.value = serviceId;
                }

                if (directionId) {
                    directionSelect.value = String(directionId);
                    directionSelect.classList.add('prefilled');
                    if (directionPrefilled) {
                        directionPrefilled.style.display = 'block';
                    }
                }

                chargerDepartements(directionId, departementId, posteId);
            }

            function chargerDepartements(directionId, departementId = null, posteId = null) {
                departementSelect.innerHTML = '';

                if (!directionId) {
                    departementSelect.disabled = true;
                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = "-- Sélectionner d'abord la direction --";
                    departementSelect.appendChild(option);
                    return;
                }

                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.textContent = '-- Sélectionner un département --';
                departementSelect.appendChild(defaultOption);

                let count = 0;
                const departementsData = @json($departements ?? []);

                departementsData.forEach(function(departement) {
                    if (String(departement.direction_id) !== String(directionId)) {
                        return;
                    }

                    const option = document.createElement('option');
                    option.value = departement.id;
                    option.textContent = departement.libelle ?? departement.nom;
                    option.dataset.direction = departement.direction_id;

                    departementSelect.appendChild(option);
                    count++;
                });

                if (count === 0) {
                    departementSelect.disabled = true;
                    resetSelect(departementSelect, '-- Aucun département disponible --');
                    return;
                }

                departementSelect.disabled = false;

                if (departementId) {
                    const optionDepartement = Array.from(departementSelect.options).find(function(option) {
                        return String(option.value) === String(departementId);
                    });

                    if (optionDepartement) {
                        departementSelect.value = String(departementId);
                        departementSelect.classList.add('prefilled');
                        if (departementPrefilled) {
                            departementPrefilled.style.display = 'block';
                        }
                        chargerPostes(departementId, posteId);
                    }
                }
                mettreAJourApercu();
            }

            function chargerPostes(departementId, posteId = null) {
                posteSelect.innerHTML = '';

                if (!departementId) {
                    posteSelect.disabled = true;
                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = '-- Sélectionner d’abord le département --';
                    posteSelect.appendChild(option);
                    return;
                }

                const postesFiltres = postesData.filter(function(post) {
                    return String(post.departement_id) === String(departementId);
                });

                if (postesFiltres.length === 0) {
                    posteSelect.disabled = true;
                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = '-- Aucun poste disponible --';
                    posteSelect.appendChild(option);
                    return;
                }

                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.textContent = '-- Sélectionner un poste --';
                posteSelect.appendChild(defaultOption);

                postesFiltres.forEach(function(post) {
                    const option = document.createElement('option');
                    option.value = post.id;
                    option.textContent = post.libelle ?? post.nom;
                    posteSelect.appendChild(option);
                });

                posteSelect.disabled = false;

                if (posteId) {
                    const optionPoste = Array.from(posteSelect.options).find(function(option) {
                        return String(option.value) === String(posteId);
                    });

                    if (optionPoste) {
                        posteSelect.value = String(posteId);
                        posteSelect.classList.add('prefilled');
                        if (postePrefilled) {
                            postePrefilled.style.display = 'block';
                        }
                    }
                }
                mettreAJourApercu();
            }

            directionSelect.addEventListener('change', function() {
                const directionId = this.value;
                directionSelect.classList.remove('prefilled');
                if (directionPrefilled) {
                    directionPrefilled.style.display = 'none';
                }

                departementSelect.classList.remove('prefilled');
                posteSelect.classList.remove('prefilled');
                if (departementPrefilled) {
                    departementPrefilled.style.display = 'none';
                }
                if (postePrefilled) {
                    postePrefilled.style.display = 'none';
                }

                posteSelect.innerHTML = '';
                posteSelect.disabled = true;
                resetSelect(posteSelect, '-- Sélectionner d’abord le département --');

                if (!directionId) {
                    departementSelect.disabled = true;
                    resetSelect(departementSelect, '-- Sélectionner d’abord la direction --');
                    mettreAJourApercu();
                    return;
                }
                chargerDepartements(directionId);
            });

            departementSelect.addEventListener('change', function() {
                const departementId = this.value;
                departementSelect.classList.remove('prefilled');
                if (departementPrefilled) {
                    departementPrefilled.style.display = 'none';
                }

                posteSelect.classList.remove('prefilled');
                if (postePrefilled) {
                    postePrefilled.style.display = 'none';
                }

                chargerPostes(departementId);
            });

            posteSelect.addEventListener('change', function() {
                posteSelect.classList.remove('prefilled');
                if (postePrefilled) {
                    postePrefilled.style.display = 'none';
                }
                mettreAJourApercu();
            });

            function afficherAgent(data) {
                const agent = data.agent || {};
                const contact = data.contact || {};
                const affectation = data.affectation || {};
                const contrat = data.contrat || {};

                const nom = valeur(agent.nom, '');
                const prenom = valeur(agent.prenom, '');
                const nomComplet = `${nom} ${prenom}`.trim() || 'Agent';

                document.getElementById('agentName').textContent = nomComplet;
                document.getElementById('agentMatricule').textContent = 'Matricule : ' + valeur(agent.matricule);
                document.getElementById('agentCurrentPosition').querySelector('span').textContent = valeur(
                    affectation.poste, 'Poste non renseigné');

                document.getElementById('currentDirection').textContent = valeur(affectation.direction,
                    'Non renseignée');
                document.getElementById('currentDepartement').textContent = valeur(affectation.departement,
                    'Non renseigné');
                document.getElementById('currentService').textContent = valeur(affectation.service,
                'Non renseigné');
                document.getElementById('currentPoste').textContent = valeur(affectation.poste, 'Non renseigné');
                document.getElementById('currentSuperieur').textContent = valeur(affectation.superieur,
                    'Non renseigné');
                document.getElementById('currentDateAffectation').textContent = valeur(affectation.date_affectation,
                    'Non renseignée');
                document.getElementById('currentAnciennete').textContent = valeur(affectation.anciennete,
                    'Non renseignée');

                document.getElementById('infoMatricule').textContent = valeur(agent.matricule);
                document.getElementById('infoIdentifiant').textContent = valeur(agent.identifiant || agent
                    .identifiant_agent || agent.id);
                document.getElementById('infoSexe').textContent = valeur(agent.sexe);
                document.getElementById('infoNom').textContent = valeur(agent.nom);
                document.getElementById('infoPrenom').textContent = valeur(agent.prenom);
                document.getElementById('infoDateNaissance').textContent = valeur(agent.date_naissance);
                document.getElementById('infoLieuNaissance').textContent = valeur(agent.lieu_naissance);
                document.getElementById('infoNationalite').textContent = valeur(agent.nationalite);
                document.getElementById('infoSituationFamiliale').textContent = valeur(agent.situation_familiale);
                document.getElementById('infoStatut').textContent = valeur(agent.statut);

                document.getElementById('infoTelephonePro').textContent = valeur(contact.telephone_pro || agent
                    .telephone_pro);
                document.getElementById('infoTelephonePerso').textContent = valeur(contact.telephone_perso || agent
                    .telephone_perso);
                document.getElementById('infoEmailPro').textContent = valeur(contact.email_pro || agent.email_pro ||
                    agent.email);
                document.getElementById('infoEmailPerso').textContent = valeur(contact.email_perso || agent
                    .email_perso);
                document.getElementById('infoWhatsapp').textContent = valeur(contact.whatsapp || agent.whatsapp);
                document.getElementById('infoVille').textContent = valeur(contact.ville || agent.ville);
                document.getElementById('infoAdresse').textContent = valeur(contact.adresse || agent.adresse);

                document.getElementById('infoTypeContrat').textContent = valeur(contrat.type || contrat
                    .type_contrat || agent.type_contrat);
                document.getElementById('infoDateContrat').textContent = valeur(contrat.date_debut || contrat
                    .date_debut_contrat);
                document.getElementById('infoFinContrat').textContent = valeur(contrat.date_fin || contrat
                    .date_fin_contrat);
                document.getElementById('infoStatutContrat').textContent = valeur(contrat.statut || contrat
                    .statut_contrat);

                afficherStatut(agent.statut || agent.statut_libelle || 'Non renseigné');
                afficherPhoto(agent, nomComplet);

                document.getElementById('previewOldPoste').textContent = valeur(affectation.poste,
                    'Poste non renseigné');
                document.getElementById('previewOldDirection').textContent = valeur(affectation.direction,
                    'Direction non renseignée');
                document.getElementById('previewOldDepartement').textContent = valeur(affectation.departement,
                    'Département non renseigné');

                afficherHistorique(data.historique || data.history || []);
            }

            function afficherStatut(statut) {
                const badge = document.getElementById('agentStatusBadge');
                const texte = valeur(statut, 'Non renseigné');
                const statutLower = String(texte).toLowerCase();

                badge.className = 'status-badge status-neutral';
                let icon = 'bx bx-user';

                if (statutLower.includes('actif') && !statutLower.includes('inactif')) {
                    badge.className = 'status-badge status-active';
                    icon = 'bx bx-check-circle';
                } else if (statutLower.includes('inactif')) {
                    badge.className = 'status-badge status-inactive';
                    icon = 'bx bx-x-circle';
                } else if (statutLower.includes('suspend')) {
                    badge.className = 'status-badge status-warning';
                    icon = 'bx bx-error';
                }

                badge.innerHTML = `<i class="${icon}"></i> <span>${escapeHtml(texte)}</span>`;
            }

            function afficherPhoto(agent, nomComplet) {
                const avatarContainer = document.getElementById('agentAvatarContainer');
                const matricule = valeur(agent.matricule, '');
                const initiales = (valeur(agent.nom, '').substring(0, 1) + valeur(agent.prenom, '').substring(0, 1))
                    .toUpperCase();

                if (!matricule) {
                    avatarContainer.innerHTML =
                        `<div class="career-agent-placeholder d-flex align-items-center justify-content-center">${escapeHtml(initiales || '?')}</div>`;
                    return;
                }

                const photoUrl = `/assets/images/agents/IMG_${encodeURIComponent(matricule)}.JPG`;

                avatarContainer.innerHTML = `
            <img src="${photoUrl}" class="career-agent-photo" alt="Photo de ${escapeHtml(nomComplet)}" onerror="this.onerror=null; afficherPlaceholderPhoto(this, '${escapeHtml(initiales || '?')}');">
        `;
            }

            window.afficherPlaceholderPhoto = function(image, initiales) {
                const parent = image.parentElement;
                parent.innerHTML =
                    `<div class="career-agent-placeholder d-flex align-items-center justify-content-center">${initiales || '?'}</div>`;
            };

            document.querySelectorAll('.career-option').forEach(function(option) {
                option.addEventListener('click', function() {
                    document.querySelectorAll('.career-option').forEach(function(item) {
                        item.classList.remove('active');
                    });
                    this.classList.add('active');

                    const type = this.dataset.career;
                    typeCarriere.value = type;
                    careerFormFields.style.display = 'block';

                    toggleFieldGroups(type);

                    const motif = document.getElementById('motif');
                    if (motif) {
                        const optionMotif = motif.querySelector(`option[value="${type}"]`);
                        if (optionMotif) {
                            motif.value = type;
                        }
                    }

                    careerFormFields.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            });

            function mettreAJourApercu() {
                const directionText = directionSelect.selectedOptions[0]?.textContent?.trim() || '-';
                const departementText = departementSelect.selectedOptions[0]?.textContent?.trim() || '-';
                const posteText = posteSelect.selectedOptions[0]?.textContent?.trim() || '-';

                document.getElementById('previewNewDirection').textContent = directionText;
                document.getElementById('previewNewDepartement').textContent = departementText;
                document.getElementById('previewNewPoste').textContent = posteText;
            }

            function resetAffectationForm() {
                directionSelect.value = '';
                directionSelect.classList.remove('prefilled');

                departementSelect.disabled = true;
                resetSelect(departementSelect, '-- Sélectionner d’abord la direction --');

                posteSelect.disabled = true;
                resetSelect(posteSelect, '-- Sélectionner d’abord le département --');

                if (directionPrefilled) {
                    directionPrefilled.style.display = 'none';
                }
                if (departementPrefilled) {
                    departementPrefilled.style.display = 'none';
                }
                if (postePrefilled) {
                    postePrefilled.style.display = 'none';
                }

                mettreAJourApercu();
            }

            function resetSelect(select, message) {
                select.innerHTML = '';
                const option = document.createElement('option');
                option.value = '';
                option.textContent = message;
                option.selected = true;
                select.appendChild(option);
            }

            function afficherHistorique2(historique) {
                const emptyHistory = document.getElementById('emptyHistory');
                const historyContent = document.getElementById('historyContent');

                if (!Array.isArray(historique) || historique.length === 0) {
                    emptyHistory.style.display = 'block';
                    historyContent.style.display = 'none';
                    historyContent.innerHTML = '';
                    return;
                }

                emptyHistory.style.display = 'none';
                historyContent.style.display = 'block';

                historyContent.innerHTML = historique.map(function(item) {
                    const date = valeur(item.date_effet || item.date || item.created_at);
                    const type = valeur(item.type_carriere || item.type || item.motif, 'Évolution');
                    const direction = valeur(item.direction);
                    const departement = valeur(item.departement);
                    const poste = valeur(item.poste);
                    const commentaire = valeur(item.commentaire, '');

                    return `
                <div class="history-item">
                    <div class="history-dot"></div>
                    <div class="history-card">
                        <div class="history-date">${escapeHtml(date)}</div>
                        <div class="history-title">${escapeHtml(type)}</div>
                        <div class="history-detail">
                            ${direction !== '-' ? `<div><strong>Direction :</strong> ${escapeHtml(direction)}</div>` : ''}
                            ${departement !== '-' ? `<div><strong>Département :</strong> ${escapeHtml(departement)}</div>` : ''}
                            ${poste !== '-' ? `<div><strong>Poste :</strong> ${escapeHtml(poste)}</div>` : ''}
                            ${commentaire ? `<div class="mt-2 text-dark"><strong>Observation :</strong> ${escapeHtml(commentaire)}</div>` : ''}
                        </div>
                    </div>
                </div>
            `;
                }).join('');
            }

            function afficherHistorique(historique) {
                console.log('📜 Historique reçu :', historique); // ← debug

                const emptyHistory = document.getElementById('emptyHistory');
                const historyContent = document.getElementById('historyContent');

                // Sécurité : s'assurer que historique est bien un tableau
                if (!Array.isArray(historique)) {
                    historique = [];
                }

                // Cas vide
                if (historique.length === 0) {
                    emptyHistory.style.display = 'block';
                    historyContent.style.display = 'none';
                    historyContent.innerHTML = '';
                    return;
                }

                // Cas avec données
                emptyHistory.style.display = 'none';
                historyContent.style.display = 'block';

                historyContent.innerHTML = historique.map(function(item) {
                    const date = item.date_effet || item.created_at || '-';
                    const type = item.type_carriere || item.motif || 'Évolution';
                    const direction = item.direction;
                    const departement = item.departement;
                    const poste = item.poste;
                    const statut = item.statut;
                    const commentaire = item.commentaire || '';

                    return `
            <div class="history-item">
                <div class="history-dot"></div>
                <div class="history-card">
                    <div class="history-date">
                        <i class="bx bx-calendar"></i> ${escapeHtml(date)}
                    </div>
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

            document.getElementById('careerForm').addEventListener('submit', function(event) {
                const agentId = formAgentId.value;
                const type = typeCarriere.value;

                if (!agentId) {
                    event.preventDefault();
                    alert('Veuillez sélectionner un agent.');
                    return;
                }

                if (!type) {
                    event.preventDefault();
                    alert('Veuillez sélectionner une option de carrière.');
                    return;
                }

                const groupesActifs = fieldGroupsByType[type] || [];

                if (groupesActifs.includes('direction') && !directionSelect.value) {
                    event.preventDefault();
                    alert('Veuillez sélectionner une direction.');
                    directionSelect.focus();
                    return;
                }

                if (groupesActifs.includes('departement') && !departementSelect.value) {
                    event.preventDefault();
                    alert('Veuillez sélectionner un département.');
                    departementSelect.focus();
                    return;
                }

                if (groupesActifs.includes('poste') && !posteSelect.value) {
                    event.preventDefault();
                    alert('Veuillez sélectionner un poste.');
                    posteSelect.focus();
                    return;
                }

                if (groupesActifs.includes('role') && !document.getElementById('role').value) {
                    event.preventDefault();
                    alert('Veuillez sélectionner une habilitation.');
                    document.getElementById('role').focus();
                    return;
                }

                if (groupesActifs.includes('statut') && !document.getElementById('statut').value) {
                    event.preventDefault();
                    alert('Veuillez sélectionner un statut.');
                    document.getElementById('statut').focus();
                    return;
                }

                if (groupesActifs.includes('contrat')) {
                    const typeContrat = document.getElementById('nouveau_type_contrat');
                    const dateDebutContrat = document.getElementById('nouvelle_date_debut_contrat');

                    if (!typeContrat.value) {
                        event.preventDefault();
                        alert('Veuillez sélectionner le nouveau type de contrat.');
                        typeContrat.focus();
                        return;
                    }

                    if (!dateDebutContrat.value) {
                        event.preventDefault();
                        alert('Veuillez indiquer la date de début du nouveau contrat.');
                        dateDebutContrat.focus();
                        return;
                    }
                }

                const button = document.getElementById('btnSubmitCareer');
                button.disabled = true;
                button.innerHTML =
                    `<span class="spinner-border spinner-border-sm me-1"></span> Enregistrement...`;

            });

            // alert('Soumission du formulaire en cours. Veuillez patienter...');
        });
    </script>
@endsection
