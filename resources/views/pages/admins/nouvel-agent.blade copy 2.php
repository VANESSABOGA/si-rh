@extends('layouts.main')

{{-- @push('styles') --}}
<style>
    :root {
        --yako-green: #033f1f;
        --yako-green-dark: #012411;
        --yako-green-light: #e8f2ec;
        --yako-gold: #F9B233;
        --yako-gold-light: #fff8eb;
        --yako-bg-soft: #f8fafc;
        --yako-border: #e2e8f0;
        --yako-shadow-sm: 0 2px 4px rgba(3, 63, 31, 0.04);
    }

    .page-header-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--yako-green), var(--yako-green-dark));
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(3, 63, 31, 0.2);
    }

    .btn-yako-outline {
        border: 1.5px solid var(--yako-border);
        color: #475569;
        background: #ffffff;
        border-radius: 10px;
        font-weight: 600;
        padding: 8px 16px;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .btn-yako-outline:hover {
        border-color: var(--yako-green);
        background-color: var(--yako-green-light);
        color: var(--yako-green);
        transform: translateY(-1px);
    }

    .card-rh-section {
        border: 1px solid var(--yako-border);
        border-radius: 16px;
        box-shadow: var(--yako-shadow-sm);
        background-color: #ffffff;
        overflow: hidden;
        transition: border-color 0.2s ease;
    }

    .card-rh-section:hover {
        border-color: #cbd5e1;
    }

    /* En-tête RH adapté */
    .rh-card-header {
        background-color: #ffffff;
        border-bottom: 1px solid var(--yako-border);
        padding: 1rem 1.5rem;
    }

    .rh-card-header h6 {
        color: var(--yako-green-dark);
        font-weight: 700;
        font-size: 0.95rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .rh-card-header h6 i {
        color: var(--yako-gold);
        font-size: 1.2rem;
    }

    .form-label-custom {
        font-weight: 600;
        font-size: 0.825rem;
        color: #334155;
        margin-bottom: 0.4rem;
    }

    .form-control,
    .form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 0.55rem 0.85rem;
        font-size: 0.9rem;
        color: #1e293b;
        transition: all 0.2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--yako-green);
        box-shadow: 0 0 0 3px rgba(3, 63, 31, 0.12);
    }

    .form-control:read-only {
        background-color: #f1f5f9;
        color: #94a3b8;
    }

    .input-group-text {
        border-radius: 8px 0 0 8px;
        border: 1px solid #cbd5e1;
        background-color: #f8fafc;
        color: #64748b;
    }

    .input-group .form-control {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .alert-info-rh {
        background-color: var(--yako-green-light);
        border: 1px solid rgba(3, 63, 31, 0.15);
        color: var(--yako-green-dark);
        border-radius: 12px;
    }

    .btn-submit-rh {
        background-color: #033f1f;

        color: #ffffff;
        border: none;
        font-weight: 600;
        font-size: 0.9rem;
        border-radius: 10px;
        padding: 10px 24px;
        box-shadow: 0 4px 12px rgba(3, 63, 31, 0.2);
        transition: all 0.2s ease;
    }

    .btn-submit-rh:hover {
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(3, 63, 31, 0.3);
    }

    .btn-cancel-rh {
        background-color: #ffffff;
        color: #64748b;
        border: 1px solid #cbd5e1;
        font-weight: 600;
        font-size: 0.9rem;
        border-radius: 10px;
        padding: 10px 20px;
        transition: all 0.2s ease;
    }

    .btn-cancel-rh:hover {
        background-color: #f8fafc;
        color: #334155;
        border-color: #94a3b8;
    }

    .form-actions-sticky {
        position: sticky;
        bottom: 0;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
        border-top: 1px solid var(--yako-border);
        padding: 14px 0;
        margin-top: 2rem;
        z-index: 100;
    }

    /* Style pour le champ désactivé/grisé */
    .form-control:disabled,
    .form-control[readonly] {
        background-color: #e2e8f0 !important;
        color: #94a3b8;
        cursor: not-allowed;
        border-color: #cbd5e1;
    }
</style>
{{-- @endpush --}}

@section('content')
    <div class="container-fluid py-4 max-w-7xl mx-auto">

        {{-- En-tête de page --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="page-header-icon">
                    <i class='bx bx-user-plus'></i>
                </div>
                <div>
                    <h4 class="fw-bold text-dark mb-0">Créer un nouvel agent</h4>
                    <p class="text-muted small mb-0">Saisie des informations d'embauche et d'affectation</p>
                </div>
            </div>
            <div>
                <a href="{{ route('list_agents') }}" class="btn btn-yako-outline d-inline-flex align-items-center gap-1"
                    style="min-width: 200px; background-color:#F9B233; color:white">
                    <i class='bx bx-arrow-back'></i> Retour à la liste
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

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <div class="d-flex align-items-start">
                    <i class="bx bx-error-circle fs-4 me-2 mt-1"></i>
                    <div>
                        <strong class="d-block mb-1">Veuillez corriger les erreurs suivantes :</strong>
                        <ul class="mb-0 ps-3 fs-7">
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

            {{-- Info Banner --}}
            <div class="alert alert-info-rh p-3 d-flex align-items-start gap-3 mb-4">
                <i class="bx bx-info-circle fs-4 flex-shrink-0 mt-1" style="color: var(--yako-green);"></i>
                <div class="fs-7">
                    <strong>Note d'information :</strong> Un compte d'accès utilisateur sera automatiquement
                    associé à cette adresse e-mail. L'agent pourra ensuite compléter son profil (contact,
                    urgence, informations personnelles) directement depuis son espace.
                </div>
            </div>

            <div class="d-flex flex-column gap-4">

                {{-- SECTION 1: IDENTITE --}}
                <div class="card card-rh-section">
                    <div class="card-header rh-card-header">
                        <h6>
                            <i class="bx bx-id-card"></i>
                            Identité de l'agent
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label form-label-custom">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom" class="form-control" value="{{ old('nom') }}"
                                    placeholder="Ex: KOUASSI" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label form-label-custom">Prénom <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}"
                                    placeholder="Ex: Jean-Paul" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label form-label-custom">Matricule <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="matricule" class="form-control" value="{{ old('matricule') }}"
                                    minlength="3" maxlength="10" placeholder="Ex: AGT-00123" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label form-label-custom">Email professionnel <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                        placeholder="exemple@entreprise.com" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label form-label-custom">Téléphone <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bx bx-phone"></i></span>
                                    <input type="tel" name="telephone" class="form-control" minlength="10"
                                        maxlength="10" value="{{ old('telephone') }}" placeholder="00 00 00 00 00" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: AFFECTATION --}}
                <div class="card card-rh-section">
                    <div class="card-header rh-card-header">
                        <h6>
                            <i class="bx bx-buildings"></i>
                            Affectation hiérarchique
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label form-label-custom">Direction <span
                                        class="text-danger">*</span></label>
                                <select name="direction_id" id="direction_id" class="form-select"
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
                                <label class="form-label form-label-custom">Département <span
                                        class="text-danger">*</span></label>
                                <select name="departement_id" id="departement_id" class="form-select"
                                    data-old="{{ old('departement_id') }}" {{ old('direction_id') ? '' : 'disabled' }}
                                    required>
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
                                <input type="hidden" name="service_id" id="service_id"
                                    value="{{ old('service_id') }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label form-label-custom">Poste occupé <span
                                        class="text-danger">*</span></label>
                                <select name="poste_id" id="poste_id" class="form-select"
                                    data-old="{{ old('poste_id') }}" {{ old('departement_id') ? '' : 'disabled' }}
                                    required>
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

                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    Catégorie
                                </label>

                                <select name="rang_hierarchique_id" class="form-select" required>

                                    <option value="" selected disabled>
                                        -- Sélectionner une classification hiérarchique --
                                    </option>

                                    @foreach ($rangsHierarchiquesListe as $rang)
                                        <option value="{{ $rang->id }}">
                                            {{ $rang->libelle }}
                                        </option>
                                    @endforeach

                                </select>
                                

                            </div>
                            <div class="col-md-4">
                                <label class="form-label form-label-custom">Supérieur hiérarchique</label>
                                <select name="superieur_id" id="superieur_id" class="form-select"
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
                                <label class="wa-check" for="tel1_whatsapp">
                                    <input type="checkbox" name="tel1_whatsapp" id="tel1_whatsapp" value="1"
                                        {{ old('tel1_whatsapp') ? 'checked' : '' }}>
                                    <span class="wa-dot"></span> Ce agent est le superieur hiérarchique
                                </label>
                            </div>


                        </div>
                    </div>
                </div>

                {{-- SECTION 3: CONTRAT --}}
                <div class="card card-rh-section">
                    <div class="card-header rh-card-header">
                        <h6>
                            <i class="bx bx-file"></i>
                            Conditions de contrat
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label form-label-custom">Type de contrat <span
                                        class="text-danger">*</span></label>
                                <select name="type_contrat" class="form-select" required>
                                    <option value="" selected disabled>-- Sélectionner --</option>
                                    @foreach (['cdi', 'cdd', 'stage', 'consultant', 'prestataire'] as $type)
                                        <option value="{{ $type }}" @selected(old('type_contrat') == $type)>
                                            {{ strtoupper($type) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label form-label-custom">Date d'embauche <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="date_embauche" class="form-control"
                                    value="{{ old('date_embauche') }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label form-label-custom">Référence du contrat</label>
                                <input type="text" name="contrat_reference" class="form-control"
                                    value="{{ old('contrat_reference') }}" placeholder="Ex: CT-2026-045">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label form-label-custom">Date de fin de contrat</label>
                                <input type="date" name="contrat_date_fin" class="form-control"
                                    value="{{ old('contrat_date_fin') }}">
                                <div class="form-text fs-8 text-muted mt-1">À laisser vide pour un contrat à durée
                                    indéterminée (CDI).</div>
                            </div>



                            <div class="col-md-4">
                                <label class="form-label form-label-custom">Salaire de base</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="salaire_base" class="form-control"
                                        value="{{ old('salaire_base') }}" placeholder="0.00">
                                    <span class="input-group-text fw-bold fs-8">FCFA</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ACTIONS STICKY --}}
            <div class="modal-footer">
                <div class="form-actions-sticky d-flex justify-content-end gap-2">
                    <a href="{{ route('list_agents') }}" class="btn btn-cancel-rh d-inline-flex align-items-center gap-1"
                        style="min-width: 200px; background-color:gray; color:white ; border-color:#033f1f">
                        <i class="bx bx-x fs-5"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-submit-rh d-inline-flex align-items-center gap-1"
                        style="min-width: 200px; background-color:#033f1f; color:white">
                        <i class="bx bx-save fs-5"></i> Enregistrer l'agent
                    </button>
                </div>
            </div>


        </form>

    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const direction = document.getElementById('direction_id');
        const departement = document.getElementById('departement_id');
        const service = document.getElementById('service_id');
        const superieur = document.getElementById('superieur_id');
        const poste = document.getElementById('poste_id');

        const oldDirection = direction?.dataset.old || '';
        const oldDepartement = departement?.dataset.old || '';
        const oldService = service?.value || service?.dataset.old || '';
        const oldSuperieur = superieur?.dataset.old || '';
        const oldPoste = poste?.dataset.old || '';

        let directionId = oldDirection;
        let departementId = oldDepartement;

        function resetSelect(select, placeholder) {
            if (!select) return;
            select.disabled = true;
            select.innerHTML = '';
            const option = document.createElement('option');
            option.value = '';
            option.textContent = placeholder;
            option.selected = true;
            option.disabled = true;
            select.appendChild(option);
        }

        function fillSelect(select, items, options = {}) {
            if (!select) return;
            const {
                valueKey = 'id',
                    labelFn = item => item.libelle,
                    placeholder = '-- Sélectionner --',
                    preselect = null
            } = options;

            select.disabled = false;
            select.innerHTML = '';

            const placeholderOption = document.createElement('option');
            placeholderOption.value = '';
            placeholderOption.textContent = placeholder;
            placeholderOption.disabled = true;
            if (preselect === null || preselect === undefined || preselect === '') {
                placeholderOption.selected = true;
            }
            select.appendChild(placeholderOption);

            items.forEach(function(item) {
                const option = document.createElement('option');
                option.value = item[valueKey];
                option.textContent = labelFn(item);
                if (preselect !== null && preselect !== undefined && String(item[valueKey]) === String(
                        preselect)) {
                    option.selected = true;
                }
                select.appendChild(option);
            });
        }

        async function chargerDepartements(directionId, preselectDepartement = null) {
            resetSelect(departement, "-- Choisir une direction d'abord --");
            resetSelect(superieur, "-- Choisir un département d'abord --");
            if (!directionId) return;
            resetSelect(departement, "Chargement...");

            try {
                const response = await fetch(
                    `{{ url('parametres/direction') }}/${directionId}/departements`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                if (!response.ok) throw new Error(`Erreur HTTP : ${response.status}`);
                const departements = await response.json();
                fillSelect(departement, departements, {
                    labelFn: (d) => d.libelle,
                    placeholder: '-- Sélectionner --',
                    preselect: preselectDepartement
                });
            } catch (error) {
                console.error('Erreur lors du chargement des départements :', error);
                resetSelect(departement, "Erreur de chargement, réessayez");
            }
        }

        async function chargerService(departementId, preselectService = null) {
            if (!service) return;
            service.value = '';
            if (!departementId) return;

            try {
                const response = await fetch(
                    `{{ url('parametres/departement') }}/${departementId}/services`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                if (!response.ok) throw new Error(`Erreur HTTP : ${response.status}`);
                const services = await response.json();

                if (preselectService && services.some(s => String(s.id) === String(preselectService))) {
                    service.value = preselectService;
                } else if (services.length > 0) {
                    service.value = services[0].id;
                } else {
                    service.value = '';
                }
            } catch (error) {
                console.error('Erreur lors du chargement du service :', error);
                service.value = '';
            }
        }

        async function chargerSuperieurs(directionId, departementId, preselectSuperieur = null) {
            if (!superieur) return;
            if (!directionId || !departementId) {
                resetSelect(superieur, "-- Choisir un département d'abord --");
                return;
            }
            resetSelect(superieur, "Chargement...");

            try {
                const response = await fetch(`{{ url('parametres/service') }}/${directionId}/agents`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (!response.ok) throw new Error(`Erreur HTTP : ${response.status}`);
                const agents = await response.json();

                if (!agents.length) {
                    fillSelect(superieur, [], {
                        labelFn: () => '',
                        placeholder: '-- Aucun supérieur disponible --'
                    });
                    return;
                }
                fillSelect(superieur, agents, {
                    labelFn: (agent) => `${agent.nom} ${agent.prenom}`,
                    placeholder: '-- Sélectionner un supérieur --',
                    preselect: preselectSuperieur
                });
            } catch (error) {
                console.error('Erreur lors du chargement des supérieurs :', error);
                resetSelect(superieur, "Erreur de chargement, réessayez");
            }
        }

        async function chargerPostes(departementId, preselectPoste = null) {
            if (!poste) return;
            resetSelect(poste, "-- Choisir un département d'abord --");
            if (!departementId) return;
            resetSelect(poste, 'Chargement...');

            try {
                const response = await fetch(
                    `{{ url('parametres/poste') }}/${departementId}/departements`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                if (!response.ok) throw new Error(`Erreur HTTP : ${response.status}`);
                const postes = await response.json();

                fillSelect(poste, postes, {
                    labelFn: (p) => p.libelle,
                    placeholder: '-- Sélectionner --',
                    preselect: preselectPoste
                });
            } catch (error) {
                console.error('Erreur lors du chargement des postes :', error);
                resetSelect(poste, 'Erreur de chargement, réessayez');
            }
        }

        if (direction) {
            direction.addEventListener('change', async function() {
                directionId = this.value;
                resetSelect(departement, "-- Choisir une direction d'abord --");
                resetSelect(superieur, "-- Choisir un département d'abord --");
                if (service) service.value = '';
                await chargerDepartements(directionId);
            });
        }

        if (departement) {
            departement.addEventListener('change', async function() {
                departementId = this.value;
                directionId = direction ? direction.value : '';
                resetSelect(superieur, "-- Chargement du supérieur --");
                if (service) service.value = '';

                if (!departementId) {
                    resetSelect(superieur, "-- Choisir un département d'abord --");
                    return;
                }

                await chargerService(departementId);
                await chargerSuperieurs(directionId, departementId);
                await chargerPostes(departementId);
            });
        }

        async function restaurerAnciennesValeurs() {
            if (!oldDirection) return;
            directionId = oldDirection;
            await chargerDepartements(oldDirection, oldDepartement);
            if (!oldDepartement) return;
            departementId = oldDepartement;
            await chargerService(oldDepartement, oldService);
            await chargerSuperieurs(oldDirection, oldDepartement, oldSuperieur);
            await chargerPostes(oldDepartement, oldPoste);
        }

        restaurerAnciennesValeurs();

        const typeContrat = document.querySelector('select[name="type_contrat"]');
        const contratDateFin = document.querySelector('input[name="contrat_date_fin"]');

        function handleContratDateFin222() {
            if (!typeContrat || !contratDateFin) return;
            if (typeContrat.value === 'cdi') {
                contratDateFin.value = '';
                contratDateFin.readOnly = true;
            } else {
                contratDateFin.readOnly = false;
            }
        }

        function handleContratDateFin() {
            if (!typeContrat || !contratDateFin) return;

            if (typeContrat.value === 'cdi') {
                contratDateFin.value = '';
                contratDateFin.readOnly = true;
                contratDateFin.disabled = true; // Grise et désactive l'interaction
            } else {
                contratDateFin.readOnly = false;
                contratDateFin.disabled = false; // Réactive le champ
            }
        }


        if (typeContrat) {
            typeContrat.addEventListener('change', handleContratDateFin);
            handleContratDateFin();
        }
    });
</script>
