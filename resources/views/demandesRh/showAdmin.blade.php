@extends('layouts.main')

@php
    $statut = $demande->statut instanceof \App\Enums\StatutDemandeRh ? $demande->statut->value : (string) $demande->statut;
    $agent = $demande->agent;
    $priorite = $demande->priorite instanceof \App\Enums\PrioriteDemandeRh ? $demande->priorite->value : ($demande->priorite ?? 'normale');
@endphp

{{-- @push('styles') --}}
<style>
    /* ==========================================================================
       CHARTE GRAPHIQUE YAKO
       ========================================================================== */
    :root {
        --yako-primary: #033f1f;
        --yako-primary-hover: #022b15;
        --yako-primary-light: rgba(3, 63, 31, 0.08);
        --yako-secondary: #F9B233;
        --yako-secondary-hover: #e09b1f;
        --yako-secondary-light: rgba(249, 178, 51, 0.15);
        --yako-dark-text: #1E293B;
        --yako-muted: #64748B;
        --yako-bg-soft: #F8FAFC;
    }

    .page-content {
        background-color: var(--yako-bg-soft);
        min-height: 100vh;
    }

    /* Boutons personnalisés Yako */
    .btn-yako-primary {
        background-color: var(--yako-primary);
        color: #ffffff;
        border: none;
        transition: all 0.2s ease-in-out;
    }

    .btn-yako-primary:hover,
    .btn-yako-primary:focus {
        background-color: var(--yako-primary-hover);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(3, 63, 31, 0.25);
    }

    .btn-outline-yako-primary {
        border: 1px solid var(--yako-primary);
        color: var(--yako-primary);
        background-color: transparent;
        transition: all 0.2s ease-in-out;
    }

    .btn-outline-yako-primary:hover {
        background-color: var(--yako-primary);
        color: #ffffff;
    }

    .btn-yako-secondary {
        background-color: var(--yako-secondary);
        color: #1E293B;
        font-weight: 600;
        border: none;
        transition: all 0.2s ease-in-out;
    }

    .btn-yako-secondary:hover {
        background-color: var(--yako-secondary-hover);
        color: #000000;
    }

    /* Custom Cards Yako */
    .card-yako {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        background: #ffffff;
    }

    .card-yako-header {
        background: transparent;
        border-bottom: 1px solid #F1F5F9;
        padding: 1.25rem 1.5rem;
    }

    .card-yako-title {
        color: var(--yako-primary);
        font-weight: 700;
        font-size: 1.1rem;
    }

    /* Avatars stylisés */
    .avatar-yako-primary {
        background-color: var(--yako-primary-light);
        color: var(--yako-primary);
    }

    .avatar-yako-secondary {
        background-color: var(--yako-secondary-light);
        color: #b87400;
    }

    /* Badges de priorité */
    .badge-prio-urgente {
        background-color: #FEE2E2;
        color: #991B1B;
    }

    .badge-prio-haute {
        background-color: var(--yako-secondary-light);
        color: #9A5B00;
    }

    .badge-prio-normale {
        background-color: #F1F5F9;
        color: #475569;
    }

    /* Entêtes d'informations */
    .info-label {
        font-size: 0.785rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--yako-muted);
        font-weight: 600;
    }

    .info-value {
        color: var(--yako-dark-text);
        font-weight: 600;
        font-size: 0.95rem;
    }
</style>
{{-- @endpush --}}

@section('content')
    <div class="page-content py-4">
        <div class="container-fluid">

            {{-- HEADER & ACTIONS DE TÊTE --}}
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3 p-3 rounded-3"
                style="background-color: var(--yako-primary); color: #ffffff;">

                <div>
                    <a href="{{ route('mes-demandes-rh.liste-demandes') }}"
                        class="text-decoration-none fw-semibold small d-inline-flex align-items-center px-3 py-2 rounded-2 btn-yako-secondary">
                        <i class="ri-arrow-left-line me-1"></i>
                        Retour à la liste des demandes
                    </a>

                    <div class="d-flex align-items-center gap-3 mt-3 flex-wrap">
                        <h2 class="fw-bold mb-0 text-white">
                            {{ $demande->reference }}
                        </h2>

                        @include('partials.status', ['statut' => $statut])

                        @if ($priorite === 'urgente')
                            <span class="badge badge-prio-urgente px-3 py-2 rounded-pill">
                                <i class="ri-alarm-warning-line me-1"></i> Urgente
                            </span>
                        @elseif ($priorite === 'haute')
                            <span class="badge badge-prio-haute px-3 py-2 rounded-pill">
                                <i class="ri-arrow-up-line me-1"></i> Priorité haute
                            </span>
                        @else
                            <span class="badge badge-prio-normale px-3 py-2 rounded-pill">
                                <i class="ri-checkbox-blank-circle-line me-1"></i> Priorité normale
                            </span>
                        @endif
                    </div>

                    <p class="mb-0 mt-2 small text-white-50">
                        <strong class="text-white">
                            {{ $demande->typeDemande->libelle ?? 'Demande RH' }}
                        </strong>
                        <span class="mx-2">•</span>
                        Créée le {{ $demande->created_at?->format('d/m/Y à H:i') }}
                    </p>
                </div>

                @if ($statut !== 'cloturee')
                    <button type="button" class="btn btn-light shadow-sm px-3 py-2 fw-semibold" data-bs-toggle="modal"
                        data-bs-target="#modalAffectation">
                        <i class="ri-user-settings-line me-1"></i>
                        {{ $demande->traitePar ? 'Réaffecter le dossier' : 'Affecter un gestionnaire' }}
                    </button>
                @endif
            </div>

            {{-- ALERTES ET NOTIFICATIONS --}}
            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                    <i class="ri-checkbox-circle-fill text-success fs-5 me-2"></i>
                    <div><strong>Succès :</strong> {{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                    <i class="ri-error-warning-fill text-danger fs-5 me-2"></i>
                    <div><strong>Erreur :</strong> {{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                    <strong class="d-flex align-items-center">
                        <i class="ri-error-warning-line me-2"></i>
                        Veuillez corriger les erreurs suivantes :
                    </strong>
                    <ul class="mb-0 mt-2 ps-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4">

                {{-- COLONNE PRINCIPALE (GAUCHE) --}}
                <div class="col-xl-8">

                    {{-- INFORMATIONS SUR LA DEMANDE --}}
                    <div class="card card-yako mb-4">
                        <div class="card-yako-header">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3">
                                    <div class="avatar-title avatar-yako-primary rounded-circle">
                                        <i class="ri-file-list-3-line fs-5"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="card-yako-title mb-0">Informations sur la demande</h5>
                                    <small class="text-muted">Données enregistrées lors du dépôt</small>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="info-label mb-1">Référence</div>
                                    <div class="info-value">{{ $demande->reference }}</div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-label mb-1">Type de demande</div>
                                    <div class="info-value">{{ $demande->typeDemande->libelle ?? '-' }}</div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-label mb-1">Date de soumission</div>
                                    <div class="info-value">
                                        {{ $demande->date_demande?->format('d/m/Y à H:i') ?? $demande->created_at?->format('d/m/Y à H:i') }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-label mb-1">Dernière mise à jour</div>
                                    <div class="info-value">{{ $demande->updated_at?->format('d/m/Y à H:i') }}</div>
                                </div>

                                <div class="col-12">
                                    <hr class="my-2 border-light">
                                </div>

                                <div class="col-12">
                                    <div class="info-label mb-1">Objet</div>
                                    <div class="info-value text-dark fs-6">{{ $demande->objet }}</div>
                                </div>

                                <div class="col-12">
                                    <div class="info-label mb-2">Description / Motif</div>
                                    <div class="p-3 rounded-3 bg-light border-0">
                                        {!! nl2br(e($demande->description)) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- COLLABORATEUR DEMANDEUR --}}
                    <div class="card card-yako mb-4">
                        <div class="card-yako-header">
                            <div class="d-flex align-items-center justify-content-between w-100">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3">
                                        <div class="avatar-title avatar-yako-secondary rounded-circle">
                                            <i class="ri-user-3-line fs-5"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h5 class="card-yako-title mb-0">Collaborateur demandeur</h5>
                                        <small class="text-muted">Profil et rattachement administratif</small>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <div class="info-label mb-1">Matricule</div>
                                    <div class="info-value">
                                        <span class="badge bg-warning text-dark border px-3 py-2">
                                            {{ $agent->matricule ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            @if ($agent)
                                <div class="row g-3">
                                    <div class="col-md-5">
                                        <div class="info-label mb-1">Nom & Prénoms</div>
                                        <div class="info-value">
                                            {{ $agent->nom ?? '' }} {{ $agent->prenoms ?? ($agent->prenom ?? '') }}
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="info-label mb-1">Email</div>
                                        <div class="info-value text-lowercase">
                                            {{ $agent->email ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="info-label mb-1">Téléphone</div>
                                        <div class="info-value">
                                            {{ $agent->contacts->telephone_pro ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <hr class="my-1 border-light">
                                    </div>

                                    <div class="col-md-4">
                                        <div class="info-label mb-1">Direction</div>
                                        <div class="info-value">
                                            {{ $agent->affectationActuelle->direction->libelle ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="info-label mb-1">Département</div>
                                        <div class="info-value">
                                            {{ $agent->affectationActuelle->departement->libelle ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="info-label mb-1">Service</div>
                                        <div class="info-value">
                                            {{ $agent->affectationActuelle->service->libelle ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="info-label mb-1">Poste occupé</div>
                                        <div class="info-value">
                                            {{ $agent->affectationActuelle->poste->libelle ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="info-label mb-1">Supérieur hiérarchique</div>
                                        <div class="info-value">
                                            @if ($agent->affectationActuelle->superieur)
                                                {{ $agent->affectationActuelle->superieur->nom ?? '' }}
                                                {{ $agent->affectationActuelle->superieur->prenom ?? '' }} -
                                                {{ $agent->affectationActuelle->superieur->matricule ?? '' }}
                                            @else
                                                <span class="text-muted fw-normal">Non défini</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="info-label mb-1">Statut professionnel</div>
                                        <div class="info-value">
                                            {{ $agent->statut ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-warning bg-warning-subtle border-0 mb-0 d-flex align-items-center">
                                    <i class="ri-information-line me-2 fs-5"></i>
                                    <span>Les informations complètes du demandeur ne sont pas rattachées à ce dossier.</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- HISTORIQUE DES ACTIONS --}}
                    <div class="card card-yako mb-4">
                        <div class="card-yako-header">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3">
                                    <div class="avatar-title avatar-yako-primary rounded-circle">
                                        <i class="ri-history-line fs-5"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="card-yako-title mb-0">Historique & Traçabilité</h5>
                                    <small class="text-muted">Chronologie du traitement de la demande</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            @include('partials.timeline', [
                                'historiques' => $demande->historiques ?? collect(),
                            ])
                        </div>
                    </div>

                    {{-- PIÈCES JOINTES & TRANSMISSION DE DOCUMENTS --}}
                    <div class="card card-yako mb-4">
                        <div class="card-yako-header">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3">
                                    <div class="avatar-title avatar-yako-secondary rounded-circle">
                                        <i class="ri-attachment-2 fs-5"></i>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="card-yako-title mb-0">Documents & Pièces jointes</h5>
                                    <small class="text-muted">Échanges de fichiers relatifs au dossier</small>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            @php
                                $piecesJointes = $demande->piecesJointes ?? collect();
                            @endphp

                            @if ($piecesJointes->count() > 0)
                                <div class="list-group list-group-flush mb-0">
                                    @foreach ($piecesJointes as $piece)
                                        <div class="list-group-item px-0 py-3 border-bottom">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3">
                                                    <div class="avatar-title {{ $piece->depose_par_collaborateur ? 'bg-danger-subtle text-danger' : 'avatar-yako-primary' }} rounded">
                                                        <i class="ri-file-text-line fs-5"></i>
                                                    </div>
                                                </div>

                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1 text-dark fw-semibold">
                                                        {{ $piece->nom_original ?? ($piece->nom ?? 'Document') }}
                                                    </h6>
                                                    <small class="text-muted">
                                                        @if (isset($piece->taille))
                                                            {{ number_format($piece->taille / 1024, 0) }} Ko
                                                        @else
                                                            Fichier
                                                        @endif
                                                        <span class="mx-1">•</span>
                                                        @if ($piece->depose_par_collaborateur ?? true)
                                                            <span class="badge bg-light text-secondary border">Déposé par le collaborateur</span>
                                                        @else
                                                            <span class="badge bg-yako-primary">Transmis par le RH</span>
                                                        @endif
                                                    </small>
                                                </div>

                                                @if (Route::has('mes-demandes-rh.pieces.download'))
                                                    <a href="{{ route('mes-demandes-rh.pieces.download', $piece->uuid) }}"
                                                        class="btn btn-sm btn-outline-success rounded-pill">
                                                        <i class="ri-download-2-line me-1"></i> Télécharger
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4 bg-light rounded-3">
                                    <div class="avatar-md mx-auto mb-2">
                                        <div class="avatar-title bg-white text-muted rounded-circle fs-3 shadow-sm">
                                            <i class="ri-file-forbid-line"></i>
                                        </div>
                                    </div>
                                    <h6 class="fw-semibold text-muted">Aucun document joint</h6>
                                    <p class="text-muted small mb-0">Aucune pièce jointe transmise pour le moment.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- COLONNE DROITE : GESTION & ACTIONS RH --}}
                <div class="col-xl-4">

                    {{-- ÉTAT ACTUEL DU DOSSIER --}}
                    <div class="card card-yako mb-4">
                        <div class="card-body p-4">
                            <h6 class="info-label mb-3">État actuel du dossier</h6>

                            @php
                                $etats = [
                                    'soumise' => [
                                        'icon' => 'ri-send-plane-line',
                                        'bg' => 'info',
                                        'label' => 'Demande soumise',
                                        'desc' => 'En attente de prise en charge',
                                    ],
                                    'a_traiter' => [
                                        'icon' => 'ri-time-line',
                                        'bg' => 'primary',
                                        'label' => 'À traiter',
                                        'desc' => 'Dossier affecté, prêt à traiter',
                                    ],
                                    'en_cours' => [
                                        'icon' => 'ri-loader-4-line',
                                        'bg' => 'warning',
                                        'label' => 'Traitement en cours',
                                        'desc' => 'Instruction RH en cours',
                                    ],
                                    'infos_demandees' => [
                                        'icon' => 'ri-question-line',
                                        'bg' => 'warning',
                                        'label' => 'Infos demandées',
                                        'desc' => 'En attente du collaborateur',
                                    ],
                                    'validee' => [
                                        'icon' => 'ri-checkbox-circle-line',
                                        'bg' => 'success',
                                        'label' => 'Demande validée',
                                        'desc' => 'Prête pour clôture',
                                    ],
                                    'rejetee' => [
                                        'icon' => 'ri-close-circle-line',
                                        'bg' => 'danger',
                                        'label' => 'Demande rejetée',
                                        'desc' => 'Prête pour clôture',
                                    ],
                                    'cloturee' => [
                                        'icon' => 'ri-archive-line',
                                        'bg' => 'secondary',
                                        'label' => 'Demande clôturée',
                                        'desc' => 'Traitement archivé',
                                    ],
                                ];
                                $etat = $etats[$statut] ?? null;
                            @endphp

                            @if ($etat)
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3">
                                        <div class="avatar-title bg-{{ $etat['bg'] }}-subtle text-{{ $etat['bg'] }} rounded-circle fs-5">
                                            <i class="{{ $etat['icon'] }}"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <strong class="text-{{ $etat['bg'] }} d-block">{{ $etat['label'] }}</strong>
                                        <small class="text-muted">{{ $etat['desc'] }}</small>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- GESTIONNAIRE EN CHARGE --}}
                    <div class="card card-yako mb-4">
                        <div class="card-yako-header">
                            <h5 class="card-yako-title mb-0">
                                <i class="ri-user-settings-line me-2"></i> Gestionnaire RH
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            @if ($demande->traitePar)
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3">
                                        <div class="avatar-title avatar-yako-primary rounded-circle">
                                            <i class="ri-user-line"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <strong class="text-dark d-block">
                                            {{ $demande->traitePar->nom ?? '' }} {{ $demande->traitePar->prenoms ?? '' }}
                                        </strong>
                                        <span class="text-muted small">En charge du dossier</span>
                                    </div>
                                </div>
                            @else
                                <div class="text-muted small d-flex align-items-center">
                                    <i class="ri-information-line me-2 fs-5 text-warning"></i>
                                    Aucun gestionnaire affecté pour le moment.
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- INFORMATIONS DE DATES / SUIVI --}}
                    <div class="card card-yako mb-4">
                        <div class="card-yako-header">
                            <h5 class="card-yako-title mb-0">
                                <i class="ri-calendar-line me-2"></i> Dates clés
                            </h5>
                        </div>
                        <div class="card-body p-4 small">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted">Pôle RH référent</span>
                                <strong class="text-dark">{{ $demande->typeDemande->service->libelle ?? '-' }}</strong>
                            </div>

                            @if ($demande->date_prise_en_charge)
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted">Prise en charge</span>
                                    <strong class="text-dark">{{ $demande->date_prise_en_charge->format('d/m/Y à H:i') }}</strong>
                                </div>
                            @endif

                            @if ($demande->date_traitement)
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted">Début traitement</span>
                                    <strong class="text-dark">{{ $demande->date_traitement->format('d/m/Y à H:i') }}</strong>
                                </div>
                            @endif

                            @if ($demande->date_cloture)
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Date de clôture</span>
                                    <strong class="text-dark">{{ $demande->date_cloture->format('d/m/Y à H:i') }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- BOUTONS D'ACTION (WORKFLOW RH) --}}
                    <div class="card card-yako mb-4">
                        <div class="card-yako-header">
                            <h5 class="card-yako-title mb-0">
                                <i class="ri-settings-4-line me-2"></i> Action de traitement
                            </h5>
                        </div>

                        <div class="card-body p-4">

                            @if ($statut === 'soumise')
                                <div class="alert alert-info bg-info-subtle border-0 mb-3 small">
                                    <i class="ri-information-line me-1"></i> Prendre en charge le dossier pour commencer l'analyse.
                                </div>
                                <form action="{{ route('demandes-rh.prise-en-charge', $demande->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-info text-white w-100 py-2">
                                        <i class="ri-user-received-line me-1"></i> Prendre en charge
                                    </button>
                                </form>
                            @endif

                            @if ($statut === 'a_traiter')
                                <div class="alert alert-primary bg-primary-subtle border-0 mb-3 small">
                                    <i class="ri-checkbox-circle-line me-1"></i> Dossier pris en charge. Vous pouvez passer en traitement.
                                </div>
                                <form action="{{ route('demandes-rh.mettre-en-cours', $demande->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-primary w-100 py-2">
                                        <i class="ri-play-circle-line me-1"></i> Démarrer le traitement
                                    </button>
                                </form>
                            @endif

                            @if ($statut === 'en_cours')
                                <div class="alert alert-warning bg-warning-subtle border-0 mb-3 small">
                                    <i class="ri-loader-4-line me-1"></i> Traitement en cours. Sélectionnez une action ci-dessous :
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="button" class="btn btn-yako-secondary" data-bs-toggle="modal" data-bs-target="#modalInformations">
                                        <i class="ri-question-line me-1"></i> Demander des infos
                                    </button>

                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalValidation">
                                        <i class="ri-checkbox-circle-line me-1"></i> Valider la demande
                                    </button>

                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalRejet">
                                        <i class="ri-close-circle-line me-1"></i> Rejeter la demande
                                    </button>
                                </div>
                            @endif

                            @if ($statut === 'infos_demandees')
                                <div class="alert alert-warning bg-warning-subtle border-0 mb-3 small">
                                    <i class="ri-time-line me-1"></i> En attente du complément d'information par le collaborateur.
                                </div>

                                @if (!empty($demande->commentaire_rh))
                                    <div class="p-3 bg-light rounded-3 mb-3 small">
                                        <strong class="text-dark d-block mb-1">Dernière note envoyée :</strong>
                                        {!! nl2br(e($demande->commentaire_rh)) !!}
                                    </div>
                                @endif

                                <button type="button" class="btn btn-light text-muted w-100" disabled>
                                    <i class="ri-hourglass-fill me-1"></i> En attente de réponse
                                </button>
                            @endif

                            @if ($statut === 'validee')
                                <div class="text-center py-2">
                                    <i class="ri-checkbox-circle-fill text-success fs-1"></i>
                                    <h6 class="fw-bold text-success mt-1">Demande Validée</h6>
                                    <p class="text-muted small">Toutes les étapes de validation sont validées.</p>
                                </div>
                                <hr class="my-3">
                                <form action="{{ route('demandes-rh.cloturer', $demande->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-dark w-100">
                                        <i class="ri-archive-line me-1"></i> Clôturer le dossier
                                    </button>
                                </form>
                            @endif

                            @if ($statut === 'rejetee')
                                <div class="text-center py-2">
                                    <i class="ri-close-circle-fill text-danger fs-1"></i>
                                    <h6 class="fw-bold text-danger mt-1">Demande Rejetée</h6>
                                </div>

                                @if (!empty($demande->motif_rejet))
                                    <div class="p-3 bg-light rounded-3 mb-3 small border-start border-danger border-3">
                                        <strong class="text-dark d-block mb-1">Motif du rejet :</strong>
                                        {!! nl2br(e($demande->motif_rejet)) !!}
                                    </div>
                                @endif
                                <hr class="my-3">
                                <form action="{{ route('demandes-rh.cloturer', $demande->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-dark w-100">
                                        <i class="ri-archive-line me-1"></i> Clôturer le dossier
                                    </button>
                                </form>
                            @endif

                            @if ($statut === 'cloturee')
                                <div class="text-center py-3">
                                    <i class="ri-archive-line text-secondary fs-1"></i>
                                    <h6 class="fw-bold mt-2 mb-1">Dossier Clôturé</h6>
                                    <p class="text-muted small mb-0">Aucune action ultérieure requise.</p>
                                </div>
                            @endif

                        </div>
                    </div>

                    {{-- NOTE / COMMENTAIRE LIBRE RH --}}
                    @if ($statut !== 'cloturee')
                        <div class="card card-yako">
                            <div class="card-yako-header">
                                <h5 class="card-yako-title mb-0">
                                    <i class="ri-chat-3-line me-2"></i> Ajouter une note ou commentaire interne
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <form action="{{ route('demandes-rh.commentaire', $demande->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <textarea name="commentaire" class="form-control" rows="3"
                                            placeholder="Saisissez une note de suivi interne concernant cette demande..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-info text-white">
                                        <i class="ri-save-line me-1"></i> Enregistrer la note
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                </div>

            </div>

        </div>
    </div>

    {{-- MODALES --}}

    {{-- MODALE : AFFECTATION --}}
    <div class="modal fade" id="modalAffectation" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('demandes-rh.affecter', $demande->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="modal-header bg-yako-primary text-white">
                        <h5 class="modal-title text-white">
                            <i class="ri-user-settings-line me-2"></i> Affecter le dossier
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Sélectionner un gestionnaire RH</label>
                            <select name="gestionnaire_id" class="form-select" required>
                                <option value="">Choisir un gestionnaire...</option>
                                @foreach ($gestionnaires ?? [] as $gestionnaire)
                                    <option value="{{ $gestionnaire->id }}" @selected(optional($demande->traitePar)->id === $gestionnaire->id)>
                                        {{ $gestionnaire->nom }} {{ $gestionnaire->prenoms }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-yako-primary">Confirmer l'affectation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODALE : DEMANDER INFORMATIONS --}}
    <div class="modal fade" id="modalInformations" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('demandes-rh.demander-informations', $demande->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="modal-header bg-yako-secondary text-dark">
                        <h5 class="modal-title fw-bold">
                            <i class="ri-question-line me-2"></i> Demander des informations
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="alert alert-warning bg-warning-subtle border-0 small mb-3">
                            Le collaborateur recevra une notification pour compléter son dossier.
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Explications / Pièces manquantes <span class="text-danger">*</span>
                            </label>
                            <textarea name="commentaire" class="form-control" rows="4" required
                                placeholder="Indiquez précisément ce qui est attendu de l'agent..."></textarea>
                        </div>
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-yako-secondary">Envoyer la demande</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODALE : VALIDATION --}}
    <div class="modal fade" id="modalValidation" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('demandes-rh.valider', $demande->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title text-white">
                            <i class="ri-checkbox-circle-line me-2"></i> Valider la demande
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">
                        <p class="mb-3">Êtes-vous sûr de vouloir approuver cette demande RH ?</p>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Commentaire de validation (optionnel)</label>
                            <textarea name="commentaire" class="form-control" rows="3" placeholder="Remarques éventuelles..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="fichier" class="form-label fw-semibold">Fichier à joindre (facultatif)</label>
                            <input type="file" name="pieces_jointes[]" class="form-control" multiple
                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
                            <div class="form-text">Formats autorisés : PDF, Images, Word, Excel (Max 5Mo/fichier).</div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="confirmVal" required>
                            <label class="form-check-label small" for="confirmVal">
                                Je confirme la validation effective du dossier.
                            </label>
                        </div>
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">Valider la demande</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODALE : REJET --}}
    <div class="modal fade" id="modalRejet" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('demandes-rh.rejeter', $demande->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title text-white">
                            <i class="ri-close-circle-line me-2"></i> Rejeter la demande
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Motif du rejet <span class="text-danger">*</span>
                            </label>
                            <textarea name="motif_rejet" class="form-control" rows="4" required
                                placeholder="Veuillez indiquer clairement le motif de refus..."></textarea>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="confirmRej" required>
                            <label class="form-check-label small" for="confirmRej">
                                Je confirme le rejet de ce dossier RH.
                            </label>
                        </div>
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Rejeter la demande</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
