@extends('layouts.main')

@section('content')
@php use Carbon\Carbon; @endphp

{{-- ============================================================
     STYLES RH
============================================================= --}}
<style>
    :root {
        --rh-primary: #033f1f;
        --rh-primary-dark: #022b15;
        --rh-accent: #F9B233;
        --rh-accent-dark: #d99317;
        --rh-border: #e5e9ef;
        --rh-bg-soft: #f8fafc;
        --rh-muted: #6b7280;
    }

    .rh-page-title { color: var(--rh-primary); font-weight: 700; letter-spacing: .02em; }

    /* Cartes */
    .rh-card {
        background: #fff;
        border: 1px solid var(--rh-border);
        border-radius: 12px;
        box-shadow: 0 1px 2px rgba(0,0,0,.03);
    }
    .dataTables_length select { min-width: 4.75rem; padding-right: 1.9rem !important; }

    /* Hors .card, Bootstrap ne donne pas de marge intérieure à .card-body */
    .rh-card > .card-body { padding: 1rem 1.25rem; }

    .rh-card-header {
        background: var(--rh-bg-soft);
        border-bottom: 1px solid var(--rh-border);
        padding: .75rem 1.1rem;
        border-radius: 12px 12px 0 0;
    }
    .rh-card-header h6 {
        margin: 0; color: var(--rh-primary);
        font-weight: 700; font-size: .8rem;
        text-transform: uppercase; letter-spacing: .05em;
        display: flex; align-items: center; gap: .4rem;
    }
    .rh-card-header h6 i { color: var(--rh-accent); font-size: 1.05rem; }

    /* KPI */
    .rh-kpi {
        display: flex; align-items: center; justify-content: space-between;
        padding: .9rem 1rem; border-radius: 12px;
        border: 1px solid var(--rh-border); background: #fff;
        transition: transform .15s ease, box-shadow .15s ease;
        height: 100%;
    }
    .rh-kpi:hover {box-shadow: 0 1px 3px rgba(16, 24, 40, .08); }
    .rh-kpi-label { font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; color: var(--rh-muted); font-weight: 600; }
    .rh-kpi-value { font-size: 1.55rem; font-weight: 700; line-height: 1.1; color: var(--rh-primary); }
    .rh-kpi-sub   { font-size: .72rem; color: var(--rh-muted); }
    .rh-kpi-icon {
        width: 42px; height: 42px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        background: rgba(3,63,31,.06); color: var(--rh-primary);
        font-size: 1.2rem; flex-shrink: 0;
    }
    .rh-kpi-icon.accent { background: rgba(249,178,51,.18); color: var(--rh-accent-dark); }
    .rh-kpi-icon.success { background: rgba(25,135,84,.10); color: #198754; }

    /* Bouton principal */
    .rh-btn-add {
        background: var(--rh-primary); color: #fff;
        border: 1px solid var(--rh-primary);
        font-weight: 600; border-radius: 8px;
        transition: all .15s;
    }
    .rh-btn-add:hover { background: var(--rh-primary-dark); border-color: var(--rh-primary-dark); color: #fff; }

    /* Tableau */
    .rh-table thead th {
        background: #f0f7f3; color: var(--rh-primary);
        font-size: .72rem; text-transform: uppercase;
        letter-spacing: .04em; font-weight: 700;
        border-bottom: 2px solid #cbd5e1 !important;
        white-space: nowrap; padding: .7rem .75rem;
    }
    .rh-table tbody td { vertical-align: middle; padding: .55rem .75rem; }
    .rh-table tbody tr:hover { background: #f9fbfa; }

    /* Avatar */
    .rh-avatar, .rh-avatar-ph {
        width: 40px; height: 40px; border-radius: 50%;
        border: 2px solid var(--rh-accent);
        flex-shrink: 0;
    }
    .rh-avatar { object-fit: cover; }
    .rh-avatar-ph {
        background: rgba(249,178,51,.15); color: var(--rh-primary);
        font-weight: 700; font-size: .85rem;
        display: flex; align-items: center; justify-content: center;
    }

    /* Badges */
    .rh-badge { font-size: .7rem; font-weight: 600; padding: .3rem .55rem; border-radius: 6px; }
    .rh-badge-primary  { background: var(--rh-primary); color: #fff; }
    .rh-badge-accent   { background: var(--rh-accent); color: var(--rh-primary); }
    .rh-badge-success  { background: rgba(25,135,84,.12); color: #198754; }
    .rh-badge-muted    { background: #eef1f5; color: #6b7280; }

    /* Barre de progression */
    .rh-progress { height: 7px; border-radius: 5px; background: #edf1f5; }
    .rh-progress .progress-bar { background: var(--rh-primary); border-radius: 5px; }

    /* Filtres */
    .rh-filter-label { font-size: .7rem; font-weight: 600; color: var(--rh-muted); text-transform: uppercase; letter-spacing: .04em; margin-bottom: .25rem; display: block; }
    .rh-filter-select { font-size: .82rem; }

    /* DataTables */
    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid var(--rh-border); border-radius: 6px;
        padding: .3rem .55rem; font-size: .82rem;
    }
    .dataTables_wrapper .dataTables_filter input:focus { outline: 2px solid rgba(3,63,31,.15); }
</style>

<div class="page-content">

    {{-- ============================================================
         BREADCRUMB + TITRE + ACTION
    ============================================================= --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <nav aria-label="breadcrumb" class="mb-1">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}" style="color: var(--rh-primary);"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item text-muted">Administration RH</li>
                    <li class="breadcrumb-item active text-dark">Agents</li>
                </ol>
            </nav>
            <h4 class="rh-page-title mb-0">Gestion des agents</h4>
        </div>
        <a href="{{ route('nouvel_agent') }}" class="btn rh-btn-add btn-sm px-3">
            <i class="bx bx-plus me-1"></i>Nouvel agent
        </a>
    </div>

    {{-- ============================================================
         KPI PRINCIPAUX (4 cartes)
    ============================================================= --}}
    @php
        // Fallback minimal — le contrôleur doit normalement fournir ces variables
        $totalAgents     = $totalAgents    ?? $mesAGENTS->count();
        $agentsActifs    = $agentsActifs   ?? $mesAGENTS->filter(fn ($a) => \App\Http\Controllers\AgentController::estActif($a))->count();
        $agentsInactifs  = $agentsInactifs ?? ($totalAgents - $agentsActifs);
        $nombreDirections= $nombreDirections ?? 0;
    @endphp

    <div class="row g-3 mb-4">
        @foreach ([
            ['label'=>'Total agents',   'value'=>$totalAgents,     'sub'=>'Collaborateurs',        'icon'=>'bxs-group',       'tone'=>''],
            ['label'=>'Agents actifs',  'value'=>$agentsActifs,    'sub'=>'En activité',           'icon'=>'bxs-user-check',  'tone'=>'success'],
            ['label'=>'Autres statuts', 'value'=>$agentsInactifs,  'sub'=>'Inactifs, non renseignés, sortis…', 'icon'=>'bxs-user-x', 'tone'=>'accent'],
            ['label'=>'Directions',     'value'=>$nombreDirections,'sub'=>'Représentées',          'icon'=>'bxs-buildings',   'tone'=>''],
        ] as $kpi)
            <div class="col-6 col-xl-3">
                <div class="rh-kpi">
                    <div>
                        <div class="rh-kpi-label">{{ $kpi['label'] }}</div>
                        <div class="rh-kpi-value">{{ $kpi['value'] }}</div>
                        <div class="rh-kpi-sub">{{ $kpi['sub'] }}</div>
                    </div>
                    <div class="rh-kpi-icon {{ $kpi['tone'] }}">
                        <i class="bx {{ $kpi['icon'] }}"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ============================================================
         RÉPARTITIONS (contrat + ancienneté)
    ============================================================= --}}
    <div class="row g-3 mb-4">
        {{-- Contrats --}}
        <div class="col-lg-6">
            <div class="rh-card h-100">
                <div class="rh-card-header">
                    <h6><i class="bx bx-file"></i>Types de contrat</h6>
                </div>
                <div class="card-body py-3">
                    @forelse (($repartitionContrats ?? collect()) as $type => $nb)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-dark" style="font-size:.85rem;">{{ $type }}</span>
                            <span class="rh-badge rh-badge-primary">{{ $nb }}</span>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Aucun contrat enregistré.</p>
                    @endforelse

                    @if (($agentsSansContrat ?? 0) > 0)
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-warning small fw-semibold"><i class="bx bx-error-circle me-1"></i>Sans contrat</span>
                            <span class="rh-badge rh-badge-accent">{{ $agentsSansContrat }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Ancienneté --}}
        <div class="col-lg-6">
            <div class="rh-card h-100">
                <div class="rh-card-header">
                    <h6><i class="bx bx-line-chart"></i>Répartition par ancienneté</h6>
                </div>
                <div class="card-body py-3">
                    @php
                        $tranches = $tranchesAnciennete ?? [];
                        $max = $maxTranche ?? (count($tranches) ? max($tranches) : 1);
                    @endphp
                    @if (($agentsSansDateEmbauche ?? 0) > 0)
                        <div class="small text-muted mb-2">
                            <i class="bx bx-info-circle"></i>
                            Calculée depuis le premier contrat · {{ $agentsSansDateEmbauche }} agent(s) sans contrat ni date d'embauche non comptés.
                        </div>
                    @endif
                    @forelse ($tranches as $label => $val)
                        @php $pct = $max > 0 ? min(100, round($val/$max*100)) : 0; @endphp
                        <div class="mb-2">
                            <div class="d-flex justify-content-between mb-1" style="font-size:.78rem;">
                                <span class="fw-semibold text-dark">{{ $label }}</span>
                                <span class="text-muted">{{ $val }} agent(s)</span>
                            </div>
                            <div class="progress rh-progress">
                                <div class="progress-bar" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Aucune donnée d'ancienneté.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         TABLEAU + FILTRES
    ============================================================= --}}
    <div class="rh-card">
        <div class="rh-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h6 class="mb-0">
                <i class="bx bx-list-ul"></i>
                Liste des agents
                <span class="rh-badge rh-badge-accent ms-2">{{ $totalAgents }}</span>
            </h6>
        </div>

        <div class="card-body pt-3 pb-0">
            {{-- Filtres compacts --}}
            <div class="row g-2 mb-3">
                <div class="col-md-6 col-lg-2">
                    <label class="rh-filter-label">Direction</label>
                    <select id="filterDirection" class="form-select form-select-sm rh-filter-select">
                        <option value="">Toutes</option>
                        @foreach (($directions ?? collect()) as $d)
                            <option value="{{ strtoupper($d->libelle) }}">{{ strtoupper($d->libelle) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-lg-2">
                    <label class="rh-filter-label">Département</label>
                    <select id="filterDepartement" class="form-select form-select-sm rh-filter-select">
                        <option value="">Tous</option>
                        @foreach (($departements ?? collect()) as $d)
                            <option value="{{ strtoupper($d->libelle) }}">{{ strtoupper($d->libelle) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-lg-2">
                    <label class="rh-filter-label">Service</label>
                    <select id="filterService" class="form-select form-select-sm rh-filter-select">
                        <option value="">Tous</option>
                        @foreach (($services ?? collect()) as $s)
                            <option value="{{ strtoupper($s->libelle) }}">{{ strtoupper($s->libelle) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-lg-2">
                    <label class="rh-filter-label">Contrat</label>
                    <select id="filterContrat" class="form-select form-select-sm rh-filter-select">
                        <option value="">Tous</option>
                        @foreach (($repartitionContrats ?? collect()) as $type => $nb)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-lg-2">
                    <label class="rh-filter-label">Statut</label>
                    <select id="filterStatut" class="form-select form-select-sm rh-filter-select">
                        <option value="">Tous</option>
                        @foreach (($repartitionStatuts ?? collect(['Actif' => 0, 'Inactif' => 0])) as $libelleStatut => $nb)
                            <option value="{{ $libelleStatut }}">{{ $libelleStatut }}@if ($nb) ({{ $nb }})@endif</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-lg-2 d-flex align-items-end">
                    <button type="button" id="resetFilters" class="btn btn-sm btn-outline-secondary w-100">
                        <i class="bx bx-reset me-1"></i>Réinitialiser
                    </button>
                </div>
            </div>

            {{-- Tableau --}}
            <div class="table-responsive">
                <table id="agentsTable" class="table rh-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3" style="width:40px;">#</th>
                            <th>Agent</th>
                            <th>Matricule</th>
                            <th>Direction</th>
                            <th>Département</th>
                            <th>Service</th>
                            <th>Poste</th>
                            <th>Contrat</th>
                            <th>Statut</th>
                            <th class="text-center pe-3" style="width:90px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $photoCache = []; @endphp

                        @foreach ($mesAGENTS as $agent)
                            @php
                                $affectation = $agent->affectations->first();
                                $contrat     = $agent->contrats->first(fn ($c) => strtolower((string) $c->statut) === 'actif');
                                $contact     = $agent->contacts;

                                // Photo
                                $matricule = $agent->matricule;
                                $photoOk   = false;
                                $photoUrl  = '';
                                if ($matricule) {
                                    if (!isset($photoCache[$matricule])) {
                                        $path = public_path("assets/images/agents/IMG_{$matricule}.JPG");
                                        $photoCache[$matricule] = [
                                            'ok'  => file_exists($path),
                                            'url' => asset("assets/images/agents/IMG_{$matricule}.JPG"),
                                        ];
                                    }
                                    $photoOk  = $photoCache[$matricule]['ok'];
                                    $photoUrl = $photoCache[$matricule]['url'];
                                }

                                $initiales = strtoupper(
                                    \Illuminate\Support\Str::substr($agent->nom ?? '', 0, 1) .
                                    \Illuminate\Support\Str::substr($agent->prenom ?? '', 0, 1)
                                );

                                $typeContrat = $contrat
                                    ? \App\Http\Controllers\AgentController::libelleTypeContrat($contrat->type_contrat)
                                    : '—';
                            @endphp

                            <tr>
                                <td class="ps-3 text-muted fw-semibold" style="font-size:.78rem;">{{ $loop->iteration }}</td>

                                <td>
                                    <a href="{{ route('admins.agents.show', $agent->id) }}" class="text-decoration-none">
                                        <div class="d-flex align-items-center gap-2">
                                            @if ($photoOk)
                                                <img src="{{ $photoUrl }}" alt="{{ $agent->nom }} {{ $agent->prenom }}" class="rh-avatar">
                                            @else
                                                <div class="rh-avatar-ph">{{ $initiales ?: '?' }}</div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold text-dark" style="font-size:.85rem;">
                                                    {{ $agent->nom }} {{ $agent->prenom }}
                                                </div>
                                                <div class="text-muted" style="font-size:.72rem;">
                                                    {{ $contact?->email_pro ?? '—' }}
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </td>

                                <td class="fw-semibold" style="color: var(--rh-primary); font-size:.82rem;">
                                    {{ $agent->matricule ?? '—' }}
                                </td>

                                <td style="font-size:.82rem;">{{ $affectation?->direction?->libelle ?? '—' }}</td>
                                <td style="font-size:.82rem;">{{ $affectation?->departement?->libelle ?? '—' }}</td>
                                <td style="font-size:.82rem;">{{ $affectation?->service?->libelle ?? '—' }}</td>
                                <td style="font-size:.82rem;">{{ $affectation?->poste?->libelle ?? '—' }}</td>

                                <td>
                                    @if ($contrat)
                                        <span class="rh-badge rh-badge-primary">{{ $typeContrat }}</span>
                                    @else
                                        <span class="text-muted" style="font-size:.75rem;">Aucun</span>
                                    @endif
                                </td>

                                <td>
                                    @if (\App\Http\Controllers\AgentController::estActif($agent))
                                        <span class="rh-badge rh-badge-success">Actif</span>
                                    @else
                                        <span class="rh-badge rh-badge-muted">{{ \App\Http\Controllers\AgentController::libelleStatut($agent) }}</span>
                                    @endif
                                </td>

                                <td class="text-center pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admins.agents.show', $agent->id) }}"
                                           class="btn btn-outline-secondary" title="Voir la fiche">
                                            <i class="bx bx-show" style="color: var(--rh-primary);"></i>
                                        </a>
                                        <button type="button"
                                                class="btn btn-outline-secondary"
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
     MODALES (inchangées)
============================================================= --}}
@include('modale._modal_creation_agent_admin_form', ['agent' => null, 'modalId' => 'agentModalCreate'])

@foreach ($mesAGENTS as $agent)
    @include('modale._modal_modifier_agent_admin_form', [
        'agent'   => $agent,
        'modalId' => 'agentModal' . $agent->id,
    ])
@endforeach

@endsection

{{-- ============================================================
     SCRIPTS
============================================================= --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = $('#agentsTable').DataTable({
        responsive: false,
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        order: [[1, 'asc']],
        columnDefs: [
            { targets: [0, 9], orderable: false, searchable: false }, // # et Actions
        ],
        language: {
            search: '',
            searchPlaceholder: 'Rechercher un agent…',
            lengthMenu: 'Afficher _MENU_ lignes',
            zeroRecords: 'Aucun agent trouvé',
            info: '_START_–_END_ sur _TOTAL_ agents',
            infoEmpty: 'Aucun agent',
            infoFiltered: '(filtré sur _MAX_)',
            paginate: { first: '«', last: '»', next: '›', previous: '‹' }
        }
    });

    // Filtres colonnes
    const filterMap = {
        '#filterDirection':   3,
        '#filterDepartement': 4,
        '#filterService':     5,
        '#filterContrat':     7,
        '#filterStatut':      8,
    };

    Object.entries(filterMap).forEach(([sel, col]) => {
        $(sel).on('change', function () {
            // Recherche exacte : « Actif » ne doit pas trouver « Inactif »
            const valeur = this.value ? '^\\s*' + $.fn.dataTable.util.escapeRegex(this.value) + '\\s*$' : '';
            table.column(col).search(valeur, true, false).draw();
        });
    });

    // Reset
    $('#resetFilters').on('click', function () {
        Object.keys(filterMap).forEach(sel => $(sel).val(''));
        table.search('').columns().search('').draw();
    });
});
</script>
@endpush
