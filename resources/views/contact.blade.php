<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Contacter les RH - Yako Africa</title>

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

        /* NAVBAR */
        .navbar {
            background: rgba(3, 63, 31, .85);
            backdrop-filter: blur(12px);
        }

        .navbar-brand img {
            height: 45px;
        }

        /* HERO / EN-TÊTE */
        .page-head {
            text-align: center;
            color: #fff;
            padding: 50px 15px 20px;
        }

        .page-head h1 {
            font-weight: 900;
            font-size: 2.4rem;
        }

        .page-head p {
            opacity: .9;
        }

        /* CARTE PRINCIPALE */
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

        h2,
        h5 {
            color: var(--yako);
            font-weight: 800;
        }

        /* FORMULAIRE */
        .form-label {
            font-weight: 600;
            color: var(--yako);
        }

        .form-control,
        .form-select {
            border-radius: 15px;
            padding: 12px 18px;
            border: 1px solid #d9e5de;
            transition: .3s;
        }

        .form-control:focus,
        .form-select:focus {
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

        /* INFOS DE CONTACT */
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

        .info-card i {
            font-size: 26px;
            color: var(--yako);
        }

        .info-card h6 {
            margin: 0;
            font-weight: 700;
            color: var(--yako);
        }

        .info-card small {
            color: #555;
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
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Nos services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- EN-TÊTE -->
    <div class="page-head">
        <h1>Écrire aux Ressources Humaines</h1>
        <p>Une question, une demande ou une suggestion ? Notre équipe RH vous répond.</p>
    </div>

    <!-- CONTENU -->
    <div class="container">
        <div class="contact-box">
            <div class="row g-5">

                <!-- FORMULAIRE -->
                <div class="col-lg-7">
                    <span class="badge-yako mb-3">FORMULAIRE DE CONTACT</span>
                    <h2 class="mb-4">Votre message</h2>

                    {{-- Messages de succès --}}
                    @if (session('success'))
                        <div class="alert alert-success rounded-4">
                            <i class="bi bi-check-circle-fill"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Erreurs --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" novalidate>
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nom" class="form-label">Nom complet</label>
                                <input type="text" name="nom" id="nom"
                                    class="form-control @error('nom') is-invalid @enderror"
                                    value="{{ old('nom', auth()->user()->name ?? '') }}" placeholder="Ex : Awa Diallo"
                                    required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Adresse e-mail</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', auth()->user()->email ?? '') }}"
                                    placeholder="exemple@yako.africa" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="telephone" class="form-label">Téléphone <span
                                        class="text-muted">(optionnel)</span></label>
                                <input type="text" name="telephone" id="telephone" class="form-control"
                                    value="{{ old('telephone') }}" placeholder="+225 07 00 00 00 00">
                            </div>

                            <div class="col-md-6">
                                <label for="sujet" class="form-label">Sujet</label>
                                <select name="sujet" id="sujet"
                                    class="form-select @error('sujet') is-invalid @enderror" required>
                                    <option value="">-- Choisir un sujet --</option>
                                    <option value="Conge" @selected(old('sujet') == 'Conge')>Demande de congé</option>
                                    <option value="Paie" @selected(old('sujet') == 'Paie')>Fiche de paie</option>
                                    <option value="Document" @selected(old('sujet') == 'Document')>Document administratif</option>
                                    <option value="Formation" @selected(old('sujet') == 'Formation')>Formation</option>
                                    <option value="Autre" @selected(old('sujet') == 'Autre')>Autre</option>
                                </select>
                                @error('sujet')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Votre message</label>
                                <textarea name="message" id="message" rows="6" class="form-control @error('message') is-invalid @enderror"
                                    placeholder="Décrivez votre demande..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="copie" id="copie"
                                        value="1">
                                    <label class="form-check-label" for="copie">
                                        Recevoir une copie de ce message par e-mail
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-yako">
                                    <i class="bi bi-send"></i> Envoyer le message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- INFOS RH -->
                <div class="col-lg-5">
                    <h5 class="mb-4">Coordonnées RH</h5>

                    <div class="info-card">
                        <i class="bi bi-geo-alt-fill"></i>
                        <div>
                            <h6>Adresse</h6>
                            <small>Abidjan, Côte d'Ivoire<br>Yako Africa – Direction RH</small>
                        </div>
                    </div>

                    <div class="info-card">
                        <i class="bi bi-envelope-fill"></i>
                        <div>
                            <h6>E-mail</h6>
                            <small>rh@yakoafrica.com</small>
                        </div>
                    </div>

                    <div class="info-card">
                        <i class="bi bi-telephone-fill"></i>
                        <div>
                            <h6>Téléphone</h6>
                            <small>+225 27 00 00 00 00</small>
                        </div>
                    </div>

                    <div class="info-card">
                        <i class="bi bi-clock-fill"></i>
                        <div>
                            <h6>Horaires</h6>
                            <small>Lundi – Vendredi : 8h – 17h<br>Samedi : 9h – 12h</small>
                        </div>
                    </div>

                    <div class="alert alert-warning rounded-4 mt-4">
                        <i class="bi bi-info-circle-fill"></i>
                        Les demandes urgentes doivent être adressées directement
                        à votre responsable hiérarchique.
                    </div>
                </div>

            </div>
        </div>
    </div>

    <footer class="text-center">
        © {{ date('Y') }} Yako Africa - Plateforme RH
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
