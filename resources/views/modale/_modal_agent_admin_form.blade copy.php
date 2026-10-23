{{-- ============================================================
    $agent   : instance Agent ou null (création)
    $modalId : identifiant unique de la modale
============================================================= --}}

@php
    $estModification = isset($agent) && $agent !== null;

    $contact = $estModification ? $agent->contacts : null;
    $urgence = $estModification ? $agent->urgences->first() : null;

    $affectationActuelle = $estModification
        ? $agent->affectations->firstWhere('date_fin', null) ?? $agent->affectations->first()
        : null;

    $contratActuel = $estModification
        ? $agent->contrats->firstWhere('statut', 'actif') ?? $agent->contrats->first()
        : null;
@endphp

<!-- CSS Scopé Modale RH avec vos couleurs : #033f1f (Principale) & #F9B233 (Secondaire) -->
<style>
    .rh-modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.18);
        overflow: hidden;
        background-color: #f8fafc;
    }
    .rh-modal-header {
        background: linear-gradient(135deg, #033f1f 0%, #012411 100%);
        color: #ffffff;
        padding: 1.25rem 1.75rem;
        border-bottom: 2px solid #F9B233;
    }
    .rh-header-icon {
        width: 44px;
        height: 44px;
        background: rgba(249, 178, 51, 0.15);
        border: 1px solid rgba(249, 178, 51, 0.4);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        color: #F9B233;
    }
    .rh-nav-tabs {
        border-bottom: 2px solid #e2e8f0;
        gap: 0.5rem;
    }
    .rh-nav-tabs .nav-link {
        border: none;
        color: #64748b;
        font-weight: 600;
        padding: 0.6rem 1rem;
        border-radius: 8px 8px 0 0;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    .rh-nav-tabs .nav-link:hover {
        color: #033f1f;
        background-color: #f1f5f9;
    }
    .rh-nav-tabs .nav-link.active {
        color: #033f1f;
        background: transparent;
        border-bottom: 3px solid #033f1f;
    }
    .rh-card-section {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .rh-card-title {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #033f1f;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .rh-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.35rem;
    }
    .rh-input-group .input-group-text {
        background-color: #f8fafc;
        border-color: #cbd5e1;
        color: #033f1f;
    }
    .rh-input-group .form-control,
    .rh-input-group .form-select {
        border-color: #cbd5e1;
        font-size: 0.9rem;
    }
    .rh-input-group .form-control:focus,
    .rh-input-group .form-select:focus {
        border-color: #033f1f;
        box-shadow: 0 0 0 3px rgba(3, 63, 31, 0.15);
    }
    .rh-summary-card {
        background: linear-gradient(135deg, #f0f7f3 0%, #e1efe7 100%);
        border: 1px solid #a3d9b8;
        border-radius: 10px;
        padding: 1rem;
    }
    .btn-rh-primary {
        background-color: #033f1f;
        color: #ffffff;
        border: 1px solid #033f1f;
        transition: all 0.2s ease;
    }
    .btn-rh-primary:hover,
    .btn-rh-primary:focus {
        background-color: #022914;
        border-color: #022914;
        color: #ffffff;
    }
    .badge-secondary-rh {
        background-color: #F9B233;
        color: #033f1f;
        font-weight: 700;
    }
</style>

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rh-modal-content">

            <form action="{{ $estModification ? route('admins.agents.update', $agent->id) : route('admins.agents.store') }}" method="POST">
                @csrf
                @if ($estModification)
                    @method('PUT')
                @endif

                {{-- ============================================================
                    HEADER PREMIUM
                ============================================================= --}}
                <div class="modal-header rh-modal-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rh-header-icon">
                            <i class="bx {{ $estModification ? 'bx-edit-alt' : 'bx-user-plus' }}"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-white mb-0">
                                {{ $estModification ? "Modification du profil Agent" : 'Création de fiche Agent' }}
                            </h5>
                            <small class="text-white-50">
                                {{ $estModification ? 'Mise à jour des informations personnelles et administratives' : 'Renseignez les informations pour ajouter un nouveau collaborateur' }}
                            </small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge badge-secondary-rh px-2 py-1">
                            {{ $estModification ? 'Édition' : 'Nouveau' }}
                        </span>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                </div>

                {{-- ============================================================
                    BODY WITH TABS
                ============================================================= --}}
                <div class="modal-body p-4">

                    <!-- Navigation par onglets -->
                    <ul class="nav rh-nav-tabs mb-4" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#{{ $modalId }}_identite" type="button">
                                <i class="bx bx-user me-1"></i> Identité
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#{{ $modalId }}_contact" type="button">
                                <i class="bx bx-phone me-1"></i> Contact
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#{{ $modalId }}_urgence" type="button">
                                <i class="bx bx-first-aid me-1"></i> Urgence
                            </button>
                        </li>
                        @unless ($estModification)
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#{{ $modalId }}_affectation" type="button">
                                    <i class="bx bx-briefcase me-1"></i> Affectation & Contrat
                                </button>
                            </li>
                        @endunless
                    </ul>

                    <div class="tab-content">

                        {{-- ============================================================
                            IDENTITÉ
                        ============================================================= --}}
                        <div class="tab-pane fade show active" id="{{ $modalId }}_identite">

                            @unless ($estModification)
                                <div class="rh-card-section border-0 shadow-sm mb-3" style="background-color: #f0f7f3;">
                                    <div class="rh-card-title" style="color: #033f1f;">
                                        <i class="bx bx-link-alt"></i> Rattachement Système
                                    </div>
                                    <div class="col-12">
                                        <label class="rh-label">Compte utilisateur associé <span class="text-danger">*</span></label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-user-circle"></i></span>
                                            <select name="user_id" class="form-select" required>
                                                <option value="">-- Sélectionner un compte --</option>
                                                @foreach ($utilisateursDisponibles as $utilisateur)
                                                    <option value="{{ $utilisateur->id }}" @selected(old('user_id') == $utilisateur->id)>
                                                        {{ $utilisateur->name }} ({{ $utilisateur->email }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <small class="text-muted fs-7 mt-1 d-block">
                                            <i class="bx bx-info-circle me-1"></i>Seuls les comptes non encore rattachés à un agent apparaissent ici.
                                        </small>
                                    </div>
                                </div>
                            @endunless

                            <!-- Section Infos Générales -->
                            <div class="rh-card-section">
                                <div class="rh-card-title">
                                    <i class="bx bx-id-card"></i> Informations Générales
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="rh-label">Nom <span class="text-danger">*</span></label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-user"></i></span>
                                            <input type="text" name="nom" class="form-control" value="{{ old('nom', $agent->nom ?? '') }}" required placeholder="Ex: DUPONT">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="rh-label">Prénom <span class="text-danger">*</span></label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-user"></i></span>
                                            <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $agent->prenom ?? '') }}" required placeholder="Ex: Jean">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="rh-label">Identifiant agent <span class="text-danger">*</span></label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-key"></i></span>
                                            <input type="text" name="identifiant_agent" class="form-control" value="{{ old('identifiant_agent', $agent->identifiant_agent ?? '') }}" required placeholder="Ex: AGT-2025-01">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="rh-label">Matricule <span class="text-danger">*</span></label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-barcode"></i></span>
                                            <input type="text" name="matricule" class="form-control" value="{{ old('matricule', $agent->matricule ?? '') }}" required placeholder="Ex: MAT-0098">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section État Civil & Statut -->
                            <div class="rh-card-section">
                                <div class="rh-card-title">
                                    <i class="bx bx-body"></i> État Civil & Administrative
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="rh-label">Sexe</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-male-female"></i></span>
                                            <select name="sexe" class="form-select">
                                                <option value="">-- Non spécifié --</option>
                                                <option value="M" @selected(old('sexe', $agent->sexe ?? '') === 'M')>Masculin</option>
                                                <option value="F" @selected(old('sexe', $agent->sexe ?? '') === 'F')>Féminin</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="rh-label">Date de naissance</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-calendar"></i></span>
                                            <input type="date" name="date_naissance" class="form-control" value="{{ old('date_naissance', optional($agent->date_naissance ?? null)->format('Y-m-d')) }}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="rh-label">Statut</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-toggle-left"></i></span>
                                            <select name="statut" class="form-select fw-semibold">
                                                <option value="actif" @selected(old('statut', $agent->statut ?? 'actif') === 'actif') class="text-success">● Actif</option>
                                                <option value="inactif" @selected(old('statut', $agent->statut ?? '') === 'inactif') class="text-danger">● Inactif</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="rh-label">Lieu de naissance</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-map-pin"></i></span>
                                            <input type="text" name="lieu_naissance" class="form-control" value="{{ old('lieu_naissance', $agent->lieu_naissance ?? '') }}" placeholder="Ville / Pays">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="rh-label">Nationalité</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-flag"></i></span>
                                            <input type="text" name="nationalite" class="form-control" value="{{ old('nationalite', $agent->nationalite ?? '') }}" placeholder="Ex: Ivoirienne">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="rh-label">Situation familiale</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-heart"></i></span>
                                            <input type="text" name="situation_familiale" class="form-control" value="{{ old('situation_familiale', $agent->situation_familiale ?? '') }}" placeholder="Ex: Célibataire, Marié(e), etc.">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- ============================================================
                            CONTACT
                        ============================================================= --}}
                        <div class="tab-pane fade" id="{{ $modalId }}_contact">

                            <div class="rh-card-section">
                                <div class="rh-card-title">
                                    <i class="bx bx-envelope"></i> Téléphones & Emails
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="rh-label">Téléphone professionnel</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-phone-call"></i></span>
                                            <input type="text" name="telephone_pro" class="form-control" value="{{ old('telephone_pro', $contact->telephone_pro ?? '') }}" placeholder="+225 07 00 00 00">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="rh-label">Téléphone personnel</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-mobile-alt"></i></span>
                                            <input type="text" name="telephone_perso" class="form-control" value="{{ old('telephone_perso', $contact->telephone_perso ?? '') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="rh-label">WhatsApp</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bxl-whatsapp"></i></span>
                                            <input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $contact->whatsapp ?? '') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6"></div>

                                    <div class="col-md-6">
                                        <label class="rh-label">Email professionnel</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                            <input type="email" name="email_pro" class="form-control" value="{{ old('email_pro', $contact->email_pro ?? '') }}" placeholder="pro@entreprise.com">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="rh-label">Email personnel</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-at"></i></span>
                                            <input type="email" name="email_perso" class="form-control" value="{{ old('email_perso', $contact->email_perso ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="rh-card-section">
                                <div class="rh-card-title">
                                    <i class="bx bx-home"></i> Adresse Résidentielle
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="rh-label">Ville</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-building-house"></i></span>
                                            <input type="text" name="ville" class="form-control" value="{{ old('ville', $contact->ville ?? '') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="rh-label">Commune</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-map"></i></span>
                                            <input type="text" name="commune" class="form-control" value="{{ old('commune', $contact->commune ?? '') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="rh-label">Adresse / Quartier</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-street-view"></i></span>
                                            <input type="text" name="adresse" class="form-control" value="{{ old('adresse', $contact->adresse ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- ============================================================
                            URGENCE
                        ============================================================= --}}
                        <div class="tab-pane fade" id="{{ $modalId }}_urgence">

                            <div class="rh-card-section border-danger border-opacity-25">
                                <div class="rh-card-title text-danger">
                                    <i class="bx bx-error-circle"></i> Personne à prévenir en cas d'urgence
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="rh-label">Nom du contact</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-user"></i></span>
                                            <input type="text" name="urgence_nom" class="form-control" value="{{ old('urgence_nom', $urgence->nom ?? '') }}" placeholder="Nom & Prénoms">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="rh-label">Téléphone</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-phone"></i></span>
                                            <input type="text" name="urgence_telephone" class="form-control" value="{{ old('urgence_telephone', $urgence->telephone ?? '') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="rh-label">Lien de parenté</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-group"></i></span>
                                            <input type="text" name="urgence_lien_parente" class="form-control" value="{{ old('urgence_lien_parente', $urgence->lien_parente ?? '') }}" placeholder="Ex: Époux(se), Parent, Frère">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="rh-label">Adresse du contact</label>
                                        <div class="input-group rh-input-group">
                                            <span class="input-group-text"><i class="bx bx-map-pin"></i></span>
                                            <input type="text" name="urgence_adresse" class="form-control" value="{{ old('urgence_adresse', $urgence->adresse ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- ============================================================
                            AFFECTATION & CONTRAT — création uniquement
                        ============================================================= --}}
                        @unless ($estModification)

                            <div class="tab-pane fade" id="{{ $modalId }}_affectation">

                                <div class="rh-card-section">
                                    <div class="rh-card-title">
                                        <i class="bx bx-sitemap"></i> Structure Organisationnelle
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="rh-label">Direction <span class="text-danger">*</span></label>
                                            <div class="input-group rh-input-group">
                                                <span class="input-group-text"><i class="bx bx-building"></i></span>
                                                <select name="direction_id" class="form-select" required>
                                                    <option value="">-- Sélectionner --</option>
                                                    @foreach ($directionsListe as $d)
                                                        <option value="{{ $d->id }}" @selected(old('direction_id') == $d->id)>
                                                            {{ $d->libelle }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="rh-label">Département <span class="text-danger">*</span></label>
                                            <div class="input-group rh-input-group">
                                                <span class="input-group-text"><i class="bx bx-category"></i></span>
                                                <select name="departement_id" class="form-select" required>
                                                    <option value="">-- Sélectionner --</option>
                                                    @foreach ($departementsListe as $dep)
                                                        <option value="{{ $dep->id }}" @selected(old('departement_id') == $dep->id)>
                                                            {{ $dep->libelle }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="rh-label">Service</label>
                                            <div class="input-group rh-input-group">
                                                <span class="input-group-text"><i class="bx bx-grid-alt"></i></span>
                                                <select name="service_id" class="form-select">
                                                    <option value="">-- Sélectionner --</option>
                                                    @foreach ($servicesListe as $s)
                                                        <option value="{{ $s->id }}" @selected(old('service_id') == $s->id)>
                                                            {{ $s->libelle }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="rh-label">Poste <span class="text-danger">*</span></label>
                                            <div class="input-group rh-input-group">
                                                <span class="input-group-text"><i class="bx bx-badge-check"></i></span>
                                                <select name="poste_id" class="form-select" required>
                                                    <option value="">-- Sélectionner --</option>
                                                    @foreach ($postesListe as $p)
                                                        <option value="{{ $p->id }}" @selected(old('poste_id') == $p->id)>
                                                            {{ $p->libelle }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="rh-label">Supérieur hiérarchique</label>
                                            <div class="input-group rh-input-group">
                                                <span class="input-group-text"><i class="bx bx-user-voice"></i></span>
                                                <select name="superieur_id" class="form-select">
                                                    <option value="">-- Aucun --</option>
                                                    @foreach ($superieursListe as $sup)
                                                        <option value="{{ $sup->id }}" @selected(old('superieur_id') == $sup->id)>
                                                            {{ $sup->nom }} {{ $sup->prenom }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="rh-card-section">
                                    <div class="rh-card-title">
                                        <i class="bx bx-file"></i> Termes du Contrat
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="rh-label">Date d'embauche <span class="text-danger">*</span></label>
                                            <div class="input-group rh-input-group">
                                                <span class="input-group-text"><i class="bx bx-calendar-event"></i></span>
                                                <input type="date" name="date_embauche" class="form-control" value="{{ old('date_embauche') }}" required>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="rh-label">Type de contrat <span class="text-danger">*</span></label>
                                            <div class="input-group rh-input-group">
                                                <span class="input-group-text"><i class="bx bx-detail"></i></span>
                                                <select name="type_contrat" class="form-select" required>
                                                    <option value="">-- Sélectionner --</option>
                                                    @foreach (['cdi', 'cdd', 'stage', 'consultant', 'prestataire'] as $type)
                                                        <option value="{{ $type }}" @selected(old('type_contrat') === $type)>
                                                            {{ strtoupper($type) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="rh-label">Référence contrat</label>
                                            <div class="input-group rh-input-group">
                                                <span class="input-group-text"><i class="bx bx-hash"></i></span>
                                                <input type="text" name="contrat_reference" class="form-control" value="{{ old('contrat_reference') }}" placeholder="Ex: CTR-2025-001">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="rh-label">Date de fin de contrat</label>
                                            <div class="input-group rh-input-group">
                                                <span class="input-group-text"><i class="bx bx-calendar-x"></i></span>
                                                <input type="date" name="contrat_date_fin" class="form-control" value="{{ old('contrat_date_fin') }}">
                                            </div>
                                            <small class="text-muted fs-7">Laisser vide si CDI</small>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="rh-label">Salaire de base</label>
                                            <div class="input-group rh-input-group">
                                                <span class="input-group-text"><i class="bx bx-money"></i></span>
                                                <input type="number" step="0.01" name="salaire_base" class="form-control" value="{{ old('salaire_base') }}" placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        @endunless

                    </div>

                    {{-- ============================================================
                        RAPPEL AFFECTATION/CONTRAT ACTUELS — modification uniquement
                    ============================================================= --}}
                    @if ($estModification)
                        <div class="rh-summary-card mt-3">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <span class="text-muted fs-7 d-block">Affectation Actuelle</span>
                                    <strong style="color: #033f1f;">
                                        <i class="bx bx-building me-1" style="color: #F9B233;"></i>
                                        {{ $affectationActuelle?->direction?->libelle ?? '-' }}
                                        <span class="text-muted mx-1">/</span>
                                        <i class="bx bx-badge-check me-1" style="color: #F9B233;"></i>
                                        {{ $affectationActuelle?->poste?->libelle ?? '-' }}
                                    </strong>
                                </div>
                                <div class="text-end">
                                    <span class="text-muted fs-7 d-block">Contrat Actuel</span>
                                    <span class="badge me-1" style="background-color: #033f1f; color: #ffffff;">
                                        {{ $contratActuel?->type_contrat ? strtoupper($contratActuel->type_contrat) : '-' }}
                                    </span>
                                    <small class="text-muted">
                                        depuis {{ optional($contratActuel?->date_debut)->format('d/m/Y') ?? '-' }}
                                    </small>
                                </div>
                            </div>
                            <hr class="my-2 border-success opacity-25">
                            <small class="text-muted d-flex align-items-center gap-1 fs-7">
                                <i class="bx bx-info-circle" style="color: #033f1f;"></i>
                                La modification de l'affectation ou du contrat s'effectue via une action dédiée.
                            </small>
                        </div>
                    @endif

                </div>

                {{-- ============================================================
                    FOOTER
                ============================================================= --}}
                <div class="modal-footer bg-light px-4 py-3 border-top">
                    <button type="button" class="btn btn-outline-secondary px-4 radius-8" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-rh-primary px-4 radius-8 fw-semibold">
                        <i class="bx {{ $estModification ? 'bx-check-circle' : 'bx-plus-circle' }} me-1"></i>
                        {{ $estModification ? 'Enregistrer les modifications' : "Créer l'agent" }}
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>