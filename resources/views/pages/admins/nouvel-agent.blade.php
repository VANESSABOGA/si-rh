@extends('layouts.main')

<style>
    :root {
        --yako-green: #033f1f;
        --yako-green-dark: #012411;
        --yako-green-light: #e8f2ec;
        --yako-gold: #F9B233;
        --yako-border: #e2e8f0;
    }

    .page-header-icon {
        width: 48px; height: 48px; border-radius: 12px;
        background: linear-gradient(135deg, var(--yako-green), var(--yako-green-dark));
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
        color: #fff; transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(3, 63, 31, 0.3);
    }

    .btn-cancel-rh {
        background-color: #fff; color: #64748b; border: 1px solid #cbd5e1;
        font-weight: 600; font-size: 0.9rem; border-radius: 10px; padding: 10px 20px;
    }

    .form-actions-sticky {
        position: sticky; bottom: 0;
        background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(8px);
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

            {{-- ============ SECTION 3 : AFFECTATION INITIALE (OPTIONNEL) ============ --}}
            <div class="card card-rh-section">
                <div class="card-header rh-card-header">
                    <h6>
                        <i class="bx bx-buildings"></i>
                        Affectation initiale
                        <span class="badge bg-secondary-subtle text-secondary ms-2 fs-8">Optionnel</span>
                    </h6>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted fs-7 mb-3">
                        <i class="bx bx-info-circle"></i>
                        Ces informations peuvent être complétées plus tard depuis la fiche de l'agent.
                        <strong>Astuce :</strong> si la catégorie correspond à un poste existant (ex: PDG, DG),
                        le poste est automatiquement sélectionné.
                    </p>
                    <div class="row g-3">

                        {{-- Catégorie --}}
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Catégorie hiérarchique</label>
                            <select name="rang_hierarchique_id" id="rang_hierarchique_id" class="form-select">
                                <option value="">-- Non définie --</option>
                                @foreach ($rangs as $rang)
                                    <option value="{{ $rang->id }}"
                                        data-libelle="{{ strtoupper(trim($rang->libelle)) }}"
                                        @selected(old('rang_hierarchique_id') == $rang->id)>
                                        {{ $rang->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Direction --}}
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Direction</label>
                            <select name="direction_id" class="form-select">
                                <option value="">-- Non définie --</option>
                                @foreach ($directions as $d)
                                    <option value="{{ $d->id }}" @selected(old('direction_id') == $d->id)>
                                        {{ $d->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Poste --}}
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">
                                Poste
                                <span class="text-success small" id="poste_auto_hint" style="display:none;">
                                    <i class="bx bx-check-circle"></i> Auto-sélectionné
                                </span>
                            </label>
                            <select name="poste_id" id="poste_id" class="form-select">
                                <option value="">-- Non défini --</option>
                                @foreach ($postes as $p)
                                    <option value="{{ $p->id }}"
                                        data-libelle="{{ strtoupper(trim($p->libelle)) }}"
                                        @selected(old('poste_id') == $p->id)>
                                        {{ $p->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Supérieur --}}
                        <div class="col-md-6">
                            <label class="form-label form-label-custom">Supérieur hiérarchique</label>
                            <select name="superieur_id" class="form-select">
                                <option value="">-- Aucun --</option>
                                @foreach ($superieurs as $s)
                                    <option value="{{ $s->id }}" @selected(old('superieur_id') == $s->id)>
                                        {{ $s->nom }} {{ $s->prenom }} ({{ $s->matricule }})
                                    </option>
                                @endforeach
                            </select>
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

{{-- @push('scripts') --}}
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
    const direction    = document.querySelector('input[name="direction_id"]');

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
    // 3. AUTO-SÉLECTION DU POSTE selon la CATÉGORIE
    // ============================================================
    const rangSelect  = document.getElementById('rang_hierarchique_id');
    const posteSelect = document.getElementById('poste_id');
    const posteHint   = document.getElementById('poste_auto_hint');

    function autoSelectPosteFromRang() {
        if (!rangSelect || !posteSelect) return;

        //verifie si le rang est renseigné et si c'est PDG ou DG ou PDA 
        if (!rangSelect.value) {
            posteHint && (posteHint.style.display = 'none');
            return;
        }
        
        if(rangSelect.value == 11 || rangSelect.value == 12 || rangSelect.value == 13){
            alert(rangSelect.value);

            //disable le select poste
            direction.disabled = true;
            // posteHint && (posteHint.style.display = 'none');


        }
       
        const rangOption  = rangSelect.options[rangSelect.selectedIndex];
        const rangLibelle = (rangOption?.dataset.libelle || '').trim().toUpperCase();

        // alert(rangOption?.dataset.libelle);
        if (!rangLibelle) {
            posteHint && (posteHint.style.display = 'none');
            return;
        }

        // Chercher un poste dont le libellé correspond exactement
        let match = null;
        for (const opt of posteSelect.options) {
            const posteLibelle = (opt.dataset.libelle || '').trim().toUpperCase();
            if (posteLibelle && posteLibelle === rangLibelle) {
                match = opt;
                break;
            }
        }

        if (match) {
            posteSelect.value = match.value;
            posteSelect.classList.add('select-auto-filled');
            if (posteHint) posteHint.style.display = 'inline';

            setTimeout(() => {
                posteSelect.classList.remove('select-auto-filled');
            }, 1500);
        } else {
            posteHint && (posteHint.style.display = 'none');
        }
    }

    rangSelect?.addEventListener('change', autoSelectPosteFromRang);

    // Restauration au chargement (old values)
    if (rangSelect?.value) {
        autoSelectPosteFromRang();
    }
});
</script>
{{-- @endpush --}}