@extends('layouts.main')

@section('title', $title ?? 'Une erreur est survenue')

@section('content')

    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-green-light: #e8f2ec;
            --yako-gold: #F9B233;
            --yako-gold-dark: #c98a0a;
            --yako-bg: #f5f7f6;
            --yako-text: #263238;
            --yako-muted: #6c757d;
        }

        .error-page {
            min-height: calc(100vh - 120px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: var(--yako-bg);
        }

        .error-card {
            width: 100%;
            max-width: 650px;
            background: #fff;
            border-radius: 20px;
            padding: 50px 40px;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(3, 63, 31, 0.08);
        }

        .error-icon {
            width: 110px;
            height: 110px;
            margin: 0 auto 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--yako-green-light);
            color: var(--yako-green);
            font-size: 48px;
        }

        .error-code {
            font-size: 72px;
            line-height: 1;
            font-weight: 800;
            color: var(--yako-green);
            margin-bottom: 15px;
            letter-spacing: -2px;
        }

        .error-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--yako-text);
            margin-bottom: 15px;
        }

        .error-message {
            max-width: 520px;
            margin: 0 auto 30px;
            color: var(--yako-muted);
            font-size: 16px;
            line-height: 1.7;
        }

        .error-reference {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            background: #f8f9fa;
            border-radius: 8px;
            color: #6c757d;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .error-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-yako {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 180px;
            padding: 12px 22px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s ease;
            border: none;
            cursor: pointer;
        }

        .btn-yako-primary {
            background: var(--yako-green);
            color: #fff;
        }

        .btn-yako-primary:hover {
            background: var(--yako-green-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-yako-secondary {
            background: #fff;
            color: var(--yako-green);
            border: 1px solid #dce5df;
        }

        .btn-yako-secondary:hover {
            background: var(--yako-green-light);
            color: var(--yako-green);
        }

        @media (max-width: 576px) {

            .error-card {
                padding: 40px 22px;
            }

            .error-code {
                font-size: 58px;
            }

            .error-title {
                font-size: 23px;
            }

            .error-actions {
                flex-direction: column;
            }

            .btn-yako {
                width: 100%;
            }
        }


        .agent-notification {
            margin-top: 25px;
            text-align: left;
            border: 1px solid #f0d58a;
            border-radius: 14px;
            overflow: hidden;
            background: #fffdf6;
        }

        .agent-notification-header {
            display: flex;
            align-items: center;
            gap: 10px;

            padding: 14px 20px;

            background: #F9B233;
            color: #033f1f;

            font-size: 16px;
            font-weight: 700;
        }

        .agent-notification-header i {
            font-size: 20px;
        }

        .agent-information {
            padding: 10px 20px;
        }

        .agent-row {
            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 15px;

            padding: 14px 0;

            border-bottom: 1px solid #eee;
        }

        .agent-row:last-child {
            border-bottom: none;
        }

        .agent-label {
            display: flex;
            align-items: center;
            gap: 8px;

            color: #6c757d;
            font-size: 14px;
        }

        .agent-label i {
            color: #033f1f;
        }

        .agent-row strong {
            color: #263238;
            text-align: right;
        }

        .agent-action {
            padding: 20px;

            text-align: center;

            background: #fafafa;
        }

        .btn-agent-career {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 8px;

            padding: 11px 20px;

            border-radius: 9px;

            background: #033f1f;
            color: #fff;

            text-decoration: none;

            font-weight: 600;

            transition: all .2s ease;
        }

        .btn-agent-career:hover {
            background: #012411;
            color: #fff;

            transform: translateY(-1px);
        }
    </style>

    @php
        /*
        |--------------------------------------------------------------------------
        | Paramètres par défaut
        |--------------------------------------------------------------------------
        */

        $errorCode = $code ?? 500;

        $errorTitle = $title ?? 'Une erreur est survenue';

        $errorMessage = $message ?? 'Une erreur inattendue est survenue. Veuillez réessayer ultérieurement.';

        /*
                                |--------------------------------------------------------------------------
                                | Icône selon le code d'erreur
        |--------------------------------------------------------------------------
        */

$icon = match ((int) $errorCode) {
    403 => 'bi bi-shield-lock',
    404 => 'bi bi-search',
    419 => 'bi bi-clock-history',
    422 => 'bi bi-exclamation-diamond',
    429 => 'bi bi-hourglass-split',
    500 => 'bi bi-exclamation-triangle',
    503 => 'bi bi-tools',
    default => 'bi bi-exclamation-circle',
        };
    @endphp

    <div class="error-page">

        <div class="error-card">

            {{-- Icône --}}
            <div class="error-icon">
                <i class="{{ $icon }}"></i>
            </div>

            {{-- Code erreur --}}
            <div class="error-code">
                {{ $errorCode }}
            </div>

            {{-- Titre --}}
            <h1 class="error-title">
                {{ $errorTitle }}
            </h1>

            {{-- Message --}}
            <p class="error-message">
                {{ $errorMessage }}
            </p>

            {{-- Référence optionnelle --}}
            @isset($reference)
                @if ($reference)
                    <div class="error-reference">
                        <i class="bi bi-info-circle"></i>
                        <span>
                            Référence : <strong>{{ $reference }}</strong>
                        </span>
                    </div>
                @endif
            @endisset


            {{-- Message principal --}}
            <div class="error-message">
                {{ $message }}
            </div>


            {{-- Informations de l'agent trouvé --}}
            @if (isset($agent) && $agent)

                <div class="agent-notification">

                    <div class="agent-notification-header">
                        <i class="bi bi-person-check-fill"></i>

                        <span>Agent déjà enregistré</span>
                    </div>


                    <div class="agent-information">

                        <div class="agent-row">
                            <span class="agent-label">
                                <i class="bi bi-person"></i>
                                Nom et prénom
                            </span>

                            <strong>
                                {{ $agent->nom }}
                                {{ $agent->prenom }}
                            </strong>
                        </div>


                        <div class="agent-row">
                            <span class="agent-label">
                                <i class="bi bi-card-text"></i>
                                Matricule
                            </span>

                            <strong>
                                {{ $agent->matricule }}
                            </strong>
                        </div>


                        @if ($agent->email)
                            <div class="agent-row">
                                <span class="agent-label">
                                    <i class="bi bi-envelope"></i>
                                    Email
                                </span>

                                <strong>
                                    {{ $agent->email }}
                                </strong>
                            </div>
                        @endif

                    </div>


                    {{-- Bouton carrière --}}
                    {{-- <div class="agent-action">

                        <a href="{{ route('admins.agents.edit', $agent->id) }}" class="btn-agent-career">

                            <i class="bi bi-pencil-square"></i>

                            Modifier la carrière

                        </a>

                    </div> --}}

                </div>

            @endif


            {{-- Actions --}}
            <div class="error-actions">

                {{-- Retour page précédente --}}
                <button type="button" class="btn-yako btn-yako-secondary" onclick="retourPagePrecedente()">
                    <i class="bi bi-arrow-left"></i>
                    Retour
                </button>

                {{-- Accueil --}}
                @isset($homeUrl)
                    @if ($homeUrl)
                        <a href="{{ $homeUrl }}" class="btn-yako btn-yako-primary">
                            <i class="bi bi-house"></i>
                            Accueil
                        </a>
                    @endif
                @else
                    <a href="{{ url('/') }}" class="btn-yako btn-yako-primary">
                        <i class="bi bi-house"></i>
                        Accueil
                    </a>
                @endisset

            </div>

        </div>

    </div>

    <script>
        function retourPagePrecedente() {

            // Vérifie si une page précédente existe
            if (document.referrer && document.referrer !== window.location.href) {
                window.history.back();
            } else {
                // Si aucune page précédente n'est disponible
                window.location.href = "{{ $homeUrl ?? url('/') }}";
            }
        }
    </script>

@endsection
