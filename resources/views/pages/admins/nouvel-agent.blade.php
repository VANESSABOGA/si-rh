@extends('layouts.main')

@push('styles')
<style>
    .fonction-info {
        border: 1px solid #dde3df;
        border-radius: 6px;
        padding: .55rem .75rem;
        background: #f7f9f8;
    }

    :root {
        --yako-green: #033f1f;
        --yako-green-dark: #012411;
        --yako-green-light: #e8f2ec;
        --yako-gold: #F9B233;
        --yako-border: #e2e8f0;
    }

    .page-header-icon {
        width: 48px; height: 48px; border-radius: 12px;
        background: var(--yako-green);
        color: #fff; display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; box-shadow: 0 4px 12px rgba(3, 63, 31, 0.2);
    }

    .card-rh-section {
        border: 1px solid var(--yako-border); border-radius: 16px;
        box-shadow: 0 2px 4px rgba(3, 63, 31, 0.04);
        background-color: #fff; overflow: hidden;
    }

    .rh-card-header {
        background-color: #fff; border-bottom: 1px solid var(--yako-border);
        padding: 1rem 1.5rem;
    }

    .rh-card-header h6 {
        color: var(--yako-green-dark); font-weight: 700; font-size: 0.95rem;
        margin: 0; display: flex; align-items: center; gap: 0.5rem;
    }

    .rh-card-header h6 i { color: var(--yako-gold); font-size: 1.2rem; }

    .form-label-custom {
        font-weight: 600; font-size: 0.825rem; color: #334155; margin-bottom: 0.4rem;
    }

    .form-control, .form-select {
        border-radius: 8px; border: 1px solid #cbd5e1;
        padding: 0.55rem 0.85rem; font-size: 0.9rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--yako-green);
        box-shadow: 0 0 0 3px rgba(3, 63, 31, 0.12);
    }

    .input-group-text {
        border-radius: 8px 0 0 8px; border: 1px solid #cbd5e1;
        background-color: #f8fafc; color: #64748b;
    }

    .input-group .form-control {
        border-top-left-radius: 0; border-bottom-left-radius: 0;
    }

    .alert-info-rh {
        background-color: var(--yako-green-light);
        border: 1px solid rgba(3, 63, 31, 0.15);
        color: var(--yako-green-dark); border-radius: 12px;
    }

    .btn-submit-rh {
        background-color: var(--yako-green); color: #fff; border: none;
        font-weight: 600; font-size: 0.9rem; border-radius: 10px;
        padding: 10px 24px; box-shadow: 0 4px 12px rgba(3, 63, 31, 0.2);
        transition: all 0.2s ease;
    }

    .btn-submit-rh:hover {
        color: #fff;
        box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
    }

    .btn-cancel-rh {
        background-color: #fff; color: #64748b; border: 1px solid #cbd5e1;
        font-weight: 600; font-size: 0.9rem; border-radius: 10px; padding: 10px 20px;
    }

    .form-actions-sticky {
        position: sticky; bottom: 0;
        background: rgba(255, 255, 255, 0.95);
        border-top: 1px solid var(--yako-border); padding: 14px 0;
        margin-top: 2rem; z-index: 100;
    }

    /* Feedback visuel auto-sélection poste */
    .select-auto-filled {
        border-color: #10b981 !important;
        background-color: #ecfdf5 !important;
        transition: all 0.3s ease;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">

    {{-- En-tête --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon"><i class='bx bx-user-plus'></i></div>
            <div>
                <h4 class="fw-bold text-dark mb-0">Créer un nouvel agent</h4>
                <p class="text-muted small mb-0">Saisie des informations d'embauche</p>
            </div>
        </div>
        <a href="{{ route('list_agents') }}" class="btn btn-cancel-rh"
           style="background-color:#F9B233; color:white; border:none;">
            <i class='bx bx-arrow-back'></i> Retour à la liste
        </a>
    </div>

    {{-- Notifications --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4">
            <i class="bx bx-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mb-0 ps-3 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('admins.agents.store') }}" method="POST">
        @csrf

        <div class="alert alert-info-rh p-3 d-flex align-items-start gap-3 mb-4">
            <i class="bx bx-info-circle fs-4 flex-shrink-0 mt-1" style="color: var(--yako-green);"></i>
            <div class="fs-7">
                <strong>Note :</strong> Un compte utilisateur sera automatiquement créé pour cet agent.
                Il pourra compléter son profil depuis son espace.
            </div>
        </div>

        <div class="d-flex flex-column gap-4">

            {{-- ============ SECTION 1 : IDENTITÉ ============ --}}
            <div class="card card-rh-section">
                <div class="card-header rh-card-header">
                    <h6><i class="bx bx-id-card"></i> Identité de l'agent</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label form-label-custom">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="nom" class="form-control" value="{{ old('nom') }}"
                                   placeholder="Ex: KOUASSI" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label form-label-custom">Prénom <span class="text-danger">*</span></label>
                            <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}"
                                   placeholder="Ex: Jean-Paul" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Matricule <span class="text-danger">*</span></label>
                            <input type="text" name="matricule" class="form-control" value="{{ old('matricule') }}"
                                   minlength="3" maxlength="15" placeholder="Ex: AGT-00123" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Email professionnel <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                       placeholder="prenom.nom@yakoafricassur.com" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Téléphone <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bx bx-phone"></i></span>
                                <input type="tel" name="telephone" class="form-control" minlength="10" maxlength="10"
                                       value="{{ old('telephone') }}" placeholder="0700000000" required>
                            </div>
                        </div>

                        {{-- Lieu de service --}}
                        <div class="col-md-6">
                            <label class="form-label form-label-custom">
                                Lieu de service <span class="text-danger">*</span>
                            </label>
                            <select name="lieu_service" id="lieu_service" class="form-select" required>
                                <option value="" selected disabled>-- Sélectionner un lieu --</option>
                                @foreach ([
                                    'siege_woodin'   => 'Siège (Woodin)',
                                    'immeuble_mali'  => 'Immeuble Mali',
                                    'a_constant'     => 'À Constant',
                                    'agence_yako'    => 'Agence Yako',
                                    'autres'         => 'Autres',
                                ] as $val => $label)
                                    <option value="{{ $val }}" @selected(old('lieu_service') == $val)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Précisez si "Autres" --}}
                        <div class="col-md-6 d-none" id="lieu_service_autre_wrap">
                            <label class="form-label form-label-custom">
                                Précisez le lieu <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="lieu_service_autre" id="lieu_service_autre"
                                   class="form-control" value="{{ old('lieu_service_autre') }}"
                                   placeholder="Ex: Agence Bouaké">
                        </div>

                    </div>
                </div>
            </div>

            {{-- ============ SECTION 2 : CONTRAT ============ --}}
            <div class="card card-rh-section">
                <div class="card-header rh-card-header">
                    <h6><i class="bx bx-file"></i> Conditions de contrat</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label form-label-custom">
                                Type de contrat <span class="text-danger">*</span>
                            </label>
                            <select name="type_contrat" id="type_contrat" class="form-select" required>
                                <option value="" selected disabled>-- Sélectionner --</option>
                                @foreach (['cdi', 'cdd', 'stage', 'consultant', 'prestataire'] as $type)
                                    <option value="{{ $type }}" @selected(old('type_contrat') == $type)>
                                        {{ strtoupper($type) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label form-label-custom">
                                Date d'embauche <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="date_embauche" class="form-control"
                                   value="{{ old('date_embauche', date('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Référence du contrat</label>
                            <input type="text" name="contrat_reference" class="form-control"
                                   value="{{ old('contrat_reference') }}" placeholder="Ex: CT-2026-045">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Date de fin de contrat</label>
                            <input type="date" name="contrat_date_fin" id="contrat_date_fin"
                                   class="form-control" value="{{ old('contrat_date_fin') }}">
                            <div class="form-text fs-8 text-muted mt-1">
                                <i class="bx bx-info-circle"></i> Vide = CDI.
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Salaire de base</label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="salaire_base" class="form-control"
                                       value="{{ old('salaire_base') }}" placeholder="0.00">
                                <span class="input-group-text fw-bold fs-8">FCFA</span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Lieu de travail (contrat)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bx bx-map-pin"></i></span>
                                <input type="text" name="lieu_travail" class="form-control"
                                       value="{{ old('lieu_travail') }}" placeholder="Ex: Abidjan - Plateau">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Début de période d'essai</label>
                            <input type="date" name="periode_essai_debut" class="form-control"
                                   value="{{ old('periode_essai_debut') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Fin de période d'essai</label>
                            <input type="date" name="periode_essai_fin" class="form-control"
                                   value="{{ old('periode_essai_fin') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label form-label-custom">
                                Statut du contrat <span class="text-danger">*</span>
                            </label>
                            <select name="statut" class="form-select" required>
                                @foreach (['actif' => 'Actif', 'en_attente' => 'En attente', 'termine' => 'Terminé'] as $val => $label)
                                    <option value="{{ $val }}" @selected(old('statut', 'actif') == $val)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============ SECTION 3 : AFFECTATION INITIALE ============ --}}
            @php
                $groupesRangs = [
                    'Direction générale' => ['PDG', 'DG', 'DGA'],
                    'Direction'          => ['DIRECTEUR', 'DIRECTEUR_ADJOINT'],
                    'Encadrement'        => ['CHEF_DEPARTEMENT', 'CHEF_SERVICE', 'RESPONSABLE', 'SUPERVISEUR'],
                ];
                $codesGroupes = collect($groupesRangs)->flatten()->all();
                $typeRang = fn ($code) => match (true) {
                    in_array($code, ['PDG', 'DG', 'DGA'], true) => 'direction_generale',
                    in_array($code, ['DIRECTEUR', 'DIRECTEUR_ADJOINT'], true) => 'directeur',
                    $code === 'CHEF_DEPARTEMENT' => 'chef_departement',
                    default => 'collaborateur',
                };
            @endphp
            <div class="card card-rh-section">
                <div class="card-header rh-card-header">
                    <h6>
                        <i class="bx bx-buildings"></i>
                        Affectation initiale
                    </h6>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted fs-7 mb-3">
                        La direction filtre les départements, le département filtre les postes.
                        Le supérieur hiérarchique est proposé automatiquement : chef du département,
                        sinon directeur de la direction, sinon Directeur Général. Vous pouvez le modifier.
                    </p>

                    <div class="row g-3">

                        {{-- Catégorie : détermine la fonction (directeur, chef de département…) --}}
                        <div class="col-md-6">
                            <label class="form-label form-label-custom" for="rang_hierarchique_id">Catégorie hiérarchique</label>
                            <select name="rang_hierarchique_id" id="rang_hierarchique_id"
                                class="form-select @error('rang_hierarchique_id') is-invalid @enderror">
                                <option value="" data-type="collaborateur">-- Non définie --</option>
                                @foreach ($groupesRangs as $groupe => $codes)
                                    <optgroup label="{{ $groupe }}">
                                        @foreach ($rangs->whereIn('code', $codes) as $rang)
                                            <option value="{{ $rang->id }}" data-code="{{ $rang->code }}"
                                                data-type="{{ $typeRang($rang->code) }}"
                                                data-libelle="{{ strtoupper(trim($rang->libelle)) }}"
                                                @selected(old('rang_hierarchique_id') == $rang->id)>
                                                {{ $rang->libelle }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                                <optgroup label="Collaborateurs">
                                    @foreach ($rangs->whereNotIn('code', $codesGroupes) as $rang)
                                        <option value="{{ $rang->id }}" data-code="{{ $rang->code }}"
                                            data-type="collaborateur"
                                            data-libelle="{{ strtoupper(trim($rang->libelle)) }}"
                                            @selected(old('rang_hierarchique_id') == $rang->id)>
                                            {{ $rang->libelle }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            </select>
                            @error('rang_hierarchique_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Fonction déduite de la catégorie --}}
                        <div class="col-md-6 d-flex align-items-end">
                            <div id="fonction_info" class="fonction-info w-100">
                                <span class="text-muted small">Fonction :</span>
                                <strong id="fonction_libelle">Collaborateur</strong>
                            </div>
                        </div>

                        {{-- Direction --}}
                        <div class="col-md-4">
                            <label class="form-label form-label-custom" for="direction_id">
                                Direction <span class="text-danger d-none" id="direction_requise">*</span>
                            </label>
                            <select name="direction_id" id="direction_id"
                                class="form-select @error('direction_id') is-invalid @enderror">
                                <option value="">-- Choisir --</option>
                                @foreach ($directions as $d)
                                    <option value="{{ $d->id }}" @selected(old('direction_id') == $d->id)>
                                        {{ $d->libelle }}
                                    </option>
                                @endforeach
                            </select>
                            @error('direction_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Département (filtré par la direction) --}}
                        <div class="col-md-4" id="departement_wrap">
                            <label class="form-label form-label-custom" for="departement_id">
                                Département <span class="text-danger d-none" id="departement_requis">*</span>
                            </label>
                            <select name="departement_id" id="departement_id"
                                class="form-select @error('departement_id') is-invalid @enderror">
                                <option value="">-- Choisir une direction d'abord --</option>
                                @foreach ($departements as $dep)
                                    <option value="{{ $dep->id }}" data-direction="{{ $dep->direction_id }}"
                                        @selected(old('departement_id') == $dep->id)>
                                        {{ $dep->libelle }}
                                    </option>
                                @endforeach
                            </select>
                            @error('departement_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Poste (filtré par le département, sinon par la direction) --}}
                        <div class="col-md-4">
                            <label class="form-label form-label-custom" for="poste_id">
                                Poste
                                <span class="text-success small" id="poste_auto_hint" style="display:none;">
                                    <i class="bx bx-check-circle"></i> sélectionné d'après la catégorie
                                </span>
                            </label>
                            <select name="poste_id" id="poste_id"
                                class="form-select @error('poste_id') is-invalid @enderror">
                                <option value="">-- Non défini --</option>
                                @foreach ($postes as $p)
                                    <option value="{{ $p->id }}"
                                        data-departement="{{ $p->departement_id }}"
                                        data-direction="{{ $p->direction_id ?: $p->departement?->direction_id }}"
                                        data-libelle="{{ strtoupper(trim($p->libelle)) }}"
                                        @selected(old('poste_id') == $p->id)>
                                        {{ $p->libelle }}
                                    </option>
                                @endforeach
                            </select>
                            @error('poste_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Supérieur hiérarchique (proposé, modifiable) --}}
                        <div class="col-md-8">
                            <label class="form-label form-label-custom" for="superieur_id">Supérieur hiérarchique</label>
                            <select name="superieur_id" id="superieur_id"
                                class="form-select @error('superieur_id') is-invalid @enderror">
                                <option value="">-- Proposé automatiquement --</option>
                                @foreach ($superieurs as $s)
                                    <option value="{{ $s->id }}" @selected(old('superieur_id') == $s->id)>
                                        {{ $s->nom }} {{ $s->prenom }} ({{ $s->matricule }}){{ $s->affectationActuelle?->poste ? ' — ' . $s->affectationActuelle->poste->libelle : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text" id="superieur_raison"></div>
                            @error('superieur_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Prise de fonction d'un chef de département / directeur --}}
                        <div class="col-12 d-none" id="responsable_bloc">
                            <div class="alert alert-light border mb-0">
                                <div id="responsable_actuel" class="mb-2"></div>
                                <div class="form-check">
                                    <input type="hidden" name="rattacher_equipe" value="0">
                                    <input class="form-check-input" type="checkbox" name="rattacher_equipe" value="1"
                                        id="rattacher_equipe" @checked(old('rattacher_equipe'))>
                                    <label class="form-check-label" for="rattacher_equipe" id="rattacher_equipe_label">
                                        Rattacher l'équipe à ce nouvel agent
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Actions --}}
        <div class="form-actions-sticky d-flex justify-content-end gap-2">
            <a href="{{ route('list_agents') }}" class="btn btn-cancel-rh">
                <i class="bx bx-x fs-5"></i> Annuler
            </a>
            <button type="submit" class="btn btn-submit-rh">
                <i class="bx bx-save fs-5"></i> Enregistrer l'agent
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ============================================================
    // 1. CDI → désactive la date de fin + sync période d'essai
    // ============================================================
    const typeContrat  = document.getElementById('type_contrat');
    const dateFin      = document.getElementById('contrat_date_fin');
    const dateEmbauche = document.querySelector('input[name="date_embauche"]');
    const essaiDebut   = document.querySelector('input[name="periode_essai_debut"]');
    const essaiFin     = document.querySelector('input[name="periode_essai_fin"]');

    function toggleDateFin() {
        if (!typeContrat || !dateFin) return;
        if (typeContrat.value === 'cdi') {
            dateFin.value = '';
            dateFin.disabled = true;
        } else {
            dateFin.disabled = false;
        }
    }

    function syncEssaiDebut() {
        if (!dateEmbauche || !essaiDebut) return;
        if (!essaiDebut.value && dateEmbauche.value) {
            essaiDebut.value = dateEmbauche.value;
        }
    }

    function syncEssaiFin() {
        if (!essaiDebut || !essaiFin) return;
        essaiFin.min = essaiDebut.value || '';
        if (essaiDebut.value && essaiFin.value && essaiFin.value < essaiDebut.value) {
            essaiFin.value = '';
        }
    }

    typeContrat?.addEventListener('change', toggleDateFin);
    dateEmbauche?.addEventListener('change', () => {
        syncEssaiDebut();
        syncEssaiFin();
    });
    essaiDebut?.addEventListener('change', syncEssaiFin);

    toggleDateFin();
    syncEssaiFin();

    // ============================================================
    // 2. LIEU DE SERVICE : afficher "Précisez" si "Autres"
    // ============================================================
    const lieuService   = document.getElementById('lieu_service');
    const lieuAutreWrap = document.getElementById('lieu_service_autre_wrap');
    const lieuAutreInput = document.getElementById('lieu_service_autre');

    function toggleLieuAutre() {
        if (!lieuService || !lieuAutreWrap) return;

        if (lieuService.value === 'autres') {
            lieuAutreWrap.classList.remove('d-none');
            if (lieuAutreInput) lieuAutreInput.required = true;
        } else {
            lieuAutreWrap.classList.add('d-none');
            if (lieuAutreInput) {
                lieuAutreInput.required = false;
                lieuAutreInput.value = '';
            }
        }
    }

    lieuService?.addEventListener('change', toggleLieuAutre);
    toggleLieuAutre();

    // ============================================================
    // 3. AFFECTATION : catégorie → direction → département → poste → supérieur
    // ============================================================
    const rangSelect     = document.getElementById('rang_hierarchique_id');
    const directionSel   = document.getElementById('direction_id');
    const departementSel = document.getElementById('departement_id');
    const departementWrap = document.getElementById('departement_wrap');
    const posteSelect    = document.getElementById('poste_id');
    const posteHint      = document.getElementById('poste_auto_hint');
    const superieurSel   = document.getElementById('superieur_id');
    const superieurRaison = document.getElementById('superieur_raison');
    const fonctionLibelle = document.getElementById('fonction_libelle');
    const responsableBloc = document.getElementById('responsable_bloc');
    const responsableActuel = document.getElementById('responsable_actuel');
    const rattacherLabel = document.getElementById('rattacher_equipe_label');
    const directionGeneraleId = @json($directionGeneraleId);
    const urlHierarchie = @json(route('nouvel_agent.hierarchie'));

    // Le supérieur a-t-il été choisi à la main ? (on ne l'écrase plus)
    let superieurManuel = !!superieurSel.value;
    superieurSel.addEventListener('change', () => { superieurManuel = !!superieurSel.value; });

    const LIBELLES_FONCTION = {
        direction_generale: 'Direction générale',
        directeur: 'Directeur — dirige une direction',
        chef_departement: 'Chef de département — dirige un département',
        collaborateur: 'Collaborateur',
    };

    function rangChoisi() {
        const opt = rangSelect.options[rangSelect.selectedIndex];
        return { code: opt?.dataset.code || '', type: opt?.dataset.type || 'collaborateur', libelle: opt?.dataset.libelle || '' };
    }

    function filtrerOptions(select, attribut, valeur, placeholder) {
        let selectionValide = false;
        for (const opt of select.options) {
            if (!opt.value) {
                if (placeholder) opt.textContent = placeholder;
                continue;
            }
            const visible = !valeur || opt.dataset[attribut] === String(valeur);
            opt.hidden = !visible;
            opt.disabled = !visible;
            if (visible && opt.selected) selectionValide = true;
        }
        if (!selectionValide) select.value = '';
    }

    function appliquerFonction() {
        const { type } = rangChoisi();
        fonctionLibelle.textContent = LIBELLES_FONCTION[type];

        // Direction générale : direction fixée d'office
        if (type === 'direction_generale' && directionGeneraleId) {
            directionSel.value = directionGeneraleId;
        }

        // Un directeur dirige toute la direction : pas de département
        const sansDepartement = type === 'directeur';
        departementWrap.classList.toggle('d-none', sansDepartement);
        if (sansDepartement) departementSel.value = '';

        document.getElementById('direction_requise').classList.toggle('d-none', !['directeur', 'chef_departement'].includes(type));
        document.getElementById('departement_requis').classList.toggle('d-none', type !== 'chef_departement');
        directionSel.required = ['directeur', 'chef_departement'].includes(type);
        departementSel.required = type === 'chef_departement';
    }

    function filtrerDepartements() {
        filtrerOptions(departementSel, 'direction', directionSel.value,
            directionSel.value ? '-- Choisir --' : "-- Choisir une direction d'abord --");
    }

    function filtrerPostes() {
        if (departementSel.value) {
            filtrerOptions(posteSelect, 'departement', departementSel.value);
        } else {
            filtrerOptions(posteSelect, 'direction', directionSel.value);
        }
    }

    // Poste dont le libellé correspond à la catégorie (ex. « Directeur Général »)
    function posteDepuisCategorie() {
        const { libelle } = rangChoisi();
        posteHint.style.display = 'none';
        if (!libelle || posteSelect.value) return;

        for (const opt of posteSelect.options) {
            if (!opt.disabled && opt.dataset.libelle && opt.dataset.libelle === libelle) {
                posteSelect.value = opt.value;
                posteHint.style.display = 'inline';
                break;
            }
        }
    }

    let requeteEnCours = null;
    async function proposerSuperieur() {
        const params = new URLSearchParams({
            direction_id: directionSel.value || '',
            departement_id: departementSel.value || '',
            rang_hierarchique_id: rangSelect.value || '',
        });

        if (requeteEnCours) requeteEnCours.abort();
        requeteEnCours = new AbortController();

        let data;
        try {
            const reponse = await fetch(urlHierarchie + '?' + params, {
                headers: { 'Accept': 'application/json' },
                signal: requeteEnCours.signal,
            });
            if (!reponse.ok) return;
            data = await reponse.json();
        } catch (e) {
            return;
        }

        // Supérieur conseillé
        if (data.superieur) {
            superieurRaison.textContent = 'Proposé : ' + data.superieur.nom + ' (' + data.superieur.matricule + ') — ' + data.raison + '.';
            if (!superieurManuel) superieurSel.value = data.superieur.id;
        } else {
            superieurRaison.textContent = data.raison;
            if (!superieurManuel) superieurSel.value = '';
        }

        // Prise de tête d'un département ou d'une direction
        const estResponsable = ['chef_departement', 'directeur'].includes(data.type) && rangChoisi().code !== 'DIRECTEUR_ADJOINT';
        const perimetre = data.type === 'directeur' ? 'la direction' : 'le département';
        const duPerimetre = data.type === 'directeur' ? 'de la direction' : 'du département';
        const perimetreChoisi = data.type === 'directeur' ? directionSel.value : departementSel.value;

        if (!estResponsable || !perimetreChoisi) {
            responsableBloc.classList.add('d-none');
            return;
        }

        responsableBloc.classList.remove('d-none');
        responsableActuel.textContent = data.responsable_actuel
            ? 'Responsable actuel ' + duPerimetre + ' : ' + data.responsable_actuel.nom + ' (' + data.responsable_actuel.matricule + '). Pensez à mettre à jour son affectation s\'il est remplacé.'
            : 'Aucun responsable enregistré pour ' + perimetre + '.';

        rattacherLabel.textContent = data.equipe > 0
            ? 'Faire de ce nouvel agent le supérieur des ' + data.equipe + ' collaborateur(s) ' + duPerimetre
            : 'Aucun collaborateur à rattacher pour l\'instant';
        document.getElementById('rattacher_equipe').disabled = data.equipe === 0;
    }

    rangSelect.addEventListener('change', () => {
        appliquerFonction();
        filtrerDepartements();
        filtrerPostes();
        posteDepuisCategorie();
        proposerSuperieur();
    });

    directionSel.addEventListener('change', () => {
        filtrerDepartements();
        filtrerPostes();
        posteDepuisCategorie();
        proposerSuperieur();
    });

    departementSel.addEventListener('change', () => {
        // Le département impose sa direction
        const dep = departementSel.options[departementSel.selectedIndex];
        if (dep?.dataset.direction && directionSel.value !== dep.dataset.direction) {
            directionSel.value = dep.dataset.direction;
        }
        filtrerPostes();
        posteDepuisCategorie();
        proposerSuperieur();
    });

    posteSelect.addEventListener('change', () => { posteHint.style.display = 'none'; });

    // État initial (y compris après une erreur de validation)
    appliquerFonction();
    filtrerDepartements();
    filtrerPostes();
    proposerSuperieur();
});
</script>
@endpush