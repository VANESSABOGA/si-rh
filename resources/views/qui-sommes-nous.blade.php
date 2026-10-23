@extends('layouts.main')

@section('content')
    <style>
        :root {
            --yako-primary: #033f1f;
            --yako-primary-dark: #012411;
            --yako-primary-soft: rgba(3, 63, 31, 0.06);
            --yako-gold: #F9B233;
            --yako-gold-hover: #e09d20;
            --yako-muted: #64748b;
            --yako-border: #e5e9ef;
        }

        /* ============================================================
           HERO
        ============================================================ */
        .about-hero {
            background: linear-gradient(135deg, var(--yako-primary) 0%, var(--yako-primary-dark) 100%);
            border-radius: 20px;
            padding: 3.5rem 2rem;
            text-align: center;
            color: #fff;
            margin-bottom: 3.5rem;
            position: relative;
            overflow: hidden;
        }

        .about-hero::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(249, 178, 51, .12) 0, transparent 70%);
            pointer-events: none;
        }

        .about-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: rgba(249, 178, 51, .18);
            color: var(--yako-gold);
            border: 1px solid rgba(249, 178, 51, .4);
            padding: .35rem 1rem;
            border-radius: 50rem;
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 1.25rem;
        }

        .about-hero h1 {
            color: #fff;
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 1rem;
            max-width: 780px;
            margin-left: auto;
            margin-right: auto;
        }

        .about-hero h1 .accent {
            color: var(--yako-gold);
        }

        .about-hero p {
            color: rgba(255, 255, 255, .78);
            font-size: 1rem;
            line-height: 1.7;
            max-width: 640px;
            margin: 0 auto;
        }

        /* ============================================================
           SECTIONS
        ============================================================ */
        .about-section {
            margin-bottom: 4rem;
        }

        .about-section-label {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            color: var(--yako-gold);
            font-size: .72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .1em;
            margin-bottom: .75rem;
        }

        .about-section-label::before {
            content: "";
            width: 24px;
            height: 2px;
            background: var(--yako-gold);
        }

        .about-section-title {
            color: var(--yako-primary);
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 1.5rem;
            max-width: 640px;
        }

        /* ============================================================
           HISTOIRE (sens de YAKO)
        ============================================================ */
        .story-block {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
            align-items: center;
        }

        .story-text {
            font-size: 1rem;
            line-height: 1.85;
            color: #334155;
        }

        .story-text p {
            margin-bottom: 1.15rem;
        }

        .story-text strong {
            color: var(--yako-primary);
        }

        .story-card {
            background: linear-gradient(135deg, #fafbf9 0%, #f4f7f5 100%);
            border: 1px solid var(--yako-border);
            border-radius: 16px;
            padding: 2rem 2rem 1.75rem;
            position: relative;
        }

        .story-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--yako-gold);
            border-radius: 0 0 4px 0;
        }

        .story-card-label {
            font-size: .7rem;
            font-weight: 800;
            color: var(--yako-gold);
            text-transform: uppercase;
            letter-spacing: .1em;
            margin-bottom: 1rem;
        }

        .story-card h3 {
            color: var(--yako-primary);
            font-size: 1.15rem;
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.35;
        }

        .story-card p {
            font-size: .92rem;
            line-height: 1.75;
            color: #334155;
            margin-bottom: .85rem;
        }

        .story-card p:last-child {
            margin-bottom: 0;
        }

        .story-invocation {
            display: block;
            text-align: center;
            font-family: Georgia, serif;
            font-style: italic;
            color: var(--yako-primary);
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: .2em;
            padding: 1rem 0;
            margin: 1rem 0;
            border-top: 1px dashed var(--yako-border);
            border-bottom: 1px dashed var(--yako-border);
        }

        /* ============================================================
           HISTORIQUE (chronologie)
        ============================================================ */
        .timeline {
            position: relative;
            padding-left: 0;
            max-width: 780px;
            margin: 0 auto;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 110px;
            top: 8px;
            bottom: 8px;
            width: 2px;
            background: linear-gradient(180deg, var(--yako-gold) 0%, var(--yako-primary) 100%);
        }

        .timeline-item {
            display: grid;
            grid-template-columns: 90px 40px 1fr;
            gap: 0;
            align-items: flex-start;
            margin-bottom: 2rem;
            position: relative;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-date {
            text-align: right;
            padding-right: 20px;
            padding-top: 4px;
            font-size: .82rem;
            font-weight: 800;
            color: var(--yako-primary);
            line-height: 1.4;
        }

        .timeline-date .year {
            display: block;
            font-size: 1rem;
        }

        .timeline-date .month {
            display: block;
            font-size: .7rem;
            color: var(--yako-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .timeline-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--yako-gold);
            border: 3px solid #fff;
            box-shadow: 0 0 0 2px var(--yako-gold);
            margin: 6px auto 0;
            position: relative;
            z-index: 1;
        }

        .timeline-content {
            padding-left: 20px;
        }

        .timeline-title {
            font-size: .95rem;
            font-weight: 800;
            color: var(--yako-primary);
            margin-bottom: .35rem;
            line-height: 1.35;
        }

        .timeline-text {
            font-size: .88rem;
            color: #334155;
            line-height: 1.65;
            margin: 0;
        }

        /* ============================================================
           VALEURS
        ============================================================ */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.25rem;
        }

        .value-item {
            background: #fff;
            border: 1px solid var(--yako-border);
            border-radius: 14px;
            padding: 1.5rem 1.5rem 1.35rem;
            transition: all .25s ease;
            position: relative;
            overflow: hidden;
        }

        .value-item::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--yako-gold);
        }

        .value-item:hover {
            border-color: var(--yako-gold);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(3, 63, 31, .08);
        }

        .value-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--yako-primary-soft);
            color: var(--yako-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 1rem;
        }

        .value-title {
            font-size: .85rem;
            font-weight: 800;
            color: var(--yako-primary);
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: .5rem;
        }

        .value-text {
            font-size: .85rem;
            color: #475569;
            line-height: 1.65;
            margin: 0;
        }

        /* ============================================================
           IDENTITÉ (Mission / Vision / Positionnement)
        ============================================================ */
        .identity-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }

        .identity-item {
            padding: 1.75rem 1.5rem;
            background: #fff;
            border-radius: 14px;
            border: 1px solid var(--yako-border);
            position: relative;
        }

        .identity-number {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--yako-primary-soft);
            line-height: 1;
            position: absolute;
            top: 1rem;
            right: 1.25rem;
            letter-spacing: -.05em;
        }

        .identity-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--yako-primary);
            color: var(--yako-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .identity-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--yako-primary);
            margin-bottom: .6rem;
            position: relative;
            z-index: 1;
        }

        .identity-text {
            font-size: .9rem;
            color: #475569;
            line-height: 1.65;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        /* ============================================================
           BANDEAU FINAL
        ============================================================ */
        .about-cta {
            text-align: center;
            padding: 2.5rem 1rem 1rem;
            border-top: 1px solid var(--yako-border);
            margin-top: 3rem;
        }

        .about-cta p {
            font-size: 1rem;
            color: var(--yako-muted);
            margin-bottom: 1.25rem;
            font-style: italic;
        }

        .about-cta-btn {
            background: var(--yako-primary);
            color: #fff;
            border: none;
            font-weight: 700;
            padding: .75rem 1.75rem;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            transition: all .2s ease;
        }

        .about-cta-btn:hover {
            background: var(--yako-primary-dark);
            color: #fff;
            transform: translateY(-2px);
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 992px) {
            .story-block {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        @media (max-width: 768px) {
            .about-hero {
                padding: 2.25rem 1.25rem;
            }

            .about-hero h1 {
                font-size: 1.5rem;
            }

            .about-section-title {
                font-size: 1.35rem;
            }

            .timeline::before {
                left: 20px;
            }

            .timeline-item {
                grid-template-columns: 40px 1fr;
            }

            .timeline-date {
                display: none;
            }

            .timeline-dot {
                margin: 6px 0 0 12px;
            }

            .timeline-content {
                padding-left: 15px;
            }
        }
    </style>

    <div class="page-content">

        {{-- ============================================================
         BREADCRUMB
    ============================================================ --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3" style="color: var(--yako-primary); font-weight: 700;">
                À PROPOS
            </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--yako-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted">Qui sommes-nous</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- ============================================================
         HERO
    ============================================================ --}}
        <section class="about-hero">
            {{-- <span class="about-hero-badge">
                <i class="bx bx-award"></i>
                Depuis 2003 — 100% Ivoirienne
            </span> --}}

            <h1>
                YAKO AFRICA Assurances Vie,<br>
                <span class="accent">l'assureur africain qui protège votre bonheur.</span>
            </h1>

            {{-- <p>
            Une compagnie d'assurance 100% ivoirienne, agréée par le Ministère de l'Économie
            et des Finances, au service de ses clients depuis plus de 20 ans.
        </p> --}}
        </section>

        {{-- ============================================================
         1. L'HISTOIRE DE YAKO
    ============================================================ --}}
        <section class="about-section">
            <div class="about-section-label">L'histoire de YAKO</div>
            <h2 class="about-section-title">
                Un nom hérité de la tradition africaine
            </h2>

            <div class="story-block">
                <div class="story-text">
                    <p>
                        Chez nous en Afrique, aucun évènement, aucune cérémonie ne débute sans un
                        minimum de rituel. Présents dans tout le continent, ces rituels prennent
                        différentes formes, entre autres la <strong>libation</strong> — cette tradition
                        transmise de génération en génération qui a résisté à la modernité.
                    </p>

                    <p>
                        En versant au sol la liqueur ou l'eau, on invoque d'abord Dieu, créateur de
                        toutes choses, ensuite les ancêtres, ceux qui nous ont précédés. On demande
                        leurs bénédictions et on conjure les esprits mauvais, on chasse loin le malheur.
                    </p>

                    <p>
                        Le mot <strong>YAKO</strong> est chargé de sens et de valeur. Il tire son origine
                        des mots <em>« ya »</em> ou <em>« yaya »</em> qui signifie <em>« la douleur »</em>,
                        et <em>« kô »</em> qui signifie <em>« va »</em>. Il sert à donner un ordre :
                        <strong>« Ya Kô ! »</strong> — <em>« malheur va ! douleur va ! »</em>.
                    </p>

                    <p>
                        En réalité, <strong>Yako signifie que le malheur parte afin que le bonheur
                            s'installe</strong>. C'est pourquoi YAKO AFRICA Assurances Vie s'en inspire
                        pour offrir à ses clients un visage de l'assureur africain
                        <strong>solidaire, compatissant et protecteur</strong> de leur futur bonheur.
                    </p>
                </div>

                <div class="story-card">
                    <div class="story-card-label">Le sens profond</div>
                    <h3>« Ya Kô ! » — Que le malheur parte</h3>

                    <p>
                        L'eau a une force. Combinée à la puissance de la parole, elle devient une
                        énergie positive qui impacte.
                    </p>

                    <p>
                        <strong>Yako</strong> conjure le malheur et appelle la bénédiction, la protection
                        des ancêtres et le bonheur à notre porte.
                    </p>

                    <span class="story-invocation">Ya kô ! Ya kô ! Ya kô !</span>

                    <p>
                        Notre nom, inspiré de la tradition africaine, témoigne de notre engagement
                        à apporter des solutions concrètes aux Africains et à contribuer significativement
                        au rehaussement du continent.
                    </p>
                </div>
            </div>
        </section>

        {{-- ============================================================
         2. HISTORIQUE (chronologie)
    ============================================================ --}}
        <section class="about-section">
            <div class="about-section-label">Notre historique</div>
            <h2 class="about-section-title">
                Plus de 20 ans au service des Ivoiriens
            </h2>
            {{-- <div class="story-card">
                <div class="card border-0 shadow-sm mb-4" data-aos="zoom-in">
                    <img src="{{ asset('assets/images/historique.png') }}" width="50%"
                        alt="Historique Yako Africa Assurances Vie" class="card-img-top img-fluid rounded">
                </div>
            </div> --}}
            <div class="timeline">

                <div class="timeline-item">
                    <div class="timeline-date">
                        <span class="year">2003</span>
                        <span class="month">1er avril</span>
                    </div>
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Création de la compagnie</div>
                        <p class="timeline-text">
                            Naissance de la compagnie suite au rachat de <strong>PRELUXIA</strong>,
                            sous le nom de <em>La Loyale Vie</em>.
                        </p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-date">
                        <span class="year">2003-2021</span>
                        <span class="month">18 ans</span>
                    </div>
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Développement et enracinement</div>
                        <p class="timeline-text">
                            Consolidation de l'activité, structuration du réseau, développement
                            du portefeuille clients à travers tout le territoire ivoirien.
                        </p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-date">
                        <span class="year">2022</span>
                        <span class="month">9 mai</span>
                    </div>
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Changement de dénomination</div>
                        <p class="timeline-text">
                            <em>La Loyale Vie</em> devient officiellement
                            <strong>YAKO AFRICA Assurances Vie</strong>, en référence à la tradition
                            africaine et à sa vision panafricaine.
                        </p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-date">
                        <span class="year">Aujourd'hui</span>
                        <span class="month">2026</span>
                    </div>
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Une compagnie de référence</div>
                        <p class="timeline-text">
                            <strong>80+ collaborateurs</strong>, <strong>+80 000 familles assistées</strong>,
                            une présence sur tout le territoire ivoirien, agréée par la CRCA et la CIMA
                            (n° 040/MEFP/CAB).
                        </p>
                    </div>
                </div>

            </div>
        </section>

        {{-- ============================================================
         3. NOS VALEURS
    ============================================================ --}}
        <section class="about-section">
            <div class="about-section-label">Nos valeurs</div>
            <h2 class="about-section-title">
                Ce qui guide notre action au quotidien
            </h2>

            @php
                $valeurs = [
                    [
                        'icon' => 'bx-bulb',
                        'titre' => 'L\'Innovation',
                        'texte' =>
                            'Nous sommes flexibles et impulsons le changement pour offrir des produits et services modernes, pertinents et adaptés à nos clients.',
                    ],
                    [
                        'icon' => 'bx-like',
                        'titre' => 'La Loyauté',
                        'texte' => 'Nous travaillons à tenir nos engagements, en toute circonstance.',
                    ],
                    [
                        'icon' => 'bx-shield-quarter',
                        'titre' => 'La Confiance',
                        'texte' =>
                            'Parce que tout commence par la confiance, nous exerçons notre activité avec professionnalisme, transparence et éthique.',
                    ],
                    [
                        'icon' => 'bx-map',
                        'titre' => 'La Proximité',
                        'texte' =>
                            'Nous comprenons les besoins locaux et apportons des solutions innovantes et justes.',
                    ],
                    [
                        'icon' => 'bx-group',
                        'titre' => 'Le Partage',
                        'texte' =>
                            'Le partage est le socle du développement. La solidarité et le soutien mutuel s\'expriment à travers le partage des bienfaits de l\'assurance.',
                    ],
                ];
            @endphp

            <div class="values-grid">
                @foreach ($valeurs as $valeur)
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="bx {{ $valeur['icon'] }}"></i>
                        </div>
                        <div class="value-title">{{ $valeur['titre'] }}</div>
                        <p class="value-text">{{ $valeur['texte'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ============================================================
         4. NOTRE IDENTITÉ
    ============================================================ --}}
        <section class="about-section">
            <div class="about-section-label">Notre identité</div>
            <h2 class="about-section-title">
                Mission, vision et positionnement
            </h2>

            @php
                $identite = [
                    [
                        'num' => '01',
                        'icon' => 'bx-target-lock',
                        'titre' => 'Mission',
                        'texte' =>
                            'Donner à la population les moyens et solutions innovantes pour surmonter toute déconvenue.',
                    ],
                    [
                        'num' => '02',
                        'icon' => 'bx-show-alt',
                        'titre' => 'Vision',
                        'texte' =>
                            'Être la référence en assurance vie en Afrique par la confiance, la proximité et l\'innovation.',
                    ],
                    [
                        'num' => '03',
                        'icon' => 'bx-map-pin',
                        'titre' => 'Positionnement',
                        'texte' =>
                            'L\'assureur pour qui la solidarité est une seconde nature et le service client une évidence.',
                    ],
                ];
            @endphp

            <div class="identity-grid">
                @foreach ($identite as $item)
                    <div class="identity-item">
                        <span class="identity-number">{{ $item['num'] }}</span>
                        <div class="identity-icon">
                            <i class="bx {{ $item['icon'] }}"></i>
                        </div>
                        <div class="identity-title">{{ $item['titre'] }}</div>
                        <p class="identity-text">{{ $item['texte'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ============================================================
         CTA FINAL
    ============================================================ --}}
        <div class="about-cta">
            <p>
                « YAKO AFRICA Assurances Vie, l'assureur africain qui protège votre bonheur. »
            </p>

        </div>

    </div>
@endsection
