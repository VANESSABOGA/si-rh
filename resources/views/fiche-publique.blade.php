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

        .fp-page {
            padding: .5rem 0 2rem;
        }

        /* ============================================================
                                           CARTE PRINCIPALE
                                        ============================================================ */
        .fp-card {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(15, 23, 42, .08);
        }

        .fp-banner {
            height: 140px;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .35) 0, transparent 38%),
                linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            position: relative;
        }

        .fp-banner-pattern {
            position: absolute;
            inset: 0;
            opacity: .08;
            background-image:
                radial-gradient(circle at 20% 30%, #fff 1.5px, transparent 1.5px),
                radial-gradient(circle at 70% 60%, #fff 1.5px, transparent 1.5px),
                radial-gradient(circle at 40% 80%, #fff 1.5px, transparent 1.5px);
            background-size: 60px 60px;
        }

        .fp-banner-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(249, 178, 51, .2);
            color: var(--rh-gold);
            border: 1px solid rgba(249, 178, 51, .5);
            font-size: .72rem;
            font-weight: 700;
            padding: .35rem .85rem;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
        }

        .fp-avatar-wrapper {
            margin-top: -70px;
            margin-left: 2rem;
            position: relative;
            width: 130px;
            height: 130px;
        }

        .fp-avatar {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .15);
            background: #f1f5f9;
        }

        .fp-avatar-initials {
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            color: var(--rh-gold);
            font-weight: 800;
            font-size: 2.6rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            user-select: none;
        }

        .fp-status-dot {
            position: absolute;
            bottom: 8px;
            right: 8px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 4px solid #fff;
            background: var(--rh-success);
        }

        .fp-header {
            padding: 1.25rem 2rem 1rem;
        }

        .fp-name {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--rh-primary);
            margin: 0 0 .25rem;
            line-height: 1.2;
        }

        .fp-role {
            color: var(--rh-muted);
            font-size: .95rem;
            margin: 0;
            font-weight: 500;
        }

        .fp-role strong {
            color: #334155;
            font-weight: 700;
        }

        .fp-body {
            padding: 0 2rem 1.5rem;
        }

        .fp-section {
            padding-top: 1.25rem;
            border-top: 1px dashed var(--rh-border);
            margin-top: 1.25rem;
        }

        .fp-section:first-child {
            border-top: none;
            margin-top: 0;
        }

        .fp-section-title {
            font-size: .75rem;
            font-weight: 800;
            color: var(--rh-primary);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin: 0 0 .85rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .fp-section-title i {
            color: var(--rh-gold);
            font-size: 1.1rem;
        }

        .fp-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: .85rem;
        }

        .fp-info-item {
            display: flex;
            align-items: flex-start;
            gap: .65rem;
        }

        .fp-info-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .fp-info-content {
            flex: 1;
            min-width: 0;
        }

        .fp-info-label {
            font-size: .7rem;
            color: var(--rh-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin: 0 0 .15rem;
        }

        .fp-info-value {
            font-size: .88rem;
            color: #1e293b;
            font-weight: 600;
            margin: 0;
            line-height: 1.4;
            word-break: break-word;
        }

        .fp-info-value a {
            color: var(--rh-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .fp-info-value a:hover {
            color: var(--rh-gold-hover);
            text-decoration: underline;
        }

        .fp-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .6rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--rh-border);
            margin-top: 1.25rem;
        }

        .fp-action {
            background: #fff;
            border: 1px solid var(--rh-border);
            color: var(--rh-primary);
            font-weight: 600;
            font-size: .82rem;
            padding: .6rem 1.1rem;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            transition: all .15s ease;
            cursor: pointer;
        }

        .fp-action:hover {
            background: var(--rh-primary-light);
            border-color: var(--rh-primary);
            color: var(--rh-primary);
            transform: translateY(-1px);
        }

        .fp-action.primary {
            background: var(--rh-primary);
            color: #fff;
            border-color: var(--rh-primary);
        }

        .fp-action.primary:hover {
            background: var(--rh-primary-dark);
            color: #fff;
        }

        .fp-action.gold {
            background: var(--rh-gold);
            color: var(--rh-primary);
            border-color: var(--rh-gold);
        }

        .fp-action.gold:hover {
            background: var(--rh-gold-hover);
            color: var(--rh-primary);
        }

        /* ============================================================
                                           SIDEBAR
                                        ============================================================ */
        .fp-side-card {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 1.25rem 1.4rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }

        .fp-side-title {
            font-size: .75rem;
            font-weight: 800;
            color: var(--rh-primary);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin: 0 0 .85rem;
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .fp-side-title i {
            color: var(--rh-gold);
            font-size: 1.1rem;
        }

        .fp-side-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .fp-side-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: .55rem 0;
            border-bottom: 1px dashed var(--rh-border);
            font-size: .82rem;
        }

        .fp-side-list li:last-child {
            border-bottom: none;
        }

        .fp-side-list .label {
            color: var(--rh-muted);
            font-weight: 600;
        }

        .fp-side-list .value {
            color: #1e293b;
            font-weight: 700;
            text-align: right;
        }

        /* ============================================================
                                           MODE CARTE DE VISITE
                                        ============================================================ */
        .vcard-mode .fp-card:not(.vcard) {
            display: none;
        }

        .fp-card.vcard {
            display: none;
        }

        .vcard-mode .fp-card.vcard {
            display: block;
        }

        .fp-vcard {
            max-width: 520px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(15, 23, 42, .12);
        }

        .fp-vcard-top {
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .4) 0, transparent 45%),
                linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            color: #fff;
            padding: 1.5rem 1.75rem;
            position: relative;
            min-height: 130px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
        }

        .fp-vcard-top::after {
            content: '';
            position: absolute;
            right: -50px;
            bottom: -50px;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(249, 178, 51, .08);
        }

        .fp-vcard-brand {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-weight: 800;
            font-size: .95rem;
            letter-spacing: .5px;
        }

        .fp-vcard-brand i {
            color: var(--rh-gold);
            font-size: 1.5rem;
        }

        .fp-vcard-badge {
            background: rgba(249, 178, 51, .2);
            border: 1px solid rgba(249, 178, 51, .5);
            color: var(--rh-gold);
            font-size: .68rem;
            font-weight: 700;
            padding: .3rem .75rem;
            border-radius: 50rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            z-index: 1;
        }

        .fp-vcard-body {
            display: flex;
            align-items: flex-start;
            gap: 1.15rem;
            padding: 1.5rem 1.75rem;
            background: #fff;
        }

        .fp-vcard-avatar-wrap {
            position: relative;
            flex-shrink: 0;
        }

        .fp-vcard-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--rh-gold-light);
            background: #f1f5f9;
        }

        .fp-vcard-avatar-init {
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            color: var(--rh-gold);
            font-weight: 800;
            font-size: 2rem;
            letter-spacing: 1.5px;
            user-select: none;
        }

        .fp-vcard-info {
            flex: 1;
            min-width: 0;
        }

        .fp-vcard-name {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--rh-primary);
            margin: 0 0 .2rem;
            line-height: 1.2;
        }

        .fp-vcard-poste {
            font-size: .85rem;
            color: var(--rh-muted);
            font-weight: 600;
            margin: 0 0 .15rem;
        }

        .fp-vcard-direction {
            font-size: .78rem;
            color: #94a3b8;
            margin: 0;
        }

        .fp-vcard-divider {
            height: 1px;
            background: var(--rh-border);
            margin: 0 1.75rem;
        }

        .fp-vcard-contacts {
            padding: 1.15rem 1.75rem 1.4rem;
            display: grid;
            gap: .55rem;
        }

        .fp-vcard-contact {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-size: .82rem;
            color: #334155;
        }

        .fp-vcard-contact i {
            color: var(--rh-gold);
            font-size: 1rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .fp-vcard-contact a {
            color: #334155;
            text-decoration: none;
            font-weight: 500;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .fp-vcard-contact a:hover {
            color: var(--rh-primary);
        }

        .fp-vcard-footer {
            padding: .85rem 1.75rem;
            background: #f8fafc;
            border-top: 1px solid var(--rh-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: .7rem;
            color: var(--rh-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .fp-vcard-footer strong {
            color: var(--rh-primary);
        }

        /* ============================================================
                                           RESPONSIVE
                                        ============================================================ */
        @media (max-width: 768px) {
            .fp-avatar-wrapper {
                margin-left: 1.25rem;
                width: 100px;
                height: 100px;
                margin-top: -60px;
            }

            .fp-avatar {
                width: 100px;
                height: 100px;
            }

            .fp-avatar-initials {
                font-size: 2rem;
            }

            .fp-header {
                padding: 1rem 1.25rem .75rem;
            }

            .fp-body {
                padding: 0 1.25rem 1.25rem;
            }

            .fp-name {
                font-size: 1.25rem;
            }

            .fp-info-grid {
                grid-template-columns: 1fr;
            }

            .fp-vcard-body {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .fp-vcard-contacts {
                text-align: left;
            }
        }

        /* ============================================================
                IMPRESSION
            ============================================================ */
        @media print {

            .fp-actions,
            .fp-side-card,
            nav.breadcrumb,
            .fp-toolbar {
                display: none !important;
            }

            .fp-card,
            .fp-vcard {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }

            .fp-banner,
            .fp-vcard-top {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>

    @php
        $formaterDate = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '—';

        $formaterJourMois = function ($d) {
            if (!$d) {
                return '—';
            }
            return \Carbon\Carbon::parse($d)->locale('fr')->translatedFormat('d F');
        };

        $agent = $agent ?? auth()->user()?->agent;
        $affectation = $agent?->affectationActuelle;
        $contact = $agent?->contacts;

        // --- Photo / Initiales ---
        $photoPath = 'assets/images/agents/IMG_' . ($agent?->matricule ?? '') . '.JPG';
        $aUnePhoto = file_exists(public_path($photoPath));

        $initialeNom = strtoupper(substr($agent?->nom ?? '', 0, 1));
        $initialePrenom = strtoupper(substr($agent?->prenom ?? '', 0, 1));
        $initiales = $initialeNom . $initialePrenom;

        // --- Ancienneté ---
        $contratAncien = $agent?->contrats?->sortBy('date_debut')->first();
        $dateEmbauche = $contratAncien?->date_debut;
        $anciennete = $dateEmbauche ? \Carbon\Carbon::parse($dateEmbauche)->diff(now()) : null;

        // --- Anniversaire (jour + mois) ---
        $annivAujourdhui = false;
        if ($agent?->date_naissance) {
            $dna = \Carbon\Carbon::parse($agent->date_naissance);
            $annivAujourdhui = $dna->day === now()->day && $dna->month === now()->month;
        }

        // --- Poste affiché ---
        $posteAffiche = $affectation?->poste?->libelle ?? 'Agent';
    @endphp

    {{-- <div class="page-content fp-page"> --}}
    <div class="page-content">

        {{-- BREADCRUMB --}}
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}" style="color:#033f1f;">
                        <i class="bx bx-home-alt"></i> Accueil
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('list_agents') }}" style="color:#033f1f;">Annuaire</a>
                </li>
                <li class="breadcrumb-item active text-muted" aria-current="page">
                    {{ $agent?->nom }} {{ $agent?->prenom }}
                </li>
            </ol>
        </nav>

        @if (!$agent)
            <div class="alert alert-warning rounded-4 border-0 shadow-sm">
                <i class="bx bx-error-circle me-1"></i>
                Aucun agent associé à cette fiche.
            </div>
        @else
            {{-- BARRE D'OUTILS (toggle carte de visite + actions) --}}
            <div class="fp-toolbar d-flex flex-wrap gap-2 mb-3 justify-content-end" hidden>
                <button type="button" id="toggleVcard" class="fp-action" hidden>
                    <i class="bx bx-id-card"></i>
                    <span>Vue carte de visite</span>
                </button>
                <button type="button" class="fp-action" onclick="window.print()" hidden>
                    <i class="bx bx-printer"></i> Imprimer
                </button>
            </div>

            <div id="fp-container">

                {{-- ====================================================
                 VUE COMPLÈTE (défaut)
            ==================================================== --}}
                <div class="row g-4 fp-full-view">

                    <div class="col-lg-8">
                        <div class="fp-card">

                            {{-- Bannière --}}
                            <div class="fp-banner">
                                <div class="fp-banner-pattern"></div>

                                @if ($annivAujourdhui)
                                    <span class="fp-banner-badge"
                                        style="background: rgba(220,53,69,.25); color:#ffb3b3; border-color: rgba(220,53,69,.6);">
                                        🎂 Anniversaire aujourd'hui !
                                    </span>
                                @elseif ($agent->statut === 'actif')
                                    <span class="fp-banner-badge">
                                        <i class="bx bx-check-circle"></i> Agent actif
                                    </span>
                                @endif
                            </div>

                            {{-- Avatar --}}
                            <div class="fp-avatar-wrapper">
                                @if ($aUnePhoto)
                                    <img src="{{ asset($photoPath) }}" alt="{{ $agent->nom }} {{ $agent->prenom }}"
                                        class="fp-avatar">
                                @else
                                    <div class="fp-avatar fp-avatar-initials">{{ $initiales ?: '?' }}</div>
                                @endif
                                <span class="fp-status-dot" title="Actif"></span>
                            </div>

                            {{-- Nom + fonction --}}
                            <div class="fp-header">
                                <h1 class="fp-name">{{ $agent->nom }} {{ $agent->prenom }}</h1>
                                <p class="fp-role">
                                    <strong>{{ $posteAffiche }}</strong>
                                    @if ($affectation?->direction)
                                        <span class="mx-2">•</span>
                                        {{ $affectation->direction->libelle }}
                                    @endif
                                    <span class="mx-2">•</span>
                                    <strong style="color: var(--rh-gold)"> {{ $agent->matricule ?? '—' }}</strong>
                                </p>
                            </div>

                            {{-- Corps --}}
                            <div class="fp-body">

                                {{-- Section 1 : Informations professionnelles --}}
                                <div class="fp-section">
                                    {{-- <h6 class="fp-section-title">
                                        <i class="bx bx-briefcase"></i> Informations professionnelles
                                    </h6> --}}

                                    <div class="fp-info-grid">
                                        {{-- <div class="fp-info-item">
                                            <div class="fp-info-icon"><i class="bx bx-id-card"></i></div>
                                            <div class="fp-info-content">
                                                <p class="fp-info-label">Matricule</p>
                                                <p class="fp-info-value font-monospace">{{ $agent->matricule ?? '—' }}</p>
                                            </div>
                                        </div> --}}

                                        {{-- <div class="fp-info-item">
                                            <div class="fp-info-icon"><i class="bx bx-buildings"></i></div>
                                            <div class="fp-info-content">
                                                <p class="fp-info-label">Direction</p>
                                                <p class="fp-info-value">{{ $affectation?->direction?->libelle ?? '—' }}
                                                </p>
                                            </div>
                                        </div> --}}

                                        {{-- <div class="fp-info-item">
                                            <div class="fp-info-icon"><i class="bx bx-sitemap"></i></div>
                                            <div class="fp-info-content">
                                                <p class="fp-info-label">Département</p>
                                                <p class="fp-info-value">{{ $affectation?->departement?->libelle ?? '—' }}
                                                </p>
                                            </div>
                                        </div> --}}

                                        {{-- <div class="fp-info-item">
                                            <div class="fp-info-icon"><i class="bx bx-user-pin"></i></div>
                                            <div class="fp-info-content">
                                                <p class="fp-info-label">Service</p>
                                                <p class="fp-info-value">{{ $affectation?->service?->libelle ?? '—' }}</p>
                                            </div>
                                        </div> --}}

                                        {{-- @if ($affectation?->superviseur)
                                            <div class="fp-info-item">
                                                <div class="fp-info-icon"><i class="bx bx-user-check"></i></div>
                                                <div class="fp-info-content">
                                                    <p class="fp-info-label">Responsable hiérarchique</p>
                                                    <p class="fp-info-value">
                                                        {{ $affectation->superviseur->nom }}
                                                        {{ $affectation->superviseur->prenom }}
                                                    </p>
                                                </div>
                                            </div>
                                        @endif --}}

                                        {{-- @if ($dateEmbauche)
                                            <div class="fp-info-item">
                                                <div class="fp-info-icon"><i class="bx bx-calendar-check"></i></div>
                                                <div class="fp-info-content">
                                                    <p class="fp-info-label">Date d'embauche</p>
                                                    <p class="fp-info-value">
                                                        {{ $formaterDate($dateEmbauche) }}
                                                        @if ($anciennete)
                                                            <br>
                                                            <small class="text-muted">
                                                                ({{ $anciennete->y }}
                                                                an{{ $anciennete->y > 1 ? 's' : '' }}
                                                                @if ($anciennete->m > 0)
                                                                    et {{ $anciennete->m }} mois
                                                                @endif
                                                                d'ancienneté)
                                                            </small>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        @endif --}}
                                    </div>
                                </div>

                                {{-- Section 2 : Coordonnées --}}
                                @if ($contact)
                                    <div class="fp-section">
                                        <h6 class="fp-section-title">
                                            <i class="bx bx-phone"></i> Coordonnées
                                        </h6>

                                        <div class="fp-info-grid">
                                            @if ($contact->email_pro)
                                                <div class="fp-info-item">
                                                    <div class="fp-info-icon"><i class="bx bx-envelope"></i></div>
                                                    <div class="fp-info-content">
                                                        <p class="fp-info-label">Email professionnel</p>
                                                        <p class="fp-info-value">
                                                            <a
                                                                href="mailto:{{ $contact->email_pro }}">{{ $contact->email_pro }}</a>
                                                        </p>
                                                    </div>
                                                </div>
                                            @endif

                                            @if ($contact->telephone_pro)
                                                <div class="fp-info-item">
                                                    <div class="fp-info-icon"><i class="bx bx-phone"></i></div>
                                                    <div class="fp-info-content">
                                                        <p class="fp-info-label">Téléphone professionnel</p>
                                                        <p class="fp-info-value">
                                                            <a
                                                                href="tel:{{ $contact->telephone_pro }}">{{ $contact->telephone_pro }}</a>
                                                        </p>
                                                    </div>
                                                </div>
                                            @endif

                                            @if ($contact->telephone_perso)
                                                <div class="fp-info-item">
                                                    <div class="fp-info-icon"><i class="bx bx-mobile"></i></div>
                                                    <div class="fp-info-content">
                                                        <p class="fp-info-label">Téléphone personnel</p>
                                                        <p class="fp-info-value">
                                                            <a
                                                                href="tel:{{ $contact->telephone_perso }}">{{ $contact->telephone_perso }}</a>
                                                        </p>
                                                    </div>
                                                </div>
                                            @endif

                                            {{-- @if ($contact->adresse)
                                                <div class="fp-info-item">
                                                    <div class="fp-info-icon"><i class="bx bx-map"></i></div>
                                                    <div class="fp-info-content">
                                                        <p class="fp-info-label">Adresse</p>
                                                        <p class="fp-info-value">{{ $contact->adresse }}</p>
                                                    </div>
                                                </div>
                                            @endif --}}
                                        </div>
                                    </div>
                                @endif

                                {{-- Section 3 : À propos --}}
                                @if ($agent->about_me)
                                    <div class="fp-section">
                                        <h6 class="fp-section-title">
                                            <i class="bx bx-user-circle"></i> À propos
                                        </h6>
                                        <p class="text-muted mb-0" style="line-height: 1.7; font-size: .88rem;">
                                            {{ $agent->about_me }}
                                        </p>
                                    </div>
                                @endif

                                {{-- Section 4 : Actions --}}
                                <div class="fp-actions">
                                    @if ($contact?->email_pro)
                                        <a href="mailto:{{ $contact->email_pro }}" class="fp-action primary">
                                            <i class="bx bx-envelope"></i> Envoyer un email
                                        </a>
                                    @endif

                                    @if ($contact?->telephone_pro)
                                        <a href="tel:{{ $contact->telephone_pro }}" class="fp-action gold">
                                            <i class="bx bx-phone"></i> Appeler
                                        </a>
                                    @endif

                                    @can('viewAny', App\Models\Agent::class)
                                        <a href="{{ route('admins.agents.show', $agent) }}" class="fp-action">
                                            <i class="bx bx-edit"></i> Fiche admin
                                        </a>
                                    @endcan
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- SIDEBAR --}}
                    <div class="col-lg-4">

                        <div class="fp-side-card">
                            <h6 class="fp-side-title">
                                <i class="bx bx-stats"></i> En bref
                            </h6>
                            <ul class="fp-side-list">
                                <li>
                                    <span class="label">Statut</span>
                                    <span class="value">
                                        <span class="badge rounded-pill"
                                            style="background: rgba(25,135,84,.1); color: var(--rh-success); border: 1px solid rgba(25,135,84,.25); font-size:.7rem;">
                                            <i class="bx bx-check-circle"></i> Actif
                                        </span>
                                    </span>
                                </li>

                                @if ($anciennete)
                                    <li>
                                        <span class="label">Ancienneté</span>
                                        <span class="value">
                                            {{ $anciennete->y }} an{{ $anciennete->y > 1 ? 's' : '' }}
                                            @if ($anciennete->m > 0)
                                                et {{ $anciennete->m }} mois
                                            @endif
                                        </span>
                                    </li>
                                @endif



                                @if ($affectation?->date_debut)
                                    <li>
                                        <span class="label">Poste actuel depuis</span>
                                        <span class="value">
                                            {{-- {{ $formaterDate($affectation->date_debut) }} --}}
                                            {{ $formaterDate($dateEmbauche) }}
                                        </span>
                                    </li>
                                @endif

                                @if ($agent->date_naissance)
                                    <li>
                                        <span class="label">
                                            <i class="bx bx-cake" style="color: var(--rh-gold);"></i>
                                            Anniversaire
                                        </span>
                                        <span class="value">{{ $formaterJourMois($agent->date_naissance) }}</span>
                                    </li>
                                @endif

                            </ul>
                        </div>

                        @if ($affectation?->direction || $affectation?->departement || $affectation?->service)
                            <div class="fp-side-card">
                                <h6 class="fp-side-title">
                                    <i class="bx bx-map-pin"></i> Localisation interne
                                </h6>
                                <ul class="fp-side-list">
                                    @if ($affectation?->direction)
                                        <li>
                                            <span class="label">Direction</span>
                                            <span class="value">{{ $affectation->direction->libelle }}</span>
                                        </li>
                                    @endif
                                    @if ($affectation?->departement)
                                        <li>
                                            <span class="label">Département</span>
                                            <span class="value">{{ $affectation->departement->libelle }}</span>
                                        </li>
                                    @endif
                                    @if ($affectation?->service)
                                        <li>
                                            <span class="label">Service</span>
                                            <span class="value">{{ $affectation->service->libelle }}</span>
                                        </li>
                                    @endif
                                    @if ($affectation?->poste)
                                        <li>
                                            <span class="label">Poste</span>
                                            <span class="value">{{ $affectation->poste->libelle }}</span>
                                        </li>
                                    @endif
                                    @if ($affectation?->superviseur)
                                        <li>
                                            <span class="label">Responsable hiérarchique</span>
                                            <span class="value">
                                                {{ $affectation->superviseur->nom }}
                                                {{ $affectation->superviseur->prenom }}</span>
                                        </li>
                                    @endif



                                </ul>
                            </div>
                        @endif

                        <a href="{{ route('agents.annuaire') }}" class="fp-action w-100 justify-content-center">
                            <i class="bx bx-arrow-back"></i> Retour à l'annuaire
                        </a>
                    </div>
                </div>

                {{-- ====================================================
                 VUE CARTE DE VISITE
            ==================================================== --}}
                <div class="fp-card vcard">

                    <div class="fp-vcard">
                        {{-- En-tête --}}
                        <div class="fp-vcard-top">
                            <div class="fp-vcard-brand">
                                <i class="bx bxs-business"></i>
                                <span>YAKO AFRICA</span>
                            </div>
                            <span class="fp-vcard-badge">
                                {{ $agent->statut === 'actif' ? 'Actif' : ucfirst($agent->statut) }}
                            </span>
                        </div>

                        {{-- Corps --}}
                        <div class="fp-vcard-body">
                            <div class="fp-vcard-avatar-wrap">
                                @if ($aUnePhoto)
                                    <img src="{{ asset($photoPath) }}" alt="{{ $agent->nom }} {{ $agent->prenom }}"
                                        class="fp-vcard-avatar">
                                @else
                                    <div class="fp-vcard-avatar fp-vcard-avatar-init">{{ $initiales ?: '?' }}</div>
                                @endif
                            </div>

                            <div class="fp-vcard-info">
                                <h2 class="fp-vcard-name">{{ $agent->nom }} {{ $agent->prenom }}</h2>
                                <p class="fp-vcard-poste">{{ $posteAffiche }}</p>
                                @if ($affectation?->direction)
                                    <p class="fp-vcard-direction">
                                        <i class="bx bx-buildings"></i>
                                        {{ $affectation->direction->libelle }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="fp-vcard-divider"></div>

                        {{-- Contacts --}}
                        <div class="fp-vcard-contacts">
                            @if ($contact?->email_pro)
                                <div class="fp-vcard-contact">
                                    <i class="bx bx-envelope"></i>
                                    <a href="mailto:{{ $contact->email_pro }}">{{ $contact->email_pro }}</a>
                                </div>
                            @endif

                            @if ($contact?->telephone_pro)
                                <div class="fp-vcard-contact">
                                    <i class="bx bx-phone"></i>
                                    <a href="tel:{{ $contact->telephone_pro }}">{{ $contact->telephone_pro }}</a>
                                </div>
                            @endif

                            @if ($contact?->telephone_perso)
                                <div class="fp-vcard-contact">
                                    <i class="bx bx-mobile"></i>
                                    <a href="tel:{{ $contact->telephone_perso }}">{{ $contact->telephone_perso }}</a>
                                </div>
                            @endif

                            @if ($contact?->adresse)
                                <div class="fp-vcard-contact">
                                    <i class="bx bx-map"></i>
                                    <span>{{ $contact->adresse }}</span>
                                </div>
                            @endif

                            @if ($agent->matricule)
                                <div class="fp-vcard-contact">
                                    <i class="bx bx-id-card"></i>
                                    <span>Matricule : <strong>{{ $agent->matricule }}</strong></span>
                                </div>
                            @endif

                            @if ($agent->date_naissance)
                                <div class="fp-vcard-contact">
                                    <i class="bx bx-cake"></i>
                                    <span>Anniversaire : {{ $formaterJourMois($agent->date_naissance) }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- Pied --}}
                        <div class="fp-vcard-footer">
                            <span>SI-RH</span>
                            <strong>YAKO AFRICA</strong>
                        </div>
                    </div>
                </div>

            </div>{{-- /#fp-container --}}

        @endif
    </div>

    {{-- @push('scripts') --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('toggleVcard');
            const container = document.getElementById('fp-container');

            if (!btn || !container) return;

            btn.addEventListener('click', function() {
                container.classList.toggle('vcard-mode');

                const isVcard = container.classList.contains('vcard-mode');
                btn.innerHTML = isVcard ?
                    '<i class="bx bx-user"></i> <span>Vue complète</span>' :
                    '<i class="bx bx-id-card"></i> <span>Vue carte de visite</span>';
            });
        });
    </script>
    {{-- @endpush --}}

@endsection
