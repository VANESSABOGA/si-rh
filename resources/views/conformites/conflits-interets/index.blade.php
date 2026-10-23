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

        .ci-page-title {
            color: var(--rh-primary);
            font-weight: 700;
        }

        /* ============================================================
                   HERO
                ============================================================ */
        .ci-hero {
            border-radius: var(--rh-radius);
            padding: 1.6rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
        }

        .ci-hero h1 {
            color: #fff;
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0 0 .35rem;
        }

        .ci-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .82);
            font-size: .85rem;
        }

        .ci-hero-actions {
            display: flex;
            gap: .6rem;
            flex-wrap: wrap;
        }

        .ci-btn-gold {
            background: whitesmoke;
            color: var(--rh-primary);
            border: 1px solid var(--rh-gold);
            font-weight: 200;
            padding: .65rem 1.35rem;
            border-radius: 10px;
            transition: all .2s ease;
            font-size: .88rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
        }

        .ci-btn-gold:hover {
            background: var(--rh-gold-hover);
            color: var(--rh-primary);
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(249, 178, 51, .3);
        }

        /* ============================================================
                   KPI CARDS
                ============================================================ */
        .ci-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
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
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            transition: all .2s ease;
            position: relative;
            overflow: hidden;
        }

        .ci-kpi::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--rh-muted);
        }

        .ci-kpi:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(15, 23, 42, .08);
        }

        .ci-kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .ci-kpi-body {
            flex: 1;
            min-width: 0;
        }

        .ci-kpi-value {
            font-size: 1.4rem;
            font-weight: 800;
            line-height: 1.1;
            color: var(--rh-primary);
        }

        .ci-kpi-label {
            font-size: .72rem;
            color: var(--rh-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-top: .15rem;
        }

        .ci-kpi.total::before {
            /* background: var(--rh-primary); */
        }

        .ci-kpi.total .ci-kpi-icon {
            background: var(--rh-primary-light);
            color: var(--rh-primary);
        }

        .ci-kpi.attente::before {
            background: var(--rh-info);
        }

        .ci-kpi.attente .ci-kpi-icon {
            background: rgba(13, 110, 253, .08);
            color: var(--rh-info);
        }

        .ci-kpi.validees::before {
            background: var(--rh-success);
        }

        .ci-kpi.validees .ci-kpi-icon {
            background: rgba(25, 135, 84, .1);
            color: var(--rh-success);
        }

        .ci-kpi.rejetees::before {
            background: var(--rh-danger);
        }

        .ci-kpi.rejetees .ci-kpi-icon {
            background: rgba(220, 53, 69, .08);
            color: var(--rh-danger);
        }

        /* ============================================================
                   TOOLBAR
                ============================================================ */
        .ci-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .ci-toolbar-title {
            font-size: .9rem;
            font-weight: 700;
            color: var(--rh-primary);
            text-transform: uppercase;
            letter-spacing: .04em;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .ci-toolbar-title i {
            color: var(--rh-gold);
            font-size: 1.15rem;
        }

        .ci-toolbar-title small {
            font-weight: 500;
            color: var(--rh-muted);
            font-size: .75rem;
            text-transform: none;
            letter-spacing: 0;
        }

        .ci-btn-outline {
            background: #fff;
            color: var(--rh-muted);
            border: 1px solid var(--rh-border);
            font-weight: 500;
            padding: .55rem 1.1rem;
            border-radius: 10px;
            transition: all .2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-size: .85rem;
        }

        .ci-btn-outline:hover {
            background: #f8fafc;
            color: #334155;
        }

        /* ============================================================
                   TABLEAU
                ============================================================ */
        .ci-table-wrapper {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }

        .ci-table {
            width: 100%;
            margin: 0;
            border-collapse: collapse;
            font-size: .85rem;
        }

        .ci-table thead {
            background: linear-gradient(90deg, #f8fafc 0%, #fff 100%);
            border-bottom: 2px solid var(--rh-gold);
        }

        .ci-table thead th {
            color: var(--rh-primary);
            font-weight: 700;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            padding: .85rem 1rem;
            text-align: left;
            white-space: nowrap;
        }

        .ci-table tbody tr {
            border-bottom: 1px solid var(--rh-border);
            transition: background .15s ease;
        }

        .ci-table tbody tr:hover {
            background: var(--rh-primary-light);
        }

        .ci-table tbody tr:last-child {
            border-bottom: none;
        }

        .ci-table tbody td {
            padding: .8rem 1rem;
            vertical-align: middle;
            color: #334155;
        }

        .ci-table .ref {
            font-family: monospace;
            font-weight: 700;
            color: var(--rh-primary);
            font-size: .82rem;
        }

        /* Badges */
        .ci-badge {
            font-size: .72rem;
            font-weight: 600;
            padding: .3rem .7rem;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            white-space: nowrap;
        }

        .ci-badge-ok {
            background: rgba(25, 135, 84, .1);
            color: var(--rh-success);
            border: 1px solid rgba(25, 135, 84, .25);
        }

        .ci-badge-ko {
            background: rgba(220, 53, 69, .08);
            color: var(--rh-danger);
            border: 1px solid rgba(220, 53, 69, .2);
        }

        .ci-badge-warn {
            background: rgba(249, 178, 51, .15);
            color: #b97d0c;
            border: 1px solid rgba(249, 178, 51, .4);
        }

        .ci-badge-info {
            background: rgba(13, 110, 253, .08);
            color: var(--rh-info);
            border: 1px solid rgba(13, 110, 253, .2);
        }

        /* Tags nature */
        .ci-tag {
            display: inline-block;
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            border: 1px solid rgba(3, 63, 31, .15);
            font-size: .68rem;
            font-weight: 600;
            padding: .15rem .5rem;
            border-radius: 5px;
            margin: .1rem .15rem .1rem 0;
        }

        /* Action */
        .ci-action-btn {
            background: var(--rh-primary);
            color: #fff;
            border: 1px solid var(--rh-primary);
            font-weight: 600;
            font-size: .75rem;
            padding: .32rem .75rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all .2s ease;
            display: inline-flex;
            align-items: center;
            gap: .25rem;
        }

        .ci-action-btn:hover {
            background: var(--rh-primary-dark);
            color: #fff;
        }

        .ci-action-btn-outline {
            background: #fff;
            color: var(--rh-primary);
            border: 1px solid var(--rh-border);
            font-weight: 600;
            font-size: .75rem;
            padding: .32rem .75rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all .2s ease;
            display: inline-flex;
            align-items: center;
            gap: .25rem;
        }

        .ci-action-btn-outline:hover {
            background: var(--rh-primary-light);
            border-color: var(--rh-primary);
            color: var(--rh-primary);
        }

        /* Pagination */
        .ci-pagination {
            padding: .85rem 1.15rem;
            border-top: 1px solid var(--rh-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            font-size: .78rem;
            color: var(--rh-muted);
            flex-wrap: wrap;
        }

        .ci-pagination .pagination {
            margin: 0;
        }

        /* Empty state */
        .ci-empty {
            padding: 3rem 1rem;
            text-align: center;
            color: var(--rh-muted);
        }

        .ci-empty i {
            font-size: 3rem;
            color: #cbd5e1;
            display: block;
            margin-bottom: .75rem;
        }

        .ci-empty h5 {
            color: var(--rh-primary);
            font-weight: 700;
            margin-bottom: .5rem;
        }

        .ci-empty p {
            font-size: .88rem;
            margin-bottom: 1.25rem;
        }

        /* ============================================================
                   RESPONSIVE
                ============================================================ */
        @media (max-width: 768px) {
            .ci-hero {
                padding: 1.25rem 1.35rem;
            }

            .ci-hero h1 {
                font-size: 1.05rem;
            }

            .ci-hero-actions {
                width: 100%;
            }

            .ci-hero-actions .ci-btn-gold {
                flex: 1;
                justify-content: center;
            }

            .ci-table thead th:nth-child(4),
            .ci-table tbody td:nth-child(4),
            .ci-table thead th:nth-child(5),
            .ci-table tbody td:nth-child(5) {
                display: none;
            }
        }

        /* ============================================================
                   IMPRESSION
                ============================================================ */
        @media print {
            .ci-no-print {
                display: none !important;
            }

            body,
            html {
                background: #fff !important;
            }

            .ci-hero {
                background: #033f1f !important;
                color: #fff !important;
                border-bottom-color: #F9B233 !important;
                box-shadow: none !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .ci-kpi {
                border: 1px solid #ddd !important;
                box-shadow: none !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .ci-table {
                font-size: 10px;
            }

            .ci-table thead th {
                background: #f0f0f0 !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .ci-table .ci-badge,
            .ci-table .ci-tag {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .ci-table td:last-child,
            .ci-table th:last-child {
                display: none !important;
            }

            a {
                text-decoration: none !important;
                color: #000 !important;
            }

            @page {
                size: A4 landscape;
                margin: 10mm;
            }
        }
    </style>

    @php
        $formaterDateHeure = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y à H:i') : '—';

        $total = $declarations->total();
        $attente = 0;
        $validees = 0;
        $rejetees = 0;

        foreach ($declarations as $d) {
            if (in_array($d->statut, ['SOUMISE', 'MODIFIEE'])) {
                $attente++;
            } elseif ($d->statut === 'VALIDEE') {
                $validees++;
            } elseif ($d->statut === 'REJETEE') {
                $rejetees++;
            }
        }
    @endphp

    <div class="page-content">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4 ci-no-print">
            <div class="breadcrumb-title pe-3 ci-page-title">CONFORMITÉ</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                            Mes déclarations de conflits d'intérêts
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- HERO --}}
        <div class="ci-hero mb-4">
            <div
                class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                <div>
                    <h1 class="d-flex align-items-center gap-2">
                        <i class="bx bx-shield-quarter" style="color: var(--rh-gold);"></i>
                        Mes déclarations de conflits d'intérêts
                    </h1>
                    <p>
                        Retrouvez ici l'historique de vos déclarations et leur statut de traitement.
                    </p>
                </div>
                <div class="ci-hero-actions ci-no-print">
                    <a href="{{ route('conflits.accueilForm') }}" class="ci-btn-gold">
                        <i class="bx bx-plus"></i> Nouvelle déclaration
                    </a>
                </div>
            </div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success mb-4 border-0 rounded-3 ci-no-print" role="alert">
                <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger mb-4 border-0 rounded-3 ci-no-print" role="alert">
                <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        {{-- KPI --}}
        <div class="ci-kpi-grid" hidden>
            <div class="ci-kpi total">
                <div class="ci-kpi-icon"><i class="bx bx-list-ul"></i></div>
                <div class="ci-kpi-body">
                    <div class="ci-kpi-value">{{ $total }}</div>
                    <div class="ci-kpi-label">Total</div>
                </div>
            </div>

            <div class="ci-kpi attente">
                <div class="ci-kpi-icon"><i class="bx bx-time-five"></i></div>
                <div class="ci-kpi-body">
                    <div class="ci-kpi-value">{{ $attente }}</div>
                    <div class="ci-kpi-label">En attente</div>
                </div>
            </div>

            <div class="ci-kpi validees">
                <div class="ci-kpi-icon"><i class="bx bx-check-double"></i></div>
                <div class="ci-kpi-body">
                    <div class="ci-kpi-value">{{ $validees }}</div>
                    <div class="ci-kpi-label">Validées</div>
                </div>
            </div>

            <div class="ci-kpi rejetees">
                <div class="ci-kpi-icon"><i class="bx bx-x-circle"></i></div>
                <div class="ci-kpi-body">
                    <div class="ci-kpi-value">{{ $rejetees }}</div>
                    <div class="ci-kpi-label">Rejetées</div>
                </div>
            </div>
        </div>

        {{-- TOOLBAR --}}
        <div class="ci-toolbar ci-no-print">
            <div class="ci-toolbar-title">
                <i class="bx bx-table"></i>
                Mes déclarations
                <small>({{ $declarations->total() }} au total)</small>
            </div>

            <button type="button" onclick="window.print()" class="ci-btn-outline">
                <i class="bx bx-printer"></i> Imprimer
            </button>
        </div>

        {{-- TABLEAU --}}
        @if ($declarations->count() > 0)
            <div class="ci-table-wrapper">
                <table class="ci-table">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Date</th>
                            <th>Réponse</th>
                            <th>Nature</th>
                            <th>Statut</th>
                            <th class="ci-no-print text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($declarations as $d)
                            <tr>
                                <td class="ref">{{ $d->reference }}</td>
                                <td>{{ $formaterDateHeure($d->date_soumission) }}</td>
                                <td>
                                    @if ($d->reponse_q1 === 'OUI')
                                        <span class="ci-badge ci-badge-ko">
                                            <i class="bx bx-error-circle"></i> Conflit
                                        </span>
                                    @else
                                        <span class="ci-badge ci-badge-ok">
                                            <i class="bx bx-check-circle"></i> Aucun
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($d->reponse_q1 === 'OUI' && count($d->nature_labels ?? []) > 0)
                                        @foreach ($d->nature_labels as $label)
                                            <span class="ci-tag">{{ $label }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted" style="font-size:.78rem;">—</span>
                                    @endif
                                </td>
                                <td>
                                    @switch($d->statut)
                                        @case('SOUMISE')
                                            <span class="ci-badge ci-badge-info"><i class="bx bx-send"></i> Soumise</span>
                                        @break

                                        @case('MODIFIEE')
                                            <span class="ci-badge ci-badge-warn"><i class="bx bx-edit"></i> Modifiée</span>
                                        @break

                                        @case('VALIDEE')
                                            <span class="ci-badge ci-badge-ok"><i class="bx bx-check-double"></i> Validée</span>
                                        @break

                                        @case('REJETEE')
                                            <span class="ci-badge ci-badge-ko"><i class="bx bx-x"></i> Rejetée</span>
                                        @break

                                        @default
                                            <span class="ci-badge ci-badge-info">{{ $d->statut }}</span>
                                    @endswitch
                                </td>
                                <td class="ci-no-print text-end">
                                    <div class="d-flex justify-content-end gap-1 flex-wrap">


                                        <a href="{{ route('conflits.accuse.pdf', $d) }}" class="ci-action-btn-outline"
                                            title="Accusé de réception PDF">
                                            <i class="bx bx-download"></i>
                                        </a>
                                        @if (in_array($d->statut, ['SOUMISE', 'MODIFIEE']))
                                            <a href="{{ route('conflits.edit', $d) }}" class="ci-action-btn-outline"
                                                title="Modifier">
                                                <i class="bx bx-edit"></i>Modifier
                                            </a>
                                        @endif

                                        <a href="{{ route('conflits.show', $d) }}" class="ci-action-btn"
                                            title="Voir le détail">
                                            <i class="bx bx-show"></i> Voir
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Pagination --}}
                @if ($declarations->hasPages())
                    <div class="ci-pagination ci-no-print">
                        <div>
                            Affichage de <strong>{{ $declarations->firstItem() }}</strong>
                            à <strong>{{ $declarations->lastItem() }}</strong>
                            sur <strong>{{ $declarations->total() }}</strong>
                        </div>
                        <div>{{ $declarations->links() }}</div>
                    </div>
                @endif
            </div>
        @else
            {{-- Empty state --}}
            <div class="ci-empty">
                <i class="bx bx-file-blank"></i>
                <h5>Aucune déclaration pour le moment</h5>
                <p>
                    Vous n'avez encore soumis aucune déclaration de conflit d'intérêts.
                </p>
                <a href="{{ route('conflits.accueilForm') }}" class="ci-btn-gold ci-no-print">
                    <i class="bx bx-plus"></i> Faire ma première déclaration
                </a>
            </div>
        @endif

    </div>

@endsection
