<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Création de compte — YAKO AFRICA</title>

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

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #ffffff 0%, #e8f5ee 45%, #033f1f 100%);
            background-attachment: fixed;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ---------- Wrapper ---------- */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 30px 20px;
        }

        .login-card {
            display: flex;
            width: 100%;
            max-width: 1400px;
            background: #fff;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, .25);
            align-items: stretch;
        }

        /* ---------- Colonne gauche (image) ---------- */
        .left-side {
            flex: 0 0 380px;
            background:
                linear-gradient(rgba(3, 63, 31, .78), rgba(3, 63, 31, .92)),
                url('{{ asset('assets/images/images-2.jpg') }}');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 30px;
            color: #fff;
            position: sticky;
            top: 0;
            align-self: flex-start;
            min-height: 100%;
        }

        .left-side img {
            width: 130px;
            margin-bottom: 25px;
        }

        .left-side h1 {
            font-size: 38px;
            font-weight: 900;
        }

        .left-side h3 {
            font-size: 20px;
            font-weight: 600;
        }

        .left-side p {
            font-size: 15px;
            line-height: 1.7;
        }

        /* ---------- Colonne droite (formulaire) ---------- */
        .right-side {
            flex: 1;
            min-width: 0;
            padding: 40px 50px 60px;
            display: flex;
            flex-direction: column;
        }

        .badge-yako {
            display: inline-block;
            background: var(--rh-gold);
            color: var(--rh-primary);
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: .04em;
        }

        .title-login {
            color: var(--rh-primary);
            font-weight: 800;
            font-size: 26px;
        }

        /* Encart d'information */
        .rh-reg-info {
            display: flex;
            gap: .7rem;
            align-items: flex-start;
            margin: .75rem 0 1rem;
            padding: .75rem .95rem;
            background: var(--rh-gold-soft);
            border: 1px solid rgba(249, 178, 51, .35);
            border-left: 4px solid var(--rh-gold);
            border-radius: 10px;
            font-size: .8rem;
            line-height: 1.5;
            color: #3f3a2a;
        }

        .rh-reg-info svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin-top: .15rem;
            color: var(--rh-primary);
        }

        /* Fieldset */
        .rh-reg-fieldset {
            border: 1px solid var(--rh-border);
            border-radius: 14px;
            padding: 1rem 1.1rem 1.15rem;
            margin-top: 1rem;
            background: #fcfdfd;
        }

        .rh-reg-fieldset legend {
            font-size: .75rem;
            font-weight: 700;
            color: var(--rh-primary);
            text-transform: uppercase;
            letter-spacing: .05em;
            padding: 0 .5rem;
            width: auto;
            margin-bottom: 0;
            float: none;
        }

        /* Champs */
        .rh-reg-field {
            margin-bottom: .85rem;
        }

        .rh-reg-label {
            display: block;
            margin-bottom: .3rem;
            font-size: .78rem;
            font-weight: 600;
            color: var(--rh-primary);
        }

        .rh-reg-control {
            position: relative;
        }

        .rh-reg-control svg {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: var(--rh-primary);
            opacity: .65;
            pointer-events: none;
            transition: opacity .2s ease;
        }

        .rh-reg-control:focus-within svg {
            opacity: 1;
        }

        .rh-reg-input {
            display: block;
            width: 100%;
            height: 46px;
            padding: 0 1rem 0 2.6rem;
            font-size: .88rem;
            color: #0f172a;
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: 10px;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .rh-reg-input::placeholder {
            color: #a3aebb;
        }

        .rh-reg-input:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem rgba(3, 63, 31, .15);
        }

        .rh-reg-input:disabled,
        .rh-reg-input[readonly] {
            background-color: #f1f5f9;
            color: #475569;
            cursor: not-allowed;
        }

        .rh-reg-input.is-invalid {
            border-color: #dc3545;
        }

        .rh-reg-input.is-invalid:focus {
            box-shadow: 0 0 0 .2rem rgba(220, 53, 69, .15);
        }

        .rh-reg-error {
            margin: .3rem 0 0;
            font-size: .74rem;
            color: #dc3545;
        }

        .rh-reg-help {
            margin: .25rem 0 0;
            font-size: .72rem;
            color: var(--rh-muted);
        }

        /* Select */
        select.rh-reg-input {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23033f1f' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 16px;
            padding-right: 2.5rem;
        }

        /* Checkbox consentement */
        .rh-reg-consent {
            display: flex;
            align-items: flex-start;
            gap: .55rem;
            padding: .65rem .8rem;
            border: 1px solid var(--rh-border);
            border-radius: 10px;
            font-size: .78rem;
            color: #334155;
            margin-bottom: .5rem;
            cursor: pointer;
            transition: border-color .15s ease, background-color .15s ease;
            line-height: 1.5;
        }

        .rh-reg-consent:hover {
            border-color: var(--rh-gold);
            background-color: rgba(249, 178, 51, .05);
        }

        .rh-reg-consent input[type="checkbox"] {
            margin-top: .2rem;
            accent-color: var(--rh-primary);
            flex-shrink: 0;
            width: 16px;
            height: 16px;
        }

        .rh-reg-consent a {
            color: var(--rh-primary);
            font-weight: 600;
            text-decoration: underline;
        }

        .rh-reg-consent .req {
            color: #dc3545;
            margin-left: .15rem;
        }

        /* Actions */
        .rh-reg-actions {
            margin-top: 1.25rem;
        }

        .rh-reg-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            width: 100%;
            height: 50px;
            font-size: .95rem;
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
            transform: translateY(-2px);
            outline: none;
        }

        .rh-reg-btn svg {
            width: 18px;
            height: 18px;
            color: var(--rh-gold);
        }

        .rh-reg-login {
            margin: 1rem 0 0;
            text-align: center;
            font-size: .82rem;
            color: var(--rh-muted);
        }

        .rh-reg-login a {
            color: var(--rh-primary);
            font-weight: 700;
            text-decoration: none;
            border-bottom: 2px solid var(--rh-gold);
        }

        .rh-reg-login a:hover {
            color: #0b7a42;
        }

        .footer-login {
            font-size: 12px;
            color: #777;
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 1200px) {
            .left-side {
                flex: 0 0 320px;
            }

            .right-side {
                padding: 32px 36px 50px;
            }
        }

        @media (max-width: 992px) {
            .login-wrapper {
                padding: 20px 15px;
            }

            .login-card {
                flex-direction: column;
                border-radius: 24px;
            }

            .left-side {
                flex: none;
                width: 100%;
                min-height: auto;
                position: static;
                padding: 30px 20px;
            }

            .left-side img {
                width: 100px;
                margin-bottom: 15px;
            }

            .left-side h1 {
                font-size: 28px;
            }

            .left-side h3 {
                font-size: 16px;
            }

            .left-side p {
                font-size: 14px;
                margin-bottom: 0;
            }

            .right-side {
                padding: 30px 24px 40px;
            }
        }

        @media (max-width: 576px) {
            .right-side {
                padding: 24px 18px 30px;
            }

            .title-login {
                font-size: 22px;
            }

            .rh-reg-fieldset {
                padding: .85rem .9rem 1rem;
            }

            .rh-reg-input {
                height: 44px;
                font-size: .85rem;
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

                <div class="text-center mb-3">
                    <span class="badge-yako">ESPACE RH YAKO AFRICA</span>
                    <h2 class="title-login mt-3 mb-1">Création de compte</h2>
                    <p class="text-muted mb-0" style="font-size:.82rem;">
                        Étape 2 sur 2 — Complétez vos informations
                    </p>
                </div>

                @if (session('status'))
                    <div class="rh-reg-info"
                        style="background:#d1fae5;border-color:#a7f3d0;border-left-color:#10b981;color:#065f46;">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- <form method="POST" action="{{ route('register.account.store') }}" novalidate> --}}
                <form method="POST" action="" novalidate>
                    @csrf

                    {{-- ============================================================ --}}
                    {{-- SECTION 1 : IDENTIFICATION                                    --}}
                    {{-- ============================================================ --}}
                    <fieldset class="rh-reg-fieldset">
                        <legend>Identification</legend>

                        {{-- Email verrouillé --}}
                        <div class="rh-reg-field">
                            <label for="email" class="rh-reg-label">Adresse e-mail professionnelle</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="16" rx="2" />
                                    <path d="m22 7-10 6L2 7" />
                                </svg>
                                <input id="email" type="email" class="rh-reg-input" value="{{ $email }}"
                                    disabled readonly>
                            </div>
                            <p class="rh-reg-help">Cette adresse est liée à votre compte professionnel.</p>
                        </div>

                        {{-- Nom --}}
                        <div class="rh-reg-field">
                            <label for="nom" class="rh-reg-label">Nom</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                <input id="nom" type="text" name="nom"
                                    class="rh-reg-input {{ $errors->has('nom') ? 'is-invalid' : '' }}"
                                    value="{{ old('nom') }}" required autofocus autocomplete="family-name"
                                    maxlength="100" placeholder="Ex. KOUASSI">
                            </div>
                            @foreach ($errors->get('nom') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>

                        {{-- Prénoms --}}
                        <div class="rh-reg-field">
                            <label for="prenoms" class="rh-reg-label">Prénoms</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                <input id="prenoms" type="text" name="prenoms"
                                    class="rh-reg-input {{ $errors->has('prenoms') ? 'is-invalid' : '' }}"
                                    value="{{ old('prenoms') }}" required autocomplete="given-name" maxlength="150"
                                    placeholder="Ex. Jean Marc">
                            </div>
                            @foreach ($errors->get('prenoms') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>

                        {{-- Sexe --}}
                        <div class="rh-reg-field">
                            <label for="sexe" class="rh-reg-label">Sexe</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 8v8M8 12h8" />
                                </svg>
                                <select id="sexe" name="sexe"
                                    class="rh-reg-input {{ $errors->has('sexe') ? 'is-invalid' : '' }}" required>
                                    <option value="">— Sélectionner —</option>
                                    <option value="M" @selected(old('sexe') === 'M')>Masculin</option>
                                    <option value="F" @selected(old('sexe') === 'F')>Féminin</option>
                                </select>
                            </div>
                            @foreach ($errors->get('sexe') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>
                    </fieldset>

                    {{-- ============================================================ --}}
                    {{-- SECTION 2 : ÉTAT CIVIL & CONTACT                              --}}
                    {{-- ============================================================ --}}
                    <fieldset class="rh-reg-fieldset">
                        <legend>État civil &amp; contact</legend>

                        {{-- Date de naissance --}}
                        <div class="rh-reg-field">
                            <label for="date_naissance" class="rh-reg-label">Date de naissance</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" />
                                    <path d="M16 2v4M8 2v4M3 10h18" />
                                </svg>
                                <input id="date_naissance" type="date" name="date_naissance"
                                    class="rh-reg-input {{ $errors->has('date_naissance') ? 'is-invalid' : '' }}"
                                    value="{{ old('date_naissance') }}" required min="1900-01-01"
                                    max="{{ date('Y-m-d') }}" autocomplete="bday">
                            </div>
                            @foreach ($errors->get('date_naissance') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>

                        {{-- Lieu de naissance --}}
                        <div class="rh-reg-field">
                            <label for="lieu_naissance" class="rh-reg-label">Lieu de naissance</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0Z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                <input id="lieu_naissance" type="text" name="lieu_naissance"
                                    class="rh-reg-input {{ $errors->has('lieu_naissance') ? 'is-invalid' : '' }}"
                                    value="{{ old('lieu_naissance') }}" required maxlength="100"
                                    placeholder="Ex. Abidjan">
                            </div>
                            @foreach ($errors->get('lieu_naissance') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>

                        {{-- Nationalité --}}
                        <div class="rh-reg-field">
                            <label for="nationalite" class="rh-reg-label">Nationalité</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20" />
                                </svg>
                                <input id="nationalite" type="text" name="nationalite"
                                    class="rh-reg-input {{ $errors->has('nationalite') ? 'is-invalid' : '' }}"
                                    value="{{ old('nationalite', 'Ivoirienne') }}" required maxlength="50">
                            </div>
                            @foreach ($errors->get('nationalite') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>

                        {{-- Situation familiale --}}
                        <div class="rh-reg-field">
                            <label for="situation_familiale" class="rh-reg-label">Situation familiale</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                <select id="situation_familiale" name="situation_familiale"
                                    class="rh-reg-input {{ $errors->has('situation_familiale') ? 'is-invalid' : '' }}">
                                    <option value="">— Sélectionner —</option>
                                    @foreach (['Célibataire', 'Marié(e)', 'Divorcé(e)', 'Veuf(ve)'] as $s)
                                        <option value="{{ $s }}" @selected(old('situation_familiale') === $s)>
                                            {{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @foreach ($errors->get('situation_familiale') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>

                        {{-- Téléphone --}}
                        <div class="rh-reg-field">
                            <label for="telephone" class="rh-reg-label">Téléphone</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92Z" />
                                </svg>
                                <input id="telephone" type="tel" name="telephone"
                                    class="rh-reg-input {{ $errors->has('telephone') ? 'is-invalid' : '' }}"
                                    value="{{ old('telephone') }}" required autocomplete="tel" inputmode="tel"
                                    pattern="^\+?[0-9\s\-\(\)]{8,20}$" maxlength="20"
                                    placeholder="Ex. +225 07 00 00 00 00">
                            </div>
                            <p class="rh-reg-help">Format international recommandé (ex. +225...).</p>
                            @foreach ($errors->get('telephone') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>

                        {{-- Adresse --}}
                        <div class="rh-reg-field">
                            <label for="adresse" class="rh-reg-label">Adresse</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                    <polyline points="9 22 9 12 15 12 15 22" />
                                </svg>
                                <input id="adresse" type="text" name="adresse"
                                    class="rh-reg-input {{ $errors->has('adresse') ? 'is-invalid' : '' }}"
                                    value="{{ old('adresse') }}" required maxlength="255"
                                    placeholder="Ex. Cocody Angré, 7e tranche">
                            </div>
                            @foreach ($errors->get('adresse') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>
                    </fieldset>

                    {{-- ============================================================ --}}
                    {{-- SECTION 3 : PIÈCE D'IDENTITÉ                                  --}}
                    {{-- ============================================================ --}}
                    <fieldset class="rh-reg-fieldset">
                        <legend>Pièce d'identité</legend>

                        {{-- Type --}}
                        <div class="rh-reg-field">
                            <label for="piece_identite_type" class="rh-reg-label">Type de pièce</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="5" width="20" height="14" rx="2" />
                                    <path d="M2 10h20" />
                                </svg>
                                <select id="piece_identite_type" name="piece_identite_type"
                                    class="rh-reg-input {{ $errors->has('piece_identite_type') ? 'is-invalid' : '' }}"
                                    required>
                                    <option value="">— Sélectionner —</option>
                                    @foreach (['CNI', 'Passeport', 'Carte consulaire', 'Carte de séjour'] as $p)
                                        <option value="{{ $p }}" @selected(old('piece_identite_type') === $p)>
                                            {{ $p }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @foreach ($errors->get('piece_identite_type') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>

                        {{-- Numéro --}}
                        <div class="rh-reg-field">
                            <label for="piece_identite_numero" class="rh-reg-label">Numéro de la pièce</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="5" width="20" height="14" rx="2" />
                                    <path d="M7 15h4M15 15h2M7 11h2M11 11h6" />
                                </svg>
                                <input id="piece_identite_numero" type="text" name="piece_identite_numero"
                                    class="rh-reg-input {{ $errors->has('piece_identite_numero') ? 'is-invalid' : '' }}"
                                    value="{{ old('piece_identite_numero') }}" required maxlength="50">
                            </div>
                            @foreach ($errors->get('piece_identite_numero') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>
                    </fieldset>

                    {{-- ============================================================ --}}
                    {{-- SECTION 4 : SÉCURITÉ                                          --}}
                    {{-- ============================================================ --}}
                    <fieldset class="rh-reg-fieldset">
                        <legend>Sécurité du compte</legend>

                        {{-- Mot de passe --}}
                        <div class="rh-reg-field">
                            <label for="password" class="rh-reg-label">Mot de passe</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                                <input id="password" type="password" name="password"
                                    class="rh-reg-input {{ $errors->has('password') ? 'is-invalid' : '' }}" required
                                    autocomplete="new-password" minlength="8">
                            </div>
                            <p class="rh-reg-help">Minimum 8 caractères (majuscule, minuscule, chiffre, caractère
                                spécial).</p>
                            @foreach ($errors->get('password') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>

                        {{-- Confirmation --}}
                        <div class="rh-reg-field">
                            <label for="password_confirmation" class="rh-reg-label">Confirmer le mot de passe</label>
                            <div class="rh-reg-control">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <path d="m22 4-10 10-3-3" />
                                </svg>
                                <input id="password_confirmation" type="password" name="password_confirmation"
                                    class="rh-reg-input" required autocomplete="new-password" minlength="8">
                            </div>
                            @foreach ($errors->get('password_confirmation') as $msg)
                                <p class="rh-reg-error">{{ $msg }}</p>
                            @endforeach
                        </div>
                    </fieldset>

                    {{-- ============================================================ --}}
                    {{-- SECTION 5 : CONSENTEMENTS                                     --}}
                    {{-- ============================================================ --}}
                    <fieldset class="rh-reg-fieldset">
                        <legend>Consentements obligatoires</legend>

                        <label class="rh-reg-consent" for="accepte_cgu">
                            <input type="checkbox" id="accepte_cgu" name="accepte_cgu" value="1"
                                @checked(old('accepte_cgu')) required>
                            <span>
                                J'ai lu et j'accepte les
                                <a href="" target="_blank">Conditions Générales d'Utilisation</a>
                                <span class="req">*</span>
                            </span>
                        </label>
                        @foreach ($errors->get('accepte_cgu') as $msg)
                            <p class="rh-reg-error mb-2">{{ $msg }}</p>
                        @endforeach

                        <label class="rh-reg-consent" for="accepte_notice">
                            <input type="checkbox" id="accepte_notice" name="accepte_notice" value="1"
                                @checked(old('accepte_notice')) required>
                            <span>
                                J'ai lu et j'accepte la
                                <a href="" target="_blank">Notice de confidentialité</a>
                                et j'autorise le traitement de mes données.
                                <span class="req">*</span>
                            </span>
                        </label>
                        @foreach ($errors->get('accepte_notice') as $msg)
                            <p class="rh-reg-error mb-2">{{ $msg }}</p>
                        @endforeach

                        <label class="rh-reg-consent" for="signature_deontologie">
                            <input type="checkbox" id="signature_deontologie" name="signature_deontologie"
                                value="1" @checked(old('signature_deontologie')) required>
                            <span>
                                Je m'engage à respecter la charte de déontologie et à signaler toute situation
                                de conflit d'intérêts.
                                <span class="req">*</span>
                            </span>
                        </label>
                        @foreach ($errors->get('signature_deontologie') as $msg)
                            <p class="rh-reg-error mb-2">{{ $msg }}</p>
                        @endforeach
                    </fieldset>

                    {{-- ============================================================ --}}
                    {{-- ACTIONS                                                       --}}
                    {{-- ============================================================ --}}
                    <div class="rh-reg-actions">
                        <button type="submit" class="rh-reg-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m22 2-7 20-4-9-9-4Z" />
                                <path d="M22 2 11 13" />
                            </svg>
                            Créer mon compte
                        </button>

                        <p class="rh-reg-login">
                            Déjà un compte ?
                            <a href="{{ route('login') }}">Se connecter</a>
                        </p>
                    </div>

                </form>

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
