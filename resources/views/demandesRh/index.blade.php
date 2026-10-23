@extends('layouts.main')

@section('content')
    {{-- ========================================================================
        CSS Scopé — Charte Yako Africa Assurances Vie
        #033f1f & #F9B233
    ========================================================================= --}}
    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-green-light: rgba(3, 63, 31, 0.05);
            --yako-gold: #F9B233;
            --yako-gold-hover: #e09d20;
            --yako-radius: 14px;
        }

        /* Banner Hero */
        .yako-banner {
            background: linear-gradient(135deg,
                    var(--yako-green) 0%,
                    var(--yako-green-dark) 100%);
            border-radius: var(--yako-radius);
            padding: 2rem;
            color: #ffffff;
            box-shadow: 0 8px 25px rgba(3, 63, 31, 0.15);
        }

        /* Cards KPI */
        .yako-stat-card {
            border: 1px solid #e2e8f0;
            border-radius: var(--yako-radius);
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }

        .yako-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        .yako-stat-card.stat-total {
            border-top: 4px solid var(--yako-green);
        }

        .yako-stat-card.stat-pending {
            border-top: 4px solid var(--yako-gold);
        }

        .yako-stat-card.stat-progress {
            border-top: 4px solid #0ea5e9;
        }

        .yako-stat-card.stat-success {
            border-top: 4px solid #10b981;
        }

        .yako-avatar-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }

        /* Form Controls */
        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1.5px solid #cbd5e1;
            padding: 0.6rem 0.85rem;
            font-size: 0.9rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--yako-green);
            box-shadow: 0 0 0 0.25rem rgba(3, 63, 31, 0.12);
        }

        /* Liste des demandes */
        .yako-card-list {
            border: 1px solid #e2e8f0;
            border-radius: var(--yako-radius);
            background: #ffffff;
            overflow: hidden;
        }

        .yako-item-row {
            transition: background-color 0.2s ease;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.1rem 1.5rem;
        }

        .yako-item-row:last-child {
            border-bottom: none;
        }

        .yako-item-row:hover {
            background-color: var(--yako-green-light);
        }

        /* Boutons */
        .btn-yako-gold {
            background-color: var(--yako-gold);
            color: var(--yako-green);
            font-weight: 700;
            border: none;
            border-radius: 8px;
            padding: 0.65rem 1.4rem;
            box-shadow: 0 4px 10px rgba(249, 178, 51, 0.25);
            transition: all 0.2s ease;
        }

        .btn-yako-gold:hover {
            background-color: var(--yako-gold-hover);
            color: var(--yako-green);
        }

        .btn-yako-green {
            background-color: var(--yako-green);
            color: #ffffff;
            font-weight: 600;
            border: none;
            border-radius: 8px;
        }

        .btn-yako-green:hover {
            background-color: var(--yako-green-dark);
            color: #ffffff;
        }
    </style>


    <div class="page-content py-3">

        <div class="container-fluid">

            {{-- ================================================================
                EN-TÊTE YAKO
            ================================================================= --}}
            <div class="yako-banner mb-4">

                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                    <div>

                        <div class="d-flex align-items-center gap-2 mb-2">

                            <span class="badge bg-white text-dark rounded-pill px-3 py-1 fs-7 fw-semibold">

                                <i class="ri-user-settings-line me-1" style="color: var(--yako-gold);"></i>

                                Espace Collaborateur

                            </span>

                        </div>

                        <h2 class="fw-bold text-white mb-1">
                            Mes Demandes RH
                        </h2>

                        <p class="text-white-50 mb-0 fs-6">
                            Soumettez vos requêtes administratives et suivez leur progression
                            en temps réel.
                        </p>

                    </div>


                    {{-- ROUTE : nouvelle-demande.create --}}
                    {{--  --}}
                    <a href="{{ route('mes-demandes-rh.create') }}" class="btn btn-yako-gold d-inline-flex align-items-center gap-1">

                        <i class="ri-add-line fs-5"></i>

                        <span>
                            Nouvelle demande
                        </span>

                    </a>

                </div>

            </div>


            {{-- ================================================================
    CARTES STATISTIQUES
================================================================= --}}
            <div class="row g-3 mb-4">

                {{-- Total --}}
                <div class="col-xl-3 col-md-6">
                    <div class="card yako-stat-card stat-total h-100 border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted small fw-semibold text-uppercase mb-1">Total demandes</p>
                                    <h3 class="fw-bold text-dark mb-0">
                                        {{ $statistiques['total'] ?? $demandes->total() }}
                                    </h3>
                                </div>
                                {{-- <div class="yako-avatar-icon bg-light text-dark">
                                    <i class="ri-file-list-3-line" style="color: var(--yako-green);"></i>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- À traiter --}}
                <div class="col-xl-3 col-md-6">
                    <div class="card yako-stat-card stat-pending h-100 border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted small fw-semibold text-uppercase mb-1">À traiter</p>
                                    <h3 class="fw-bold text-dark mb-0">
                                        {{ $statistiques['a_traiter'] ?? 0 }}
                                    </h3>
                                </div>
                                {{-- <div class="yako-avatar-icon bg-warning-subtle text-warning">
                                    <i class="ri-time-line"></i>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- En cours --}}
                <div class="col-xl-3 col-md-6">
                    <div class="card yako-stat-card stat-progress h-100 border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted small fw-semibold text-uppercase mb-1">En cours</p>
                                    <h3 class="fw-bold text-dark mb-0">
                                        {{ $statistiques['en_cours'] ?? 0 }}
                                    </h3>
                                </div>
                                {{-- <div class="yako-avatar-icon bg-info-subtle text-info">
                                    <i class="ri-loader-4-line"></i>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Terminées --}}
                <div class="col-xl-3 col-md-6">
                    <div class="card yako-stat-card stat-success h-100 border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted small fw-semibold text-uppercase mb-1">Terminées</p>
                                    <h3 class="fw-bold text-dark mb-0">
                                        {{ $statistiques['terminees'] ?? 0 }}
                                    </h3>
                                </div>
                                {{-- <div class="yako-avatar-icon bg-success-subtle text-success">
                                    <i class="ri-checkbox-circle-line"></i>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

            </div>


            {{-- ================================================================
                FILTRES
            ================================================================= --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">

                <div class="card-body p-3">

                    {{-- ROUTE : mes-demandes-rh.index --}}
                    <form method="GET" action="{{ route('mes-demandes-rh.index') }}">

                        <div class="row g-3 align-items-end">

                            {{-- Recherche --}}
                            <div class="col-lg-4">

                                <label class="form-label fw-semibold text-dark fs-7">
                                    Rechercher
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text bg-light border-end-0">

                                        <i class="ri-search-line text-muted"></i>

                                    </span>

                                    <input type="text" name="search" value="{{ request('search') }}"
                                        class="form-control border-start-0" placeholder="Référence, objet...">

                                </div>

                            </div>


                            {{-- Type --}}
                            <div class="col-lg-3">

                                <label class="form-label fw-semibold text-dark fs-7">
                                    Type de demande
                                </label>

                                <select name="type" class="form-select">

                                    <option value="">
                                        Tous les types
                                    </option>

                                    @foreach ($types as $type)
                                        <option value="{{ $type->id }}"
                                            {{ request('type') == $type->id ? 'selected' : '' }}>

                                            {{ $type->libelle }}

                                        </option>
                                    @endforeach

                                </select>

                            </div>


                            {{-- Statut --}}
                            <div class="col-lg-3">

                                <label class="form-label fw-semibold text-dark fs-7">
                                    Statut
                                </label>

                                <select name="statut" class="form-select">

                                    <option value="">
                                        Tous les statuts
                                    </option>

                                    <option value="soumise" {{ request('statut') == 'soumise' ? 'selected' : '' }}>
                                        Soumise
                                    </option>

                                    <option value="a_traiter" {{ request('statut') == 'a_traiter' ? 'selected' : '' }}>
                                        À traiter
                                    </option>

                                    <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>
                                        En cours
                                    </option>

                                    <option value="infos_demandees"
                                        {{ request('statut') == 'infos_demandees' ? 'selected' : '' }}>
                                        Informations demandées
                                    </option>

                                    <option value="validee" {{ request('statut') == 'validee' ? 'selected' : '' }}>
                                        Validée
                                    </option>

                                    <option value="rejetee" {{ request('statut') == 'rejetee' ? 'selected' : '' }}>
                                        Rejetée
                                    </option>

                                    <option value="cloturee" {{ request('statut') == 'cloturee' ? 'selected' : '' }}>
                                        Clôturée
                                    </option>

                                </select>

                            </div>


                            {{-- Bouton --}}
                            <div class="col-lg-2">

                                <button type="submit" class="btn btn-yako-green w-100 py-2">

                                    <i class="ri-filter-3-line me-1"></i>
                                    Filtrer

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>


            {{-- ================================================================
                LISTE DES DEMANDES
            ================================================================= --}}
            <div class="yako-card-list shadow-sm">

                <div class="bg-light border-bottom px-4 py-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h5 class="fw-bold mb-0" style="color: var(--yako-green);">

                                Historique des demandes

                            </h5>

                            <p class="text-muted mb-0 fs-8">
                                Liste et état de suivi de vos dossiers
                            </p>

                        </div>

                        <span class="badge bg-white text-dark border px-3 py-2 rounded-pill fw-semibold fs-7">

                            Total : {{ $demandes->total() }}

                        </span>

                    </div>

                </div>


                <div class="p-0">

                    @forelse($demandes as $demande)
                        <div class="yako-item-row">

                            <div class="row align-items-center">

                                {{-- Référence & Date --}}
                                <div class="col-lg-3 mb-3 mb-lg-0">

                                    <div class="d-flex align-items-center gap-3">

                                        {{-- <div class="yako-avatar-icon bg-light flex-shrink-0"
                                            style="color: var(--yako-green);">

                                            <i class="ri-file-text-line"></i>

                                        </div> --}}

                                        <div>

                                            {{-- ROUTE : detail-demande.show --}}
                                            <a href="{{ route('mes-demandes-rh.details', $demande->uuid) }}"
                                                class="fw-bold text-dark text-decoration-none fs-6 d-block">

                                                {{ $demande->reference }}

                                            </a>

                                            <div class="text-muted fs-8">

                                                <i class="ri-calendar-event-line me-1"></i>

                                                {{ optional($demande->created_at)->format('d/m/Y à H:i') }}

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                {{-- Type --}}
                                <div class="col-lg-3 mb-2 mb-lg-0">

                                    <div class="text-muted fs-8 mb-1">
                                        Type de demande
                                    </div>

                                    <div class="fw-semibold text-dark fs-7">

                                        {{ $demande->typeDemande->libelle ?? 'Non défini' }}

                                    </div>

                                </div>


                                {{-- Objet --}}
                                <div class="col-lg-3 mb-2 mb-lg-0">

                                    <div class="text-muted fs-8 mb-1">
                                        Objet
                                    </div>

                                    <div class="fw-medium text-dark text-truncate fs-7" style="max-width: 240px;">

                                        {{ $demande->objet }}

                                    </div>

                                </div>


                                {{-- Statut --}}
                                <div class="col-lg-2 mb-3 mb-lg-0">

                                    <div class="text-muted fs-8 mb-1">
                                        Statut
                                    </div>

                                    @include('partials.status', [
                                        'statut' => $demande->statut,
                                    ])

                                </div>


                                {{-- Action --}}
                                {{-- <div class="col-lg-1 text-lg-end">

                                    
                                    <a href="{{ route('admin.demandes-rh.show', $demande->uuid) }}"
                                        class="btn btn-sm btn-outline-secondary rounded-circle"
                                        style="width: 64px;height: 64px; display: inline-flex;align-items: center;  justify-content: center;"
                                        title="Consulter les détails">
                                        <i class="">détails</i>
                                    </a>

                                </div> --}}
                                
                                <div class="col-lg-1 text-lg-end">

                                    <a href="{{ route('mes-demandes-rh.details', $demande->uuid) }}"
                                        class="btn btn-sm btn-warning d-inline-flex align-items-center gap-2 px-3"
                                        title="Consulter les détails">
                                        {{-- <i class="bi bi-eye-fill"></i> --}}
                                        <span>Détails</span>
                                    </a>

                                </div>
                               


                            </div>

                        </div>

                    @empty

                        <div class="text-center py-5">

                            <div class="avatar-lg mx-auto mb-3" style="width: 64px; height: 64px;">

                                <div
                                    class="avatar-title bg-light text-muted rounded-circle fs-1 d-flex align-items-center justify-content-center">

                                    <i class="ri-folder-unknow-line"></i>

                                </div>

                            </div>

                            <h5 class="fw-bold text-dark mb-1">
                                Aucune demande enregistrée
                            </h5>

                            <p class="text-muted mb-4 fs-7">
                                Vous n'avez soumis aucune demande correspondant
                                aux critères de recherche.
                            </p>


                            {{-- ROUTE : nouvelle-demande.create --}}
                            <a href="{{ route('mes-demandes-rh.create') }}" class="btn btn-yako-gold">

                                <i class="ri-add-line me-1"></i>

                                Créer ma première demande

                            </a>

                        </div>
                    @endforelse

                </div>


                {{-- Pagination --}}
                @if ($demandes->hasPages())
                    <div class="card-footer bg-white border-top py-3">

                        {{ $demandes->withQueryString()->links() }}

                    </div>
                @endif

            </div>

        </div>

    </div>
@endsection
