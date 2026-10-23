@extends('layouts.main')

@section('title', 'Gestion des demandes RH')

{{-- @push('styles') --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
    /* ============================================================
           VARIABLES
        ============================================================ */
    :root {
        --yako-green: #033f1f;
        --yako-green-dark: #012411;
        --yako-green-light: #e8f2ec;
        --yako-gold: #F9B233;
        --yako-gold-dark: #c98a0a;
        --yako-red: #dc3545;
        --yako-blue: #0d6efd;
        --yako-bg: #f5f7f6;
        --yako-border: #e4e9e6;
        --text-dark: #26332c;
        --text-muted: #748078;
    }

    body {
        background: var(--yako-bg);
    }

    /* ============================================================
           HEADER
        ============================================================ */
    .rh-page-header {
        background: linear-gradient(135deg, var(--yako-green), var(--yako-green-dark));
        border-radius: 18px;
        padding: 25px 30px;
        color: #fff;
        margin-bottom: 25px;
        box-shadow: 0 8px 25px rgba(3, 63, 31, .15);
    }

    .rh-page-header h2 {
        margin: 0;
        font-weight: 700;
    }

    .rh-page-header p {
        margin: 5px 0 0;
        opacity: .8;
    }

    .header-icon {
        width: 55px;
        height: 55px;
        border-radius: 15px;
        background: rgba(255, 255, 255, .12);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    /* ============================================================
           KPI SIMPLIFIÉS & COLORÉS
        ============================================================ */
    .kpi-simple {
        border-radius: 12px;
        padding: 16px 18px;
        height: 100%;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: transform .2s ease, box-shadow .2s ease;
        position: relative;
        overflow: hidden;
        border: none;
        color: #fff;
        cursor: pointer;
        text-align: left;
        width: 100%;
        font-family: inherit;
    }

    .kpi-simple:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
    }

    .kpi-simple.kpi-total {
        background: linear-gradient(135deg, #033f1f 0%, #012411 100%);
        color: #fff;
    }

    .kpi-simple.kpi-soumises {
        background: linear-gradient(135deg, #F9B233 0%, #c98a0a 100%);
        color: #033f1f;
    }

    .kpi-simple.kpi-pending {
        background: linear-gradient(135deg, #F9B233 0%, #e09d20 100%);
        color: #033f1f;
    }

    .kpi-simple.kpi-progress {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        color: #fff;
    }

    .kpi-simple.kpi-success {
        background: linear-gradient(135deg, #198754 0%, #146c43 100%);
        color: #fff;
    }

    .kpi-simple.kpi-danger {
        background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%);
        color: #fff;
    }

    .kpi-simple:hover {
        color: inherit;
    }

    .kpi-simple.kpi-total:hover {
        color: #fff;
    }

    .kpi-simple.kpi-soumises:hover {
        color: #033f1f;
    }

    .kpi-simple.kpi-pending:hover {
        color: #033f1f;
    }

    .kpi-simple.kpi-progress:hover {
        color: #fff;
    }

    .kpi-simple.kpi-success:hover {
        color: #fff;
    }

    .kpi-simple.kpi-danger:hover {
        color: #fff;
    }

    .kpi-simple .kpi-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 6px;
        opacity: .9;
    }

    .kpi-simple .kpi-value {
        font-size: 28px;
        font-weight: 800;
        line-height: 1;
    }

    .kpi-simple .kpi-arrow {
        font-size: 20px;
        opacity: .65;
        transition: opacity .2s ease, transform .2s ease;
        color: inherit;
    }

    .kpi-simple:hover .kpi-arrow {
        opacity: 1;
        transform: translateX(4px);
    }

    /* ============================================================
           CARTES
        ============================================================ */
    .rh-card {
        background: #fff;
        border: 1px solid var(--yako-border);
        border-radius: 17px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
        margin-bottom: 25px;
    }

    .rh-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid var(--yako-border);
    }

    .rh-card-header h5 {
        margin: 0;
        color: var(--yako-green);
        font-weight: 700;
    }

    .rh-card-body {
        padding: 22px;
    }

    /* ============================================================
           FILTRES — Bouton toggle
        ============================================================ */
    .filter-toggle-btn {
        background: var(--yako-green);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 8px 16px;
        font-weight: 600;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all .2s ease;
        position: relative;
    }

    .filter-toggle-btn:hover {
        background: var(--yako-green-dark);
        color: #fff;
    }

    .filter-toggle-btn .filter-count {
        background: var(--yako-gold);
        color: var(--yako-green);
        font-size: 10px;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 999px;
        margin-left: 4px;
    }

    /* ============================================================
           FORMULAIRES
        ============================================================ */
    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .form-control,
    .form-select {
        border: 1px solid var(--yako-border);
        border-radius: 10px;
        min-height: 42px;
        font-size: 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--yako-green);
        box-shadow: 0 0 0 .2rem rgba(3, 63, 31, .08);
    }

    /* ============================================================
           BOUTONS
        ============================================================ */
    .btn-yako {
        background: var(--yako-green);
        color: #fff;
        border: none;
        border-radius: 10px;
        min-height: 42px;
        font-weight: 600;
    }

    .btn-yako:hover {
        background: var(--yako-green-dark);
        color: #fff;
    }

    .btn-reset {
        border: 1px solid var(--yako-border);
        background: #fff;
        color: var(--text-dark);
        border-radius: 10px;
        min-height: 42px;
        font-weight: 600;
    }

    .btn-reset:hover {
        background: var(--yako-bg);
    }

    /* ============================================================
           TABLEAU
        ============================================================ */
    .table-rh {
        margin-bottom: 0 !important;
    }

    .table-rh thead th {
        background: #f7f9f8;
        color: var(--yako-green);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .3px;
        font-weight: 700;
        border-bottom: 1px solid var(--yako-border);
        white-space: nowrap;
        padding: 14px 12px;
    }

    .table-rh tbody td {
        vertical-align: middle;
        padding: 13px 12px;
        border-color: #edf0ee;
        font-size: 13px;
    }

    .table-rh tbody tr:hover {
        background: #fafcfb;
    }

    .reference {
        color: var(--yako-green);
        font-weight: 700;
    }

    .agent-name {
        font-weight: 600;
        color: var(--text-dark);
    }

    .objet {
        max-width: 250px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ============================================================
           BADGES STATUT / SLA
        ============================================================ */
    .status-badge,
    .sla-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-soumise {
        background: #eef2ff;
        color: #4338ca;
    }

    .status-traiter {
        background: rgba(249, 178, 51, .15);
        color: #9a6800;
    }

    .status-cours {
        background: rgba(13, 110, 253, .10);
        color: #0d6efd;
    }

    .status-infos {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .status-validee,
    .status-cloturee {
        background: rgba(25, 135, 84, .10);
        color: #198754;
    }

    .status-rejetee {
        background: rgba(220, 53, 69, .10);
        color: #dc3545;
    }

    .sla-ok {
        background: rgba(25, 135, 84, .10);
        color: #198754;
    }

    .sla-warning {
        background: rgba(249, 178, 51, .15);
        color: #9a6800;
    }

    .sla-danger {
        background: rgba(220, 53, 69, .10);
        color: #dc3545;
    }

    /* ============================================================
           BOUTON ACTION
        ============================================================ */
    .action-btn {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--yako-border);
        background: #fff;
        color: var(--yako-green);
        text-decoration: none;
        transition: .2s;
    }

    .action-btn:hover {
        background: var(--yako-green);
        color: #fff;
        border-color: var(--yako-green);
    }

    /* ============================================================
           GRAPHIQUES
        ============================================================ */
    .chart-container {
        position: relative;
        height: 290px;
    }

    /* ============================================================
           DATATABLES
        ============================================================ */
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid var(--yako-border);
        border-radius: 8px;
        min-height: 36px;
    }

    .dataTables_wrapper .dataTables_filter input {
        margin-left: 7px;
    }

    .dataTables_wrapper .dataTables_info {
        font-size: 13px;
        color: var(--text-muted);
    }

    .dataTables_wrapper .pagination .page-link {
        border-radius: 8px;
        margin: 0 2px;
        border: 1px solid var(--yako-border);
        color: var(--yako-green);
    }

    .dataTables_wrapper .pagination .page-item.active .page-link {
        background: var(--yako-green);
        border-color: var(--yako-green);
        color: #fff;
    }

    .dt-buttons .btn {
        border-radius: 8px !important;
        margin-right: 4px;
    }

    /* ============================================================
           RESPONSIVE
        ============================================================ */
    @media (max-width: 768px) {
        .rh-page-header {
            padding: 20px;
        }

        .rh-card-body {
            padding: 15px;
        }

        .kpi-simple .kpi-value {
            font-size: 22px;
        }

        .chart-container {
            height: 240px;
        }
    }
</style>
{{-- @endpush --}}

@section('content')
    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="rh-page-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-icon"><i class="bi bi-people-fill text-white"></i></div>
                    <div>
                        <h2 class="text-white">Gestion des demandes RH</h2>
                        <p>Suivi, traitement et pilotage des demandes des collaborateurs</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ================================================================
            STATISTIQUES
        ============================================================== --}}
        <div class="row g-3 mb-4">
            <div class="col-xl col-lg-4 col-md-6">
                <button type="button" class="kpi-simple kpi-total w-100" data-filter-key="" data-filter-value="">
                    <div class="text-start">
                        <div class="kpi-label">Total des demandes</div>
                        <div class="kpi-value">{{ $statistiques['total'] ?? 0 }}</div>
                    </div>
                    <i class="bi bi-arrow-right kpi-arrow"></i>
                </button>
            </div>

            <div class="col-xl col-lg-4 col-md-6">
                <button type="button" class="kpi-simple kpi-soumises w-100" data-filter-key="statut"
                    data-filter-value="soumise">
                    <div class="text-start">
                        <div class="kpi-label">Soumises</div>
                        <div class="kpi-value">{{ $statistiques['soumises'] ?? 0 }}</div>
                    </div>
                    <i class="bi bi-arrow-right kpi-arrow"></i>
                </button>
            </div>

            <div class="col-xl col-lg-4 col-md-6">
                <button type="button" class="kpi-simple kpi-pending w-100" data-filter-key="statut"
                    data-filter-value="a_traiter">
                    <div class="text-start">
                        <div class="kpi-label">À traiter</div>
                        <div class="kpi-value">{{ $statistiques['a_traiter'] ?? 0 }}</div>
                    </div>
                    <i class="bi bi-arrow-right kpi-arrow"></i>
                </button>
            </div>

            <div class="col-xl col-lg-4 col-md-6">
                <button type="button" class="kpi-simple kpi-progress w-100" data-filter-key="statut"
                    data-filter-value="en_cours">
                    <div class="text-start">
                        <div class="kpi-label">En cours</div>
                        <div class="kpi-value">{{ $statistiques['en_cours'] ?? 0 }}</div>
                    </div>
                    <i class="bi bi-arrow-right kpi-arrow"></i>
                </button>
            </div>

            <div class="col-xl col-lg-4 col-md-6">
                <button type="button" class="kpi-simple kpi-success w-100" data-filter-key="statut"
                    data-filter-value="validee">
                    <div class="text-start">
                        <div class="kpi-label">Terminées</div>
                        <div class="kpi-value">{{ $statistiques['terminees'] ?? 0 }}</div>
                    </div>
                    <i class="bi bi-arrow-right kpi-arrow"></i>
                </button>
            </div>

            <div class="col-xl col-lg-4 col-md-6">
                <button type="button" class="kpi-simple kpi-danger w-100" data-filter-key="sla"
                    data-filter-value="hors_delai">
                    <div class="text-start">
                        <div class="kpi-label">Hors délai</div>
                        <div class="kpi-value">{{ $statistiques['non_traitees_hors_delai'] ?? 0 }}</div>
                    </div>
                    <i class="bi bi-arrow-right kpi-arrow"></i>
                </button>
            </div>
        </div>

        {{-- ================================================================
        BOUTON FILTRES + FILTRES MASQUÉS
    ================================================================ --}}
        <div class="rh-card">
            <div class="rh-card-header">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="mb-0">
                        <i class="bi bi-sliders"></i> Filtres de recherche
                    </h5>
                    <button type="button" class="filter-toggle-btn" id="toggleFilters" data-bs-toggle="collapse"
                        data-bs-target="#filtersBody" aria-expanded="false" aria-controls="filtersBody">
                        <i class="bi bi-funnel"></i>
                        <span id="toggleFiltersText">Afficher les filtres</span>
                        <span class="filter-count d-none" id="filterCountBadge">0</span>
                    </button>
                </div>
            </div>

            <div class="collapse" id="filtersBody">
                <div class="rh-card-body">
                    <form id="filterForm">
                        <div class="row g-3">

                            <div class="col-lg-4 col-md-6">
                                <label class="form-label">Agent</label>
                                <select name="agent_id" id="filter_agent" class="form-select">
                                    <option value="">Tous les agents</option>
                                    @foreach ($agents ?? [] as $agent)
                                        <option value="{{ $agent->id }}">
                                            {{ $agent->nom ?? '' }} {{ $agent->prenom ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <label class="form-label">Type de demande</label>
                                <select name="type" id="filter_type" class="form-select">
                                    <option value="">Tous les types</option>
                                    @foreach ($types ?? [] as $type)
                                        <option value="{{ $type->id }}">{{ $type->libelle }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <label class="form-label">Statut</label>
                                <select name="statut" id="filter_statut" class="form-select">
                                    <option value="">Tous les statuts</option>
                                    <option value="soumise">Soumise</option>
                                    <option value="a_traiter">À traiter</option>
                                    <option value="en_cours">En cours</option>
                                    <option value="infos_demandees">Infos demandées</option>
                                    <option value="validee">Validée</option>
                                    <option value="cloturee">Clôturée</option>
                                    <option value="rejetee">Rejetée</option>
                                </select>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <label class="form-label">SLA</label>
                                <select name="sla" id="filter_sla" class="form-select">
                                    <option value="">Tous</option>
                                    <option value="dans_les_delais">Dans les délais</option>
                                    <option value="aujourd_hui">Échéance aujourd'hui</option>
                                    <option value="hors_delai">Hors délai</option>
                                </select>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <label class="form-label">Date début</label>
                                <input type="date" name="date_debut" id="filter_date_debut" class="form-control">
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <label class="form-label">Date fin</label>
                                <input type="date" name="date_fin" id="filter_date_fin" class="form-control">
                            </div>

                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-reset" id="resetFilters">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Réinitialiser
                                    </button>
                                    <button type="button" class="btn btn-yako" id="applyFilters">
                                        <i class="bi bi-search me-1"></i> Rechercher
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ================================================================
        GRAPHIQUES
    ================================================================ --}}
        <div class="row g-3 mb-4" hidden>
            <div class="col-lg-5">
                <div class="rh-card h-100 mb-0">
                    <div class="rh-card-header">
                        <h5><i class="bi bi-pie-chart me-2"></i> Répartition par statut</h5>
                    </div>
                    <div class="rh-card-body">
                        <div class="chart-container"><canvas id="statutChart"></canvas></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="rh-card h-100 mb-0">
                    <div class="rh-card-header">
                        <h5><i class="bi bi-bar-chart me-2"></i> Demandes par type</h5>
                    </div>
                    <div class="rh-card-body">
                        <div class="chart-container"><canvas id="typeChart"></canvas></div>
                    </div>
                </div>
            </div>
        </div>


        <div class="rh-card">
            <div class="rh-card-header">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5><i class="bi bi-list-ul me-2"></i> Liste des demandes administratives</h5>
                    <span class="badge rounded-pill" style="background:var(--yako-green-light);color:var(--yako-green);">
                        {{ $statistiques['total'] ?? 0 }} demande(s)
                    </span>
                </div>
            </div>
            <div class="rh-card-body">
                <div class="table-responsive">
                    <table id="demandesRhTable" class="table table-rh table-hover align-middle nowrap"
                        style="width:100%">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Agent</th>
                                <th>Type</th>
                                <th>Objet</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>SLA</th>
                                <th>Échéance</th>
                                <th>État SLA</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

{{-- @push('scripts') --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    $(document).ready(function() {

        const apiUrl = "{{ route('admin.demandes-rh.data') }}";

        const table = $('#demandesRhTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            order: [
                [4, 'desc']
            ],

            ajax: {
                url: apiUrl,
                type: "GET",
                data: function(d) {
                    d.agent_id = $('#filter_agent').val();
                    d.type = $('#filter_type').val();
                    d.statut = $('#filter_statut').val();
                    d.sla = $('#filter_sla').val();
                    d.date_debut = $('#filter_date_debut').val();
                    d.date_fin = $('#filter_date_fin').val();
                }
            },

            columns: [{
                    data: 'reference',
                    name: 'reference',
                    render: function(data) {
                        return `<span class="reference">${data ?? '-'}</span>`;
                    }
                },
                {
                    data: 'agent',
                    name: 'agent'
                },
                {
                    data: 'type_demande',
                    name: 'type_demande',
                    render: function(data) {
                        return data?.libelle ?? '-';
                    }
                },
                {
                    data: 'objet',
                    name: 'objet',
                    render: function(data) {
                        if (!data) return '-';
                        const safe = $('<div>').text(data).html();
                        return `<div class="objet" title="${safe}">${safe}</div>`;
                    }
                },
                {
                    data: 'date_demande',
                    name: 'date_demande'
                },
                {
                    data: 'statut',
                    name: 'statut',
                    orderable: false
                },
                {
                    data: 'sla',
                    name: 'sla',
                    orderable: false,
                    render: function(data) {
                        if (data === null || data === undefined || data === '') return '-';
                        return `<span>${data} jour(s)</span>`;
                    }
                },
                {
                    data: 'deadline',
                    name: 'deadline',
                    orderable: false,
                    render: function(data) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'sla_statut',
                    name: 'sla_statut',
                    orderable: false,
                    render: function(data) {
                        if (!data) return '-';
                        let classe = 'sla-ok';
                        let libelle = 'Dans les délais';
                        let icon = 'bi-check-circle';
                        if (data === 'en_retard') {
                            classe = 'sla-danger';
                            libelle = 'En retard';
                            icon = 'bi-exclamation-circle';
                        } else if (data === 'aujourd_hui') {
                            classe = 'sla-warning';
                            libelle = "Aujourd'hui";
                            icon = 'bi-clock';
                        }
                        return `<span class="sla-badge ${classe}"><i class="bi ${icon}"></i> ${libelle}</span>`;
                    }
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                }
            ],

            language: {
                processing: "Chargement...",
                search: "Recherche :",
                lengthMenu: "Afficher _MENU_ éléments",
                info: "Affichage de _START_ à _END_ sur _TOTAL_ demandes",
                infoEmpty: "Aucune demande",
                infoFiltered: "(filtré de _MAX_ demandes)",
                zeroRecords: "Aucune demande trouvée",
                emptyTable: "Aucune demande disponible",
                paginate: {
                    first: "Premier",
                    previous: "Précédent",
                    next: "Suivant",
                    last: "Dernier"
                }
            },

            dom: '<"row mb-3"<"col-md-6"B><"col-md-6"f>>rt<"row mt-3"<"col-md-5"i><"col-md-7"p>>',

            buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="bi bi-file-earmark-excel me-1"></i> Excel',
                    className: 'btn btn-sm btn-outline-success'
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="bi bi-file-earmark-pdf me-1"></i> PDF',
                    className: 'btn btn-sm btn-outline-danger',
                    orientation: 'landscape',
                    pageSize: 'A4'
                },
                {
                    extend: 'print',
                    text: '<i class="bi bi-printer me-1"></i> Imprimer',
                    className: 'btn btn-sm btn-outline-secondary'
                }
            ]
        });

        $('#applyFilters').on('click', function() {
            table.ajax.reload();
            updateFilterCount();
        });

        $('#filterForm input, #filterForm select').on('keypress change', function(e) {
            if (e.type === 'keypress' && e.which === 13) {
                e.preventDefault();
                table.ajax.reload();
                updateFilterCount();
            }
        });

        $('#resetFilters').on('click', function() {
            $('#filterForm')[0].reset();
            $('.kpi-simple').removeClass('kpi-active');
            table.ajax.reload();
            updateFilterCount();
        });

        $('.kpi-simple').on('click', function() {
            const key = $(this).data('filter-key');
            const value = $(this).data('filter-value');

            $('.kpi-simple').removeClass('kpi-active');

            if (key === '' || value === '') {
                $('#filterForm')[0].reset();
                table.ajax.reload();
                updateFilterCount();
                return;
            }

            $(this).addClass('kpi-active');

            $('#filter_statut').val('');
            $('#filter_sla').val('');

            if (key === 'statut') {
                $('#filter_statut').val(value);
            } else if (key === 'sla') {
                $('#filter_sla').val(value);
            }

            const filtersBody = document.getElementById('filtersBody');
            if (filtersBody && !filtersBody.classList.contains('show')) {
                const bsCollapse = bootstrap.Collapse.getOrCreateInstance(filtersBody);
                bsCollapse.show();
            }

            table.ajax.reload();
            updateFilterCount();
        });

        function updateFilterCount() {
            let count = 0;
            $('#filterForm select, #filterForm input').each(function() {
                if ($(this).val() && $(this).val() !== '') {
                    count++;
                }
            });

            const badge = document.getElementById('filterCountBadge');
            if (count > 0) {
                badge.textContent = count;
                badge.classList.remove('d-none');
            } else {
                badge.classList.add('d-none');
            }
        }

        const filtersBodyEl = document.getElementById('filtersBody');
        const toggleFiltersText = document.getElementById('toggleFiltersText');

        if (filtersBodyEl) {
            filtersBodyEl.addEventListener('show.bs.collapse', function() {
                if (toggleFiltersText) toggleFiltersText.textContent = 'Masquer les filtres';
            });
            filtersBodyEl.addEventListener('hide.bs.collapse', function() {
                if (toggleFiltersText) toggleFiltersText.textContent = 'Afficher les filtres';
            });
        }

        const urlParams = new URLSearchParams(window.location.search);
        const hasActiveFilters = ['agent_id', 'type', 'statut', 'sla', 'date_debut', 'date_fin']
            .some(key => urlParams.has(key));

        if (hasActiveFilters) {
            const collapseEl = document.getElementById('filtersBody');
            if (collapseEl && window.bootstrap) {
                const bsCollapse = new bootstrap.Collapse(collapseEl, {
                    toggle: false
                });
                bsCollapse.show();
            }

            ['agent_id', 'type', 'statut', 'sla', 'date_debut', 'date_fin'].forEach(key => {
                const val = urlParams.get(key);
                if (val) {
                    const field = document.getElementById(`filter_${key}`);
                    if (field) field.value = val;
                }
            });
            updateFilterCount();

            const activeStatut = urlParams.get('statut');
            const activeSla = urlParams.get('sla');

            if (activeStatut) {
                $(`.kpi-simple[data-filter-key="statut"][data-filter-value="${activeStatut}"]`).addClass(
                    'kpi-active');
            }
            if (activeSla) {
                $(`.kpi-simple[data-filter-key="sla"][data-filter-value="${activeSla}"]`).addClass(
                    'kpi-active');
            }
        }

        const statutCanvas = document.getElementById('statutChart');
        if (statutCanvas) {
            new Chart(statutCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Soumises', 'À traiter', 'En cours', 'Infos demandées', 'Validées',
                        'Clôturées', 'Rejetées'
                    ],
                    datasets: [{
                        data: [
                            {{ $statistiquesStatuts['soumise'] ?? 0 }},
                            {{ $statistiquesStatuts['a_traiter'] ?? 0 }},
                            {{ $statistiquesStatuts['en_cours'] ?? 0 }},
                            {{ $statistiquesStatuts['infos_demandees'] ?? 0 }},
                            {{ $statistiquesStatuts['validee'] ?? 0 }},
                            {{ $statistiquesStatuts['cloturee'] ?? 0 }},
                            {{ $statistiquesStatuts['rejetee'] ?? 0 }}
                        ],
                        backgroundColor: ['#4338ca', '#F9B233', '#0d6efd', '#7e22ce', '#198754',
                            '#20c997', '#dc3545'
                        ],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 15
                            }
                        }
                    }
                }
            });
        }

        const typeCanvas = document.getElementById('typeChart');
        if (typeCanvas) {
            const typeLabels = @json($statistiquesTypes['labels'] ?? []);
            const typeValues = @json($statistiquesTypes['values'] ?? []);

            new Chart(typeCanvas, {
                type: 'bar',
                data: {
                    labels: typeLabels,
                    datasets: [{
                        label: 'Nombre de demandes',
                        data: typeValues,
                        backgroundColor: '#033f1f',
                        borderRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }
    });
</script>
{{-- @endpush --}}
