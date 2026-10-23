@extends('layouts.main')

@section('content')
    <!-- Style personnalisé RH (#033f1f & #F9B233) -->
    <style>
        .rh-page-title {
            color: #033f1f;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .rh-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }

        .rh-card-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.9rem 1.25rem;
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
        }

        .rh-card-header h6 {
            color: #033f1f;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.82rem;
            letter-spacing: 0.05em;
            display: flex;
            align-items: center;
            margin: 0;
        }

        .rh-card-header h6 i {
            color: #F9B233;
            font-size: 1.1rem;
        }

        .rh-kpi-card {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            border-left: 5px solid fff !important;
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .rh-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.05);
        }

        .rh-kpi-card.border-accent {
            border-left-color: #ffffff !important;
        }

        .rh-kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            /* background-color: rgba(3, 63, 31, 0.1); */
            color: #033f1f;
        }

        .rh-kpi-icon.icon-accent {
            background-color: rgba(249, 178, 51, 0.18);
            color: #d99317;
        }

        /* .rh-badge-primary {
                background-color: #033f1f !important;
                color: #ffffff !important;
            }

            .rh-badge-secondary {
                background-color: #F9B233 !important;
                color: #033f1f !important;
                font-weight: 700;
            } */

        .rh-btn-add {
            background-color: #033f1f;
            color: #ffffff;
            border: 1px solid #033f1f;
            font-weight: 600;
            transition: all 0.2s;
        }

        .rh-btn-add:hover {
            background-color: #022b15;
            color: #ffffff;
            border-color: #022b15;
        }

        .rh-table th {
            background-color: #f0f7f3;
            color: #033f1f;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            font-weight: 700;
            border-bottom: 2px solid #cbd5e1;
        }

        .rh-avatar-frame {
            width: 46px;
            height: 46px;
            border: 2px solid #F9B233;
            object-fit: cover;
        }

        .rh-avatar-placeholder {
            width: 46px;
            height: 46px;
            background: rgba(249, 178, 51, 0.15);
            color: #033f1f;
            border: 2px solid #F9B233;
            font-size: 0.95rem;
        }

        .rh-progress-bar {
            background-color: #033f1f;
        }
    </style>

    <div class="page-content">

        {{-- ============================================================
        BREADCRUMB
    ============================================================= --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">

            <div class="breadcrumb-title pe-3 rh-page-title">
                ADMIN RH
            </div>

            <div class="ps-3">
                <nav aria-label="breadcrumb">

                    <ol class="breadcrumb mb-0 p-0">

                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: #033f1f;">
                                <i class="bx bx-home-alt"></i>
                            </a>
                        </li>

                        <li class="breadcrumb-item active text-muted">
                            Gestion des agents
                        </li>

                    </ol>

                </nav>
            </div>

        </div>


        {{-- ============================================================
        PREPARATION DES DONNEES
    ============================================================= --}}
        @php

            use Carbon\Carbon;

            $now = Carbon::now();

            $totalAgents = $mesAGENTS->count();

            $agentsActifs = $mesAGENTS->where('statut', 'actif')->count();

            $agentsInactifs = $mesAGENTS->where('statut', '!=', 'actif')->count();

            /*
        |--------------------------------------------------------------------------
        | Directions / Départements / Services
        |--------------------------------------------------------------------------
        */

            $directions = collect();
            $departements = collect();
            $services = collect();

            foreach ($mesAGENTS as $agent) {
                $affectation = $agent->affectations->first();

                if ($affectation) {
                    if ($affectation->direction) {
                        $directions->push($affectation->direction);
                    }

                    if ($affectation->departement) {
                        $departements->push($affectation->departement);
                    }

                    if ($affectation->service) {
                        $services->push($affectation->service);
                    }
                }
            }

            $directions = $directions->unique('id')->sortBy('libelle');
            $departements = $departements->unique('id')->sortBy('libelle');
            $services = $services->unique('id')->sortBy('libelle');

            $nombreDirections = $directions->count();

            /*
        |--------------------------------------------------------------------------
        | Répartition par type de contrat
        |--------------------------------------------------------------------------
        */

            $typesContrat = collect();

            foreach ($mesAGENTS as $agent) {
                $contrat = $agent->contrats->first();

                if ($contrat && $contrat->type_contrat) {
                    $typesContrat->push($contrat->type_contrat);
                }
            }

            $repartitionContrats = $typesContrat->countBy()->sortDesc();

            $agentsSansContrat = $mesAGENTS
                ->filter(function ($agent) {
                    return !$agent->contrats->first();
                })
                ->count();

            /*
                                            |--------------------------------------------------------------------------
                                            | Indicateurs d'ancienneté (basés sur contrats.date_debut)
        |--------------------------------------------------------------------------
        */

$anciennetes = collect();

foreach ($mesAGENTS as $agent) {
    $contrat = $agent->contrats->first();

    if ($contrat && $contrat->date_debut) {
        try {
            $anciennetes->push([
                'agent' => $agent,
                'date' =>
                    $contrat->date_debut instanceof Carbon
                        ? $contrat->date_debut
                        : Carbon::parse($contrat->date_debut),
            ]);
        } catch (\Exception $e) {
            // Date invalide
        }
    }
}

$ancienneteMoyenne = $anciennetes->isNotEmpty()
    ? round($anciennetes->avg(fn($item) => $item['date']->diffInYears($now)), 1)
    : 0;

$nouvellesRecrues90j = $anciennetes->filter(fn($item) => $item['date']->diffInDays($now) <= 90)->count();

$embauchesCetteAnnee = $anciennetes->filter(fn($item) => $item['date']->year === $now->year)->count();

$agentsSansDateEmbauche = $totalAgents - $anciennetes->count();

$tranchesAnciennete = [
    '< 1 an' => 0,
    '1 - 3 ans' => 0,
    '3 - 5 ans' => 0,
    '5 - 10 ans' => 0,
    '10 ans et +' => 0,
];

foreach ($anciennetes as $item) {
    $annees = $item['date']->diffInYears($now);

    if ($annees < 1) {
        $tranchesAnciennete['< 1 an']++;
    } elseif ($annees < 3) {
        $tranchesAnciennete['1 - 3 ans']++;
    } elseif ($annees < 5) {
        $tranchesAnciennete['3 - 5 ans']++;
    } elseif ($annees < 10) {
        $tranchesAnciennete['5 - 10 ans']++;
    } else {
        $tranchesAnciennete['10 ans et +']++;
                }
            }

            $maxTranche = max($tranchesAnciennete) ?: 1;

        @endphp


        {{-- ============================================================
        STATISTIQUES PRINCIPALES
    ============================================================= --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">

            <div class="col">
                <div class="card rh-kpi-card p-3">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted fs-7 fw-semibold">Total agents</p>
                            <h3 class="my-1 fw-bold" style="color: #033f1f;">{{ $totalAgents }}</h3>
                            <p class="mb-0 text-muted fs-7">Collaborateur(s)</p>
                        </div>
                        <div class="ms-auto rh-kpi-icon">
                            <i class="bx bxs-group"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card rh-kpi-card p-3">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted fs-7 fw-semibold">Agents actifs</p>
                            <h3 class="my-1 fw-bold text-success">{{ $agentsActifs }}</h3>
                            <p class="mb-0 text-muted fs-7">En activité</p>
                        </div>
                        {{-- <div class="ms-auto rh-kpi-icon bg-success bg-opacity-10 text-success">
                            <i class="bx bxs-user-check"></i>
                        </div> --}}
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card rh-kpi-card  p-3">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted fs-7 fw-semibold">Agents inactifs</p>
                            <h3 class="my-1 fw-bold" style="color: #d99317;">{{ $agentsInactifs }}</h3>
                            <p class="mb-0 text-muted fs-7">Hors activité</p>
                        </div>
                        {{-- <div class="ms-auto rh-kpi-icon icon-accent">
                            <i class="bx bxs-user-x"></i>
                        </div> --}}
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card rh-kpi-card p-3">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted fs-7 fw-semibold">Directions</p>
                            <h3 class="my-1 fw-bold" style="color: #033f1f;">{{ $nombreDirections }}</h3>
                            <p class="mb-0 text-muted fs-7">Directions représentées</p>
                        </div>
                        {{-- <div class="ms-auto rh-kpi-icon">
                            <i class="bx bxs-buildings"></i>
                        </div> --}}
                    </div>
                </div>
            </div>

        </div>


        {{-- ============================================================
        STATISTIQUES ANCIENNETE / DATE D'EMBAUCHE
    ============================================================= --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">

            <div class="col">
                <div class="card rh-kpi-card p-3">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted fs-7 fw-semibold">Ancienneté moyenne</p>
                            <h3 class="my-1 fw-bold" style="color: #033f1f;">{{ $ancienneteMoyenne }} <small
                                    class="fs-6 fw-normal">ans</small></h3>
                            <p class="mb-0 text-muted fs-7">Toutes directions</p>
                        </div>
                        {{-- <div class="ms-auto rh-kpi-icon">
                            <i class="bx bx-time-five"></i>
                        </div> --}}
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card rh-kpi-card p-3">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted fs-7 fw-semibold">Nouvelles recrues</p>
                            <h3 class="my-1 fw-bold text-success">{{ $nouvellesRecrues90j }}</h3>
                            <p class="mb-0 text-muted fs-7">Embauché(s) sur 90 jours</p>
                        </div>
                        {{-- <div class="ms-auto rh-kpi-icon bg-success bg-opacity-10 text-success">
                            <i class="bx bx-user-plus"></i>
                        </div> --}}
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card rh-kpi-card p-3">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted fs-7 fw-semibold">Embauches {{ $now->year }}</p>
                            <h3 class="my-1 fw-bold" style="color: #033f1f;">{{ $embauchesCetteAnnee }}</h3>
                            <p class="mb-0 text-muted fs-7">Depuis le 1er janvier</p>
                        </div>
                        {{-- <div class="ms-auto rh-kpi-icon">
                            <i class="bx bx-calendar-plus"></i>
                        </div> --}}
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card rh-kpi-card border-accent p-3">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted fs-7 fw-semibold">Date manquante</p>
                            <h3 class="my-1 fw-bold" style="color: #d99317;">{{ $agentsSansDateEmbauche }}</h3>
                            <p class="mb-0 text-muted fs-7">Fiche(s) à compléter</p>
                        </div>
                        {{-- <div class="ms-auto rh-kpi-icon icon-accent">
                            <i class="bx bx-error-circle"></i>
                        </div> --}}
                    </div>
                </div>
            </div>

        </div>


        {{-- ============================================================
        REPARTITION PAR ANCIENNETE
    ============================================================= --}}
        <div class="card rh-card mb-4">

            <div class="card-header rh-card-header">
                <h6>
                    <i class="bx bx-line-chart me-2"></i>
                    Répartition par ancienneté
                </h6>
            </div>

            <div class="card-body">

                @foreach ($tranchesAnciennete as $libelle => $valeur)
                    @php
                        $pourcentage = round(($valeur / $maxTranche) * 100);
                    @endphp

                    <div class="mb-3">

                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold text-dark fs-7">{{ $libelle }}</span>
                            <span class="text-muted fs-7">{{ $valeur }} agent(s)</span>
                        </div>

                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar rh-progress-bar" role="progressbar"
                                style="width: {{ $pourcentage }}%;" aria-valuenow="{{ $pourcentage }}" aria-valuemin="0"
                                aria-valuemax="100"></div>
                        </div>

                    </div>
                @endforeach

            </div>

        </div>


        {{-- ============================================================
        REPARTITION PAR DIRECTION
    ============================================================= --}}
        <div class="card rh-card mb-4">

            <div class="card-header rh-card-header">
                <h6>
                    <i class="bx bx-buildings me-2"></i>
                    Répartition des agents par direction
                </h6>
            </div>

            <div class="card-body">

                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3">

                    @foreach ($directions as $index => $direction)
                        @php
                            $nombreAgentsDirection = $mesAGENTS
                                ->filter(function ($agent) use ($direction) {
                                    $affectation = $agent->affectations->first();
                                    return $affectation &&
                                        $affectation->direction &&
                                        $affectation->direction->id === $direction->id;
                                })
                                ->count();
                        @endphp

                        <div class="col">

                            <div class="card rh-kpi-card p-3 h-100">

                                <div class="d-flex align-items-center">

                                    <div>

                                        <p class="mb-1 text-muted fs-7 fw-bold text-uppercase">
                                            {{ $direction->libelle }}
                                        </p>

                                        <h4 class="mb-0 fw-bold" style="color: #033f1f;">
                                            {{ $nombreAgentsDirection }}
                                            <small class="text-muted fs-6 fw-normal">agent(s)</small>
                                        </h4>

                                    </div>

                                    {{-- <div class="ms-auto rh-kpi-icon">
                                        <i class="bx bxs-buildings"></i>
                                    </div> --}}

                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </div>


        {{-- ============================================================
        REPARTITION PAR TYPE DE CONTRAT
    ============================================================= --}}
        <div class="card rh-card mb-4">

            <div class="card-header rh-card-header">
                <h6>
                    <i class="bx bx-file me-2"></i>
                    Répartition par type de contrat
                </h6>
            </div>

            <div class="card-body">

                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3">

                    @foreach ($repartitionContrats as $type => $nombre)
                        <div class="col">

                            <div class="card rh-kpi-card p-3 h-100">

                                <div class="d-flex align-items-center">

                                    <div>

                                        <p class="mb-1 text-muted fs-7 fw-bold text-uppercase">
                                            {{ str_replace('_', ' ', $type) }}
                                        </p>

                                        <h4 class="mb-0 fw-bold" style="color: #033f1f;">
                                            {{ $nombre }}
                                            <small class="text-muted fs-6 fw-normal">agent(s)</small>
                                        </h4>

                                    </div>

                                    {{-- <div class="ms-auto rh-kpi-icon">
                                        <i class="bx bx-file"></i>
                                    </div> --}}

                                </div>

                            </div>

                        </div>
                    @endforeach

                    @if ($agentsSansContrat > 0)
                        <div class="col">

                            <div class="card rh-kpi-card border-accent p-3 h-100">

                                <div class="d-flex align-items-center">

                                    <div>
                                        <p class="mb-1 text-muted fs-7 fw-bold text-uppercase">SANS CONTRAT</p>
                                        <h4 class="mb-0 fw-bold" style="color: #d99317;">
                                            {{ $agentsSansContrat }}
                                            <small class="text-muted fs-6 fw-normal">agent(s)</small>
                                        </h4>
                                    </div>

                                    {{-- <div class="ms-auto rh-kpi-icon icon-accent">
                                        <i class="bx bx-x-circle"></i>
                                    </div> --}}

                                </div>

                            </div>

                        </div>
                    @endif

                </div>

            </div>

        </div>


        {{-- ============================================================
        FILTRES
    ============================================================= --}}
        <div class="card rh-card mb-4">

            <div class="card-header rh-card-header">
                <h6>
                    <i class="bx bx-filter-alt me-2"></i>
                    Filtrer les agents
                </h6>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-4 col-lg-2">
                        <label class="form-label fs-7 fw-semibold text-dark">Direction</label>
                        <select id="filterDirection" class="form-select form-select-sm">
                            <option value="">Toutes</option>
                            @foreach ($directions as $direction)
                                <option value="{{ strtoupper($direction->libelle) }}">
                                    {{ strtoupper($direction->libelle) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <label class="form-label fs-7 fw-semibold text-dark">Département</label>
                        <select id="filterDepartement" class="form-select form-select-sm">
                            <option value="">Tous</option>
                            @foreach ($departements as $departement)
                                <option value="{{ strtoupper($departement->libelle) }}">
                                    {{ strtoupper($departement->libelle) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <label class="form-label fs-7 fw-semibold text-dark">Service</label>
                        <select id="filterService" class="form-select form-select-sm">
                            <option value="">Tous</option>
                            @foreach ($services as $service)
                                <option value="{{ strtoupper($service->libelle) }}">
                                    {{ strtoupper($service->libelle) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <label class="form-label fs-7 fw-semibold text-dark">Type de contrat</label>
                        <select id="filterContrat" class="form-select form-select-sm">
                            <option value="">Tous</option>
                            @foreach ($repartitionContrats as $type => $nombre)
                                <option value="{{ ucfirst(str_replace('_', ' ', $type)) }}">
                                    {{ ucfirst(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <label class="form-label fs-7 fw-semibold text-dark">Statut</label>
                        <select id="filterStatut" class="form-select form-select-sm">
                            <option value="">Tous</option>
                            <option value="Actif">Actif</option>
                            <option value="Inactif">Inactif</option>
                        </select>
                    </div>

                </div>

            </div>

        </div>


        {{-- ============================================================
        TABLEAU DES AGENTS
    ============================================================= --}}
        <div class="card rh-card">

            <div class="card-header rh-card-header d-flex justify-content-between align-items-center">

                <div>

                    <h6 class="mb-0">
                        <i class="bx bx-list-ul me-2"></i>
                        Liste des agents
                        <span class="badge rh-badge-secondary ms-2 px-2 py-1">{{ $totalAgents }}</span>
                    </h6>

                    <small class="text-muted fw-normal fs-7">
                        Gestion des collaborateurs YAKO AFRICA
                    </small>

                </div>

                {{-- <button type="button" class="btn rh-btn-add btn-sm px-3 radius-8"
                data-bs-toggle="modal" data-bs-target="#agentModalCreate">
                <i class="bx bx-plus me-1"></i>
                Nouvel agent
            </button> --}}
                <a href="{{ route('nouvel_agent') }}" class="btn rh-btn-add btn-sm px-3 radius-8">
                    <i class="bx bx-plus me-1"></i>
                    Nouvel agent
                </a>

            </div>


            <div class="card-body p-0">

                <div class="table-responsive">

                    <table id="example2" class="table rh-table align-middle mb-0">

                        <thead>

                            <tr>
                                <th class="ps-3">#</th>
                                <th>Agent</th>
                                <th>Matricule</th>
                                <th>Direction</th>
                                <th>Département</th>
                                <th>Service</th>
                                <th>Poste</th>
                                <th>Téléphone</th>
                                <th>Email</th>
                                <th>Contrat</th>
                                <th>Statut</th>
                                <th class="text-center pe-3">Actions</th>
                            </tr>

                        </thead>


                        <tbody>

                            @foreach ($mesAGENTS as $agent)
                                @php

                                    $affectation = $agent->affectations->first();

                                    $contrat = $agent->contrats->first();

                                    $contact = $agent->contacts;

                                    $photoPath = public_path("assets/images/agents/IMG_{$agent->matricule}.JPG");

                                    $photoUrl = asset("assets/images/agents/IMG_{$agent->matricule}.JPG");

                                    $photoExiste = file_exists($photoPath);

                                    $initiales = strtoupper(
                                        Str::substr($agent->nom ?? '', 0, 1) . Str::substr($agent->prenom ?? '', 0, 1),
                                    );

                                @endphp


                                <tr>

                                    <td class="ps-3 fw-semibold text-muted">{{ $loop->iteration }}</td>


                                    <td>
                                        <a href="{{ route('admins.agents.show', $agent->id) }}">
                                            <div class="d-flex align-items-center">

                                                <div class="me-3">

                                                    @if ($photoExiste)
                                                        <img src="{{ $photoUrl }}"
                                                            alt="Photo de {{ $agent->nom }} {{ $agent->prenom }}"
                                                            class="rounded-circle rh-avatar-frame">
                                                    @else
                                                        <div
                                                            class="rounded-circle rh-avatar-placeholder fw-bold d-flex align-items-center justify-content-center">
                                                            {{ $initiales ?: '?' }}
                                                        </div>
                                                    @endif

                                                </div>

                                                <div>
                                                    <div class="fw-semibold text-dark">
                                                        {{ $agent->nom }} {{ $agent->prenom }}
                                                    </div>
                                                    <small class="text-muted fs-7">
                                                        {{ $agent->identifiant_agent ?? '-' }}
                                                    </small>
                                                </div>

                                            </div>
                                        </a>

                                    </td>


                                    <td>
                                        <span class="fw-bold" style="color: #033f1f;">
                                            {{ $agent->matricule ?? '-' }}
                                        </span>
                                    </td>


                                    <td>{{ $affectation?->direction?->libelle ?? '-' }}</td>

                                    <td>{{ $affectation?->departement?->libelle ?? '-' }}</td>

                                    <td>{{ $affectation?->service?->libelle ?? '-' }}</td>

                                    <td>{{ $affectation?->poste?->libelle ?? '-' }}</td>

                                    <td>{{ $contact?->telephone_pro ?? '-' }}</td>

                                    <td>{{ $contact?->email_pro ?? '-' }}</td>


                                    <td>

                                        @if ($contrat)
                                            <span class="badge rh-badge-primary">
                                                {{ ucfirst(str_replace('_', ' ', $contrat->type_contrat)) }}
                                            </span>
                                        @else
                                            <span class="text-muted fs-7">Aucun contrat</span>
                                        @endif

                                    </td>


                                    <td>

                                        @if ($agent->statut === 'actif')
                                            <span class="badge bg-success">Actif</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($agent->statut ?? 'Inactif') }}
                                            </span>
                                        @endif

                                    </td>


                                    <td class="text-center pe-3">

                                        <div class="btn-group">

                                            <a href="{{ route('admins.agents.show', $agent->id) }}"
                                                class="btn btn-sm btn-outline-secondary" title="Voir la fiche">
                                                <i class="bx bx-show" style="color: #033f1f;"></i>
                                            </a>

                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                data-bs-toggle="modal" data-bs-target="#agentModal{{ $agent->id }}"
                                                title="Modifier">
                                                <i class="bx bx-edit" style="color: #d99317;"></i>
                                            </button>

                                        </div>

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    {{-- ============================================================
    MODALES AJOUT / MODIFICATION
============================================================= --}}

    @include('modale._modal_creation_agent_admin_form', [
        'agent' => null,
        'modalId' => 'agentModalCreate',
    ])

    @foreach ($mesAGENTS as $agent)
        @include('modale._modal_modifier_agent_admin_form', [
            'agent' => $agent,
            'modalId' => 'agentModal' . $agent->id,
        ])
    @endforeach
@endsection


{{-- ============================================================
    JAVASCRIPT
============================================================= --}}

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /**
             * ========================================================
             * DATATABLE
             * ========================================================
             */

            const table = $('#example2').DataTable({

                lengthChange: true,

                pageLength: 25,

                order: [
                    [1, 'asc']
                ],

                language: {

                    search: "Recherche :",
                    lengthMenu: "Afficher _MENU_ lignes",
                    zeroRecords: "Aucun agent trouvé",
                    info: "Affichage de _START_ à _END_ sur _TOTAL_ agents",
                    infoEmpty: "Aucun agent disponible",
                    infoFiltered: "(filtré à partir de _MAX_ agents)",

                    paginate: {
                        first: "Premier",
                        last: "Dernier",
                        next: "Suivant",
                        previous: "Précédent"
                    }

                }

            });


            /**
             * FILTRE DIRECTION - Colonne 3
             */
            $('#filterDirection').on('change', function() {
                table.column(3).search(this.value).draw();
            });


            /**
             * FILTRE DEPARTEMENT - Colonne 4
             */
            $('#filterDepartement').on('change', function() {
                table.column(4).search(this.value).draw();
            });


            /**
             * FILTRE SERVICE - Colonne 5
             */
            $('#filterService').on('change', function() {
                table.column(5).search(this.value).draw();
            });


            /**
             * FILTRE TYPE DE CONTRAT - Colonne 9
             */
            $('#filterContrat').on('change', function() {
                table.column(9).search(this.value).draw();
            });


            /**
             * FILTRE STATUT - Colonne 10
             */
            $('#filterStatut').on('change', function() {
                table.column(10).search(this.value).draw();
            });

        });
    </script>
@endpush
