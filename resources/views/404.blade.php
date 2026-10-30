<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle version en préparation — SI-RH YAKO AFRICA</title>
    <style>
        :root {
            --vert: #033f1f;
            --or: #F9B233;
            --blanc: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            -webkit-text-size-adjust: 100%;
        }

        body {
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            color: var(--blanc);

            min-height: 100vh;
            min-height: 100dvh;

            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 24px;

            background-image:  url('{{ asset('assets/images/images-2.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(3, 63, 31, .72);
            z-index: 0;
            pointer-events: none;
        }

        .carte {
            position: relative;
            z-index: 1;
            max-width: 620px;
            width: 100%;
            padding: 48px 36px;
            border: 1px solid rgba(249, 178, 51, .35);
            border-radius: 12px;
            background: rgba(4, 74, 37, .85);
        }

        .badge {
            display: inline-block;
            color: var(--blanc);
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 6px 16px;
            border: 1px solid var(--blanc);
            border-radius: 4px;
            margin-bottom: 28px;
        }

        .logo {
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo img {
            max-width: 100px;
            height: auto;
            display: block;
        }

        h1 {
            font-size: clamp(1.6rem, 4vw, 2.2rem);
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        h1 span {
            color: var(--or);
        }

        .sep {
            width: 60px;
            height: 2px;
            margin: 0 auto 28px;
            background: var(--or);
        }

        p.message {
            font-size: 1.05rem;
            line-height: 1.7;
            color: #e6f4ec;
            margin-bottom: 14px;
        }

        p.message strong {
            color: #fff;
        }

        p.sous-message {
            font-size: .95rem;
            line-height: 1.6;
            color: #cfe6d8;
            margin-bottom: 32px;
        }

        /* ===== BOUTONS ===== */
        .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-bottom: 28px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 6px;
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background .2s, border-color .2s, color .2s;
            min-width: 180px;
        }

        /* Bouton Retour — style secondaire (contour doré) */
        .btn-retour {
            background: transparent;
            color: var(--or);
            border-color: var(--or);
        }

        .btn-retour:hover {
            background: rgba(249, 178, 51, .12);
        }

        /* Bouton Modifier mot de passe — style principal (fond doré) */
        .btn-mdp {
            background: var(--or);
            color: var(--vert);
            border-color: var(--or);
        }

        .btn-mdp:hover {
            background: #e0a02a;
            border-color: #e0a02a;
        }

        .btn svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .contact {
            font-size: .9rem;
            color: #cfe6d8;
            line-height: 1.7;
        }

        .contact a {
            color: var(--or);
            text-decoration: none;
            font-weight: 600;
        }

        .contact a:hover {
            text-decoration: underline;
        }

        footer {
            margin-top: 24px;
            padding-bottom: 8px;
            font-size: .78rem;
            color: rgba(255, 255, 255, .6);
            position: relative;
            z-index: 1;
            text-align: center;
            width: 100%;
        }

        /* ===== RESPONSIVE MOBILE ===== */
        @media (max-width:480px) {
            body {
                padding: 16px;
                align-items: flex-start;
                padding-top: 32px;
            }

            .carte {
                padding: 32px 20px;
                border-radius: 10px;
            }

            .logo img {
                max-width: 80px;
            }

            h1 {
                font-size: 1.4rem;
            }

            p.message {
                font-size: .98rem;
            }

            p.sous-message {
                font-size: .9rem;
                margin-bottom: 24px;
            }

            .badge {
                font-size: .7rem;
                padding: 5px 12px;
                letter-spacing: .8px;
            }

            /* Boutons empilés et pleine largeur sur mobile */
            .actions {
                flex-direction: column;
                gap: 10px;
                margin-bottom: 24px;
            }

            .btn {
                width: 100%;
                padding: 14px 18px;
                font-size: .92rem;
            }

            footer {
                margin-top: 20px;
                font-size: .72rem;
            }
        }

        @media (max-width:768px) {
            body {
                background-attachment: scroll;
            }
        }
    </style>
</head>

<body>

    <main class="carte">

        <div class="badge">Nouvelle version · Bientôt disponible</div>

        <div class="logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="YAKO AFRICA Assurances Vie">
        </div>

        <h1>Une <span>nouvelle version</span> arrive</h1>

        <div class="sep"></div>

        <p class="message">
            La plateforme <strong>SI-RH</strong> de
            <strong>YAKO AFRICA Assurances Vie</strong> se modernise pour
            <strong>mieux vous servir</strong>.
        </p>

        <p class="sous-message">
            Une interface plus claire, des parcours simplifiés et de nouvelles
            fonctionnalités seront bientôt disponibles. Merci de votre patience.
        </p>

        <!-- ===== BOUTONS D'ACTION ===== -->
        <div class="actions">

            <a href="javascript:history.back()" class="btn btn-retour">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5" />
                    <path d="M12 19l-7-7 7-7" />
                </svg>
                Retour
            </a>

            {{-- <a href="{{ route('password.request') }}" class="btn btn-mdp">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
                Mot de passe oublié ?
            </a> --}}

        </div>

        <p class="contact">
            Besoin d'aide pendant la transition ? Contactez le
            <a href="mailto:supportdsi@yakoafricassur.com">support IT</a>.
        </p>

        <footer>© YAKO AFRICA Assurances Vie — SI-RH</footer>

    </main>

</body>

</html>
