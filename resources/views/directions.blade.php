@extends('layouts.main')

@section('content')

<style>
    :root {
        --yako-primary: #033f1f;
        --yako-primary-dark: #012411;
        --yako-gold: #F9B233;
        --yako-gold-hover: #e09d20;
        --yako-muted: #64748b;
        --yako-border: #e5e9ef;
    }

    /* ============================================================
       HERO DIRECTION
    ============================================================ */
    .direction-hero {
        background: linear-gradient(135deg, var(--yako-primary) 0%, var(--yako-primary-dark) 100%);
        border-radius: 20px;
        padding: 2.5rem 2rem;
        color: #fff;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }

    .direction-hero::before {
        content: "";
        position: absolute;
        top: -50%;
        right: -10%;
        width: 350px;
        height: 350px;
        background: radial-gradient(circle, rgba(249, 178, 51, .15) 0, transparent 70%);
        pointer-events: none;
    }

    .direction-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        background: rgba(249, 178, 51, .18);
        color: var(--yako-gold);
        border: 1px solid rgba(249, 178, 51, .4);
        padding: .3rem .85rem;
        border-radius: 50rem;
        font-size: .7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        margin-bottom: 1rem;
    }

    .direction-hero h1 {
        color: #fff;
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: .75rem;
        position: relative;
        z-index: 1;
    }

    .direction-hero p {
        color: rgba(255, 255, 255, .82);
        font-size: .95rem;
        line-height: 1.7;
        max-width: 680px;
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .direction-hero-actions {
        display: flex;
        gap: .6rem;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .btn-hero-primary {
        background: var(--yako-gold);
        color: var(--yako-primary);
        border: none;
        font-weight: 700;
        padding: .65rem 1.25rem;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        transition: all .2s ease;
        font-size: .88rem;
    }

    .btn-hero-primary:hover {
        background: var(--yako-gold-hover);
        color: var(--yako-primary);
        transform: translateY(-2px);
    }

    .btn-hero-outline {
        background: rgba(255, 255, 255, .1);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .3);
        font-weight: 600;
        padding: .65rem 1.25rem;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        backdrop-filter: blur(4px);
        transition: all .2s ease;
        font-size: .88rem;
    }

    .btn-hero-outline:hover {
        background: rgba(255, 255, 255, .2);
        color: #fff;
        border-color: rgba(255, 255, 255, .5);
    }

    /* ============================================================
       EN-TÊTE DE SECTION
    ============================================================ */
    .section-head {
        text-align: center;
        margin-bottom: 2rem;
    }

    .section-label {
        display: inline-block;
        color: var(--yako-gold-hover);
        font-size: .7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .12em;
        margin-bottom: .5rem;
    }

    .section-title {
        color: var(--yako-primary);
        font-size: 1.4rem;
        font-weight: 800;
        margin-bottom: .4rem;
    }

    .section-title i {
        color: var(--yako-gold);
        margin-right: .4rem;
    }

    .section-desc {
        color: var(--yako-muted);
        font-size: .88rem;
        max-width: 560px;
        margin: 0 auto;
    }

    /* ============================================================
       CARTE AGENT
    ============================================================ */
    .agent-card {
        background: #fff;
        border: 1px solid var(--yako-border);
        border-radius: 16px;
        overflow: hidden;
        text-align: center;
        height: 100%;
        transition: all .3s ease;
        display: flex;
        flex-direction: column;
    }

    .agent-card:hover {
        transform: translateY(-5px);
        border-color: var(--yako-gold);
        box-shadow: 0 12px 30px rgba(3, 63, 31, .1);
    }

    .agent-card-photo {
        position: relative;
        width: 100%;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        background: #f8fafc;
    }

    .agent-card-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .agent-card:hover .agent-card-photo img {
        transform: scale(1.05);
    }

    .agent-card-badge {
        position: absolute;
        top: .75rem;
        left: .75rem;
        background: var(--yako-gold);
        color: var(--yako-primary);
        font-size: .65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
        padding: .25rem .6rem;
        border-radius: 50rem;
    }

    .agent-card-body {
        padding: 1.25rem 1.15rem 1.35rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .agent-card-name {
        font-size: .92rem;
        font-weight: 800;
        color: var(--yako-primary);
        margin-bottom: .3rem;
        line-height: 1.3;
        min-height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .agent-card-poste {
        font-size: .78rem;
        color: var(--yako-gold-hover);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .03em;
        margin-bottom: .75rem;
        line-height: 1.4;
        min-height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .agent-card-email {
        font-size: .72rem;
        color: var(--yako-muted);
        margin-bottom: 1rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .agent-card-email i {
        color: var(--yako-gold);
        margin-right: .25rem;
    }

    .agent-card-btn {
        background: var(--yako-primary);
        color: #fff;
        border: none;
        font-weight: 600;
        font-size: .78rem;
        padding: .55rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .35rem;
        transition: all .2s ease;
        margin-top: auto;
    }

    .agent-card-btn:hover {
        background: var(--yako-gold);
        color: var(--yako-primary);
        transform: translateY(-1px);
    }

    /* ============================================================
       ÉTAT VIDE
    ============================================================ */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: #fafbf9;
        border: 1px dashed var(--yako-border);
        border-radius: 16px;
    }

    .empty-state i {
        font-size: 3rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
        display: block;
    }

    .empty-state h4 {
        color: var(--yako-primary);
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: .4rem;
    }

    .empty-state p {
        color: var(--yako-muted);
        font-size: .88rem;
        margin: 0;
    }

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 768px) {
        .direction-hero {
            padding: 1.75rem 1.25rem;
        }

        .direction-hero h1 {
            font-size: 1.35rem;
        }

        .section-title {
            font-size: 1.15rem;
        }

        .agent-card-name {
            min-height: auto;
            font-size: .88rem;
        }

        .agent-card-poste {
            min-height: auto;
        }
    }
</style>

<div class="container my-5">

    {{-- ============================================================
         HERO DIRECTION
    ============================================================ --}}
    <section class="direction-hero">
        <span class="direction-hero-badge">
            <i class="bi bi-diagram-3"></i>
            Direction
        </span>

        <h1>{{ strtoupper($direction->libelle) }}</h1>

        <p>
            {{ $direction->description
                ?? 'Découvrez les membres qui composent cette direction et leurs missions au sein de YAKO AFRICA Assurances Vie.' }}
        </p>

        <div class="direction-hero-actions">
            <a href="{{ url('/') }}" class="btn-hero-outline">
                <i class="bi bi-house-door"></i> Accueil
            </a>
            <a href="{{ route('NouvelArrivant') ?? '#' }}" class="btn-hero-primary">
                <i class="bi bi-stars"></i> Nouvel arrivant
            </a>
        </div>
    </section>

    {{-- ============================================================
         TOP MANAGERS
    ============================================================ --}}
    @if ($topManagers->isNotEmpty())
        <section class="mb-5">
            <div class="section-head">
                <div class="section-label">Leadership</div>
                <h2 class="section-title">
                    <i class="bi bi-award"></i> Top Managers
                </h2>
                <p class="section-desc">
                    Les leaders qui pilotent cette direction au quotidien.
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach ($topManagers as $manager)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="agent-card">
                            <div class="agent-card-photo">
                                <img src="{{ $manager->photo_url }}"
                                     alt="{{ $manager->nom }} {{ $manager->prenom }}"
                                     loading="lazy">
                                <span class="agent-card-badge">Manager</span>
                            </div>

                            <div class="agent-card-body">
                                <h5 class="agent-card-name">
                                    {{ strtoupper($manager->nom) }}
                                    {{ ucfirst(strtolower($manager->prenom)) }}
                                </h5>

                                <p class="agent-card-poste">
                                    {{ $manager->poste_libelle }}
                                </p>

                                @if ($manager->email_pro)
                                    <p class="agent-card-email" title="{{ $manager->email_pro }}">
                                        <i class="bi bi-envelope"></i>
                                        {{ $manager->email_pro }}
                                    </p>
                                @endif

                                @if ($manager->email_pro)
                                    <a href="https://e-card.yakoafricassur.com/qrcode/{{ strtolower($manager->email_pro) }}"
                                       target="_blank"
                                       class="agent-card-btn">
                                        <i class="bi bi-person-vcard"></i> Carte de visite
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ============================================================
         MEMBRES DE LA DIRECTION
    ============================================================ --}}
    @if ($collaborateurs->isNotEmpty())
        <section>
            <div class="section-head">
                <div class="section-label">Équipe</div>
                <h2 class="section-title">
                    <i class="bi bi-people"></i> Membres de la direction
                </h2>
                <p class="section-desc">
                    Les collaborateurs qui participent activement à la réussite de cette direction.
                </p>
            </div>

            <div class="row g-4">
                @foreach ($collaborateurs as $agent)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="agent-card">
                            <div class="agent-card-photo">
                                <img src="{{ $agent->photo_url }}"
                                     alt="{{ $agent->nom }} {{ $agent->prenom }}"
                                     loading="lazy">
                            </div>

                            <div class="agent-card-body">
                                <h5 class="agent-card-name">
                                    {{ strtoupper($agent->nom) }}
                                    {{ ucfirst(strtolower($agent->prenom)) }}
                                </h5>

                                <p class="agent-card-poste">
                                    {{ $agent->poste_libelle }}
                                </p>

                                @if ($agent->email_pro)
                                    <p class="agent-card-email" title="{{ $agent->email_pro }}">
                                        <i class="bi bi-envelope"></i>
                                        {{ $agent->email_pro }}
                                    </p>
                                @endif

                                @if ($agent->email_pro)
                                    <a href="https://e-card.yakoafricassur.com/qrcode/{{ strtolower($agent->email_pro) }}"
                                       target="_blank"
                                       class="agent-card-btn">
                                        <i class="bi bi-person-vcard"></i> Carte de visite
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ============================================================
         ÉTAT VIDE
    ============================================================ --}}
    @if ($agents->isEmpty())
        <div class="empty-state">
            <i class="bi bi-people"></i>
            <h4>Aucun agent trouvé</h4>
            <p>Aucun collaborateur n'est actuellement affecté à cette direction.</p>
        </div>
    @endif

</div>

@endsection
