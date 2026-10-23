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
            background-color: #fff;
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

        .nav-tabs-custom {
            border-bottom: 2px solid #e2e8f0;
            gap: 6px;
            flex-wrap: wrap;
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
            font-size: 0.7rem;
            font-weight: 700;
            border-radius: 20px;
            padding: 1px 8px;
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
            padding: 10px 14px;
            font-size: 0.925rem;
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
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .table-modern thead th {
            background-color: var(--yako-green) !important;
            color: #ffffff !important;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.8px;
            padding: 16px;
            border: none;
        }

        .table-modern tbody td {
            padding: 14px 16px;
        }

        .badge-code {
            background-color: var(--yako-green-light);
            color: var(--yako-green);
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 6px;
        }

        .perm-card {
            border: 1px solid #e2e8f0;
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
                    <i class='bx bx-cog'></i>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-1">Paramétrage du Système</h3>
                    <p class="text-muted small mb-0">Gestion de la structure organisationnelle et des autorisations</p>
                </div>
            </div>
            <div>
                <a href="{{ route('parametres.modules.index') }}" class="btn btn-yako-outline">
                    <i class='bx bx-grid-alt me-1'></i> Gérer les Modules
                </a>
            </div>
        </div>

        {{-- Notifications --}}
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

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <div class="d-flex align-items-start">
                    <i class="bx bx-error-circle fs-4 me-2"></i>
                    <div>
                        <strong class="d-block mb-1">Veuillez corriger les erreurs suivantes :</strong>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Carte Principale --}}
        <div class="card card-custom bg-white p-3" style="border-radius: 16px; overflow: hidden;">
            <ul class="nav nav-tabs nav-tabs-custom mb-4" id="paramTabs" role="tablist"
                style="background-color: #033f1f; color: #ffffff">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="directions-tab" data-bs-toggle="tab" data-bs-target="#directions"
                        type="button" role="tab" aria-controls="directions" aria-selected="true">
                        <i class='bx bx-sitemap me-2'></i> Directions
                        <span class="count-pill">{{ count($directions ?? []) }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="departements-tab" data-bs-toggle="tab" data-bs-target="#departements"
                        type="button" role="tab" aria-controls="departements" aria-selected="false">
                        <i class='bx bx-building-house me-2'></i> Départements
                        <span class="count-pill">{{ count($departements ?? []) }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="services-tab" data-bs-toggle="tab" data-bs-target="#services"
                        type="button" role="tab" aria-controls="services" aria-selected="false">
                        <i class='bx bx-network-chart me-2'></i> Services
                        <span class="count-pill">{{ count($services ?? []) }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="postes-tab" data-bs-toggle="tab" data-bs-target="#postes" type="button"
                        role="tab" aria-controls="postes" aria-selected="false">
                        <i class='bx bx-briefcase me-2'></i> Postes
                        <span class="count-pill">{{ count($postes ?? []) }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="habilitations-tab" data-bs-toggle="tab" data-bs-target="#habilitations"
                        type="button" role="tab" aria-controls="habilitations" aria-selected="false">
                        <i class='bx bx-shield-quarter me-2'></i> Habilitations Agent
                        <span class="count-pill">{{ count($agents ?? []) }}</span>
                    </button>
                </li>
            </ul>
        </div>
        <hr>

        <div class="card card-custom bg-white p-3">
            <div class="tab-content p-2" id="paramTabsContent">

                @include('pages.parametrages.partials.directions', ['directions' => $directions ?? []])

                @include('pages.parametrages.partials.departements', [
                    'departements' => $departements ?? [],
                    'directions' => $directions ?? [],
                ])

                @include('pages.parametrages.partials.services', [
                    'services' => $services ?? [],
                    'departements' => $departements ?? [],
                ])

                @include('pages.parametrages.partials.postes', [
                    'postes' => $postes ?? [],
                    'departements' => $departements ?? [],
                ])

                {{-- 5. ONGLET HABILITATIONS AGENT (reste ici : pas une entité de structure) --}}
                <div class="tab-pane fade" id="habilitations" role="tabpanel" aria-labelledby="habilitations-tab">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="kpi-card d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-medium">Agents disponibles</span>
                                    <h3 class="fw-bold text-dark mb-0 mt-1">{{ count($agents ?? []) }}</h3>
                                </div>
                                <div class="kpi-icon-wrapper kpi-icon-gold">
                                    <i class='bx bx-shield-quarter'></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section mb-0">
                        <h6 class="fw-bold text-dark mb-3"><i class='bx bx-shield-quarter me-1 text-warning'></i>
                            Attribuer des Accès</h6>
                        <form action="{{ route('parametres.habilitations.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="agent_id" class="form-label fw-medium">Agent concerné <span
                                            class="text-danger">*</span></label>
                                    <select id="agent_id" name="agent_id"
                                        class="form-select @error('agent_id') is-invalid @enderror" required>
                                        <option value="" selected disabled>-- Sélectionner l'agent --</option>
                                        @foreach ($agents ?? [] as $agent)
                                            <option value="{{ $agent->id }}" @selected(old('agent_id') == $agent->id)>
                                                {{ $agent->matricule }} - {{ $agent->nom }} {{ $agent->prenom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('agent_id')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="role" class="form-label fw-medium">Rôle Principal <span
                                            class="text-danger">*</span></label>
                                    <select id="role" name="role"
                                        class="form-select @error('role') is-invalid @enderror" required>
                                        <option value="" selected disabled>-- Sélectionner le rôle --</option>
                                        @foreach ($roles ?? [] as $role)
                                            <option value="{{ $role->name }}" @selected(old('role') == $role->name)>
                                                {{ strtoupper($role->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mt-4">
                                    <label class="form-label fw-bold text-dark">Permissions spécifiques :</label>
                                    @if (count($permissions ?? []) > 0)
                                        @php $oldPermissions = old('permissions', []); @endphp
                                        <div class="row g-3">
                                            @foreach ($permissions as $permission)
                                                <div class="col-md-4">
                                                    <div class="perm-card">
                                                        <div class="form-check m-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="permissions[]" value="{{ $permission->name }}"
                                                                id="perm_{{ $permission->id }}"
                                                                @checked(in_array($permission->name, $oldPermissions))>
                                                            <label class="form-check-label fw-medium text-dark ms-2"
                                                                for="perm_{{ $permission->id }}">
                                                                {{ $permission->name }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="empty-state py-3">
                                            <i class='bx bx-shield-quarter'></i>
                                            Aucune permission disponible.
                                        </div>
                                    @endif
                                </div>

                                <div class="col-12 text-end mt-4">
                                    <button type="submit" class="btn btn-yako shadow-sm">
                                        <i class='bx bx-shield-check me-1'></i> Mettre à jour les habilitations
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- MODALS --}}
    {{--
        Une SEULE instance de chaque modale, remplie dynamiquement en JS
        à partir des data-attributes du bouton "Modifier" cliqué.
    --}}
    @include('modale._modifierDirectionModal')
    @include('modale._modifierDepartementModal')
    @include('modale._modifierServiceModal', ['departements' => $departements ?? []])
    @include('modale._modifierPosteModal')

@endsection

@push('scripts')
    <!-- jQuery & DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(function() {
            // Initialisation des DataTables (Directions, Départements, Services, Postes)
            $('.datatable-init').DataTable({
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

            // Recalcul des largeurs de colonnes pour les tableaux masqués au chargement
            // (onglets non actifs) : classique avec DataTables + onglets Bootstrap.
            $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                const target = $(e.target).data('bs-target');
                $(target).find('table.dataTable').each(function() {
                    $(this).DataTable().columns.adjust().responsive.recalc();
                });
            });

            function fillModalFromButton(modalSelector, fieldsMap) {
                $(document).on('show.bs.modal', modalSelector, function(event) {
                    const button = event.relatedTarget;
                    if (!button) {
                        return;
                    }

                    const $modal = $(this);

                    Object.entries(fieldsMap).forEach(([dataAttr, fieldId]) => {
                        const value = button.getAttribute('data-' + dataAttr) ?? '';
                        const field = document.getElementById(fieldId);
                        if (!field) {
                            return;
                        }

                        // Affectation native : fonctionne pour un <select> comme pour un
                        // <input>, sans dépendre du comportement de $.fn.val().
                        // Important : l'événement "change" est déclenché en version
                        // NAMESPACÉE ("change.fillModal"). Ces mêmes selects partagent
                        // leur "name" (id_direction / id_departement) avec les formulaires
                        // de cascade (Direction -> Départements -> Services -> Agents, cf.
                        // routes parametres.direction.departements etc. utilisées sur la
                        // page "Nouvel agent"). Un simple "change" générique risque de
                        // déclencher un handler de cascade global qui réinitialiserait le
                        // select juste après qu'on l'ait rempli, ce qui empêchait la
                        // présélection de tenir dans les modales.
                        field.value = value;
                        $(field).trigger('change.fillModal');
                    });

                    const id = button.getAttribute('data-id');
                    const baseUrl = $modal.data('base-url');
                    if (baseUrl && id) {
                        $modal.find('form').attr('action', baseUrl + '/' + id);
                    }
                });

                $(document).on('hidden.bs.modal', modalSelector, function() {
                    const $modal = $(this);
                    $modal.find('form')[0]?.reset();
                });
            }

            $('#modifierDirectionModal').attr('data-base-url', "{{ url('parametres/direction') }}");
            fillModalFromButton('#modifierDirectionModal', {
                'code': 'modal_code_direction',
                'libelle': 'modal_libelle_direction'
            });

            $('#modifierDepartementModal').attr('data-base-url', "{{ url('parametres/departement') }}");
            fillModalFromButton('#modifierDepartementModal', {
                'direction': 'modal_direction_id',
                'libelle': 'modal_libelle_departement'
            });

            $('#modifierServiceModal').attr('data-base-url', "{{ url('parametres/service') }}");
            fillModalFromButton('#modifierServiceModal', {
                'departement': 'modal_departement_id_service',
                'libelle': 'modal_libelle_service'
            });

            $('#modifierPosteModal').attr('data-base-url', "{{ url('parametres/poste') }}");
            fillModalFromButton('#modifierPosteModal', {
                'departement': 'modal_departement_id',
                'libelle': 'modal_libelle_poste'
            });
        });
    </script>
@endpush
