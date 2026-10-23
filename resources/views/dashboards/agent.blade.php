@extends('layouts.main')

@section('content')
    <style>
        :root {
            --yako-green: #033f1f;
            --yako-dark: #012411;
            --yako-gold: #F9B233;
            --yako-light: #f5f8f6;
        }

        .agent-dashboard {
            background: #f5f7f6;
        }

        .welcome-card {
            background: linear-gradient(135deg, #033f1f 0%, #012411 100%);
            border: none;
            overflow: hidden;
            position: relative;
        }

        .welcome-card::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 35px solid rgba(249, 178, 51, 0.08);
            border-radius: 50%;
            right: -80px;
            top: -100px;
        }

        .welcome-card::before {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border: 25px solid rgba(255, 255, 255, 0.04);
            border-radius: 50%;
            right: 100px;
            bottom: -120px;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .welcome-title {
            color: #fff;
            font-weight: 700;
        }

        .welcome-subtitle {
            color: rgba(255, 255, 255, 0.75);
        }

        .agent-avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            border: 3px solid rgba(249, 178, 51, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 28px;
            font-weight: 700;
        }

        .agent-matricule {
            color: var(--yako-gold);
            font-weight: 600;
        }

        .kpi-card {
            border: none;
            transition: all .25s ease;
        }

        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .kpi-icon {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .icon-green {
            background: rgba(3, 63, 31, .10);
            color: var(--yako-green);
        }

        .icon-gold {
            background: rgba(249, 178, 51, .15);
            color: #c88700;
        }

        .icon-blue {
            background: rgba(13, 110, 253, .10);
            color: #0d6efd;
        }

        .icon-red {
            background: rgba(220, 53, 69, .10);
            color: #dc3545;
        }

        .section-title {
            color: var(--yako-dark);
            font-weight: 700;
        }

        .quick-action {
            border: 1px solid #e9ecef;
            border-radius: 12px;
            padding: 15px;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: .2s ease;
            background: #fff;
        }

        .quick-action:hover {
            border-color: var(--yako-gold);
            transform: translateY(-2px);
            box-shadow: 0 5px 18px rgba(0, 0, 0, .06);
        }

        .quick-action-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(3, 63, 31, .08);
            color: var(--yako-green);
            font-size: 21px;
            margin-right: 12px;
        }

        .status-badge {
            border-radius: 30px;
            padding: 6px 11px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-soumise {
            background: #fff3cd;
            color: #856404;
        }

        .status-traitement {
            background: #cff4fc;
            color: #055160;
        }

        .status-validee {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-rejetee {
            background: #f8d7da;
            color: #842029;
        }

        .status-info {
            background: #e2e3e5;
            color: #41464b;
        }

        .info-label {
            font-size: 12px;
            color: #8a8f98;
            margin-bottom: 3px;
        }

        .info-value {
            font-weight: 600;
            color: #343a40;
        }

        .leave-progress {
            height: 10px;
            border-radius: 20px;
            background: #edf1ee;
        }

        .leave-progress .progress-bar {
            background: linear-gradient(90deg, #033f1f, #F9B233);
            border-radius: 20px;
        }

        .notification-item {
            padding: 13px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(3, 63, 31, .08);
            color: var(--yako-green);
            flex-shrink: 0;
        }

        .empty-state {
            padding: 35px 15px;
            text-align: center;
            color: #8b939b;
        }

        .empty-state i {
            font-size: 40px;
            margin-bottom: 10px;
            display: block;
        }

        .btn-yako {
            background: var(--yako-green);
            color: #fff;
            border: none;
        }

        .btn-yako:hover {
            background: var(--yako-dark);
            color: #fff;
        }

        .doc-badge {
            font-size: 10px;
            padding: 3px 8px;
            border-radius: 6px;
        }

        .doc-signe {
            background: #d1e7dd;
            color: #0f5132;
        }

        .doc-attente {
            background: #fff3cd;
            color: #856404;
        }

        .doc-defaut {
            background: #e2e3e5;
            color: #41464b;
        }
    </style>

    @php
        // ============================================================
        // Sécurisation des accès
        // ============================================================
        $agent = $infosAgent['agent'] ?? [];
        $affectation = $infosAgent['affectation'] ?? null;
        $contact = $infosAgent['contact'] ?? null;
        $contrat = $infosAgent['contrat'] ?? null;
        $habilitation = $infosAgent['habilitation'] ?? null;
        $anciennete = $infosAgent['anciennete'] ?? null;

        $documents = $infosAgent['documents'] ?? [];
        $demandes = $infosAgent['demandes'] ?? [];
        $conges = $infosAgent['conges'] ?? [];
        $stats = $infosAgent['statistiques'] ?? [
            'documents' => ['total' => 0],
            'demandes' => ['total' => 0, 'en_attente' => 0, 'validees' => 0, 'refusees' => 0],
            'conges' => ['total' => 0, 'en_attente' => 0, 'valides' => 0, 'jours_pris' => 0, 'jours_acquis' => 30],
        ];

        // Congés : calculs
        $joursAcquis = $stats['conges']['jours_acquis'] ?? 30;
        $joursPris = $stats['conges']['jours_pris'] ?? 0;
        $joursDispos = max(0, $joursAcquis - $joursPris);
        $pourcentage = $joursAcquis > 0 ? min(100, round(($joursPris / $joursAcquis) * 100)) : 0;

        // ============================================================
        // Helpers statuts — TOUS les cas (congés, demandes RH, contrats)
        // ============================================================
        $statutClass = function ($statut) {
            return match ($statut) {
                // Congés
                'EN_ATTENTE_N1', 'VALIDEE_N1' => 'status-traitement',
                'VALIDEE_RH' => 'status-validee',
                'REJETEE_N1', 'REJETEE_RH' => 'status-rejetee',
                'ANNULEE' => 'status-info',
                // Demandes RH
                'valide', 'validee', 'approuve' => 'status-validee',
                'refuse', 'rejetee', 'rejete' => 'status-rejetee',
                'en_cours', 'a_traiter' => 'status-traitement',
                'infos_demandees' => 'status-info',
                'cloturee' => 'status-info',
                // Contrats
                'actif', 'active' => 'status-validee',
                'termine', 'expire' => 'status-info',
                'suspendu' => 'status-traitement',

                default => 'status-soumise',
            };
        };

        $statutLabel = function ($statut) {
            return match ($statut) {
                // Congés
                'EN_ATTENTE_N1' => 'En attente N+1',
                'VALIDEE_N1' => 'Validée N+1',
                'VALIDEE_RH' => 'Validée RH',
                'REJETEE_N1' => 'Rejetée N+1',
                'REJETEE_RH' => 'Rejetée RH',
                'ANNULEE' => 'Annulée',
                // Demandes RH
                'valide', 'validee', 'approuve' => 'Validée',
                'refuse', 'rejetee', 'rejete' => 'Rejetée',
                'en_cours' => 'En cours',
                'a_traiter' => 'À traiter',
                'infos_demandees' => 'Infos demandées',
                'cloturee' => 'Clôturée',
                // Contrats
                'actif', 'active' => 'Actif',
                'termine', 'expire' => 'Terminé',
                'suspendu' => 'Suspendu',

                default => 'Soumis',
            };
        };
    @endphp


    <div class="page-content agent-dashboard">

        {{-- ============================================================
            BIENVENUE AGENT
        ============================================================ --}}
        <div class="card radius-10 welcome-card mb-4">
            <div class="card-body p-4">
                <div class="welcome-content">
                    <div class="row align-items-center">

                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="agent-avatar me-3">
                                    {{ strtoupper(substr($agent['nom'] ?? 'A', 0, 1)) }}
                                </div>
                                <div>
                                    <h3 class="welcome-title mb-1">
                                        Bonjour {{ $agent['prenom'] ?? 'Agent' }} 👋
                                    </h3>
                                    <p class="welcome-subtitle mb-2">
                                        Bienvenue dans votre espace personnel RH.
                                    </p>
                                    <span class="agent-matricule">
                                        <i class='bx bx-id-card me-1'></i>
                                        Matricule : {{ $agent['matricule'] ?? 'Non renseigné' }}
                                    </span>
                                    @if ($affectation && !empty($affectation['poste']))
                                        <span class="agent-matricule ms-3">
                                            <i class='bx bx-briefcase me-1'></i>
                                            {{ $affectation['poste'] }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="text-white opacity-75 small">
                                Nous vous souhaitons une excellente journée.
                            </div>
                            @if ($anciennete)
                                <div class="text-white opacity-75 small mt-1">
                                    <i class='bx bx-time-five me-1'></i>
                                    Ancienneté : {{ is_array($anciennete) ? $anciennete['libelle'] ?? '' : $anciennete }}
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>


        {{-- ============================================================
            INDICATEURS (KPI)
        ============================================================ --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 mb-4">

            {{-- Demandes en cours --}}
            <div class="col">
                <div class="card radius-10 kpi-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-1 text-secondary">Mes demandes en cours</p>
                                <h4 class="my-1">{{ $stats['demandes']['en_attente'] ?? 0 }}</h4>
                                <p class="mb-0 font-13 text-muted">Demande(s) en traitement</p>
                            </div>
                            <div class="kpi-icon icon-gold ms-auto">
                                <i class='bx bx-loader-circle'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Demandes validées --}}
            <div class="col">
                <div class="card radius-10 kpi-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-1 text-secondary">Demandes validées</p>
                                <h4 class="my-1">{{ $stats['demandes']['validees'] ?? 0 }}</h4>
                                <p class="mb-0 font-13 text-muted">Demande(s) approuvée(s)</p>
                            </div>
                            <div class="kpi-icon icon-green ms-auto">
                                <i class='bx bx-check-circle'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Documents --}}
            <div class="col">
                <div class="card radius-10 kpi-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-1 text-secondary">Mes documents</p>
                                <h4 class="my-1">{{ $stats['documents']['total'] ?? 0 }}</h4>
                                <p class="mb-0 font-13 text-muted">Documents disponibles</p>
                            </div>
                            <div class="kpi-icon icon-blue ms-auto">
                                <i class='bx bx-folder-open'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Congés disponibles --}}
            <div class="col">
                <div class="card radius-10 kpi-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-1 text-secondary">Congés disponibles</p>
                                <h4 class="my-1">{{ $joursDispos }}</h4>
                                <p class="mb-0 font-13 text-muted">Jour(s) restant(s)</p>
                            </div>
                            <div class="kpi-icon icon-red ms-auto">
                                <i class='bx bx-calendar-check'></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        {{-- ============================================================
            ACTIONS RAPIDES
        ============================================================ --}}
        <div class="card radius-10 mb-4">
            <div class="card-header bg-transparent">
                <h6 class="section-title mb-0">
                    <i class='bx bx-bolt-circle me-1'></i> Actions rapides
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">

                    <div class="col-12 col-md-6 col-xl-3">
                        <a href="{{ route('conges.create') }}" class="quick-action">
                            <div class="quick-action-icon"><i class='bx bx-calendar-plus'></i></div>
                            <div>
                                <strong class="d-block text-dark">Demander un congé</strong>
                                <small class="text-muted">Soumettre une demande</small>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-xl-3">
                        <a href="{{ route('mes-demandes-rh.create') }}" class="quick-action">
                            <div class="quick-action-icon"><i class='bx bx-file'></i></div>
                            <div>
                                <strong class="d-block text-dark">Demander une attestation</strong>
                                <small class="text-muted">Générer un document</small>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-xl-3">
                        <a href="{{ route('ficheAgent') }}" class="quick-action">
                            <div class="quick-action-icon"><i class='bx bx-user'></i></div>
                            <div>
                                <strong class="d-block text-dark">Mon profil</strong>
                                <small class="text-muted">Consulter mes informations</small>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-xl-3">
                        <a href="{{ route('coffre.agent.coffre') }}" class="quick-action">
                            <div class="quick-action-icon"><i class='bx bx-folder'></i></div>
                            <div>
                                <strong class="d-block text-dark">Mes documents</strong>
                                <small class="text-muted">Consulter mes fichiers</small>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>


        <div class="row">

            {{-- ========================================================
                MES DERNIÈRES DEMANDES
            ========================================================= --}}
            <div class="col-12 col-xl-8 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header bg-transparent">
                        <div class="d-flex align-items-center">
                            <h6 class="section-title mb-0">
                                <i class='bx bx-list-check me-1'></i> Mes dernières demandes
                            </h6>
                            <div class="ms-auto">
                                <a href="{{ route('mes-demandes-rh.index') }}" class="btn btn-sm btn-outline-success">Voir
                                    tout</a>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Réf.</th>
                                        <th>Type</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($demandes as $demande)
                                        <tr>
                                            <td class="fw-semibold small">{{ $demande['reference'] ?? '-' }}</td>
                                            <td>
                                                <div class="fw-semibold">
                                                    {{ $demande['type_demande'] ?? 'Demande RH' }}
                                                </div>
                                                <small class="text-muted">{{ $demande['objet'] ?? '' }}</small>
                                            </td>
                                            <td>{{ $demande['date_demande'] ?? '-' }}</td>
                                            <td>
                                                <span class="status-badge {{ $statutClass($demande['statut'] ?? null) }}">
                                                    {{ $statutLabel($demande['statut'] ?? null) }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="#" class="btn btn-sm btn-light">
                                                    <i class='bx bx-show'></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">
                                                <div class="empty-state">
                                                    <i class='bx bx-file-blank'></i>
                                                    <div>Aucune demande récente.</div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


            {{-- ========================================================
                MES CONGÉS
            ========================================================= --}}
            <div class="col-12 col-xl-4 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header bg-transparent">
                        <h6 class="section-title mb-0">
                            <i class='bx bx-calendar me-1'></i> Mes congés
                        </h6>
                    </div>
                    <div class="card-body">

                        <div class="text-center mb-4">
                            <div class="kpi-icon icon-green mx-auto mb-3"
                                style="width:75px;height:75px;font-size:32px;border-radius:50%;">
                                <i class='bx bx-calendar-check'></i>
                            </div>
                            <h3 class="mb-1">{{ $joursDispos }}</h3>
                            <p class="text-muted mb-0">jours disponibles</p>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Jours utilisés</span>
                                <strong>{{ $joursPris }} / {{ $joursAcquis }}</strong>
                            </div>
                            <div class="progress leave-progress">
                                <div class="progress-bar" role="progressbar" style="width: {{ $pourcentage }}%"></div>
                            </div>
                        </div>

                        <div class="row text-center mt-4">
                            <div class="col-6 border-end">
                                <h5 class="mb-1">{{ $joursAcquis }}</h5>
                                <small class="text-muted">Acquis</small>
                            </div>
                            <div class="col-6">
                                <h5 class="mb-1 text-success">{{ $joursDispos }}</h5>
                                <small class="text-muted">Disponibles</small>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <a href="{{ route('conges.create') }}" class="btn btn-yako">
                                <i class='bx bx-calendar-plus me-1'></i> Faire une demande
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>


        <div class="row mt-3">

            {{-- ========================================================
                SITUATION PROFESSIONNELLE
            ========================================================= --}}
            <div class="col-12 col-xl-6 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header bg-transparent">
                        <div class="d-flex align-items-center">
                            <h6 class="section-title mb-0">
                                <i class='bx bx-briefcase me-1'></i> Ma situation professionnelle
                            </h6>
                            <div class="ms-auto">
                                <a href="{{ route('ficheAgent') }}" class="btn btn-sm btn-outline-success">Mon
                                    parcours</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">

                            <div class="col-md-6">
                                <div class="info-label">Fonction / Poste</div>
                                <div class="info-value">{{ $affectation['poste'] ?? 'Non renseigné' }}</div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">Direction</div>
                                <div class="info-value">{{ $affectation['direction'] ?? 'Non renseignée' }}</div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">Département</div>
                                <div class="info-value">{{ $affectation['departement'] ?? 'Non renseigné' }}</div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">Service</div>
                                <div class="info-value">{{ $affectation['service'] ?? 'Non renseigné' }}</div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">Supérieur hiérarchique</div>
                                <div class="info-value">
                                    {{ $affectation['superieur'] ?? 'Non renseigné' }}
                                    @if (!empty($affectation['contact_superieur']))
                                        <br>
                                        <small class="text-muted">
                                            <i class='bx bx-phone'></i>
                                            {{ $affectation['contact_superieur'] }}
                                        </small>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">Depuis</div>
                                <div class="info-value">
                                    {{ $affectation['date_debut'] ?? '—' }}
                                </div>
                            </div>

                            @if ($contrat)
                                <div class="col-md-6">
                                    <div class="info-label">Type de contrat</div>
                                    <div class="info-value">{{ $contrat['type_contrat'] ?? '—' }}</div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-label">Date de début</div>
                                    <div class="info-value">{{ $contrat['date_debut'] ?? '—' }}</div>
                                </div>

                                @if (!empty($contrat['date_fin']))
                                    <div class="col-md-6">
                                        <div class="info-label">Date de fin</div>
                                        <div class="info-value">{{ $contrat['date_fin'] }}</div>
                                    </div>
                                @endif

                                <div class="col-md-6">
                                    <div class="info-label">Statut contrat</div>
                                    <div class="info-value">
                                        <span class="status-badge {{ $statutClass($contrat['statut'] ?? null) }}">
                                            {{ $statutLabel($contrat['statut'] ?? null) }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="col-12">
                                    <div class="alert alert-light border mb-0" style="font-size:.85rem;">
                                        <i class='bx bx-info-circle me-1'></i>
                                        Aucun contrat enregistré pour cet agent.
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>


            {{-- ========================================================
                MES DOCUMENTS
            ========================================================= --}}
            <div class="col-12 col-xl-6 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header bg-transparent">
                        <div class="d-flex align-items-center">
                            <h6 class="section-title mb-0">
                                <i class='bx bx-folder-open me-1'></i> Mes derniers documents
                            </h6>
                            <span class="badge bg-success ms-auto">
                                {{ $stats['documents']['total'] ?? 0 }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">

                        {{-- @forelse(array_slice($documents, 0, 5) as $doc) --}}
                        @forelse($documents->take(5) as $doc)
                            <div class="notification-item d-flex">
                                <div class="notification-icon me-3">
                                    <i class='bx bx-file'></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        {{ $doc['libelle'] ?? ($doc['type_document'] ?? 'Document') }}
                                    </h6>
                                    <small class="text-muted">
                                        {{ $doc['date_ajout'] ?? '' }}
                                        @if (!empty($doc['statut']))
                                            ·
                                            <span
                                                class="doc-badge
                                                @if (in_array(strtolower($doc['statut']), ['signe', 'signé'])) doc-signe
                                                @elseif(strtolower($doc['statut']) === 'en_attente') doc-attente
                                                @else doc-defaut @endif">
                                                {{ $doc['statut'] }}
                                            </span>
                                        @endif
                                    </small>
                                </div>
                                @if (!empty($doc['url']))
                                    <a href="{{ $doc['url'] }}" target="_blank"
                                        class="btn btn-sm btn-light align-self-center">
                                        <i class='bx bx-download'></i>
                                    </a>
                                @endif
                            </div>
                        @empty
                            <div class="empty-state py-4">
                                <i class='bx bx-folder-open'></i>
                                <div>Aucun document disponible.</div>
                            </div>
                        @endforelse

                    </div>
                </div>
            </div>

        </div>


        {{-- ============================================================
            MES CONGÉS RÉCENTS
        ============================================================ --}}
        <div class="card radius-10 mt-3">
            <div class="card-header bg-transparent">
                <div class="d-flex align-items-center">
                    <h6 class="section-title mb-0">
                        <i class='bx bx-calendar-event me-1'></i> Historique de mes congés
                    </h6>
                    <div class="ms-auto">
                        <a href="{{ route('conges.index') }}" class="btn btn-sm btn-outline-success">Voir tout</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Réf.</th>
                                <th>Type</th>
                                <th>Du</th>
                                <th>Au</th>
                                <th>Jours</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($conges as $c)
                                <tr>
                                    <td class="small fw-semibold">{{ $c['reference'] ?? '-' }}</td>
                                    <td>{{ $c['type_conge'] ?? '-' }}</td>
                                    <td>{{ $c['date_debut'] ?? '-' }}</td>
                                    <td>{{ $c['date_fin'] ?? '-' }}</td>
                                    <td><strong>{{ $c['nombre_jours'] ?? '-' }}</strong></td>
                                    <td>
                                        <span class="status-badge {{ $statutClass($c['statut'] ?? null) }}">
                                            {{ $statutLabel($c['statut'] ?? null) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i class='bx bx-calendar-x'></i>
                                            <div>Aucun congé enregistré.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        {{-- ============================================================
            NOTIFICATIONS & INFORMATIONS RH
        ============================================================ --}}
        <div class="row mt-3">

            {{-- Notifications --}}
            <div class="col-12 col-xl-6 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header bg-transparent">
                        <div class="d-flex align-items-center">
                            <h6 class="section-title mb-0">
                                <i class='bx bx-bell me-1'></i> Notifications
                            </h6>
                            <span class="badge bg-success ms-auto">
                                {{ count($notifications ?? []) }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        @forelse($notifications ?? [] as $notification)
                            <a href="{{ route('notifications.lire', $notification->id) }}"
                                class="notification-item d-flex text-decoration-none text-body">
                                <div class="notification-icon me-3">
                                    <i class='bx {{ $notification->data['icon'] ?? 'bx-bell' }}'></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        {{ $notification->data['title'] ?? 'Notification RH' }}
                                    </h6>
                                    <p class="mb-1 text-muted small">
                                        {{ $notification->data['message'] ?? '' }}
                                    </p>
                                    <small class="text-muted">
                                        {{ optional($notification->created_at)->diffForHumans() }}
                                    </small>
                                </div>
                            </a>
                        @empty
                            <div class="empty-state py-4">
                                <i class='bx bx-bell-off'></i>
                                <div>Vous n'avez aucune nouvelle notification.</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Informations RH (actualités) --}}
            <div class="col-12 col-xl-6 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header bg-transparent">
                        <div class="d-flex align-items-center">
                            <h6 class="section-title mb-0">
                                <i class='bx bx-news me-1'></i> Informations RH
                            </h6>
                            <div class="ms-auto">
                                <a href="{{ route('actualites.index') }}" class="btn btn-sm btn-outline-success">Toutes
                                    les actualités</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @forelse($actualites ?? [] as $actualite)
                            <div class="notification-item d-flex">
                                <div class="notification-icon me-3">
                                    <i class='bx bx-news'></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        {{ $actualite->titre ?? ($actualite->title ?? 'Actualité RH') }}
                                    </h6>
                                    <p class="text-muted small mb-1">
                                        {{ Str::limit($actualite->contenu ?? ($actualite->description ?? ''), 100) }}
                                    </p>
                                    <small class="text-muted">
                                        {{ optional($actualite->created_at)->format('d/m/Y') }}
                                    </small>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state py-4">
                                <i class='bx bx-news'></i>
                                <div>Aucune actualité RH disponible.</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
