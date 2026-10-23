<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Réclamation / Suggestion - Yako Africa RH</title>

    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --yako: #033f1f;
            --yako-light: #0b7a42;
            --gold: #f4b400;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #e8f5ee 50%, #033f1f 100%);
            padding-top: 76px;
        }

        .navbar {
            background: rgba(3, 63, 31, .85);
            backdrop-filter: blur(12px);
        }
        .navbar-brand img { height: 45px; }

        .page-head {
            text-align: center;
            color: #fff;
            padding: 50px 15px 20px;
        }
        .page-head h1 { font-weight: 900; font-size: 2.4rem; }
        .page-head p { opacity: .9; max-width: 700px; margin: 10px auto 0; }

        .contact-box {
            background: #fff;
            border-radius: 35px;
            padding: 50px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, .15);
            margin-bottom: 60px;
        }

        .badge-yako {
            background: var(--gold);
            color: var(--yako);
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: 700;
            display: inline-block;
        }

        h2, h5 { color: var(--yako); font-weight: 800; }

        .form-label { font-weight: 600; color: var(--yako); }

        .form-control, .form-select {
            border-radius: 15px;
            padding: 12px 18px;
            border: 1px solid #d9e5de;
            transition: .3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--yako-light);
            box-shadow: 0 0 0 .2rem rgba(11, 122, 66, .15);
        }

        .btn-yako {
            background: var(--yako);
            color: #fff;
            padding: 14px 35px;
            border-radius: 50px;
            font-weight: 700;
            border: none;
            transition: .3s;
        }
        .btn-yako:hover {
            background: #065a30;
            color: #fff;
            transform: translateY(-3px);
        }

        /* Type de demande - cards radio */
        .type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 12px;
        }
        .type-card {
            cursor: pointer;
            border: 2px solid #e3ece7;
            border-radius: 18px;
            padding: 18px 12px;
            text-align: center;
            transition: .25s;
            background: #fff;
        }
        .type-card:hover { border-color: var(--yako-light); }
        .type-card i {
            font-size: 26px;
            color: var(--yako);
            display: block;
            margin-bottom: 8px;
        }
        .type-card span { font-weight: 600; color: var(--yako); font-size: .95rem; }
        input[type="radio"]:checked + .type-card {
            border-color: var(--yako);
            background: #e8f5ee;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(3, 63, 31, .15);
        }

        /* Niveau d'urgence */
        .urgency-group .btn-check:checked + .btn {
            background: var(--yako);
            color: #fff;
            border-color: var(--yako);
        }
        .urgency-group .btn {
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 600;
            border: 1.5px solid #d9e5de;
            color: var(--yako);
            background: #fff;
        }

        /* Infos latérales */
        .info-card {
            background: #f6fbf8;
            border-radius: 20px;
            padding: 22px;
            display: flex;
            gap: 15px;
            align-items: flex-start;
            margin-bottom: 18px;
            transition: .3s;
        }
        .info-card:hover {
            background: #e8f5ee;
            transform: translateX(5px);
        }
        .info-card i { font-size: 26px; color: var(--yako); }
        .info-card h6 { margin: 0; font-weight: 700; color: var(--yako); }
        .info-card small { color: #555; }

        /* Confirmation ticket */
        .ticket-box {
            background: #e8f5ee;
            border-left: 5px solid var(--yako);
            border-radius: 15px;
            padding: 25px;
        }
        .ticket-box .ref {
            font-size: 1.6rem;
            font-weight: 900;
            color: var(--yako);
            letter-spacing: 2px;
        }

        footer {
            background: #033f1f;
            color: #fff;
            padding: 20px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Yako Africa">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Nos services</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('rh.demande') }}">Réclamations</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- EN-TÊTE -->
    <div class="page-head">
        <h1>Réclamation · Suggestion · Signalement</h1>
        <p>
            Exprimez une réclamation, proposez une suggestion ou signalez une situation.
            Votre message est traité confidentiellement par la Direction des Ressources Humaines.
        </p>
    </div>

    <div class="container">
        <div class="contact-box">

            {{-- ✅ ÉCRAN DE CONFIRMATION (ticket généré) --}}
            @if (session('ticket'))
                <div class="ticket-box text-center">
                    <i class="bi bi-check-circle-fill" style="font-size:3rem;color:var(--yako);"></i>
                    <h3 class="mt-3" style="color:var(--yako);font-weight:900;">Demande enregistrée</h3>
                    <p class="mb-2">Conservez précieusement votre numéro de suivi :</p>
                    <div class="ref">{{ session('ticket') }}</div>
                    <p class="mt-3 mb-0 text-muted">
                        Vous recevrez une réponse par e-mail sous <strong>48 heures ouvrées</strong>.
                    </p>
                    <a href="{{ route('rh.demande') }}" class="btn btn-yako mt-4">
                        <i class="bi bi-plus-circle"></i> Nouvelle demande
                    </a>
                </div>
            @else

            <div class="row g-5">

                <!-- FORMULAIRE -->
                <div class="col-lg-7">
                    <span class="badge-yako mb-3">FORMULAIRE RH</span>
                    <h2 class="mb-4">Votre demande</h2>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('rh.demande.send') }}" method="POST"
                          enctype="multipart/form-data" novalidate>
                        @csrf

                        {{-- 1. TYPE DE DEMANDE --}}
                        <label class="form-label mb-3">Type de demande *</label>
                        <div class="type-grid mb-4">
                            <div>
                                <input type="radio" name="type" id="type_reclamation" value="Reclamation"
                                       class="d-none" @checked(old('type') == 'Reclamation') required>
                                <label for="type_reclamation" class="type-card">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                    <span>Réclamation</span>
                                </label>
                            </div>
                            <div>
                                <input type="radio" name="type" id="type_suggestion" value="Suggestion"
                                       class="d-none" @checked(old('type') == 'Suggestion')>
                                <label for="type_suggestion" class="type-card">
                                    <i class="bi bi-lightbulb-fill"></i>
                                    <span>Suggestion</span>
                                </label>
                            </div>
                            <div>
                                <input type="radio" name="type" id="type_probleme" value="Probleme"
                                       class="d-none" @checked(old('type') == 'Probleme')>
                                <label for="type_probleme" class="type-card">
                                    <i class="bi bi-bug-fill"></i>
                                    <span>Signalement</span>
                                </label>
                            </div>
                            <div>
                                <input type="radio" name="type" id="type_autre" value="Autre"
                                       class="d-none" @checked(old('type') == 'Autre')>
                                <label for="type_autre" class="type-card">
                                    <i class="bi bi-three-dots"></i>
                                    <span>Autre</span>
                                </label>
                            </div>
                        </div>
                        @error('type') <div class="text-danger small mb-3">{{ $message }}</div> @enderror

                        <div class="row g-3">

                            {{-- 2. CATÉGORIE --}}
                            <div class="col-md-6">
                                <label for="categorie" class="form-label">Catégorie *</label>
                                <select name="categorie" id="categorie"
                                        class="form-select @error('categorie') is-invalid @enderror" required>
                                    <option value="">-- Choisir --</option>
                                    <option value="Conge"       @selected(old('categorie') == 'Conge')>Congés / Absences</option>
                                    <option value="Paie"        @selected(old('categorie') == 'Paie')>Paie / Rémunération</option>
                                    <option value="Contrat"     @selected(old('categorie') == 'Contrat')>Contrat / Carrière</option>
                                    <option value="Ambiance"    @selected(old('categorie') == 'Ambiance')>Ambiance de travail</option>
                                    <option value="Manager"     @selected(old('categorie') == 'Manager')>Relation avec le manager</option>
                                    <option value="Materiel"    @selected(old('categorie') == 'Materiel')>Matériel / Outils</option>
                                    <option value="Formation"   @selected(old('categorie') == 'Formation')>Formation</option>
                                    <option value="Sante"       @selected(old('categorie') == 'Sante')>Santé / Sécurité</option>
                                    <option value="Autre"       @selected(old('categorie') == 'Autre')>Autre</option>
                                </select>
                                @error('categorie') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- 3. URGENCE --}}
                            <div class="col-md-6">
                                <label class="form-label d-block mb-2">Niveau d'urgence *</label>
                                <div class="urgency-group d-flex flex-wrap gap-2">
                                    <input type="radio" class="btn-check" name="urgence" id="urg_faible"
                                           value="Faible" @checked(old('urgence') == 'Faible') required>
                                    <label class="btn" for="urg_faible">Faible</label>

                                    <input type="radio" class="btn-check" name="urgence" id="urg_moyen"
                                           value="Moyen" @checked(old('urgence', 'Moyen') == 'Moyen')>
                                    <label class="btn" for="urg_moyen">Moyen</label>

                                    <input type="radio" class="btn-check" name="urgence" id="urg_eleve"
                                           value="Eleve" @checked(old('urgence') == 'Eleve')>
                                    <label class="btn" for="urg_eleve">Élevé</label>

                                    <input type="radio" class="btn-check" name="urgence" id="urg_critique"
                                           value="Critique" @checked(old('urgence') == 'Critique')>
                                    <label class="btn" for="urg_critique">Critique</label>
                                </div>
                                @error('urgence') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            {{-- 4. IDENTITÉ (masquée si anonyme) --}}
                            <div class="col-12">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="anonyme"
                                           id="anonyme" value="1" @checked(old('anonyme'))>
                                    <label class="form-check-label fw-semibold" for="anonyme">
                                        <i class="bi bi-incognito"></i>
                                        Envoyer cette demande de manière <strong>anonyme</strong>
                                    </label>
                                </div>
                                <small class="text-muted d-block mb-3">
                                    Si vous choisissez l'anonymat, votre identité ne sera pas transmise aux RH.
                                    Vous ne pourrez pas recevoir de réponse personnalisée.
                                </small>
                            </div>

                            <div class="col-md-6" id="bloc_nom">
                                <label for="nom" class="form-label">Nom complet *</label>
                                <input type="text" name="nom" id="nom"
                                       class="form-control @error('nom') is-invalid @enderror"
                                       value="{{ old('nom', auth()->user()->name ?? '') }}"
                                       placeholder="Ex : Awa Diallo">
                                @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6" id="bloc_email">
                                <label for="email" class="form-label">Adresse e-mail *</label>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', auth()->user()->email ?? '') }}"
                                       placeholder="exemple@yako.africa">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="matricule" class="form-label">
                                    Matricule <span class="text-muted">(optionnel)</span>
                                </label>
                                <input type="text" name="matricule" id="matricule"
                                       class="form-control" value="{{ old('matricule') }}"
                                       placeholder="Ex : YK-00452">
                            </div>

                            <div class="col-md-6">
                                <label for="telephone" class="form-label">
                                    Téléphone <span class="text-muted">(optionnel)</span>
                                </label>
                                <input type="text" name="telephone" id="telephone"
                                       class="form-control" value="{{ old('telephone') }}"
                                       placeholder="+225 07 00 00 00 00">
                            </div>

                            {{-- 5. DESCRIPTION --}}
                            <div class="col-12">
                                <label for="description" class="form-label">Description détaillée *</label>
                                <textarea name="description" id="description" rows="6"
                                          class="form-control @error('description') is-invalid @enderror"
                                          placeholder="Décrivez la situation, les faits, les personnes concernées et vos attentes..."
                                          required>{{ old('description') }}</textarea>
                                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <small class="text-muted">Minimum 20 caractères.</small>
                            </div>

                            {{-- 6. PIÈCE JOINTE --}}
                            <div class="col-12">
                                <label for="piece_jointe" class="form-label">
                                    Pièce jointe <span class="text-muted">(optionnel — PDF, JPG, PNG, max 5 Mo)</span>
                                </label>
                                <input type="file" name="piece_jointe" id="piece_jointe"
                                       class="form-control @error('piece_jointe') is-invalid @enderror"
                                       accept=".pdf,.jpg,.jpeg,.png">
                                @error('piece_jointe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- 7. CONFIRMATION --}}
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="confidentialite"
                                           id="confidentialite" value="1" required>
                                    <label class="form-check-label" for="confidentialite">
                                        Je certifie que les informations fournies sont exactes et
                                        j'accepte qu'elles soient traitées de manière confidentielle par les RH.
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-yako">
                                    <i class="bi bi-send"></i> Envoyer ma demande
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- INFOS LATÉRALES -->
                <div class="col-lg-5">
                    <h5 class="mb-4">Comment ça marche ?</h5>

                    <div class="info-card">
                        <i class="bi bi-1-circle-fill"></i>
                        <div>
                            <h6>1. Envoyez votre demande</h6>
                            <small>Remplissez le formulaire avec un maximum de détails factuels.</small>
                        </div>
                    </div>

                    <div class="info-card">
                        <i class="bi bi-2-circle-fill"></i>
                        <div>
                            <h6>2. Recevez un numéro de suivi</h6>
                            <small>Un ticket unique vous est attribué automatiquement.</small>
                        </div>
                    </div>

                    <div class="info-card">
                        <i class="bi bi-3-circle-fill"></i>
                        <div>
                            <h6>3. Traitement confidentiel</h6>
                            <small>Les RH analysent votre demande sous 48h ouvrées.</small>
                        </div>
                    </div>

                    <div class="info-card">
                        <i class="bi bi-4-circle-fill"></i>
                        <div>
                            <h6>4. Réponse personnalisée</h6>
                            <small>Vous êtes recontacté par e-mail ou en entretien si nécessaire.</small>
                        </div>
                    </div>

                    <div class="alert alert-warning rounded-4 mt-4">
                        <i class="bi bi-shield-lock-fill"></i>
                        <strong>Confidentialité garantie.</strong><br>
                        Aucune information n'est partagée avec un tiers sans votre accord.
                        Les signalements sensibles (harcèlement, discrimination) sont traités
                        directement par la Direction Générale.
                    </div>

                    <div class="alert alert-danger rounded-4">
                        <i class="bi bi-exclamation-octagon-fill"></i>
                        <strong>Urgence grave ?</strong><br>
                        Contactez directement le responsable RH au
                        <strong>+225 27 00 00 00 00</strong>.
                    </div>
                </div>

            </div>
            @endif
        </div>
    </div>

    <footer class="text-center">
        © {{ date('Y') }} Yako Africa - Plateforme RH
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Masquer / afficher les champs identité si anonyme
        const anonyme = document.getElementById('anonyme');
        const blocNom = document.getElementById('bloc_nom');
        const blocEmail = document.getElementById('bloc_email');
        const inputNom = document.getElementById('nom');
        const inputEmail = document.getElementById('email');

        function toggleAnonyme() {
            if (anonyme.checked) {
                blocNom.style.display = 'none';
                blocEmail.style.display = 'none';
                inputNom.required = false;
                inputEmail.required = false;
            } else {
                blocNom.style.display = '';
                blocEmail.style.display = '';
                inputNom.required = true;
                inputEmail.required = true;
            }
        }
        anonyme.addEventListener('change', toggleAnonyme);
        toggleAnonyme();
    </script>
</body>
</html>
