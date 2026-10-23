@extends('layouts.main')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | ROUTES DISPONIBLES
    |--------------------------------------------------------------------------
    */
    $routeAgents = Route::has('list_agents') ? route('list_agents') : '#';
    $routeAbsences = Route::has('absences.index') ? route('absences.index') : '#';
    $routeDemandesRh = Route::has('admin.demandes-rh.index') ? route('admin.demandes-rh.index') : '#';
    $routeActualites = Route::has('actualites.index') ? route('actualites.index') : '#';
    $routeContrats = Route::has('contrats.index') ? route('contrats.index') : '#';

    /*
    |--------------------------------------------------------------------------
    | DONNÉES GRAPHIQUES
    |--------------------------------------------------------------------------
    */
    $absencesCollection = collect($absencesEnAttente ?? []);

    // Absences par type
    $absencesParType = $absencesCollection
        ->groupBy(fn($absence) => $absence->type ?? 'Non défini')
        ->map(fn($items) => $items->count());

    // Absences par mois
    $absencesParMois = $absencesCollection
        ->filter(fn($absence) => !empty($absence->date_debut))
        ->groupBy(function ($absence) {
            try {
                return \Carbon\Carbon::parse($absence->date_debut)
                    ->locale('fr')
                    ->translatedFormat('M Y');
            } catch (\Throwable $e) {
                return 'Non défini';
            }
        })
        ->map(fn($items) => $items->count());

    $absencesParTypeLabels = $absencesParType->keys()->values();
    $absencesParTypeValues = $absencesParType->values();
    $absencesParMoisLabels = $absencesParMois->keys()->values();
    $absencesParMoisValues = $absencesParMois->values();
@endphp


{{-- ================================================================
    STYLE DASHBOARD YAKO
================================================================ --}}
<style>
    :root {
        --yako-green: #033f1f;
        --yako-green-dark: #012411;
        --yako-green-light: #0b6333;
        --yako-gold: #F9B233;
        --yako-gold-dark: #d99719;
        --yako-bg: #f5f7f6;
        --yako-muted: #7a8793;
    }

    .yako-dashboard { background: var(--yako-bg); }
    .yako-title { color: var(--yako-green); font-weight: 700; }
    .yako-subtitle { color: var(--yako-muted); font-size: 13px; }

    .yako-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(3, 63, 31, 0.06);
        overflow: hidden;
    }
    .yako-card .card-header {
        background: #fff;
        border-bottom: 1px solid #edf0ee;
        padding: 18px 20px;
    }
    .yako-card .card-body { padding: 20px; }

    /* HEADER */
    .dashboard-header {
        background: linear-gradient(135deg, var(--yako-green-dark), var(--yako-green));
        border-radius: 16px;
        padding: 25px 28px;
        color: #fff;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
    }
    .dashboard-header::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(249, 178, 51, .08);
        right: -70px;
        top: -100px;
    }
    .dashboard-header h4 { font-weight: 700; margin-bottom: 5px; }
    .dashboard-header p { margin-bottom: 0; opacity: .8; font-size: 13px; }
    .dashboard-date { font-size: 13px; opacity: .85; }

    /* KPI */
    .yako-kpi {
        position: relative;
        min-height: 145px;
        transition: all .25s ease;
    }
    .yako-kpi:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
    }
    .kpi-label { color: #7a8793; font-size: 13px; margin-bottom: 8px; }
    .kpi-value {
        color: var(--yako-green);
        font-size: 29px;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 7px;
    }
    .kpi-description { color: #9aa4ad; font-size: 12px; }
    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }
    .kpi-green { background: rgba(3, 63, 31, .10); color: var(--yako-green); }
    .kpi-gold { background: rgba(249, 178, 51, .15); color: var(--yako-gold-dark); }
    .kpi-danger { background: rgba(220, 53, 69, .10); color: #dc3545; }
    .kpi-blue { background: rgba(13, 110, 253, .10); color: #0d6efd; }

    /* BADGES */
    .badge-yako {
        background: rgba(3, 63, 31, .10);
        color: var(--yako-green);
        font-weight: 600;
    }
    .badge-pending {
        background: rgba(249, 178, 51, .15);
        color: #9a6800;
        font-weight: 600;
    }

    /* TABLE */
    .yako-table thead th {
        background: #f7f9f8;
        color: #64716a;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .3px;
        border-bottom: 1px solid #e8ece9;
        white-space: nowrap;
    }
    .yako-table tbody td { vertical-align: middle; font-size: 13px; }

    .agent-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: rgba(3, 63, 31, .10);
        color: var(--yako-green);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 12px;
    }

    /* ACTIONS */
    .quick-action {
        border: 1px solid #edf0ee;
        border-radius: 11px;
        padding: 13px 14px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-decoration: none;
        color: #34413a;
        transition: .2s;
        background: #fff;
    }
    .quick-action:hover {
        border-color: rgba(249,178,51,.5);
        background: #fffdf7;
        color: var(--yako-green);
        transform: translateX(3px);
    }
    .quick-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 11px;
        font-size: 18px;
    }
    .quick-green { background: rgba(3,63,31,.10); color: var(--yako-green); }
    .quick-gold { background: rgba(249,178,51,.15); color: #a86f00; }
    .quick-red { background: rgba(220,53,69,.10); color: #dc3545; }
    .quick-blue { background: rgba(13,110,253,.10); color: #0d6efd; }

    /* ALERTS */
    .alert-rh {
        border-radius: 11px;
        border: 0;
        padding: 14px;
        margin-bottom: 10px;
    }
    .alert-rh:last-child { margin-bottom: 0; }
    .alert-rh-warning { background: rgba(249,178,51,.10); }
    .alert-rh-danger { background: rgba(220,53,69,.08); }
    .alert-rh-success { background: rgba(25,135,84,.08); }
    .alert-rh-title { font-size: 13px; font-weight: 600; margin-bottom: 2px; }
    .alert-rh-text { font-size: 11px; color: #8a949c; }

    /* CHART */
    .chart-container { position: relative; height: 270px; }

    /* PROGRESS */
    .progress-yako {
        height: 8px;
        border-radius: 20px;
        background: #edf1ee;
    }
    .progress-yako .progress-bar { border-radius: 20px; }
    .progress-green { background: var(--yako-green); }
    .progress-gold { background: var(--yako-gold); }

    /* DATATABLE */
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #e3e8e5;
        border-radius: 8px;
        padding: 6px 10px;
        outline: none;
    }
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #e3e8e5;
        border-radius: 7px;
        padding: 4px 8px;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 7px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--yako-green) !important;
        color: #fff !important;
        border-color: var(--yako-green) !important;
    }

    /* RESPONSIVE */
    @media(max-width: 767px) {
        .dashboard-header { padding: 20px; }
        .dashboard-header .text-end { text-align: left !important; margin-top: 12px; }
        .chart-container { height: 230px; }
    }
</style>


<div class="page-content yako-dashboard">

    {{-- ============================================================
        HEADER
    ============================================================ --}}
    <div class="dashboard-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <span class="badge" style="background:rgba(249,178,51,.18);color:#F9B233;">
                            SI-RH
                        </span>
                    </div>
                    <div>
                        <h4>Tableau de bord RH</h4>
                        <p>Pilotage et suivi de l'activité des ressources humaines</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <div class="dashboard-date">
                    <i class="bx bx-calendar me-1"></i>
                    {{ now()->locale('fr')->translatedFormat('l d F Y') }}
                </div>
                <div class="mt-1 small opacity-75">
                    Système d'Information RH — YAKO AFRICA
                </div>
            </div>
        </div>
    </div>


    {{-- ============================================================
        KPI PRINCIPAUX
    ============================================================ --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-3">

        {{-- Agents --}}
        <div class="col">
            <a href="{{ $routeAgents }}" class="text-decoration-none">
                <div class="card yako-card yako-kpi h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <div>
                                <div class="kpi-label">Agents actifs</div>
                                <div class="kpi-value">
                                    {{ number_format($nbAgentsActifs ?? 0, 0, ',', ' ') }}
                                </div>
                                <div class="kpi-description">Agents actuellement actifs</div>
                            </div>
                            <div class="kpi-icon kpi-green ms-auto">
                                <i class="bx bxs-group"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Congés en attente --}}
        <div class="col">
            <a href="{{ $routeAbsences }}" class="text-decoration-none">
                <div class="card yako-card yako-kpi h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <div>
                                <div class="kpi-label">Congés en attente</div>
                                <div class="kpi-value">
                                    {{ number_format($nbAbsencesEnAttente ?? 0, 0, ',', ' ') }}
                                </div>
                                <div class="kpi-description">Demandes à valider</div>
                            </div>
                            <div class="kpi-icon kpi-gold ms-auto">
                                <i class="bx bxs-calendar-x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Contrats --}}
        <div class="col">
            <a href="{{ $routeContrats }}" class="text-decoration-none">
                <div class="card yako-card yako-kpi h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <div>
                                <div class="kpi-label">Contrats expirants</div>
                                <div class="kpi-value text-danger">
                                    {{ number_format($nbContratsExpirant ?? 0, 0, ',', ' ') }}
                                </div>
                                <div class="kpi-description">Dans les 30 prochains jours</div>
                            </div>
                            <div class="kpi-icon kpi-danger ms-auto">
                                <i class="bx bxs-file-doc"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- Actualités --}}
        <div class="col">
            <a href="{{ $routeActualites }}" class="text-decoration-none">
                <div class="card yako-card yako-kpi h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <div>
                                <div class="kpi-label">Actualités à publier</div>
                                <div class="kpi-value">
                                    {{ number_format($nbActualitesAValider ?? 0, 0, ',', ' ') }}
                                </div>
                                <div class="kpi-description">Contenus en attente</div>
                            </div>
                            <div class="kpi-icon kpi-blue ms-auto">
                                <i class="bx bxs-news"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>


    {{-- ============================================================
        KPI SECONDAIRES — CDC Module J
    ============================================================ --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-3">

        {{-- Turnover --}}
        <div class="col">
            <div class="card yako-card yako-kpi h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div>
                            <div class="kpi-label">Turnover 12 mois</div>
                            <div class="kpi-value" style="color:#dc3545;">
                                {{ $turnover['taux'] ?? 0 }}%
                            </div>
                            <div class="kpi-description">
                                {{ $turnover['sorties'] ?? 0 }} sortie(s) ·
                                {{ $turnover['entrees'] ?? 0 }} entrée(s)
                            </div>
                        </div>
                        <div class="kpi-icon kpi-danger ms-auto">
                            <i class="bx bx-transfer-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Absentéisme --}}
        <div class="col">
            <div class="card yako-card yako-kpi h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div>
                            <div class="kpi-label">Absentéisme (30 j)</div>
                            <div class="kpi-value" style="color:#F9B233;">
                                {{ $absenteisme['taux'] ?? 0 }}%
                            </div>
                            <div class="kpi-description">
                                {{ $absenteisme['jours'] ?? 0 }} jour(s) d'absence
                            </div>
                        </div>
                        <div class="kpi-icon kpi-gold ms-auto">
                            <i class="bx bx-time-five"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Masse salariale --}}
        <div class="col">
            <div class="card yako-card yako-kpi h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div>
                            <div class="kpi-label">Masse salariale</div>
                            <div class="kpi-value" style="color:#033f1f;font-size:22px;">
                                {{ number_format($masseSalariale ?? 0, 0, ',', ' ') }}
                                <small style="font-size:12px;">FCFA</small>
                            </div>
                            <div class="kpi-description">Contrats actifs</div>
                        </div>
                        <div class="kpi-icon kpi-green ms-auto">
                            <i class="bx bx-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Congés consommés --}}
        <div class="col">
            <div class="card yako-card yako-kpi h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div>
                            <div class="kpi-label">Congés consommés</div>
                            <div class="kpi-value" style="color:#0d6efd;">
                                {{ $congesConsommesMois ?? 0 }}
                            </div>
                            <div class="kpi-description">Jours ce mois</div>
                        </div>
                        <div class="kpi-icon kpi-blue ms-auto">
                            <i class="bx bx-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    {{-- ============================================================
        ACTIVITÉ RH + ALERTES
    ============================================================ --}}
    <div class="row g-3 mb-3">

        {{-- DEMANDES --}}
        <div class="col-xl-8">
            <div class="card yako-card h-100">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div>
                            <h6 class="mb-1 yako-title">
                                <i class="bx bxs-calendar-check me-1"></i>
                                Demandes de congé
                            </h6>
                            <span class="yako-subtitle">
                                Demandes nécessitant une attention RH
                            </span>
                        </div>
                        <div class="ms-auto">
                            @if($routeAbsences !== '#')
                                <a href="{{ $routeAbsences }}" class="btn btn-sm"
                                   style="background:#033f1f;color:#fff;">
                                    Voir tout
                                    <i class="bx bx-right-arrow-alt"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="absencesTable" class="table yako-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Agent</th>
                                    <th>Type</th>
                                    <th>Du</th>
                                    <th>Au</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($absencesEnAttente ?? [] as $absence)
                                    @php
                                        $nom = $absence->agent->nom ?? '';
                                        $prenoms = $absence->agent->prenoms ?? '';
                                        $initiales = '';
                                        if ($nom) $initiales .= strtoupper(substr($nom, 0, 1));
                                        if ($prenoms) $initiales .= strtoupper(substr($prenoms, 0, 1));
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="agent-avatar">
                                                    {{ $initiales ?: 'AG' }}
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">
                                                        {{ $nom }} {{ $prenoms }}
                                                    </div>
                                                    <small class="text-muted">
                                                        Demande de congé
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $absence->type ?? '-' }}</td>
                                        <td>{{ optional($absence->date_debut)->format('d/m/Y') ?? '-' }}</td>
                                        <td>{{ optional($absence->date_fin)->format('d/m/Y') ?? '-' }}</td>
                                        <td>
                                            <span class="badge badge-pending px-3 py-2">
                                                <i class="bx bx-time-five me-1"></i>
                                                En attente
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="bx bx-check-circle"
                                                   style="font-size:40px;color:#033f1f;"></i>
                                                <div class="mt-2">
                                                    Aucune demande de congé en attente.
                                                </div>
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

        {{-- ALERTES --}}
        <div class="col-xl-4">
            <div class="card yako-card h-100">
                <div class="card-header">
                    <h6 class="mb-1 yako-title">
                        <i class="bx bx-bell me-1"></i>
                        Alertes RH
                    </h6>
                    <span class="yako-subtitle">
                        Points nécessitant votre attention
                    </span>
                </div>

                <div class="card-body">
                    {{-- Congés --}}
                    <div class="alert-rh alert-rh-warning">
                        <div class="d-flex align-items-center">
                            <div class="kpi-icon kpi-gold me-3">
                                <i class="bx bxs-calendar-x"></i>
                            </div>
                            <div>
                                <div class="alert-rh-title">
                                    {{ $nbAbsencesEnAttente ?? 0 }}
                                    demande(s) de congé
                                </div>
                                <div class="alert-rh-text">
                                    En attente de traitement
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Contrats --}}
                    <div class="alert-rh alert-rh-danger">
                        <div class="d-flex align-items-center">
                            <div class="kpi-icon kpi-danger me-3">
                                <i class="bx bxs-file-doc"></i>
                            </div>
                            <div>
                                <div class="alert-rh-title">
                                    {{ $nbContratsExpirant ?? 0 }}
                                    contrat(s) à surveiller
                                </div>
                                <div class="alert-rh-text">
                                    Échéance dans les 30 jours
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Actualités --}}
                    <div class="alert-rh alert-rh-success">
                        <div class="d-flex align-items-center">
                            <div class="kpi-icon kpi-green me-3">
                                <i class="bx bxs-news"></i>
                            </div>
                            <div>
                                <div class="alert-rh-title">
                                    {{ $nbActualitesAValider ?? 0 }}
                                    actualité(s)
                                </div>
                                <div class="alert-rh-text">
                                    En attente de publication
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Accès rapides --}}
                    <div class="mt-4">
                        <div class="small fw-bold text-uppercase text-muted mb-2">
                            Accès rapides
                        </div>

                        <a href="{{ $routeAgents }}" class="quick-action">
                            <span class="d-flex align-items-center">
                                <span class="quick-icon quick-green">
                                    <i class="bx bxs-group"></i>
                                </span>
                                <span>Gestion des agents</span>
                            </span>
                            <i class="bx bx-chevron-right"></i>
                        </a>

                        @if($routeDemandesRh !== '#')
                            <a href="{{ $routeDemandesRh }}" class="quick-action">
                                <span class="d-flex align-items-center">
                                    <span class="quick-icon quick-gold">
                                        <i class="bx bxs-file"></i>
                                    </span>
                                    <span>Demandes RH</span>
                                </span>
                                <i class="bx bx-chevron-right"></i>
                            </a>
                        @endif

                        @if($routeActualites !== '#')
                            <a href="{{ $routeActualites }}" class="quick-action">
                                <span class="d-flex align-items-center">
                                    <span class="quick-icon quick-blue">
                                        <i class="bx bxs-news"></i>
                                    </span>
                                    <span>Actualités RH</span>
                                </span>
                                <i class="bx bx-chevron-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>


    {{-- ============================================================
        GRAPHIQUES EXISTANTS
    ============================================================ --}}
    <div class="row g-3 mb-3">

        {{-- Absences par type --}}
        <div class="col-xl-5">
            <div class="card yako-card h-100">
                <div class="card-header">
                    <h6 class="mb-1 yako-title">Répartition des congés</h6>
                    <span class="yako-subtitle">
                        Demandes actuellement en attente
                    </span>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="absenceTypeChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Absences par mois --}}
        <div class="col-xl-7">
            <div class="card yako-card h-100">
                <div class="card-header">
                    <h6 class="mb-1 yako-title">Évolution des demandes</h6>
                    <span class="yako-subtitle">
                        Répartition des demandes de congé par période
                    </span>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="absenceMonthChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>


    {{-- ============================================================
        NOUVEAUX GRAPHIQUES — CDC Module J
    ============================================================ --}}
    <div class="row g-3 mb-3">

        {{-- Effectif par direction --}}
        <div class="col-xl-6">
            <div class="card yako-card h-100">
                <div class="card-header">
                    <h6 class="mb-1 yako-title">
                        <i class="bx bx-buildings me-1"></i>
                        Effectif par direction
                    </h6>
                    <span class="yako-subtitle">Répartition des agents actifs</span>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="effectifDirectionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Évolution congés 6 mois --}}
        <div class="col-xl-6">
            <div class="card yako-card h-100">
                <div class="card-header">
                    <h6 class="mb-1 yako-title">
                        <i class="bx bx-line-chart me-1"></i>
                        Évolution des congés (6 mois)
                    </h6>
                    <span class="yako-subtitle">Demandes créées par mois</span>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="evolutionCongesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>


    {{-- ============================================================
        INDICATEURS RH
    ============================================================ --}}
    <div class="row g-3 mb-3">

        {{-- Indicateurs --}}
        <div class="col-xl-6">
            <div class="card yako-card h-100">
                <div class="card-header">
                    <h6 class="mb-1 yako-title">Indicateurs RH</h6>
                    <span class="yako-subtitle">
                        Vue synthétique de l'activité
                    </span>
                </div>

                <div class="card-body">
                    {{-- Agents actifs --}}
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small fw-semibold">Agents actifs</span>
                            <strong>
                                {{ number_format($nbAgentsActifs ?? 0, 0, ',', ' ') }}
                            </strong>
                        </div>
                        <div class="progress progress-yako">
                            <div class="progress-bar progress-green"
                                 role="progressbar" style="width:100%"></div>
                        </div>
                    </div>

                    {{-- Congés --}}
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small fw-semibold">
                                Demandes de congé à traiter
                            </span>
                            <strong>
                                {{ number_format($nbAbsencesEnAttente ?? 0, 0, ',', ' ') }}
                            </strong>
                        </div>
                        <div class="progress progress-yako">
                            @php
                                $ratioAbsences = ($nbAgentsActifs ?? 0) > 0
                                    ? min(100, (($nbAbsencesEnAttente ?? 0) / $nbAgentsActifs) * 100)
                                    : 0;
                            @endphp
                            <div class="progress-bar progress-gold"
                                 role="progressbar" style="width:{{ $ratioAbsences }}%"></div>
                        </div>
                    </div>

                    {{-- Contrats --}}
                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small fw-semibold">
                                Contrats arrivant à échéance
                            </span>
                            <strong class="text-danger">
                                {{ number_format($nbContratsExpirant ?? 0, 0, ',', ' ') }}
                            </strong>
                        </div>
                        <div class="progress progress-yako">
                            @php
                                $ratioContrats = ($nbAgentsActifs ?? 0) > 0
                                    ? min(100, (($nbContratsExpirant ?? 0) / $nbAgentsActifs) * 100)
                                    : 0;
                            @endphp
                            <div class="progress-bar bg-danger"
                                 role="progressbar" style="width:{{ $ratioContrats }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Synthèse --}}
        <div class="col-xl-6">
            <div class="card yako-card h-100">
                <div class="card-header">
                    <h6 class="mb-1 yako-title">Synthèse de l'activité</h6>
                    <span class="yako-subtitle">
                        Priorités actuelles du service RH
                    </span>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background:rgba(3,63,31,.06);">
                                <div class="text-muted small">Agents actifs</div>
                                <div class="fs-4 fw-bold" style="color:#033f1f;">
                                    {{ $nbAgentsActifs ?? 0 }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background:rgba(249,178,51,.10);">
                                <div class="text-muted small">Congés</div>
                                <div class="fs-4 fw-bold" style="color:#a86f00;">
                                    {{ $nbAbsencesEnAttente ?? 0 }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background:rgba(220,53,69,.07);">
                                <div class="text-muted small">Contrats</div>
                                <div class="fs-4 fw-bold text-danger">
                                    {{ $nbContratsExpirant ?? 0 }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background:rgba(13,110,253,.07);">
                                <div class="text-muted small">Actualités</div>
                                <div class="fs-4 fw-bold text-primary">
                                    {{ $nbActualitesAValider ?? 0 }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-3 rounded-3" style="background:#f8faf9;">
                        <div class="d-flex align-items-start">
                            <i class="bx bx-info-circle fs-4 me-2" style="color:#033f1f;"></i>
                            <div>
                                <div class="fw-semibold">Point d'attention RH</div>
                                <div class="small text-muted mt-1">
                                    @if(($nbContratsExpirant ?? 0) > 0)
                                        {{ $nbContratsExpirant }}
                                        contrat(s) arrivent à échéance
                                        dans les 30 prochains jours.
                                    @elseif(($nbAbsencesEnAttente ?? 0) > 0)
                                        {{ $nbAbsencesEnAttente }}
                                        demande(s) de congé nécessitent
                                        une validation.
                                    @elseif(($nbActualitesAValider ?? 0) > 0)
                                        {{ $nbActualitesAValider }}
                                        actualité(s) sont en attente
                                        de publication.
                                    @else
                                        Aucun point critique détecté
                                        sur les indicateurs disponibles.
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>


{{-- ================================================================
    DATATABLE + CHART.JS
================================================================ --}}
@push('scripts')

    {{-- DataTables --}}
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /* ==========================================================
               DATATABLE
            ========================================================== */
            if (typeof $ !== 'undefined' && $.fn.DataTable) {
                $('#absencesTable').DataTable({
                    pageLength: 5,
                    lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
                    ordering: true,
                    searching: true,
                    responsive: true,
                    language: {
                        search: "Rechercher :",
                        lengthMenu: "_MENU_ lignes",
                        info: "Affichage de _START_ à _END_ sur _TOTAL_ demandes",
                        infoEmpty: "Aucune demande",
                        zeroRecords: "Aucune demande trouvée",
                        emptyTable: "Aucune donnée disponible",
                        paginate: {
                            first: "Premier",
                            last: "Dernier",
                            next: "Suivant",
                            previous: "Précédent"
                        }
                    },
                    columnDefs: [{ targets: 4, orderable: false }]
                });
            }


            /* ==========================================================
               DONNÉES
            ========================================================== */
            const absenceTypeLabels = @json($absencesParTypeLabels);
            const absenceTypeValues = @json($absencesParTypeValues);
            const absenceMonthLabels = @json($absencesParMoisLabels);
            const absenceMonthValues = @json($absencesParMoisValues);


            /* ==========================================================
               GRAPHIQUE : CONGÉS PAR TYPE
            ========================================================== */
            const absenceTypeCanvas = document.getElementById('absenceTypeChart');
            if (absenceTypeCanvas && typeof Chart !== 'undefined') {
                new Chart(absenceTypeCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: absenceTypeLabels,
                        datasets: [{
                            data: absenceTypeValues,
                            backgroundColor: [
                                '#033f1f', '#F9B233', '#0d6efd',
                                '#dc3545', '#6f42c1', '#20c997'
                            ],
                            borderWidth: 0,
                            hoverOffset: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { usePointStyle: true, padding: 18 }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return ' ' + context.label + ' : ' +
                                            context.raw + ' demande(s)';
                                    }
                                }
                            }
                        }
                    }
                });
            }


            /* ==========================================================
               GRAPHIQUE : ÉVOLUTION DES DEMANDES
            ========================================================== */
            const absenceMonthCanvas = document.getElementById('absenceMonthChart');
            if (absenceMonthCanvas && typeof Chart !== 'undefined') {
                new Chart(absenceMonthCanvas, {
                    type: 'bar',
                    data: {
                        labels: absenceMonthLabels,
                        datasets: [{
                            label: 'Demandes',
                            data: absenceMonthValues,
                            backgroundColor: '#033f1f',
                            borderRadius: 7,
                            borderSkipped: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: '#edf1ee' }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }


            /* ==========================================================
               GRAPHIQUE : EFFECTIF PAR DIRECTION
            ========================================================== */
            const effectifDirectionCanvas = document.getElementById('effectifDirectionChart');
            if (effectifDirectionCanvas && typeof Chart !== 'undefined') {
                const directionLabels = @json(array_keys($effectifParDirection ?? []));
                const directionValues = @json(array_values($effectifParDirection ?? []));

                new Chart(effectifDirectionCanvas, {
                    type: 'bar',
                    data: {
                        labels: directionLabels,
                        datasets: [{
                            label: 'Agents',
                            data: directionValues,
                            backgroundColor: '#033f1f',
                            borderRadius: 7,
                            borderSkipped: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y',
                        plugins: { legend: { display: false } },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: '#edf1ee' }
                            },
                            y: { grid: { display: false } }
                        }
                    }
                });
            }


            /* ==========================================================
               GRAPHIQUE : ÉVOLUTION CONGÉS 6 MOIS
            ========================================================== */
            const evolutionCongesCanvas = document.getElementById('evolutionCongesChart');
            if (evolutionCongesCanvas && typeof Chart !== 'undefined') {
                const evolutionLabels = @json(array_keys($evolutionConges6Mois ?? []));
                const evolutionValues = @json(array_values($evolutionConges6Mois ?? []));

                new Chart(evolutionCongesCanvas, {
                    type: 'line',
                    data: {
                        labels: evolutionLabels,
                        datasets: [{
                            label: 'Demandes',
                            data: evolutionValues,
                            borderColor: '#F9B233',
                            backgroundColor: 'rgba(249, 178, 51, 0.15)',
                            fill: true,
                            tension: 0.35,
                            pointBackgroundColor: '#033f1f',
                            pointBorderColor: '#fff',
                            pointRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: '#edf1ee' }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }

        });
    </script>

@endpush


@push('styles')
    <link rel="stylesheet"
          href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
@endpush

@endsection
