@extends('layouts.main')

@section('content')

    {{-- ========================================================================
    CSS Scopé — Charte RH (#033f1f & #F9B233)
========================================================================= --}}
    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-light: rgba(3, 63, 31, 0.06);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-card-radius: 12px;
        }

        .rh-page-title {
            color: var(--rh-primary);
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        /* ---- Hero En-tête ---- */
        .rh-hero {
            position: relative;
            border-radius: var(--rh-card-radius);
            overflow: hidden;
            background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            box-shadow: 0 10px 30px rgba(3, 63, 31, 0.12);
        }

        .rh-hero-cover {
            height: 100px;
            background: linear-gradient(120deg, rgba(2, 43, 21, 0.9) 0%, rgba(3, 63, 31, 0.7) 50%, rgba(249, 178, 51, 0.25) 100%);
        }

        .rh-hero-body {
            margin-top: -50px;
            padding: 0 2rem 1.75rem;
        }

        .rh-avatar-wrap {
            position: relative;
            flex-shrink: 0;
        }

        .rh-avatar-frame {
            width: 110px;
            height: 110px;
            border: 4px solid #ffffff;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            background-color: #ffffff;
        }

        .rh-avatar-placeholder {
            width: 100%;
            height: 100%;
            background: rgba(249, 178, 51, 0.15);
            color: var(--rh-gold);
            font-weight: 700;
            border: 2px solid var(--rh-gold);
        }

        .rh-avatar-edit {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
            background-color: var(--rh-gold);
            color: var(--rh-primary);
            transition: transform 0.2s ease, background-color 0.2s ease;
        }

        .rh-avatar-edit:hover {
            transform: scale(1.08);
            background-color: var(--rh-gold-hover);
            color: var(--rh-primary);
        }

        /* ---- Cartes stats rapides ---- */
        .rh-stat-card {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: var(--rh-card-radius);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .rh-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
        }

        .rh-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: var(--rh-primary-light);
            color: var(--rh-primary);
        }

        /* ---- Cartes contenu ---- */
        .rh-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: var(--rh-card-radius);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            overflow: hidden;
        }

        .rh-card-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1.25rem;
        }

        .rh-card-header h6 {
            color: var(--rh-primary);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            display: flex;
            align-items: center;
            margin: 0;
        }

        .rh-card-header h6 i {
            color: var(--rh-gold);
            font-size: 1.15rem;
        }

        .rh-info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.65rem 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .rh-info-row:last-child {
            border-bottom: none;
        }

        /* ---- Badges & Boutons ---- */
        .rh-badge-secondary {
            background-color: var(--rh-gold) !important;
            color: var(--rh-primary) !important;
            font-weight: 700;
        }

        .rh-badge-primary {
            background-color: var(--rh-primary) !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        .rh-btn-gold {
            background-color: var(--rh-gold);
            color: var(--rh-primary);
            border: 1px solid var(--rh-gold);
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }

        .rh-btn-gold:hover {
            background-color: var(--rh-gold-hover);
            color: var(--rh-primary);
            border-color: var(--rh-gold-hover);
        }

        .rh-btn-light {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            font-weight: 600;
            backdrop-filter: blur(4px);
            transition: all 0.2s ease;
        }

        .rh-btn-light:hover {
            background-color: rgba(255, 255, 255, 0.25);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.5);
        }

        .rh-table th {
            background-color: #f1f5f9;
            color: var(--rh-primary);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 700;
            border-bottom: 2px solid #cbd5e1;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        /* ---- Consentements ---- */
        .rh-consent-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.6rem 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .rh-consent-row:last-child {
            border-bottom: none;
        }

        .rh-consent-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            color: #475569;
        }

        .rh-consent-label i {
            font-size: 1rem;
        }

        .rh-consent-status {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.25rem 0.65rem;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .rh-consent-status.ok {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
            border: 1px solid rgba(25, 135, 84, 0.25);
        }

        .rh-consent-status.ko {
            background-color: rgba(220, 53, 69, 0.08);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .rh-consent-date {
            display: block;
            font-size: 0.68rem;
            color: #94a3b8;
            font-weight: 400;
            margin-top: 0.15rem;
        }

        /* ---- Badge conformité hero ---- */
        .rh-badge-conformite {
            background-color: rgba(25, 135, 84, 0.15);
            color: #d1fae5;
            border: 1px solid rgba(25, 135, 84, 0.4);
            font-size: 0.72rem;
            padding: 0.3rem 0.7rem;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-weight: 600;
        }

        .rh-badge-conformite.ko {
            background-color: rgba(249, 178, 51, 0.15);
            color: #fef3c7;
            border-color: rgba(249, 178, 51, 0.4);
        }

        @media (max-width: 991px) {
            .rh-hero-body {
                margin-top: 0;
                padding-top: 1.5rem;
            }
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

        // Consentements
        $tousConsentements = $agent->accepte_cgu && $agent->accepte_notice && $agent->signature_deontologie;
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
                                    style="color: var(--rh-primary);">
                                    Gestion des agents
                                </a>
                            </li>
                            <li class="breadcrumb-item active text-muted">
                                {{ $agent->nom }} {{ $agent->prenom }}
                            </li>
                        @else
                            <li class="breadcrumb-item active text-muted">
                                Ma fiche signalétique
                            </li>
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

                {{-- Avatar & Modification photo --}}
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

                    {{-- Bouton de changement de photo (Affiché en Self-Service et en Admin) --}}
                    <button type="button" class="btn btn-sm rounded-circle rh-avatar-edit shadow-sm" data-bs-toggle="modal"
                        data-bs-target="#updatePhotoModal" title="Modifier la photo de profil">
                        <i class="bx bx-camera fs-6"></i>
                    </button>
                </div>

                {{-- Identité & Poste --}}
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

                        {{-- Badge conformité --}}
                        @if ($tousConsentements)
                            <span class="rh-badge-conformite" title="Tous les consentements ont été signés">
                                <i class="bx bx-shield-quarter"></i> Conforme
                            </span>
                        @else
                            <span class="rh-badge-conformite ko"
                                title="Certains consentements sont manquants">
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
                            <span
                                class="text-white">{{ $affectationActuelle?->poste?->libelle ?? 'Poste non renseigné' }}</span>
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
                        target="_blank" aria-label="Voir ma carte de visite" class="btn rh-btn-gold px-3 py-2 rounded-3">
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
    MODALE — Modification de la photo de profil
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
                            <h5 class="modal-header-title text-white m-0 fs-6 fw-bold" id="updatePhotoModalLabel">
                                <i class="bx bx-camera me-2" style="color: #F9B233;"></i> Changer la photo de profil
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Fermer"></button>
                        </div>

                        <div class="modal-body p-4 text-center">
                            {{-- Zone d'aperçu --}}
                            <div class="mb-3 d-flex justify-content-center">
                                <div class="rounded-circle border border-3 border-light shadow-sm overflow-hidden"
                                    style="width: 130px; height: 130px;">
                                    <img id="photoModalPreview" src="{{ $photoExiste ? $photoUrl : '' }}"
                                        class="w-100 h-100 {{ $photoExiste ? '' : 'd-none' }}" style="object-fit: cover;"
                                        alt="Aperçu">

                                    <div id="photoModalPlaceholder"
                                        class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted fw-bold fs-2 {{ $photoExiste ? 'd-none' : '' }}">
                                        {{ $initiales ?: '?' }}
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 text-start">
                                <label for="photoInput" class="form-label fw-semibold text-dark fs-7">Sélectionner une
                                    nouvelle photo</label>
                                <input type="file" class="form-control" id="photoInput" name="photo"
                                    accept="image/jpeg,image/png,image/jpg" required>
                                <div class="form-text fs-8 text-muted">Formats autorisés : JPG, PNG. Taille maximale : 2
                                    Mo.</div>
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
        À PROPOS DE MOI
    ===================================================================== --}}
        <div class="card rh-card mb-4">
            <div class="card-header rh-card-header">
                <h6><i class="bx bx-message-square-detail me-2"></i> À propos de moi</h6>
            </div>
            <div class="card-body">
                <p class="mb-0 text-secondary fs-7 lh-lg">
                    {{ $agent->about_me ?? 'Aucune description disponible.' }}
                </p>
            </div>
        </div>

        <div class="row g-4">

            {{-- ================================================================
            COLONNE GAUCHE : IDENTITE / CONTACT / URGENCE / DOCUMENTS / CONSENTEMENTS
            ================================================================= --}}
            <div class="col-lg-4">

                {{-- IDENTITE --}}
                <div class="card rh-card mb-4">
                    <div class="card-header rh-card-header">
                        <h6><i class="bx bx-user-circle me-2"></i> Identité</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Sexe</span>
                            <span class="fw-semibold text-dark fs-7">
                                {{ $agent->sexe === 'M' ? 'Masculin' : ($agent->sexe === 'F' ? 'Féminin' : '-') }}
                            </span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Date de naissance</span>
                            <span class="fw-semibold text-dark fs-7">{{ $formaterDate($agent->date_naissance) }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Lieu de naissance</span>
                            <span class="fw-semibold text-dark fs-7">{{ $agent->lieu_naissance ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Nationalité</span>
                            <span class="fw-semibold text-dark fs-7">{{ $agent->nationalite ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Situation familiale</span>
                            <span class="fw-semibold text-dark fs-7">{{ $agent->situation_familiale ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Identifiant</span>
                            <span class="fw-semibold text-dark fs-7">{{ $agent->identifiant_agent ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- CONTACT --}}
                <div class="card rh-card mb-4">
                    <div class="card-header rh-card-header">
                        <h6><i class="bx bx-phone me-2"></i> Contact</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Tél. professionnel</span>
                            <span class="fw-semibold text-dark fs-7">{{ $contact?->telephone_pro ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Tél. personnel</span>
                            <span class="fw-semibold text-dark fs-7">{{ $contact?->telephone_perso ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">WhatsApp</span>
                            <span class="fw-semibold text-dark fs-7">{{ $contact?->whatsapp ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Email pro</span>
                            <span class="fw-semibold text-dark fs-7 text-truncate" style="max-width: 180px;"
                                title="{{ $contact?->email_pro }}">{{ $contact?->email_pro ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Email perso</span>
                            <span class="fw-semibold text-dark fs-7 text-truncate" style="max-width: 180px;"
                                title="{{ $contact?->email_perso }}">{{ $contact?->email_perso ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Adresse</span>
                            <span class="text-end fw-semibold text-dark fs-7">
                                {{ $contact?->adresse ?? '-' }}
                                @if ($contact?->ville || $contact?->commune)
                                    <br>
                                    <small class="text-muted fw-normal">{{ $contact?->commune }}
                                        {{ $contact?->ville }}</small>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                {{-- DOCUMENTS SOCIAUX & FISCAUX (NOUVEAU) --}}
                <div class="card rh-card mb-4">
                    <div class="card-header rh-card-header">
                        <h6><i class="bx bx-folder-open me-2"></i> Documents sociaux &amp; fiscaux</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">
                                <i class="bx bx-shield-alt-2 me-1"></i> N° CNPS
                            </span>
                            <span class="fw-semibold text-dark fs-7 font-monospace">
                                {{ $agent->numero_cnps ?? '—' }}
                            </span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">
                                <i class="bx bx-receipt me-1"></i> N° Contribuable
                            </span>
                            <span class="fw-semibold text-dark fs-7 font-monospace">
                                {{ $agent->numero_contribuable ?? '—' }}
                            </span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">
                                <i class="bx bx-credit-card me-1"></i> RIB
                            </span>
                            <span class="fw-semibold text-dark fs-7 font-monospace text-end"
                                style="max-width: 180px; word-break: break-all;">
                                {{ $agent->rib ?? '—' }}
                            </span>
                        </div>
                        @if (!$agent->numero_cnps && !$agent->numero_contribuable && !$agent->rib)
                            <p class="text-muted mb-0 fs-7 py-2 text-center">
                                <i class="bx bx-info-circle me-1"></i>
                                Aucun document social ou fiscal renseigné.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- CONSENTEMENTS & ENGAGEMENTS (NOUVEAU) --}}
                <div class="card rh-card mb-4">
                    <div class="card-header rh-card-header">
                        <h6><i class="bx bx-check-shield me-2"></i> Consentements &amp; engagements</h6>
                    </div>
                    <div class="card-body py-2">

                        {{-- CGU --}}
                        <div class="rh-consent-row">
                            <span class="rh-consent-label">
                                <i class="bx bx-file" style="color: var(--rh-primary);"></i>
                                Conditions Générales d'Utilisation
                            </span>
                            <span>
                                @if ($agent->accepte_cgu)
                                    <span class="rh-consent-status ok">
                                        <i class="bx bx-check"></i> Accepté
                                    </span>
                                    @if ($agent->date_acceptation_cgu)
                                        <span class="rh-consent-date">
                                            {{ $formaterDateHeure($agent->date_acceptation_cgu) }}
                                        </span>
                                    @endif
                                @else
                                    <span class="rh-consent-status ko">
                                        <i class="bx bx-x"></i> Non accepté
                                    </span>
                                @endif
                            </span>
                        </div>

                        {{-- Notice --}}
                        <div class="rh-consent-row">
                            <span class="rh-consent-label">
                                <i class="bx bx-lock-alt" style="color: var(--rh-primary);"></i>
                                Notice de confidentialité
                            </span>
                            <span>
                                @if ($agent->accepte_notice)
                                    <span class="rh-consent-status ok">
                                        <i class="bx bx-check"></i> Accepté
                                    </span>
                                    @if ($agent->date_acceptation_notice)
                                        <span class="rh-consent-date">
                                            {{ $formaterDateHeure($agent->date_acceptation_notice) }}
                                        </span>
                                    @endif
                                @else
                                    <span class="rh-consent-status ko">
                                        <i class="bx bx-x"></i> Non accepté
                                    </span>
                                @endif
                            </span>
                        </div>

                        {{-- Déontologie --}}
                        <div class="rh-consent-row">
                            <span class="rh-consent-label">
                                <i class="bx bx-award" style="color: var(--rh-primary);"></i>
                                Charte de déontologie
                            </span>
                            <span>
                                @if ($agent->signature_deontologie)
                                    <span class="rh-consent-status ok">
                                        <i class="bx bx-check"></i> Signé
                                    </span>
                                    @if ($agent->date_signature_deontologie)
                                        <span class="rh-consent-date">
                                            {{ $formaterDateHeure($agent->date_signature_deontologie) }}
                                        </span>
                                    @endif
                                @else
                                    <span class="rh-consent-status ko">
                                        <i class="bx bx-x"></i> Non signé
                                    </span>
                                @endif
                            </span>
                        </div>

                    </div>
                </div>

                {{-- URGENCE --}}
                <div class="card rh-card mb-4 border-danger-subtle">
                    <div class="card-header rh-card-header bg-danger-subtle border-danger-subtle">
                        <h6 class="text-danger"><i class="bx bx-error-circle me-2"></i> Contact d'urgence</h6>
                    </div>
                    <div class="card-body py-2">
                        @if ($urgence)
                            <div class="rh-info-row">
                                <span class="text-muted fs-7">Nom</span>
                                <span class="fw-semibold text-dark fs-7">{{ $urgence->nom }}</span>
                            </div>
                            <div class="rh-info-row">
                                <span class="text-muted fs-7">Téléphone</span>
                                <span class="fw-semibold text-dark fs-7">{{ $urgence->telephone ?? '-' }}</span>
                            </div>
                            <div class="rh-info-row">
                                <span class="text-muted fs-7">Lien de parenté</span>
                                <span class="fw-semibold text-dark fs-7">{{ $urgence->lien_parente ?? '-' }}</span>
                            </div>
                            <div class="rh-info-row">
                                <span class="text-muted fs-7">Adresse</span>
                                <span class="fw-semibold text-dark fs-7">{{ $urgence->adresse ?? '-' }}</span>
                            </div>
                        @else
                            <p class="text-muted mb-0 fs-7 py-2">Aucun contact d'urgence renseigné.</p>
                        @endif
                    </div>
                </div>

            </div>

            {{-- ================================================================
            COLONNE DROITE : AFFECTATION / CONTRAT / HABILITATION / HISTORIQUE
            ================================================================= --}}
            <div class="col-lg-8">

                {{-- AFFECTATION ACTUELLE --}}
                <div class="card rh-card mb-4">
                    <div class="card-header rh-card-header">
                        <h6><i class="bx bx-buildings me-2"></i> Affectation actuelle</h6>
                    </div>
                    <div class="card-body">
                        @if ($affectationActuelle)
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Direction</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $affectationActuelle->direction?->libelle ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Département</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $affectationActuelle->departement?->libelle ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Service</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $affectationActuelle->service?->libelle ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Poste</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $affectationActuelle->poste?->libelle ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Supérieur hiérarchique</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            @if ($affectationActuelle->superviseur)
                                                {{ $affectationActuelle->superviseur->nom }}
                                                {{ $affectationActuelle->superviseur->prenom }}
                                            @else
                                                -
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Date de début</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $formaterDate($affectationActuelle->date_debut ?? null) }}</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-muted mb-0 fs-7 py-2">Aucune affectation active.</p>
                        @endif
                    </div>
                </div>

                {{-- CONTRAT ACTUEL + HABILITATION --}}
                <div class="card rh-card mb-4">
                    <div class="card-header rh-card-header">
                        <h6><i class="bx bx-file me-2"></i> Contrat &amp; habilitation</h6>
                    </div>
                    <div class="card-body">
                        @if ($contratActuel)
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Type de contrat</p>
                                        <p class="mb-0">
                                            <span
                                                class="badge rh-badge-primary px-3 py-1 fs-7">{{ strtoupper($contratActuel->type_contrat) }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Référence</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">{{ $contratActuel->reference ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Date de début</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $formaterDate($contratActuel->date_debut ?? null) }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Date de fin</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $formaterDate($contratActuel->date_fin ?? null) !== '--' ? $formaterDate($contratActuel->date_fin) : 'CDI' }}
                                        </p>
                                    </div>
                                </div>
                                @if ($agent->habilitation)
                                    <div class="col-sm-6">
                                        <div class="p-2 border rounded-2 bg-light-subtle">
                                            <p class="mb-1 text-muted fs-7">Carte professionnelle</p>
                                            <p class="fw-semibold text-dark mb-0 fs-7">
                                                {{ $agent->habilitation->numero_carte_professionnelle ?? '-' }}
                                                @if (!empty($agent->habilitation->expiration_carte))
                                                    <br><small class="text-muted fw-normal">Expire le
                                                        {{ $formaterDate($agent->habilitation->expiration_carte) }}</small>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="p-2 border rounded-2 bg-light-subtle">
                                            <p class="mb-1 text-muted fs-7">Visite médicale</p>
                                            <p class="fw-semibold text-dark mb-0 fs-7">
                                                {{ $formaterDate($agent->habilitation->derniere_visite_medicale ?? null) }}
                                                @if (!empty($agent->habilitation->prochaine_visite_medicale))
                                                    <br><small class="text-muted fw-normal">Prochaine le
                                                        {{ $formaterDate($agent->habilitation->prochaine_visite_medicale) }}</small>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-muted mb-0 fs-7 py-2">Aucun contrat actif.</p>
                        @endif
                    </div>
                </div>

                {{-- HISTORIQUE AFFECTATIONS --}}
                @if (($showHistorique ?? $isAdminView) && $agent->affectations->count() > 1)
                    <div class="card rh-card mb-4">
                        <div class="card-header rh-card-header">
                            <h6><i class="bx bx-history me-2"></i> Historique des affectations</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table rh-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-3">Direction</th>
                                            <th>Poste</th>
                                            <th>Début</th>
                                            <th class="pe-3">Fin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($agent->affectations as $affectation)
                                            <tr>
                                                <td class="ps-3 fw-semibold text-dark fs-7">
                                                    {{ $affectation->direction?->libelle ?? '-' }}</td>
                                                <td class="fs-7">{{ $affectation->poste?->libelle ?? '-' }}</td>
                                                <td class="fs-7">{{ $formaterDate($affectation->date_debut ?? null) }}
                                                </td>
                                                <td class="pe-3 fs-7">
                                                    @if ($affectation->date_fin)
                                                        {{ $formaterDate($affectation->date_fin) }}
                                                    @else
                                                        <span
                                                            class="badge rh-badge-secondary rounded-pill px-2 py-1 fs-8">En
                                                            cours</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- HISTORIQUE CONTRATS --}}
                @if (($showHistorique ?? $isAdminView) && $agent->contrats->count() > 1)
                    <div class="card rh-card mb-4">
                        <div class="card-header rh-card-header">
                            <h6><i class="bx bx-history me-2"></i> Historique des contrats</h6>
                        </div>
                        <div class="card-body p-0">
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
                                                <td class="ps-3"><span
                                                        class="badge rh-badge-primary rounded-1">{{ strtoupper($contrat->type_contrat) }}</span>
                                                </td>
                                                <td class="fs-7">{{ $contrat->reference ?? '-' }}</td>
                                                <td class="fs-7">{{ $formaterDate($contrat->date_debut ?? null) }}</td>
                                                <td class="fs-7">
                                                    {{ $formaterDate($contrat->date_fin ?? null) !== '--' ? $formaterDate($contrat->date_fin) : 'CDI' }}
                                                </td>
                                                <td class="pe-3 fs-7">
                                                    @if ($contrat->statut === 'actif')
                                                        <span
                                                            class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">Actif</span>
                                                    @else
                                                        <span
                                                            class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2 py-1">{{ ucfirst($contrat->statut ?? '-') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- CONNEXIONS RECENTES --}}
                @if ($isAdminView && $agent->connexions->isNotEmpty())
                    <div class="card rh-card mb-4">
                        <div class="card-header rh-card-header">
                            <h6><i class="bx bx-log-in-circle me-2"></i> Connexions récentes</h6>
                        </div>
                        <div class="card-body py-2">
                            @foreach ($agent->connexions as $connexion)
                                <div class="rh-info-row">
                                    <span class="fs-7 text-dark">
                                        <i class="bx bx-time me-1" style="color: var(--rh-primary);"></i>
                                        {{ optional($connexion->created_at)->format('d/m/Y H:i') ?? '-' }}
                                    </span>
                                    <span
                                        class="text-muted fs-7 font-monospace">{{ $connexion->ip_address ?? ($connexion->adresse_ip ?? '-') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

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
        });

        document.addEventListener('DOMContentLoaded', function() {
            const photoInput = document.getElementById('photoInput');
            const photoPreview = document.getElementById('photoModalPreview');
            const photoPlaceholder = document.getElementById('photoModalPlaceholder');

            if (photoInput) {
                photoInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            photoPreview.src = e.target.result;
                            photoPreview.classList.remove('d-none');
                            if (photoPlaceholder) {
                                photoPlaceholder.classList.add('d-none');
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
@endpush
