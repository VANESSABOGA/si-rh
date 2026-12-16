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
            background: var(--rh-primary);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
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
        /* .ci-kpi::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0;
            width: 4px; background: var(--rh-muted);
        } */
        .ci-kpi:hover {box-shadow: 0 1px 3px rgba(16, 24, 40, .08); }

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

        /* .ci-kpi.total::before    { background: var(--rh-primary); } */
        .ci-kpi.total .ci-kpi-icon { background: var(--rh-primary-light); color: var(--rh-primary); }
        /* .ci-kpi.n1::before       { background: var(--rh-warning); } */
        .ci-kpi.n1 .ci-kpi-icon  { background: rgba(245, 158, 11, .12); color: var(--rh-warning); }
        /* .ci-kpi.rh::before       { background: var(--rh-info); } */
        .ci-kpi.rh .ci-kpi-icon  { background: rgba(13, 110, 253, .08); color: var(--rh-info); }
        /* .ci-kpi.validees::before { background: var(--rh-success); } */
        .ci-kpi.validees .ci-kpi-icon { background: rgba(25, 135, 84, .1); color: var(--rh-success); }
        /* .ci-kpi.rejetees::before { background: var(--rh-danger); } */
        .ci-kpi.rejetees .ci-kpi-icon { background: rgba(220, 53, 69, .08); color: var(--rh-danger); }

        /* TOOLBAR */
        .ci-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }
        .ci-toolbar-title {
            font-size: .9rem; font-weight: 700;
            color: var(--rh-primary); text-transform: uppercase;
            letter-spacing: .04em; display: flex; align-items: center; gap: .5rem;
        }
        .ci-toolbar-title i { color: var(--rh-gold); font-size: 1.15rem; }
        .ci-toolbar-title small {
            font-weight: 500; color: var(--rh-muted);
            font-size: .75rem; text-transform: none; letter-spacing: 0;
        }

        .ci-btn-outline {
            background: #fff; color: var(--rh-muted);
            border: 1px solid var(--rh-border);
            font-weight: 500; padding: .55rem 1.1rem;
            border-radius: 10px; transition: all .2s ease;
            text-decoration: none; display: inline-flex;
            align-items: center; gap: .35rem; font-size: .85rem;
        }
        .ci-btn-outline:hover { background: #f8fafc; color: #334155; }

        .ci-btn-gold {
            background: var(--rh-gold); color: var(--rh-primary);
            border: 1px solid var(--rh-gold);
            font-weight: 700; padding: .55rem 1.1rem;
            border-radius: 10px; transition: all .2s ease;
            font-size: .85rem; text-decoration: none;
            display: inline-flex; align-items: center; gap: .35rem;
        }
        .ci-btn-gold:hover { background: var(--rh-gold-hover); color: var(--rh-primary); }

        /* FILTRES */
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

        /* TABLEAU */
        .ci-table-wrapper {
            background: #fff; border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius); overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }
        .ci-table { width: 100%; margin: 0; border-collapse: collapse; font-size: .85rem; }
        .ci-table thead {
            background: #f8fafc;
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
            padding: .32rem .6rem; border-radius: 8px;
            text-decoration: none; transition: all .2s ease;
            display: inline-flex; align-items: center; gap: .25rem;
        }
        .ci-action-btn-outline:hover { background: #f8fafc; color: var(--rh-primary-dark); }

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

        /* Impression */
        @media print {
            .ci-no-print { display: none !important; }
            body, html { background: #fff !important; }

            .ci-hero {
                background: #033f1f !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                box-shadow: none !important;
            }
            .ci-kpi {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .ci-table { font-size: 10px; }
            .ci-table thead th { background: #f0f0f0 !important; color: #000 !important; }
            .ci-table td:last-child, .ci-table th:last-child { display: none !important; }
            a { text-decoration: none !important; color: #000 !important; }

            @page { size: A4 landscape; margin: 10mm; }
        }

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
    @endphp

    <div class="page-content">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4 ci-no-print">
            <div class="breadcrumb-title pe-3 ci-page-title">CONGÉS — ADMIN</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                            Gestion des congés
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
                        <i class="bx bx-calendar-check" style="color: var(--rh-gold);"></i>
                        Gestion des congés — RH & Admin
                    </h1>
                    <p>Suivi global des demandes de congés et validation finale RH.</p>
                </div>
                <div class="ci-no-print">
                    <a href="{{ route('admin.conges.soldes') }}" class="ci-btn-gold">
                        <i class="bx bx-wallet"></i> Voir les soldes
                    </a>
                </div>
            </div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success mb-4 border-0 rounded-3 ci-no-print">
                <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        {{-- KPI --}}
        <div class="ci-kpi-grid">
            <div class="ci-kpi total">
                <div class="ci-kpi-icon"><i class="bx bx-list-ul"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ $kpis['total'] }}</div>
                    <div class="ci-kpi-label">Total</div>
                </div>
            </div>
            <div class="ci-kpi n1">
                <div class="ci-kpi-icon"><i class="bx bx-time-five"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ $kpis['attente_n1'] }}</div>
                    <div class="ci-kpi-label">Attente N+1</div>
                </div>
            </div>
            <div class="ci-kpi rh">
                <div class="ci-kpi-icon"><i class="bx bx-hourglass"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ $kpis['attente_rh'] }}</div>
                    <div class="ci-kpi-label">Attente RH</div>
                </div>
            </div>
            <div class="ci-kpi validees">
                <div class="ci-kpi-icon"><i class="bx bx-check-double"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ $kpis['validees'] }}</div>
                    <div class="ci-kpi-label">Validées</div>
                </div>
            </div>
            <div class="ci-kpi rejetees">
                <div class="ci-kpi-icon"><i class="bx bx-x-circle"></i></div>
                <div>
                    <div class="ci-kpi-value">{{ $kpis['rejetees'] }}</div>
                    <div class="ci-kpi-label">Rejetées</div>
                </div>
            </div>
        </div>

        {{-- TOOLBAR --}}
        <div class="ci-toolbar ci-no-print">
            <div class="ci-toolbar-title">
                <i class="bx bx-table"></i>
                Liste des demandes
                <small>({{ $demandes->total() }} résultat{{ $demandes->total() > 1 ? 's' : '' }})</small>
            </div>
            <button type="button" onclick="window.print()" class="ci-btn-outline">
                <i class="bx bx-printer"></i> Imprimer
            </button>
        </div>

        {{-- FILTRES --}}
        <form method="GET" class="ci-filters ci-no-print">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label" style="font-size:.75rem; font-weight:600; color:var(--rh-muted);">Recherche</label>
                    <input type="text" name="q" class="form-control"
                           placeholder="Nom, prénom, matricule..."
                           value="{{ $filters['q'] ?? '' }}">
                </div>

                <div class="col-md-2">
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

                <div class="col-md-2">
                    <label class="form-label" style="font-size:.75rem; font-weight:600; color:var(--rh-muted);">Type</label>
                    <select name="type" class="form-select">
                        <option value="">— Tous —</option>
                        @foreach ($types as $t)
                            <option value="{{ $t->id }}" @selected(($filters['type'] ?? '') == $t->id)>{{ $t->libelle }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label" style="font-size:.75rem; font-weight:600; color:var(--rh-muted);">Du</label>
                    <input type="date" name="du" class="form-control" value="{{ $filters['du'] ?? '' }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label" style="font-size:.75rem; font-weight:600; color:var(--rh-muted);">Au</label>
                    <input type="date" name="au" class="form-control" value="{{ $filters['au'] ?? '' }}">
                </div>

                <div class="col-md-1">
                    <button type="submit" class="ci-btn-primary w-100">
                        <i class="bx bx-filter-alt"></i>
                    </button>
                </div>
            </div>

            {{-- @if (array_filter($filters))
                <div class="mt-2">
                    <a href="{{ route('admin.conges.index') }}" class="ci-btn-outline" style="font-size:.78rem; padding:.35rem .75rem;">
                        <i class="bx bx-x"></i> Réinitialiser
                    </a>
                </div>
            @endif --}}
        </form>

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
                            <th>Statut</th>
                            <th>Déposée le</th>
                            <th class="ci-no-print text-end">Actions</th>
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
                                <td>
                                    @php $s = $d->statut; @endphp
                                    @switch($s)
                                        @case(\App\Enums\StatutDemandeConge::EN_ATTENTE_N1)
                                            <span class="ci-badge ci-badge-warn"><i class="bx bx-time-five"></i> Attente N+1</span>
                                            @break
                                        @case(\App\Enums\StatutDemandeConge::VALIDEE_N1)
                                            <span class="ci-badge ci-badge-info"><i class="bx bx-check"></i> Attente RH</span>
                                            @break
                                        @case(\App\Enums\StatutDemandeConge::VALIDEE_RH)
                                            <span class="ci-badge ci-badge-ok"><i class="bx bx-check-double"></i> Validée</span>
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
                                <td>{{ $formaterDateHeure($d->created_at) }}</td>
                                <td class="ci-no-print text-end">
                                    @if ($d->statut === \App\Enums\StatutDemandeConge::VALIDEE_RH)
                                        <a href="{{ route('conges.pdf', ['demande' => $d, 'modele' => 'formulaire']) }}" target="_blank" rel="noopener" class="ci-action-btn-outline me-1" title="Formulaire de demande (PDF)">
                                            <i class="bx bxs-file-pdf"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.conges.show', $d) }}" class="ci-action-btn">
                                        <i class="bx bx-show"></i> Voir
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($demandes->hasPages())
                    <div class="ci-pagination ci-no-print">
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
                <i class="bx bx-folder-open"></i>
                <h5>Aucune demande</h5>
                <p>Aucune demande de congé ne correspond à vos critères.</p>
            </div>
        @endif

    </div>

@endsection
