@extends('layouts.main')

@push('styles')
    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-green-light: #e8f2ec;
            --yako-gold: #F9B233;
            --yako-gold-light: #fff8eb;
            --yako-bg-soft: #f4f6f8;
            --yako-border: #e2e8f0;
        }

        .page-header-icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--yako-green), var(--yako-green-dark));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(3, 63, 31, 0.25);
        }

        .btn-yako-outline {
            border: 1.5px solid var(--yako-green);
            color: var(--yako-green);
            background: #fff;
            border-radius: 8px;
            font-weight: 600;
            padding: 9px 18px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .btn-yako-outline:hover {
            background-color: var(--yako-green);
            color: #fff;
        }

        .card-agent-form {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(3, 63, 31, 0.06);
            background-color: #ffffff;
        }

        .section-header-rh {
            color: var(--yako-green);
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding-bottom: 0.4rem;
            border-bottom: 2px solid var(--yako-border);
            margin-top: 2rem;
            margin-bottom: 1rem;
        }

        .section-header-rh:first-of-type {
            margin-top: 0;
        }

        .section-header-rh i {
            color: var(--yako-gold);
            font-size: 1.2rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--yako-green);
            box-shadow: 0 0 0 0.25rem rgba(3, 63, 31, 0.15);
        }

        .alert-info-rh {
            background-color: rgba(3, 63, 31, 0.05);
            border: 1px solid rgba(3, 63, 31, 0.15);
            color: var(--yako-green);
        }

        .btn-submit-rh {
            background-color: var(--yako-green);
            color: #ffffff;
            border: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-submit-rh:hover {
            background-color: var(--yako-green-dark);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(3, 63, 31, 0.25);
        }

        .btn-cancel-rh {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            font-weight: 600;
        }

        .btn-cancel-rh:hover {
            background-color: #e2e8f0;
            color: #1e293b;
        }

        /* Barre d'actions collante en bas de formulaire */
        .form-actions-sticky {
            position: sticky;
            bottom: 0;
            background: #ffffff;
            border-top: 1px solid var(--yako-border);
            padding: 16px 0;
            margin-top: 2rem;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-4">

        {{-- En-tête de page --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="page-header-icon">
                    <i class='bx bx-user-plus'></i>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-1">Créer un nouvel agent</h3>
                    <p class="text-muted small mb-0">Saisie des informations d'embauche et d'affectation</p>
                </div>
            </div>
            <div>
                <a href="{{ route('admins.agents.index') }}" class="btn btn-yako-outline">
                    <i class='bx bx-arrow-back me-1'></i> Retour à la liste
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

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <div class="d-flex align-items-start">
                    <i class="bx bx-error-circle fs-4 me-2 mt-1"></i>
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

        <form action="{{ route('admins.agents.store') }}" method="POST">
            @csrf

            <div class="card card-agent-form p-4 p-md-5">

                <div class="alert alert-info-rh rounded-3 p-3 d-flex align-items-start gap-3 mb-0">
                    <i class="bx bx-info-circle fs-4 flex-shrink-0 mt-1" style="color: var(--yako-green);"></i>
                    <div class="fs-7">
                        <strong>Note d'information :</strong> Un compte d'accès utilisateur sera automatiquement
                        associé à cette adresse e-mail. L'agent pourra ensuite compléter son profil (contact,
                        urgence, informations personnelles) directement depuis son espace.
                    </div>
                </div>

                {{-- IDENTITE MINIMALE --}}
                <div class="section-header-rh">
                    <i class="bx bx-id-card"></i>
                    <span>Identité de l'agent</span>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="nom" class="form-control form-control-md"
                            value="{{ old('nom') }}" placeholder="Ex: KOUASSI" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Prénom <span
                                class="text-danger">*</span></label>
                        <input type="text" name="prenom" class="form-control form-control-md"
                            value="{{ old('prenom') }}" placeholder="Ex: Jean-Paul" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold fs-7 text-dark">Matricule <span
                                class="text-danger">*</span></label>
                        <input type="text" name="matricule" class="form-control form-control-md"
                            value="{{ old('matricule') }}" placeholder="Ex: AGT-00123" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Email professionnel (Connexion) <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bx bx-envelope"></i></span>
                            <input type="email" name="email" class="form-control form-control-md"
                                value="{{ old('email') }}" placeholder="exemple@entreprise.com" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold fs-7 text-dark">Telephone <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bx bx-phone"></i></span>
                            <input type="tel" name="telephone" class="form-control form-control-md" minlength="10"
                                maxlength="10" value="{{ old('telephone') }}" placeholder="00 00 00 00 00" required>
                        </div>
                    </div>

                </div>

                {{-- AFFECTATION --}}
                <div class="section-header-rh">
                    <i class="bx bx-buildings"></i>
                    <span>Affectation hiérarchique</span>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Direction <span
                                class="text-danger">*</span></label>
                        <select name="direction_id" id="direction_id" class="form-select form-select-md"
                            data-old="{{ old('direction_id') }}" required>
                            <option value="" selected disabled>-- Sélectionner --</option>
                            @foreach ($directionsListe as $d)
                                <option value="{{ $d->id }}" @selected(old('direction_id') == $d->id)>
                                    {{ $d->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Département <span
                                class="text-danger">*</span></label>
                        <select name="departement_id" id="departement_id" class="form-select form-select-md"
                            data-old="{{ old('departement_id') }}" {{ old('direction_id') ? '' : 'disabled' }} required>
                            <option value="" selected disabled>
                                {{ old('direction_id') ? 'Chargement...' : '-- Choisir une direction d\'abord --' }}
                            </option>
                            @if (old('direction_id'))
                                @foreach ($departementsListe as $dep)
                                    <option value="{{ $dep->id }}" @selected(old('departement_id') == $dep->id)>
                                        {{ $dep->libelle }}
                                    </option>
                                @endforeach
                            @endif
                        </select>

                        <input type="hidden" name="service_id" id="service_id" value="{{ old('service_id') }}">
                    </div>

                    {{-- <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Service</label>
                        <select name="service_id" id="service_id" class="form-select form-select-md"
                            data-old="{{ old('service_id') }}" {{ old('departement_id') ? '' : 'disabled' }}>
                            <option value="" selected disabled>
                                {{ old('departement_id') ? 'Chargement...' : '-- Choisir un département d\'abord --' }}
                            </option>
                            @if (old('departement_id'))
                                @foreach ($servicesListe as $s)
                                    <option value="{{ $s->id }}" @selected(old('service_id') == $s->id)>
                                        {{ $s->libelle }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div> --}}

                    {{-- <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Poste occupé <span
                                class="text-danger">*</span></label>
                        <select name="poste_id" class="form-select form-select-md" required>
                            <option value="" selected disabled>-- Sélectionner --</option>
                            @foreach ($postesListe as $p)
                                <option value="{{ $p->id }}" @selected(old('poste_id') == $p->id)>
                                    {{ $p->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div> --}}

                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Poste occupé <span
                                class="text-danger">*</span></label>
                        <select name="poste_id" id="poste_id" class="form-select form-select-md"
                            data-old="{{ old('poste_id') }}" {{ old('departement_id') ? '' : 'disabled' }} required>
                            <option value="" selected disabled>
                                {{ old('departement_id') ? 'Chargement...' : '-- Choisir un département d\'abord --' }}
                            </option>
                            @if (old('departement_id'))
                                @foreach ($postesListe as $p)
                                    <option value="{{ $p->id }}" @selected(old('poste_id') == $p->id)>
                                        {{ $p->libelle }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>


                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Supérieur hiérarchique</label>
                        <select name="superieur_id" id="superieur_id" class="form-select form-select-md"
                            data-old="{{ old('superieur_id') }}" {{ old('departement_id') ? '' : 'disabled' }}>
                            <option value="" selected>
                                {{ old('service_id') ? 'Chargement...' : '-- Choisir un département d\'abord --' }}
                            </option>
                            @if (old('service_id'))
                                @foreach ($superieursListe as $sup)
                                    <option value="{{ $sup->id }}" @selected(old('superieur_id') == $sup->id)>
                                        {{ $sup->nom }} {{ $sup->prenom }}
                                    </option>
                                @endforeach
                            @endif
                        </select>


                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Date d'embauche <span
                                class="text-danger">*</span></label>
                        <input type="date" name="date_embauche" class="form-control form-control-md"
                            value="{{ old('date_embauche') }}" required>
                    </div>

                </div>

                {{-- CONTRAT --}}
                <div class="section-header-rh">
                    <i class="bx bx-file"></i>
                    <span>Conditions de contrat</span>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Type de contrat <span
                                class="text-danger">*</span></label>
                        <select name="type_contrat" class="form-select form-select-md" required>
                            <option value="" selected disabled>-- Sélectionner --</option>
                            @foreach (['cdi', 'cdd', 'stage', 'consultant', 'prestataire'] as $type)
                                <option value="{{ $type }}" @selected(old('type_contrat') == $type)>
                                    {{ strtoupper($type) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Référence du contrat</label>
                        <input type="text" name="contrat_reference" class="form-control form-control-md"
                            value="{{ old('contrat_reference') }}" placeholder="Ex: CT-2026-045">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Date de fin de contrat</label>
                        <input type="date" name="contrat_date_fin" class="form-control form-control-md"
                            value="{{ old('contrat_date_fin') }}">
                        <div class="form-text fs-8 text-muted">A laisser vide s'il s'agit d'un contrat à durée
                            indéterminée (CDI).</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-7 text-dark">Salaire de base</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="salaire_base"
                                class="form-control form-control-md" value="{{ old('salaire_base') }}"
                                placeholder="0.00">
                            <span class="input-group-text bg-light text-muted fw-bold">FCFA</span>
                        </div>
                    </div>

                </div>

                {{-- ================================== RÔLE DANS LE SI-RH ================================= --}}
                {{-- <div class="section-header-rh">
                    <i class="bx bx-shield-quarter"></i>
                    <span>Accès & Rôle dans le SI-RH</span>
                </div>

                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold fs-7 text-dark">
                            Rôle attribué <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted">
                                <i class="bx bx-user-check fs-5"></i>
                            </span>
                            <select name="role" class="form-select form-select-md" required>
                                <option value="" disabled>
                                    -- Sélectionner un rôle --
                                </option>

                                <option value="agent" selected>
                                    👤 Agent (Par défaut)
                                </option>

                                <option value="n+1">
                                    👔 Responsable (N+1)
                                </option>

                                <option value="manager">
                                    🏛️ Directeur
                                </option>

                                <option value="rh">
                                    💼 Gestionnaire RH
                                </option>

                                <option value="admin">
                                    ⚙️ Administrateur Système
                                </option>
                            </select>
                        </div>

                        <div
                            class="alert alert-light border rounded-3 p-2 mt-2 mb-0 d-flex align-items-start gap-2">
                            <i class="bx bx-info-circle text-primary fs-5 flex-shrink-0 mt-1"></i>
                            <span class="fs-8 text-muted">
                                Par défaut, l'utilisateur recevra le rôle <strong>Agent</strong>. Ce rôle détermine
                                ses droits d'accès et ses permissions d'action au sein du système.
                            </span>
                        </div>
                    </div>
                </div> --}}

                {{-- ACTIONS --}}
                <div class="form-actions-sticky d-flex justify-content-end gap-2">
                    <a href="{{ route('admins.agents.index') }}" class="btn btn-cancel-rh px-4 py-2 rounded-3">
                        <i class="bx bx-x me-1"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-submit-rh px-4 py-2 rounded-3">
                        <i class="bx bx-save me-1"></i> Enregistrer l'agent
                    </button>
                </div>

            </div>
        </form>

    </div>
@endsection

{{-- @push('scripts') --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {

        /*
        |--------------------------------------------------------------------------
        | ÉLÉMENTS DU FORMULAIRE
        |--------------------------------------------------------------------------
        */

        const direction = document.getElementById('direction_id');
        const departement = document.getElementById('departement_id');
        const service = document.getElementById('service_id');
        const superieur = document.getElementById('superieur_id');
        const poste = document.getElementById('poste_id');

        /*
        |--------------------------------------------------------------------------
        | VALEURS OLD() APRÈS ERREUR DE VALIDATION
        |--------------------------------------------------------------------------
        */

        const oldDirection = direction?.dataset.old || '';
        const oldDepartement = departement?.dataset.old || '';
        const oldService = service?.value || service?.dataset.old || '';
        const oldSuperieur = superieur?.dataset.old || '';
        const oldPoste = poste?.dataset.old || '';

        /*
        |--------------------------------------------------------------------------
        | VARIABLES
        |--------------------------------------------------------------------------
        */

        let directionId = oldDirection;
        let departementId = oldDepartement;


        /*
        |--------------------------------------------------------------------------
        | RESET SELECT
        |--------------------------------------------------------------------------
        */

        function resetSelect(select, placeholder) {

            if (!select) {
                return;
            }

            select.disabled = true;
            select.innerHTML = '';

            const option = document.createElement('option');

            option.value = '';
            option.textContent = placeholder;
            option.selected = true;
            option.disabled = true;

            select.appendChild(option);
        }


        /*
        |--------------------------------------------------------------------------
        | REMPLIR UN SELECT
        |--------------------------------------------------------------------------
        */

        function fillSelect(select, items, options = {}) {

            if (!select) {
                return;
            }

            const {
                valueKey = 'id',
                    labelFn = item => item.libelle,
                    placeholder = '-- Sélectionner --',
                    preselect = null
            } = options;

            select.disabled = false;
            select.innerHTML = '';

            /*
            |--------------------------------------------------------------------------
            | Placeholder
            |--------------------------------------------------------------------------
            */

            const placeholderOption = document.createElement('option');

            placeholderOption.value = '';
            placeholderOption.textContent = placeholder;
            placeholderOption.disabled = true;

            if (
                preselect === null ||
                preselect === undefined ||
                preselect === ''
            ) {
                placeholderOption.selected = true;
            }

            select.appendChild(placeholderOption);


            /*
            |--------------------------------------------------------------------------
            | Éléments
            |--------------------------------------------------------------------------
            */

            items.forEach(function(item) {

                const option = document.createElement('option');

                option.value = item[valueKey];
                option.textContent = labelFn(item);

                if (
                    preselect !== null &&
                    preselect !== undefined &&
                    String(item[valueKey]) === String(preselect)
                ) {
                    option.selected = true;
                }

                select.appendChild(option);
            });
        }


        /*
        |--------------------------------------------------------------------------
        | CHARGER LES DÉPARTEMENTS
        |--------------------------------------------------------------------------
        */

        async function chargerDepartements(directionId, preselectDepartement = null) {

            /*
            |--------------------------------------------------------------------------
            | Réinitialiser les niveaux inférieurs
            |--------------------------------------------------------------------------
            */

            resetSelect(
                departement,
                "-- Choisir une direction d'abord --"
            );

            resetSelect(
                superieur,
                "-- Choisir un département d'abord --"
            );


            /*
            |--------------------------------------------------------------------------
            | Si aucune direction
            |--------------------------------------------------------------------------
            */

            if (!directionId) {
                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Chargement
            |--------------------------------------------------------------------------
            */

            resetSelect(
                departement,
                "Chargement..."
            );


            try {

                const response = await fetch(
                    `{{ url('parametres/direction') }}/${directionId}/departements`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );


                if (!response.ok) {
                    throw new Error(
                        `Erreur HTTP : ${response.status}`
                    );
                }


                const departements = await response.json();


                /*
                |--------------------------------------------------------------------------
                | Remplir le select
                |--------------------------------------------------------------------------
                */

                fillSelect(
                    departement,
                    departements, {
                        labelFn: (departement) => departement.libelle,
                        placeholder: '-- Sélectionner --',
                        preselect: preselectDepartement
                    }
                );


            } catch (error) {

                console.error(
                    'Erreur lors du chargement des départements :',
                    error
                );

                resetSelect(
                    departement,
                    "Erreur de chargement, réessayez"
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | CHARGER LE SERVICE
        |
        | Le service est maintenant HIDDEN.
        |
        | On garde la même route :
        | /parametres/departement/{departementId}/services
        |
        | Le service sera automatiquement sélectionné.
        |--------------------------------------------------------------------------
        */

        async function chargerService(departementId, preselectService = null) {

            /*
            |--------------------------------------------------------------------------
            | Réinitialiser le service
            |--------------------------------------------------------------------------
            */

            if (!service) {
                return;
            }

            service.value = '';


            if (!departementId) {
                return;
            }


            try {

                const response = await fetch(
                    `{{ url('parametres/departement') }}/${departementId}/services`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );


                if (!response.ok) {
                    throw new Error(
                        `Erreur HTTP : ${response.status}`
                    );
                }


                const services = await response.json();


                /*
                |--------------------------------------------------------------------------
                | Si un ancien service existe et appartient
                | à la liste, on le conserve.
                |--------------------------------------------------------------------------
                */

                if (
                    preselectService &&
                    services.some(
                        s => String(s.id) === String(preselectService)
                    )
                ) {

                    service.value = preselectService;

                }

                /*
                |--------------------------------------------------------------------------
                | Sinon, si un seul service existe,
                | on le sélectionne automatiquement.
                |--------------------------------------------------------------------------
                */
                else if (services.length === 1) {

                    service.value = services[0].id;

                }

                /*
                |--------------------------------------------------------------------------
                | Si plusieurs services existent et aucun old()
                | n'est disponible :
                |
                | On prend le premier.
                |
                | Tu peux modifier cette règle si nécessaire.
                |--------------------------------------------------------------------------
                */
                else if (services.length > 0) {

                    service.value = services[0].id;

                } else {

                    service.value = '';

                }


                console.log(
                    'Service sélectionné :',
                    service.value
                );


            } catch (error) {

                console.error(
                    'Erreur lors du chargement du service :',
                    error
                );

                service.value = '';
            }
        }


        /*
        |--------------------------------------------------------------------------
        | CHARGER LES SUPÉRIEURS
        |
        | IMPORTANT :
        |
        | Le supérieur dépend maintenant uniquement :
        |
        | direction_id
        | département_id
        |
        | Le service n'intervient PAS dans cette recherche.
        |--------------------------------------------------------------------------
        */

        async function chargerSuperieurs(directionId, departementId, preselectSuperieur = null) {

            if (!superieur) {
                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Vérification
            |--------------------------------------------------------------------------
            */

            if (!directionId || !departementId) {

                resetSelect(
                    superieur,
                    "-- Choisir un département d'abord --"
                );

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Chargement
            |--------------------------------------------------------------------------
            */

            resetSelect(
                superieur,
                "Chargement..."
            );


            try {

                /*
                |--------------------------------------------------------------------------
                | ON GARDE LA MÊME ROUTE
                |
                | /parametres/service/{serviceId}/agents
                |
                | MAIS on ajoute direction_id et departement_id
                | en paramètres GET.
                |--------------------------------------------------------------------------
                */

                const url =
                    `{{ url('parametres/service') }}/${directionId}/agents`;


                const response = await fetch(
                    url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );


                if (!response.ok) {

                    throw new Error(
                        `Erreur HTTP : ${response.status}`
                    );
                }


                const agents = await response.json();


                /*
                |--------------------------------------------------------------------------
                | Aucun supérieur
                |--------------------------------------------------------------------------
                */

                if (!agents.length) {

                    fillSelect(
                        superieur,
                        [], {
                            labelFn: () => '',
                            placeholder: '-- Aucun supérieur disponible --'
                        }
                    );

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | Remplir la liste
                |--------------------------------------------------------------------------
                */

                fillSelect(
                    superieur,
                    agents, {
                        labelFn: (agent) =>
                            `${agent.nom} ${agent.prenom}`,
                        placeholder: '-- Sélectionner un supérieur --',
                        preselect: preselectSuperieur
                    }
                );


            } catch (error) {

                console.error(
                    'Erreur lors du chargement des supérieurs :',
                    error
                );

                resetSelect(
                    superieur,
                    "Erreur de chargement, réessayez"
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | CHANGEMENT DE DIRECTION
        |--------------------------------------------------------------------------
        */

        if (direction) {

            direction.addEventListener(
                'change',
                async function() {

                    directionId = this.value;

                    /*
                    |--------------------------------------------------------------------------
                    | Réinitialiser département
                    |--------------------------------------------------------------------------
                    */

                    resetSelect(
                        departement,
                        "-- Choisir une direction d'abord --"
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | Réinitialiser supérieur
                    |--------------------------------------------------------------------------
                    */

                    resetSelect(
                        superieur,
                        "-- Choisir un département d'abord --"
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | Réinitialiser service hidden
                    |--------------------------------------------------------------------------
                    */

                    if (service) {
                        service.value = '';
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Charger départements
                    |--------------------------------------------------------------------------
                    */

                    await chargerDepartements(
                        directionId
                    );
                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CHANGEMENT DE DÉPARTEMENT
        |--------------------------------------------------------------------------
        */

        if (departement) {

            departement.addEventListener(
                'change',
                async function() {

                    departementId = this.value;

                    directionId = direction ?
                        direction.value :
                        '';


                    /*
                    |--------------------------------------------------------------------------
                    | Réinitialiser supérieur
                    |--------------------------------------------------------------------------
                    */

                    resetSelect(
                        superieur,
                        "-- Chargement du supérieur --"
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | Réinitialiser service
                    |--------------------------------------------------------------------------
                    */

                    if (service) {
                        service.value = '';
                    }


                    if (!departementId) {

                        resetSelect(
                            superieur,
                            "-- Choisir un département d'abord --"
                        );

                        return;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Charger automatiquement le service
                    |--------------------------------------------------------------------------
                    */

                    await chargerService(
                        departementId
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | Charger les supérieurs
                    |
                    | IMPORTANT :
                    | Direction + Département uniquement
                    |--------------------------------------------------------------------------
                    */

                    await chargerSuperieurs(
                        directionId,
                        departementId
                    );

                    await chargerPostes(departementId);
                }
            );
        }

        //changement de poste 

        const posteSelect = document.getElementById('poste_id');
        const oldPosteId = posteSelect?.dataset.old || '';

        async function chargerPostes(departementId, preselectPoste = null) {

            resetSelect(posteSelect, "-- Choisir un département d'abord --");

            if (!departementId) {
                return;
            }

            resetSelect(posteSelect, 'Chargement...');

            try {
                const response = await fetch(
                    `{{ url('parametres/poste') }}/${departementId}/departements`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error(`Erreur HTTP : ${response.status}`);
                }

                const postes = await response.json();

                fillSelect(posteSelect, postes, {
                    labelFn: (p) => p.libelle,
                    placeholder: '-- Sélectionner --',
                    preselect: preselectPoste
                });

            } catch (error) {
                console.error('Erreur lors du chargement des postes :', error);
                resetSelect(posteSelect, 'Erreur de chargement, réessayez');
            }
        }


        /*
        |--------------------------------------------------------------------------
        | RESTAURATION APRÈS ERREUR DE VALIDATION
        |--------------------------------------------------------------------------
        */

        async function restaurerAnciennesValeurs() {

            /*
            |--------------------------------------------------------------------------
            | Pas de direction
            |--------------------------------------------------------------------------
            */

            if (!oldDirection) {
                return;
            }


            directionId = oldDirection;


            /*
            |--------------------------------------------------------------------------
            | Charger les départements
            |--------------------------------------------------------------------------
            */

            await chargerDepartements(
                oldDirection,
                oldDepartement
            );


            if (!oldDepartement) {
                return;
            }


            departementId = oldDepartement;


            /*
            |--------------------------------------------------------------------------
            | Charger automatiquement le service
            |--------------------------------------------------------------------------
            */

            await chargerService(
                oldDepartement,
                oldService
            );


            /*
            |--------------------------------------------------------------------------
            | Charger le supérieur
            |
            | Direction + Département
            |--------------------------------------------------------------------------
            */

            await chargerSuperieurs(
                oldDirection,
                oldDepartement,
                oldSuperieur
            );

            await chargerPostes(oldDepartement, oldPosteId);
        }


        /*
        |--------------------------------------------------------------------------
        | LANCER LA RESTAURATION
        |--------------------------------------------------------------------------
        */

        restaurerAnciennesValeurs();


        /*
        |--------------------------------------------------------------------------
        | TYPE DE CONTRAT / DATE DE FIN
        |--------------------------------------------------------------------------
        */

        const typeContrat = document.querySelector(
            'select[name="type_contrat"]'
        );

        const contratDateFin = document.querySelector(
            'input[name="contrat_date_fin"]'
        );


        function handleContratDateFin() {

            if (!typeContrat || !contratDateFin) {
                return;
            }


            if (typeContrat.value === 'cdi') {

                /*
                |--------------------------------------------------------------------------
                | CDI :
                | pas de date de fin
                |--------------------------------------------------------------------------
                */

                contratDateFin.value = '';
                contratDateFin.readOnly = true;
                contratDateFin.style.backgroundColor = '#e9ecef';


            } else {

                /*
                |--------------------------------------------------------------------------
                | CDD / Stage / autres :
                | date de fin autorisée
                |--------------------------------------------------------------------------
                */

                contratDateFin.readOnly = false;
                contratDateFin.style.backgroundColor = '#ffffff';
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Événement changement type contrat
        |--------------------------------------------------------------------------
        */

        if (typeContrat) {

            typeContrat.addEventListener(
                'change',
                handleContratDateFin
            );


            /*
            |--------------------------------------------------------------------------
            | État initial
            |--------------------------------------------------------------------------
            */

            handleContratDateFin();
        }

    });
</script>
{{-- @endpush --}}
