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
        .ci-hero p  { margin: 0; color: rgba(255, 255, 255, .82); font-size: .85rem; }

        /* KPI CARDS */
        .ci-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem; margin-bottom: 1.5rem;
        }
        .ci-kpi {
            background: #fff; border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius); padding: 1.1rem 1.25rem;
            display: flex; align-items: center; gap: .9rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            position: relative; overflow: hidden;
        }
        .ci-kpi::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0;
            width: 4px; background: var(--rh-primary);
        }
        .ci-kpi-icon {
            width: 42px; height: 42px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.35rem; flex-shrink: 0;
        }
        .ci-kpi-value { font-size: 1.4rem; font-weight: 800; line-height: 1.1; color: var(--rh-primary); }
        .ci-kpi-label {
            font-size: .72rem; color: var(--rh-muted); font-weight: 600;
            text-transform: uppercase; letter-spacing: .04em; margin-top: .15rem;
        }
        .ci-kpi.total .ci-kpi-icon { background: var(--rh-primary-light); color: var(--rh-primary); }
        .ci-kpi.attente::before { background: var(--rh-warning); }
        .ci-kpi.attente .ci-kpi-icon { background: rgba(245, 158, 11, .12); color: var(--rh-warning); }
        .ci-kpi.validees::before { background: var(--rh-success); }
        .ci-kpi.validees .ci-kpi-icon { background: rgba(25, 135, 84, .1); color: var(--rh-success); }
        .ci-kpi.rejetees::before { background: var(--rh-danger); }
        .ci-kpi.rejetees .ci-kpi-icon { background: rgba(220, 53, 69, .08); color: var(--rh-danger); }
        .ci-kpi.jours::before { background: var(--rh-gold); }
        .ci-kpi.jours .ci-kpi-icon { background: var(--rh-gold-light); color: #b97d0c; }

        /* KPI PAR TYPE */
        .ci-type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: .85rem;
            margin-bottom: 1.5rem;
        }
        .ci-type-card {
            background: #fff; border: 1px solid var(--rh-border);
            border-left: 4px solid var(--rh-gold);
            border-radius: 12px; padding: .95rem 1.1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            transition: all .2s ease;
        }
        .ci-type-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(15, 23, 42, .08);
        }
        .ci-type-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: .6rem;
        }
        .ci-type-name {
            font-size: .82rem; font-weight: 700; color: var(--rh-primary);
            margin: 0; line-height: 1.2;
        }
        .ci-type-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: var(--rh-gold-light);
            color: var(--rh-primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.05rem; flex-shrink: 0;
        }
        .ci-type-values {
            display: flex; gap: .85rem; font-size: .72rem;
        }
        .ci-type-value-item {
            display: flex; flex-direction: column;
        }
        .ci-type-value-num {
            font-size: 1.1rem; font-weight: 800; color: var(--rh-primary); line-height: 1;
        }
        .ci-type-value-lbl {
            color: var(--rh-muted); font-size: .65rem;
            text-transform: uppercase; letter-spacing: .03em;
            margin-top: .1rem;
        }

        /* TABLEAU */
        .ci-table-wrapper {
            background: #fff; border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius); overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }
        .ci-table { width: 100%; margin: 0; border-collapse: collapse; font-size: .85rem; }
        .ci-table thead {
            background: linear-gradient(90deg, #f8fafc 0%, #fff 100%);
            border-bottom: 2px solid var(--rh-gold);
        }
        .ci-table thead th {
            color: var(--rh-primary); font-weight: 700;
            font-size: .75rem; text-transform: uppercase;
            letter-spacing: .05em; padding: .85rem 1rem;
            text-align: left; white-space: nowrap;
        }
        .ci-table tbody tr { border-bottom: 1px solid var(--rh-border); transition: background .15s ease; }
        .ci-table tbody tr:hover { background: var(--rh-primary-light); }
        .ci-table tbody tr:last-child { border-bottom: none; }
        .ci-table tbody td { padding: .8rem 1rem; vertical-align: middle; color: #334155; }
        .ci-table .ref {
            font-family: monospace; font-weight: 700;
            color: var(--rh-primary); font-size: .82rem;
        }

        /* Badges */
        .ci-badge {
            font-size: .72rem; font-weight: 600;
            padding: .3rem .7rem; border-radius: 50rem;
            display: inline-flex; align-items: center; gap: .35rem; white-space: nowrap;
        }
        .ci-badge-ok    { background: rgba(25, 135, 84, .1);   color: var(--rh-success); border: 1px solid rgba(25, 135, 84, .25); }
        .ci-badge-ko    { background: rgba(220, 53, 69, .08);  color: var(--rh-danger);  border: 1px solid rgba(220, 53, 69, .2); }
        .ci-badge-warn  { background: rgba(249, 178, 51, .15); color: #b97d0c;          border: 1px solid rgba(249, 178, 51, .4); }
        .ci-badge-info  { background: rgba(13, 110, 253, .08); color: var(--rh-info);   border: 1px solid rgba(13, 110, 253, .2); }
        .ci-badge-muted { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

        .ci-depassement {
            display: inline-flex; align-items: center; gap: .25rem;
            background: rgba(220, 53, 69, .08); color: var(--rh-danger);
            border: 1px solid rgba(220, 53, 69, .25);
            font-size: .7rem; font-weight: 700; padding: .15rem .5rem;
            border-radius: 4px; margin-left: .35rem;
        }

        .ci-action-btn {
            background: var(--rh-primary); color: #fff;
            border: 1px solid var(--rh-primary);
            font-weight: 600; font-size: .75rem;
            padding: .32rem .75rem; border-radius: 8px;
            text-decoration: none; transition: all .2s ease;
            display: inline-flex; align-items: center; gap: .25rem;
        }
        .ci-action-btn:hover { background: var(--rh-primary-dark); color: #fff; }

        /* Filtres */
        .ci-filters {
            background: #fff; border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius); padding: 1rem 1.25rem;
            margin-bottom: 1rem; box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }
        .ci-filters .form-control,
        .ci-filters .form-select {
            font-size: .85rem; border: 1px solid var(--rh-border);
            border-radius: 8px; padding: .5rem .75rem; min-height: 38px;
        }
        .ci-filters .form-control:focus,
        .ci-filters .form-select:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem var(--rh-primary-light);
        }
        .ci-btn-primary {
            background: var(--rh-primary); color: #fff;
            border: 1px solid var(--rh-primary);
            font-weight: 600; padding: .5rem 1.1rem;
            border-radius: 8px; font-size: .85rem;
        }
        .ci-btn-primary:hover { background: var(--rh-primary-dark); color: #fff; }

        /* Section title */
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

        /* Fiche agent */
        .ci-agent-header {
            display: flex; align-items: center; gap: 1rem;
            padding: 1.15rem 1.35rem;
            background: linear-gradient(135deg, rgba(249, 178, 51, .1) 0%, #fff 100%);
            border-left: 4px solid var(--rh-gold);
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }
        .ci-agent-avatar {
            width: 64px; height: 64px;
            border-radius: 50%; object-fit: cover;
            border: 3px solid var(--rh-gold-light);
        }
        .ci-agent-info { flex: 1; min-width: 0; }
        .ci-agent-name {
            font-size: 1.15rem; font-weight: 800; color: var(--rh-primary);
            margin: 0 0 .15rem;
        }
        .ci-agent-meta {
            color: var(--rh-muted); font-size: .82rem; margin: 0;
        }

        .ci-btn-outline {
            background: #fff; color: var(--rh-muted);
            border: 1px solid var(--rh-border);
            font-weight: 500; padding: .55rem 1.1rem;
            border-radius: 10px; text-decoration: none;
            display: inline-flex; align-items: center; gap: .35rem; font-size: .82rem;
        }
        .ci-btn-outline:hover { background: #f8fafc; color: #334155; }

        /* Empty */
        .ci-empty {
            padding: 3rem 1rem; text-align: center; color: var(--rh-muted);
        }
        .ci-empty i { font-size: 3rem; color: #cbd5e1; display: block; margin-bottom: .75rem; }

        .ci-pagination {
            padding: .85rem 1.15rem; border-top: 1px solid var(--rh-border);
            display: flex; justify-content: space-between; align-items: center;
            gap: 1rem; font-size: .78rem; color: var(--rh-muted); flex-wrap: wrap;
        }
        .ci-pagination .pagination { margin: 0; }

        @media (max-width: 768px) {
            .ci-hero { padding: 1.25rem 1.35rem; }
            .ci-hero h1 { font-size: 1.05rem; }
            .ci-table thead th:nth-child(3),
            .ci-table tbody td:nth-child(3),
            .ci-table thead th:nth-child(5),
            .ci-table tbody td:nth-child(5) { display: none; }
        }
    </style>

    @php
        $formaterDate = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '—';
        $mode = $mode ?? 'validation';
    @endphp

    <div class="page-content">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 ci-page-title">CONGÉS</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        @if ($mode === 'agent')
                            <li class="breadcrumb-item">
                                <a href="{{ route('conges.mon-equipe.liste') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                    Mon équipe
                                </a>
                            </li>
                            <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                                Congés de {{ $agent->nom }} {{ $agent->prenom }}
                            </li>
                        @else
                            <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                                Validation des congés
                            </li>
                        @endif
                    </ol>
                </nav>
            </div>
        </div>

        {{-- ============================================================
             MODE 1 : FICHE AGENT + TOUS SES CONGÉS
        ============================================================ --}}
        @if ($mode === 'agent')

            {{-- HERO AGENT --}}
            <div class="ci-hero mb-4">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div>
                        <h1 class="d-flex align-items-center gap-2">
                            <i class="bx bx-calendar" style="color: var(--rh-gold);"></i>
                            Congés de {{ $agent->nom }} {{ $agent->prenom }}
                        </h1>
                        <p>
                            {{ $agent->affectationActuelle?->poste?->libelle ?? 'Agent' }}
                            @if ($agent->affectationActuelle?->direction)
                                — {{ $agent->affectationActuelle->direction->libelle }}
                            @endif
                            — Matricule {{ $agent->matricule }}
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('conges.mon-equipe.liste') }}" class="ci-btn-outline"
                           style="background: rgba(255,255,255,.15); color:#fff; border-color: rgba(255,255,255,.35);">
                            <i class="bx bx-arrow-back"></i> Retour à l'équipe
                        </a>
                    </div>
                </div>
            </div>

            {{-- MESSAGE --}}
            @if (session('success'))
                <div class="alert alert-success mb-4 border-0 rounded-3">
                    <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
                </div>
            @endif

            {{-- KPI GLOBAUX --}}
            <div class="ci-kpi-grid">
                <div class="ci-kpi total">
                    <div class="ci-kpi-icon"><i class="bx bx-list-ul"></i></div>
                    <div>
                        <div class="ci-kpi-value">{{ $kpisGlobaux['total'] }}</div>
                        <div class="ci-kpi-label">Total demandes</div>
                    </div>
                </div>
                <div class="ci-kpi attente">
                    <div class="ci-kpi-icon"><i class="bx bx-hourglass"></i></div>
                    <div>
                        <div class="ci-kpi-value">{{ $kpisGlobaux['attente'] }}</div>
                        <div class="ci-kpi-label">En attente</div>
                    </div>
                </div>
                <div class="ci-kpi validees">
                    <div class="ci-kpi-icon"><i class="bx bx-check-double"></i></div>
                    <div>
                        <div class="ci-kpi-value">{{ $kpisGlobaux['validees'] }}</div>
                        <div class="ci-kpi-label">Validées</div>
                    </div>
                </div>
                <div class="ci-kpi rejetees">
                    <div class="ci-kpi-icon"><i class="bx bx-x-circle"></i></div>
                    <div>
                        <div class="ci-kpi-value">{{ $kpisGlobaux['rejetees'] }}</div>
                        <div class="ci-kpi-label">Rejetées</div>
                    </div>
                </div>
                <div class="ci-kpi jours">
                    <div class="ci-kpi-icon"><i class="bx bx-calendar-check"></i></div>
                    <div>
                        <div class="ci-kpi-value">{{ number_format($kpisGlobaux['jours_valides'], 1) }}</div>
                        <div class="ci-kpi-label">Jours validés</div>
                    </div>
                </div>
            </div>

            {{-- KPI PAR TYPE --}}
            @if ($kpisParType->count() > 0)
                <div class="ci-section-title">
                    <div class="left">
                        <i class="bx bx-pie-chart-alt-2"></i>
                        Répartition par type de congé
                    </div>
                </div>

                <div class="ci-type-grid">
                    @foreach ($kpisParType as $k)
                        <div class="ci-type-card">
                            <div class="ci-type-header">
                                <h6 class="ci-type-name">{{ $k['libelle'] }}</h6>
                                <div class="ci-type-icon">
                                    <i class="bx bx-calendar"></i>
                                </div>
                            </div>
                            <div class="ci-type-values">
                                <div class="ci-type-value-item">
                                    <span class="ci-type-value-num">{{ $k['total'] }}</span>
                                    <span class="ci-type-value-lbl">Total</span>
                                </div>
                                <div class="ci-type-value-item">
                                    <span class="ci-type-value-num" style="color:var(--rh-success);">{{ $k['validees'] }}</span>
                                    <span class="ci-type-value-lbl">Validées</span>
                                </div>
                                <div class="ci-type-value-item">
                                    <span class="ci-type-value-num" style="color:var(--rh-warning);">{{ $k['en_attente'] }}</span>
                                    <span class="ci-type-value-lbl">Attente</span>
                                </div>
                                <div class="ci-type-value-item">
                                    <span class="ci-type-value-num" style="color:var(--rh-danger);">{{ $k['rejetees'] }}</span>
                                    <span class="ci-type-value-lbl">Rejetées</span>
                                </div>
                            </div>
                            <div class="mt-2 pt-2 border-top">
                                <div class="d-flex justify-content-between" style="font-size:.72rem;">
                                    <span class="text-muted">Jours validés</span>
                                    <strong style="color:var(--rh-primary);">
                                        {{ number_format($k['jours_valides'], 1) }} / {{ number_format($k['jours_total'], 1) }}
                                    </strong>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- FILTRES --}}
            <form method="GET" class="ci-filters">
                <input type="hidden" name="agent" value="{{ $agent->id }}">

                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label" style="font-size:.75rem; font-weight:600; color:var(--rh-muted);">Statut</label>
                        <select name="statut" class="form-select">
                            <option value="">— Tous —</option>
                            @foreach ([
                                'EN_ATTENTE_N1' => 'En attente N+1',
                                'VALIDEE_N1'    => 'Validée N+1',
                                'VALIDEE_RH'    => 'Validée RH',
                                'REJETEE_N1'    => 'Rejetée N+1',
                                'REJETEE_RH'    => 'Rejetée RH',
                                'ANNULEE'       => 'Annulée',
                            ] as $k => $lbl)
                                <option value="{{ $k }}" @selected(($filters['statut'] ?? '') === $k)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" style="font-size:.75rem; font-weight:600; color:var(--rh-muted);">Type</label>
                        <select name="type" class="form-select">
                            <option value="">— Tous —</option>
                            @foreach ($types as $t)
                                <option value="{{ $t->id }}" @selected(($filters['type'] ?? '') == $t->id)>{{ $t->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" style="font-size:.75rem; font-weight:600; color:var(--rh-muted);">Année</label>
                        <select name="annee" class="form-select">
                            <option value="">— Toutes —</option>
                            @foreach (range(now()->year - 2, now()->year + 1) as $y)
                                <option value="{{ $y }}" @selected(($filters['annee'] ?? '') == $y)>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="ci-btn-primary">
                            <i class="bx bx-filter-alt me-1"></i> Filtrer
                        </button>
                        @if (array_filter($filters))
                            <a href="{{ route('conges.validation-n1.index', ['agent' => $agent->id]) }}"
                               class="ci-btn-outline ms-1">
                                <i class="bx bx-x"></i> Réinitialiser
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            {{-- TABLEAU DES DEMANDES --}}
            <div class="ci-section-title">
                <div class="left">
                    <i class="bx bx-list-ul"></i>
                    Toutes les demandes
                    <small>({{ $demandes->total() }})</small>
                </div>
            </div>

            @if ($demandes->count() > 0)
                <div class="ci-table-wrapper">
                    <table class="ci-table">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Type</th>
                                <th>Période</th>
                                <th>Jours</th>
                                <th>Statut</th>
                                <th>Déposée le</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($demandes as $d)
                                <tr>
                                    <td class="ref">{{ $d->reference }}</td>
                                    <td>{{ $d->typeConge?->libelle ?? '—' }}</td>
                                    <td>
                                        {{ $formaterDate($d->date_debut) }}
                                        <i class="bx bx-right-arrow-alt mx-1 text-muted"></i>
                                        {{ $formaterDate($d->date_fin) }}
                                    </td>
                                    <td>
                                        <strong>{{ $d->nb_jours }}</strong>
                                        @if ($d->depassement_solde)
                                            <span class="ci-depassement">
                                                <i class="bx bx-error-circle"></i> Dépassement
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($d->statut)
                                            @case(\App\Enums\StatutDemandeConge::EN_ATTENTE_N1)
                                                <span class="ci-badge ci-badge-warn"><i class="bx bx-time-five"></i> En attente N+1</span>
                                                @break
                                            @case(\App\Enums\StatutDemandeConge::VALIDEE_N1)
                                                <span class="ci-badge ci-badge-info"><i class="bx bx-check"></i> Validée N+1</span>
                                                @break
                                            @case(\App\Enums\StatutDemandeConge::VALIDEE_RH)
                                                <span class="ci-badge ci-badge-ok"><i class="bx bx-check-double"></i> Validée RH</span>
                                                @break
                                            @case(\App\Enums\StatutDemandeConge::REJETEE_N1)
                                                <span class="ci-badge ci-badge-ko"><i class="bx bx-x"></i> Rejetée N+1</span>
                                                @break
                                            @case(\App\Enums\StatutDemandeConge::REJETEE_RH)
                                                <span class="ci-badge ci-badge-ko"><i class="bx bx-x"></i> Rejetée RH</span>
                                                @break
                                            @case(\App\Enums\StatutDemandeConge::ANNULEE)
                                                <span class="ci-badge ci-badge-muted"><i class="bx bx-block"></i> Annulée</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($d->created_at)->format('d/m/Y à H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('conges.validation-n1.show', $d) }}" class="ci-action-btn">
                                            <i class="bx bx-show"></i> Voir
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($demandes->hasPages())
                        <div class="ci-pagination">
                            <div>
                                Affichage de <strong>{{ $demandes->firstItem() }}</strong>
                                à <strong>{{ $demandes->lastItem() }}</strong>
                                sur <strong>{{ $demandes->total() }}</strong>
                            </div>
                            <div>{{ $demandes->links() }}</div>
                        </div>
                    @endif
                </div>
            @else
                <div class="ci-empty">
                    <i class="bx bx-calendar-x"></i>
                    <h5 class="fw-bold" style="color: var(--rh-primary);">Aucune demande</h5>
                    <p class="small mb-0">Cet agent n'a aucune demande de congé pour le moment.</p>
                </div>
            @endif

        {{-- ============================================================
             MODE 2 : VALIDATION STANDARD
        ============================================================ --}}
        @else

            <div class="ci-hero mb-4">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div>
                        <h1 class="d-flex align-items-center gap-2">
                            <i class="bx bx-check-shield" style="color: var(--rh-gold);"></i>
                            Validation des congés — Manager
                        </h1>
                        {{-- <p>{{ $demandesEnAttente }} demande(s) en attente de votre validation.</p> --}}
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success mb-4 border-0 rounded-3">
                    <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
                </div>
            @endif

            {{-- TABLEAU DE VALIDATION --}}
            @if ($demandes->count() > 0)
                <div class="ci-table-wrapper">
                    <table class="ci-table">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Collaborateur</th>
                                <th>Type</th>
                                <th>Période</th>
                                <th>Jours</th>
                                <th>Déposée le</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($demandes as $d)
                                <tr>
                                    <td class="ref">{{ $d->reference }}</td>
                                    <td>
                                        <strong>{{ $d->agent?->nom }} {{ $d->agent?->prenom }}</strong>
                                        <br>
                                        <small class="text-muted font-monospace">{{ $d->agent?->matricule }}</small>
                                    </td>
                                    <td>{{ $d->typeConge?->libelle ?? '—' }}</td>
                                    <td>
                                        {{ $formaterDate($d->date_debut) }}
                                        <i class="bx bx-right-arrow-alt mx-1 text-muted"></i>
                                        {{ $formaterDate($d->date_fin) }}
                                    </td>
                                    <td>
                                        <strong>{{ $d->nb_jours }}</strong>
                                        @if ($d->depassement_solde)
                                            <span class="ci-depassement">
                                                <i class="bx bx-error-circle"></i> Dépassement
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($d->created_at)->format('d/m/Y à H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('conges.validation-n1.show', $d) }}" class="ci-action-btn">
                                            <i class="bx bx-show"></i> Traiter
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($demandes->hasPages())
                        <div class="ci-pagination">
                            <div>
                                Affichage de <strong>{{ $demandes->firstItem() }}</strong>
                                à <strong>{{ $demandes->lastItem() }}</strong>
                                sur <strong>{{ $demandes->total() }}</strong>
                            </div>
                            <div>{{ $demandes->links() }}</div>
                        </div>
                    @endif
                </div>
            @else
                <div class="ci-empty">
                    <i class="bx bx-check-circle" style="color: var(--rh-success);"></i>
                    <h5 class="fw-bold" style="color: var(--rh-primary);">Aucune demande en attente</h5>
                    <p class="small mb-0">Vous n'avez aucune demande de congé à valider pour le moment.</p>
                </div>
            @endif

        @endif

    </div>

@endsection
