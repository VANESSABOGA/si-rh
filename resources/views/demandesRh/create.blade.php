@extends('layouts.main')

@section('content')
    {{-- ========================================================================
    CSS Scopé — Charte Yako Africa Assurances Vie (#033f1f & #F9B233)
========================================================================= --}}
    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-green-light: rgba(3, 63, 31, 0.05);
            --yako-gold: #F9B233;
            --yako-gold-hover: #e09d20;
            --yako-radius: 14px;
        }

        /* ---- En-tête de page ---- */
        .yako-banner {
            background: linear-gradient(135deg, var(--yako-green) 0%, var(--yako-green-dark) 100%);
            border-radius: var(--yako-radius);
            padding: 2rem;
            color: #ffffff;
            box-shadow: 0 8px 25px rgba(3, 63, 31, 0.15);
        }

        .yako-btn-back {
            color: var(--yako-gold);
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .yako-btn-back:hover {
            color: #ffffff;
            transform: translateX(-3px);
        }

        /* ---- Cartes & Formulaires ---- */
        .yako-card {
            border: 1px solid #e2e8f0;
            border-radius: var(--yako-radius);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            background: #ffffff;
            overflow: hidden;
        }

        .yako-card-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 1.25rem 1.5rem;
        }

        .yako-card-title {
            color: var(--yako-green);
            font-weight: 700;
            margin: 0;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .yako-icon-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--yako-green-light);
            color: var(--yako-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        /* Form Controls */
        .form-label {
            color: #1e293b;
            font-size: 0.875rem;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1.5px solid #cbd5e1;
            padding: 0.65rem 0.9rem;
            font-size: 0.9rem;
            transition: all 0.2s ease-in-out;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--yako-green);
            box-shadow: 0 0 0 0.25rem rgba(3, 63, 31, 0.12);
        }

        /* Zone Upload */
        .dropzone-box {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 2.5rem 1.5rem;
            background-color: #f8fafc;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .dropzone-box:hover {
            border-color: var(--yako-gold);
            background-color: rgba(249, 178, 51, 0.04);
        }

        .dropzone-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: rgba(249, 178, 51, 0.15);
            color: var(--yako-gold-hover);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
        }

        /* ---- Boutons ---- */
        .btn-yako-gold {
            background-color: var(--yako-gold);
            color: var(--yako-green);
            font-weight: 700;
            border: none;
            border-radius: 8px;
            padding: 0.7rem 1.75rem;
            box-shadow: 0 4px 10px rgba(249, 178, 51, 0.3);
            transition: all 0.2s ease;
        }

        .btn-yako-gold:hover {
            background-color: var(--yako-gold-hover);
            color: var(--yako-green);
            transform: translateY(-1px);
        }

        .btn-yako-outline {
            border: 1.5px solid #cbd5e1;
            color: #64748b;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.7rem 1.5rem;
            background: #ffffff;
        }

        .btn-yako-outline:hover {
            background: #f1f5f9;
            color: #334155;
        }
    </style>

    <div class="page-content py-3">

        <div class="container-fluid">

            {{-- En-tête Yako --}}
            <div class="yako-banner mb-4">
                <a href="{{ route('mes-demandes-rh.index') }}"
                    class="yako-btn-back text-decoration-none d-inline-flex align-items-center mb-3">
                    <i class="ri-arrow-left-line me-1 fs-5"></i> Retour à mes demandes
                </a>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <h2 class="fw-bold text-white mb-1">Nouvelle Demande RH</h2>
                        <p class="text-white-50 mb-0 fs-6">Soumettez votre besoin aux équipes des Ressources Humaines</p>
                    </div>
                    <div>
                        <span class="badge bg-white text-dark px-3 py-2 rounded-pill shadow-sm fw-semibold">
                            <i class="ri-shield-check-fill me-1" style="color: var(--yako-gold);"></i> E-Service RH
                        </span>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">

                {{-- <div class="col-xl-9"> --}}

                {{--  --}}
                <form action="{{ route('mes-demandes-rh.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="row">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-12">
                                    {{-- 1. SELECTION DU TYPE --}}
                                    <div class="card yako-card mb-4">
                                        <div class="card-header yako-card-header">
                                            <h5 class="yako-card-title">
                                                {{-- <span class="yako-icon-box"><i class="ri-file-list-3-line"></i></span> --}}
                                                Type de prestation requise
                                            </h5>
                                        </div>

                                        <div class="card-body p-4">
                                            <label for="type_demande_id" class="form-label fw-semibold">
                                                Nature de la demande <span class="text-danger">*</span>
                                            </label>

                                            <select name="type_demande_id" id="type_demande_id"
                                                class="form-select form-select-lg @error('type_demande_id') is-invalid @enderror"
                                                required>
                                                <option value="">-- Veuillez choisir le type de document/service --
                                                </option>
                                                @foreach ($types as $type)
                                                    <option value="{{ $type->id }}" data-code="{{ $type->code }}"
                                                        {{ old('type_demande_id') == $type->id ? 'selected' : '' }}>
                                                        {{ $type->libelle }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            @error('type_demande_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    {{-- 3. PIÈCES JOINTES --}}
                                    <div class="card yako-card mb-4">
                                        <div class="card-header yako-card-header">
                                            <h5 class="yako-card-title">
                                                {{-- <span class="yako-icon-box"><i class="ri-attachment-line"></i></span> --}}
                                                Document(s) Justificatif(s)
                                            </h5>
                                        </div>

                                        <div class="card-body p-4">
                                            <div class="dropzone-box"
                                                onclick="document.getElementById('pieces_jointes').click();">
                                                <div class="dropzone-icon mb-2">
                                                    <i class="ri-upload-cloud-2-line"></i>
                                                </div>
                                                <h6 class="fw-bold text-dark mb-1">Glissez-déposez vos fichiers ou <span
                                                        style="color: var(--yako-green);">Parcourir</span></h6>
                                                <p class="text-muted small mb-0">Formats acceptés : PDF, JPG, PNG (Taille
                                                    max : 5 Mo
                                                    par fichier)</p>

                                                <input type="file" name="pieces_jointes[]" id="pieces_jointes"
                                                    class="d-none" multiple onchange="updateFileList(this)">
                                            </div>

                                            {{-- Zone de prévisualisation des fichiers choisis --}}
                                            <div id="file-list-preview" class="mt-3 d-flex flex-column gap-2"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-12">
                                    {{-- 2. INFORMATIONS GÉNÉRALES --}}
                                    <div class="card yako-card mb-4">
                                        <div class="card-header yako-card-header">
                                            <h5 class="yako-card-title">
                                                {{-- <span class="yako-icon-box"><i class="ri-draft-line"></i></span> --}}
                                                Détails &amp; Explications
                                            </h5>
                                        </div>

                                        <div class="card-body p-4">

                                            {{-- Objet --}}
                                            <div class="mb-4">
                                                <label class="form-label fw-semibold">
                                                    Objet <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" name="objet" value="{{ old('objet') }}"
                                                    class="form-control @error('objet') is-invalid @enderror"
                                                    placeholder="Ex : Demande d'attestation de travail pour dossier bancaire"
                                                    required>

                                                @error('objet')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Description --}}
                                            <div class="mb-4">
                                                <label class="form-label fw-semibold">
                                                    Description / Motif détaillé <span class="text-danger">*</span>
                                                </label>
                                                <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                                                    placeholder="Veuillez apporter des précisions sur votre requête..." required>{{ old('description') }}</textarea>

                                                @error('description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Dynamic Fields --}}
                                            <div id="champs-specifiques">

                                                {{-- Attestation --}}
                                                <div class="type-fields d-none" data-type="attestation_travail">
                                                    <div class="alert alert-warning border-0 d-flex align-items-center gap-2 text-dark rounded-3"
                                                        style="background-color: rgba(249, 178, 51, 0.15);">
                                                        <i class="ri-information-fill fs-5"
                                                            style="color: var(--yako-gold-hover);"></i>
                                                        <span class="fs-7">Veuillez spécifier l'organisme ou l'usage prévu
                                                            de
                                                            cette
                                                            attestation.</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Usage de l'attestation</label>
                                                        <input type="text" name="usage_attestation"
                                                            value="{{ old('usage_attestation') }}" class="form-control"
                                                            placeholder="Ex : Banque, Ambassade, Démarche administrative...">
                                                    </div>
                                                </div>

                                                {{-- Bulletins de paie --}}
                                                <div class="type-fields d-none" data-type="bulletins_paie">
                                                    <div class="p-3 bg-light rounded-3 border">
                                                        <label class="form-label fw-semibold text-dark mb-2">Période
                                                            concernée</label>
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label text-muted small">Mois</label>
                                                                <select name="mois" class="form-select">
                                                                    <option value="">Sélectionner le mois</option>
                                                                    @for ($i = 1; $i <= 12; $i++)
                                                                        <option value="{{ $i }}"
                                                                            {{ old('mois') == $i ? 'selected' : '' }}>
                                                                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                                                        </option>
                                                                    @endfor
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label text-muted small">Année</label>
                                                                <select name="annee" class="form-select">
                                                                    @for ($annee = now()->year; $annee >= now()->year - 5; $annee--)
                                                                        <option value="{{ $annee }}"
                                                                            {{ old('annee', now()->year) == $annee ? 'selected' : '' }}>
                                                                            {{ $annee }}
                                                                        </option>
                                                                    @endfor
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Courrier administratif --}}
                                                <div class="type-fields d-none" data-type="courrier_administratif">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Destinataire /
                                                            Organisme</label>
                                                        <input type="text" name="destinataire"
                                                            value="{{ old('destinataire') }}" class="form-control"
                                                            placeholder="Nom complet de l'administration ou entité destinataire">
                                                    </div>
                                                </div>

                                                {{-- Autre --}}
                                                <div class="type-fields d-none" data-type="autre">
                                                    <div class="alert alert-secondary border-0 fs-7 m-0">
                                                        <i class="ri-question-line me-1"></i> Pour toute autre demande
                                                        spécifique,
                                                        assurez-vous d'avoir détaillé la nature exacte du besoin ci-dessus.
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    {{-- ACTIONS --}}
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-5">
                                        <a href="{{ route('mes-demandes-rh.index') }}" class="btn btn-yako-outline">
                                            <i class="ri-close-line me-1"></i> Annuler
                                        </a>
                                        <button type="submit" class="btn btn-yako-gold">
                                            <i class="ri-send-plane-fill me-1"></i> Soumettre la demande
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>

                {{-- </div> --}}

            </div>

        </div>

    </div>

    {{-- @push('scripts') --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('type_demande_id');
            const fields = document.querySelectorAll('.type-fields');

            function afficherChamps() {
                const option = select.options[select.selectedIndex];
                const code = option ? option.dataset.code : null;

                // alert(option.value);

                fields.forEach(function(field) {
                    field.classList.add('d-none');
                    if (field.dataset.type === code) {
                        field.classList.remove('d-none');
                    }
                });
            }

            select.addEventListener('change', afficherChamps);
            afficherChamps();
        });

        // Affichage dynamique des fichiers téléversés
        function updateFileList(input) {
            const previewContainer = document.getElementById('file-list-preview');
            previewContainer.innerHTML = '';

            if (input.files.length > 0) {
                Array.from(input.files).forEach((file, index) => {
                    const item = document.createElement('div');
                    item.className =
                        'd-flex align-items-center justify-content-between p-2 bg-light rounded border fs-7';
                    item.innerHTML = `
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-file-text-line text-primary fs-6"></i>
                    <span class="fw-medium text-dark">${file.name}</span>
                    <small class="text-muted">(${(file.size / 1024 / 1024).toFixed(2)} MB)</small>
                </div>
                <span class="badge bg-success-subtle text-success">Prêt</span>
            `;
                    previewContainer.appendChild(item);
                });
            }
        }
    </script>
    {{-- @endpush --}}
@endsection
