@extends('layouts.onboarding')

@section('content')
    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-green-light: #f4f7f5;
            --yako-gold: #F9B233;
            --yako-gold-hover: #e09d20;
            --yako-radius: 16px;
        }

        .page-content {
            background-color: var(--yako-green-light);
            min-height: 100vh;
        }

        .card-yako {
            border-radius: var(--yako-radius);
            border: 1px solid rgba(3, 63, 31, 0.08);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        }

        .btn-yako-primary {
            background-color: var(--yako-green);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 12px 28px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-yako-primary:hover,
        .btn-yako-primary:focus {
            background-color: var(--yako-green-dark);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(3, 63, 31, 0.2);
        }

        .text-yako-green {
            color: var(--yako-green) !important;
        }

        /* Stepper UX */
        .stepper-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .badge-yako-step {
            background-color: var(--yako-green);
            color: #ffffff;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(3, 63, 31, 0.2);
        }

        .badge-yako-step-disabled {
            background-color: #ffffff;
            color: #adb5bd;
            border: 2px solid #e9ecef;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .stepper-line {
            height: 3px;
            background-color: #e9ecef;
            flex-grow: 1;
            margin: 0 15px;
            position: relative;
            top: -12px;
        }

        .stepper-line-progress {
            height: 100%;
            width: 50%;
            background-color: var(--yako-green);
            border-radius: 2px;
        }

        /* Form Sections */
        .section-block {
            background-color: #ffffff;
            border: 1px solid #edf2f7;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .section-header-badge {
            background-color: #F9B233;
            color: var(--yako-green);
            font-weight: 700;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 6px 12px;
            border-radius: 20px;
        }

        .form-label {
            font-size: 0.875rem;
            color: #4a5568;
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #cbd5e0;
            padding: 10px 14px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--yako-green);
            box-shadow: 0 0 0 3px rgba(3, 63, 31, 0.12);
        }

        /* Avatar Upload Container */
        .avatar-upload-box {
            border: 2px dashed #cbd5e0;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            background-color: #f8fafc;
            transition: border-color 0.2s ease;
        }

        .avatar-upload-box:hover {
            border-color: var(--yako-green);
        }

        .avatar-preview {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>

    <div class="page-content py-5">
        <div class="container-fluid px-5 mx-auto" style="max-width: 840px;">

            {{-- Stepper d'onboarding --}}
            <div class="d-flex align-items-center justify-content-center mb-5 px-4">
                <div class="stepper-item">
                    <span class="badge-yako-step">1</span>
                    <span class="fw-bold small mt-2 text-yako-green">Mon profil</span>
                </div>

                <div class="stepper-line">
                    <div class="stepper-line-progress"></div>
                </div>

                <div class="stepper-item">
                    <span class="badge-yako-step-disabled">2</span>
                    <span class="fw-medium small mt-2 text-muted">Code de déontologie</span>
                </div>
            </div>

            {{-- Carte Principale --}}
            <div class="card card-yako bg-white">
                <div class="card-body p-4 p-md-5">

                    {{-- En-tête --}}
                    <div class="mb-5 text-center text-md-start border-bottom pb-4">
                        <h2 class="fw-bold text-yako-green mb-2">Bienvenue, {{ $agent->prenom }} 👋</h2>
                        <p class="text-muted mb-0">
                            Avant d'accéder à votre espace, merci de compléter et vérifier vos informations personnelles.
                            Ces données sont nécessaires au suivi de votre dossier RH et en cas d'urgence.
                        </p>
                    </div>

                    {{-- Alert Erreurs globales --}}
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-4 p-3" role="alert">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bx bx-error-circle fs-4 me-2"></i>
                                <strong class="mb-0">Veuillez corriger les erreurs ci-dessous :</strong>
                            </div>
                            <ul class="mb-0 ps-4 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('onboarding.profil.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Section 1 : Coordonnées --}}
                        <div class="section-block">
                            <div class="d-flex align-items-center mb-4">
                                <span class="section-header-badge text-uppercase me-3">Étape 1</span>
                                <h5 class="text-yako-green fw-bold mb-0">Coordonnées & Contact</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-medium">Email professionnel <span class="text-danger">*</span></label>
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $agent->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="telephone_pro" class="form-label fw-medium">Téléphone professionnel <span class="text-danger">*</span></label>
                                    <input type="tel" id="telephone_pro" name="telephone_pro"
                                        class="form-control @error('telephone_pro') is-invalid @enderror"
                                        value="{{ old('telephone_pro', $agent->contacts->telephone_pro ?? '') }}" required>
                                    @error('telephone_pro')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="telephone_perso" class="form-label fw-medium">Téléphone personnel</label>
                                    <input type="tel" id="telephone_perso" name="telephone_perso"
                                        class="form-control @error('telephone_perso') is-invalid @enderror"
                                        value="{{ old('telephone_perso', $agent->contacts->telephone_perso ?? '') }}">
                                </div>

                                <div class="col-md-6">
                                    <label for="whatsapp" class="form-label fw-medium">Numéro WhatsApp</label>
                                    <input type="tel" id="whatsapp" name="whatsapp"
                                        class="form-control @error('whatsapp') is-invalid @enderror"
                                        value="{{ old('whatsapp', $agent->contacts->whatsapp ?? '') }}"
                                        placeholder="+225...">
                                </div>

                                <div class="col-md-8">
                                    <label for="adresse" class="form-label fw-medium">Adresse postale <span class="text-danger">*</span></label>
                                    <input type="text" id="adresse" name="adresse"
                                        class="form-control @error('adresse') is-invalid @enderror"
                                        value="{{ old('adresse', $agent->contacts->adresse ?? '') }}" required>
                                    @error('adresse')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="ville" class="form-label fw-medium">Ville (où vous residez) <span class="text-danger">*</span></label>
                                    <input type="text" id="ville" name="ville"
                                        class="form-control @error('ville') is-invalid @enderror"
                                        value="{{ old('ville', $agent->contacts->ville ?? '') }}" required>
                                    @error('ville')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="commune" class="form-label fw-medium">Commune (où vous habitez)</label>
                                    <input type="text" id="commune" name="commune"
                                        class="form-control @error('commune') is-invalid @enderror"
                                        value="{{ old('commune', $agent->contacts->commune ?? '') }}">
                                </div>
                            </div>
                        </div>

                        {{-- Section 2 : Photo & Presentation --}}
                        <div class="section-block">
                            <div class="d-flex align-items-center mb-4">
                                <span class="section-header-badge text-uppercase me-3">Étape 2</span>
                                <h5 class="text-yako-green fw-bold mb-0">Identité & Présentation</h5>
                            </div>

                            <div class="row g-4 align-items-center">
                                <div class="col-md-5">
                                    <label class="form-label fw-medium d-block mb-3">Photo de profil</label>
                                    <div class="avatar-upload-box">
                                        <img id="avatarPreview" 
                                             src="{{ $agent->photo ? asset('storage/' . $agent->photo) : 'https://via.placeholder.com/80' }}" 
                                             alt="Aperçu" class="avatar-preview mb-3">
                                        
                                        <input type="file" id="photo" name="photo" accept="image/*"
                                            class="form-control form-control-sm @error('photo') is-invalid @enderror"
                                            onchange="previewImage(event)">
                                        <div class="form-text mt-2 fs-7">JPG, PNG (max. 2 Mo)</div>
                                        @error('photo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-7">
                                    <label for="about_me" class="form-label fw-medium">À propos de vous</label>
                                    <textarea class="form-control" id="about_me" name="about_me" rows="5" 
                                        placeholder="Décrivez brièvement votre parcours, vos centres d'intérêt...">{{ old('about_me', $agent->about_me) }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Section 3 : Contact d'urgence --}}
                        <div class="section-block">
                            <div class="d-flex align-items-center mb-4">
                                <span class="section-header-badge text-uppercase me-3">Étape 3</span>
                                <h5 class="text-yako-green fw-bold mb-0">Urgence - Personne à prévenir</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label for="urgence_nom" class="form-label fw-medium">Nom complet <span class="text-danger">*</span></label>
                                    <input type="text" id="urgence_nom" name="urgence_nom"
                                        class="form-control @error('urgence_nom') is-invalid @enderror"
                                        value="{{ old('urgence_nom', $agent->urgences->first()->nom ?? '') }}" required>
                                    @error('urgence_nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="urgence_telephone" class="form-label fw-medium">Téléphone <span class="text-danger">*</span></label>
                                    <input type="tel" id="urgence_telephone" name="urgence_telephone"
                                        class="form-control @error('urgence_telephone') is-invalid @enderror"
                                        value="{{ old('urgence_telephone', $agent->urgences->first()->telephone ?? '') }}" required>
                                    @error('urgence_telephone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="urgence_lien_parente" class="form-label fw-medium">Lien de parenté</label>
                                    <select id="urgence_lien_parente" name="urgence_lien_parente"
                                        class="form-select @error('urgence_lien_parente') is-invalid @enderror">
                                        <option value="" disabled {{ old('urgence_lien_parente', $agent->urgences->first()->lien_parente ?? '') == '' ? 'selected' : '' }}>-- Choisir --</option>
                                        <option value="conjoint" {{ old('urgence_lien_parente', $agent->urgences->first()->lien_parente ?? '') == 'conjoint' ? 'selected' : '' }}>Conjoint(e)</option>
                                        <option value="mere" {{ old('urgence_lien_parente', $agent->urgences->first()->lien_parente ?? '') == 'mere' ? 'selected' : '' }}>Mère</option>
                                        <option value="pere" {{ old('urgence_lien_parente', $agent->urgences->first()->lien_parente ?? '') == 'pere' ? 'selected' : '' }}>Père</option>
                                        <option value="enfant" {{ old('urgence_lien_parente', $agent->urgences->first()->lien_parente ?? '') == 'enfant' ? 'selected' : '' }}>Enfant</option>
                                        <option value="frere" {{ old('urgence_lien_parente', $agent->urgences->first()->lien_parente ?? '') == 'frere' ? 'selected' : '' }}>Frère</option>
                                        <option value="soeur" {{ old('urgence_lien_parente', $agent->urgences->first()->lien_parente ?? '') == 'soeur' ? 'selected' : '' }}>Sœur</option>
                                        <option value="autre" {{ old('urgence_lien_parente', $agent->urgences->first()->lien_parente ?? '') == 'autre' ? 'selected' : '' }}>Autre</option>
                                    </select>
                                    @error('urgence_lien_parente')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex justify-content-end pt-3">
                            <button type="submit" class="btn btn-yako-primary shadow-sm">
                                Continuer <i class="bx bx-right-arrow-alt ms-1"></i>
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

    {{-- Script optionnel pour prévisualisation d'image --}}
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('avatarPreview');
                output.src = reader.result;
            }
            if(event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
@endsection