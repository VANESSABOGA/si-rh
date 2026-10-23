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
        --rh-success: #198754;
        --rh-info: #0d6efd;
        --rh-warning: #f59e0b;
        --rh-border: #e5e9ef;
        --rh-muted: #64748b;
        --rh-radius: 14px;
    }

    .ci-page-title { color: var(--rh-primary); font-weight: 700; }

    /* HERO */
    .ci-hero {
        border-radius: var(--rh-radius);
        padding: 1.5rem 2rem;
        color: #fff;
        background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                    linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
        border-bottom: 4px solid var(--rh-gold);
        box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
    }
    .ci-hero h1 { color: #fff; font-size: 1.25rem; font-weight: 700; margin: 0 0 .35rem; }
    .ci-hero p { margin: 0; color: rgba(255,255,255,.82); font-size: .85rem; }

    /* KPI */
    .ci-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .ci-kpi {
        background: #fff;
        border: 1px solid var(--rh-border);
        border-radius: var(--rh-radius);
        padding: 1.1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: .9rem;
        box-shadow: 0 1px 3px rgba(15,23,42,.04);
        position: relative;
        overflow: hidden;
        transition: all .2s ease;
    }
    .ci-kpi:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(15,23,42,.08); }
    .ci-kpi::before {
        content: ''; position: absolute; left: 0; top: 0; bottom: 0;
        width: 4px; background: var(--rh-muted);
    }
    .ci-kpi.total::before    { background: var(--rh-primary); }
    .ci-kpi.n1::before       { background: var(--rh-gold); }
    .ci-kpi.attente::before  { background: var(--rh-warning); }
    .ci-kpi.conge::before    { background: var(--rh-info); }

    .ci-kpi-icon {
        width: 42px; height: 42px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    .ci-kpi.total   .ci-kpi-icon { background: var(--rh-primary-light);    color: var(--rh-primary); }
    .ci-kpi.n1      .ci-kpi-icon { background: var(--rh-gold-light);       color: var(--rh-gold-hover); }
    .ci-kpi.attente .ci-kpi-icon { background: rgba(245,158,11,.12);       color: var(--rh-warning); }
    .ci-kpi.conge   .ci-kpi-icon { background: rgba(13,110,253,.08);       color: var(--rh-info); }

    .ci-kpi-value { font-size: 1.4rem; font-weight: 800; line-height: 1.1; color: var(--rh-primary); }
    .ci-kpi-label {
        font-size: .72rem; color: var(--rh-muted); font-weight: 600;
        text-transform: uppercase; letter-spacing: .04em; margin-top: .15rem;
    }

    /* SECTION TITLE */
    .ci-section-title {
        display: flex; align-items: center; justify-content: space-between;
        font-size: .9rem; font-weight: 700; color: var(--rh-primary);
        text-transform: uppercase; letter-spacing: .04em;
        margin: 1.25rem 0 .85rem;
    }
    .ci-section-title .left { display: flex; align-items: center; gap: .5rem; }
    .ci-section-title i { color: var(--rh-gold); font-size: 1.15rem; }
    .ci-section-title small {
        font-weight: 500; color: var(--rh-muted); font-size: .75rem;
        text-transform: none; letter-spacing: 0;
    }

    /* FILTRES */
    .ci-filters {
        background: #fff;
        border: 1px solid var(--rh-border);
        border-radius: var(--rh-radius);
        padding: 1rem 1.25rem;
        margin-bottom: 1rem;
        box-shadow: 0 1px 3px rgba(15,23,42,.04);
    }
    .ci-filters .form-control,
    .ci-filters .form-select {
        font-size: .85rem;
        border: 1px solid var(--rh-border);
        border-radius: 8px;
        padding: .5rem .75rem;
        min-height: 38px;
    }
    .ci-filters .form-control:focus,
    .ci-filters .form-select:focus {
        border-color: var(--rh-primary);
        box-shadow: 0 0 0 .2rem var(--rh-primary-light);
    }

    .ci-btn-primary {
        background: var(--rh-primary); color: #fff;
        border: 1px solid var(--rh-primary); font-weight: 600;
        padding: .5rem 1.1rem; border-radius: 8px;
        transition: all .2s ease; font-size: .85rem;
    }
    .ci-btn-primary:hover { background: var(--rh-primary-dark); color: #fff; }
    .ci-btn-gold {
        background: var(--rh-gold); color: var(--rh-primary);
        border: 1px solid var(--rh-gold); font-weight: 700;
        padding: .55rem 1.15rem; border-radius: 10px;
        transition: all .2s ease; font-size: .85rem;
        text-decoration: none; display: inline-flex; align-items: center; gap: .35rem;
    }
    .ci-btn-gold:hover { background: var(--rh-gold-hover); color: var(--rh-primary); transform: translateY(-1px); }

    /* CARTE MEMBRE */
    .ci-member-card {
        background: #fff;
        border: 1px solid var(--rh-border);
        border-radius: var(--rh-radius);
        padding: 1.1rem 1.15rem;
        box-shadow: 0 1px 3px rgba(15,23,42,.04);
        transition: all .2s ease;
        display: flex; flex-direction: column; gap: .75rem;
    }
    .ci-member-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(15,23,42,.1);
        border-color: rgba(3,63,31,.2);
    }
    .ci-member-card.is-absent  { border-left: 4px solid var(--rh-info); }
    .ci-member-card.is-anniv   {
        border-left: 4px solid var(--rh-danger);
        background: linear-gradient(180deg, rgba(220,53,69,.03) 0%, #fff 40%);
    }
    .ci-member-card.is-n1 {
        border-left: 4px solid var(--rh-gold);
        background: linear-gradient(180deg, rgba(249,178,51,.04) 0%, #fff 40%);
    }

    /* AVATAR */
    .ci-avatar-wrapper {
        position: relative;
        flex-shrink: 0;
        width: 56px; height: 56px;
    }
    .ci-avatar {
        width: 56px; height: 56px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--rh-gold-light);
        background: #f1f5f9;
    }
    .ci-avatar-initials {
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
        color: var(--rh-gold);
        font-weight: 800;
        font-size: 1.15rem;
        letter-spacing: 1px;
        text-transform: uppercase;
        user-select: none;
    }
    .ci-status-dot {
        position: absolute; bottom: 2px; right: 2px;
        width: 14px; height: 14px; border-radius: 50%;
        border: 2px solid #fff;
    }
    .ci-status-dot.present { background: var(--rh-success); }
    .ci-status-dot.absent  { background: var(--rh-info); }
    .ci-status-dot.conge   { background: var(--rh-warning); }
    .ci-badge-cake {
        position: absolute; top: -6px; right: -6px;
        background: var(--rh-danger); color: #fff;
        width: 22px; height: 22px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: .8rem; border: 2px solid #fff;
        box-shadow: 0 2px 6px rgba(220,53,69,.4);
    }

    .ci-member-info { flex: 1; min-width: 0; }
    .ci-member-name {
        font-weight: 700; color: var(--rh-primary);
        font-size: .95rem; line-height: 1.2; margin: 0;
    }
    .ci-member-role {
        font-size: .78rem; color: var(--rh-muted);
        margin: .15rem 0 0; line-height: 1.3;
    }
    .ci-member-header {
        display: flex; align-items: center; gap: .85rem;
    }

    /* BADGES */
    .ci-badge {
        font-size: .7rem; font-weight: 600;
        padding: .25rem .6rem; border-radius: 50rem;
        display: inline-flex; align-items: center; gap: .3rem;
        white-space: nowrap;
    }
    .ci-badge-ok    { background: rgba(25,135,84,.1);    color: var(--rh-success);    border: 1px solid rgba(25,135,84,.25); }
    .ci-badge-ko    { background: rgba(220,53,69,.08);   color: var(--rh-danger);     border: 1px solid rgba(220,53,69,.2); }
    .ci-badge-warn  { background: rgba(249,178,51,.15);  color: #b97d0c;              border: 1px solid rgba(249,178,51,.4); }
    .ci-badge-info  { background: rgba(13,110,253,.08);  color: var(--rh-info);       border: 1px solid rgba(13,110,253,.2); }
    .ci-badge-muted { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

    .ci-member-details {
        display: flex; flex-direction: column; gap: .35rem;
        font-size: .78rem; color: #334155;
        padding-top: .65rem;
        border-top: 1px dashed var(--rh-border);
    }
    .ci-member-details .row-item {
        display: flex; align-items: center; gap: .4rem;
    }
    .ci-member-details .row-item i {
        color: var(--rh-gold); font-size: .95rem; flex-shrink: 0;
    }

    .ci-member-actions {
        display: flex; gap: .4rem;
        padding-top: .65rem;
        border-top: 1px dashed var(--rh-border);
    }
    .ci-member-action {
        flex: 1;
        background: #fff; border: 1px solid var(--rh-border);
        color: var(--rh-primary); font-weight: 600;
        font-size: .78rem; padding: .5rem .65rem; border-radius: 8px;
        text-decoration: none;
        display: inline-flex; align-items: center; justify-content: center;
        gap: .3rem; transition: all .15s ease;
    }
    .ci-member-action:hover {
        background: var(--rh-primary-light);
        border-color: var(--rh-primary);
        color: var(--rh-primary);
    }
    .ci-member-action.primary {
        background: var(--rh-primary); color: #fff;
        border-color: var(--rh-primary);
    }
    .ci-member-action.primary:hover { background: var(--rh-primary-dark); color: #fff; }

    /* GRILLE */
    .ci-team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1rem;
    }

    /* ============================================================
       VUE GROUPÉE PAR N+1
    ============================================================ */
    .ci-group {
        background: #fff;
        border: 1px solid var(--rh-border);
        border-radius: var(--rh-radius);
        overflow: hidden;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(15,23,42,.04);
    }

    .ci-group-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.25rem;
        background: linear-gradient(90deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
        color: #fff;
        border-bottom: 3px solid var(--rh-gold);
    }

    .ci-group-header .n1-avatar {
        width: 54px; height: 54px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(249,178,51,.5);
        background: #f1f5f9;
        flex-shrink: 0;
    }
    .ci-group-header .n1-avatar-init {
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, var(--rh-gold) 0%, var(--rh-gold-hover) 100%);
        color: var(--rh-primary);
        font-weight: 800;
        font-size: 1.1rem;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .ci-group-header .n1-info { flex: 1; min-width: 0; }
    .ci-group-header .n1-name {
        font-size: 1rem; font-weight: 800; margin: 0;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        color: #fff;
    }
    .ci-group-header .n1-poste {
        font-size: .78rem; color: rgba(255,255,255,.75);
        margin: 0; font-weight: 500;
    }

    .ci-group-header .n1-count {
        background: rgba(249,178,51,.2);
        border: 1px solid rgba(249,178,51,.5);
        color: var(--rh-gold);
        font-size: .75rem;
        font-weight: 700;
        padding: .35rem .85rem;
        border-radius: 50rem;
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        white-space: nowrap;
    }

    .ci-group-body {
        padding: 1.15rem;
        background: #f8fafc;
    }
    .ci-group-body .ci-team-grid {
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    }

    .ci-group-empty {
        text-align: center;
        padding: 1.5rem 1rem;
        color: var(--rh-muted);
        font-size: .82rem;
    }
    .ci-group-empty i {
        font-size: 1.75rem;
        color: #cbd5e1;
        display: block;
        margin-bottom: .5rem;
    }

    /* EMPTY */
    .ci-empty {
        padding: 3rem 1rem;
        text-align: center;
        background: #fff;
        border: 2px dashed var(--rh-border);
        border-radius: var(--rh-radius);
    }
    .ci-empty-icon {
        width: 72px; height: 72px;
        margin: 0 auto 1rem;
        border-radius: 50%;
        background: var(--rh-primary-light);
        color: var(--rh-primary);
        display: flex; align-items: center; justify-content: center;
        font-size: 2.25rem;
    }
    .ci-empty h5 { color: var(--rh-primary); font-weight: 700; margin-bottom: .5rem; }
    .ci-empty p { color: var(--rh-muted); font-size: .88rem; margin-bottom: 0; }

    /* TOGGLE */
    .ci-view-toggle {
        display: inline-flex;
        background: #fff;
        border: 1px solid var(--rh-border);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 1rem;
    }
    .ci-view-toggle button {
        background: transparent;
        border: none;
        padding: .55rem 1.1rem;
        font-size: .82rem;
        font-weight: 600;
        color: var(--rh-muted);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        transition: all .2s ease;
    }
    .ci-view-toggle button.active {
        background: var(--rh-primary);
        color: #fff;
    }
    .ci-view-toggle button:not(.active):hover {
        background: var(--rh-primary-light);
        color: var(--rh-primary);
    }

    /* Masquer/afficher selon le mode */
    .ci-view-list .ci-view-grouped { display: none; }
    .ci-view-grouped .ci-view-list { display: none; }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .ci-hero { padding: 1.25rem 1.35rem; }
        .ci-hero h1 { font-size: 1.05rem; }
        .ci-team-grid { grid-template-columns: 1fr; }
        .ci-group-header { flex-wrap: wrap; }
    }
</style>

@php
    $formaterDate = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '—';

    // Compteurs
    $totalMembres  = $membres->count();
    $enConge       = $membres->filter(fn($m) => $m->en_conge_actuel ?? false)->count();
    $annivMois     = $membres->filter(function ($m) {
        if (!$m->date_naissance) return false;
        return \Carbon\Carbon::parse($m->date_naissance)->month === now()->month;
    })->count();
@endphp

<div class="page-content">

    {{-- BREADCRUMB --}}
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
        <div class="breadcrumb-title pe-3 ci-page-title">ESPACE MANAGER</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0 align-items-center">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                            <i class="bx bx-home-alt fs-6"></i>
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                        Mon équipe
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- HERO --}}
    <div class="ci-hero mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
            <div>
                <h1 class="d-flex align-items-center gap-2">
                    <i class="bx bx-group" style="color: var(--rh-gold);"></i>
                    Mon équipe
                </h1>
                <p>
                    {{ $nbTotal }} collaborateur(s) sous votre responsabilité
                    @if ($nbN1 > 0)
                        — dont <strong style="color: var(--rh-gold);">{{ $nbN1 }}</strong> N+1 direct(s)
                        @if ($nbAgents > 0)
                            et <strong style="color: var(--rh-gold);">{{ $nbAgents }}</strong> agent(s) de vos N+1
                        @endif
                    @endif
                </p>
            </div>
            <div>
                <a href="{{ route('conges.validation-n1.index') }}" class="ci-btn-gold">
                    <i class="bx bx-check-shield"></i>
                    Congés à valider
                    @if ($demandesEnAttente > 0)
                        <span class="badge rounded-pill ms-1" style="background:#dc3545; color:#fff; font-size:.7rem;">
                            {{ $demandesEnAttente }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </div>

    {{-- KPI --}}
    <div class="ci-kpi-grid">
        <div class="ci-kpi total">
            <div class="ci-kpi-icon"><i class="bx bx-group"></i></div>
            <div>
                <div class="ci-kpi-value">{{ $nbTotal }}</div>
                <div class="ci-kpi-label">Équipe totale</div>
            </div>
        </div>

        <div class="ci-kpi n1">
            <div class="ci-kpi-icon"><i class="bx bx-shield-quarter"></i></div>
            <div>
                <div class="ci-kpi-value">{{ $nbN1 }}</div>
                <div class="ci-kpi-label">Mes N+1 directs</div>
            </div>
        </div>

        <div class="ci-kpi attente">
            <div class="ci-kpi-icon"><i class="bx bx-hourglass"></i></div>
            <div>
                <div class="ci-kpi-value">{{ $demandesEnAttente }}</div>
                <div class="ci-kpi-label">Congés à valider</div>
            </div>
        </div>

        <div class="ci-kpi conge">
            <div class="ci-kpi-icon"><i class="bx bx-plane"></i></div>
            <div>
                <div class="ci-kpi-value">{{ $enConge }}</div>
                <div class="ci-kpi-label">En congé actuellement</div>
            </div>
        </div>
    </div>

    {{-- FILTRES --}}
    <form method="GET" class="ci-filters">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label" style="font-size:.75rem; font-weight:600; color:var(--rh-muted);">
                    Recherche
                </label>
                <input type="text" name="q" class="form-control" placeholder="Nom, prénom, matricule..."
                       value="{{ $filters['q'] ?? '' }}">
            </div>
            <div class="col-md-4">
                <label class="form-label" style="font-size:.75rem; font-weight:600; color:var(--rh-muted);">
                    Niveau / Statut
                </label>
                <select name="statut" class="form-select">
                    <option value="">— Tous —</option>
                    <option value="n1"         @selected(($filters['statut'] ?? '') === 'n1')>Mes N+1 directs</option>
                    <option value="agents"     @selected(($filters['statut'] ?? '') === 'agents')>Agents de mes N+1</option>
                    <option value="present"    @selected(($filters['statut'] ?? '') === 'present')>Présents</option>
                    <option value="conge"      @selected(($filters['statut'] ?? '') === 'conge')>En congé</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="ci-btn-primary w-100">
                    <i class="bx bx-filter-alt me-1"></i> Filtrer
                </button>
                @if (array_filter($filters ?? []))
                    <a href="{{ route('conges.mon-equipe.liste') }}" class="ci-btn-primary"
                       style="background:#fff; color:var(--rh-muted); border-color:var(--rh-border);">
                        <i class="bx bx-x"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- TOGGLE VUE --}}
    @if ($membres->count() > 0)
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="ci-section-title mb-0">
                <div class="left">
                    <i class="bx bx-list-ul"></i>
                    Mes collaborateurs
                    <small>({{ $membres->count() }})</small>
                </div>
            </div>

            <div class="ci-view-toggle" id="viewToggle">
                <button type="button" data-view="grouped" class="active">
                    <i class="bx bx-sitemap"></i> Vue groupée
                </button>
                <button type="button" data-view="list">
                    <i class="bx bx-list-ul"></i> Vue liste
                </button>
            </div>
        </div>
    @endif

    @if ($membres->count() > 0)
        <div id="teamContainer" class="ci-view-grouped">

            {{-- ====================================================
                 VUE GROUPÉE PAR N+1
            ==================================================== --}}
            <div class="ci-view-grouped">
                @foreach ($equipesParN1 as $groupe)
                    @php
                        $n1 = $groupe['n1'];
                        $agentsDuN1 = $groupe['agents'];

                        $n1PhotoPath = 'assets/images/agents/IMG_' . ($n1->matricule ?? '') . '.JPG';
                        $n1AUnePhoto = file_exists(public_path($n1PhotoPath));

                        $n1IniNom    = strtoupper(substr($n1->nom ?? '', 0, 1));
                        $n1IniPrenom = strtoupper(substr($n1->prenom ?? '', 0, 1));
                        $n1Initiales = $n1IniNom . $n1IniPrenom;
                    @endphp

                    <div class="ci-group">
                        {{-- Header du N+1 --}}
                        <div class="ci-group-header">
                            @if ($n1AUnePhoto)
                                <img src="{{ asset($n1PhotoPath) }}"
                                     alt="{{ $n1->nom }} {{ $n1->prenom }}"
                                     class="n1-avatar">
                            @else
                                <div class="n1-avatar n1-avatar-init">{{ $n1Initiales ?: '?' }}</div>
                            @endif

                            <div class="n1-info">
                                <h5 class="n1-name">
                                    {{ $n1->nom }} {{ $n1->prenom }}
                                    <span class="badge ms-2"
                                          style="background:rgba(249,178,51,.25); color:#F9B233; font-size:.6rem; padding:.2rem .5rem;">
                                        N+1 DIRECT
                                    </span>
                                </h5>
                                <p class="n1-poste">
                                    {{ $n1->affectationActuelle?->poste?->libelle ?? 'Agent' }}
                                    @if ($n1->affectationActuelle?->direction)
                                        • {{ $n1->affectationActuelle->direction->libelle }}
                                    @endif
                                </p>
                            </div>

                            <span class="n1-count">
                                <i class="bx bx-user"></i>
                                {{ $agentsDuN1->count() }} agent{{ $agentsDuN1->count() > 1 ? 's' : '' }}
                            </span>
                        </div>

                        {{-- Agents du N+1 --}}
                        <div class="ci-group-body">
                            @if ($agentsDuN1->count() > 0)
                                <div class="ci-team-grid">
                                    @foreach ($agentsDuN1 as $membre)
                                        @include('conges.membre-card', ['membre' => $membre, 'congeEnCours' => $congeEnCours])
                                    @endforeach
                                </div>
                            @else
                                <div class="ci-group-empty">
                                    <i class="bx bx-user-x"></i>
                                    Aucun agent sous la supervision de {{ $n1->prenom }} pour le moment.
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                {{-- Cas : pas de N+1 mais des agents ? (rare) --}}
                @if ($equipesParN1->isEmpty() && $membres->count() > 0)
                    <div class="ci-team-grid">
                        @foreach ($membres as $membre)
                            @include('conges.membre-card', ['membre' => $membre, 'congeEnCours' => $congeEnCours])
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- ====================================================
                 VUE LISTE (à plat)
            ==================================================== --}}
            <div class="ci-view-list">
                <div class="ci-team-grid">
                    @foreach ($membres as $membre)
                        @include('conges.membre-card', ['membre' => $membre, 'congeEnCours' => $congeEnCours])
                    @endforeach
                </div>
            </div>

        </div>
    @else
        <div class="ci-empty">
            <div class="ci-empty-icon">
                <i class="bx bx-group"></i>
            </div>
            <h5>Aucun collaborateur</h5>
            <p>
                Vous n'avez aucun agent sous votre supervision pour le moment.<br>
                Contactez les RH si cela vous semble anormal.
            </p>
        </div>
    @endif

</div>

{{-- @push('scripts') --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('viewToggle');
    const container = document.getElementById('teamContainer');

    if (!toggle || !container) return;

    toggle.addEventListener('click', function (e) {
        const btn = e.target.closest('button[data-view]');
        if (!btn) return;

        // Reset active
        toggle.querySelectorAll('button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const view = btn.dataset.view;
        container.classList.toggle('ci-view-grouped', view === 'grouped');
        container.classList.toggle('ci-view-list',    view === 'list');
    });
});
</script>
{{-- @endpush --}}

@endsection
