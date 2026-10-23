<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Page de signature</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
            padding: 50px 60px;
            line-height: 1.6;
        }

        /* ============================================================
           EN-TÊTE AVEC LOGO
        ============================================================ */
        .header {
            text-align: center;
            border-bottom: 3px solid #033f1f;
            padding-bottom: 20px;
            margin-bottom: 35px;
        }

        .header .logo {
            height: 75px;
            margin-bottom: 12px;
        }

        .header h1 {
            color: #033f1f;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .header .sous-titre {
            color: #64748b;
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        .header .badge {
            display: inline-block;
            background: #F9B233;
            color: #033f1f;
            padding: 6px 18px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 10px;
            margin-top: 12px;
            letter-spacing: 1px;
        }

        /* ============================================================
           TITRE
        ============================================================ */
        .titre-section {
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            color: #033f1f;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 30px 0 25px;
        }

        /* ============================================================
           MENTION « LU ET APPROUVÉ »
        ============================================================ */
        .mention-box {
            background: #f4f7f5;
            border: 2px dashed #033f1f;
            border-radius: 12px;
            padding: 28px 25px;
            text-align: center;
            margin-bottom: 35px;
        }

        .mention-label {
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .mention-text {
            font-style: italic;
            font-size: 26px;
            font-weight: 700;
            color: #033f1f;
            letter-spacing: 3px;
        }

        /* ============================================================
           INFORMATIONS DE SIGNATURE
        ============================================================ */
        .info-section {
            margin-bottom: 30px;
        }

        .info-title {
            font-size: 12px;
            font-weight: 700;
            color: #033f1f;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 2px solid #033f1f;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table tr {
            border-bottom: 1px solid #e2e8f0;
        }

        .info-table tr:last-child {
            border-bottom: none;
        }

        .info-table td {
            padding: 9px 0;
            font-size: 11px;
            vertical-align: top;
        }

        .info-table td:first-child {
            color: #64748b;
            font-weight: 600;
            width: 38%;
        }

        .info-table td:last-child {
            color: #1e293b;
            font-weight: 700;
            font-family: DejaVu Sans, monospace;
        }

        /* ============================================================
           TAMPON
        ============================================================ */
        .stamp-container {
            text-align: center;
            margin: 35px 0;
        }

        .stamp {
            display: inline-block;
            border: 3px solid #033f1f;
            color: #033f1f;
            padding: 14px 35px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 3px;
            transform: rotate(-2deg);
            background: rgba(3, 63, 31, 0.03);
        }

        .stamp-check {
            color: #033f1f;
            font-size: 16px;
            margin-right: 6px;
        }

        /* ============================================================
           BLOC SIGNATURE MANUSCRITE (nom en script)
        ============================================================ */
        .signature-block {
            margin-top: 30px;
            padding: 20px 25px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fafbfa;
        }

        .signature-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .signature-nom {
            font-family: DejaVu Sans, serif;
            font-style: italic;
            font-size: 22px;
            font-weight: 700;
            color: #033f1f;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }

        .signature-date {
            font-size: 10px;
            color: #64748b;
        }

        /* ============================================================
           PIED DE PAGE
        ============================================================ */
        .footer {
            position: fixed;
            bottom: 30px;
            left: 60px;
            right: 60px;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 12px;
        }
    </style>
</head>
<body>

    {{-- ============================================================
         EN-TÊTE AVEC LOGO
    ============================================================ --}}
    @php
        // Chemin du logo compatible DomPDF (chemin local) et fallback URL
        $logoPath = file_exists(public_path('images/logo-yako.png'))
            ? public_path('images/logo-yako.png')
            : asset('images/logo-yako.png');
    @endphp

    <div class="header">
        <img src="{{ $logoPath }}" alt="Yako Africa Assurances Vie" class="logo">

        <h1>YAKO AFRICA ASSURANCES VIE</h1>
        <p class="sous-titre">Direction des Ressources Humaines</p>
        <div class="badge">SIGNATURE ÉLECTRONIQUE CERTIFIÉE</div>
    </div>

    {{-- ============================================================
         TITRE
    ============================================================ --}}
    <div class="titre-section">
        Code d'Éthique et de Déontologie
    </div>

    {{-- ============================================================
         MENTION
    ============================================================ --}}
    <div class="mention-box">
        <div class="mention-label">Mention apposée</div>
        <div class="mention-text">« Lu et approuvé »</div>
    </div>

    {{-- ============================================================
         INFORMATIONS DU SIGNATAIRE
    ============================================================ --}}
    <div class="info-section">
        <div class="info-title">Informations du signataire</div>

        <table class="info-table">
            <tr>
                <td>Nom et prénoms</td>
                <td>{{ $document->nom_signataire }} {{ $document->prenom_signataire }}</td>
            </tr>
            <tr>
                <td>Matricule</td>
                <td>{{ $document->matricule_signataire ?? '—' }}</td>
            </tr>
            <tr>
                <td>Adresse e-mail professionnelle</td>
                <td>{{ $document->email_signataire ?? '—' }}</td>
            </tr>
            <tr>
                <td>Date et heure de signature</td>
                <td>{{ \Carbon\Carbon::parse($document->signe_le)->translatedFormat('d F Y à H:i:s') }}</td>
            </tr>
            <tr>
                <td>Code de vérification utilisé</td>
                <td>{{ $document->code_verification ?? '—' }}</td>
            </tr>
            <tr>
                <td>Adresse IP</td>
                <td>{{ $document->ip_signature ?? '—' }}</td>
            </tr>
            <tr>
                <td>Version du document</td>
                <td>{{ $document->version_document ?? '1.0' }}</td>
            </tr>
            <tr>
                <td>Empreinte SHA-256</td>
                <td style="font-size:9px;word-break:break-all;font-family:DejaVu Sans, monospace;">
                    {{ $document->empreinte_signature ?? '—' }}
                </td>
            </tr>
        </table>
    </div>

    {{-- ============================================================
         TAMPON
    ============================================================ --}}
    {{-- <div class="stamp-container">
        <div class="stamp">
            <span class="stamp-check">✓</span> Document signé électroniquement
        </div>
    </div> --}}

    {{-- ============================================================
         BLOC SIGNATURE
    ============================================================ --}}
    <div class="signature-block">
        <div class="signature-label">Signature électronique de l'agent</div>
        <div class="signature-nom">
            {{ $document->nom_signataire }} {{ $document->prenom_signataire }}
        </div>
        <div class="signature-date">
            Signé le
            {{ \Carbon\Carbon::parse($document->signe_le)->translatedFormat('d F Y à H:i:s') }}
        </div>
    </div>

    {{-- ============================================================
         PIED DE PAGE
    ============================================================ --}}
    <div class="footer">
        Ce certificat atteste de la signature électronique du document par l'agent mentionné ci-dessus.<br>
        Document généré le {{ now()->translatedFormat('d F Y à H:i') }} — © {{ date('Y') }} YAKO AFRICA ASSURANCES VIE.
    </div>

</body>
</html>
