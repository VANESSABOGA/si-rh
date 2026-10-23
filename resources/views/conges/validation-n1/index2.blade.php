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
            padding: 1.6rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                        linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
        }
        .ci-hero h1 { color: #fff; font-size: 1.25rem; font-weight: 700; margin: 0 0 .35rem; }
        .ci-hero p  { margin: 0; color: rgba(255, 255, 255, .82); font-size: .85rem; }

        /* KPI */
        .ci-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .ci-kpi {
            background: #fff; border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius); padding: 1.1rem 1.25rem;
            display: flex; align-items: center; gap: .9rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            transition: all .2s ease; position: relative; overflow: hidden;
        }
        .ci-kpi::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0;
            width: 4px; background: var(--rh-muted);
        }
        .ci-kpi:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(15, 23, 42, .08); }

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

        .ci-kpi.total::before    { background: var(--rh-primary); }
        .ci-kpi.total .ci-kpi-icon { background: var(--rh-primary-light); color: var(--rh-primary); }
        .ci-kpi.urgent::before   { background: var(--rh-danger); }
        .ci-kpi.urgent .ci-kpi-icon { background: rgba(220, 53, 69, .08); color: var(--rh-danger); }
        .ci-kpi.proche::before   { background: var(--rh-warning); }
        .ci-kpi.proche .ci-kpi-icon { background: rgba(245, 158, 11, .12); color: var(--rh-warning); }
        .ci-kpi.depassement::before { background: var(--rh-danger); }
        .ci-kpi.depassement .ci-kpi-icon { background: rgba(220, 53, 69, .08); color: var(--rh-danger); }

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
        .ci-badge-warn  { background: rgba(249, 178, 51, .15); color: #b97d0c; border: 1px solid rgba(249, 178, 51, .4); }
        .ci-badge-ko    { background: rgba(220, 53, 69, .08);  color: var(--rh-danger);  border: 1px solid rgba(220, 53, 69, .2); }
        .ci-badge-info  { background: rgba(13, 110, 253, .08); color: var(--rh-info);   border: 1px solid rgba(13, 110, 253, .2); }
        .ci-badge-ok    { background: rgba(25, 135, 84, .1);   color: var(--rh-success); border: 1px solid rgba(25, 135, 84, .25); }

        /* Urgence */
        .ci-urgence {
            display: inline-flex; align-items: center; gap: .25rem;
            font-size: .7rem; font-weight: 700;
            padding: .15rem .5rem; border-radius: 4px;
            margin-left: .35rem;
        }
        .ci-urgence.urgent { background: rgba(220, 53, 69, .1); color: var(--rh-danger); }
        .ci-urgence.proche { background: rgba(245, 158, 11, .12); color: #b97d0c; }

        /* Dépassement */
        .ci-depassement {
            display: inline-flex; align-items: center; gap: .25rem;
            background: rgba(220, 53, 69, .08); color: var(--rh-danger);
            border: 1px solid rgba(220, 53, 69, .25);
            font-size: .7rem; font-weight: 700; padding: .15rem .5rem;
            border-radius: 4px; margin-left: .35rem;
        }

        /* Actions */
        .ci-action-btn {
            background: var(--rh-primary); color: #fff;
            border: 1px solid var(--rh-primary);
            font-weight: 600; font-size: .75rem;
            padding: .32rem .75rem; border-radius: 8px;
            text-decoration: none; transition: all .2s ease;
            display: inline-flex; align-items: center; gap: .25rem;
        }
        .ci-action-btn:hover { background: var(--rh-primary-dark); color: #fff; }

        .ci-action-btn-outline {
            background: #fff; color: var(--rh-primary);
            border: 1px solid var(--rh-border);
            font-weight: 600; font-size: .75rem;
            padding: .32rem .75rem; border-radius: 8px;
            text-decoration: none; transition: all .2s ease;
            display: inline-flex; align-items: center; gap: .25rem;
        }
        .ci-action-btn-outline:hover {
            background: var(--rh-primary-light);
            border-color: var(--rh-primary);
            color: var(--rh-primary);
        }

        /* Empty state */
        .ci-empty {
            padding: 3rem 1rem; text-align: center; color: var(--rh-muted);
        }
        .ci-empty i { font-size: 3rem; color: #cbd5e1; display: block; margin-bottom: .75rem; }
        .ci-empty h5 { color: var(--rh-primary); font-weight: 700; margin-bottom: .5rem; }
        .ci-empty p  { font-size: .88rem; }

        /* Pagination */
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
            .ci-table thead th:nth-child(4),
            .ci-table tbody td:nth-child(4) { display: none; }
        }
    </style>

    @php
        $formaterDate      = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '—';
        $formaterDateHeure = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y à H:i') : '—';

        // KPIs calculés sur la page courante (à déplacer dans le controller pour des KPIs globaux)
        $urgentes = 0; $proches = 0; $depassements = 0;
        $today = now()->startOfDay();

        foreach ($demandes as $d) {
            if (! $d->date_debut) continue;
            $joursRestants = $today->diffInDays($d->date_debut, false);

            if ($joursRestants <= 3 && $joursRestants >= 0) $urgentes++;
            elseif ($joursRestants <= 7 && $joursRestants > 3) $proches++;

            if ($d->depassement_solde) $depassements++;
        }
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
                        <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                            Validation manager (N+1)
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
                        <i class="bx bx-check-shield" style="color: var(--rh-gold);"></i>
                        Validation des congés — Manager (N+1)
                    </h1>
                    <p>Demandes de vos collaborateurs en attente de validation.</p>
                </div>
            </div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success mb-4 border-0 rounded-3">
                <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        {{-- KPI --}}
        <div class="ci-kpi-grid">
            <div class="ci-kpi total">
                <div class="ci-kpi-icon"><i class="bx bx-list-ul"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ $demandes->total() }}</div>
                    <div class="ci-kpi-label">À valider</div>
                </div>
            </div>
            <div class="ci-kpi urgent">
                <div class="ci-kpi-icon"><i class="bx bx-alarm-exclamation"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ $urgentes }}</div>
                    <div class="ci-kpi-label">Urgentes (≤ 3 j)</div>
                </div>
            </div>
            <div class="ci-kpi proche">
                <div class="ci-kpi-icon"><i class="bx bx-time-five"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ $proches }}</div>
                    <div class="ci-kpi-label">Proches (≤ 7 j)</div>
                </div>
            </div>
            <div class="ci-kpi depassement">
                <div class="ci-kpi-icon"><i class="bx bx-error-circle"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ $depassements }}</div>
                    <div class="ci-kpi-label">Dépassements</div>
                </div>
            </div>
        </div>

        {{-- TABLEAU --}}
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
                            @php
                                $joursRestants = $d->date_debut
                                    ? now()->startOfDay()->diffInDays($d->date_debut, false)
                                    : null;
                                $urgent = $joursRestants !== null && $joursRestants <= 3 && $joursRestants >= 0;
                                $proche = $joursRestants !== null && $joursRestants <= 7 && $joursRestants > 3;
                            @endphp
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

                                    @if ($urgent)
                                        <span class="ci-urgence urgent" title="Commence dans moins de 3 jours">
                                            <i class="bx bx-alarm-exclamation"></i> Urgent
                                        </span>
                                    @elseif ($proche)
                                        <span class="ci-urgence proche" title="Commence dans moins de 7 jours">
                                            <i class="bx bx-time-five"></i> Bientôt
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $d->nb_jours }}</strong>
                                    @if ($d->depassement_solde)
                                        <span class="ci-depassement" title="Dépasse le solde disponible">
                                            <i class="bx bx-error-circle"></i> Dépassement
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $formaterDateHeure($d->created_at) }}</td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('conges.validation-n1.show', $d) }}" class="ci-action-btn">
                                            <i class="bx bx-show"></i> Traiter
                                        </a>
                                    </div>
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
                <h5>Aucune demande en attente</h5>
                <p>Vous n'avez aucune demande de congé à valider pour le moment.</p>
            </div>
        @endif

    </div>

@endsection
