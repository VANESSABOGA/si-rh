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
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
            --rh-radius: 14px;
        }

        .cf-page { padding: .5rem 0 2rem; }

        /* HERO */
        .cf-hero {
            border-radius: var(--rh-radius);
            padding: 1.75rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .28) 0, transparent 38%),
                        linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .cf-hero h1 { color: #fff; font-size: 1.4rem; font-weight: 800; margin: 0 0 .35rem; display: flex; align-items: center; gap: .55rem; }
        .cf-hero h1 i { color: var(--rh-gold); font-size: 1.7rem; }
        .cf-hero p { margin: 0; color: rgba(255, 255, 255, .85); font-size: .88rem; }

        .cf-hero-stats {
            display: flex;
            gap: 1rem;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 12px;
            padding: .65rem 1.15rem;
        }
        .cf-hero-stat { text-align: center; }
        .cf-hero-stat-value { color: var(--rh-gold); font-size: 1.25rem; font-weight: 800; line-height: 1; }
        .cf-hero-stat-label { color: rgba(255, 255, 255, .75); font-size: .68rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; margin-top: .2rem; }

        /* RECHERCHE */
        .cf-search {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }
        .cf-search input {
            width: 100%;
            border: 1px solid var(--rh-border);
            border-radius: 10px;
            padding: .65rem .9rem .65rem 2.5rem;
            font-size: .9rem;
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.3-4.3'/%3E%3C/svg%3E") no-repeat .85rem center;
            background-size: 16px;
        }
        .cf-search input:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem var(--rh-primary-light);
            outline: none;
        }

        /* CATÉGORIE */
        .cf-categorie {
            margin-bottom: 2rem;
        }

        .cf-categorie-header {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .75rem 1.15rem;
            background: linear-gradient(90deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-radius: 12px 12px 0 0;
            color: #fff;
            border-bottom: 3px solid var(--rh-gold);
            position: relative;
            overflow: hidden;
        }
        .cf-categorie-header::after {
            content: '';
            position: absolute;
            right: -40px; top: -40px;
            width: 140px; height: 140px;
            background: radial-gradient(circle, rgba(249, 178, 51, .25) 0, transparent 70%);
            pointer-events: none;
        }

        .cf-cat-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: rgba(249, 178, 51, .2);
            border: 1px solid rgba(249, 178, 51, .4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: var(--rh-gold);
            flex-shrink: 0;
        }
        .cf-cat-info { flex: 1; min-width: 0; }
        .cf-cat-title { font-size: 1rem; font-weight: 800; color: #fff; margin: 0; text-transform: uppercase; letter-spacing: .03em; }
        .cf-cat-count { font-size: .75rem; color: rgba(255, 255, 255, .75); margin: 0; }
        .cf-cat-count strong { color: var(--rh-gold); font-weight: 800; }

        .cf-categorie-body {
            background: #f8fafc;
            border: 1px solid var(--rh-border);
            border-top: none;
            border-radius: 0 0 12px 12px;
            padding: 1rem;
        }

        /* DOCUMENT CARD */
        .cf-doc-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: .85rem;
        }

        .cf-doc {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: 12px;
            padding: .9rem 1rem;
            display: flex;
            align-items: center;
            gap: .85rem;
            text-decoration: none;
            color: inherit;
            transition: all .2s ease;
            position: relative;
            overflow: hidden;
        }
        .cf-doc::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            background: var(--doc-color, var(--rh-primary));
            transform: scaleY(0);
            transform-origin: top;
            transition: transform .25s ease;
        }
        .cf-doc:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, .1);
            border-color: rgba(3, 63, 31, .2);
        }
        .cf-doc:hover::before { transform: scaleY(1); }

        .cf-doc-icon {
            width: 46px; height: 46px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
            background: rgba(3, 63, 31, .06);
            color: var(--doc-color, var(--rh-primary));
        }

        .cf-doc-info { flex: 1; min-width: 0; }
        .cf-doc-title {
            font-size: .85rem;
            font-weight: 700;
            color: var(--rh-primary);
            margin: 0 0 .2rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cf-doc-meta {
            font-size: .72rem;
            color: var(--rh-muted);
            display: flex;
            align-items: center;
            gap: .35rem;
            flex-wrap: wrap;
        }
        .cf-doc-statut {
            font-size: .65rem;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .cf-doc-statut.signe   { background: rgba(25, 135, 84, .1); color: var(--rh-success); }
        .cf-doc-statut.attente { background: rgba(249, 178, 51, .15); color: #b97d0c; }
        .cf-doc-statut.defaut  { background: #f1f5f9; color: var(--rh-muted); }

        .cf-doc-action {
            color: var(--rh-muted);
            font-size: 1.15rem;
            transition: color .15s ease;
        }
        .cf-doc:hover .cf-doc-action { color: var(--rh-primary); }

        /* EMPTY */
        .cf-empty {
            padding: 4rem 2rem;
            text-align: center;
            background: #fff;
            border: 2px dashed var(--rh-border);
            border-radius: var(--rh-radius);
        }
        .cf-empty-icon {
            width: 80px; height: 80px;
            margin: 0 auto 1rem;
            border-radius: 50%;
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
        }
        .cf-empty h5 { color: var(--rh-primary); font-weight: 700; margin-bottom: .5rem; }
        .cf-empty p { color: var(--rh-muted); font-size: .88rem; margin-bottom: 1.25rem; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .cf-hero { padding: 1.35rem 1.5rem; flex-direction: column; align-items: flex-start; }
            .cf-hero h1 { font-size: 1.15rem; }
            .cf-hero-stats { width: 100%; justify-content: space-around; }
            .cf-doc-list { grid-template-columns: 1fr; }
            .cf-categorie-header { padding: .65rem 1rem; }
            .cf-cat-title { font-size: .88rem; }
        }
    </style>

    <div class="container-fluid py-4 cf-page">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3" style="color: var(--rh-primary); font-weight: 700;">RH</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Mon coffre-fort documentaire
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- HERO --}}
        <div class="cf-hero">
            <div>
                <h1>
                    <i class="bx bx-folder-open"></i>
                    Mon coffre-fort documentaire
                </h1>
                <p>
                    Tous vos documents RH en un seul endroit —
                    {{ $agent->nom }} {{ $agent->prenom }}
                    ({{ $agent->matricule }})
                </p>
            </div>
            <div class="cf-hero-stats">
                <div class="cf-hero-stat">
                    <div class="cf-hero-stat-value">{{ $stats['total'] }}</div>
                    <div class="cf-hero-stat-label">Documents</div>
                </div>
                <div class="cf-hero-stat">
                    <div class="cf-hero-stat-value">{{ $stats['categories'] }}</div>
                    <div class="cf-hero-stat-label">Catégories</div>
                </div>
                <div class="cf-hero-stat">
                    <div class="cf-hero-stat-value">{{ $stats['signes'] }}</div>
                    <div class="cf-hero-stat-label">Signés</div>
                </div>
            </div>
        </div>

        {{-- RECHERCHE --}}
        <div class="cf-search">
            <input type="text"
                   id="cfSearch"
                   placeholder="Rechercher un document par nom, type...">
        </div>

        {{-- CONTENU --}}
        @if ($documents->isEmpty())
            <div class="cf-empty">
                <div class="cf-empty-icon">
                    <i class="bx bx-folder-open"></i>
                </div>
                <h5>Aucun document disponible</h5>
                <p>Les documents ajoutés par les RH apparaîtront ici automatiquement.</p>
            </div>
        @else
            @foreach ($documentsParCategorie as $categorieKey => $docs)
                @php
                    $catInfo = $categories[$categorieKey] ?? [
                        'label' => ucfirst($categorieKey),
                        'icon'  => 'bx-file',
                        'color' => '#64748b',
                    ];
                @endphp

                <section class="cf-categorie" data-categorie="{{ $categorieKey }}">

                    {{-- En-tête catégorie --}}
                    <div class="cf-categorie-header">
                        <div class="cf-cat-icon">
                            <i class="bx {{ $catInfo['icon'] }}"></i>
                        </div>
                        <div class="cf-cat-info">
                            <h5 class="cf-cat-title">{{ $catInfo['label'] }}</h5>
                            <p class="cf-cat-count">
                                <strong>{{ $docs->count() }}</strong>
                                document{{ $docs->count() > 1 ? 's' : '' }}
                            </p>
                        </div>
                    </div>

                    {{-- Grille documents --}}
                    <div class="cf-categorie-body">
                        <div class="cf-doc-list">

                            @foreach ($docs as $doc)
                                @php
                                    $statutClass = in_array(strtolower($doc['statut']), ['signe', 'signé']) ? 'signe'
                                        : (strtolower($doc['statut']) === 'en_attente' ? 'attente' : 'defaut');

                                    $extension = $doc['extension'];
                                    $iconExt = match ($extension) {
                                        'pdf'         => 'bxs-file-pdf',
                                        'doc', 'docx' => 'bxs-file-doc',
                                        'xls', 'xlsx' => 'bxs-file',
                                        'jpg', 'jpeg', 'png', 'gif' => 'bxs-image',
                                        default       => 'bx-file',
                                    };
                                @endphp

                                <a href="{{ $doc['url'] ?? '#' }}"
                                   target="_blank"
                                   class="cf-doc"
                                   style="--doc-color: {{ $catInfo['color'] }};"
                                   data-nom="{{ strtolower($doc['libelle']) }}"
                                   data-type="{{ strtolower($doc['type_document']) }}">

                                    <div class="cf-doc-icon">
                                        <i class="bx {{ $iconExt }}"></i>
                                    </div>

                                    <div class="cf-doc-info">
                                        <div class="cf-doc-title">{{ $doc['libelle'] }}</div>
                                        <div class="cf-doc-meta">
                                            <span>{{ $doc['date_ajout'] }}</span>
                                            @if ($doc['taille'])
                                                <span>•</span>
                                                <span>{{ $doc['taille'] }}</span>
                                            @endif
                                            @if (!empty($doc['statut']))
                                                <span class="cf-doc-statut {{ $statutClass }}">
                                                    {{ $doc['statut'] }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <i class="bx bx-download cf-doc-action"></i>

                                </a>
                            @endforeach

                        </div>
                    </div>

                </section>
            @endforeach
        @endif

    </div>

    {{-- JS recherche instantanée --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const search = document.getElementById('cfSearch');
            if (! search) return;

            search.addEventListener('input', function () {
                const q = this.value.toLowerCase().trim();

                // Filtrer chaque document
                document.querySelectorAll('.cf-doc').forEach(doc => {
                    const nom  = doc.dataset.nom  || '';
                    const type = doc.dataset.type || '';
                    const match = q === '' || nom.includes(q) || type.includes(q);
                    doc.style.display = match ? '' : 'none';
                });

                // Masquer les catégories vides
                document.querySelectorAll('.cf-categorie').forEach(section => {
                    const visible = section.querySelectorAll('.cf-doc:not([style*="display: none"])').length;
                    section.style.display = visible > 0 ? '' : 'none';
                });
            });
        });
    </script>

@endsection
