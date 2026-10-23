@extends('layouts.main')

@section('content')
    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-soft: rgba(3, 63, 31, 0.07);
            --rh-primary-hover: rgba(3, 63, 31, 0.12);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-gold-soft: rgba(249, 178, 51, 0.14);
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
            --rh-radius: 14px;
        }

        .rh-page-title {
            color: var(--rh-primary);
            font-weight: 700;
        }

        /* ============================================================
           HERO
        ============================================================ */
        .rh-doc-hero {
            position: relative;
            border-radius: var(--rh-radius);
            padding: 1.75rem 2rem;
            color: #fff;
            background:
                radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            /* border-bottom: 4px solid var(--rh-gold); */
            box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
            overflow: hidden;
        }

        .rh-doc-hero::after {
            content: "";
            position: absolute;
            right: -60px;
            bottom: -60px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(249, 178, 51, .15) 0, transparent 70%);
            pointer-events: none;
        }

        .rh-doc-hero h1 {
            color: #fff;
            font-size: 1.4rem;
            font-weight: 700;
            margin: 0 0 .3rem;
            position: relative;
            z-index: 1;
        }

        .rh-doc-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .82);
            font-size: .9rem;
            position: relative;
            z-index: 1;
        }

        .rh-doc-hero .badge-count {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            background: rgba(249, 178, 51, .2);
            color: var(--rh-gold);
            border: 1px solid rgba(249, 178, 51, .4);
            padding: .3rem .75rem;
            border-radius: 50rem;
            font-size: .74rem;
            font-weight: 700;
            margin-top: .75rem;
            position: relative;
            z-index: 1;
        }

        /* ============================================================
           BARRE DE RECHERCHE / FILTRES
        ============================================================ */
        .rh-doc-toolbar {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 1rem 1.25rem;
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }

        .rh-doc-search {
            position: relative;
            flex: 1;
            min-width: 220px;
        }

        .rh-doc-search i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--rh-muted);
            font-size: 1.1rem;
            pointer-events: none;
        }

        .rh-doc-search input {
            width: 100%;
            height: 42px;
            padding: 0 1rem 0 2.6rem;
            font-size: .88rem;
            color: #0f172a;
            background: #f8fafc;
            border: 1px solid var(--rh-border);
            border-radius: 10px;
            outline: none;
            transition: all .2s ease;
        }

        .rh-doc-search input:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem var(--rh-primary-soft);
            background: #fff;
        }

        .rh-doc-filter {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .5rem 1rem;
            background: #f8fafc;
            border: 1px solid var(--rh-border);
            border-radius: 10px;
            font-size: .82rem;
            font-weight: 600;
            color: var(--rh-muted);
            cursor: pointer;
            transition: all .2s ease;
        }

        .rh-doc-filter:hover,
        .rh-doc-filter.active {
            background: var(--rh-primary-soft);
            border-color: var(--rh-primary);
            color: var(--rh-primary);
        }

        /* ============================================================
           CARTES DOCUMENTS
        ============================================================ */
        .rh-doc-card {
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 1.35rem;
            background: #fff;
            border: 1px solid var(--rh-border);
            /* border-top: 3px solid var(--rh-gold); */
            border-radius: var(--rh-radius);
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            transition: transform .2s ease, box-shadow .2s ease;
            position: relative;
            overflow: hidden;
        }

        .rh-doc-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px -10px rgba(3, 63, 31, .25);
        }

        .rh-doc-card.indispo {
            opacity: .6;
        }

        .rh-doc-card.indispo:hover {
            transform: none;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }

        /* Badge catégorie en haut à droite */
        .rh-doc-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--rh-primary-soft);
            color: var(--rh-primary);
            font-size: .68rem;
            font-weight: 700;
            padding: .2rem .55rem;
            border-radius: 50rem;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .rh-doc-icon {
            width: 52px;
            height: 52px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
            background: var(--rh-primary-soft);
            color: var(--rh-primary);
            flex-shrink: 0;
        }

        .rh-doc-card:hover .rh-doc-icon {
            /* background: var(--rh-gold-soft); */
            color: var(--rh-primary);
        }

        .rh-doc-title {
            font-weight: 700;
            font-size: 1.02rem;
            color: var(--rh-primary);
            margin: 0 0 .3rem;
            line-height: 1.35;
            padding-right: 3rem;
        }

        .rh-doc-text {
            font-size: .84rem;
            color: var(--rh-muted);
            line-height: 1.6;
            margin: 0;
        }

        .rh-doc-meta {
            font-size: .74rem;
            color: var(--rh-muted);
            display: flex;
            align-items: center;
            gap: .6rem;
            flex-wrap: wrap;
        }

        .rh-doc-meta span {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
        }

        .rh-doc-actions {
            margin-top: auto;
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
        }

        /* ============================================================
           BOUTONS
        ============================================================ */
        .rh-btn-gold {
            background: var(--rh-gold);
            color: var(--rh-primary);
            border: 1px solid var(--rh-gold);
            font-weight: 600;
            transition: all .2s ease;
        }

        .rh-btn-gold:hover {
            background: var(--rh-gold-hover);
            border-color: var(--rh-gold-hover);
            color: var(--rh-primary);
            transform: translateY(-1px);
        }

        .rh-btn-outline {
            background: #fff;
            color: var(--rh-primary);
            border: 1px solid var(--rh-border);
            font-weight: 600;
            transition: all .2s ease;
        }

        .rh-btn-outline:hover {
            border-color: var(--rh-primary);
            color: var(--rh-primary);
            background: var(--rh-primary-soft);
        }

        /* ============================================================
           ÉTAT VIDE
        ============================================================ */
        .rh-doc-empty {
            text-align: center;
            padding: 4rem 2rem;
            background: #fff;
            border: 1px dashed var(--rh-border);
            border-radius: var(--rh-radius);
        }

        .rh-doc-empty i {
            font-size: 3rem;
            color: #cbd5e1;
            margin-bottom: 1rem;
            display: block;
        }

        .rh-doc-empty h3 {
            color: var(--rh-primary);
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: .35rem;
        }

        .rh-doc-empty p {
            color: var(--rh-muted);
            font-size: .88rem;
            margin: 0;
        }

        /* ============================================================
           SECTION HEADER
        ============================================================ */
        .rh-section-title {
            display: flex;
            align-items: center;
            gap: .5rem;
            color: var(--rh-primary);
            font-size: .78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 1rem;
        }

        .rh-section-title::before {
            content: "";
            width: 4px;
            height: 18px;
            background: var(--rh-gold);
            border-radius: 2px;
        }

        @media (max-width: 768px) {
            .rh-doc-hero { padding: 1.25rem 1.35rem; }
            .rh-doc-hero h1 { font-size: 1.15rem; }
            .rh-doc-toolbar { padding: .85rem 1rem; }
            .rh-doc-card { padding: 1.15rem; }
        }
    </style>

    <div class="page-content">

        {{-- ============================================================
             BREADCRUMB
        ============================================================ --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 rh-page-title">Documents</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted">Base documentaire</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- ============================================================
             HERO
        ============================================================ --}}
        <div class="rh-doc-hero mb-4">
            <h1>
                <i class="bx bx-folder-open me-2" style="color: var(--rh-gold);"></i>
                Base documentaire
            </h1>
            <p>
                Consultez, téléchargez et signez les documents de référence de Yako Africa :
                règlement intérieur, procédures, dress code, annuaire et engagements professionnels.
            </p>
            <span class="badge-count">
                <i class="bx bx-file"></i>
                {{ $documents->count() ?? 0 }} document(s) disponible(s)
            </span>
        </div>

        {{-- ============================================================
             BARRE DE RECHERCHE / FILTRES
        ============================================================ --}}
        <div class="rh-doc-toolbar mb-4">
            <div class="rh-doc-search">
                <i class="bx bx-search"></i>
                <input
                    type="text"
                    id="rechercheDocument"
                    placeholder="Rechercher un document..."
                    autocomplete="off"
                >
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button type="button" class="rh-doc-filter active" data-filtre="tous">
                    <i class="bx bx-list-ul"></i> Tous
                </button>
                <button type="button" class="rh-doc-filter" data-filtre="officiel">
                    <i class="bx bx-shield-quarter"></i> Officiels
                </button>
                <button type="button" class="rh-doc-filter" data-filtre="procedure">
                    <i class="bx bx-cog"></i> Procédures
                </button>
                <button type="button" class="rh-doc-filter" data-filtre="rh">
                    <i class="bx bx-user"></i> RH
                </button>
            </div>
        </div>

        {{-- ============================================================
             LISTE DES DOCUMENTS
        ============================================================ --}}
        <div class="row g-4" id="grilleDocuments">

            @forelse ($documents as $doc)
                <div class="col-md-6 col-xl-4  rh-doc-item"
                     data-titre="{{ strtolower($doc['titre']) }}"
                     data-categorie="{{ strtolower($doc['categorie'] ?? 'officiel') }}">

                    <div class="rh-doc-card {{ ($doc['disponible'] ?? true) ? '' : 'indispo' }}">

                        {{-- Badge catégorie --}}
                        @if (!empty($doc['categorie']))
                            <span class="rh-doc-badge">
                                {{ ucfirst($doc['categorie']) }}
                            </span>
                        @endif

                        {{-- Icône --}}
                        <span class="rh-doc-icon">
                            <i class="bx {{ $doc['icone'] ?? 'bx-file' }}"></i>
                        </span>

                        {{-- Contenu --}}
                        <div>
                            <h2 class="rh-doc-title">{{ $doc['titre'] }}</h2>
                            <p class="rh-doc-text">{{ $doc['description'] }}</p>
                        </div>

                        {{-- Méta --}}
                        <div class="rh-doc-meta">
                            <span><i class="bx bxs-file-pdf"></i> PDF</span>
                            @if (!empty($doc['taille']))
                                <span><i class="bx bx-hdd"></i> {{ $doc['taille'] }}</span>
                            @endif
                            @if (!empty($doc['version']))
                                <span><i class="bx bx-git-branch"></i> v{{ $doc['version'] }}</span>
                            @endif
                            @if (!empty($doc['maj']))
                                <span><i class="bx bx-time"></i> {{ $doc['maj'] }}</span>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="rh-doc-actions">
                            @if ($doc['disponible'] ?? true)
                                <a href="{{ route('documents.show', $doc['slug']) }}"
                                   class="btn btn-sm rh-btn-gold px-3 py-2 rounded-3">
                                    <i class="bx bx-show me-1"></i> Consulter
                                </a>
                                <a href="{{ route('documents.telecharger', $doc['slug']) }}"
                                   class="btn btn-sm rh-btn-outline px-3 py-2 rounded-3">
                                    <i class="bx bx-download me-1"></i> Télécharger
                                </a>
                            @else
                                <span class="text-muted fs-7">
                                    <i class="bx bx-error-circle me-1"></i>Fichier indisponible
                                </span>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                {{-- Aucun document --}}
                <div class="col-12">
                    <div class="rh-doc-empty">
                        <i class="bx bx-folder-open"></i>
                        <h3>Aucun document disponible</h3>
                        <p>La base documentaire est vide pour le moment.</p>
                    </div>
                </div>
            @endforelse

            {{-- ============================================================
                 CODE DE DÉONTOLOGIE (document spécial)
            ============================================================ --}}
            {{-- <div class="col-md-6 col-xl-4 rh-doc-item"
                 data-titre="code de déontologie"
                 data-categorie="officiel">

                <div class="rh-doc-card">

                    <span class="rh-doc-badge">Officiel</span>

                    <span class="rh-doc-icon">
                        <i class="bx bx-award"></i>
                    </span>

                    <div>
                        <h2 class="rh-doc-title">Code de déontologie</h2>
                        <p class="rh-doc-text">
                            Principes et engagements professionnels signés lors de votre onboarding.
                            Document obligatoire et réglementaire.
                        </p>
                    </div>

                    <div class="rh-doc-meta">
                        <span><i class="bx bxs-file-pdf"></i> PDF</span>
                        <span><i class="bx bx-pen"></i> Signature requise</span>
                    </div>

                    <div class="rh-doc-actions">
                        <a href=""
                           class="btn btn-sm rh-btn-gold px-3 py-2 rounded-3">
                            <i class="bx bx-show me-1"></i> Consulter
                        </a>
                        <a href="{{ route('onboarding.deontologie') }}"
                           class="btn btn-sm rh-btn-outline px-3 py-2 rounded-3">
                            <i class="bx bx-pen me-1"></i> Signer
                        </a>
                    </div>

                </div>
            </div> --}}

        </div>

    </div>
@endsection

{{-- @push('scripts') --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // ============================================================
        // RECHERCHE
        // ============================================================
        const inputRecherche = document.getElementById('rechercheDocument');
        const items = document.querySelectorAll('.rh-doc-item');

        function filtrer() {
            const recherche = (inputRecherche?.value || '').toLowerCase().trim();
            const filtreActif = document.querySelector('.rh-doc-filter.active')?.dataset.filtre || 'tous';

            items.forEach(item => {
                const titre = item.dataset.titre || '';
                const categorie = item.dataset.categorie || '';

                const matchRecherche = recherche === '' || titre.includes(recherche);
                const matchCategorie = filtreActif === 'tous' || categorie === filtreActif;

                item.style.display = (matchRecherche && matchCategorie) ? '' : 'none';
            });
        }

        inputRecherche?.addEventListener('input', filtrer);

        // ============================================================
        // FILTRES PAR CATÉGORIE
        // ============================================================
        document.querySelectorAll('.rh-doc-filter').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.rh-doc-filter').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                filtrer();
            });
        });

    });
</script>
{{-- @endpush --}}
