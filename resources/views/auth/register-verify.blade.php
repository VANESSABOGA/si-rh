{{-- <x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        Un code à 6 chiffres a été envoyé à <strong>{{ $emailMasque }}</strong>. Saisissez-le ci-dessous (valable 10 minutes).
    </div>

    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('register.verify.submit') }}">
        @csrf

        <div>
            <x-input-label for="code" :value="__('Code de vérification')" />
            <x-text-input id="code" class="block mt-1 w-full text-center tracking-widest text-xl"
                          type="text" name="code" inputmode="numeric" pattern="[0-9]{6}"
                          maxlength="6" required autofocus autocomplete="one-time-code" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Vérifier') }}
            </x-primary-button>
        </div>
    </form>

    <div class="flex items-center justify-between mt-4 text-sm">
        <a class="underline text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100" href="{{ route('register') }}">
            Modifier l'email
        </a>

        <form method="POST" action="{{ route('register.resend') }}">
            @csrf
            <button type="submit" class="underline text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                Renvoyer le code
            </button>
        </form>
    </div>
</x-guest-layout> --}}

<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Vérification du code - YAKO AFRICA</title>

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">

    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-soft: rgba(3, 63, 31, 0.07);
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
            min-height: 680px;
            background: #fff;
            border-radius: 35px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, .25);
        }

        /* ---------- Colonne gauche ---------- */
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
        .left-side h1 { font-size: 45px; font-weight: 900; }
        .left-side p { font-size: 18px; line-height: 1.8; }

        /* ---------- Colonne droite ---------- */
        .right-side {
            flex: 1;
            min-width: 0;
            padding: 56px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .badge-yako {
            display: inline-block;
            background: var(--rh-gold);
            color: var(--rh-primary);
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
        }

        .title-login { color: var(--rh-primary); font-weight: 800; font-size: 30px; }

        /* Encart d'information */
        .rh-reg-info {
            display: flex;
            gap: .7rem;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding: .85rem 1rem;
            background: var(--rh-gold-soft);
            border: 1px solid rgba(249, 178, 51, .35);
            border-left: 4px solid var(--rh-gold);
            border-radius: 10px;
            font-size: .85rem;
            line-height: 1.55;
            color: #3f3a2a;
        }
        .rh-reg-info svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            margin-top: .1rem;
            color: var(--rh-primary);
        }
        .rh-reg-info strong { color: var(--rh-primary); font-weight: 700; }

        /* Statut */
        .rh-reg-status {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            padding: .7rem 1rem;
            font-size: .85rem;
            margin-bottom: 1.25rem;
        }

        /* Champs */
        .rh-reg-field { margin-bottom: 1.1rem; }
        .rh-reg-label {
            display: block;
            margin-bottom: .35rem;
            font-size: .82rem;
            font-weight: 600;
            color: var(--rh-primary);
        }

        .rh-reg-control { position: relative; }
        .rh-reg-control svg {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: var(--rh-primary);
            opacity: .65;
            pointer-events: none;
            transition: opacity .2s ease;
        }
        .rh-reg-control:focus-within svg { opacity: 1; }

        .rh-reg-input {
            display: block;
            width: 100%;
            height: 60px;
            box-sizing: border-box;
            padding: 0 1rem 0 2.8rem;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: .8rem;
            text-align: center;
            color: var(--rh-primary);
            background: #fff;
            border: 2px solid var(--rh-border);
            border-radius: 12px;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .rh-reg-input::placeholder {
            color: #cbd5e1;
            letter-spacing: .8rem;
            font-weight: 400;
        }

        .rh-reg-input:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem rgba(3, 63, 31, .15);
        }

        .rh-reg-input.is-invalid { border-color: #dc3545; }
        .rh-reg-input.is-invalid:focus { box-shadow: 0 0 0 .2rem rgba(220, 53, 69, .15); }

        .rh-reg-error { margin: .4rem 0 0; font-size: .78rem; color: #dc3545; text-align: center; }

        /* Actions */
        .rh-reg-actions { margin-top: 1.5rem; }
        .rh-reg-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            width: 100%;
            height: 52px;
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            background: var(--rh-primary);
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: .3s;
        }
        .rh-reg-btn:hover,
        .rh-reg-btn:focus-visible {
            background: #0b7a42;
            transform: translateY(-3px);
            outline: none;
        }
        .rh-reg-btn svg { width: 18px; height: 18px; color: var(--rh-gold); }

        /* Liens */
        .rh-reg-links {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 1.25rem;
            font-size: .85rem;
        }
        .rh-reg-links a,
        .rh-reg-links button {
            color: var(--rh-primary);
            font-weight: 600;
            text-decoration: none;
            border-bottom: 2px solid var(--rh-gold);
            background: none;
            border-top: none;
            border-left: none;
            border-right: none;
            padding: 0 0 2px 0;
            cursor: pointer;
            transition: color .2s ease;
            font-size: .85rem;
        }
        .rh-reg-links a:hover,
        .rh-reg-links button:hover { color: #0b7a42; }

        .footer-login { font-size: 13px; color: #777; }

        @media (max-width: 992px) {
            .right-side { padding: 40px; }
        }

        @media (max-width: 768px) {
            .login-wrapper { padding: 16px; }
            .login-card { flex-direction: column; border-radius: 24px; min-height: auto; }
            .right-side { padding: 32px 24px; }
            .title-login { font-size: 26px; }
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
                    <h1>Bienvenue 👋</h1>
                    <h3>Espace RH YAKO AFRICA</h3>
                    <p class="mt-4">
                        Votre plateforme digitale pour gérer vos informations professionnelles,
                        vos demandes RH et votre évolution.
                    </p>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="right-side">

                <div class="text-center mb-4">
                    <span class="badge-yako">ESPACE RH YAKO AFRICA</span>
                    <h2 class="title-login mt-4">Vérification du code</h2>
                    <p class="text-muted mb-0">
                        Étape 1 sur 2 — Vérification de votre email
                    </p>
                </div>

                {{-- Message de statut --}}
                @if (session('status'))
                    <div class="rh-reg-status">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" width="16" height="16"
                            style="vertical-align:-3px;margin-right:4px;">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <path d="m22 4-10 10-3-3" />
                        </svg>
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Information --}}
                <div class="rh-reg-info">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 16v-4M12 8h.01" />
                    </svg>
                    <div>
                        Un code à 6 chiffres a été envoyé à
                        <strong>{{ $emailMasque }}</strong>.
                        Saisissez-le ci-dessous (valable 10 minutes).
                    </div>
                </div>

                <form method="POST" action="{{ route('register.verify.submit') }}">
                    @csrf

                    {{-- Code --}}
                    <div class="rh-reg-field">
                        <label for="code" class="rh-reg-label">Code de vérification</label>
                        <div class="rh-reg-control">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="11" width="18" height="11" rx="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input id="code" type="text" name="code"
                                class="rh-reg-input {{ $errors->has('code') ? 'is-invalid' : '' }}"
                                inputmode="numeric" pattern="[0-9]{6}"
                                maxlength="6" required autofocus
                                autocomplete="one-time-code"
                                placeholder="••••••">
                        </div>
                        @foreach ($errors->get('code') as $message)
                            <p class="rh-reg-error" role="alert">{{ $message }}</p>
                        @endforeach
                    </div>

                    {{-- Action --}}
                    <div class="rh-reg-actions">
                        <button type="submit" class="rh-reg-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <path d="m22 4-10 10-3-3" />
                            </svg>
                            {{ __('Vérifier') }}
                        </button>
                    </div>
                </form>

                {{-- Liens --}}
                <div class="rh-reg-links">
                    <a href="{{ route('register') }}">
                        Modifier l'email
                    </a>

                    <form method="POST" action="{{ route('register.resend') }}">
                        @csrf
                        <button type="submit">
                            Renvoyer le code
                        </button>
                    </form>
                </div>

                <hr class="my-4">

                <p class="text-center footer-login mb-0">
                    © {{ date('Y') }} Yako Africa <br>
                    Tous droits réservés
                </p>

            </div>

        </div>

    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
