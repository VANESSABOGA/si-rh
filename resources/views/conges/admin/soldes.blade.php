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

        .ci-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem; margin-bottom: 1.5rem;
        }
        .ci-kpi {
            background: #fff; border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius); padding: 1.1rem 1.25rem;
            display: flex; align-items: center; gap: .9rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            position: relative; overflow: hidden;
        }
        /* .ci-kpi::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0;
            width: 4px; background: var(--rh-primary);
        } */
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
        .ci-kpi.utilise::before { background: var(--rh-warning); }
        .ci-kpi.utilise .ci-kpi-icon { background: rgba(245, 158, 11, .12); color: var(--rh-warning); }
        .ci-kpi.restant::before { background: var(--rh-success); }
        .ci-kpi.restant .ci-kpi-icon { background: rgba(25, 135, 84, .1); color: var(--rh-success); }
        .ci-kpi.reporte::before { background: var(--rh-info); }
        .ci-kpi.reporte .ci-kpi-icon { background: rgba(13, 110, 253, .08); color: var(--rh-info); }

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
            border-radius: 8px; transition: all .2s ease;
            font-size: .85rem;
        }
        .ci-btn-primary:hover { background: var(--rh-primary-dark); color: #fff; }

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

        .ci-progress {
            height: 6px; background: #e5e9ef;
            border-radius: 50rem; overflow: hidden;
            min-width: 80px;
        }
        .ci-progress-bar {
            height: 100%; border-radius: 50rem; transition: width .3s ease;
        }

        .ci-btn-edit {
            background: #fff; color: var(--rh-primary);
            border: 1px solid var(--rh-border);
            font-weight: 600; font-size: .75rem;
            padding: .32rem .75rem; border-radius: 8px;
            text-decoration: none; transition: all .2s ease;
            display: inline-flex; align-items: center; gap: .25rem;
            cursor: pointer;
        }
        .ci-btn-edit:hover {
            background: var(--rh-primary-light);
            border-color: var(--rh-primary);
            color: var(--rh-primary);
        }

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

        /* Modal */
        .ci-modal-overlay {
            position: fixed; inset: 0; background: rgba(15, 23, 42, .6);
            backdrop-filter: blur(4px); z-index: 9999;
            display: flex; align-items: center; justify-content: center;
            padding: 1.5rem;
        }
        .ci-modal {
            background: #fff; border-radius: var(--rh-radius);
            max-width: 480px; width: 100%;
            box-shadow: 0 25px 50px rgba(0, 0, 0, .25);
            overflow: hidden;
        }
        .ci-modal-header {
            padding: 1rem 1.35rem; border-bottom: 1px solid var(--rh-border);
            display: flex; justify-content: space-between; align-items: center;
        }
        .ci-modal-header h6 {
            margin: 0; color: var(--rh-primary); font-weight: 700;
        }
        .ci-modal-body { padding: 1.35rem; }
        .ci-modal-footer {
            padding: .85rem 1.35rem; border-top: 1px solid var(--rh-border);
            display: flex; justify-content: flex-end; gap: .5rem;
        }
    </style>

    @php
        $formaterDate = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '—';

        // KPIs
        $totalInitial  = $soldes->sum('solde_initial');
        $totalUtilise  = $soldes->sum('solde_utilise');
        $totalReporte  = $soldes->sum('solde_reporte');
        $totalRestant  = $soldes->sum(fn($s) => $s->solde_restant);
    @endphp

    <div class="page-content">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 ci-page-title">CONGÉS — ADMIN</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.conges.index') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                Gestion des congés
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                            Soldes {{ $annee }}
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
                        <i class="bx bx-wallet" style="color: var(--rh-gold);"></i>
                        Soldes de congés — {{ $annee }}
                    </h1>
                    <p>Suivi des soldes par agent et par type de congé.</p>
                </div>
                <div>
                    <a href="{{ route('admin.conges.index') }}" class="btn"
                       style="background: rgba(255,255,255,.15); color:#fff; border:1px solid rgba(255,255,255,.35); font-weight:600; padding:.55rem 1.1rem; border-radius:10px; font-size:.85rem;">
                        <i class="bx bx-arrow-back"></i> Demandes
                    </a>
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
                    <div class="ci-kpi-value">{{ number_format($totalInitial, 1) }}</div>
                    <div class="ci-kpi-label">Initial total</div>
                </div>
            </div>
            <div class="ci-kpi utilise">
                <div class="ci-kpi-icon"><i class="bx bx-minus-circle"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ number_format($totalUtilise, 1) }}</div>
                    <div class="ci-kpi-label">Jours utilisés</div>
                </div>
            </div>
            <div class="ci-kpi restant">
                <div class="ci-kpi-icon"><i class="bx bx-check-circle"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ number_format($totalRestant, 1) }}</div>
                    <div class="ci-kpi-label">Jours restants</div>
                </div>
            </div>
            <div class="ci-kpi reporte">
                <div class="ci-kpi-icon"><i class="bx bx-revision"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ number_format($totalReporte, 1) }}</div>
                    <div class="ci-kpi-label">Jours reportés</div>
                </div>
            </div>
        </div>

        {{-- FILTRES --}}
        <form method="GET" class="ci-filters">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label" style="font-size:.75rem; font-weight:600; color:var(--rh-muted);">Année</label>
                    <select name="annee" class="form-select">
                        @foreach (range(now()->year - 2, now()->year + 1) as $y)
                            <option value="{{ $y }}" @selected(($annee ?? now()->year) == $y)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:.75rem; font-weight:600; color:var(--rh-muted);">Type de congé</label>
                    <select name="type" class="form-select">
                        <option value="">— Tous les types —</option>
                        @foreach ($types as $t)
                            <option value="{{ $t->id }}" @selected(($filters['type'] ?? '') == $t->id)>{{ $t->libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="ci-btn-primary">
                        <i class="bx bx-filter-alt me-1"></i> Filtrer
                    </button>
                    <a href="{{ route('admin.conges.soldes') }}" class="ci-btn-edit ms-1">
                        <i class="bx bx-x"></i> Réinitialiser
                    </a>
                </div>
            </div>
        </form>

        {{-- TABLEAU --}}
        @if ($soldes->count() > 0)
            <div class="ci-table-wrapper">
                <table class="ci-table">
                    <thead>
                        <tr>
                            <th>Agent</th>
                            <th>Matricule</th>
                            <th>Type</th>
                            <th>Initial</th>
                            <th>Reporté</th>
                            <th>Utilisé</th>
                            <th>Restant</th>
                            <th style="width:120px;">Consommation</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($soldes as $s)
                            @php
                                $total = (float) ($s->solde_initial + $s->solde_reporte);
                                $utilise = (float) $s->solde_utilise;
                                $restant = (float) $s->solde_restant;
                                $pct = $total > 0 ? min(100, round(($utilise / $total) * 100)) : 0;

                                $barColor = $pct < 50 ? 'var(--rh-success)'
                                          : ($pct < 85 ? 'var(--rh-warning)'
                                          : 'var(--rh-danger)');
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $s->employe?->nom }} {{ $s->employe?->prenom }}</strong>
                                </td>
                                <td class="font-monospace small text-muted">{{ $s->employe?->matricule ?? '—' }}</td>
                                <td>
                                    <span style="font-size:.82rem;">{{ $s->typeConge?->libelle ?? '—' }}</span>
                                </td>
                                <td>{{ number_format($s->solde_initial, 1) }}</td>
                                <td>{{ number_format($s->solde_reporte, 1) }}</td>
                                <td>{{ number_format($s->solde_utilise, 1) }}</td>
                                <td>
                                    <strong style="color: {{ $restant < 0 ? 'var(--rh-danger)' : 'var(--rh-primary)' }};">
                                        {{ number_format($restant, 1) }}
                                    </strong>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="ci-progress flex-grow-1">
                                            <div class="ci-progress-bar"
                                                 style="width:{{ $pct }}%; background: {{ $barColor }};"></div>
                                        </div>
                                        <small class="text-muted" style="min-width:32px;">{{ $pct }}%</small>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <button type="button"
                                            class="ci-btn-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalSolde{{ $s->id }}">
                                        <i class="bx bx-edit"></i> Modifier
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Pagination --}}
                @if ($soldes->hasPages())
                    <div class="ci-pagination">
                        <div>
                            Affichage de <strong>{{ $soldes->firstItem() }}</strong>
                            à <strong>{{ $soldes->lastItem() }}</strong>
                            sur <strong>{{ $soldes->total() }}</strong>
                        </div>
                        <div>{{ $soldes->links() }}</div>
                    </div>
                @endif
            </div>

            {{-- Modales de modification --}}
            @foreach ($soldes as $s)
                <div class="modal fade" id="modalSolde{{ $s->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border-radius: var(--rh-radius); border: none;">
                            <form action="{{ route('admin.conges.soldes.update', $s) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <div class="modal-header" style="border-bottom: 1px solid var(--rh-border);">
                                    <h6 class="modal-title" style="color: var(--rh-primary); font-weight:700;">
                                        <i class="bx bx-edit"></i>
                                        Modifier le solde — {{ $s->employe?->nom }} {{ $s->employe?->prenom }}
                                    </h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Type de congé</label>
                                        <input type="text" class="form-control" value="{{ $s->typeConge?->libelle }}" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Année</label>
                                        <input type="text" class="form-control" value="{{ $s->annee }}" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="solde_initial_{{ $s->id }}" class="form-label small fw-bold">
                                            Solde initial
                                        </label>
                                        <input type="number"
                                               step="0.5"
                                               min="0"
                                               max="365"
                                               name="solde_initial"
                                               id="solde_initial_{{ $s->id }}"
                                               class="form-control"
                                               value="{{ $s->solde_initial }}"
                                               required>
                                    </div>
                                    <div class="mb-0">
                                        <label for="solde_reporte_{{ $s->id }}" class="form-label small fw-bold">
                                            Solde reporté
                                        </label>
                                        <input type="number"
                                               step="0.5"
                                               min="0"
                                               max="365"
                                               name="solde_reporte"
                                               id="solde_reporte_{{ $s->id }}"
                                               class="form-control"
                                               value="{{ $s->solde_reporte }}"
                                               required>
                                    </div>
                                </div>

                                <div class="modal-footer" style="border-top: 1px solid var(--rh-border);">
                                    <button type="button" class="ci-btn-edit" data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="ci-btn-primary">
                                        <i class="bx bx-save me-1"></i> Enregistrer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="ci-empty">
                <i class="bx bx-folder-open"></i>
                <h5 class="fw-bold" style="color: var(--rh-primary);">Aucun solde trouvé</h5>
                <p class="small mb-0">Aucun solde pour l'année {{ $annee }} et les filtres sélectionnés.</p>
            </div>
        @endif

    </div>

    {{-- Bootstrap JS pour les modales --}}
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

@endsection
