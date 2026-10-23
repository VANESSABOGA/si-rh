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
            --rh-bg-soft: #f8fafc;
        }

        /* ============================================================
           HERO SECTION
        ============================================================ */
        .eq-hero {
            border-radius: var(--rh-radius);
            padding: 3rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .28) 0, transparent 38%),
                        linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 12px 40px rgba(3, 63, 31, .15);
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .eq-hero::after {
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

        .eq-hero-content { position: relative; z-index: 1; }

        .eq-hero-badge {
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

        .eq-hero h1 {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            margin: 0 0 1rem;
            line-height: 1.2;
        }

        .eq-hero h1 span {
            color: var(--rh-gold);
        }

        .eq-hero p.lead {
            color: rgba(255, 255, 255, .9);
            font-size: 1.05rem;
            max-width: 750px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* ============================================================
           SECTION TITLE
        ============================================================ */
        .eq-section-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--rh-primary);
            text-align: center;
            margin: 0 0 .6rem;
        }

        .eq-section-title i {
            color: var(--rh-gold);
            font-size: 1.75rem;
        }

        .eq-section-subtitle {
            text-align: center;
            color: var(--rh-muted);
            font-size: .95rem;
            margin-bottom: 2.5rem;
        }

        /* ============================================================
           CARTE DIRIGEANT
        ============================================================ */
        .eq-dirigeant-card {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            overflow: hidden;
            height: 100%;
            text-align: center;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            transition: all .3s ease;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .eq-dirigeant-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 80px;
            background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            z-index: 0;
        }

        .eq-dirigeant-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 80px;
            background: radial-gradient(circle at 80% 20%, rgba(249, 178, 51, .3) 0, transparent 60%);
            z-index: 0;
            pointer-events: none;
        }

        .eq-dirigeant-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 32px rgba(15, 23, 42, .12);
            border-color: rgba(3, 63, 31, .2);
        }

        .eq-dirigeant-avatar {
            position: relative;
            z-index: 1;
            margin: 1.5rem auto .85rem;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            padding: 4px;
            background: linear-gradient(135deg, var(--rh-gold) 0%, var(--rh-gold-hover) 100%);
            box-shadow: 0 8px 24px rgba(15, 23, 42, .15);
        }

        .eq-dirigeant-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
        }

        .eq-dirigeant-body {
            position: relative;
            z-index: 1;
            padding: 0 1.35rem 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .eq-dirigeant-nom {
            font-size: .95rem;
            font-weight: 800;
            color: var(--rh-primary);
            margin: 0 0 .35rem;
            line-height: 1.3;
            text-transform: uppercase;
            letter-spacing: .02em;
        }

        .eq-dirigeant-poste {
            display: inline-block;
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            border: 1px solid rgba(3, 63, 31, .15);
            font-size: .72rem;
            font-weight: 700;
            padding: .3rem .75rem;
            border-radius: 50rem;
            margin-bottom: .85rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            line-height: 1.3;
        }

        .eq-dirigeant-matricule {
            font-size: .72rem;
            color: var(--rh-muted);
            font-family: monospace;
            margin: 0;
        }

        /* ============================================================
           CARTE DIRECTION
        ============================================================ */
        .eq-direction-card {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 1.75rem 1.5rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: all .3s ease;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            position: relative;
            overflow: hidden;
        }

        .eq-direction-card::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 4px;
            /* background: var(--dir-color, var(--rh-primary)); */
        }

        .eq-direction-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 32px rgba(15, 23, 42, .1);
            border-color: rgba(3, 63, 31, .2);
        }

        .eq-direction-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: var(--dir-bg, var(--rh-primary-light));
            color: var(--dir-color, var(--rh-primary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1rem;
        }

        .eq-direction-title {
            font-size: 1rem;
            font-weight: 800;
            color: var(--rh-primary);
            margin: 0 0 .5rem;
        }

        .eq-direction-desc {
            color: var(--rh-muted);
            font-size: .85rem;
            line-height: 1.6;
            margin: 0 0 1.25rem;
            flex: 1;
        }

        .eq-direction-btn {
            align-self: flex-start;
            background: transparent;
            color: var(--dir-color, var(--rh-primary));
            border: 1px solid var(--dir-color, var(--rh-primary));
            font-weight: 700;
            font-size: .8rem;
            padding: .5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            transition: all .2s ease;
        }

        .eq-direction-btn:hover {
            background: var(--dir-color, var(--rh-primary));
            color: #fff;
        }

        /* ============================================================
           DOCUMENT CARD
        ============================================================ */
        .eq-doc-card {
            position: relative;
            display: block;
            height: 180px;
            border-radius: var(--rh-radius);
            overflow: hidden;
            text-decoration: none;
            transition: all .3s ease;
            box-shadow: 0 4px 12px rgba(15, 23, 42, .08);
        }

        .eq-doc-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 36px rgba(15, 23, 42, .18);
            text-decoration: none;
        }

        .eq-doc-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transition: transform .4s ease;
        }

        .eq-doc-card:hover .eq-doc-bg {
            transform: scale(1.08);
        }

        .eq-doc-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg,
                        rgba(3, 63, 31, 0) 30%,
                        rgba(3, 63, 31, .85) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.25rem;
        }

        .eq-doc-icon {
            position: absolute;
            top: 1rem; left: 1rem;
            width: 40px; height: 40px;
            border-radius: 10px;
            background: rgba(249, 178, 51, .95);
            color: var(--rh-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 4px 12px rgba(249, 178, 51, .4);
        }

        .eq-doc-title {
            color: #fff;
            font-size: 1rem;
            font-weight: 800;
            margin: 0;
            line-height: 1.3;
        }

        .eq-doc-sub {
            color: rgba(255, 255, 255, .8);
            font-size: .75rem;
            font-weight: 600;
            margin: .2rem 0 0;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .eq-doc-arrow {
            position: absolute;
            bottom: 1.25rem; right: 1.25rem;
            width: 32px; height: 32px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .15);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            border: 1px solid rgba(255, 255, 255, .3);
            transition: all .25s ease;
        }

        .eq-doc-card:hover .eq-doc-arrow {
            background: var(--rh-gold);
            color: var(--rh-primary);
            border-color: var(--rh-gold);
            transform: translateX(3px);
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 768px) {
            .eq-hero { padding: 2rem 1.35rem; }
            .eq-hero h1 { font-size: 1.5rem; }
            .eq-section-title { font-size: 1.2rem; }
            .eq-dirigeant-avatar { width: 100px; height: 100px; }
            .eq-doc-card { height: 150px; }
        }
    </style>

    <div class="container-fluid py-4" style="max-width: 1200px;">

        {{-- ============================================================
             HERO
        ============================================================ --}}
        <section class="eq-hero">
            <div class="eq-hero-content">
                <div class="eq-hero-badge">
                    <i class="bx bx-group"></i>
                    Notre équipe
                </div>
                <h1>
                    Rencontrez <span>notre équipe</span>
                </h1>
                <p class="lead">
                    Une expertise en assurance à laquelle vous pouvez faire confiance.
                    Que ce soit pour protéger vos biens ou garantir votre avenir, nous vous offrons
                    des solutions fiables et un accompagnement de confiance à chaque étape.
                </p>
            </div>
        </section>

        {{-- ============================================================
             DIRIGEANTS
        ============================================================ --}}
        <section class="mb-5">
            <h2 class="eq-section-title">
                <i class="bx bx-crown"></i>
                Direction Générale
            </h2>
            <p class="eq-section-subtitle">
                Les femmes et hommes qui pilotent YAKO AFRICA ASSURANCES VIE au quotidien.
            </p>

            @php
                $equipe = [
                    [
                        'photo'     => 'assets/images/agents/IMG_166.JPG',
                        'nom'       => 'M. COFFI AHIBO Hermann',
                        'matricule' => '166',
                        'poste'     => 'Directeur Général',
                    ],
                    [
                        'photo'     => 'assets/images/agents/IMG_143.JPG',
                        'nom'       => 'Mme VONAN ATOUO Rosine',
                        'matricule' => '143',
                        'poste'     => 'Directrice Générale Adjointe',
                    ],
                    [
                        'photo'     => 'assets/images/agents/IMG_068.JPG',
                        'nom'       => 'M. ABOA YAPO Jean Pascal',
                        'matricule' => '068',
                        'poste'     => 'Directeur Technique et Actuariat',
                    ],
                    [
                        'photo'     => 'assets/images/agents/IMG_107.JPG',
                        'nom'       => 'M. YEBOUA Koffi',
                        'matricule' => '107',
                        'poste'     => 'Directeur du Développement Commercial',
                    ],
                    [
                        'photo'     => 'assets/images/agents/IMG_105.JPG',
                        'nom'       => 'M. ADOPO YAPI Serge',
                        'matricule' => '105',
                        'poste'     => 'Directeur du Système d\'Information',
                    ],
                    [
                        'photo'     => 'assets/images/agents/IMG_176.JPG',
                        'nom'       => 'Mme GUEI Coralie Aminata',
                        'matricule' => '176',
                        'poste'     => 'Directrice des Ressources et de la Transformation',
                    ],
                    [
                        'photo'     => 'assets/images/agents/IMG_178.JPG',
                        'nom'       => 'Mme KOUADJO Helena Myriame Ophelie Adjoua Epse Niamke',
                        'matricule' => '178',
                        'poste'     => 'Directrice du Développement Commercial Adjointe',
                    ],
                ];
            @endphp

            <div class="row g-4">
                @foreach ($equipe as $membre)
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="eq-dirigeant-card">
                            <div class="eq-dirigeant-avatar">
                                <img src="{{ asset($membre['photo']) }}"
                                     alt="{{ $membre['nom'] }}"
                                     onerror="this.onerror=null; this.src='{{ asset('assets/images/default-avatar.png') }}';">
                            </div>
                            <div class="eq-dirigeant-body">
                                <h5 class="eq-dirigeant-nom">{{ $membre['nom'] }}</h5>
                                <div class="eq-dirigeant-poste">{{ $membre['poste'] }}</div>
                                <p class="eq-dirigeant-matricule">MAT. {{ $membre['matricule'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ============================================================
             DIRECTIONS
        ============================================================ --}}
        <section class="mb-5">
            <h2 class="eq-section-title">
                <i class="bx bx-buildings"></i>
                Présentation des Directions
            </h2>
            <p class="eq-section-subtitle">
                Découvrez les grandes directions qui composent YAKO AFRICA et leurs missions principales.
            </p>

            @php
                // Palette de couleurs et icônes associées aux directions
                $tablo_colors = ['#033f1f', '#0d6efd', '#0dcaf0', '#f59e0b', '#dc3545'];
                $tablo_icons  = ['bx-buildings', 'bx-briefcase', 'bx-cog', 'bx-line-chart', 'bx-shield-quarter'];
                $tablo_bg     = [
                    'rgba(3, 63, 31, 0.08)',
                    'rgba(13, 110, 253, 0.08)',
                    'rgba(13, 202, 240, 0.08)',
                    'rgba(245, 158, 11, 0.12)',
                    'rgba(220, 53, 69, 0.08)',
                ];
            @endphp

            <div class="row g-4">
                @foreach ($directions as $id => $dir)
                    @php
                        $idx   = $id % count($tablo_colors);
                        $color = $dir['color'] ?? $tablo_colors[$idx];
                        $icon  = $dir['icon']  ?? $tablo_icons[$idx];
                        $bg    = $tablo_bg[$idx];
                    @endphp

                    <div class="col-md-6 col-lg-4">
                        <div class="eq-direction-card"
                             style="--dir-color: {{ $color }}; --dir-bg: {{ $bg }};">
                            <div class="eq-direction-icon">
                                <i class="bx {{ $icon }}"></i>
                            </div>
                            <h5 class="eq-direction-title">{{ $dir['libelle'] }}</h5>
                            <p class="eq-direction-desc">{{ $dir['description'] }}</p>
                            <a href="{{ route('getAllDirectionPrametrer.show', ['code' => $dir['code']]) }}"
                               class="eq-direction-btn">
                                Découvrir <i class="bx bx-right-arrow-alt"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ============================================================
             DOCUMENTS INTERNES
        ============================================================ --}}
        <section class="mb-5">
            <h2 class="eq-section-title">
                <i class="bx bx-file"></i>
                Documents internes
            </h2>
            <p class="eq-section-subtitle">
                Retrouvez tous les documents officiels et référentiels internes de YAKO AFRICA.
            </p>

            @php
                $articles = [
                    [
                        'route' => 'codeDeontologie',
                        'image' => 'assets/images/istockphoto-1224531615-612x612.jpg',
                        'title' => 'Code de Déontologie',
                        'icon'  => 'bx-book',
                    ],
                    [
                        'route' => 'procedures',
                        'image' => 'assets/images/istockphoto-1224531615-612x612.jpg',
                        'title' => 'Procédure Interne',
                        'icon'  => 'bx-list-check',
                    ],
                    [
                        'route' => 'reglementInterieur',
                        'image' => 'assets/images/images-3.jpg',
                        'title' => 'Règlement Intérieur',
                        'icon'  => 'bx-file',
                    ],
                    [
                        'route' => 'dresscode',
                        'image' => 'assets/images/istockphoto-1224531615-612x612.jpg',
                        'title' => 'Dresscode',
                        'icon'  => 'bx-closet',
                    ],
                    [
                        'route' => 'chartes',
                        'image' => 'assets/images/istockphoto-1224531615-612x612.jpg',
                        'title' => 'Charte',
                        'icon'  => 'bx-award',
                    ],
                ];
            @endphp

            <div class="row g-4">
                @foreach ($articles as $article)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ Route::has($article['route']) ? route($article['route']) : '#' }}"
                           class="eq-doc-card">
                            <div class="eq-doc-bg"
                                 style="background-image: url('{{ asset($article['image']) }}');"></div>
                            <div class="eq-doc-icon">
                                <i class="bx {{ $article['icon'] }}"></i>
                            </div>
                            <div class="eq-doc-overlay">
                                <h4 class="eq-doc-title">{{ $article['title'] }}</h4>
                                <p class="eq-doc-sub">YAKO AFRICA</p>
                            </div>
                            <div class="eq-doc-arrow">
                                <i class="bx bx-right-arrow-alt"></i>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

    </div>

@endsection
