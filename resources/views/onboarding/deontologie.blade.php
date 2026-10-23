@extends('layouts.onboarding')

@section('content')
    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-green-light: #f4f7f5;
            --yako-gold: #F9B233;
            --yako-gold-hover: #e09d20;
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

        .btn-yako-primary:hover,
        .btn-yako-primary:focus {
            background-color: var(--yako-green-dark);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(3, 63, 31, 0.25);
        }

        .btn-yako-primary:disabled {
            background-color: #cbd5c9;
            transform: none;
            box-shadow: none;
        }

        .text-yako-green {
            color: var(--yako-green) !important;
        }

        /* Stepper */
        .stepper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
        }

        .stepper-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 1;
            min-width: 90px;
        }

        .stepper-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .stepper-circle.done {
            background-color: var(--yako-green);
            color: #fff;
        }

        .stepper-circle.active {
            background-color: var(--yako-gold);
            color: var(--yako-green-dark);
            box-shadow: 0 0 0 5px rgba(249, 178, 51, 0.18);
        }

        .stepper-circle.pending {
            background-color: #eef1ef;
            color: #9aa5a0;
        }

        .stepper-label {
            font-size: 0.78rem;
            font-weight: 600;
            margin-top: 8px;
        }

        .stepper-line {
            height: 2px;
            width: 60px;
            background-color: #e3e8e5;
            margin-top: -22px;
        }

        .stepper-line.done {
            background-color: var(--yako-green);
        }

        /* Visionneuse PDF */
        .pdf-viewer-container {
            border: 1px solid #e7ebe8;
            border-radius: 16px;
            overflow: hidden;
            background-color: #ffffff;
        }

        .pdf-toolbar {
            background-color: #fafbfa;
            border-bottom: 1px solid #edf0ee;
            padding: 14px 20px;
        }

        .consent-box {
            background-color: #fafbfa;
            border: 2px solid #edf0ee;
            border-radius: 16px;
            padding: 22px;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .consent-box:has(input:checked) {
            border-color: var(--yako-green);
            background-color: rgba(3, 63, 31, 0.03);
        }

        .form-check-input:checked {
            background-color: var(--yako-green);
            border-color: var(--yako-green);
        }

        .form-check-input {
            width: 1.15em;
            height: 1.15em;
            margin-top: 0.2em;
        }

        .info-pill {
            background-color: rgba(3, 63, 31, 0.06);
            color: var(--yako-green);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 0.78rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
    </style>

    <div class="page-content py-5">
        <div class="container-fluid px-3 mx-auto" style="max-width: 880px;">

            {{-- Stepper d'onboarding --}}
            <div class="stepper mb-5">
                <div class="stepper-item">
                    <a href="{{ route('onboarding.profil') }}" class="text-decoration-none">
                        <span class="stepper-circle done"><i class="bx bx-check fs-5"></i></span>
                    </a>
                    <span class="stepper-label text-yako-green">Mon profil</span>
                </div>
                <div class="stepper-line done"></div>
                <div class="stepper-item">
                    <span class="stepper-circle active">2</span>
                    <span class="stepper-label text-yako-green">Déontologie</span>
                </div>
                <div class="stepper-line"></div>
                <div class="stepper-item">
                    <span class="stepper-circle pending">3</span>
                    <span class="stepper-label text-muted">Bienvenue</span>
                </div>
            </div>

            {{-- Carte Principale --}}
            <div class="card card-yako bg-white">
                <div class="card-body p-4 p-md-5">

                    {{-- En-tête --}}
                    <div class="d-flex align-items-center border-bottom pb-4 mb-4">
                        <div class="me-3 p-2 bg-light rounded-3">
                            <img src="{{ asset('assets/images/logo-yako.png') }}" width="60" alt="Logo Yako Africa">
                        </div>
                        <div>
                            <h4 class="fw-bold text-yako-green mb-1">Code d'Éthique et de Déontologie</h4>
                            <p class="text-muted mb-0 small">YAKO AFRICA ASSURANCES VIE</p>
                        </div>
                    </div>

                    {{-- Messages de feedback --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-4 d-flex align-items-center gap-2 p-3" role="alert">
                            <i class="bx bx-check-circle fs-4"></i>
                            <div>{{ session('success') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-4 d-flex align-items-center gap-2 p-3" role="alert">
                            <i class="bx bx-error-circle fs-4"></i>
                            <div>{{ $errors->first() }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @php
                        $documentDeontologie = null;
                        if (Auth::user()->agent && Auth::user()->agent->documents) {
                            foreach (Auth::user()->agent->documents as $document) {
                                if ($document->type === 'deontologie' && $document->statut === 'valide') {
                                    $documentDeontologie = $document;
                                    break;
                                }
                            }
                        }
                    @endphp

                    @if ($documentDeontologie)

                        {{-- DOCUMENT DÉJÀ SIGNÉ --}}
                        <div class="p-4 rounded-4 mb-4" style="background-color: rgba(3, 63, 31, 0.05); border: 1px solid rgba(3, 63, 31, 0.15);">
                            <div class="d-flex align-items-start gap-3">
                                <div class="bg-success text-white rounded-circle p-2 d-flex align-items-center justify-content-center">
                                    <i class="bx bx-check fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-yako-green mb-1">Code de déontologie signé</h5>
                                    <p class="text-muted mb-2">Votre signature électronique a bien été enregistrée et validée.</p>
                                    <div class="info-pill">
                                        <i class="bx bx-calendar"></i>
                                        Signé le {{ \Carbon\Carbon::parse($documentDeontologie->updated_at)->format('d/m/Y à H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="border rounded-4 p-4 mb-5" style="background-color: #fafbfa;">
                            <div class="row align-items-center g-3">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-white p-3 rounded-3 border shadow-sm">
                                            <i class="bx bxs-file-pdf text-danger fs-1"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Code d'Éthique et de Déontologie</h6>
                                            <small class="text-muted d-block">Format PDF — Document officiel certifié</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <a href="{{ asset('storage/' . $documentDeontologie->chemin) }}" class="btn btn-outline-dark w-100 w-md-auto" target="_blank">
                                        <i class="bx bx-download me-1"></i> Télécharger
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('onboarding.bienvenue') }}" class="btn btn-yako-primary shadow-sm">
                                Continuer <i class="bx bx-right-arrow-alt ms-1"></i>
                            </a>
                        </div>

                    @else

                        {{-- DOCUMENT À SIGNER --}}
                        <div class="mb-4">
                            <h5 class="fw-bold text-yako-green mb-2">Consultation & Signature</h5>
                            <p class="text-muted mb-0">
                                Veuillez lire attentivement le document ci-dessous. L'acceptation de ce code est requise pour finaliser votre onboarding.
                            </p>
                        </div>

                        {{-- Visionneuse PDF --}}
                        <div class="pdf-viewer-container mb-4">
                            <div class="pdf-toolbar d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bx bxs-file-pdf text-danger fs-4"></i>
                                    <span class="fw-semibold small">Code_de_déontologie_YAKOAFRICA.pdf</span>
                                </div>
                                <a href="{{ asset('documents/code_deontologie_YAKOAFRICA.pdf') }}" target="_blank" class="btn btn-sm btn-light border text-secondary">
                                    <i class="bx bx-fullscreen me-1"></i> Plein écran
                                </a>
                            </div>

                            <iframe src="{{ asset('documents/code_deontologie_YAKOAFRICA.pdf') }}" id="docIframe" width="100%" height="520px" style="border:0;" title="Code d'Éthique et de Déontologie"></iframe>
                        </div>

                        {{-- Note d'avertissement --}}
                        <div class="alert alert-warning border-0 d-flex align-items-start gap-3 mb-4 p-3 rounded-4">
                            <i class="bx bx-info-circle fs-4 text-warning-emphasis flex-shrink-0 mt-1"></i>
                            <div class="small text-warning-emphasis">
                                <strong>Engagement réglementaire :</strong> En cochant la case ci-dessous, vous apposez votre signature électronique sur ce document et vous vous engagez à en respecter toutes les clauses.
                            </div>
                        </div>

                        <form action="{{ route('onboarding.deontologie.sign') }}" method="POST">
                            @csrf

                            <div class="consent-box mb-4">
                                <div class="form-check d-flex gap-2">
                                    <input class="form-check-input" type="checkbox" name="consentement" id="consentement" value="1" required onchange="toggleSubmitButton(this)">
                                    <label class="form-check-label text-dark" for="consentement">
                                        Je certifie avoir lu et compris l'intégralité du <strong>Code d'Éthique et de Déontologie</strong> de Yako Africa Assurances Vie et j'en accepte pleinement les termes et obligations.
                                    </label>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="d-flex align-items-center justify-content-between pt-2">
                                <a href="{{ route('onboarding.profil') }}" class="btn btn-light border px-4 fw-medium text-secondary">
                                    <i class="bx bx-left-arrow-alt me-1"></i> Retour
                                </a>

                                <button type="submit" id="btnSubmit" class="btn btn-yako-primary shadow-sm" disabled>
                                    <i class="bx bx-pen me-1"></i> Signer et valider
                                </button>
                            </div>
                        </form>

                    @endif

                </div>
            </div>

        </div>
    </div>

    <script>
        function toggleSubmitButton(checkbox) {
            const btn = document.getElementById('btnSubmit');
            btn.disabled = !checkbox.checked;
        }
    </script>
@endsection
