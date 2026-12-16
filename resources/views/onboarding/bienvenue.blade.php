@extends('layouts.onboarding')

@section('content')
    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-green-soft: rgba(3, 63, 31, 0.07);
            --yako-gold: #F9B233;
            --yako-gold-soft: rgba(249, 178, 51, 0.14);
            --yako-border: #e5e9ef;
            --yako-muted: #64748b;
        }

        .page-bienvenue {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: #ffffff;
        }

        .card-bienvenue {
            border-radius: 24px;
            border: 1px solid rgba(3, 63, 31, 0.06);
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
            overflow: hidden;
            background: #fff;
        }

        /* ---------- En-tête ---------- */
        .bv-hero {
            position: relative;
            padding: 2.5rem 2rem 4.25rem;
            text-align: center;
            color: #fff;
            background:
                var(--yako-green);
            border-bottom: 4px solid var(--yako-gold);
        }

        .bv-hero h2 {
            color: #fff;
            font-weight: 800;
            letter-spacing: -.01em;
            margin-bottom: .6rem;
            font-size: 1.75rem;
        }

        .bv-hero p {
            margin: 0 auto;
            max-width: 560px;
            color: rgba(255, 255, 255, .82);
            font-size: .96rem;
            line-height: 1.65;
        }

        .badge-success-circle {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: var(--yako-gold);
            color: var(--yako-green);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            border: 5px solid rgba(255, 255, 255, .25);
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
            animation: pop .5s ease;
        }

        .badge-success-circle i {
            font-size: 2.6rem;
        }

        @keyframes pop {
            0% {
                transform: scale(.6);
                opacity: 0;
            }

            70% {
                transform: scale(1.06);
                opacity: 1;
            }

            100% {
                transform: scale(1);
            }
        }

        /* ---------- Statuts validés (chevauchent le hero) ---------- */
        .bv-status-wrap {
            margin: -2.25rem 1.5rem 0;
            position: relative;
            z-index: 1;
        }

        .bv-status {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .bv-status-item {
            display: flex;
            align-items: center;
            gap: .85rem;
            padding: 1rem 1.15rem;
            background: #fff;
            border: 1px solid var(--yako-border);
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
        }

        .bv-status-check {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(25, 135, 84, .12);
            color: #198754;
            font-size: 1.4rem;
        }

        .bv-status-title {
            font-weight: 700;
            font-size: .92rem;
            color: var(--yako-green);
            line-height: 1.25;
        }

        .bv-status-sub {
            font-size: .78rem;
            color: var(--yako-muted);
            line-height: 1.4;
            margin-top: .1rem;
        }

        .bv-status-link {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            margin-top: .35rem;
            font-size: .78rem;
            font-weight: 600;
            color: var(--yako-green);
            text-decoration: none;
            border-bottom: 1px solid var(--yako-gold);
        }

        .bv-status-link:hover {
            color: var(--yako-green-dark);
        }

        /* ---------- Corps ---------- */
        .bv-body {
            padding: 2rem 1.5rem 2rem;
        }

        .bv-section-title {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin: 0 0 1rem;
            font-size: 1rem;
            font-weight: 700;
            color: var(--yako-green);
        }

        .bv-section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--yako-border);
        }

        .bv-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .bv-tile {
            display: flex;
            flex-direction: column;
            gap: .75rem;
            padding: 1.15rem;
            border: 1px solid var(--yako-border);
            /* border-top: 3px solid var(--yako-gold); */
            border-radius: 14px;
            background: #fff;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .bv-tile:hover {
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
        }

        .checklist-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--yako-green-soft);
            color: var(--yako-green);
            font-size: 1.3rem;
        }

        .bv-tile-title {
            font-weight: 700;
            font-size: .95rem;
            color: #0f172a;
            margin-bottom: .25rem;
        }

        .bv-tile-text {
            font-size: .83rem;
            color: var(--yako-muted);
            line-height: 1.6;
            margin: 0;
        }

        .bv-chips {
            display: flex;
            flex-wrap: wrap;
            gap: .4rem;
            margin-top: .6rem;
        }

        .bv-chip {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            padding: .25rem .65rem;
            border-radius: 50rem;
            font-size: .74rem;
            font-weight: 600;
            background: var(--yako-gold-soft);
            color: var(--yako-green);
            border: 1px solid rgba(249, 178, 51, .4);
        }

        /* ---------- Bandeau de démarrage ---------- */
        .bv-start {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1.25rem;
            padding: 1.35rem 1.5rem;
            border-radius: 16px;
            background: var(--yako-gold-soft);
            border: 1px solid rgba(249, 178, 51, .4);
            border-left: 5px solid var(--yako-gold);
        }

        .bv-start-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            min-width: 0;
            flex: 1 1 280px;
        }

        .bv-start-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            background: var(--yako-green);
            color: var(--yako-gold);
        }

        .bv-start-title {
            font-weight: 700;
            color: var(--yako-green);
            margin-bottom: .15rem;
        }

        .bv-start-text {
            font-size: .83rem;
            color: #4b5563;
            line-height: 1.55;
            margin: 0;
        }

        .btn-yako-primary {
            background-color: var(--yako-green);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 14px 30px;
            font-weight: 600;
            white-space: nowrap;
            transition: all .2s ease;
        }

        .btn-yako-primary:hover,
        .btn-yako-primary:focus {
            background-color: var(--yako-green-dark);
            color: #ffffff;
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
        }

        .btn-yako-primary i {
            color: var(--yako-gold);
        }

        @media (max-width: 767px) {
            .bv-hero {
                padding: 2rem 1.25rem 3.75rem;
            }

            .bv-hero h2 {
                font-size: 1.4rem;
            }

            .bv-status-wrap {
                margin: -2rem 1rem 0;
            }

            .bv-status,
            .bv-grid {
                grid-template-columns: 1fr;
            }

            .bv-body {
                padding: 1.5rem 1rem;
            }

            .bv-start {
                padding: 1.15rem;
            }

            .btn-yako-primary {
                width: 100%;
                text-align: center;
            }
        }
    </style>

    @php $prenom = Auth::user()->agent->prenom ?? ''; @endphp

    <div class="page-bienvenue py-5">
        <div class="container-fluid px-3 mx-auto" style="max-width: 900px;">
            <div class="card-bienvenue">

                {{-- En-tête --}}
                <div class="bv-hero">
                    <span class="badge-success-circle"><i class="bx bx-check"></i></span>
                    <h2>Bienvenue chez Yako Africa{{ $prenom ? ', ' . $prenom : '' }}</h2>
                    <p>
                        Votre onboarding est terminé. Votre profil est complet et votre code de déontologie validé.
                        Voici un récapitulatif des éléments et consignes clés de votre intégration.
                    </p>
                </div>

                {{-- Éléments validés --}}
                <div class="bv-status-wrap">
                    <div class="bv-status">
                        <div class="bv-status-item">
                            <span class="bv-status-check"><i class="bx bx-user-check"></i></span>
                            <div>
                                <div class="bv-status-title">Profil complété</div>
                                <div class="bv-status-sub">Vos informations personnelles et coordonnées d'urgence sont bien
                                    enregistrées.</div>
                            </div>
                        </div>
                        <div class="bv-status-item">
                            <span class="bv-status-check"><i class="bx bx-file-blank"></i></span>
                            <div>
                                <div class="bv-status-title">Code de déontologie signé</div>
                                <div class="bv-status-sub">Votre signature électronique a été enregistrée et validée.</div>
                                {{-- <a href="" target="_blank" rel="noopener" class="bv-status-link">
                                    <i class="bx bx-show"></i> Consulter le code
                                </a> --}}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bv-body">

                    {{-- Repères --}}
                    <h3 class="bv-section-title">Vos premiers repères</h3>

                    <div class="bv-grid">
                        <div class="bv-tile">
                            <span class="checklist-icon"><i class="bx bx-building-house"></i></span>
                            <div>
                                <div class="bv-tile-title">Règlement intérieur</div>
                                <p class="bv-tile-text">Prenez connaissance des horaires de travail, du respect des locaux
                                    et des consignes d'entreprise consultables depuis votre espace RH.</p>
                                <a href="{{ route('documents.show', 'reglement-interieur') }}" target="_blank"
                                    rel="noopener" class="bv-status-link">
                                    <i class="bx bx-show"></i> Consulter le règlement interieur
                                </a>
                            </div>
                        </div>

                        <div class="bv-tile">
                            <span class="checklist-icon"><i class="bx bx-closet"></i></span>
                            <div>
                                <div class="bv-tile-title">Dress code &amp; image de marque</div>
                                <p class="bv-tile-text">Tenue professionnelle / Business Casual exigée du lundi au jeudi, et
                                    tenue décontractée correcte autorisée le vendredi.</p>
                                <div class="bv-chips">
                                    <span class="bv-chip"><i class="bx bx-briefcase-alt-2"></i> Lun – Jeu : Business
                                        Casual</span>
                                    <span class="bv-chip"><i class="bx bx-t-shirt"></i> Ven : décontracté correct</span>
                                </div>
                                <a href="" target="_blank" rel="noopener" class="bv-status-link">
                                    <i class="bx bx-show"></i> Consulter le dress code complet
                                </a>
                            </div>
                        </div>

                        <div class="bv-tile" style="grid-column: 1 / -1;">
                            <span class="checklist-icon"><i class="bx bx-briefcase"></i></span>
                            <div>
                                <div class="bv-tile-title">Outils &amp; équipements</div>
                                <p class="bv-tile-text">Retrouvez l'accès à vos outils de travail, adresses emails et
                                    messagerie d'entreprise sur votre tableau de bord.</p>
                                <a href="{{ route('bibliotheque.index') }}" target="_blank" rel="noopener"
                                    class="bv-status-link">
                                    <i class="bx bx-library"></i> Accéder à la bibliothèque RH
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Démarrage + CTA --}}
                    <div class="bv-start">
                        <div class="bv-start-info">
                            <span class="bv-start-icon"><i class="bx bx-rocket"></i></span>
                            <div>
                                <div class="bv-start-title">Prêt pour le démarrage</div>
                                <p class="bv-start-text">Tout est configuré pour vous permettre de démarrer vos activités en
                                    toute sérénité.</p>
                            </div>
                        </div>
                        <a href="{{ route('dashboard') }}" class="btn btn-yako-primary shadow-sm">
                            Accéder à mon espace <i class="bx bx-right-arrow-alt ms-1"></i>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
