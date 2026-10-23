<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Accusé de réception — Déclaration de conflit d'intérêts</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            color: #1e293b;
            line-height: 1.55;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            padding: 30px 45px 60px 45px;
            position: relative;
        }

        /* ============================================================
           WATERMARK
        ============================================================ */
        .watermark {
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 100px;
            font-weight: 900;
            color: rgba(3, 63, 31, 0.035);
            z-index: 0;
            letter-spacing: 10px;
            white-space: nowrap;
        }

        /* ============================================================
           EN-TÊTE
        ============================================================ */
        .header {
            display: table;
            width: 100%;
            border-bottom: 3px solid #033f1f;
            padding-bottom: 14px;
            margin-bottom: 22px;
            position: relative;
            z-index: 1;
        }

        .header-left {
            display: table-cell;
            vertical-align: middle;
            width: 70%;
        }

        .header-right {
            display: table-cell;
            vertical-align: middle;
            width: 30%;
            text-align: right;
        }

        .header-logo {
            display: inline-block;
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #033f1f;
            color: #F9B233;
            font-size: 22px;
            font-weight: 900;
            text-align: center;
            line-height: 48px;
            vertical-align: middle;
            margin-right: 10px;
        }

        .header-text {
            display: inline-block;
            vertical-align: middle;
        }

        .header-text h1 {
            color: #033f1f;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .header-text .sous-titre {
            color: #64748b;
            font-size: 9px;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .header-badge {
            display: inline-block;
            background: #F9B233;
            color: #033f1f;
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 8px;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-align: center;
            line-height: 1.35;
        }

        /* ============================================================
           TITRE
        ============================================================ */
        .titre-section {
            text-align: center;
            margin: 18px 0 22px;
            position: relative;
            z-index: 1;
        }

        .titre-section .sub {
            color: #64748b;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .titre-section .main {
            font-size: 17px;
            font-weight: 800;
            color: #033f1f;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .titre-section .line {
            width: 60px;
            height: 3px;
            background: #F9B233;
            margin: 10px auto 0;
            border-radius: 2px;
        }

        /* ============================================================
           ACCUSÉ BOX
        ============================================================ */
        .accuse-box {
            background: #f4f7f5;
            border: 2px dashed #033f1f;
            border-radius: 12px;
            padding: 18px 22px;
            text-align: center;
            margin-bottom: 22px;
            position: relative;
            z-index: 1;
        }

        .accuse-box .label {
            color: #64748b;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .accuse-box .numero {
            font-family: DejaVu Sans, monospace;
            font-size: 18px;
            font-weight: 800;
            color: #033f1f;
            letter-spacing: 2px;
        }

        .accuse-box .date {
            color: #64748b;
            font-size: 9px;
            margin-top: 6px;
        }

        /* ============================================================
           SECTIONS
        ============================================================ */
        .section {
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .section-title {
            font-size: 10px;
            font-weight: 800;
            color: #033f1f;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-bottom: 6px;
            border-bottom: 2px solid #F9B233;
            margin-bottom: 10px;
        }

        /* Tableau d'infos */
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
            padding: 6px 0;
            font-size: 10px;
            vertical-align: top;
        }

        .info-table td:first-child {
            color: #64748b;
            font-weight: 600;
            width: 42%;
        }

        .info-table td:last-child {
            color: #1e293b;
            font-weight: 700;
        }

        /* Badge réponse */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 9px;
            font-weight: 700;
        }

        .badge-ok {
            background: rgba(25, 135, 84, 0.1);
            color: #198754;
            border: 1px solid rgba(25, 135, 84, 0.3);
        }

        .badge-ko {
            background: rgba(220, 53, 69, 0.08);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.25);
        }

        /* Tags nature */
        .tag {
            display: inline-block;
            background: rgba(3, 63, 31, 0.06);
            color: #033f1f;
            border: 1px solid rgba(3, 63, 31, 0.15);
            font-size: 9px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 5px;
            margin: 2px 3px 2px 0;
        }

        /* Déclaration sur l'honneur */
        .honneur-box {
            background: linear-gradient(135deg, rgba(3, 63, 31, 0.05) 0%, #ffffff 100%);
            border-left: 4px solid #033f1f;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 10px;
            color: #334155;
            line-height: 1.6;
            font-style: italic;
        }

        .honneur-box strong {
            font-style: normal;
            color: #033f1f;
            display: block;
            margin-bottom: 4px;
        }

        /* ============================================================
           TAMPON
        ============================================================ */
        .stamp-container {
            text-align: center;
            margin: 25px 0 20px;
            position: relative;
            z-index: 1;
        }

        .stamp {
            display: inline-block;
            border: 2.5px solid #033f1f;
            color: #033f1f;
            padding: 10px 24px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: rgba(3, 63, 31, 0.03);
        }

        .stamp-check {
            color: #033f1f;
            font-size: 13px;
            margin-right: 5px;
        }

        /* ============================================================
           FOOTER
        ============================================================ */
        .footer {
            position: absolute;
            bottom: 25px;
            left: 45px;
            right: 45px;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
            line-height: 1.5;
            z-index: 1;
        }

        .footer strong {
            color: #033f1f;
            font-weight: 700;
        }
    </style>
</head>
<body>

    <div class="page">

        {{-- WATERMARK --}}
        <div class="watermark">YAKO AFRICA</div>

        {{-- ============================================================
             EN-TÊTE
        ============================================================ --}}
        <div class="header">
            <div class="header-left">
                <div class="header-logo">
                    <img src="{{ asset('assets/images/logo-yako.png') }}" alt="Logo YAKO AFRICA" style="width: 100px; height: auto;"></div>
                <div class="header-text">
                    <h1>YAKO AFRICA ASSURANCES VIE</h1>
                    <p class="sous-titre">DIRECTION CONTRÔLE ET CONFORMITÉ — RH</p>
                </div>
            </div>
            <div class="header-right">
                <div class="header-badge">
                    Accusé<br>de réception
                </div>
            </div>
        </div>

        {{-- ============================================================
             TITRE
        ============================================================ --}}
        <div class="titre-section">
            <div class="sub">Document officiel</div>
            <div class="main">Accusé de réception — Déclaration de conflit d'intérêts</div>
            <div class="line"></div>
        </div>

        {{-- ============================================================
             NUMÉRO D'ACCUSÉ
        ============================================================ --}}
        <div class="accuse-box">
            <div class="label">Numéro d'accusé de réception</div>
            <div class="numero">
                {{ $declaration->accuse_reception_numero ?? 'AR-CI-' . date('Y') . '-' . str_pad($declaration->id, 6, '0', STR_PAD_LEFT) }}
            </div>
            <div class="date">
                Généré le {{ \Carbon\Carbon::parse($declaration->date_soumission)->format('d/m/Y à H:i:s') }}
            </div>
        </div>

        {{-- ============================================================
             IDENTIFICATION DU DÉCLARANT
        ============================================================ --}}
        <div class="section">
            <div class="section-title">Identification du déclarant</div>
            <table class="info-table">
                <tr>
                    <td>Nom et Prénoms</td>
                    <td>{{ $declaration->nom_prenoms }}</td>
                </tr>
                <tr>
                    <td>Matricule</td>
                    <td style="font-family: DejaVu Sans, monospace;">{{ $declaration->matricule }}</td>
                </tr>
                <tr>
                    <td>Fonction</td>
                    <td>{{ $declaration->fonction ?? '—' }}</td>
                </tr>
                <tr>
                    <td>Direction</td>
                    <td>{{ $declaration->direction ?? '—' }}</td>
                </tr>
                <tr>
                    <td>Département</td>
                    <td>{{ $declaration->departement ?? '—' }}</td>
                </tr>
                <tr>
                    <td>Adresse e-mail professionnelle</td>
                    <td>{{ $declaration->email_pro ?? '—' }}</td>
                </tr>
                <tr>
                    <td>N+1</td>
                    <td>{{ $declaration->nom_n1 ?? '—' }}</td>
                </tr>
            </table>
        </div>

        {{-- ============================================================
             RÉPONSE
        ============================================================ --}}
        <div class="section">
            <div class="section-title">Réponse à la déclaration</div>

            @if ($declaration->reponse_q1 === 'NON')
                <p style="margin-bottom: 10px;">
                    <span class="badge badge-ok">✓ Aucun conflit d'intérêts déclaré</span>
                </p>

                @if ($declaration->declarationHonneur)
                    <div class="honneur-box">
                        <strong>Déclaration sur l'honneur</strong>
                        Je certifie sur l'honneur ne pas être en situation de conflit d'intérêts réel,
                        potentiel ou apparent à la date de la présente déclaration et m'engage à signaler
                        toute situation future pouvant constituer un conflit d'intérêts.
                    </div>
                @endif
            @else
                <p style="margin-bottom: 10px;">
                    <span class="badge badge-ko">⚠ Conflit d'intérêts déclaré</span>
                </p>

                @if ($declaration->conflit)
                    @php
                        $naturesLabels = [
                            'PARTICIPATION_FINANCIERE' => 'Participation financière',
                            'LIEN_FAMILIAL'            => 'Lien familial',
                            'ACTIVITE_EXTERNE'         => 'Activité externe',
                            'FONCTION_ADMINISTRATEUR'  => 'Fonction d\'administrateur',
                            'RELATION_PERSONNELLE'     => 'Relation personnelle',
                            'CADEAUX_AVANTAGES'        => 'Cadeaux / avantages',
                            'AUTRE'                    => 'Autre',
                        ];
                        $natures = is_string($declaration->conflit->nature_conflit)
                            ? (json_decode($declaration->conflit->nature_conflit, true) ?? [])
                            : ($declaration->conflit->nature_conflit ?? []);
                    @endphp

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
                            <td>{{ $declaration->conflit->description_detaillee }}</td>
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
                                    {{ $declaration->conflit->relation_type === 'INTERNE' ? 'Interne' : 'Externe' }}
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
                                    {{ $declaration->conflit->cadeau_type === 'INTERNE' ? 'Interne' : 'Externe' }}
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
                                <td>{{ \Carbon\Carbon::parse($declaration->conflit->date_debut_situation)->format('d/m/Y') }}</td>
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
             CONSENTEMENT
        ============================================================ --}}
        <div class="section">
            <div class="section-title">Consentement et engagements</div>
            <table class="info-table">
                <tr>
                    <td>Notice de confidentialité</td>
                    <td>{{ $declaration->consentement?->lecture_notice ? '✓ Acceptée' : '✗ Non acceptée' }}</td>
                </tr>
                <tr>
                    <td>Autorisation de traitement</td>
                    <td>{{ $declaration->consentement?->autorisation_traitement ? '✓ Autorisée' : '✗ Non autorisée' }}</td>
                </tr>
                <tr>
                    <td>Engagement du déclarant</td>
                    <td>{{ $declaration->consentement?->engagement_declarant ? '✓ Signé' : '✗ Non signé' }}</td>
                </tr>
                <tr>
                    <td>Date du consentement</td>
                    <td>
                        {{ $declaration->consentement?->date_consentement
                            ? \Carbon\Carbon::parse($declaration->consentement->date_consentement)->format('d/m/Y à H:i:s')
                            : '—' }}
                    </td>
                </tr>
            </table>
        </div>

        {{-- ============================================================
             TAMPON
        ============================================================ --}}
        {{-- <div class="stamp-container">
            <div class="stamp">
                <span class="stamp-check">✓</span> Déclaration enregistrée
            </div>
        </div> --}}

        {{-- ============================================================
             FOOTER
        ============================================================ --}}
        <div class="footer">
            Cet accusé de réception atteste de l'enregistrement de la déclaration de conflit d'intérêts.<br>
            Référence : <strong>{{ $declaration->reference ?? 'DECL-' . $declaration->id }}</strong>
            — Campagne : <strong>{{ $declaration->campagne?->code_campagne ?? '—' }}</strong><br>
            Document généré le {{ now()->format('d/m/Y à H:i') }} — © {{ date('Y') }}
            <strong>YAKO AFRICA ASSURANCES VIE</strong> — Tous droits réservés.
        </div>

    </div>

</body>
</html>
