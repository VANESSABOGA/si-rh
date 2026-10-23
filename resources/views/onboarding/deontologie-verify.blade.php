@extends('layouts.onboarding')

@section('content')
    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-green-light: #f4f7f5;
            --yako-gold: #F9B233;
            --yako-radius: 20px;
        }

        .page-content {
            background: linear-gradient(180deg, var(--yako-green-light) 0%, #ffffff 320px);
            min-height: 100vh;
        }

        .card-yako {
            border-radius: var(--yako-radius);
            border: 1px solid rgba(3, 63, 31, 0.06);
            box-shadow: 0 20px 50px -12px rgba(3, 63, 31, 0.12);
        }

        .btn-yako-primary {
            background-color: var(--yako-green);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 13px 30px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-yako-primary:hover {
            background-color: var(--yako-green-dark);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(3, 63, 31, 0.25);
        }

        .code-input {
            width: 100%;
            height: 70px;
            text-align: center;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 1rem;
            color: var(--yako-green);
            background: #ffffff;
            border: 2px solid #dfe5ea;
            border-radius: 14px;
            outline: none;
            transition: all 0.2s ease;
            padding-left: 1.2rem;
        }
        .code-input:focus {
            border-color: var(--yako-green);
            box-shadow: 0 0 0 .25rem rgba(3, 63, 31, .15);
        }
        .code-input.is-invalid { border-color: #dc3545; }

        .rh-reg-status {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .85rem;
            margin-bottom: 1.25rem;
        }

        .rh-reg-info {
            display: flex;
            gap: .7rem;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding: .85rem 1rem;
            background: rgba(249, 178, 51, .14);
            border: 1px solid rgba(249, 178, 51, .35);
            border-left: 4px solid var(--yako-gold);
            border-radius: 10px;
            font-size: .85rem;
            line-height: 1.55;
            color: #3f3a2a;
        }

        .icon-shield {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(3, 63, 31, 0.08);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--yako-green);
            font-size: 2.5rem;
        }
    </style>

    <div class="page-content py-5">
        <div class="container-fluid px-3 mx-auto" style="max-width: 620px;">

            {{-- Stepper --}}
            <div class="stepper mb-5" style="display:flex;align-items:center;justify-content:center;">
                <div class="stepper-item" style="display:flex;flex-direction:column;align-items:center;min-width:90px;">
                    <span class="stepper-circle done" style="width:40px;height:40px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:var(--yako-green);color:#fff;font-weight:700;">
                        <i class="bx bx-check fs-5"></i>
                    </span>
                    <span class="stepper-label text-yako-green fw-semibold mt-2" style="font-size:.78rem;">Mon profil</span>
                </div>
                <div class="stepper-line done" style="height:2px;width:60px;background:var(--yako-green);margin-top:-22px;"></div>
                <div class="stepper-item" style="display:flex;flex-direction:column;align-items:center;min-width:90px;">
                    <span class="stepper-circle active" style="width:40px;height:40px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:var(--yako-gold);color:var(--yako-green-dark);font-weight:700;box-shadow:0 0 0 5px rgba(249,178,51,.18);">2</span>
                    <span class="stepper-label text-yako-green fw-semibold mt-2" style="font-size:.78rem;">Déontologie</span>
                </div>
                <div class="stepper-line" style="height:2px;width:60px;background:#e3e8e5;margin-top:-22px;"></div>
                <div class="stepper-item" style="display:flex;flex-direction:column;align-items:center;min-width:90px;">
                    <span class="stepper-circle pending" style="width:40px;height:40px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:#eef1ef;color:#9aa5a0;font-weight:700;">3</span>
                    <span class="stepper-label text-muted mt-2" style="font-size:.78rem;">Bienvenue</span>
                </div>
            </div>

            {{-- Carte --}}
            <div class="card card-yako bg-white">
                <div class="card-body p-4 p-md-5">

                    {{-- Icône + titre --}}
                    <div class="text-center mb-4">
                        <div class="icon-shield mb-3">
                            <i class="bx bx-shield-quarter"></i>
                        </div>
                        <h4 class="fw-bold text-yako-green mb-1">Vérification par code</h4>
                        <p class="text-muted mb-0 small">Signature du Code de Déontologie</p>
                    </div>

                    {{-- Statut --}}
                    @if (session('status'))
                        <div class="rh-reg-status d-flex align-items-center gap-2">
                            <i class="bx bx-check-circle"></i>
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- Erreurs --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 mb-3">
                            <i class="bx bx-error-circle me-1"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    {{-- Info --}}
                    <div class="rh-reg-info">
                        <i class="bx bx-envelope fs-5" style="color: var(--yako-green); margin-top:2px;"></i>
                        <div>
                            Un code à 6 chiffres a été envoyé à
                            <strong>{{ $emailMasque }}</strong>.
                            Saisissez-le ci-dessous (valable 10 minutes).
                        </div>
                    </div>

                    {{-- Formulaire --}}
                    <form action="{{ route('onboarding.deontologie.verify.submit') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="code" class="form-label fw-semibold text-yako-green small">
                                Code de vérification
                            </label>
                            <input
                                id="code"
                                type="text"
                                name="code"
                                class="code-input {{ $errors->has('code') ? 'is-invalid' : '' }}"
                                inputmode="numeric"
                                pattern="[0-9]{6}"
                                maxlength="6"
                                required
                                autofocus
                                autocomplete="one-time-code"
                                placeholder="••••••"
                            >
                            @error('code')
                                <p class="text-danger small mt-2 mb-0">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-yako-primary w-100 shadow-sm">
                            <i class="bx bx-check-shield me-1"></i> Vérifier et signer
                        </button>
                    </form>

                    {{-- Liens --}}
                    <div class="d-flex align-items-center justify-content-between mt-4 small">
                        <a href="{{ route('onboarding.deontologie') }}"
                           class="text-secondary text-decoration-none">
                            <i class="bx bx-arrow-back me-1"></i> Retour
                        </a>

                        <form action="{{ route('onboarding.deontologie.resend') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit"
                                    class="btn btn-link p-0 text-yako-green fw-semibold text-decoration-none small">
                                <i class="bx bx-refresh me-1"></i> Renvoyer le code
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
