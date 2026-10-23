@extends('layouts.main')

@section('title', 'Mes demandes RH')

{{-- DataTables CSS --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<style>
    :root {
        --yako-green: #033f1f;
        --yako-green-dark: #012411;
        --yako-green-light: #e8f2ec;
        --yako-gold: #F9B233;
        --yako-gold-dark: #c98a0a;
        --yako-bg: #f5f7f6;
        --yako-border: #e4e9e6;
        --text-dark: #26332c;
        --text-muted: #748078;
    }

    body { background: var(--yako-bg); }

    /* ============================================================
       EN-TÊTE
    ============================================================ */
    .page-title {
        color: var(--yako-green);
        font-weight: 700;
        margin: 0;
    }

    .page-subtitle {
        color: var(--text-muted);
        font-size: .9rem;
    }

    .btn-yako-create {
        background: var(--yako-gold);
        color: var(--yako-green-dark);
        border: none;
        border-radius: 10px;
        padding: .65rem 1.25rem;
        font-weight: 700;
        font-size: .88rem;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        transition: all .2s ease;
        box-shadow: 0 4px 10px rgba(249, 178, 51, .25);
        text-decoration: none;
    }

    .btn-yako-create:hover {
        background: var(--yako-gold-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    /* ============================================================
       KPI
    ============================================================ */
    .kpi-card {
        border: 0;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .06);
        transition: all .25s ease;
        height: 100%;
    }

    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, .09);
    }

    .kpi-card .card-body { padding: 1.25rem; }

    .kpi-icon {
        width: 50px; height: 50px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.35rem;
    }

    .kpi-icon.green   { background: var(--yako-green-light); color: var(--yako-green); }
    .kpi-icon.gold    { background: rgba(249, 178, 51, .15); color: var(--yako-gold-dark); }
    .kpi-icon.blue    { background: rgba(13, 110, 253, .10); color: #0d6efd; }
    .kpi-icon.success { background: rgba(25, 135, 84, .10); color: #198754; }

    .kpi-label {
        font-size: .78rem; text-transform: uppercase;
        letter-spacing: .04em; color: var(--text-muted); font-weight: 600;
    }

    .kpi-value {
        font-size: 1.9rem; font-weight: 800;
        color: var(--text-dark); line-height: 1.1;
    }

    .kpi-link {
        text-decoration: none; color: inherit;
        display: block; height: 100%;
    }

    /* ============================================================
       CARTE TABLEAU
    ============================================================ */
    .table-card {
        border: 0;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .05);
        overflow: hidden;
    }

    .table-card .card-header {
        background: #fff;
        border-bottom: 1px solid var(--yako-border);
        padding: 1rem 1.25rem;
    }

    .table-title {
        color: var(--yako-green);
        font-weight: 700;
        margin: 0;
    }

    /* ============================================================
       TABLE
    ============================================================ */
    .table { margin-bottom: 0; vertical-align: middle; }

    .table thead th {
        background: #f8faf9;
        color: var(--text-muted);
        font-size: .74rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid var(--yako-border);
        padding: .9rem .8rem;
    }

    .table tbody td {
        padding: .9rem .8rem;
        border-color: #eef1ef;
        font-size: .84rem;
    }

    .table tbody tr { transition: background .2s ease; }
    .table tbody tr:hover { background: #fafcfb; }

    .reference {
        color: var(--yako-green);
        font-weight: 700;
        text-decoration: none;
    }

    .reference:hover { color: var(--yako-gold-dark); }

    .objet {
        font-weight: 600;
        color: var(--text-dark);
        max-width: 220px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ============================================================
       BADGES
    ============================================================ */
    .badge-custom {
        padding: .45rem .65rem;
        border-radius: 8px;
        font-size: .7rem;
        font-weight: 700;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .badge-soumise    { background: rgba(249, 178, 51, .15); color: #9a6700; }
    .badge-cours      { background: rgba(13, 110, 253, .10); color: #0d6efd; }
    .badge-terminee   { background: rgba(25, 135, 84, .10); color: #198754; }
    .badge-rejetee    { background: rgba(220, 53, 69, .10); color: #dc3545; }
    .badge-infos      { background: rgba(126, 34, 206, .10); color: #7e22ce; }
    .badge-cloturee   { background: rgba(100, 116, 139, .10); color: #475569; }

    .badge-retard      { background: rgba(220, 53, 69, .12); color: #dc3545; }
    .badge-aujourd-hui { background: rgba(249, 178, 51, .18); color: #9a6700; }
    .badge-delai       { background: rgba(25, 135, 84, .10); color: #198754; }

    /* ============================================================
       BOUTON ACTION
    ============================================================ */
    .btn-action {
        width: 35px; height: 35px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--yako-border);
        background: #fff;
        color: var(--yako-green);
        transition: all .2s ease;
        text-decoration: none;
    }

    .btn-action:hover {
        background: var(--yako-green);
        color: #fff;
        border-color: var(--yako-green);
    }

    .btn-action-gold {
        background: var(--yako-gold);
        color: var(--yako-green-dark);
        border: none;
        border-radius: 9px;
        padding: .4rem .8rem;
        font-weight: 700;
        font-size: .75rem;
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        text-decoration: none;
        transition: all .2s ease;
    }

    .btn-action-gold:hover {
        background: var(--yako-gold-dark);
        color: #fff;
    }

    /* ============================================================
       DATATABLE STYLING
    ============================================================ */
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid var(--yako-border);
        border-radius: 8px;
        min-height: 38px;
        padding: .4rem .7rem;
        font-size: .85rem;
    }

    .dataTables_wrapper .dataTables_filter input {
        margin-left: 7px;
        min-width: 220px;
    }

    .dataTables_wrapper .dataTables_filter input:focus,
    .dataTables_wrapper .dataTables_length select:focus {
        border-color: var(--yako-green);
        box-shadow: 0 0 0 .2rem rgba(3, 63, 31, .10);
        outline: none;
    }

    .dataTables_wrapper .dataTables_info {
        font-size: .85rem;
        color: var(--text-muted);
        padding-top: .85rem;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: .75rem;
    }

    .dataTables_wrapper .pagination .page-link {
        min-width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px !important;
        margin: 0 3px;
        border: 1px solid var(--yako-border);
        color: var(--yako-green);
        font-weight: 600;
        font-size: .85rem;
    }

    .dataTables_wrapper .pagination .page-link:hover {
        background: var(--yako-green-light);
        border-color: var(--yako-green);
        color: var(--yako-green);
    }

    .dataTables_wrapper .pagination .page-item.active .page-link {
        background: var(--yako-green);
        border-color: var(--yako-green);
        color: #fff;
    }

    .dataTables_wrapper .pagination .page-item.disabled .page-link {
        background: #f8fafc;
        color: #cbd5e1;
        cursor: not-allowed;
    }

    .dataTables_wrapper .dataTables_processing {
        background: rgba(255, 255, 255, .9);
        border: 1px solid var(--yako-border);
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
        color: var(--yako-green);
        font-weight: 600;
    }

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 768px) {
        .kpi-value { font-size: 1.5rem; }
        .table-card { border-radius: 12px; }
        .dataTables_wrapper .dataTables_filter input { min-width: auto; }
    }
</style>

@section('content')

<div class="container-fluid py-4">

    {{-- ============================================================
        EN-TÊTE
    ============================================================ --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-clipboard-check me-2"></i>
                Mes demandes RH
            </h3>
            <div class="page-subtitle">
                Suivez l'avancement de vos requêtes administratives
            </div>
        </div>

        <a href="{{ route('mes-demandes-rh.create') }}" class="btn-yako-create">
            <i class="bi bi-plus-circle-fill"></i>
            Nouvelle demande
        </a>
    </div>

    {{-- ============================================================
        MESSAGES
    ============================================================ --}}
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            <div><strong>Succès :</strong> {{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>
            <div><strong>Erreur :</strong> {{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ============================================================
        KPI
    ============================================================ --}}
    <div class="row g-3 mb-4">

        <div class="col-xl col-lg-4 col-md-6">
            <a href="{{ route('mes-demandes-rh.index') }}" class="kpi-link">
                <div class="card kpi-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="kpi-label mb-2">Total</div>
                                <div class="kpi-value">{{ $statistiques['total'] ?? 0 }}</div>
                                <small class="text-muted">Toutes mes demandes</small>
                            </div>
                            {{-- <div class="kpi-icon green"><i class="bi bi-files"></i></div> --}}
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl col-lg-4 col-md-6">
            <a href="{{ route('mes-demandes-rh.index', ['statut_groupe' => 'a_traiter']) }}" class="kpi-link">
                <div class="card kpi-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="kpi-label mb-2">À traiter</div>
                                <div class="kpi-value">{{ $statistiques['a_traiter'] ?? 0 }}</div>
                                <small class="text-warning">En attente</small>
                            </div>
                            {{-- <div class="kpi-icon gold"><i class="bi bi-hourglass-split"></i></div> --}}
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl col-lg-4 col-md-6">
            <a href="{{ route('mes-demandes-rh.index', ['statut_groupe' => 'en_cours']) }}" class="kpi-link">
                <div class="card kpi-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="kpi-label mb-2">En cours</div>
                                <div class="kpi-value">{{ $statistiques['en_cours'] ?? 0 }}</div>
                                <small class="text-primary">En traitement</small>
                            </div>
                            {{-- <div class="kpi-icon blue"><i class="bi bi-arrow-repeat"></i></div> --}}
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl col-lg-4 col-md-6">
            <a href="{{ route('mes-demandes-rh.index', ['statut_groupe' => 'terminees']) }}" class="kpi-link">
                <div class="card kpi-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="kpi-label mb-2">Terminées</div>
                                <div class="kpi-value">{{ $statistiques['terminees'] ?? 0 }}</div>
                                <small class="text-success">Finalisées</small>
                            </div>
                            {{-- <div class="kpi-icon success"><i class="bi bi-check-circle"></i></div> --}}
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>

    {{-- ============================================================
        TABLEAU DATATABLES
    ============================================================ --}}
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="table-title">
                        <i class="bi bi-list-check me-2"></i>
                        Historique de mes demandes
                    </h5>
                    <small class="text-muted">
                        {{ $statistiques['total'] ?? 0 }} demande(s) enregistrée(s)
                    </small>
                </div>
            </div>
        </div>

        <div class="card-body p-3">
            <div class="table-responsive">
                <table id="mesDemandesTable" class="table align-middle nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Type</th>
                            <th>Objet</th>
                            <th>Date</th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">SLA</th>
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

<script>
$(document).ready(function() {

    const dataUrl = "{{ route('mes-demandes-rh.data') }}";

    $('#mesDemandesTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        order: [[3, 'desc']],  // tri par date décroissante
        autoWidth: false,

        ajax: {
            url: dataUrl,
            type: "GET"
        },

        columns: [
            {
                data: 'reference',
                name: 'reference',
                render: function(data, type, row) {
                    return `<a href="${row.url_detail}" class="reference">${data ?? '-'}</a>`;
                }
            },
            {
                data: 'type_demande',
                name: 'type_demande'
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
                data: 'statut_html',
                name: 'statut',
                orderable: false,
                searchable: false,
                className: 'text-center'
            },
            {
                data: 'sla_html',
                name: 'sla_statut',
                orderable: false,
                searchable: false,
                className: 'text-center'
            },
            {
                data: 'action_html',
                name: 'action',
                orderable: false,
                searchable: false,
                className: 'text-center'
            }
        ],

        language: {
            processing: "Chargement...",
            search: "",
            searchPlaceholder: "Rechercher une demande...",
            lengthMenu: "Afficher _MENU_ demandes",
            info: "Affichage de _START_ à _END_ sur _TOTAL_ demandes",
            infoEmpty: "Aucune demande",
            infoFiltered: "(filtré de _MAX_ demandes)",
            zeroRecords: "Aucune demande trouvée",
            emptyTable: "Vous n'avez encore aucune demande",
            paginate: {
                first: "«",
                previous: "‹",
                next: "›",
                last: "»"
            }
        },

        dom: '<"row mb-3"<"col-md-6"l><"col-md-6"f>>rt<"row mt-3"<"col-md-5"i><"col-md-7"p>>'
    });

});
</script>
{{-- @endpush --}}