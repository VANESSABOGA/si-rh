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
            --rh-radius: 16px;
        }

        .an-page {
            padding: .5rem 0 2rem;
        }

        /* ============================================================
               HERO
            ============================================================ */
        .an-hero {
            border-radius: var(--rh-radius);
            padding: 1.75rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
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

        .an-hero h1 {
            color: #fff;
            font-size: 1.4rem;
            font-weight: 800;
            margin: 0 0 .35rem;
            display: flex;
            align-items: center;
            gap: .55rem;
        }

        .an-hero h1 i {
            color: var(--rh-gold);
            font-size: 1.6rem;
        }

        .an-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .82);
            font-size: .88rem;
        }

        .an-hero-stats {
            display: flex;
            gap: 1.25rem;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 12px;
            padding: .65rem 1.15rem;
        }

        .an-hero-stat {
            text-align: center;
        }

        .an-hero-stat-value {
            color: var(--rh-gold);
            font-size: 1.35rem;
            font-weight: 800;
            line-height: 1;
        }

        .an-hero-stat-label {
            color: rgba(255, 255, 255, .8);
            font-size: .68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-top: .2rem;
        }

        /* ============================================================
               BARRE DE RECHERCHE
            ============================================================ */
        .an-search {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }

        .an-search .form-control,
        .an-search .form-select {
            font-size: .88rem;
            border: 1px solid var(--rh-border);
            border-radius: 10px;
            padding: .6rem .9rem;
            min-height: 42px;
        }

        .an-search .form-control:focus,
        .an-search .form-select:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem var(--rh-primary-light);
        }

        /* ============================================================
               SECTION DIRECTION
            ============================================================ */
        .an-direction {
            margin-bottom: 2.5rem;
        }

        .an-direction-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: .85rem 1.25rem;
            background: linear-gradient(90deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-radius: 12px 12px 0 0;
            color: #fff;
            border-bottom: 3px solid var(--rh-gold);
            position: relative;
            overflow: hidden;
        }

        .an-direction-header::after {
            content: '';
            position: absolute;
            right: -40px;
            top: -40px;
            width: 140px;
            height: 140px;
            background: radial-gradient(circle, rgba(249, 178, 51, .25) 0, transparent 70%);
            pointer-events: none;
        }

        .an-direction-header .dir-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: rgba(249, 178, 51, .2);
            border: 1px solid rgba(249, 178, 51, .4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: var(--rh-gold);
            flex-shrink: 0;
        }

        .an-direction-header .dir-info {
            flex: 1;
            min-width: 0;
        }

        .an-direction-header .dir-name {
            font-size: 1.05rem;
            font-weight: 800;
            color: #fff;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: .03em;
        }

        .an-direction-header .dir-count {
            font-size: .75rem;
            color: rgba(255, 255, 255, .75);
            margin: 0;
            font-weight: 500;
        }

        .an-direction-header .dir-count strong {
            color: var(--rh-gold);
            font-weight: 800;
        }

        .an-direction-body {
            background: #f8fafc;
            border: 1px solid var(--rh-border);
            border-top: none;
            border-radius: 0 0 12px 12px;
            padding: 1.25rem;
        }

        /* ============================================================
               GRILLE AGENTS
            ============================================================ */
        .an-agents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: .85rem;
        }

        .an-agent-card {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: .85rem;
            text-decoration: none;
            color: inherit;
            transition: all .2s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .an-agent-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--rh-gold);
            transform: scaleY(0);
            transform-origin: top;
            transition: transform .25s ease;
        }

        .an-agent-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, .1);
            border-color: rgba(3, 63, 31, .2);
            text-decoration: none;
            color: inherit;
        }

        .an-agent-card:hover::before {
            transform: scaleY(1);
        }

        .an-agent-avatar-wrapper {
            position: relative;
            flex-shrink: 0;
        }

        .an-agent-avatar {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--rh-gold-light);
            background: #f1f5f9;
        }

        .an-agent-status {
            position: absolute;
            bottom: 1px;
            right: 1px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 2px solid #fff;
            background: var(--rh-success);
        }

        .an-agent-cake {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--rh-danger);
            color: #fff;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .75rem;
            border: 2px solid #fff;
            box-shadow: 0 2px 6px rgba(220, 53, 69, .4);
        }

        .an-agent-info {
            flex: 1;
            min-width: 0;
        }

        .an-agent-name {
            font-size: .9rem;
            font-weight: 700;
            color: var(--rh-primary);
            margin: 0 0 .15rem;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .an-agent-poste {
            font-size: .75rem;
            color: var(--rh-muted);
            margin: 0 0 .35rem;
            line-height: 1.3;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .an-agent-contact {
            display: flex;
            align-items: center;
            gap: .3rem;
            font-size: .72rem;
            color: #334155;
            font-weight: 500;
        }

        .an-agent-contact i {
            color: var(--rh-gold);
            font-size: .85rem;
        }

        .an-agent-arrow {
            color: var(--rh-muted);
            font-size: 1.1rem;
            opacity: 0;
            transition: all .2s ease;
            flex-shrink: 0;
        }

        .an-agent-card:hover .an-agent-arrow {
            opacity: 1;
            transform: translateX(3px);
            color: var(--rh-primary);
        }

        /* ============================================================
               EMPTY STATE
            ============================================================ */
        .an-empty {
            padding: 3rem 2rem;
            text-align: center;
            background: #fff;
            border: 2px dashed var(--rh-border);
            border-radius: var(--rh-radius);
        }

        .an-empty-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            border-radius: 50%;
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
        }

        .an-empty h5 {
            color: var(--rh-primary);
            font-weight: 700;
            margin-bottom: .5rem;
        }

        .an-empty p {
            color: var(--rh-muted);
            font-size: .88rem;
            margin-bottom: 0;
        }

        /* ============================================================
               RESPONSIVE
            ============================================================ */
        @media (max-width: 768px) {
            .an-hero {
                padding: 1.35rem 1.5rem;
            }

            .an-hero h1 {
                font-size: 1.15rem;
            }

            .an-hero-stats {
                width: 100%;
                justify-content: space-around;
            }

            .an-agents-grid {
                grid-template-columns: 1fr;
            }

            .an-direction-header {
                padding: .75rem 1rem;
            }

            .an-direction-header .dir-name {
                font-size: .9rem;
            }

            .an-direction-body {
                padding: 1rem;
            }
        }
    </style>

    @php
        // On part du principe que $agentsParDirection est une Collection :
        // [
        //   'Direction Financière' => [Agent, Agent, ...],
        //   'Ressources Humaines'  => [Agent, Agent, ...],
        //   ...
        // ]
        $totalAgents = collect($agentsParDirection ?? [])
            ->flatten()
            ->count();
        $totalDirections = count($agentsParDirection ?? []);
    @endphp

    <div class="page-content an-page">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3" style="color: var(--rh-primary); font-weight:700;">RH</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Annuaire des agents
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- HERO --}}
        <div class="an-hero">
            <div>
                <h1>
                    <i class="bx bx-book-content"></i>
                    Annuaire des agents
                </h1>
                <p>Retrouvez tous les collaborateurs de YAKO AFRICA, classés par direction.</p>
            </div>
            <div class="an-hero-stats">
                <div class="an-hero-stat">
                    <div class="an-hero-stat-value">{{ $totalAgents }}</div>
                    <div class="an-hero-stat-label">Agents</div>
                </div>
                <div class="an-hero-stat">
                    <div class="an-hero-stat-value">{{ $totalDirections }}</div>
                    <div class="an-hero-stat-label">Directions</div>
                </div>
            </div>
        </div>

        {{-- BARRE DE RECHERCHE --}}
        <form method="GET" class="an-search">
            <div class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted mb-1">Recherche</label>
                    <input type="text" name="q" class="form-control" placeholder="Nom, prénom, matricule, poste..."
                        value="{{ request('q') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted mb-1">Direction</label>
                    <select name="direction" class="form-select">
                        <option value="">— Toutes —</option>
                        {{-- @foreach (array_keys($agentsParDirection ?? []) as $dir) --}}
                        {{-- ✅ APRÈS --}}
                        @foreach ($agentsParDirection->keys() as $dir)
                            <option value="{{ $dir }}" @selected(request('direction') === $dir)>{{ $dir }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn w-100"
                        style="background: var(--rh-primary); color:#fff; font-weight:600; padding:.6rem 1rem; border-radius:10px;">
                        <i class="bx bx-search"></i> Rechercher
                    </button>
                </div>
            </div>

            @if (request()->filled('q') || request()->filled('direction'))
                <div class="mt-2">
                    <a href="{{ route('agents.annuaire') }}" class="btn btn-sm"
                        style="background: #fff; color: var(--rh-muted); border: 1px solid var(--rh-border); border-radius: 8px; font-size:.78rem; padding:.35rem .75rem;">
                        <i class="bx bx-x"></i> Réinitialiser
                    </a>
                </div>
            @endif
        </form>

        {{-- DIRECTIONS --}}
        @if (!empty($agentsParDirection) && count($agentsParDirection) > 0)
            @foreach ($agentsParDirection as $direction => $agents)
                @if ($agents->count() > 0)
                    <section class="an-direction">

                        {{-- En-tête direction --}}
                        <div class="an-direction-header">
                            <div class="dir-icon">
                                <i class="bx bx-buildings"></i>
                            </div>
                            <div class="dir-info">
                                <h5 class="dir-name">{{ $direction }}</h5>
                                <p class="dir-count">
                                    <strong>{{ $agents->count() }}</strong>
                                    agent{{ $agents->count() > 1 ? 's' : '' }} dans cette direction
                                </p>
                            </div>
                        </div>

                        {{-- Grille des agents --}}
                        <div class="an-direction-body">
                            <div class="an-agents-grid">
                                @foreach ($agents as $a)
                                    @php
                                        // Photo + fallback
                                        $photoPath = 'assets/images/agents/IMG_' . $a->matricule . '.JPG';
                                        $photoUrl = file_exists(public_path($photoPath))
                                            ? asset($photoPath)
                                            : asset('assets/images/default-avatar.png');

                                        // Anniversaire aujourd'hui ?
                                    $annivAujourdhui =
                                        $a->date_naissance &&
                                        \Carbon\Carbon::parse($a->date_naissance)->isBirthday();

                                    // Poste principal
                                    $poste =
                                        $a->affectationActuelle?->poste?->libelle ??
                                        ($a->affectationActuelle?->fonction?->libelle ?? 'Agent');

                                        // Contact
                                        $emailPro = $a->contacts?->email_pro;
                                        $telPro = $a->contacts?->telephone_pro;
                                    @endphp

                                    <a href="{{ route('agents.fiche', $a) }}" class="an-agent-card">

                                        {{-- Avatar --}}
                                        <div class="an-agent-avatar-wrapper">
                                            <img src="{{ $photoUrl }}" alt="{{ $a->nom }} {{ $a->prenom }}"
                                                class="an-agent-avatar"
                                                onerror="this.onerror=null; this.src='{{ asset('assets/images/default-avatar.png') }}';">
                                            <span class="an-agent-status" title="Actif"></span>

                                            @if ($annivAujourdhui)
                                                <span class="an-agent-cake" title="Anniversaire aujourd'hui !">🎂</span>
                                            @endif
                                        </div>

                                        {{-- Infos --}}
                                        <div class="an-agent-info">
                                            <div class="an-agent-name">{{ $a->nom }} {{ $a->prenom }}</div>
                                            <div class="an-agent-poste">{{ $poste }}</div>

                                            @if ($emailPro || $telPro)
                                                <div class="an-agent-contact">
                                                    @if ($telPro)
                                                        <i class="bx bx-phone"></i>
                                                        <span>{{ $telPro }}</span>
                                                    @elseif ($emailPro)
                                                        <i class="bx bx-envelope"></i>
                                                        <span
                                                            style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $emailPro }}</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Flèche --}}
                                        <i class="bx bx-right-arrow-alt an-agent-arrow"></i>

                                    </a>
                                @endforeach
                            </div>
                        </div>

                    </section>
                @endif
            @endforeach
        @else
            {{-- Empty state --}}
            <div class="an-empty">
                <div class="an-empty-icon">
                    <i class="bx bx-user-x"></i>
                </div>
                <h5>Aucun agent trouvé</h5>
                <p>
                    Aucun collaborateur ne correspond à votre recherche.<br>
                    Essayez d'élargir vos critères.
                </p>
            </div>
        @endif

    </div>

@endsection
