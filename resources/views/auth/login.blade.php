<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Connexion - YAKO AFRICA</title>

    <!-- CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #ffffff;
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
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
        }

        /* LEFT */
        .left-side {
            flex: 1;
            background:
                linear-gradient(rgba(3, 63, 31, .75), rgba(3, 63, 31, .75)),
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
        /* .right-side {
            flex: 1;
            padding: 80px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        } */

        .right-side {
            padding: 60px;
            /* réduit (avant 80px) */
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .title-login {
            font-size: 32px;
            /* réduit (plus équilibré écran large) */
        }

        .input-custom {
            height: 50px;
            /* réduit (plus moderne) */
            border-radius: 12px;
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

        /* .title-login {
            color: #033f1f;
            font-weight: 900;
            font-size: 38px;
        } */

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
        }

        /* .input-custom {
            height: 55px;
            border-radius: 15px;
            padding-left: 50px;
            border: 1px solid #ddd;
        } */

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
        }

        .footer-login {
            font-size: 13px;
            color: #777;
        }

        .form-check-input:checked {
            background-color: #033f1f;
            border-color: #033f1f;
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

                    <h1>Bienvenue</h1>

                    <h3>Espace RH YAKO AFRICA</h3>

                    <p class="mt-4">
                        Votre plateforme digitale pour gérer vos informations professionnelles,
                        vos demandes RH et votre évolution.
                    </p>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="right-side">

                <div class="text-center mb-5">

                    <span class="badge-yako">
                        ESPACE RH / CONFORMITE YAKO AFRICA
                    </span>

                    <h2 class="title-login mt-4">
                        Connexion Agent
                    </h2>

                    <p class="text-muted">
                        Accédez à votre espace personnel RH
                    </p>

                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- EMAIL -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Email</label>

                        <div class="input-group-custom">
                            <i class="bi bi-envelope"></i>

                            <input type="email" name="email" class="form-control input-custom"
                                value="{{ old('email') }}" required autofocus autocomplete="username">
                        </div>

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>


                    <!-- PASSWORD -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Mot de passe</label>

                        <div class="input-group" id="show_hide_password">

                            <input id="password" type="password" name="password" class="form-control input-custom"
                                required autocomplete="current-password">

                            <span class="input-group-text bg-white" id="togglePassword" style="cursor:pointer;">
                                <i class="bx bx-hide" id="eyeIcon"></i>
                            </span>

                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- OPTIONS -->
                    <div
                        class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-4">

                        {{-- <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">
                                Se souvenir de moi
                            </label>
                        </div> --}}

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-success small">
                                Mot de passe oublié ?
                            </a>
                        @endif

                        {{-- <a href="{{ route('register.create') }}" class="text-success small">
                            Nouvel agent ? Créer un compte
                        </a> --}}
                        <a href="{{ route('register') }}" class="text-success small">
                            Nouvel agent ? Créer un compte
                        </a>

                    </div>

                    <!-- BUTTON -->
                    <button type="submit" class="btn btn-yako w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Se connecter
                    </button>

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
    <script>
        document.getElementById("togglePassword").addEventListener("click", function() {

            const input = document.getElementById("password");
            const icon = document.getElementById("eyeIcon");

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            }

        });
    </script>
</body>

</html>
