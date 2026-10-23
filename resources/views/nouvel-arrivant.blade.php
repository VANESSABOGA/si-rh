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
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
            --rh-radius: 16px;
        }

        .na-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 0 2rem;
        }

        /* ============================================================
           HERO
        ============================================================ */
        .na-hero {
            border-radius: var(--rh-radius);
            padding: 3rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .28) 0, transparent 38%),
                        linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 12px 40px rgba(3, 63, 31, .15);
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .na-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 20% 30%, rgba(255,255,255,.06) 1.5px, transparent 1.5px),
                radial-gradient(circle at 70% 60%, rgba(255,255,255,.06) 1.5px, transparent 1.5px),
                radial-gradient(circle at 40% 80%, rgba(255,255,255,.06) 1.5px, transparent 1.5px);
            background-size: 80px 80px;
            pointer-events: none;
        }

        .na-hero-content { position: relative; z-index: 1; }

        .na-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: rgba(249, 178, 51, .2);
            color: var(--rh-gold);
            border: 1px solid rgba(249, 178, 51, .5);
            font-size: .75rem;
            font-weight: 700;
            padding: .4rem 1rem;
            border-radius: 50rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 1.25rem;
        }

        .na-hero h1 {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            margin: 0 0 1rem;
            line-height: 1.2;
        }

        .na-hero h1 span { color: var(--rh-gold); }

        .na-hero p.lead {
            color: rgba(255, 255, 255, .9);
            font-size: 1.05rem;
            max-width: 750px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* ============================================================
           SECTION TITLE
        ============================================================ */
        .na-section-title {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--rh-primary);
            margin: 0 0 .5rem;
        }

        .na-section-title i {
            color: var(--rh-gold);
            font-size: 1.5rem;
        }

        .na-section-subtitle {
            color: var(--rh-muted);
            font-size: .9rem;
            margin-bottom: 1.75rem;
        }

        /* ============================================================
           CARTE ÉTAPE (parcours)
        ============================================================ */
        .na-etapes {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1rem;
            margin-bottom: 2.5rem;
        }

        .na-etape-card {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 1.5rem 1.35rem;
            transition: all .3s ease;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            position: relative;
            overflow: hidden;
        }

        .na-etape-card::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 4px;
            /* background: var(--rh-gold); */
        }

        .na-etape-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, .1);
            border-color: rgba(3, 63, 31, .2);
        }

        .na-etape-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px; height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            color: var(--rh-gold);
            font-weight: 800;
            font-size: .95rem;
            margin-bottom: .85rem;
        }

        .na-etape-title {
            font-size: .98rem;
            font-weight: 800;
            color: var(--rh-primary);
            margin: 0 0 .35rem;
        }

        .na-etape-desc {
            color: var(--rh-muted);
            font-size: .82rem;
            line-height: 1.55;
            margin: 0;
        }

        /* ============================================================
           CARTE DOCUMENT (style repris de Documents internes)
        ============================================================ */
        .na-doc-card {
            position: relative;
            display: block;
            height: 200px;
            border-radius: var(--rh-radius);
            overflow: hidden;
            text-decoration: none;
            transition: all .3s ease;
            box-shadow: 0 4px 12px rgba(15, 23, 42, .08);
        }

        .na-doc-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 36px rgba(15, 23, 42, .18);
            text-decoration: none;
        }

        .na-doc-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transition: transform .4s ease;
        }

        .na-doc-card:hover .na-doc-bg {
            transform: scale(1.08);
        }

        .na-doc-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg,
                        rgba(3, 63, 31, 0) 30%,
                        rgba(3, 63, 31, .88) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.35rem;
        }

        .na-doc-icon {
            position: absolute;
            top: 1rem; left: 1rem;
            width: 42px; height: 42px;
            border-radius: 10px;
            background: rgba(249, 178, 51, .95);
            color: var(--rh-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            box-shadow: 0 4px 12px rgba(249, 178, 51, .4);
        }

        .na-doc-badge {
            position: absolute;
            top: 1rem; right: 1rem;
            background: rgba(220, 53, 69, .9);
            color: #fff;
            font-size: .65rem;
            font-weight: 800;
            padding: .25rem .6rem;
            border-radius: 50rem;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .na-doc-title {
            color: #fff;
            font-size: 1rem;
            font-weight: 800;
            margin: 0;
            line-height: 1.3;
        }

        .na-doc-sub {
            color: rgba(255, 255, 255, .8);
            font-size: .72rem;
            font-weight: 600;
            margin: .25rem 0 0;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .na-doc-arrow {
            position: absolute;
            bottom: 1.35rem; right: 1.35rem;
            width: 34px; height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .15);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            border: 1px solid rgba(255, 255, 255, .3);
            transition: all .25s ease;
        }

        .na-doc-card:hover .na-doc-arrow {
            background: var(--rh-gold);
            color: var(--rh-primary);
            border-color: var(--rh-gold);
            transform: translateX(3px);
        }

        /* ============================================================
           CARTE CONTACT / AIDE
        ============================================================ */
        .na-aide-card {
            background: linear-gradient(135deg, var(--rh-gold-light) 0%, #fff 100%);
            border-left: 4px solid var(--rh-gold);
            border-radius: var(--rh-radius);
            padding: 1.5rem 1.75rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            margin-top: 2rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .na-aide-icon {
            width: 60px; height: 60px;
            border-radius: 14px;
            background: var(--rh-gold);
            color: var(--rh-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(249, 178, 51, .35);
        }

        .na-aide-body { flex: 1; }

        .na-aide-title {
            font-size: 1rem;
            font-weight: 800;
            color: var(--rh-primary);
            margin: 0 0 .25rem;
        }

        .na-aide-desc {
            color: #334155;
            font-size: .85rem;
            margin: 0;
            line-height: 1.5;
        }

        .na-aide-btn {
            background: var(--rh-primary);
            color: #fff;
            border: none;
            font-weight: 700;
            font-size: .82rem;
            padding: .65rem 1.25rem;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            transition: all .2s ease;
            flex-shrink: 0;
        }

        .na-aide-btn:hover {
            background: var(--rh-primary-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(3, 63, 31, .2);
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 768px) {
            .na-hero { padding: 2rem 1.35rem; }
            .na-hero h1 { font-size: 1.5rem; }
            .na-section-title { font-size: 1.15rem; }
            .na-doc-card { height: 170px; }
            .na-aide-card { flex-direction: column; text-align: center; }
        }
    </style>

    <div class="container-fluid na-page">

        {{-- ============================================================
             HERO
        ============================================================ --}}
        <section class="na-hero">
            <div class="na-hero-content">
                <div class="na-hero-badge">
                    <i class="bx bx-party"></i>
                    Bienvenue chez YAKO AFRICA
                </div>
                <h1>
                    Nouvel <span>arrivant</span>
                </h1>
                <p class="lead">
                    Toutes les ressources essentielles pour bien démarrer votre aventure
                    au sein de <strong>YAKO AFRICA ASSURANCES VIE</strong>.
                    Découvrez votre parcours d'intégration, vos documents et vos interlocuteurs.
                </p>
            </div>
        </section>

        {{-- ============================================================
             PARCOURS D'INTÉGRATION
        ============================================================ --}}
        <section class="mb-5">
            <h2 class="na-section-title">
                <i class="bx bx-route"></i>
                Votre parcours d'intégration
            </h2>
            <p class="na-section-subtitle">
                Les grandes étapes de votre premier mois chez YAKO AFRICA.
            </p>

            @php
                $etapes = [
                    [
                        'num'   => 1,
                        'titre' => 'Accueil & Bienvenue',
                        'desc'  => 'Prise de contact avec votre manager et votre équipe, visite des locaux, remise de votre badge et de votre poste de travail.',
                    ],
                    [
                        'num'   => 2,
                        'titre' => 'Documents administratifs',
                        'desc'  => 'Signature de votre contrat, transmission des pièces justificatives (CNI, diplômes, RIB) et enregistrement dans nos systèmes.',
                    ],
                    [
                        'num'   => 3,
                        'titre' => 'Formation & outils',
                        'desc'  => 'Découverte des outils métiers, formations obligatoires (Code de déontologie, sécurité, conformité) et accompagnement personnalisé.',
                    ],
                    [
                        'num'   => 4,
                        'titre' => 'Intégration à l\'équipe',
                        'desc'  => 'Rencontres avec les autres services, participation aux réunions et démarrage progressif sur vos premières missions.',
                    ],
                ];
            @endphp

            <div class="na-etapes">
                @foreach ($etapes as $e)
                    <div class="na-etape-card">
                        <div class="na-etape-num">{{ $e['num'] }}</div>
                        <h5 class="na-etape-title">{{ $e['titre'] }}</h5>
                        <p class="na-etape-desc">{{ $e['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ============================================================
             DOCUMENTS À CONSULTER
        ============================================================ --}}
        <section class="mb-5">
            <h2 class="na-section-title">
                <i class="bx bx-file"></i>
                Documents à consulter
            </h2>
            <p class="na-section-subtitle">
                Tous les documents essentiels pour votre intégration au sein de l'entreprise.
            </p>

            @php
                $documents = [
                    [
                        'route' => 'codeDeontologie',
                        'image' => 'assets/images/istockphoto-1224531615-612x612.jpg',
                        'title' => 'Code de Déontologie',
                        'sub'   => 'À signer dans les 30 jours',
                        'icon'  => 'bx-book',
                        'badge' => 'Obligatoire',
                    ],
                    [
                        'route' => 'reglementInterieur',
                        'image' => 'assets/images/images-3.jpg',
                        'title' => 'Règlement Intérieur',
                        'sub'   => 'À lire attentivement',
                        'icon'  => 'bx-file',
                        'badge' => 'Important',
                    ],
                    [
                        'route' => 'procedures',
                        'image' => 'assets/images/istockphoto-1224531615-612x612.jpg',
                        'title' => 'Procédures internes',
                        'sub'   => 'Processus et bonnes pratiques',
                        'icon'  => 'bx-list-check',
                        'badge' => null,
                    ],
                    [
                        'route' => 'dresscode',
                        'image' => 'assets/images/istockphoto-1224531615-612x612.jpg',
                        'title' => 'Dress Code',
                        'sub'   => 'Politique vestimentaire',
                        'icon'  => 'bx-closet',
                        'badge' => null,
                    ],
                    [
                        'route' => 'chartes',
                        'image' => 'assets/images/istockphoto-1224531615-612x612.jpg',
                        'title' => 'Charte de l\'entreprise',
                        'sub'   => 'Valeurs et engagements',
                        'icon'  => 'bx-award',
                        'badge' => null,
                    ],
                    [
                        'route' => 'bibliotheque.index',
                        'image' => 'assets/images/istockphoto-1224531615-612x612.jpg',
                        'title' => 'Bibliothèque RH',
                        'sub'   => 'Tous les documents',
                        'icon'  => 'bx-library',
                        'badge' => null,
                    ],
                ];
            @endphp

            <div class="row g-4">
                @foreach ($documents as $doc)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ Route::has($doc['route']) ? route($doc['route']) : '#' }}"
                           class="na-doc-card">
                            <div class="na-doc-bg"
                                 style="background-image: url('{{ asset($doc['image']) }}');"></div>

                            <div class="na-doc-icon">
                                <i class="bx {{ $doc['icon'] }}"></i>
                            </div>

                            @if ($doc['badge'])
                                <span class="na-doc-badge">{{ $doc['badge'] }}</span>
                            @endif

                            <div class="na-doc-overlay">
                                <h4 class="na-doc-title">{{ $doc['title'] }}</h4>
                                <p class="na-doc-sub">{{ $doc['sub'] }}</p>
                            </div>

                            <div class="na-doc-arrow">
                                <i class="bx bx-right-arrow-alt"></i>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ============================================================
             BESOIN D'AIDE
        ============================================================ --}}
        <section>
            <div class="na-aide-card">
                <div class="na-aide-icon">
                    <i class="bx bx-support"></i>
                </div>
                <div class="na-aide-body">
                    <h5 class="na-aide-title">Besoin d'aide pour votre intégration ?</h5>
                    <p class="na-aide-desc">
                        L'équipe Ressources Humaines est à votre disposition pour vous accompagner
                        dans chaque étape de votre parcours chez YAKO AFRICA.
                    </p>
                </div>
                <a href="{{ route('mes-demandes-rh.create') }}" class="na-aide-btn">
                    <i class="bx bx-chat"></i> Contacter les RH
                </a>
            </div>
        </section>

    </div>

@endsection
