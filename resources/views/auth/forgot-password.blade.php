<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mot de passe oublié - YAKO AFRICA</title>

    <!-- CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">

    <style>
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
            max-width: 1400px;
            min-height: 700px;
            background: #fff;
            border-radius: 35px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, .25);
        }

        /* LEFT */
        .left-side {
            flex: 1;
            background:
                linear-gradient(rgba(3, 63, 31, .75), rgba(3, 63, 31, .90)),
                url('{{ asset('assets/images/images-2.jpg') }}');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 50px;
            color: #fff;
        }

        .left-side img {
            width: 140px;
            margin-bottom: 30px;
        }

        .left-side h1 {
            font-size: 45px;
            font-weight: 900;
        }

        .left-side p {
            font-size: 18px;
            line-height: 1.8;
        }

        /* RIGHT */
        .right-side {
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .title-login {
            color: #033f1f;
            font-weight: 900;
            font-size: 32px;
        }

        .badge-yako {
            display: inline-block;
            background: #f4b400;
            color: #033f1f;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #033f1f;
            font-size: 18px;
            z-index: 5;
        }

        .input-custom {
            height: 50px;
            border-radius: 12px;
            padding-left: 50px;
            border: 1px solid #ddd;
        }

        .input-custom:focus {
            border-color: #033f1f;
            box-shadow: 0 0 0 .2rem rgba(3, 63, 31, .15);
        }

        .btn-yako {
            background: #033f1f;
            color: #fff;
            border: none;
            height: 55px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            transition: .3s;
        }

        .btn-yako:hover {
            background: #0b7a42;
            color: #fff;
            transform: translateY(-3px);
        }

        .btn-outline-yako {
            background: transparent;
            color: #033f1f;
            border: 2px solid #033f1f;
            height: 55px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            transition: .3s;
        }

        .btn-outline-yako:hover {
            background: #033f1f;
            color: #fff;
            transform: translateY(-3px);
        }

        .footer-login {
            font-size: 13px;
            color: #777;
        }

        .info-box {
            background: #f0f9f4;
            border-left: 4px solid #f0f9f4;
            border-radius: 10px;
            padding: 15px 20px;
            font-size: 14px;
            color: #033f1f;
        }

        .alert-success-custom {
            background: #e8f5ee;
            border-left: 4px solid #f0f9f4;
            color: #033f1f;
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 14px;
        }

        @media (max-width: 992px) {
            .right-side {
                padding: 40px;
            }
        }

        @media (max-width: 768px) {
            .login-card {
                flex-direction: column;
            }

            .left-side {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <div class="login-card">

            <!-- LEFT -->
            <div class="left-side d-none d-lg-flex">

                <div>
                    <img src="{{ asset('assets/images/logo.png') }}" alt="YAKO AFRICA">

                    <h1>Mot de passe oublié ? 🔐</h1>

                    <h3>Espace RH YAKO AFRICA</h3>

                    <p class="mt-4">
                        Pas de panique. Indiquez votre adresse email professionnelle
                        et nous vous enverrons un lien sécurisé pour réinitialiser
                        votre mot de passe.
                    </p>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="right-side">

                <div class="text-center mb-5">

                    <span class="badge-yako">
                        ESPACE RH YAKO AFRICA
                    </span>

                    <h2 class="title-login mt-4">
                        Réinitialisation
                    </h2>

                    <p class="text-muted">
                        Recevez un lien sécurisé pour définir un nouveau mot de passe
                    </p>

                </div>

                <!-- Info -->
                <div class="info-box mb-4">
                    <i class="bi bi-info-circle me-2"></i>
                    Saisissez l'email associé à votre compte agent. Un lien de réinitialisation
                    vous sera envoyé dans quelques instants.
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="alert-success-custom mb-4">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <!-- EMAIL -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Email</label>

                        <div class="input-group-custom">
                            <i class="bi bi-envelope"></i>

                            <input type="email"
                                   name="email"
                                   class="form-control input-custom"
                                   value="{{ old('email') }}"
                                   placeholder="votre.email@yakoafricassur.com"
                                   required
                                   autofocus
                                   autocomplete="username">
                        </div>

                        @error('email')
                            <div class="text-danger small mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- BUTTONS -->
                    <button type="submit" class="btn btn-yako w-100 mb-3">
                        <i class="bi bi-envelope-check me-2"></i>
                        Envoyer le lien de réinitialisation
                    </button>

                    <a href="{{ route('login') }}" class="btn btn-outline-yako w-100">
                        <i class="bi bi-arrow-left me-2"></i>
                        Retour à la connexion
                    </a>

                </form>

                <hr class="my-5">

                <p class="text-center footer-login">
                    © {{ date('Y') }} Yako Africa <br>
                    Tous droits réservés
                </p>

            </div>

        </div>

    </div>

    <!-- JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
