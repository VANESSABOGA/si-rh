@extends('layouts.main')

@push('styles')
<!-- DataTables Bootstrap 5 CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
    :root {
        --yako-green: #033f1f;
        --yako-green-dark: #012411;
        --yako-green-light: #e8f2ec;
        --yako-gold: #F9B233;
        --yako-gold-light: #fff8eb;
        --yako-bg-soft: #f4f6f8;
        --yako-danger: #c0392b;
        --yako-danger-light: #fdecea;
    }

    .card-custom {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    }

    .page-header-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: var(--yako-green-light);
        color: var(--yako-green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        flex-shrink: 0;
    }

    .btn-yako-outline {
        border: 1.5px solid var(--yako-green);
        color: var(--yako-green);
        background: #fff;
        border-radius: 8px;
        font-weight: 600;
        padding: 9px 18px;
        transition: all 0.2s ease;
    }

    .btn-yako-outline:hover {
        background-color: var(--yako-green);
        color: #fff;
    }

    .kpi-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        background: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
    }

    .kpi-icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .kpi-icon-green {
        background-color: var(--yako-green-light);
        color: var(--yako-green);
    }

    .kpi-icon-gold {
        background-color: var(--yako-gold-light);
        color: var(--yako-gold);
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e0;
        padding: 10px 14px;
        font-size: 0.925rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--yako-green);
        box-shadow: 0 0 0 3px rgba(3, 63, 31, 0.12);
    }

    .btn-yako {
        background-color: var(--yako-green);
        color: #ffffff;
        border-radius: 8px;
        font-weight: 600;
        padding: 10px 22px;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-yako:hover {
        background-color: var(--yako-green-dark);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .form-section {
        background-color: var(--yako-bg-soft);
        border: 1px solid #edf2f7;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 24px;
    }

    .table-modern {
        vertical-align: middle;
    }

    .table-modern thead th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 14px 16px;
    }

    .badge-code {
        background-color: var(--yako-green-light);
        color: var(--yako-green);
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 6px;
    }

    .badge-status-active {
        background-color: #e6f7ee;
        color: #1f9d55;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.78rem;
    }

    .badge-status-inactive {
        background-color: var(--yako-danger-light);
        color: var(--yako-danger);
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.78rem;
    }

    .form-switch .form-check-input {
        width: 2.6em;
        height: 1.4em;
        cursor: pointer;
    }

    .empty-state {
        text-align: center;
        padding: 48px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 2.5rem;
        color: #cbd5e0;
        margin-bottom: 10px;
        display: block;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.active .page-link {
        background-color: var(--yako-green) !important;
        border-color: var(--yako-green) !important;
        color: white !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">

    {{-- En-tête de page --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon">
                <i class='bx bx-grid-alt'></i>
            </div>
            <div>
                <h3 class="fw-bold text-dark mb-1">Gestion des Modules</h3>
                <p class="text-muted small mb-0">Activer, configurer et organiser les modules de l'application</p>
            </div>
        </div>
        <div>
            <a href="{{ route('parametres.index') }}" class="btn btn-yako-outline">
                <i class='bx bx-arrow-back me-1'></i> Retour au Paramétrage
            </a>
        </div>
    </div>

    {{-- Notification Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-check-circle fs-4 me-2"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-error-circle fs-4 me-2"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Carte Principale --}}
    <div class="card card-custom bg-white p-3 p-md-4">

        {{-- KPI Section --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="kpi-card d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-medium">Total Modules</span>
                        <h3 class="fw-bold text-dark mb-0 mt-1">{{ count($modules ?? []) }}</h3>
                    </div>
                    <div class="kpi-icon-wrapper kpi-icon-green">
                        <i class='bx bx-grid-alt'></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kpi-card d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-medium">Modules Actifs</span>
                        <h3 class="fw-bold text-dark mb-0 mt-1">{{ collect($modules ?? [])->where('actif', true)->count() }}</h3>
                    </div>
                    <div class="kpi-icon-wrapper kpi-icon-gold">
                        <i class='bx bx-check-shield'></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kpi-card d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-medium">Modules Inactifs</span>
                        <h3 class="fw-bold text-dark mb-0 mt-1">{{ collect($modules ?? [])->where('actif', false)->count() }}</h3>
                    </div>
                    <div class="kpi-icon-wrapper kpi-icon-green">
                        <i class='bx bx-x-shield'></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulaire d'ajout --}}
        <div class="form-section">
            <h6 class="fw-bold text-dark mb-3"><i class='bx bx-plus-circle me-1 text-success'></i> Ajouter un Module</h6>
            <form action="{{ route('parametres.modules.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="code_module" class="form-label fw-medium">Code <span class="text-danger">*</span></label>
                        <input type="text" id="code_module" name="code" class="form-control" placeholder="Ex: RH, FIN..." required>
                    </div>
                    <div class="col-md-4">
                        <label for="libelle_module" class="form-label fw-medium">Libellé <span class="text-danger">*</span></label>
                        <input type="text" id="libelle_module" name="libelle" class="form-control" placeholder="Ex: Ressources Humaines" required>
                    </div>
                    <div class="col-md-5">
                        <label for="description_module" class="form-label fw-medium">Description</label>
                        <input type="text" id="description_module" name="description" class="form-control" placeholder="Description courte du module">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="actif_module" name="actif" value="1" checked>
                            <label class="form-check-label fw-medium" for="actif_module">Module actif dès la création</label>
                        </div>
                    </div>
                    <div class="col-12 text-end mt-2">
                        <button type="submit" class="btn btn-yako shadow-sm">
                            <i class='bx bx-save me-1'></i> Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Tableau --}}
        <h6 class="fw-bold text-dark mb-3">Liste des Modules</h6>
        @if (count($modules ?? []) > 0)
        <div class="table-responsive p-1">
            <table class="table table-modern datatable-init w-100 mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Libellé</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($modules as $module)
                        <tr>
                            <td><span class="badge-code">{{ $module->code }}</span></td>
                            <td class="fw-medium text-dark">{{ $module->libelle }}</td>
                            <td class="text-muted">{{ $module->description ?: '—' }}</td>
                            <td>
                                @if ($module->actif)
                                    <span class="badge-status-active"><i class='bx bx-check-circle me-1'></i>Actif</span>
                                @else
                                    <span class="badge-status-inactive"><i class='bx bx-x-circle me-1'></i>Inactif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modifierModuleModal"
                                    data-id="{{ $module->id }}"
                                    data-code="{{ $module->code }}"
                                    data-libelle="{{ $module->libelle }}"
                                    data-description="{{ $module->description }}"
                                    data-actif="{{ $module->actif ? '1' : '0' }}">
                                    <i class="bx bx-edit-alt me-1"></i> Modifier
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <div class="empty-state">
                <i class='bx bx-grid-alt'></i>
                Aucun module enregistré pour le moment.
            </div>
        @endif
    </div>
</div>

{{-- MODAL MODIFIER MODULE --}}
<div class="modal fade" id="modifierModuleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--yako-green), var(--yako-green-dark));">
                <h5 class="modal-title fw-bold"><i class="bx bx-edit-alt me-2"></i> Modifier le Module</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formModifierModule" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="modal_code_module" class="form-label fw-semibold">Code</label>
                        <input type="text" name="code" id="modal_code_module" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="modal_libelle_module" class="form-label fw-semibold">Libellé</label>
                        <input type="text" name="libelle" id="modal_libelle_module" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="modal_description_module" class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="modal_description_module" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="actif" value="1" id="modal_actif_module">
                        <label class="form-check-label fw-medium" for="modal_actif_module">Module actif</label>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary rounded-2" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-yako">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(function () {
        $('.datatable-init').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json'
            },
            pageLength: 10,
            responsive: true,
            columnDefs: [
                { orderable: false, targets: -1 }
            ]
        });

        const moduleBaseUrl = "{{ url('parametres/module') }}";

        // Délégation d'événement sur `document` : garantit que la modale
        // est remplie à chaque ouverture, quelle que soit la ligne/page
        // DataTables cliquée.
        $(document).on('show.bs.modal', '#modifierModuleModal', function (event) {
            const button = event.relatedTarget;
            if (!button) {
                return;
            }

            const $modal = $(this);
            $modal.find('#modal_code_module').val(button.getAttribute('data-code') ?? '');
            $modal.find('#modal_libelle_module').val(button.getAttribute('data-libelle') ?? '');
            $modal.find('#modal_description_module').val(button.getAttribute('data-description') ?? '');
            $modal.find('#modal_actif_module').prop('checked', button.getAttribute('data-actif') === '1');

            const id = button.getAttribute('data-id');
            if (id) {
                $modal.find('form').attr('action', moduleBaseUrl + '/' + id);
            }
        });

        $(document).on('hidden.bs.modal', '#modifierModuleModal', function () {
            $(this).find('form')[0]?.reset();
        });
    });
</script>
@endpush