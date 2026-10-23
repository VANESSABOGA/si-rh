<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Déclaration de conflit d'intérêts — {{ $declaration->reference ?? 'DECL-' . $declaration->id }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 7.5px;
            color: #1f2937;
            line-height: 1.3;
            background: #fff;
        }

        /* ============================================================
           PAGE A4 — HAUTEUR FIXE STRICTE
        ============================================================ */
        .page {
            width: 210mm;
            height: 297mm;
            padding: 10mm 14mm 12mm 14mm;
            position: relative;
            overflow: hidden;
            background: #fff;
        }

        /* ============================================================
           FILIGRANE
        ============================================================ */
        .watermark {
            position: absolute;
            top: 42%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 65px;
            font-weight: 900;
            color: rgba(3, 63, 31, 0.025);
            letter-spacing: 6px;
            white-space: nowrap;
            z-index: 0;
        }

        /* ============================================================
           EN-TÊTE
        ============================================================ */
        .header {
            width: 100%;
            display: table;
            border-bottom: 1.5px solid #033f1f;
            padding-bottom: 5px;
            margin-bottom: 6px;
            position: relative;
            z-index: 1;
        }

        .header-left, .header-right {
            display: table-cell;
            vertical-align: middle;
        }

        .header-left { width: 72%; }
        .header-right { width: 28%; text-align: right; }

        .logo {
            width: 48px;
            height: auto;
            vertical-align: middle;
            margin-right: 6px;
        }

        .header-text {
            display: inline-block;
            vertical-align: middle;
        }

        .header-text h1 {
            color: #033f1f;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: .3px;
            text-transform: uppercase;
            margin-bottom: 1px;
        }

        .header-text p {
            color: #64748b;
            font-size: 6.5px;
            font-weight: 600;
            letter-spacing: .3px;
            text-transform: uppercase;
        }

        .document-label {
            display: inline-block;
            padding: 3px 6px;
            border: 1px solid #033f1f;
            color: #033f1f;
            font-size: 6px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
            text-align: center;
            line-height: 1.2;
        }

        /* ============================================================
           TITRE
        ============================================================ */
        .document-title {
            text-align: center;
            margin: 4px 0 5px;
            position: relative;
            z-index: 1;
        }

        .document-title .classification {
            color: #64748b;
            font-size: 6px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .document-title h2 {
            color: #033f1f;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .title-line {
            width: 34px;
            height: 1.5px;
            background: #F9B233;
            margin: 3px auto 0;
        }

        /* ============================================================
           RÉFÉRENCE
        ============================================================ */
        .reference-box {
            width: 100%;
            background: #f7f9f8;
            border: 1px solid #d7e0db;
            border-left: 3px solid #033f1f;
            padding: 4px 8px;
            margin-bottom: 6px;
            position: relative;
            z-index: 1;
        }

        .reference-table {
            width: 100%;
            border-collapse: collapse;
        }

        .reference-table td {
            vertical-align: middle;
        }

        .reference-label {
            width: 32%;
            color: #64748b;
            font-size: 6.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .reference-number {
            width: 38%;
            color: #033f1f;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .reference-date {
            width: 30%;
            text-align: right;
            color: #475569;
            font-size: 6.5px;
        }

        /* ============================================================
           BADGE STATUT
        ============================================================ */
        .status-line {
            text-align: right;
            margin-bottom: 4px;
            position: relative;
            z-index: 1;
        }

        /* ============================================================
           SECTIONS
        ============================================================ */
        .section {
            margin-bottom: 6px;
            position: relative;
            z-index: 1;
        }

        .section:last-of-type {
            margin-bottom: 0;
        }

        .section-title {
            color: #033f1f;
            font-size: 7px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .6px;
            border-bottom: 1px solid #F9B233;
            padding-bottom: 2px;
            margin-bottom: 3px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* ============================================================
           TABLEAUX
        ============================================================ */
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table tr {
            border-bottom: 1px solid #edf0ef;
        }

        .info-table tr:last-child {
            border-bottom: none;
        }

        .info-table td {
            padding: 2px 2px;
            vertical-align: top;
            font-size: 7px;
            line-height: 1.25;
        }

        .info-table td:first-child {
            width: 28%;
            color: #64748b;
            font-weight: 600;
        }

        .info-table td:last-child {
            width: 72%;
            color: #1e293b;
            font-weight: 600;
        }

        /* Description longue — limite hauteur */
        .description-cell {
            max-height: 50px;
            overflow: hidden;
        }

        /* ============================================================
           BADGES
        ============================================================ */
        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 2px;
            font-size: 6.5px;
            font-weight: 800;
            letter-spacing: .2px;
        }

        .badge-ok {
            color: #176b42;
            background: #eef7f2;
            border: 1px solid #b9ddc9;
        }

        .badge-ko {
            color: #9b1c1c;
            background: #fff3f3;
            border: 1px solid #e8baba;
        }

        .badge-info {
            color: #0d47a1;
            background: #eaf2fb;
            border: 1px solid #bfd6ee;
        }

        .badge-warn {
            color: #8a5a00;
            background: #fff8e6;
            border: 1px solid #f0d68a;
        }

        /* ============================================================
           TAGS
        ============================================================ */
        .tag {
            display: inline-block;
            color: #033f1f;
            background: #f1f6f3;
            border: 1px solid #cbdcd2;
            padding: 1px 4px;
            margin: 1px 2px 1px 0;
            border-radius: 2px;
            font-size: 6px;
            font-weight: 700;
        }

        /* ============================================================
           DÉCLARATION SUR L'HONNEUR
        ============================================================ */
        .honneur-box {
            background: #f8faf9;
            border-left: 2.5px solid #033f1f;
            padding: 4px 7px;
            font-size: 6.8px;
            color: #334155;
            line-height: 1.35;
        }

        .honneur-box strong {
            display: block;
            color: #033f1f;
            font-size: 6.8px;
            margin-bottom: 1px;
            font-style: normal;
        }

        /* ============================================================
           CONSENTEMENT
        ============================================================ */
        .consent-ok { color: #176b42; font-weight: 700; }
        .consent-ko { color: #9b1c1c; font-weight: 700; }

        /* ============================================================
           FOOTER
        ============================================================ */
        .footer {
            position: absolute;
            bottom: 6mm;
            left: 14mm;
            right: 14mm;
            border-top: 1px solid #dfe5e2;
            padding-top: 3px;
            text-align: center;
            color: #94a3b8;
            font-size: 6px;
            line-height: 1.35;
            z-index: 1;
        }

        .footer strong {
            color: #033f1f;
        }

        /* ============================================================
           SIGNATURE
        ============================================================ */
        .signature-row {
            display: table;
            width: 100%;
            margin-top: 6px;
            position: relative;
            z-index: 1;
        }

        .signature-cell {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding: 0 4px;
        }

        .signature-box {
            border: 1px solid #d7e0db;
            border-radius: 4px;
            padding: 5px 8px;
            background: #fafcfb;
        }

        .signature-label {
            font-size: 6px;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            margin-bottom: 3px;
        }

        .signature-value {
            font-size: 7.5px;
            color: #033f1f;
            font-weight: 800;
            font-style: italic;
            font-family: DejaVu Sans, serif;
        }

        .signature-date {
            font-size: 6px;
            color: #64748b;
            margin-top: 2px;
        }

        /* ============================================================
           IMPRESSION
        ============================================================ */
        @media print {
            html, body {
                width: 210mm;
                height: 297mm;
            }
            .page {
                page-break-after: avoid;
                page-break-inside: avoid;
            }
            .section, table {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

@php
    $formaterDate = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '—';
    $formaterDateHeure = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y à H:i') : '—';

    $naturesLabels = [
        'PARTICIPATION_FINANCIERE' => 'Participation financière',
        'LIEN_FAMILIAL'            => 'Lien familial',
        'ACTIVITE_EXTERNE'         => 'Activité externe',
        'FONCTION_ADMINISTRATEUR'  => 'Fonction d\'administrateur',
        'RELATION_PERSONNELLE'     => 'Relation personnelle',
        'CADEAUX_AVANTAGES'        => 'Cadeaux / avantages',
        'AUTRE'                    => 'Autre',
    ];

    $natures = [];
    if ($declaration->conflit?->nature_conflit) {
        $natures = is_string($declaration->conflit->nature_conflit)
            ? (json_decode($declaration->conflit->nature_conflit, true) ?? [])
            : $declaration->conflit->nature_conflit;
    }
@endphp

<div class="page">

    {{-- FILIGRANE --}}
    <div class="watermark">YAKO AFRICA</div>

    {{-- ============================================================
         EN-TÊTE
    ============================================================ --}}
    <div class="header">
        <div class="header-left">
            <img src="{{ asset('assets/images/logo-yako.png') }}"
                 alt="Logo YAKO AFRICA" class="logo">
            <div class="header-text">
                <h1>YAKO AFRICA ASSURANCES VIE</h1>
                <p>Direction Contrôle et Conformité — Ressources Humaines</p>
            </div>
        </div>
        <div class="header-right">
            <div class="document-label">
                DOCUMENT<br>CONFIDENTIEL
            </div>
        </div>
    </div>

    {{-- ============================================================
         TITRE
    ============================================================ --}}
    <div class="document-title">
        <div class="classification">Déclaration officielle</div>
        <h2>Déclaration de conflit d'intérêts</h2>
        <div class="title-line"></div>
    </div>

    {{-- ============================================================
         RÉFÉRENCE
    ============================================================ --}}
    <div class="reference-box">
        <table class="reference-table">
            <tr>
                <td class="reference-label">Référence</td>
                <td class="reference-number">
                    {{ $declaration->reference ?? 'DECL-' . $declaration->id }}
                </td>
                <td class="reference-date">
                    Soumise le {{ $formaterDateHeure($declaration->date_soumission) }}
                </td>
            </tr>
        </table>
    </div>

    {{-- ============================================================
         STATUT
    ============================================================ --}}
    <div class="status-line">
        @if ($declaration->reponse_q1 === 'OUI')
            <span class="badge badge-ko">⚠ Conflit d'intérêts déclaré</span>
        @else
            <span class="badge badge-ok">✓ Aucun conflit d'intérêts déclaré</span>
        @endif
    </div>

    {{-- ============================================================
         1. IDENTIFICATION
    ============================================================ --}}
    <div class="section">
        <div class="section-title">
            <span>1. Identification du déclarant</span>
        </div>
        <table class="info-table">
            <tr>
                <td>Nom et Prénoms</td>
                <td>{{ $declaration->nom_prenoms }}</td>
            </tr>
            <tr>
                <td>Matricule</td>
                <td>{{ $declaration->matricule }}</td>
            </tr>
            <tr>
                <td>Fonction</td>
                <td>{{ $declaration->fonction ?? '—' }}</td>
            </tr>
            <tr>
                <td>Direction / Département</td>
                <td>
                    {{ $declaration->direction ?? '—' }}
                    @if($declaration->departement) — {{ $declaration->departement }} @endif
                </td>
            </tr>
            <tr>
                <td>E-mail professionnel</td>
                <td>{{ $declaration->email_pro ?? '—' }}</td>
            </tr>
            <tr>
                <td>N+1</td>
                <td>{{ $declaration->nom_n1 ?? '—' }}</td>
            </tr>
        </table>
    </div>

    {{-- ============================================================
         2. RÉSULTAT DE LA DÉCLARATION
    ============================================================ --}}
    <div class="section">
        <div class="section-title">
            <span>2. Détail de la déclaration</span>
        </div>

        @if ($declaration->reponse_q1 === 'NON')
            <div class="honneur-box">
                <strong>Déclaration sur l'honneur</strong>
                Je certifie sur l'honneur ne pas être en situation de conflit d'intérêts réel,
                potentiel ou apparent à la date de la présente déclaration et m'engage à signaler
                toute situation future pouvant constituer un conflit d'intérêts.
                @if ($declaration->declarationHonneur?->date_certification)
                    <br><em style="color:#64748b;">
                        Certifiée le {{ $formaterDateHeure($declaration->declarationHonneur->date_certification) }}
                    </em>
                @endif
            </div>
        @else
            @if ($declaration->conflit)
                <table class="info-table">
                    <tr>
                        <td>Nature du conflit</td>
                        <td>
                            @foreach ($natures as $n)
                                <span class="tag">{{ $naturesLabels[$n] ?? $n }}</span>
                            @endforeach
                        </td>
                    </tr>

                    <tr>
                        <td>Description détaillée</td>
                        <td class="description-cell">{{ $declaration->conflit->description_detaillee }}</td>
                    </tr>

                    @if ($declaration->conflit->personne_societe_concernee)
                        <tr>
                            <td>Société / organisation concernée</td>
                            <td>{{ $declaration->conflit->personne_societe_concernee }}</td>
                        </tr>
                    @endif

                    @if ($declaration->conflit->client_fournisseur_partenaire)
                        <tr>
                            <td>Client / fournisseur / partenaire</td>
                            <td>{{ $declaration->conflit->client_fournisseur_partenaire }}</td>
                        </tr>
                    @endif

                    @if ($declaration->conflit->relation_type)
                        <tr>
                            <td>Relation personnelle</td>
                            <td>
                                <span class="badge {{ $declaration->conflit->relation_type === 'INTERNE' ? 'badge-info' : 'badge-warn' }}">
                                    {{ $declaration->conflit->relation_type === 'INTERNE' ? 'Interne' : 'Externe' }}
                                </span>
                                @if ($declaration->conflit->relation_type === 'INTERNE' && $declaration->conflit->relationAgent)
                                    — {{ $declaration->conflit->relationAgent->nom }} {{ $declaration->conflit->relationAgent->prenom }}
                                @elseif ($declaration->conflit->relation_nom_externe)
                                    — {{ $declaration->conflit->relation_nom_externe }}
                                @endif
                            </td>
                        </tr>
                    @endif

                    @if ($declaration->conflit->cadeau_type)
                        <tr>
                            <td>Cadeaux / avantages</td>
                            <td>
                                <span class="badge {{ $declaration->conflit->cadeau_type === 'INTERNE' ? 'badge-info' : 'badge-warn' }}">
                                    {{ $declaration->conflit->cadeau_type === 'INTERNE' ? 'Interne' : 'Externe' }}
                                </span>
                                @if ($declaration->conflit->cadeau_type === 'INTERNE' && $declaration->conflit->cadeauAgent)
                                    — {{ $declaration->conflit->cadeauAgent->nom }} {{ $declaration->conflit->cadeauAgent->prenom }}
                                @elseif ($declaration->conflit->cadeau_nom_externe)
                                    — {{ $declaration->conflit->cadeau_nom_externe }}
                                @endif
                            </td>
                        </tr>
                    @endif

                    @if ($declaration->conflit->date_debut_situation)
                        <tr>
                            <td>Date de début de la situation</td>
                            <td>{{ $formaterDate($declaration->conflit->date_debut_situation) }}</td>
                        </tr>
                    @endif

                    <tr>
                        <td>Influence sur les décisions</td>
                        <td>
                            @if ($declaration->conflit->influence_decisions === 'OUI')
                                <span class="badge badge-ko">Oui</span>
                            @else
                                <span class="badge badge-ok">Non</span>
                            @endif
                        </td>
                    </tr>

                    @if ($declaration->conflit->mesures_prises)
                        <tr>
                            <td>Mesures déjà prises</td>
                            <td>{{ $declaration->conflit->mesures_prises }}</td>
                        </tr>
                    @endif
                </table>
            @endif
        @endif
    </div>

    {{-- ============================================================
         3. CONSENTEMENT
    ============================================================ --}}
    <div class="section">
        <div class="section-title">
            <span>3. Consentement et engagements</span>
        </div>
        <table class="info-table">
            <tr>
                <td>Notice de confidentialité</td>
                <td>
                    @if ($declaration->consentement?->lecture_notice)
                        <span class="consent-ok">✓ Acceptée</span>
                    @else
                        <span class="consent-ko">✗ Non acceptée</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td>Autorisation de traitement</td>
                <td>
                    @if ($declaration->consentement?->autorisation_traitement)
                        <span class="consent-ok">✓ Autorisée</span>
                    @else
                        <span class="consent-ko">✗ Non autorisée</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td>Engagement du déclarant</td>
                <td>
                    @if ($declaration->consentement?->engagement_declarant)
                        <span class="consent-ok">✓ Signé</span>
                    @else
                        <span class="consent-ko">✗ Non signé</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td>Date du consentement</td>
                <td>{{ $formaterDateHeure($declaration->consentement?->date_consentement) }}</td>
            </tr>
        </table>
    </div>

    {{-- ============================================================
         4. VALEUR JURIDIQUE
    ============================================================ --}}
    <div class="section">
        <div class="section-title">
            <span>4. Valeur juridique du document</span>
        </div>
        <div class="honneur-box">
            La présente déclaration a été soumise électroniquement par le déclarant
            via la plateforme SI-RH de YAKO AFRICA ASSURANCES VIE. Elle constitue
            une déclaration officielle et engage la responsabilité de son auteur
            quant à l'exactitude des informations fournies.
        </div>
    </div>

    {{-- ============================================================
         SIGNATURES
    ============================================================ --}}
    <div class="signature-row">
        <div class="signature-cell">
            <div class="signature-box">
                <div class="signature-label">Déclaré par</div>
                <div class="signature-value">{{ $declaration->nom_prenoms }}</div>
                <div class="signature-date">
                    Le {{ $formaterDateHeure($declaration->date_soumission) }}
                </div>
            </div>
        </div>
        <div class="signature-cell">
            <div class="signature-box">
                <div class="signature-label">Traité par</div>
                <div class="signature-value">
                    {{ $declaration->valideePar?->name ?? 'Direction Conformité' }}
                </div>
                <div class="signature-date">
                    @if ($declaration->date_validation)
                        Le {{ $formaterDateHeure($declaration->date_validation) }}
                    @else
                        En attente de traitement
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
         FOOTER
    ============================================================ --}}
    <div class="footer">
        Référence : <strong>{{ $declaration->reference ?? 'DECL-' . $declaration->id }}</strong>
        &nbsp;|&nbsp;
        Campagne : <strong>{{ $declaration->campagne?->code_campagne ?? '—' }}</strong>
        &nbsp;|&nbsp;
        Statut : <strong>{{ $declaration->statut }}</strong>
        &nbsp;|&nbsp;
        Document généré le {{ now()->format('d/m/Y à H:i') }}
        <br>
        <strong>YAKO AFRICA ASSURANCES VIE</strong> — Tous droits réservés.
    </div>

</div>

</body>
</html>
