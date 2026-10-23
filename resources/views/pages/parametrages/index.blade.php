@extends('layouts.main')

@section('content')

    ```
    {{-- ============================================================
    STYLES
============================================================ --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-green-light: #e8f2ec;
            --yako-gold: #F9B233;
            --yako-gold-light: #fff8eb;
            --yako-bg-soft: #f8fafc;
            --yako-border-color: #e2e8f0;
            --yako-danger: #c0392b;
            --yako-danger-light: #fdecea;
        }

      

        .card-custom {
            border: 1px solid var(--yako-border-color);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            background-color: #ffffff;
        }

      

        .page-header-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--yako-green-light);
            color: var(--yako-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }


        .btn-yako-outline {
            border: 1.5px solid var(--yako-green);
            color: var(--yako-green);
            background: transparent;
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 16px;
            transition: all 0.2s ease;
        }

        .btn-yako-outline:hover {
            background-color: var(--yako-green);
            color: #ffffff;
        }

        .btn-yako {
            background-color: var(--yako-green);
            color: #ffffff;
            border-radius: 8px;
            font-weight: 600;
            padding: 9px 20px;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-yako:hover {
            background-color: var(--yako-green-dark);
            color: #ffffff;
            transform: translateY(-1px);
        }

    
        .kpi-card {
            border: 1px solid var(--yako-border-color);
            border-radius: 12px;
            padding: 16px;
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.04);
        }

        .kpi-icon-wrapper {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }

        .kpi-icon-green {
            background-color: var(--yako-green-light);
            color: var(--yako-green);
        }

        .kpi-icon-gold {
            background-color: var(--yako-gold-light);
            color: var(--yako-gold);
        }

   

        .nav-tabs-custom {
            border-bottom: 2px solid var(--yako-border-color);
            gap: 8px;
        }

        .nav-tabs-custom .nav-link {
            border: none;
            color: #64748b;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 10px 10px 0 0;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            background: transparent;
        }

        .nav-tabs-custom .nav-link:hover {
            color: var(--yako-green);
            background-color: var(--yako-green-light);
        }

        .nav-tabs-custom .nav-link.active {
            color: var(--yako-green);
            background-color: #ffffff;
            border-bottom: 3px solid var(--yako-gold);
        }

        .nav-tabs-custom .nav-link .count-pill {
            background: #e2e8f0;
            color: #475569;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 20px;
            padding: 2px 8px;
            margin-left: 8px;
        }

        .nav-tabs-custom .nav-link.active .count-pill {
            background: var(--yako-green-light);
            color: var(--yako-green);
        }

      

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1px solid #cbd5e0;
            padding: 9px 14px;
            font-size: 0.9rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--yako-green);
            box-shadow: 0 0 0 3px rgba(3, 63, 31, 0.12);
        }

        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: var(--yako-danger);
        }

        .form-section {
            background-color: var(--yako-bg-soft);
            border: 1px solid var(--yako-border-color);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
        }

       

        .table-modern {
            vertical-align: middle;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--yako-border-color);
        }

        .table-modern thead th {
            background-color: var(--yako-green) !important;
            color: #ffffff !important;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.8px;
            padding: 14px 16px;
            border: none;
        }

        .table-modern tbody td {
            padding: 12px 16px;
        }

        .badge-code {
            background-color: var(--yako-green-light);
            color: var(--yako-green);
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.85rem;
        }

      

        .perm-card {
            border: 1px solid var(--yako-border-color);
            border-radius: 10px;
            padding: 12px 14px;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .perm-card:hover {
            border-color: var(--yako-gold);
            background-color: var(--yako-gold-light);
        }

       

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 2.5rem;
            color: #cbd5e0;
            margin-bottom: 8px;
            display: block;
        }

      

        .dataTables_wrapper .dataTables_paginate .paginate_button.active .page-link {
            background-color: var(--yako-green) !important;
            border-color: var(--yako-green) !important;
            color: #ffffff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover .page-link {
            background-color: var(--yako-green-light) !important;
            border-color: var(--yako-green) !important;
            color: var(--yako-green) !important;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #cbd5e0;
            padding: 7px 12px;
            margin-left: 5px;
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 8px;
            border: 1px solid #cbd5e0;
            padding: 5px 30px 5px 10px;
        }

     

        @media (max-width: 768px) {
            .nav-tabs-custom {
                overflow-x: auto;
                flex-wrap: nowrap;
            }

            .nav-tabs-custom .nav-link {
                white-space: nowrap;
                padding: 10px 14px;
            }

            .card-body {
                padding: 1rem !important;
            }
        }
    </style>


    {{-- ============================================================
    CONTENU PRINCIPAL
============================================================ --}}

    <div class="container-fluid py-4">

        {{-- ========================================================
        EN-TÊTE
    ======================================================== --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">

            <div class="d-flex align-items-center gap-3">

                <div class="page-header-icon">
                    <i class='bx bx-cog'></i>
                </div>

                <div>
                    <h3 class="fw-bold text-dark mb-1">
                        Paramétrage du Système
                    </h3>

                    <p class="text-muted small mb-0">
                        Gestion de la structure organisationnelle et des autorisations
                    </p>
                </div>

            </div>

            {{-- <div>
                <a href="{{ route('parametres.modules.index') }}" class="btn btn-yako-outline">
                    <i class='bx bx-grid-alt me-1'></i>
                    Gérer les Modules
                </a>
            </div> --}}

        </div>


        {{-- ========================================================
        NOTIFICATIONS
    ======================================================== --}}

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">

                <div class="d-flex align-items-center">

                    <i class="bx bx-check-circle fs-4 me-2"></i>

                    <div>
                        {{ session('success') }}
                    </div>

                </div>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>

            </div>
        @endif


        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">

                <div class="d-flex align-items-center">

                    <i class="bx bx-error-circle fs-4 me-2"></i>

                    <div>
                        {{ session('error') }}
                    </div>

                </div>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>

            </div>
        @endif


        {{-- ========================================================
        ERREURS DE VALIDATION
    ======================================================== --}}

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">

                <div class="d-flex align-items-start">

                    <i class="bx bx-error-circle fs-4 me-2"></i>

                    <div>

                        <strong class="d-block mb-1">
                            Veuillez corriger les erreurs suivantes :
                        </strong>

                        <ul class="mb-0 ps-3">

                            @foreach ($errors->all() as $error)
                                <li>
                                    {{ $error }}
                                </li>
                            @endforeach

                        </ul>

                    </div>

                </div>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>

            </div>
        @endif


        {{-- ========================================================
        CARTE PRINCIPALE
    ======================================================== --}}

        <div class="card card-custom">

            <div class="card-header bg-transparent border-0 pt-3 px-4 pb-0">

                <ul class="nav nav-tabs nav-tabs-custom" id="paramTabs" role="tablist">

                    {{-- DIRECTIONS --}}
                    <li class="nav-item" role="presentation">

                        <button class="nav-link active" id="directions-tab" data-bs-toggle="tab"
                            data-bs-target="#directions" type="button" role="tab" aria-controls="directions"
                            aria-selected="true">

                            <i class='bx bx-sitemap me-2'></i>

                            Directions

                            <span class="count-pill">
                                {{ count($directions ?? []) }}
                            </span>

                        </button>

                    </li>


                    {{-- DEPARTEMENTS --}}
                    <li class="nav-item" role="presentation">

                        <button class="nav-link" id="departements-tab" data-bs-toggle="tab" data-bs-target="#departements"
                            type="button" role="tab" aria-controls="departements" aria-selected="false">

                            <i class='bx bx-building-house me-2'></i>

                            Départements

                            <span class="count-pill">
                                {{ count($departements ?? []) }}
                            </span>

                        </button>

                    </li>


                    {{-- SERVICES --}}
                    <li class="nav-item" role="presentation">

                        <button class="nav-link" id="services-tab" data-bs-toggle="tab" data-bs-target="#services"
                            type="button" role="tab" aria-controls="services" aria-selected="false">

                            <i class='bx bx-network-chart me-2'></i>

                            Services

                            <span class="count-pill">
                                {{ count($services ?? []) }}
                            </span>

                        </button>

                    </li>


                    {{-- POSTES --}}
                    <li class="nav-item" role="presentation">

                        <button class="nav-link" id="postes-tab" data-bs-toggle="tab" data-bs-target="#postes"
                            type="button" role="tab" aria-controls="postes" aria-selected="false">

                            <i class='bx bx-briefcase me-2'></i>

                            Postes

                            <span class="count-pill">
                                {{ count($postes ?? []) }}
                            </span>

                        </button>

                    </li>

                </ul>

            </div>


            <div class="card-body p-4">

                <div class="tab-content" id="paramTabsContent">


                    {{-- ====================================================
                    1. ONGLET DIRECTIONS
                ==================================================== --}}

                    <div class="tab-pane fade show active" id="directions" role="tabpanel" aria-labelledby="directions-tab">

                        {{-- KPI --}}
                        <div class="row g-3 mb-4">

                            <div class="col-md-4">

                                <div class="kpi-card d-flex align-items-center justify-content-between">

                                    <div>

                                        <span class="text-muted small fw-medium">
                                            Total Directions
                                        </span>

                                        <h3 class="fw-bold text-dark mb-0 mt-1">
                                            {{ count($directions ?? []) }}
                                        </h3>

                                    </div>

                                    <div class="kpi-icon-wrapper kpi-icon-green">

                                        <i class='bx bx-sitemap'></i>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- FORMULAIRE --}}
                        <div class="form-section">

                            <h6 class="fw-bold text-dark mb-3">

                                <i class='bx bx-plus-circle me-1 text-success'></i>

                                Ajouter une Direction

                            </h6>


                            <form action="{{ route('parametres.directions.store') }}" method="POST">

                                @csrf

                                <div class="row g-3">

                                    <div class="col-md-4">

                                        <label for="code_direction" class="form-label fw-medium">

                                            Code Direction
                                            <span class="text-danger">*</span>

                                        </label>

                                        <input type="text" id="code_direction" name="code"
                                            class="form-control @error('code') is-invalid @enderror"
                                            value="{{ old('code') }}" placeholder="Ex: DAF, DSI..." required>

                                        @error('code')
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    <div class="col-md-8">

                                        <label for="libelle_direction" class="form-label fw-medium">

                                            Nom de la Direction
                                            <span class="text-danger">*</span>

                                        </label>

                                        <input type="text" id="libelle_direction" name="libelle"
                                            class="form-control @error('libelle') is-invalid @enderror"
                                            value="{{ old('libelle') }}"
                                            placeholder="Ex: Direction Administrative et Financière" required>

                                        @error('libelle')
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    <div class="col-12 text-end mt-3">

                                        <button type="submit" class="btn btn-yako shadow-sm">

                                            <i class='bx bx-save me-1'></i>

                                            Enregistrer

                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>


                        {{-- TABLEAU --}}
                        <h6 class="fw-bold text-dark mb-3">
                            Liste des Directions
                        </h6>


                        @if (count($directions ?? []) > 0)
                            <div class="table-responsive">

                                <table class="table table-modern datatable-init w-100 mb-0">

                                    <thead>

                                        <tr>

                                            <th>Nom de la Direction</th>

                                            <th>Code</th>

                                            <th class="text-end">
                                                Actions
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach ($directions as $direction)
                                            <tr>

                                                <td class="fw-medium text-dark">
                                                    {{ $direction->libelle }}
                                                </td>

                                                <td>
                                                    <span class="badge-code">
                                                        {{ $direction->code }}
                                                    </span>
                                                </td>

                                                <td class="text-end">

                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-primary rounded-2"
                                                        data-bs-toggle="modal" data-bs-target="#modifierDirectionModal"
                                                        data-id="{{ $direction->id }}"
                                                        data-code="{{ $direction->code }}"
                                                        data-libelle="{{ $direction->libelle }}">

                                                        <i class="bx bx-edit-alt me-1"></i>

                                                        Modifier

                                                    </button>

                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>

                            </div>
                        @else
                            <div class="empty-state">

                                <i class='bx bx-sitemap'></i>

                                Aucune direction enregistrée pour le moment.

                            </div>
                        @endif

                    </div>


                    {{-- ====================================================
                    2. ONGLET DEPARTEMENTS
                ==================================================== --}}

                    <div class="tab-pane fade" id="departements" role="tabpanel" aria-labelledby="departements-tab">

                        {{-- KPI --}}
                        <div class="row g-3 mb-4">

                            <div class="col-md-4">

                                <div class="kpi-card d-flex align-items-center justify-content-between">

                                    <div>

                                        <span class="text-muted small fw-medium">
                                            Total Départements
                                        </span>

                                        <h3 class="fw-bold text-dark mb-0 mt-1">
                                            {{ count($departements ?? []) }}
                                        </h3>

                                    </div>

                                    <div class="kpi-icon-wrapper kpi-icon-gold">

                                        <i class='bx bx-building-house'></i>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- FORMULAIRE --}}
                        <div class="form-section">

                            <h6 class="fw-bold text-dark mb-3">

                                <i class='bx bx-plus-circle me-1 text-success'></i>

                                Ajouter un Département

                            </h6>


                            <form action="{{ route('parametres.departements.store') }}" method="POST">

                                @csrf

                                <div class="row g-3">

                                    <div class="col-md-6">

                                        <label for="direction_id" class="form-label fw-medium">

                                            Direction de rattachement
                                            <span class="text-danger">*</span>

                                        </label>

                                        <select id="direction_id" name="id_direction"
                                            class="form-select @error('id_direction') is-invalid @enderror" required>

                                            <option value="" selected disabled>
                                                -- Sélectionner --
                                            </option>

                                            @foreach ($directions ?? [] as $direction)
                                                <option value="{{ $direction->id }}" @selected(old('id_direction') == $direction->id)>

                                                    {{ $direction->libelle }}
                                                    ({{ $direction->code }})
                                                </option>
                                            @endforeach

                                        </select>

                                        @error('id_direction')
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    <div class="col-md-6">

                                        <label for="libelle_departement" class="form-label fw-medium">

                                            Nom du Département
                                            <span class="text-danger">*</span>

                                        </label>

                                        <input type="text" id="libelle_departement" name="libelle"
                                            class="form-control @error('libelle') is-invalid @enderror"
                                            value="{{ old('libelle') }}" placeholder="Ex: Comptabilité" required>

                                        @error('libelle')
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    <div class="col-12 text-end mt-3">

                                        <button type="submit" class="btn btn-yako shadow-sm">

                                            <i class='bx bx-save me-1'></i>

                                            Enregistrer

                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>


                        {{-- TABLEAU --}}
                        <h6 class="fw-bold text-dark mb-3">
                            Liste des Départements
                        </h6>


                        @if (count($departements ?? []) > 0)
                            <div class="table-responsive">

                                <table class="table table-modern datatable-init w-100 mb-0">

                                    <thead>

                                        <tr>

                                            <th>Nom du Département</th>

                                            <th>Direction Rattachée</th>

                                            <th class="text-end">
                                                Actions
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach ($departements as $departement)
                                            <tr>

                                                <td class="fw-medium text-dark">
                                                    {{ $departement->libelle }}
                                                </td>

                                                <td>

                                                    <span class="badge bg-light text-secondary border">

                                                        {{ $departement->direction->libelle ?? 'N/A' }}

                                                    </span>

                                                </td>

                                                <td class="text-end">

                                                    {{-- {{var_dump($departement)}} --}}
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-primary rounded-2"
                                                        data-bs-toggle="modal" data-bs-target="#modifierDepartementModal"
                                                        data-id="{{ $departement->id }}"
                                                        data-direction="{{ $departement->direction_id }}"
                                                        data-libelle="{{ $departement->libelle }}">

                                                        <i class="bx bx-edit-alt me-1"></i>

                                                        Modifier

                                                    </button>
                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>

                            </div>
                        @else
                            <div class="empty-state">

                                <i class='bx bx-building-house'></i>

                                Aucun département enregistré pour le moment.

                            </div>
                        @endif

                    </div>


                    {{-- ====================================================
                    3. ONGLET SERVICES
                ==================================================== --}}

                    <div class="tab-pane fade" id="services" role="tabpanel" aria-labelledby="services-tab">

                        {{-- KPI --}}
                        <div class="row g-3 mb-4">

                            <div class="col-md-4">

                                <div class="kpi-card d-flex align-items-center justify-content-between">

                                    <div>

                                        <span class="text-muted small fw-medium">
                                            Total Services
                                        </span>

                                        <h3 class="fw-bold text-dark mb-0 mt-1">
                                            {{ count($services ?? []) }}
                                        </h3>

                                    </div>

                                    <div class="kpi-icon-wrapper kpi-icon-green">

                                        <i class='bx bx-network-chart'></i>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- FORMULAIRE --}}
                        <div class="form-section">

                            <h6 class="fw-bold text-dark mb-3">

                                <i class='bx bx-plus-circle me-1 text-success'></i>

                                Ajouter un Service

                            </h6>


                            <form action="{{ route('parametres.services.store') }}" method="POST">

                                @csrf

                                <div class="row g-3">

                                    <div class="col-md-6">

                                        <label for="departement_id_service" class="form-label fw-medium">

                                            Département de rattachement
                                            <span class="text-danger">*</span>

                                        </label>

                                        <select id="departement_id_service" name="id_departement"
                                            class="form-select @error('id_departement') is-invalid @enderror" required>

                                            <option value="" selected disabled>
                                                -- Sélectionner --
                                            </option>

                                            @foreach ($departements ?? [] as $departement)
                                                <option value="{{ $departement->id }}" @selected(old('id_departement') == $departement->id)>

                                                    {{ $departement->libelle }}

                                                </option>
                                            @endforeach

                                        </select>

                                        @error('id_departement')
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    <div class="col-md-6">

                                        <label for="libelle_service" class="form-label fw-medium">

                                            Nom du Service
                                            <span class="text-danger">*</span>

                                        </label>

                                        <input type="text" id="libelle_service" name="libelle"
                                            class="form-control @error('libelle') is-invalid @enderror"
                                            value="{{ old('libelle') }}" placeholder="Ex: Recouvrement" required>

                                        @error('libelle')
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    <div class="col-12 text-end mt-3">

                                        <button type="submit" class="btn btn-yako shadow-sm">

                                            <i class='bx bx-save me-1'></i>

                                            Enregistrer

                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>


                        {{-- TABLEAU --}}
                        <h6 class="fw-bold text-dark mb-3">
                            Liste des Services
                        </h6>


                        @if (count($services ?? []) > 0)
                            <div class="table-responsive p-1">

                                <table class="table table-modern datatable-init w-100 mb-0">

                                    <thead>
                                        <tr>
                                            <th>Nom du Service</th>
                                            <th>Département Rattaché</th>
                                            <th>Direction Rattaché</th>

                                            <th class="text-end">Actions</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach ($services as $service)
                                            {{-- {{ dd($service->departement->direction) }} --}}
                                            <tr>

                                                <td class="fw-medium text-dark">
                                                    {{ $service->libelle }}
                                                </td>

                                                <td>
                                                    <span class="badge bg-light text-secondary border">
                                                        {{ $service->departement->libelle ?? 'N/A' }}
                                                    </span>
                                                </td>

                                                <td>

                                                    <span class="badge bg-light text-secondary border">

                                                        {{ $service->departement->direction->libelle ?? 'N/A' }}

                                                    </span>


                                                </td>


                                                <td class="text-end">


                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-primary rounded-2"
                                                        data-bs-toggle="modal" data-bs-target="#modifierServiceModal"
                                                        data-id="{{ $service->id }}"
                                                        data-departement="{{ $service->departement_id }}"
                                                        data-libelle="{{ $service->libelle }}">

                                                        <i class="bx bx-edit-alt me-1"></i>

                                                        Modifier

                                                    </button>

                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>

                            </div>
                        @else
                            <div class="empty-state">

                                <i class='bx bx-network-chart'></i>

                                Aucun service enregistré pour le moment.

                            </div>
                        @endif

                    </div>


                    {{-- ====================================================
                    4. ONGLET POSTES
                ==================================================== --}}

                    <div class="tab-pane fade" id="postes" role="tabpanel" aria-labelledby="postes-tab">

                        {{-- KPI --}}
                        <div class="row g-3 mb-4">

                            <div class="col-md-4">

                                <div class="kpi-card d-flex align-items-center justify-content-between">

                                    <div>

                                        <span class="text-muted small fw-medium">
                                            Total Postes Définis
                                        </span>

                                        <h3 class="fw-bold text-dark mb-0 mt-1">
                                            {{ count($postes ?? []) }}
                                        </h3>

                                    </div>

                                    <div class="kpi-icon-wrapper kpi-icon-green">

                                        <i class='bx bx-briefcase'></i>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- FORMULAIRE --}}
                        <div class="form-section">

                            <h6 class="fw-bold text-dark mb-3">

                                <i class='bx bx-plus-circle me-1 text-success'></i>

                                Ajouter un Poste

                            </h6>


                            <form action="{{ route('parametres.postes.store') }}" method="POST">

                                @csrf

                                <div class="row g-3">

                                    <div class="col-md-6">

                                        <label for="departement_id" class="form-label fw-medium">

                                            Département de rattachement
                                            <span class="text-danger">*</span>

                                        </label>

                                        <select id="departement_id" name="id_departement"
                                            class="form-select @error('id_departement') is-invalid @enderror" required>

                                            <option value="" selected disabled>
                                                -- Sélectionner --
                                            </option>

                                            @foreach ($departements ?? [] as $departement)
                                                <option value="{{ $departement->id }}" @selected(old('id_departement') == $departement->id)>

                                                    {{ $departement->libelle }}

                                                </option>
                                            @endforeach

                                        </select>

                                        @error('id_departement')
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    <div class="col-md-6">

                                        <label for="libelle_poste" class="form-label fw-medium">

                                            Intitulé du Poste
                                            <span class="text-danger">*</span>

                                        </label>

                                        <input type="text" id="libelle_poste" name="libelle"
                                            class="form-control @error('libelle') is-invalid @enderror"
                                            value="{{ old('libelle') }}" placeholder="Ex: Chef de Projet" required>

                                        @error('libelle')
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    <div class="col-12 text-end mt-3">

                                        <button type="submit" class="btn btn-yako shadow-sm">

                                            <i class='bx bx-save me-1'></i>

                                            Enregistrer

                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>


                        {{-- TABLEAU --}}
                        <h6 class="fw-bold text-dark mb-3">
                            Liste des Postes
                        </h6>


                        @if (count($postes ?? []) > 0)
                            <div class="table-responsive">

                                <table class="table table-modern datatable-init w-100 mb-0">

                                    <thead>

                                        <tr>

                                            <th>Intitulé du Poste</th>

                                            <th>Département Rattaché</th>
                                            <th>Direction Rattaché</th>

                                            <th class="text-end">
                                                Actions
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach ($postes as $poste)
                                            {{-- {{dd($poste->direction);}} --}}
                                            <tr>

                                                <td class="fw-medium text-dark">
                                                    {{ $poste->libelle }}
                                                </td>

                                                <td>

                                                    <span class="badge bg-light text-secondary border">
                                                        {{ $poste->departement->libelle ?? 'N/A' }}
                                                    </span>
                                                </td>

                                                <td>

                                                    <span class="badge bg-light text-secondary border">
                                                        {{ $poste->direction->libelle ?? 'N/A' }}
                                                    </span>
                                                </td>

                                                <td class="text-end">

                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-primary rounded-2"
                                                        data-bs-toggle="modal" data-bs-target="#modifierPosteModal"
                                                        data-id="{{ $poste->id }}"
                                                        data-departement="{{ $poste->departement_id }}"
                                                        data-libelle="{{ $poste->libelle }}">

                                                        <i class="bx bx-edit-alt me-1"></i>
                                                        Modifier
                                                    </button>

                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>

                            </div>
                        @else
                            <div class="empty-state">

                                <i class='bx bx-briefcase'></i>

                                Aucun poste enregistré pour le moment.

                            </div>
                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ============================================================
    MODALES
============================================================ --}}

    @include('modale._modifierDirectionModal')

    @include('modale._modifierDepartementModal')

    @include('modale._modifierPosteModal')

    @include('modale._modifierServiceModal')


@endsection

{{-- ================================================================
JAVASCRIPT
================================================================ --}}

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {

        /* ============================================================
         * INITIALISATION DATATABLES
         * ============================================================ */

        $('.datatable-init').each(function() {

            $(this).DataTable({

                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json'
                },

                pageLength: 10,

                responsive: true,

                columnDefs: [{
                    orderable: false,
                    targets: -1
                }]

            });

        });


        /* ============================================================
         * RECALCUL DES COLONNES AU CHANGEMENT D'ONGLET
         * ============================================================ */

        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {

            const target = $(e.target).data('bs-target');

            $(target).find('table.dataTable').each(function() {

                const table = $(this).DataTable();

                table.columns.adjust();

                if (table.responsive) {
                    table.responsive.recalc();
                }

            });

        });


        /* ============================================================
         * FONCTION GENERIQUE POUR LES MODALES
         *
         * IMPORTANT :
         * Aucun .trigger('change') ici.
         *
         * Cela évite de déclencher les listeners globaux :
         *
         * Direction -> Département
         * Département -> Service
         * Département -> Poste
         *
         * qui pourraient vider la valeur sélectionnée.
         * ============================================================ */

        function fillModalFromButton(modalSelector, fieldsMap) {

            // console.log('Remplissage modale');
            // console.log(fieldsMap);
            // console.log(modalSelector);

            $(document).on(
                'show.bs.modal',
                modalSelector,
                function(event) {

                    const button = event.relatedTarget;

                    if (!button) {
                        return;
                    }

                    const $modal = $(this);


                    /* ------------------------------------------------
                     * REMPLISSAGE DES CHAMPS
                     * ------------------------------------------------ */

                    Object.entries(fieldsMap).forEach(
                        function([dataAttr, fieldId]) {

                            const value =
                                button.getAttribute(
                                    'data-' + dataAttr
                                ) ?? '';

                            const $field =
                                $modal.find('#' + fieldId);


                            if (!$field.length) {
                                return;
                            }


                            /*
                             * SELECT
                             *
                             * On utilise uniquement .val(value).
                             *
                             * PAS de :
                             * .trigger('change')
                             */

                            if ($field.is('select')) {

                                $field.val(value);

                                /*
                                 * Vérification facultative
                                 */
                                if (
                                    value !== '' &&
                                    $field.val() === null
                                ) {

                                    console.warn(
                                        'Valeur non trouvée dans le select :',
                                        fieldId,
                                        value
                                    );

                                }

                            } else {

                                /*
                                 * INPUT / TEXTAREA
                                 */

                                $field.val(value);

                            }

                        }
                    );


                    /* ------------------------------------------------
                     * ACTION DU FORMULAIRE
                     * ------------------------------------------------ */

                    const id =
                        button.getAttribute('data-id');

                    const baseUrl =
                        $modal.attr('data-base-url');


                    if (baseUrl && id) {

                        const action =
                            baseUrl.replace(/\/$/, '') +
                            '/' +
                            id;

                        $modal.find('form').attr(
                            'action',
                            action
                        );

                    }

                }
            );


            /* ========================================================
             * NETTOYAGE APRÈS FERMETURE
             * ======================================================== */

            $(document).on(
                'hidden.bs.modal',
                modalSelector,
                function() {

                    const $modal = $(this);

                    const form =
                        $modal.find('form')[0];


                    if (form) {
                        form.reset();
                    }


                    $modal
                        .find('.is-invalid')
                        .removeClass('is-invalid');

                }
            );

        }



        /* ============================================================
         * MODALE DIRECTION
         * ============================================================ */

        $('#modifierDirectionModal')
            .attr(
                'data-base-url',
                "{{ url('parametres/direction') }}"
            );


        fillModalFromButton(
            '#modifierDirectionModal', {
                code: 'modal_code_direction',
                libelle: 'modal_libelle_direction'
            }
        );


        /* ============================================================
         * MODALE DEPARTEMENT
         * ============================================================ */

        $('#modifierDepartementModal')
            .attr(
                'data-base-url',
                "{{ url('parametres/departement') }}"
            );


        fillModalFromButton(
            '#modifierDepartementModal', {
                direction: 'modal_direction_id',
                libelle: 'modal_libelle_departement'
            }
        );


        /* ============================================================
         * MODALE POSTE
         * ============================================================ */

        $('#modifierPosteModal')
            .attr(
                'data-base-url',
                "{{ url('parametres/poste') }}"
            );


        fillModalFromButton(
            '#modifierPosteModal', {
                departement: 'modal_departement_id',
                libelle: 'modal_libelle_poste'
            }
        );

        $('#modifierServiceModal').attr('data-base-url', "{{ url('parametres/service') }}");
        fillModalFromButton('#modifierServiceModal', {
            'departement': 'modal_departement_id_service',
            'libelle': 'modal_libelle_service'
        });

    });
</script>
