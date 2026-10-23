<x-guest-layout>

    {{-- ========================================================================
        CSS scopé — Charte RH (#033f1f & #F9B233)
        Styles autonomes : ne dépendent ni de Tailwind ni de Bootstrap.
    ========================================================================= --}}
    <style>
        .rh-reg {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-soft: rgba(3, 63, 31, 0.07);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-gold-soft: rgba(249, 178, 51, 0.14);
            --rh-border: #dfe5ea;
            --rh-muted: #64748b;
            font-family: inherit;
        }

        /* En-tête */
        .rh-reg-head { text-align: center; margin-bottom: 1.25rem; }
        .rh-reg-badge {
            width: 56px; height: 56px; margin: 0 auto .75rem;
            display: flex; align-items: center; justify-content: center;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            color: var(--rh-gold);
            box-shadow: 0 8px 18px rgba(3, 63, 31, .25);
            border-bottom: 3px solid var(--rh-gold);
        }
        .rh-reg-badge svg { width: 28px; height: 28px; }
        .rh-reg-title { margin: 0; font-size: 1.25rem; font-weight: 700; color: var(--rh-primary); letter-spacing: -.01em; }
        .rh-reg-sub { margin: .25rem 0 0; font-size: .82rem; color: var(--rh-muted); }

        /* Encart d'information */
        .rh-reg-info {
            display: flex; gap: .7rem; align-items: flex-start;
            margin-bottom: 1.5rem; padding: .85rem 1rem;
            background: var(--rh-gold-soft);
            border: 1px solid rgba(249, 178, 51, .35);
            border-left: 4px solid var(--rh-gold);
            border-radius: 10px;
            font-size: .84rem; line-height: 1.55; color: #3f3a2a;
        }
        .rh-reg-info svg { width: 20px; height: 20px; flex-shrink: 0; margin-top: .1rem; color: var(--rh-primary); }
        .rh-reg-info strong { color: var(--rh-primary); font-weight: 700; white-space: nowrap; }

        /* Champs */
        .rh-reg-field { margin-bottom: 1.1rem; }
        .rh-reg-label { display: block; margin-bottom: .35rem; font-size: .82rem; font-weight: 600; color: var(--rh-primary); }
        .rh-reg-control { position: relative; }
        .rh-reg-control svg {
            position: absolute; left: .85rem; top: 50%; transform: translateY(-50%);
            width: 18px; height: 18px; color: var(--rh-primary); opacity: .65; pointer-events: none;
            transition: opacity .2s ease;
        }
        .rh-reg-input {
            display: block; width: 100%; box-sizing: border-box;
            padding: .7rem .9rem .7rem 2.6rem;
            font-size: .92rem; color: #0f172a;
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: 10px;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .rh-reg-input::placeholder { color: #a3aebb; }
        .rh-reg-input:focus { border-color: var(--rh-gold); box-shadow: 0 0 0 .2rem rgba(249, 178, 51, .25); }
        .rh-reg-control:focus-within svg { opacity: 1; }
        .rh-reg-input.is-invalid { border-color: #dc3545; }
        .rh-reg-error { margin: .4rem 0 0; font-size: .78rem; color: #dc3545; }

        /* Actions */
        .rh-reg-actions { margin-top: 1.5rem; }
        .rh-reg-btn {
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            width: 100%; padding: .75rem 1rem;
            font-size: .92rem; font-weight: 700; color: var(--rh-primary);
            background: var(--rh-gold);
            border: 1px solid var(--rh-gold);
            border-radius: 10px; cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .06);
            transition: background-color .2s ease, transform .2s ease, box-shadow .2s ease;
        }
        .rh-reg-btn:hover, .rh-reg-btn:focus-visible {
            background: var(--rh-gold-hover); border-color: var(--rh-gold-hover);
            transform: translateY(-1px); box-shadow: 0 6px 14px rgba(249, 178, 51, .35); outline: none;
        }
        .rh-reg-btn svg { width: 18px; height: 18px; }

        .rh-reg-login { margin-top: 1.1rem; text-align: center; font-size: .84rem; color: var(--rh-muted); }
        .rh-reg-login a { color: var(--rh-primary); font-weight: 600; text-decoration: none; border-bottom: 1px solid var(--rh-gold); }
        .rh-reg-login a:hover { color: var(--rh-primary-dark); }
    </style>

    {{-- <div class="rh-reg"> --}}

        {{-- En-tête --}}
        <div class="rh-reg-head">
            {{-- <div class="rh-reg-badge" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M19 8v6M22 11h-6" />
                </svg>
            </div> --}}
            <h1 class="rh-reg-title">Créer mon compte 2222222222222222222222222222</h1>
            <p class="rh-reg-sub">Étape 1 sur 2 — Vérification de votre email</p>
        </div>

        {{-- Information --}}
        <div class="rh-reg-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 16v-4M12 8h.01" />
            </svg>
            <div>
                Renseignez votre adresse email professionnelle
                (<strong>@@yakoafricassur.com</strong> ou <strong>@@assurfinance.com</strong>).
                Un code de vérification vous sera envoyé.
            </div>
        </div>

        <form method="POST" action="{{ route('register.send') }}">
            @csrf

            {{-- Email --}}
            <div class="rh-reg-field">
                <label for="email" class="rh-reg-label">{{ __('Email professionnel') }}</label>
                <div class="rh-reg-control">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="16" rx="2" />
                        <path d="m22 7-10 6L2 7" />
                    </svg>
                    <input id="email" type="email" name="email"
                        class="rh-reg-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        value="{{ old('email') }}" required autofocus autocomplete="username"
                        placeholder="prenom.nom@yakoafricassur.com">
                </div>
                @foreach ($errors->get('email') as $message)
                    <p class="rh-reg-error" role="alert">{{ $message }}</p>
                @endforeach
            </div>

            {{-- Confirmation email --}}
            <div class="rh-reg-field">
                <label for="email_confirmation" class="rh-reg-label">{{ __('Confirmer l\'email') }}</label>
                <div class="rh-reg-control">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <path d="m22 4-10 10-3-3" />
                    </svg>
                    <input id="email_confirmation" type="email" name="email_confirmation"
                        class="rh-reg-input {{ $errors->has('email_confirmation') ? 'is-invalid' : '' }}"
                        value="{{ old('email_confirmation') }}" required autocomplete="off"
                        onpaste="return false" placeholder="Saisissez à nouveau votre email">
                </div>
                @foreach ($errors->get('email_confirmation') as $message)
                    <p class="rh-reg-error" role="alert">{{ $message }}</p>
                @endforeach
            </div>

            {{-- Actions --}}
            <div class="rh-reg-actions">
                <button type="submit" class="rh-reg-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m22 2-7 20-4-9-9-4Z" />
                        <path d="M22 2 11 13" />
                    </svg>
                    {{ __('Recevoir le code') }}
                </button>

                <p class="rh-reg-login">
                    {{ __('Déjà inscrit ?') }}
                    <a href="{{ route('login') }}">Se connecter</a>
                </p>
            </div>
        </form>
    {{-- </div> --}}

</x-guest-layout>
