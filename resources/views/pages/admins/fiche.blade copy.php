@extends('layouts.main')

@section('content')

    {{-- ========================================================================
        CSS scopé — Charte RH (#033f1f & #F9B233)
    ========================================================================= --}}
    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-soft: rgba(3, 63, 31, 0.07);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-gold-soft: rgba(249, 178, 51, 0.16);
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
            --rh-radius: 14px;
        }

        .rh-page-title { color: var(--rh-primary); font-weight: 700; }

        /* ---------- Hero (version d'origine) ---------- */
        .rh-hero {
            position: relative;
            border-radius: var(--rh-radius);
            overflow: hidden;
            background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            box-shadow: 0 10px 30px rgba(3, 63, 31, 0.12);
        }
        .rh-hero-cover {
            height: 100px;
            background: linear-gradient(120deg, rgba(2, 43, 21, 0.9) 0%, rgba(3, 63, 31, 0.7) 50%, rgba(249, 178, 51, 0.25) 100%);
        }
        .rh-hero-body { margin-top: -50px; padding: 0 2rem 1.75rem; }
        .rh-avatar-wrap { position: relative; flex-shrink: 0; }
        .rh-avatar-frame {
            width: 110px; height: 110px;
            border: 4px solid #ffffff;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            background-color: #ffffff;
        }
        .rh-avatar-placeholder {
            width: 100%; height: 100%;
            background: rgba(249, 178, 51, 0.15);
            color: var(--rh-gold);
            font-weight: 700;
            border: 2px solid var(--rh-gold);
        }
        .rh-avatar-edit {
            position: absolute; bottom: 2px; right: 2px;
            width: 32px; height: 32px;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid #ffffff;
            background-color: var(--rh-gold);
            color: var(--rh-primary);
            transition: transform .2s ease, background-color .2s ease;
        }
        .rh-avatar-edit:hover { transform: scale(1.08); background-color: var(--rh-gold-hover); color: var(--rh-primary); }

        .rh-btn-gold {
            background-color: var(--rh-gold); color: var(--rh-primary);
            border: 1px solid var(--rh-gold); font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all .2s ease;
        }
        .rh-btn-gold:hover { background-color: var(--rh-gold-hover); color: var(--rh-primary); border-color: var(--rh-gold-hover); }
        .rh-btn-light {
            background-color: rgba(255, 255, 255, 0.15); color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3); font-weight: 600;
            backdrop-filter: blur(4px); transition: all .2s ease;
        }
        .rh-btn-light:hover { background-color: rgba(255, 255, 255, 0.25); color: #ffffff; border-color: rgba(255, 255, 255, 0.5); }

        .rh-badge-conformite {
            background-color: rgba(25, 135, 84, 0.15); color: #d1fae5;
            border: 1px solid rgba(25, 135, 84, 0.4);
            font-size: .72rem; padding: .3rem .7rem; border-radius: 50rem;
            display: inline-flex; align-items: center; gap: .35rem; font-weight: 600;
        }
        .rh-badge-conformite.ko { background-color: rgba(249, 178, 51, 0.15); color: #fef3c7; border-color: rgba(249, 178, 51, 0.4); }

        /* ---------- Cartes stats rapides (version d'origine) ---------- */
        .rh-stat-card {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: var(--rh-radius);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .rh-stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05); }
        .rh-stat-icon {
            width: 44px; height: 44px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
            background: var(--rh-primary-soft); color: var(--rh-primary);
        }

        /* ---------- Affectation actuelle ---------- */
        .rh-aff-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .75rem 1rem; padding: 1.25rem 1.25rem 1rem; }
        .rh-aff-poste { display: flex; align-items: center; gap: .85rem; min-width: 0; }
        .rh-aff-poste-icon {
            width: 48px; height: 48px; border-radius: 12px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
            background: var(--rh-gold); color: var(--rh-primary);
        }
        .rh-aff-poste-label { font-size: .76rem; color: var(--rh-muted); }
        .rh-aff-poste-title { font-size: 1.15rem; font-weight: 700; color: var(--rh-primary); line-height: 1.25; }
        .rh-aff-since {
            display: inline-flex; align-items: center; gap: .4rem;
            background: var(--rh-primary-soft); color: var(--rh-primary);
            font-size: .78rem; font-weight: 600; padding: .4rem .8rem; border-radius: 50rem;
        }
        .rh-aff-chain { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.6rem; padding: 0 1.25rem 1.25rem; }
        .rh-aff-node {
            position: relative; display: flex; align-items: flex-start; gap: .7rem;
            border: 1px solid var(--rh-border); border-radius: 12px; padding: .85rem .9rem;
            background: #fbfcfd; min-width: 0;
        }
        .rh-aff-node:not(:last-child)::after {
            content: '\ea4e'; font-family: 'boxicons'; position: absolute; right: -1.45rem; top: 50%;
            transform: translateY(-50%); color: var(--rh-gold); font-size: 1.3rem;
        }
        .rh-aff-node-icon {
            width: 34px; height: 34px; border-radius: 9px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            background: var(--rh-primary-soft); color: var(--rh-primary); font-size: 1.1rem;
        }
        .rh-aff-node-label { font-size: .74rem; color: var(--rh-muted); }
        .rh-aff-node-value { font-size: .88rem; font-weight: 600; color: #0f172a; line-height: 1.3; word-break: break-word; }
        .rh-aff-foot {
            display: flex; align-items: center; gap: .75rem;
            padding: .9rem 1.25rem; background: #f8fafc; border-top: 1px solid var(--rh-border);
        }
        .rh-aff-sup-avatar {
            width: 38px; height: 38px; border-radius: 50%; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            background: var(--rh-primary); color: var(--rh-gold); font-weight: 700; font-size: .82rem;
        }
        .rh-aff-sup-label { font-size: .74rem; color: var(--rh-muted); }
        .rh-aff-sup-name { font-size: .9rem; font-weight: 600; color: #0f172a; }

        /* ---------- Cartes ---------- */
        .rh-card {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            overflow: hidden;
        }
        .rh-card-header {
            display: flex; align-items: center; gap: .6rem;
            padding: 1rem 1.25rem .85rem;
            border-bottom: 1px solid var(--rh-border);
            background: #fff;
        }
        .rh-card-header .rh-ico {
            width: 32px; height: 32px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            background: var(--rh-primary-soft); color: var(--rh-primary); font-size: 1.1rem;
        }
        .rh-card-header h6 { margin: 0; font-weight: 700; font-size: .98rem; color: var(--rh-primary); }
        .rh-card-header .rh-aside-note { margin-left: auto; font-size: .75rem; color: var(--rh-muted); }
        .rh-card.danger { border-color: #f5c2c7; }
        .rh-card.danger .rh-ico { background: rgba(220, 53, 69, .1); color: #dc3545; }
        .rh-card.danger h6 { color: #b02a37; }

        /* Liste définition (label / valeur) */
        .rh-dl { margin: 0; padding: .35rem 1.25rem .6rem; }
        .rh-dl-row {
            display: flex; justify-content: space-between; align-items: baseline; gap: 1rem;
            padding: .6rem 0; border-bottom: 1px solid #f1f5f9;
        }
        .rh-dl-row:last-child { border-bottom: none; }
        .rh-dl dt { font-weight: 500; font-size: .82rem; color: var(--rh-muted); flex-shrink: 0; margin: 0; }
        .rh-dl dd { margin: 0; font-weight: 600; font-size: .86rem; color: #0f172a; text-align: right; min-width: 0; word-break: break-word; }
        .rh-dl dd a { color: inherit; text-decoration: none; border-bottom: 1px dotted var(--rh-gold); }
        .rh-dl dd a:hover { color: var(--rh-primary); border-bottom-style: solid; }
        .rh-dl dd small { display: block; font-weight: 400; color: var(--rh-muted); }

        /* Grille de faits (affectation / contrat) */
        .rh-facts { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1.1rem 1.5rem; padding: 1.25rem; }
        .rh-fact { padding-left: .85rem; border-left: 3px solid var(--rh-gold); }
        .rh-fact-label { font-size: .76rem; color: var(--rh-muted); margin-bottom: .1rem; }
        .rh-fact-value { font-weight: 600; font-size: .92rem; color: #0f172a; }
        .rh-fact-value small { display: block; font-weight: 400; color: var(--rh-muted); font-size: .76rem; }

        .rh-empty { padding: 1.5rem 1.25rem; text-align: center; color: var(--rh-muted); font-size: .86rem; }
        .rh-empty i { display: block; font-size: 1.6rem; color: #cbd5e1; margin-bottom: .25rem; }

        /* Badges */
        .rh-badge-primary { background: var(--rh-primary); color: #fff; font-weight: 600; }
        .rh-badge-gold { background: var(--rh-gold); color: var(--rh-primary); font-weight: 700; }

        /* Consentements */
        .rh-consent { display: flex; align-items: center; gap: .8rem; padding: .8rem 1.25rem; border-bottom: 1px solid #f1f5f9; }
        .rh-consent:last-child { border-bottom: none; }
        .rh-consent-icon {
            width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 1.15rem;
        }
        .rh-consent.ok .rh-consent-icon { background: rgba(25, 135, 84, .12); color: #198754; }
        .rh-consent.ko .rh-consent-icon { background: rgba(220, 53, 69, .1); color: #dc3545; }
        .rh-consent-title { font-size: .84rem; font-weight: 600; color: #0f172a; line-height: 1.25; }
        .rh-consent-sub { font-size: .74rem; color: var(--rh-muted); }
        .rh-consent.ko .rh-consent-sub { color: #dc3545; }

        /* Timeline des affectations */
        .rh-timeline { list-style: none; margin: 0; padding: 1.25rem 1.25rem 1rem 2rem; position: relative; }
        .rh-timeline::before { content: ''; position: absolute; left: 1.55rem; top: 1.6rem; bottom: 1.6rem; width: 2px; background: var(--rh-border); }
        .rh-tl-item { position: relative; padding: 0 0 1.15rem 1.5rem; }
        .rh-tl-item:last-child { padding-bottom: .25rem; }
        .rh-tl-item::before {
            content: ''; position: absolute; left: -.05rem; top: .3rem;
            width: 12px; height: 12px; border-radius: 50%;
            background: #fff; border: 2px solid #94a3b8;
        }
        .rh-tl-item.current::before { background: var(--rh-gold); border-color: var(--rh-primary); }
        .rh-tl-title { font-weight: 600; font-size: .9rem; color: #0f172a; }
        .rh-tl-sub { font-size: .8rem; color: var(--rh-muted); }
        .rh-tl-date { font-size: .76rem; color: var(--rh-muted); }

        .rh-table th {
            background: #f8fafc; color: var(--rh-primary);
            font-size: .78rem; font-weight: 700;
            border-bottom: 2px solid var(--rh-border);
            padding: .7rem .75rem; white-space: nowrap;
        }
        .rh-table td { font-size: .85rem; padding: .7rem .75rem; }

        .rh-about { padding: 1.1rem 1.25rem; font-size: .92rem; line-height: 1.75; color: #475569; max-width: 75ch; }

        @media (min-width: 1200px) { .rh-sticky { position: sticky; top: 1rem; } }
        @media (max-width: 991px) {
            .rh-hero-body { margin-top: 0; padding-top: 1.5rem; }
        }
        @media (max-width: 767px) {
            .rh-aff-chain { grid-template-columns: 1fr; gap: 1.4rem; }
            .rh-aff-node:not(:last-child)::after { right: auto; left: 50%; top: auto; bottom: -1.5rem; transform: translateX(-50%) rotate(90deg); }
        }
        @media (max-width: 480px) {
            .rh-dl-row { flex-direction: column; gap: .1rem; }
            .rh-dl dd { text-align: left; }
        }
    </style>

    @php
        $contact = $agent->contacts;
        $urgence = $agent->urgences->first();

        $photoUrl = asset("assets/images/agents/IMG_{$agent->matricule}.JPG");
        $photoExiste = file_exists(public_path("assets/images/agents/IMG_{$agent->matricule}.JPG"));
        $initiales = strtoupper(Str::substr($agent->nom ?? '', 0, 1) . Str::substr($agent->prenom ?? '', 0, 1));

        $formaterDate = fn($date) => $date ? \Carbon\Carbon::parse($date)->format('d/m/Y') : '--';
        $formaterDateHeure = fn($date) => $date ? \Carbon\Carbon::parse($date)->format('d/m/Y à H:i') : null;

        $nomAffiche = $agent->nom;
        $prenomAffiche = $agent->prenom;
        $modalId = 'agentModal' . $agent->id;

        $tousConsentements = $agent->accepte_cgu && $agent->accepte_notice && $agent->signature_deontologie;

        // Identité
        $identite = [
            'Sexe' => $agent->sexe === 'M' ? 'Masculin' : ($agent->sexe === 'F' ? 'Féminin' : '-'),
            'Date de naissance' => $formaterDate($agent->date_naissance),
            'Lieu de naissance' => $agent->lieu_naissance ?? '-',
            'Nationalité' => $agent->nationalite ?? '-',
            'Situation familiale' => $agent->situation_familiale ?? '-',
            'Identifiant' => $agent->identifiant_agent ?? '-',
        ];

        // Contact (href optionnel pour les liens cliquables)
        $contacts = [
            ['Tél. professionnel', $contact?->telephone_pro, $contact?->telephone_pro ? 'tel:' . $contact->telephone_pro : null],
            ['Tél. personnel', $contact?->telephone_perso, $contact?->telephone_perso ? 'tel:' . $contact->telephone_perso : null],
            ['WhatsApp', $contact?->whatsapp, $contact?->whatsapp ? 'https://wa.me/' . preg_replace('/\D/', '', $contact->whatsapp) : null],
            ['Email pro', $contact?->email_pro, $contact?->email_pro ? 'mailto:' . $contact->email_pro : null],
            ['Email perso', $contact?->email_perso, $contact?->email_perso ? 'mailto:' . $contact->email_perso : null],
        ];

        // Documents sociaux & fiscaux
        $documents = [
            ['bx-shield-alt-2', 'N° CNPS', $agent->numero_cnps],
            ['bx-receipt', 'N° Contribuable', $agent->numero_contribuable],
            ['bx-credit-card', 'RIB', $agent->rib],
        ];
        $aucunDocument = !$agent->numero_cnps && !$agent->numero_contribuable && !$agent->rib;

        // Consentements
        $consentements = [
            ['bx-file', 'Conditions générales d\'utilisation', (bool) $agent->accepte_cgu, $agent->date_acceptation_cgu, 'Accepté', 'Non accepté'],
            ['bx-lock-alt', 'Notice de confidentialité', (bool) $agent->accepte_notice, $agent->date_acceptation_notice, 'Accepté', 'Non accepté'],
            ['bx-award', 'Charte de déontologie', (bool) $agent->signature_deontologie, $agent->date_signature_deontologie, 'Signé', 'Non signé'],
        ];
    @endphp

    <div class="page-content">

        {{-- ====================================================================
            BREADCRUMB
        ===================================================================== --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 rh-page-title">
                {{ $isAdminView ? 'ADMIN RH' : 'Mes données' }}
            </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        @if ($isAdminView)
                            <li class="breadcrumb-item">
                                <a href="{{ route('list_agents') }}" class="text-decoration-none"
                                    style="color: var(--rh-primary);">Gestion des agents</a>
                            </li>
                            <li class="breadcrumb-item active text-muted">{{ $agent->nom }} {{ $agent->prenom }}</li>
                        @else
                            <li class="breadcrumb-item active text-muted">Ma fiche signalétique</li>
                        @endif
                    </ol>
                </nav>
            </div>
        </div>

        {{-- ====================================================================
            HERO — En-tête profil
        ===================================================================== --}}
        <div class="rh-hero mb-4">
            <div class="rh-hero-cover"></div>

            <div class="rh-hero-body d-flex flex-column flex-lg-row align-items-center align-items-lg-end gap-3">

                {{-- Avatar & modification photo --}}
                <div class="rh-avatar-wrap">
                    <div
                        class="rounded-circle rh-avatar-frame overflow-hidden d-flex align-items-center justify-content-center bg-white shadow">
                        @if ($photoExiste)
                            <img id="avatarPreviewHeader" src="{{ $photoUrl }}"
                                alt="Photo de {{ $nomAffiche }} {{ $prenomAffiche }}"
                                style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <span id="avatarPlaceholderHeader"
                                class="rh-avatar-placeholder d-flex align-items-center justify-content-center rounded-circle fs-3 fw-bold">
                                {{ $initiales ?: '?' }}
                            </span>
                        @endif
                    </div>

                    <button type="button" class="btn btn-sm rounded-circle rh-avatar-edit shadow-sm" data-bs-toggle="modal"
                        data-bs-target="#updatePhotoModal" title="Modifier la photo de profil">
                        <i class="bx bx-camera fs-6"></i>
                    </button>
                </div>

                {{-- Identité & poste --}}
                <div class="flex-grow-1 text-center text-lg-start mb-2 mb-lg-0 text-white">
                    <h1
                        class="h3 fw-bold mb-1 text-white d-flex align-items-center justify-content-center justify-content-lg-start flex-wrap gap-2">
                        <span>{{ $nomAffiche }} {{ $prenomAffiche }}</span>

                        @if ($agent->statut === 'actif')
                            <span
                                class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fs-7">●
                                Actif</span>
                        @else
                            <span
                                class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1 fs-7">{{ ucfirst($agent->statut ?? 'Inactif') }}</span>
                        @endif

                        @if ($tousConsentements)
                            <span class="rh-badge-conformite" title="Tous les consentements ont été signés">
                                <i class="bx bx-shield-quarter"></i> Conforme
                            </span>
                        @else
                            <span class="rh-badge-conformite ko" title="Certains consentements sont manquants">
                                <i class="bx bx-shield-x"></i> Consentements incomplets
                            </span>
                        @endif
                    </h1>

                    <div
                        class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start gap-3 opacity-90 fs-6 mt-2">
                        <span>
                            <i class="bx bx-id-card me-1" style="color: var(--rh-gold, #F9B233);"></i>
                            Matricule : <strong class="text-white">{{ $agent->matricule ?? '-' }}</strong>
                        </span>
                        <span class="opacity-25">|</span>
                        <span>
                            <i class="bx bx-briefcase me-1" style="color: var(--rh-gold, #F9B233);"></i>
                            <span class="text-white">{{ $affectationActuelle?->poste?->libelle ?? 'Poste non renseigné' }}</span>
                            @if ($affectationActuelle?->direction)
                                <small class="text-white-50">({{ $affectationActuelle->direction->libelle }})</small>
                            @endif
                        </span>
                        <span class="opacity-25">|</span>
                        <span>
                            <i class="bx bx-time-five me-1" style="color: var(--rh-gold, #F9B233);"></i>
                            Ancienneté : <strong class="text-white">{{ $anciennete ?? 'Non renseignée' }}</strong>
                        </span>
                    </div>
                </div>

                {{-- Actions rapides --}}
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <a href="https://e-card.yakoafricassur.com/qrcode/{{ $contact?->email_pro ?? ($contact?->email_perso ?? '') }}"
                        target="_blank" rel="noopener" aria-label="Voir ma carte de visite"
                        class="btn rh-btn-gold px-3 py-2 rounded-3">
                        <i class="bx bxs-id-card me-1"></i> Carte de visite
                    </a>

                    <button type="button" class="btn rh-btn-gold px-3 py-2 rounded-3" data-bs-toggle="modal"
                        data-bs-target="#{{ $modalId }}">
                        <i class="bx bx-edit me-1"></i> Modifier
                    </button>

                    @if ($isAdminView)
                        <a href="{{ route('list_agents') }}" class="btn rh-btn-light px-3 py-2 rounded-3">
                            <i class="bx bx-arrow-back me-1"></i> Retour
                        </a>
                    @endif
                </div>

            </div>
        </div>

        {{-- ====================================================================
            STATS RAPIDES
        ===================================================================== --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-badge-check fs-4"></i></div>
                        <div>
                            <div class="text-muted fs-7">Matricule</div>
                            <div class="fw-bold text-dark">{{ $agent->matricule ?? '--' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-calendar-check fs-4"></i></div>
                        <div>
                            <div class="text-muted fs-7">Ancienneté</div>
                            <div class="fw-bold text-dark">{{ $anciennete ?: '--' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-buildings fs-4"></i></div>
                        <div>
                            <div class="text-muted fs-7">Service</div>
                            <div class="fw-bold text-dark text-truncate" style="max-width: 140px;"
                                title="{{ $affectationActuelle?->service?->libelle }}">
                                {{ $affectationActuelle?->service?->libelle ?? '--' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-calendar-event fs-4"></i></div>
                        <div>
                            <div class="text-muted fs-7">Date d'embauche</div>
                            <div class="fw-bold text-dark">{{ $formaterDate($contratActuel->date_debut ?? null) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ====================================================================
            MODALE — Photo de profil
        ===================================================================== --}}
        <div class="modal fade" id="updatePhotoModal" tabindex="-1" aria-labelledby="updatePhotoModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
                    <form action="{{ route('agents.update_photo', $agent->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-header text-white" style="background-color: #033f1f;">
                            <h5 class="text-white m-0 fs-6 fw-bold" id="updatePhotoModalLabel">
                                <i class="bx bx-camera me-2" style="color: #F9B233;"></i> Changer la photo de profil
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Fermer"></button>
                        </div>

                        <div class="modal-body p-4 text-center">
                            <div class="mb-3 d-flex justify-content-center">
                                <div class="rounded-circle border border-3 shadow-sm overflow-hidden"
                                    style="width:130px; height:130px; border-color: var(--rh-gold) !important;">
                                    <img id="photoModalPreview" src="{{ $photoExiste ? $photoUrl : '' }}"
                                        class="w-100 h-100 {{ $photoExiste ? '' : 'd-none' }}" style="object-fit: cover;"
                                        alt="Aperçu">
                                    <div id="photoModalPlaceholder"
                                        class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted fw-bold fs-2 {{ $photoExiste ? 'd-none' : '' }}">
                                        {{ $initiales ?: '?' }}
                                    </div>
                                </div>
                            </div>

                            <div class="mb-1 text-start">
                                <label for="photoInput" class="form-label fw-semibold text-dark fs-7">Sélectionner une
                                    nouvelle photo</label>
                                <input type="file" class="form-control" id="photoInput" name="photo"
                                    accept="image/jpeg,image/png,image/jpg" required>
                                <div class="form-text fs-8 text-muted">Formats autorisés : JPG, PNG. Taille maximale : 2 Mo.</div>
                            </div>
                        </div>

                        <div class="modal-footer bg-light border-0">
                            <button type="button" class="btn btn-outline-secondary px-3 py-2 rounded-3 fs-7"
                                data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn rh-btn-gold px-4 py-2 rounded-3 fs-7">
                                <i class="bx bx-upload me-1"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row g-4">

            {{-- ================================================================
                COLONNE PRINCIPALE : parcours professionnel + état civil
            ================================================================= --}}
            <div class="col-xl-8">

                {{-- À propos --}}
                <div class="rh-card mb-4">
                    <div class="rh-card-header">
                        <span class="rh-ico"><i class="bx bx-message-square-detail"></i></span>
                        <h6>À propos</h6>
                    </div>
                    <p class="rh-about mb-0">{{ $agent->about_me ?? 'Aucune description disponible.' }}</p>
                </div>

                {{-- Affectation actuelle --}}
                <div class="rh-card mb-4">
                    <div class="rh-card-header">
                        <span class="rh-ico"><i class="bx bx-buildings"></i></span>
                        <h6>Affectation actuelle</h6>
                    </div>
                    @if ($affectationActuelle)
                        @php
                            $sup = $affectationActuelle->superviseur;
                            $supInitiales = $sup ? strtoupper(Str::substr($sup->nom ?? '', 0, 1) . Str::substr($sup->prenom ?? '', 0, 1)) : null;
                            $hierarchie = [
                                ['bx-building-house', 'Direction', $affectationActuelle->direction?->libelle],
                                ['bx-sitemap', 'Département', $affectationActuelle->departement?->libelle],
                                ['bx-group', 'Service', $affectationActuelle->service?->libelle],
                            ];
                        @endphp

                        {{-- Poste + date de début --}}
                        <div class="rh-aff-head">
                            <div class="rh-aff-poste">
                                <span class="rh-aff-poste-icon"><i class="bx bx-briefcase-alt-2"></i></span>
                                <div class="min-w-0">
                                    <div class="rh-aff-poste-label">Poste occupé</div>
                                    <div class="rh-aff-poste-title">{{ $affectationActuelle->poste?->libelle ?? '-' }}</div>
                                </div>
                            </div>
                            <span class="rh-aff-since">
                                <i class="bx bx-calendar"></i>
                                Depuis le {{ $formaterDate($affectationActuelle->date_debut ?? null) }}
                            </span>
                        </div>

                        {{-- Rattachement : Direction → Département → Service --}}
                        <div class="rh-aff-chain">
                            @foreach ($hierarchie as [$icone, $label, $valeur])
                                <div class="rh-aff-node">
                                    <span class="rh-aff-node-icon"><i class="bx {{ $icone }}"></i></span>
                                    <div class="min-w-0">
                                        <div class="rh-aff-node-label">{{ $label }}</div>
                                        <div class="rh-aff-node-value">{{ $valeur ?? '-' }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Supérieur hiérarchique --}}
                        <div class="rh-aff-foot">
                            <span class="rh-aff-sup-avatar">{{ $supInitiales ?: '?' }}</span>
                            <div>
                                <div class="rh-aff-sup-label">Supérieur hiérarchique</div>
                                <div class="rh-aff-sup-name">
                                    {{ $sup ? $sup->nom . ' ' . $sup->prenom : 'Non renseigné' }}
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="rh-empty"><i class="bx bx-buildings"></i>Aucune affectation active.</div>
                    @endif
                </div>

                {{-- Contrat & habilitation --}}
                <div class="rh-card mb-4">
                    <div class="rh-card-header">
                        <span class="rh-ico"><i class="bx bx-file"></i></span>
                        <h6>Contrat &amp; habilitation</h6>
                    </div>
                    @if ($contratActuel)
                        <div class="rh-facts">
                            <div class="rh-fact">
                                <div class="rh-fact-label">Type de contrat</div>
                                <div class="rh-fact-value">
                                    <span class="badge rh-badge-primary px-3 py-1">{{ strtoupper($contratActuel->type_contrat) }}</span>
                                </div>
                            </div>
                            <div class="rh-fact">
                                <div class="rh-fact-label">Référence</div>
                                <div class="rh-fact-value">{{ $contratActuel->reference ?? '-' }}</div>
                            </div>
                            <div class="rh-fact">
                                <div class="rh-fact-label">Date de début</div>
                                <div class="rh-fact-value">{{ $formaterDate($contratActuel->date_debut ?? null) }}</div>
                            </div>
                            <div class="rh-fact">
                                <div class="rh-fact-label">Date de fin</div>
                                <div class="rh-fact-value">
                                    {{ $formaterDate($contratActuel->date_fin ?? null) !== '--' ? $formaterDate($contratActuel->date_fin) : 'CDI' }}
                                </div>
                            </div>
                            @if ($agent->habilitation)
                                <div class="rh-fact">
                                    <div class="rh-fact-label">Carte professionnelle</div>
                                    <div class="rh-fact-value">
                                        {{ $agent->habilitation->numero_carte_professionnelle ?? '-' }}
                                        @if (!empty($agent->habilitation->expiration_carte))
                                            <small>Expire le {{ $formaterDate($agent->habilitation->expiration_carte) }}</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="rh-fact">
                                    <div class="rh-fact-label">Visite médicale</div>
                                    <div class="rh-fact-value">
                                        {{ $formaterDate($agent->habilitation->derniere_visite_medicale ?? null) }}
                                        @if (!empty($agent->habilitation->prochaine_visite_medicale))
                                            <small>Prochaine le {{ $formaterDate($agent->habilitation->prochaine_visite_medicale) }}</small>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="rh-empty"><i class="bx bx-file"></i>Aucun contrat actif.</div>
                    @endif
                </div>

                {{-- Identité & contact côte à côte --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="rh-card h-100">
                            <div class="rh-card-header">
                                <span class="rh-ico"><i class="bx bx-user-circle"></i></span>
                                <h6>Identité</h6>
                            </div>
                            <dl class="rh-dl">
                                @foreach ($identite as $label => $valeur)
                                    <div class="rh-dl-row">
                                        <dt>{{ $label }}</dt>
                                        <dd>{{ $valeur }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="rh-card h-100">
                            <div class="rh-card-header">
                                <span class="rh-ico"><i class="bx bx-phone"></i></span>
                                <h6>Contact</h6>
                            </div>
                            <dl class="rh-dl">
                                @foreach ($contacts as [$label, $valeur, $href])
                                    <div class="rh-dl-row">
                                        <dt>{{ $label }}</dt>
                                        <dd>
                                            @if ($valeur && $href)
                                                <a href="{{ $href }}" @if (str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif>{{ $valeur }}</a>
                                            @else
                                                {{ $valeur ?? '-' }}
                                            @endif
                                        </dd>
                                    </div>
                                @endforeach
                                <div class="rh-dl-row">
                                    <dt>Adresse</dt>
                                    <dd>
                                        {{ $contact?->adresse ?? '-' }}
                                        @if ($contact?->ville || $contact?->commune)
                                            <small>{{ $contact?->commune }} {{ $contact?->ville }}</small>
                                        @endif
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>

                {{-- Historique des affectations (timeline) --}}
                @if (($showHistorique ?? $isAdminView) && $agent->affectations->count() > 1)
                    <div class="rh-card mb-4">
                        <div class="rh-card-header">
                            <span class="rh-ico"><i class="bx bx-history"></i></span>
                            <h6>Historique des affectations</h6>
                            <span class="rh-aside-note">{{ $agent->affectations->count() }} affectations</span>
                        </div>
                        <ul class="rh-timeline">
                            @foreach ($agent->affectations as $affectation)
                                <li class="rh-tl-item {{ $affectation->date_fin ? '' : 'current' }}">
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <span class="rh-tl-title">{{ $affectation->poste?->libelle ?? '-' }}</span>
                                        @unless ($affectation->date_fin)
                                            <span class="badge rh-badge-gold rounded-pill px-2 py-1 fs-8">En cours</span>
                                        @endunless
                                    </div>
                                    <div class="rh-tl-sub">{{ $affectation->direction?->libelle ?? '-' }}</div>
                                    <div class="rh-tl-date">
                                        {{ $formaterDate($affectation->date_debut ?? null) }}
                                        →
                                        {{ $affectation->date_fin ? $formaterDate($affectation->date_fin) : 'aujourd\'hui' }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Historique des contrats --}}
                @if (($showHistorique ?? $isAdminView) && $agent->contrats->count() > 1)
                    <div class="rh-card mb-4">
                        <div class="rh-card-header">
                            <span class="rh-ico"><i class="bx bx-history"></i></span>
                            <h6>Historique des contrats</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table rh-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-3">Type</th>
                                        <th>Référence</th>
                                        <th>Début</th>
                                        <th>Fin</th>
                                        <th class="pe-3">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($agent->contrats as $contrat)
                                        <tr>
                                            <td class="ps-3">
                                                <span class="badge rh-badge-primary rounded-1">{{ strtoupper($contrat->type_contrat) }}</span>
                                            </td>
                                            <td>{{ $contrat->reference ?? '-' }}</td>
                                            <td>{{ $formaterDate($contrat->date_debut ?? null) }}</td>
                                            <td>
                                                {{ $formaterDate($contrat->date_fin ?? null) !== '--' ? $formaterDate($contrat->date_fin) : 'CDI' }}
                                            </td>
                                            <td class="pe-3">
                                                @if ($contrat->statut === 'actif')
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">Actif</span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2 py-1">{{ ucfirst($contrat->statut ?? '-') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            {{-- ================================================================
                COLONNE LATÉRALE : conformité, documents, urgence, connexions
            ================================================================= --}}
            <div class="col-xl-4">
                <div class="rh-sticky">

                    {{-- Consentements --}}
                    <div class="rh-card mb-4">
                        <div class="rh-card-header">
                            <span class="rh-ico"><i class="bx bx-check-shield"></i></span>
                            <h6>Consentements &amp; engagements</h6>
                        </div>
                        @foreach ($consentements as [$icone, $titre, $ok, $date, $libelleOk, $libelleKo])
                            <div class="rh-consent {{ $ok ? 'ok' : 'ko' }}">
                                <span class="rh-consent-icon"><i class="bx {{ $ok ? 'bx-check' : 'bx-x' }}"></i></span>
                                <div class="min-w-0">
                                    <div class="rh-consent-title">{{ $titre }}</div>
                                    <div class="rh-consent-sub">
                                        @if ($ok)
                                            {{ $libelleOk }}@if ($date) le {{ $formaterDateHeure($date) }}@endif
                                        @else
                                            {{ $libelleKo }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Documents sociaux & fiscaux --}}
                    <div class="rh-card mb-4">
                        <div class="rh-card-header">
                            <span class="rh-ico"><i class="bx bx-folder-open"></i></span>
                            <h6>Documents sociaux &amp; fiscaux</h6>
                        </div>
                        @if ($aucunDocument)
                            <div class="rh-empty"><i class="bx bx-info-circle"></i>Aucun document social ou fiscal renseigné.</div>
                        @else
                            <dl class="rh-dl">
                                @foreach ($documents as [$icone, $label, $valeur])
                                    <div class="rh-dl-row">
                                        <dt><i class="bx {{ $icone }} me-1"></i>{{ $label }}</dt>
                                        <dd class="font-monospace" style="word-break: break-all;">{{ $valeur ?? '—' }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @endif
                    </div>

                    {{-- Contact d'urgence --}}
                    <div class="rh-card danger mb-4">
                        <div class="rh-card-header">
                            <span class="rh-ico"><i class="bx bx-error-circle"></i></span>
                            <h6>Contact d'urgence</h6>
                        </div>
                        @if ($urgence)
                            <dl class="rh-dl">
                                <div class="rh-dl-row"><dt>Nom</dt><dd>{{ $urgence->nom }}</dd></div>
                                <div class="rh-dl-row">
                                    <dt>Téléphone</dt>
                                    <dd>
                                        @if ($urgence->telephone)
                                            <a href="tel:{{ $urgence->telephone }}">{{ $urgence->telephone }}</a>
                                        @else
                                            -
                                        @endif
                                    </dd>
                                </div>
                                <div class="rh-dl-row"><dt>Lien de parenté</dt><dd>{{ $urgence->lien_parente ?? '-' }}</dd></div>
                                <div class="rh-dl-row"><dt>Adresse</dt><dd>{{ $urgence->adresse ?? '-' }}</dd></div>
                            </dl>
                        @else
                            <div class="rh-empty"><i class="bx bx-user-x"></i>Aucun contact d'urgence renseigné.</div>
                        @endif
                    </div>

                    {{-- Connexions récentes --}}
                    @if ($isAdminView && $agent->connexions->isNotEmpty())
                        <div class="rh-card mb-4">
                            <div class="rh-card-header">
                                <span class="rh-ico"><i class="bx bx-log-in-circle"></i></span>
                                <h6>Connexions récentes</h6>
                            </div>
                            <dl class="rh-dl">
                                @foreach ($agent->connexions as $connexion)
                                    <div class="rh-dl-row">
                                        <dt><i class="bx bx-time me-1" style="color: var(--rh-primary);"></i>{{ optional($connexion->created_at)->format('d/m/Y H:i') ?? '-' }}</dt>
                                        <dd class="font-monospace fw-normal">{{ $connexion->ip_address ?? ($connexion->adresse_ip ?? '-') }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>

    {{-- ========================================================================
        MODALES
    ========================================================================= --}}
    @include('modale._modal_modifier_agent_admin_form', [
        'agent' => $agent,
        'modalId' => $modalId,
    ])

    @if (!$isAdminView)
        @include('modale._modale_update_photo')
    @endif

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById("wrapper");
            var toggleButton = document.getElementById("toggle-menu");
            if (el && toggleButton) {
                toggleButton.onclick = function() {
                    el.classList.toggle("toggled");
                };
            }

            const photoInput = document.getElementById('photoInput');
            const photoPreview = document.getElementById('photoModalPreview');
            const photoPlaceholder = document.getElementById('photoModalPlaceholder');

            if (photoInput) {
                photoInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        photoPreview.src = ev.target.result;
                        photoPreview.classList.remove('d-none');
                        if (photoPlaceholder) photoPlaceholder.classList.add('d-none');
                    };
                    reader.readAsDataURL(file);
                });
            }
        });
    </script>
@endpush
