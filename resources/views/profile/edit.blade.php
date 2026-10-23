<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil - YAKO AFRICA</title>

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">

    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-gold: #F9B233;
            --rh-gold-soft: rgba(249, 178, 51, 0.14);
            --rh-border: #dfe5ea;
            --rh-muted: #64748b;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffffff 0%, #e8f5ee 45%, #033f1f 100%);
            font-family: 'Segoe UI', sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .login-card {
            display: flex;
            width: 100%;
            max-width: 1200px;
            min-height: 700px;
            background: #fff;
            border-radius: 35px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, .25);
        }

        .left-side {
            flex: 1;
            background:
                linear-gradient(rgba(3, 63, 31, .75), rgba(3, 63, 31, .90)),
                url('{{ asset('assets/images/images-2.jpg') }}');
            background-size: cover;
            background-position: center;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 50px;
            color: #fff;
        }
        .left-side img { width: 140px; margin-bottom: 30px; }
        .left-side h1 { font-size: 42px; font-weight: 900; }
        .left-side p { font-size: 17px; line-height: 1.8; }

        .right-side {
            flex: 1;
            min-width: 0;
            padding: 50px 55px;
            overflow-y: auto;
            max-height: 90vh;
        }

        .badge-yako {
            display: inline-block;
            background: var(--rh-gold);
            color: var(--rh-primary);
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 12px;
        }

        .title-login { color: var(--rh-primary); font-weight: 800; font-size: 26px; }

        .rh-section {
            background: #f8fafc;
            border: 1px solid var(--rh-border);
            border-radius: 14px;
            padding: 1.5rem;
            margin-bottom: 1.25rem;
        }

        .rh-section-title {
            color: var(--rh-primary);
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: .5rem;
            border-bottom: 2px solid var(--rh-gold);
            padding-bottom: .6rem;
        }
        .rh-section-title i { color: var(--rh-gold); font-size: 1.3rem; }

        .rh-section .form-label {
            font-size: .85rem;
            font-weight: 600;
            color: var(--rh-primary);
        }
        .rh-section .form-control {
            height: 46px;
            border-radius: 10px;
            border: 1px solid var(--rh-border);
            font-size: .9rem;
        }
        .rh-section .form-control:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem rgba(3, 63, 31, .15);
        }

        .rh-btn-save {
            background: var(--rh-primary);
            color: #fff;
            border: none;
            font-weight: 700;
            padding: .7rem 1.5rem;
            border-radius: 50px;
            transition: .3s;
        }
        .rh-btn-save:hover {
            background: #0b7a42;
            color: #fff;
            transform: translateY(-2px);
        }

        .footer-login { font-size: 12px; color: #777; }

        @media (max-width: 992px) {
            .right-side { padding: 30px; }
        }
        @media (max-width: 768px) {
            .login-wrapper { padding: 16px; }
            .login-card { flex-direction: column; border-radius: 24px; }
            .right-side { padding: 24px; max-height: none; }
            .title-login { font-size: 22px; }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">

            {{-- LEFT --}}
            <div class="left-side d-none d-lg-flex">
                <div>
                    <img src="{{ asset('assets/images/logo.png') }}" alt="YAKO AFRICA">
                    <h1>Mon profil 👤</h1>
                    <h3>Espace RH / CONFORMITE YAKO AFRICA</h3>
                    <p class="mt-4">
                        Gérez vos informations personnelles et la sécurité de votre compte.
                    </p>
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="right-side">

                <div class="text-center mb-4">
                    <span class="badge-yako">MON COMPTE</span>
                    <h2 class="title-login mt-3">Modifier mes informations</h2>
                    <p class="text-muted mb-0">
                        {{ auth()->user()->name }} — {{ auth()->user()->email }}
                    </p>
                </div>

                {{-- Section : Informations personnelles --}}
                <div class="rh-section">
                    <h6 class="rh-section-title">
                        <i class="bx bx-user"></i>
                        Informations personnelles
                    </h6>
                    @include('profile.partials.update-profile-information-form')
                </div>

                {{-- Section : Mot de passe --}}
                <div class="rh-section">
                    <h6 class="rh-section-title">
                        <i class="bx bx-lock-alt"></i>
                        Mot de passe
                    </h6>
                    @include('profile.partials.update-password-form')
                </div>

                <hr class="my-3">

                <p class="text-center footer-login mb-0">
                    © {{ date('Y') }} Yako Africa — Tous droits réservés
                </p>

            </div>

        </div>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
