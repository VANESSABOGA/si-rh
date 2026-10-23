@extends('layouts.main')

{{-- @push('styles') --}}
<style>
    :root {
        --yako-green: #033f1f;
        --yako-green-dark: #012411;
        --yako-green-light: #e8f2ec;

        --yako-gold: #F9B233;
        --yako-gold-dark: #b77900;
        --yako-gold-light: #fff8eb;

        --yako-blue: #2563eb;
        --yako-blue-light: #eaf1ff;

        --yako-purple: #7c3aed;
        --yako-purple-light: #f3ecfe;

        --yako-border: #e2e8f0;
        --yako-text: #1e293b;
        --yako-muted: #64748b;
        --yako-bg-soft: #f8fafc;

        --yako-shadow-sm: 0 2px 4px rgba(3, 63, 31, 0.04);
        --yako-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }

    body {
        background-color: var(--yako-bg-soft);
    }

    /* =========================================================
       EN-TÊTE
    ========================================================= */

    .page-header-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg,
                var(--yako-green),
                var(--yako-green-dark));
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(3, 63, 31, 0.20);
    }

    /* =========================================================
       BOUTON RETOUR
    ========================================================= */

    .btn-yako-outline {
        border: 1.5px solid var(--yako-border);
        color: #475569;
        background: #ffffff;
        border-radius: 10px;
        font-weight: 600;
        padding: 8px 16px;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .btn-yako-outline:hover {
        border-color: var(--yako-green);
        background-color: var(--yako-green-light);
        color: var(--yako-green);
        transform: translateY(-1px);
    }

    /* =========================================================
       CARTES RH
    ========================================================= */

    .card-rh-section {
        border: 1px solid var(--yako-border);
        border-radius: 16px;
        box-shadow: var(--yako-shadow-sm);
        background-color: #ffffff;
        overflow: hidden;
        transition: all 0.2s ease;
    }

    .card-rh-section:hover {
        border-color: #cbd5e1;
        box-shadow: var(--yako-shadow);
    }

    .rh-card-header {
        background-color: #ffffff;
        border-bottom: 1px solid var(--yako-border);
        padding: 1rem 1.5rem;
    }

    .rh-card-header h6 {
        color: var(--yako-green-dark);
        font-weight: 700;
        font-size: 0.95rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .rh-card-header h6 i {
        color: var(--yako-gold);
        font-size: 1.2rem;
    }

    /* =========================================================
       ALERT SUCCÈS
    ========================================================= */

    .alert-success-rh {
        background-color: var(--yako-green-light);
        border: 1px solid rgba(3, 63, 31, 0.15);
        color: var(--yako-green-dark);
        border-radius: 12px;
    }

    .success-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background-color: rgba(3, 63, 31, 0.10);
        color: var(--yako-green);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* =========================================================
       LIGNES D'INFORMATIONS
    ========================================================= */

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        padding: 0.75rem 0;
        border-bottom: 1px dashed var(--yako-border);
        font-size: 0.875rem;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: var(--yako-muted);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-shrink: 0;
    }

    .info-label i {
        font-size: 1rem;
        color: #94a3b8;
    }

    .info-value {
        color: var(--yako-text);
        font-weight: 700;
        text-align: right;
        word-break: break-word;
    }

    .info-value-green {
        color: var(--yako-green);
    }

    .info-value-blue {
        color: var(--yako-blue);
    }

    .info-value-gold {
        color: var(--yako-gold-dark);
    }

    /* =========================================================
       BADGES
    ========================================================= */

    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.75rem;
        border-radius: 50px;
        font-size: 0.72rem;
        font-weight: 700;
        background: var(--yako-green-light);
        color: var(--yako-green);
    }

    .badge-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .badge-pill-blue {
        background: var(--yako-blue-light);
        color: #1d4ed8;
    }

    .badge-pill-gold {
        background: var(--yako-gold-light);
        color: var(--yako-gold-dark);
    }

    /* =========================================================
       PHOTO
    ========================================================= */

    .photo-area {
        background-color: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        padding: 1.5rem;
    }

    .photo-preview-wrapper {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        border: 4px solid var(--yako-purple-light);
        box-shadow: 0 6px 16px rgba(124, 58, 237, 0.14);
        overflow: hidden;
        position: relative;
        background-color: #f1f5f9;
        margin: 0 auto;
    }

    .photo-preview-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .photo-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        font-size: 3rem;
    }

    .upload-badge-btn {
        background-color: #ffffff;
        border: 1.5px dashed #c4b5fd;
        border-radius: 10px;
        padding: 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        width: 100%;
    }

    .upload-badge-btn:hover {
        border-color: var(--yako-purple);
        background-color: var(--yako-purple-light);
    }

    .upload-badge-btn i {
        color: var(--yako-purple);
    }

    /* =========================================================
       HABILITATION
    ========================================================= */

    .role-intro {
        background-color: var(--yako-gold-light);
        border: 1px solid rgba(249, 178, 51, 0.25);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1.25rem;
    }

    .role-intro-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background-color: rgba(249, 178, 51, 0.15);
        color: var(--yako-gold-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.2rem;
    }

    .role-option {
        border: 1px solid var(--yako-border);
        border-radius: 12px;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        height: 100%;
        background-color: #ffffff;
    }

    .role-option:hover {
        border-color: var(--yako-green);
        background-color: rgba(3, 63, 31, 0.025);
        transform: translateY(-1px);
    }

    .role-option input[type="radio"] {
        accent-color: var(--yako-green);
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .role-option:has(input:checked) {
        border-color: var(--yako-green);
        background-color: var(--yako-green-light);
        box-shadow: 0 4px 12px rgba(3, 63, 31, 0.08);
    }

    .role-option:has(input:checked) .role-label {
        color: var(--yako-green);
    }

    .role-label {
        color: var(--yako-text);
        transition: color 0.2s ease;
    }

    .role-description {
        font-size: 0.75rem;
        color: var(--yako-muted);
        margin-top: 0.2rem;
    }

    /* =========================================================
       BOUTONS
    ========================================================= */

    .btn-submit-rh {
        background-color: var(--yako-green);
        color: #ffffff;
        border: none;
        font-weight: 600;
        font-size: 0.9rem;
        border-radius: 10px;
        padding: 10px 24px;
        box-shadow: 0 4px 12px rgba(3, 63, 31, 0.20);
        transition: all 0.2s ease;
    }

    .btn-submit-rh:hover {
        background-color: var(--yako-green-dark);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(3, 63, 31, 0.30);
    }

    .btn-cancel-rh {
        background-color: #ffffff;
        color: #64748b;
        border: 1px solid #cbd5e1;
        font-weight: 600;
        font-size: 0.9rem;
        border-radius: 10px;
        padding: 10px 20px;
        transition: all 0.2s ease;
    }

    .btn-cancel-rh:hover {
        background-color: #f8fafc;
        color: #334155;
        border-color: #94a3b8;
    }

    /* =========================================================
       PETITS TEXTES
    ========================================================= */

    .section-help {
        font-size: 0.78rem;
        color: var(--yako-muted);
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 767.98px) {

        .container-fluid {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        .info-row {
            align-items: flex-start;
            flex-direction: column;
            gap: 0.25rem;
        }

        .info-value {
            text-align: left;
        }

        .page-header-icon {
            width: 44px;
            height: 44px;
            font-size: 1.3rem;
        }

        .photo-preview-wrapper {
            width: 120px;
            height: 120px;
        }
    }
</style>
{{-- @endpush --}}

@section('content')

    <div class="container-fluid py-4 max-w-7xl mx-auto">

        {{-- =====================================================
         EN-TÊTE
    ====================================================== --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">

            <div class="d-flex align-items-center gap-3">

                <div class="page-header-icon">
                    <i class="bx bx-check-shield"></i>
                </div>

                <div>
                    <h4 class="fw-bold text-dark mb-0">
                        Agent créé avec succès
                    </h4>

                    <p class="text-muted small mb-0">
                        Vérifiez les informations de l'agent puis complétez son profil et son habilitation
                    </p>
                </div>

            </div>

            <div>

                <a href="{{ route('list_agents') }}"
                    class="btn btn-yako-outline d-inline-flex align-items-center gap-1"
                    style="min-width: 200px; background-color:#F9B233; color:white; border-color:#F9B233;">

                    <i class="bx bx-arrow-back"></i>

                    Retour à la liste

                </a>

            </div>

        </div>


        {{-- =====================================================
         MESSAGE DE SUCCÈS
    ====================================================== --}}
        @if (session('success'))
            <div class="alert alert-success-rh border-0 shadow-sm mb-4" role="alert">

                <div class="d-flex align-items-center gap-3">

                    <div class="success-icon">

                        <i class="bx bx-check-circle fs-4"></i>

                    </div>

                    <div>

                        <strong class="d-block mb-1">
                            Opération réussie
                        </strong>

                        <div class="small">
                            {{ session('success') }}
                        </div>

                    </div>

                </div>

            </div>
        @endif


        {{-- =====================================================
         ERREURS
    ====================================================== --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">

                <div class="d-flex align-items-start">

                    <i class="bx bx-error-circle fs-4 me-2 mt-1"></i>

                    <div>

                        <strong class="d-block mb-1">
                            Veuillez corriger les erreurs suivantes :
                        </strong>

                        <ul class="mb-0 ps-3 fs-7">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

                </div>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>

            </div>
        @endif


        {{-- =====================================================
         CONTENU
    ====================================================== --}}
        <div class="row g-4">


            {{-- =================================================
             COLONNE GAUCHE
        ================================================== --}}
            <div class="col-lg-5">

                <div class="d-flex flex-column gap-4">


                    {{-- =========================================
                     IDENTITÉ
                ========================================== --}}
                    <div class="card card-rh-section">

                        <div class="card-header rh-card-header">

                            <h6>

                                <i class="bx bx-id-card"></i>

                                Identité de l'agent

                            </h6>

                        </div>

                        <div class="card-body p-4">

                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-user"></i>
                                    Nom complet
                                </span>

                                <span class="info-value info-value-green">
                                    {{ $agent->nom ?? '—' }}
                                    {{ $agent->prenom ?? '' }}
                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-hash"></i>
                                    Matricule
                                </span>

                                <span class="info-value">
                                    {{ $agent->matricule ?? '—' }}
                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-key"></i>
                                    Identifiant agent
                                </span>

                                <span class="info-value">
                                    {{ $agent->identifiant_agent ?? '—' }}
                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-envelope"></i>
                                    Email professionnel
                                </span>

                                <span class="info-value">
                                    {{ $agent->email ?? ($agent->contacts?->email_pro ?? '—') }}
                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-phone"></i>
                                    Téléphone
                                </span>

                                <span class="info-value">
                                    {{ $agent->telephone ?? ($agent->contacts?->telephone_pro ?? '—') }}
                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-pulse"></i>
                                    Statut
                                </span>

                                <span class="info-value">

                                    <span class="badge-status">

                                        <i class="bx bx-check-circle"></i>

                                        {{ ucfirst($agent->statut ?? 'actif') }}

                                    </span>

                                </span>

                            </div>

                        </div>

                    </div>


                    {{-- =========================================
                     AFFECTATION
                ========================================== --}}
                    <div class="card card-rh-section">

                        <div class="card-header rh-card-header">

                            <h6>

                                <i class="bx bx-buildings"></i>

                                Affectation hiérarchique

                            </h6>

                        </div>

                        <div class="card-body p-4">


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-sitemap"></i>
                                    Direction
                                </span>

                                <span class="info-value info-value-blue">
                                    {{ $agent->direction?->libelle ?? '—' }}
                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-git-branch"></i>
                                    Département
                                </span>

                                <span class="info-value">
                                    {{ $agent->departement?->libelle ?? '—' }}
                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-network-chart"></i>
                                    Service
                                </span>

                                <span class="info-value">
                                    {{ $agent->service?->libelle ?? '—' }}
                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-briefcase"></i>
                                    Poste
                                </span>

                                <span class="info-value">

                                    <span class="badge-pill badge-pill-blue">

                                        {{ $agent->poste?->libelle ?? '—' }}

                                    </span>

                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-user-voice"></i>
                                    Supérieur hiérarchique
                                </span>

                                <span class="info-value">

                                    @if ($agent->superieur)
                                        {{ $agent->superieur->prenom ?? '' }}
                                        {{ $agent->superieur->nom ?? '' }}
                                    @else
                                        —
                                    @endif

                                </span>

                            </div>

                        </div>

                    </div>


                    {{-- =========================================
                     CONTRAT
                ========================================== --}}
                    <div class="card card-rh-section">

                        <div class="card-header rh-card-header">

                            <h6>

                                <i class="bx bx-file"></i>

                                Conditions de contrat

                            </h6>

                        </div>

                        <div class="card-body p-4">


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-file-blank"></i>
                                    Type de contrat
                                </span>

                                <span class="info-value">

                                    <span class="badge-pill badge-pill-gold">

                                        {{ $agent->type_contrat ? strtoupper($agent->type_contrat) : '—' }}

                                    </span>

                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-calendar-check"></i>
                                    Date d'embauche
                                </span>

                                <span class="info-value">

                                    @if ($agent->date_embauche)
                                        {{ \Carbon\Carbon::parse($agent->date_embauche)->format('d/m/Y') }}
                                    @else
                                        —
                                    @endif

                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    <i class="bx bx-calendar-x"></i>
                                    Date de fin
                                </span>

                                <span class="info-value info-value-gold">

                                    @if ($agent->contrat_date_fin)
                                        {{ \Carbon\Carbon::parse($agent->contrat_date_fin)->format('d/m/Y') }}
                                    @else
                                        Indéterminée
                                    @endif

                                </span>

                            </div>


                            @if (!empty($agent->contrat_reference))
                                <div class="info-row">

                                    <span class="info-label">
                                        <i class="bx bx-barcode"></i>
                                        Référence contrat
                                    </span>

                                    <span class="info-value">

                                        {{ $agent->contrat_reference }}

                                    </span>

                                </div>
                            @endif


                            @if (!is_null($agent->salaire_base))
                                <div class="info-row">

                                    <span class="info-label">
                                        <i class="bx bx-money"></i>
                                        Salaire de base
                                    </span>

                                    <span class="info-value">

                                        {{ number_format($agent->salaire_base, 0, ',', ' ') }}
                                        FCFA

                                    </span>

                                </div>
                            @endif

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
             COLONNE DROITE
        ================================================== --}}
            <div class="col-lg-7">

                <div class="d-flex flex-column gap-4">

                    {{-- ================ HABILITATION============= --}}
                    <div class="card card-rh-section">

                        <div class="card-header rh-card-header">

                            <h6>

                                <i class="bx bx-shield-quarter"></i>

                                Attribuer un rôle d'accès

                            </h6>

                        </div>


                        <div class="card-body p-4">

                            <form action="{{ route('admins.agents.habiliter', $agent) }}" method="POST">

                                @csrf


                                {{-- INFORMATION --}}
                                <div class="role-intro">

                                    <div class="d-flex align-items-start gap-3">

                                        <div class="role-intro-icon">

                                            <i class="bx bx-info-circle"></i>

                                        </div>

                                        <div>

                                            <div class="fw-semibold text-dark mb-1">

                                                Habilitation du compte

                                            </div>

                                            <p class="text-muted small mb-0">

                                                Le rôle détermine les droits et permissions de

                                                <strong>
                                                    {{ $agent->prenom ?? '' }}
                                                    {{ $agent->nom ?? '' }}
                                                </strong>

                                                dans le SI-RH.

                                            </p>

                                        </div>

                                    </div>

                                </div>


                                {{-- ROLES --}}
                                <div class="row g-3 mb-4">

                                    @forelse ($roles as $value => $label)
                                        <div class="col-md-6">

                                            <label class="role-option d-flex align-items-center gap-3 mb-0">

                                                <input type="radio" name="role" value="{{ $value }}"
                                                    {{ old('role', 'agent') == $value ? 'checked' : '' }}>

                                                <div>

                                                    <div class="role-label fw-semibold fs-7">

                                                        {{ $label }}

                                                    </div>


                                                    @if ($value === 'agent')
                                                        <div class="role-description">
                                                            Accès standard de l'agent
                                                        </div>
                                                    @elseif ($value === 'manager')
                                                        <div class="role-description">
                                                            Accès de gestion et supervision
                                                        </div>
                                                    @elseif ($value === 'rh')
                                                        <div class="role-description">
                                                            Accès aux fonctionnalités RH
                                                        </div>
                                                    @elseif ($value === 'admin')
                                                        <div class="role-description">
                                                            Accès complet à l'administration
                                                        </div>
                                                    @else
                                                        <div class="role-description">
                                                            Droits associés à ce rôle
                                                        </div>
                                                    @endif

                                                </div>

                                            </label>

                                        </div>

                                    @empty

                                        <div class="col-12">

                                            <div class="alert alert-warning border-0 rounded-3 mb-0">

                                                <i class="bx bx-error-circle me-2"></i>

                                                Aucun rôle disponible pour le moment.

                                            </div>

                                        </div>
                                    @endforelse

                                </div>


                                {{-- ACTIONS --}}
                                <div class="d-flex justify-content-end gap-2 flex-wrap">

                                    <a href="{{ route('list_agents') }}"
                                        class="btn btn-cancel-rh d-inline-flex align-items-center gap-1"
                                        style="min-width: 200px; background-color:gray; color:#033f1f ; border-color:white">

                                        <i class="bx bx-time-five"></i>
                                        Ignorer pour l'instant
                                    </a>


                                    <button type="submit"
                                        class="btn btn-submit-rh d-inline-flex align-items-center gap-1"
                                        style="min-width: 200px; background-color:#033f1f; color:white">

                                        <i class="bx bx-check"></i>

                                        Valider l'habilitation

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>


                    {{-- =========================================
                     PHOTO
                ========================================== --}}
                    <div class="card card-rh-section">

                        <div class="card-header rh-card-header">

                            <h6>

                                <i class="bx bx-camera"></i>

                                Photo officielle & Badge

                            </h6>

                        </div>

                        <div class="card-body p-4">

                            <form action="{{ route('admins.agents.update_photo', $agent->id) }}" method="POST"
                                enctype="multipart/form-data">

                                @csrf
                                @method('PUT')

                                <div class="photo-area">

                                    <div class="text-center">

                                       
                                        <div class="photo-preview-wrapper mb-3">

                                            @php
                                                $photoAgent = "assets/images/agents/IMG_{$agent->matricule}.JPG";

                                                $photoAgentExiste = file_exists(public_path($photoAgent));

                                                $photoStorageExiste = !empty($agent->photo);

                                                $initiales = strtoupper(
                                                    Str::substr($agent->nom ?? '', 0, 1) .
                                                        Str::substr($agent->prenom ?? '', 0, 1),
                                                );

                                                /*
                                                 * Priorité :
                                                 * 1. Photo IMG_MATRICULE.JPG
                                                 * 2. Photo enregistrée dans storage
                                                 * 3. Avatar par défaut
                                                 */

                                                if ($photoAgentExiste) {
                                                    $photoUrl = asset($photoAgent);
                                                    $photoDisponible = true;
                                                } elseif ($photoStorageExiste) {
                                                    // var_dump($agent->photo);
                                                    // $photoUrl = asset('storage/' . $agent->photo);
                                                    $photoAgent = "assets/images/agents/IMG_{$agent->photo}";
                                                    $photoUrl = asset($photoAgent);
                                                    $photoDisponible = true;
                                                    // $photoDisponible = false;
                                                } else {
                                                    $photoUrl = asset('assets/images/default-avatar.png');
                                                    $photoDisponible = false;
                                                }
                                            @endphp

                                            <div class="photo-preview-container">

                                                @if ($photoDisponible)
                                                    <img id="photo-preview" src="{{ $photoUrl }}"
                                                        alt="Photo de {{ $agent->prenom ?? '' }} {{ $agent->nom ?? '' }}"
                                                        class="photo-preview-img"
                                                        onerror="this.onerror=null; this.src='{{ asset('assets/images/default-avatar.png') }}';">
                                                @else
                                                    <div id="photo-placeholder"
                                                        class="photo-preview-img d-flex align-items-center justify-content-center">
                                                        <span class="fw-bold fs-1">
                                                            {{ $initiales ?: '?' }}
                                                        </span>
                                                    </div>
                                                @endif

                                            </div>
                                        </div>


                                        <div class="fw-semibold text-dark mb-1">

                                            Photo officielle

                                        </div>

                                        <div class="section-help mb-3">

                                            PNG, JPG ou WEBP — 2 Mo maximum

                                        </div>


                                        {{-- UPLOAD --}}
                                        <label for="photo-input" class="upload-badge-btn d-block">

                                            <i class="bx bx-cloud-upload fs-3 mb-1"></i>

                                            <div class="fw-semibold text-dark">

                                                Sélectionner une photo

                                            </div>

                                            <div class="text-muted fs-8">

                                                Cliquez ici pour choisir l'image

                                            </div>


                                            <input type="file" id="photo-input" name="photo"
                                                accept="image/png,image/jpeg,image/webp" class="d-none"
                                                onchange="previewAgentPhoto(this)" required>


                                            <div class="form-text fs-8 text-muted">Formats autorisés : JPG, PNG. Taille
                                                maximale : 2
                                                Mo.</div>

                                        </label>

                                    </div>

                                </div>


                                @error('photo')
                                    <div class="text-danger small text-center mt-3">

                                        {{ $message }}

                                    </div>
                                @enderror


                                <div class="d-flex justify-content-end mt-4">

                                    <button type="submit"
                                        class="btn btn-submit-rh d-inline-flex align-items-center gap-1"
                                        style="min-width: 200px; background-color:#033f1f; color:white">

                                        <i class="bx bx-upload"></i>

                                        Enregistrer la photo

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>




                </div>

            </div>

        </div>

    </div>

@endsection


{{-- =========================================================
     JAVASCRIPT
========================================================= --}}
{{-- @push('scripts') --}}
<script>
    function previewAgentPhoto(input) {

        const file = input.files && input.files[0];

        if (!file) {
            return;
        }


        /* ==============================================
           Vérification de la taille : 2 Mo maximum
        ============================================== */

        const maxSize = 2 * 1024 * 1024;

        if (file.size > maxSize) {

            alert('La photo ne doit pas dépasser 2 Mo.');

            input.value = '';

            return;
        }


        /* ==============================================
           Vérification du type
        ============================================== */

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {

            alert('Veuillez sélectionner une image JPG, PNG ou WEBP.');

            input.value = '';

            return;
        }


        /* ==============================================
           Prévisualisation
        ============================================== */

        const reader = new FileReader();

        reader.onload = function(e) {

            const preview = document.getElementById('photo-preview');

            if (preview) {

                preview.src = e.target.result;

            }

        };

        reader.readAsDataURL(file);

    }
</script>
{{-- @endpush --}}
