<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Réinitialisation du mot de passe - YAKO AFRICA</title>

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
            padding-right: 50px;
            border: 1px solid #ddd;
        }

        .input-custom:focus {
            border-color: #033f1f;
            box-shadow: 0 0 0 .2rem rgba(3, 63, 31, .15);
        }

        .input-custom.is-invalid {
            border-color: #dc3545;
        }

        .toggle-eye {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #033f1f;
            font-size: 18px;
            cursor: pointer;
            z-index: 5;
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
            border-left: 4px solid #033f1f;
            border-radius: 10px;
            padding: 15px 20px;
            font-size: 14px;
            color: #033f1f;
        }

        .alert-success-custom {
            background: #e8f5ee;
            border-left: 4px solid #0b7a42;
            color: #033f1f;
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 14px;
        }

        /* Barre de force du mot de passe */
        .password-strength {
            height: 6px;
            border-radius: 3px;
            background: #e5e7eb;
            margin-top: 10px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all .3s ease;
        }

        .strength-weak   { background: #ef4444; width: 33%; }
        .strength-medium { background: #f59e0b; width: 66%; }
        .strength-strong { background: #10b981; width: 100%; }

        .strength-label {
            font-size: 12px;
            margin-top: 5px;
            color: #6b7280;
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

                    <h1>Nouveau mot de passe 🔑</h1>

                    <h3>Espace RH YAKO AFRICA</h3>

                    <p class="mt-4">
                        Choisissez un mot de passe sécurisé pour protéger
                        l'accès à vos données professionnelles et personnelles.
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
                        Réinitialisation
                    </h2>

                    <p class="text-muted">
                        Définissez votre nouveau mot de passe
                    </p>

                </div>

                <!-- Info -->
                <div class="info-box mb-4">
                    <i class="bi bi-shield-lock me-2"></i>
                    Pour votre sécurité, choisissez un mot de passe d'au moins <strong>8 caractères</strong>,
                    contenant lettres, chiffres et symboles.
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="alert-success-custom mb-4">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.store') }}">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- EMAIL -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Email</label>

                        <div class="input-group-custom">
                            <i class="bi bi-envelope"></i>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control input-custom @error('email') is-invalid @enderror"
                                   value="{{ old('email', $request->email) }}"
                                   placeholder="votre.email@yako-africa.com"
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

                    <!-- PASSWORD -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nouveau mot de passe</label>

                        <div class="input-group-custom">
                            <i class="bi bi-lock"></i>

                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control input-custom @error('password') is-invalid @enderror"
                                   placeholder="••••••••"
                                   required
                                   autocomplete="new-password">

                            <i class="bi bi-eye-slash toggle-eye" id="togglePassword"></i>
                        </div>

                        <!-- Barre de force -->
                        <div class="password-strength">
                            <div class="password-strength-bar" id="strengthBar"></div>
                        </div>
                        <div class="strength-label" id="strengthLabel"></div>

                        @error('password')
                            <div class="text-danger small mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Confirmer le mot de passe</label>

                        <div class="input-group-custom">
                            <i class="bi bi-lock-fill"></i>

                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="form-control input-custom @error('password_confirmation') is-invalid @enderror"
                                   placeholder="••••••••"
                                   required
                                   autocomplete="new-password">

                            <i class="bi bi-eye-slash toggle-eye" id="togglePasswordConfirm"></i>
                        </div>

                        <div class="strength-label" id="matchLabel"></div>

                        @error('password_confirmation')
                            <div class="text-danger small mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- BUTTONS -->
                    <button type="submit" class="btn btn-yako w-100 mb-3">
                        <i class="bi bi-shield-check me-2"></i>
                        Réinitialiser mon mot de passe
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
    <script>
        /* ====== Afficher / Masquer mot de passe ====== */
        function bindToggle(toggleId, inputId) {
            const toggle = document.getElementById(toggleId);
            const input = document.getElementById(inputId);
            if (!toggle || !input) return;

            toggle.addEventListener('click', function () {
                if (input.type === 'password') {
                    input.type = 'text';
                    toggle.classList.remove('bi-eye-slash');
                    toggle.classList.add('bi-eye');
                } else {
                    input.type = 'password';
                    toggle.classList.remove('bi-eye');
                    toggle.classList.add('bi-eye-slash');
                }
            });
        }

        bindToggle('togglePassword', 'password');
        bindToggle('togglePasswordConfirm', 'password_confirmation');

        /* ====== Barre de force du mot de passe ====== */
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strengthBar');
        const strengthLabel = document.getElementById('strengthLabel');
        const confirmInput = document.getElementById('password_confirmation');
        const matchLabel = document.getElementById('matchLabel');

        passwordInput.addEventListener('input', function () {
            const value = passwordInput.value;
            let strength = 0;

            if (value.length >= 8) strength++;
            if (/[A-Z]/.test(value)) strength++;
            if (/[0-9]/.test(value)) strength++;
            if (/[^A-Za-z0-9]/.test(value)) strength++;

            strengthBar.classList.remove('strength-weak', 'strength-medium', 'strength-strong');

            if (value.length === 0) {
                strengthBar.style.width = '0%';
                strengthLabel.textContent = '';
            } else if (strength <= 2) {
                strengthBar.classList.add('strength-weak');
                strengthLabel.textContent = 'Mot de passe faible';
                strengthLabel.style.color = '#ef4444';
            } else if (strength === 3) {
                strengthBar.classList.add('strength-medium');
                strengthLabel.textContent = 'Mot de passe moyen';
                strengthLabel.style.color = '#f59e0b';
            } else {
                strengthBar.classList.add('strength-strong');
                strengthLabel.textContent = 'Mot de passe fort 💪';
                strengthLabel.style.color = '#10b981';
            }

            checkMatch();
        });

        /* ====== Vérification de la correspondance ====== */
        function checkMatch() {
            if (!confirmInput.value) {
                matchLabel.textContent = '';
                return;
            }
            if (passwordInput.value === confirmInput.value) {
                matchLabel.textContent = '✔ Les mots de passe correspondent';
                matchLabel.style.color = '#10b981';
            } else {
                matchLabel.textContent = '✘ Les mots de passe ne correspondent pas';
                matchLabel.style.color = '#ef4444';
            }
        }

        confirmInput.addEventListener('input', checkMatch);
    </script>
</body>

</html>
