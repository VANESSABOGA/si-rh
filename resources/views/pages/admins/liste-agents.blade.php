@extends('layouts.main')

@section('content')
    @php
        use Carbon\Carbon;
    @endphp

    {{-- Styles spécifiques RH --}}
    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #022b15;
            --rh-accent: #F9B233;
            --rh-accent-dark: #d99317;
            --rh-border: #e2e8f0;
            --rh-bg-soft: #f8fafc;
        }

        .rh-page-title {
            color: var(--rh-primary);
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .rh-card {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }

        .rh-card-header {
            background-color: var(--rh-bg-soft);
            border-bottom: 1px solid var(--rh-border);
            padding: 0.9rem 1.25rem;
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
        }

        .rh-card-header h6 {
            color: var(--rh-primary);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.82rem;
            letter-spacing: 0.05em;
            display: flex;
            align-items: center;
            margin: 0;
        }

        .rh-card-header h6 i {
            color: var(--rh-accent);
            font-size: 1.1rem;
        }

        .rh-kpi-card {
            border-radius: 12px;
            border: 1px solid var(--rh-border);
            background: #fff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .rh-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.05);
        }

        .rh-kpi-card.border-accent {
            border-left: 5px solid var(--rh-accent) !important;
        }

        .rh-kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: var(--rh-primary);
        }

        .rh-kpi-icon.icon-accent {
            background-color: rgba(249, 178, 51, 0.18);
            color: var(--rh-accent-dark);
        }

        .rh-btn-add {
            background-color: var(--rh-primary);
            color: #fff;
            border: 1px solid var(--rh-primary);
            font-weight: 600;
            transition: all 0.2s;
        }

        .rh-btn-add:hover {
            background-color: var(--rh-primary-dark);
            color: #fff;
            border-color: var(--rh-primary-dark);
        }

        .rh-table th {
            background-color: #f0f7f3;
            color: var(--rh-primary);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            font-weight: 700;
            border-bottom: 2px solid #cbd5e1;
        }

        .rh-avatar-frame,
        .rh-avatar-placeholder {
            width: 46px;
            height: 46px;
            border: 2px solid var(--rh-accent);
            border-radius: 50%;
        }

        .rh-avatar-frame {
            object-fit: cover;
        }

        .rh-avatar-placeholder {
            background: rgba(249, 178, 51, 0.15);
            color: var(--rh-primary);
            font-size: 0.95rem;
        }

        .rh-progress-bar {
            background-color: var(--rh-primary);
        }

        .rh-badge-secondary {
            background-color: var(--rh-accent) !important;
            color: var(--rh-primary) !important;
            font-weight: 700;
        }

        .rh-badge-primary {
            background-color: var(--rh-primary) !important;
            color: #fff !important;
        }
    </style>

    <div class="page-content">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 rh-page-title">ADMIN RH</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted">Gestion des agents</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{--
            |--------------------------------------------------------------------------
            | Données préparées en amont (dans le contrôleur ou un View Composer)
            |--------------------------------------------------------------------------
            | Variables attendues :
            |  $totalAgents, $agentsActifs, $agentsInactifs, $nombreDirections
            |  $ancienneteMoyenne, $nouvellesRecrues90j, $embauchesCetteAnnee,
            |  $agentsSansDateEmbauche, $tranchesAnciennete, $maxTranche,
            |  $directions, $departements, $services, $repartitionContrats,
            |  $agentsSansContrat, $agentsParDirection, $agentsTransformes
            |
            | Si non fourni, on garde la préparation locale (fallback ci-dessous).
        --}}

        @php
            // ============================================================
            // FALLBACK : préparation locale si le contrôleur ne fournit rien
            // ============================================================
            $now = Carbon::now();

            $totalAgents    = $totalAgents    ?? $mesAGENTS->count();
            $agentsActifs   = $agentsActifs   ?? $mesAGENTS->where('statut', 'actif')->count();
            $agentsInactifs = $agentsInactifs ?? ($totalAgents - $agentsActifs);

            // Transformation unique des agents (évite N+1 dans la vue)
            $agentsTransformes = $agentsTransformes ?? $mesAGENTS->map(function ($agent) {
                $affectation = $agent->affectations->first();
                $contrat     = $agent->contrats->first();

                return [
                    'agent'          => $agent,
                    'affectation'    => $affectation,
                    'contrat'        => $contrat,
                    'contact'        => $agent->contacts,
                    'direction'      => strtoupper($affectation?->direction?->libelle ?? ''),
                    'departement'    => strtoupper($affectation?->departement?->libelle ?? ''),
                    'service'        => strtoupper($affectation?->service?->libelle ?? ''),
                    'poste'          => $affectation?->poste?->libelle ?? '-',
                    'type_contrat'   => $contrat
                        ? ucfirst(str_replace('_', ' ', $contrat->type_contrat))
                        : null,
                    'statut_libelle' => $agent->statut === 'actif' ? 'Actif' : 'Inactif',
                ];
            });

            // Directions / Départements / Services (uniques)
            $directions = $directions ?? $agentsTransformes
                ->pluck('affectation.direction')
                ->filter()
                ->unique('id')
                ->sortBy('libelle')
                ->values();

            $departements = $departements ?? $agentsTransformes
                ->pluck('affectation.departement')
                ->filter()
                ->unique('id')
                ->sortBy('libelle')
                ->values();

            $services = $services ?? $agentsTransformes
                ->pluck('affectation.service')
                ->filter()
                ->unique('id')
                ->sortBy('libelle')
                ->values();

            $nombreDirections = $nombreDirections ?? $directions->count();

            // Répartition contrats
            $repartitionContrats = $repartitionContrats ?? $agentsTransformes
                ->pluck('type_contrat')
                ->filter()
                ->countBy()
                ->sortDesc();

            $agentsSansContrat = $agentsSansContrat ?? $agentsTransformes
                ->whereNull('type_contrat')
                ->count();

            // Ancienneté
            $anciennetes = $agentsTransformes
                ->filter(fn($item) => $item['contrat']?->date_debut)
                ->map(function ($item) use ($now) {
                    $date = $item['contrat']->date_debut;
                    if (!$date instanceof Carbon) {
                        try {
                            $date = Carbon::parse($date);
                        } catch (\Exception $e) {
                            return null;
                        }
                    }
                    return ['agent' => $item['agent'], 'date' => $date];
                })
                ->filter()
                ->values();

            $ancienneteMoyenne = $ancienneteMoyenne ?? ($anciennetes->isNotEmpty()
                ? round($anciennetes->avg(fn($i) => $i['date']->diffInYears($now)), 1)
                : 0);

            $nouvellesRecrues90j = $nouvellesRecrues90j ?? $anciennetes
                ->filter(fn($i) => $i['date']->diffInDays($now) <= 90)
                ->count();

            $embauchesCetteAnnee = $embauchesCetteAnnee ?? $anciennetes
                ->filter(fn($i) => $i['date']->year === $now->year)
                ->count();

            $agentsSansDateEmbauche = $agentsSansDateEmbauche ?? ($totalAgents - $anciennetes->count());

            $tranchesAnciennete = $tranchesAnciennete ?? (function () use ($anciennetes, $now) {
                $tranches = [
                    '< 1 an'      => 0,
                    '1 - 3 ans'   => 0,
                    '3 - 5 ans'   => 0,
                    '5 - 10 ans'  => 0,
                    '10 ans et +' => 0,
                ];
                foreach ($anciennetes as $item) {
                    $annees = $item['date']->diffInYears($now);
                    if ($annees < 1)        $tranches['< 1 an']++;
                    elseif ($annees < 3)    $tranches['1 - 3 ans']++;
                    elseif ($annees < 5)    $tranches['3 - 5 ans']++;
                    elseif ($annees < 10)   $tranches['5 - 10 ans']++;
                    else                    $tranches['10 ans et +']++;
                }
                return $tranches;
            })();

            $maxTranche = max($tranchesAnciennete) ?: 1;

            // ✅ Groupement unique par direction (O(n) au lieu de O(n²))
            $agentsParDirection = $agentsParDirection ?? $agentsTransformes
                ->filter(fn($i) => $i['affectation']?->direction)
                ->groupBy(fn($i) => $i['affectation']->direction->id)
                ->map->count();
        @endphp

        {{-- ============================================================
             KPI PRINCIPAUX
        ============================================================= --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
            @php
                $kpisPrincipaux = [
                    [
                        'label'   => 'Total agents',
                        'valeur'  => $totalAgents,
                        'sous'    => 'Collaborateur(s)',
                        'couleur' => 'var(--rh-primary)',
                        'icone'   => 'bxs-group',
                    ],
                    [
                        'label'   => 'Agents actifs',
                        'valeur'  => $agentsActifs,
                        'sous'    => 'En activité',
                        'couleur' => '#198754',
                        'icone'   => 'bxs-user-check',
                    ],
                    [
                        'label'   => 'Agents inactifs',
                        'valeur'  => $agentsInactifs,
                        'sous'    => 'Hors activité',
                        'couleur' => 'var(--rh-accent-dark)',
                        'icone'   => 'bxs-user-x',
                    ],
                    [
                        'label'   => 'Directions',
                        'valeur'  => $nombreDirections,
                        'sous'    => 'Directions représentées',
                        'couleur' => 'var(--rh-primary)',
                        'icone'   => 'bxs-buildings',
                    ],
                ];
            @endphp

            @foreach ($kpisPrincipaux as $kpi)
                <div class="col">
                    <div class="card rh-kpi-card p-3">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-muted fs-7 fw-semibold">{{ $kpi['label'] }}</p>
                                <h3 class="my-1 fw-bold" style="color: {{ $kpi['couleur'] }};">{{ $kpi['valeur'] }}</h3>
                                <p class="mb-0 text-muted fs-7">{{ $kpi['sous'] }}</p>
                            </div>
                            <div class="ms-auto rh-kpi-icon {{ $kpi['label'] === 'Agents inactifs' ? 'icon-accent' : '' }}">
                                <i class="bx {{ $kpi['icone'] }}"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ============================================================
             KPI ANCIENNETE
        ============================================================= --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
            @php
                $kpisAnciennete = [
                    [
                        'label'   => 'Ancienneté moyenne',
                        'valeur'  => $ancienneteMoyenne,
                        'suffixe' => 'ans',
                        'sous'    => 'Toutes directions',
                        'couleur' => 'var(--rh-primary)',
                        'icone'   => 'bx-time-five',
                    ],
                    [
                        'label'   => 'Nouvelles recrues',
                        'valeur'  => $nouvellesRecrues90j,
                        'suffixe' => '',
                        'sous'    => 'Embauché(s) sur 90 jours',
                        'couleur' => '#198754',
                        'icone'   => 'bx-user-plus',
                    ],
                    [
                        'label'   => 'Embauches ' . $now->year,
                        'valeur'  => $embauchesCetteAnnee,
                        'suffixe' => '',
                        'sous'    => 'Depuis le 1er janvier',
                        'couleur' => 'var(--rh-primary)',
                        'icone'   => 'bx-calendar-plus',
                    ],
                    [
                        'label'   => 'Date manquante',
                        'valeur'  => $agentsSansDateEmbauche,
                        'suffixe' => '',
                        'sous'    => 'Fiche(s) à compléter',
                        'couleur' => 'var(--rh-accent-dark)',
                        'icone'   => 'bx-error-circle',
                        'accent'  => true,
                    ],
                ];
            @endphp

            @foreach ($kpisAnciennete as $kpi)
                <div class="col">
                    <div class="card rh-kpi-card p-3 {{ !empty($kpi['accent']) ? 'border-accent' : '' }}">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-muted fs-7 fw-semibold">{{ $kpi['label'] }}</p>
                                <h3 class="my-1 fw-bold" style="color: {{ $kpi['couleur'] }};">
                                    {{ $kpi['valeur'] }}
                                    @if ($kpi['suffixe'])
                                        <small class="fs-6 fw-normal">{{ $kpi['suffixe'] }}</small>
                                    @endif
                                </h3>
                                <p class="mb-0 text-muted fs-7">{{ $kpi['sous'] }}</p>
                            </div>
                            <div class="ms-auto rh-kpi-icon {{ !empty($kpi['accent']) ? 'icon-accent' : '' }}">
                                <i class="bx {{ $kpi['icone'] }}"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ============================================================
             REPARTITION ANCIENNETE
        ============================================================= --}}
        <div class="card rh-card mb-4">
            <div class="card-header rh-card-header">
                <h6><i class="bx bx-line-chart me-2"></i>Répartition par ancienneté</h6>
            </div>
            <div class="card-body">
                @foreach ($tranchesAnciennete as $libelle => $valeur)
                    @php
                        $pourcentage = min(100, round(($valeur / $maxTranche) * 100));
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold text-dark fs-7">{{ $libelle }}</span>
                            <span class="text-muted fs-7">{{ $valeur }} agent(s)</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar rh-progress-bar" role="progressbar"
                                style="width: {{ $pourcentage }}%;"
                                aria-valuenow="{{ $pourcentage }}"
                                aria-valuemin="0"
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
                <h6><i class="bx bx-buildings me-2"></i>Répartition des agents par direction</h6>
            </div>
            <div class="card-body">
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3">
                    @foreach ($directions as $direction)
                        @php $nombreAgentsDirection = $agentsParDirection[$direction->id] ?? 0; @endphp
                        <div class="col">
                            <div class="card rh-kpi-card p-3 h-100">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <p class="mb-1 text-muted fs-7 fw-bold text-uppercase">{{ $direction->libelle }}</p>
                                        <h4 class="mb-0 fw-bold" style="color: var(--rh-primary);">
                                            {{ $nombreAgentsDirection }}
                                            <small class="text-muted fs-6 fw-normal">agent(s)</small>
                                        </h4>
                                    </div>
                                    <div class="ms-auto rh-kpi-icon"><i class="bx bxs-buildings"></i></div>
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
                <h6><i class="bx bx-file me-2"></i>Répartition par type de contrat</h6>
            </div>
            <div class="card-body">
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3">
                    @foreach ($repartitionContrats as $type => $nombre)
                        <div class="col">
                            <div class="card rh-kpi-card p-3 h-100">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <p class="mb-1 text-muted fs-7 fw-bold text-uppercase">{{ $type }}</p>
                                        <h4 class="mb-0 fw-bold" style="color: var(--rh-primary);">
                                            {{ $nombre }}
                                            <small class="text-muted fs-6 fw-normal">agent(s)</small>
                                        </h4>
                                    </div>
                                    <div class="ms-auto rh-kpi-icon"><i class="bx bx-file"></i></div>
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
                                        <h4 class="mb-0 fw-bold" style="color: var(--rh-accent-dark);">
                                            {{ $agentsSansContrat }}
                                            <small class="text-muted fs-6 fw-normal">agent(s)</small>
                                        </h4>
                                    </div>
                                    <div class="ms-auto rh-kpi-icon icon-accent"><i class="bx bx-x-circle"></i></div>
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
                <h6><i class="bx bx-filter-alt me-2"></i>Filtrer les agents</h6>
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
                                <option value="{{ $type }}">{{ $type }}</option>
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
                    <small class="text-muted fw-normal fs-7">Gestion des collaborateurs YAKO AFRICA</small>
                </div>

                <a href="{{ route('nouvel_agent') }}" class="btn rh-btn-add btn-sm px-3 radius-8">
                    <i class="bx bx-plus me-1"></i>Nouvel agent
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
                                <th hidden>Département</th>
                                <th hidden>Service</th>
                                <th>Poste</th>
                                <th>Téléphone</th>
                                <th>Email</th>
                                <th>Contrat</th>
                                <th>Statut</th>
                                <th class="text-center pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $photoCache = []; @endphp

                            @foreach ($agentsTransformes as $item)
                                @php
                                    $agent       = $item['agent'];
                                    $affectation = $item['affectation'];
                                    $contrat     = $item['contrat'];
                                    $contact     = $item['contact'];
                                    $matricule   = $agent->matricule;

                                    // ✅ Cache local (pas static)
                                    if (!array_key_exists($matricule, $photoCache)) {
                                        $photoPath = public_path("assets/images/agents/IMG_{$matricule}.JPG");
                                        $photoCache[$matricule] = [
                                            'existe' => file_exists($photoPath),
                                            'url'    => asset("assets/images/agents/IMG_{$matricule}.JPG"),
                                        ];
                                    }
                                    $photo = $photoCache[$matricule];

                                    $initiales = strtoupper(
                                        \Illuminate\Support\Str::substr($agent->nom ?? '', 0, 1) .
                                        \Illuminate\Support\Str::substr($agent->prenom ?? '', 0, 1)
                                    );
                                @endphp

                                <tr>
                                    <td class="ps-3 fw-semibold text-muted">{{ $loop->iteration }}</td>

                                    <td>
                                        <a href="{{ route('admins.agents.show', $agent->id) }}" class="text-decoration-none">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    @if ($photo['existe'])
                                                        <img src="{{ $photo['url'] }}"
                                                             alt="Photo de {{ $agent->nom }} {{ $agent->prenom }}"
                                                             class="rh-avatar-frame">
                                                    @else
                                                        <div class="rh-avatar-placeholder fw-bold d-flex align-items-center justify-content-center">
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
                                        <span class="fw-bold" style="color: var(--rh-primary);">
                                            {{ $agent->matricule ?? '-' }}
                                        </span>
                                    </td>
                                    <td>{{ $affectation?->direction?->libelle ?? '-' }}</td>
                                    <td hidden>{{ $affectation?->departement?->libelle ?? '-' }}</td>
                                    <td hidden>{{ $affectation?->service?->libelle ?? '-' }}</td>
                                    <td>{{ $item['poste'] ?? '-' }}</td>
                                    <td>{{ $contact?->telephone_pro ?? '-' }}</td>
                                    <td>{{ $contact?->email_pro ?? '-' }}</td>

                                    <td>
                                        @if ($contrat)
                                            <span class="badge rh-badge-primary">{{ $item['type_contrat'] }}</span>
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
                                                <i class="bx bx-show" style="color: var(--rh-primary);"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#agentModal{{ $agent->id }}"
                                                    title="Modifier">
                                                <i class="bx bx-edit" style="color: var(--rh-accent-dark);"></i>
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
         MODALES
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
        document.addEventListener('DOMContentLoaded', function () {
            const table = $('#example2').DataTable({
                lengthChange: true,
                pageLength: 25,
                order: [[1, 'asc']],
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

            const filterMap = {
                '#filterDirection':   3,
                '#filterDepartement': 4,
                '#filterService':     5,
                '#filterContrat':     9,
                '#filterStatut':      10,
            };

            Object.entries(filterMap).forEach(([selector, colIndex]) => {
                $(selector).on('change', function () {
                    table.column(colIndex).search(this.value).draw();
                });
            });
        });
    </script>
@endpush
