<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Équipe de {{ $moi->nom }} {{ $moi->prenom }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #1e293b;
            padding: 20px;
        }

        /* HEADER */
        .header {
            border-bottom: 3px solid #033f1f;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .header h1 {
            color: #033f1f;
            font-size: 18px;
            margin-bottom: 4px;
        }
        .header .subtitle {
            color: #64748b;
            font-size: 11px;
        }
        .header .meta {
            margin-top: 8px;
            font-size: 9px;
            color: #94a3b8;
        }
        .meta span { margin-right: 15px; }

        /* KPI */
        .kpi-row {
            display: table;
            width: 100%;
            margin-bottom: 15px;
            border-collapse: separate;
            border-spacing: 8px 0;
        }
        .kpi {
            display: table-cell;
            background: #f8fafc;
            border-left: 3px solid #033f1f;
            padding: 8px 12px;
            width: 25%;
        }
        .kpi.gold { border-left-color: #F9B233; }
        .kpi.info { border-left-color: #0d6efd; }
        .kpi .value {
            font-size: 16px;
            font-weight: 800;
            color: #033f1f;
            line-height: 1;
        }
        .kpi .label {
            font-size: 8px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-top: 3px;
        }

        /* TABLEAU */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        thead {
            background: #033f1f;
            color: #fff;
        }
        thead th {
            padding: 7px 5px;
            text-align: left;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        tbody td {
            padding: 6px 5px;
            border-bottom: 1px solid #e5e9ef;
            font-size: 9px;
        }
        tbody tr:nth-child(even) { background: #f8fafc; }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 50rem;
            font-size: 7px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
        }
        .badge-n1 { background: rgba(249,178,51,.2); color: #b97d0c; }
        .badge-agent-direct { background: rgba(3,63,31,.1); color: #033f1f; }
        .badge-agent { background: #f1f5f9; color: #64748b; }
        .badge-actif { background: rgba(25,135,84,.15); color: #198754; }
        .badge-inactif { background: rgba(220,53,69,.15); color: #dc3545; }

        /* SIGNATURE */
        .signature {
            margin-top: 40px;
            text-align: right;
            font-size: 10px;
            color: #475569;
        }
        .signature .line {
            display: inline-block;
            border-top: 1px solid #475569;
            width: 200px;
            margin-top: 50px;
            padding-top: 4px;
            text-align: center;
        }
        .signature .line strong {
            display: block;
            color: #033f1f;
        }
        .signature .line small {
            font-size: 8px;
            color: #94a3b8;
        }

        /* FOOTER */
        .footer {
            position: fixed;
            bottom: 15px;
            left: 20px;
            right: 20px;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            border-top: 1px solid #e5e9ef;
            padding-top: 6px;
        }

        /* GROUPES */
        .group-header {
            background: linear-gradient(90deg, #033f1f 0%, #012411 100%);
            color: #fff;
            padding: 8px 10px;
            margin-top: 15px;
            border-left: 4px solid #F9B233;
        }
        .group-header .title {
            font-size: 11px;
            font-weight: 700;
            color: #fff;
        }
        .group-header .subtitle {
            font-size: 8px;
            color: rgba(255,255,255,.8);
            margin-top: 2px;
        }

        .page-break { page-break-after: always; }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <h1>Organigramme de mon équipe</h1>
        <div class="subtitle">
            Manager :
            <strong>{{ trim(($moi->nom ?? '') . ' ' . ($moi->prenom ?? '')) }}</strong>
            @if ($moi->affectationActuelle?->poste)
                — {{ $moi->affectationActuelle->poste->libelle }}
            @endif
        </div>
        <div class="meta">
            <span><strong>Effectif total :</strong> {{ $membres->count() }} agent(s)</span>
            <span><strong>Édité le :</strong> {{ $date->format('d/m/Y à H:i') }}</span>
        </div>
    </div>

    {{-- KPI --}}
    @php
        $nbN1 = $membres->where('niveau', 'N+1')->count();
        $nbAgentsDirects = $membres->where('niveau', 'Agent direct')->count();
        $nbAgentsDeN1 = $membres->where('niveau', 'Agent')->count();
    @endphp

    <div class="kpi-row">
        <div class="kpi">
            <div class="value">{{ $membres->count() }}</div>
            <div class="label">Équipe totale</div>
        </div>
        <div class="kpi gold">
            <div class="value">{{ $nbN1 }}</div>
            <div class="label">N+1 directs</div>
        </div>
        <div class="kpi">
            <div class="value">{{ $nbAgentsDirects }}</div>
            <div class="label">Agents directs</div>
        </div>
        <div class="kpi info">
            <div class="value">{{ $nbAgentsDeN1 }}</div>
            <div class="label">Agents de N+1</div>
        </div>
    </div>

    {{-- TABLEAU DÉTAILLÉ --}}
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 12%;">Niveau</th>
                <th style="width: 22%;">Nom & Prénom</th>
                <th style="width: 10%;">Matricule</th>
                <th style="width: 18%;">Poste</th>
                <th style="width: 15%;">Direction</th>
                <th style="width: 18%;">N+1</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($membres as $i => $m)
                @php
                    $n1 = $m->affectationActuelle?->superieur;
                    $niveauBadge = match($m->niveau) {
                        'N+1' => 'badge-n1',
                        'Agent direct' => 'badge-agent-direct',
                        default => 'badge-agent',
                    };
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        <span class="badge {{ $niveauBadge }}">{{ $m->niveau }}</span>
                    </td>
                    <td>
                        <strong>{{ $m->nom }}</strong> {{ $m->prenom }}
                    </td>
                    <td>{{ $m->matricule ?? '—' }}</td>
                    <td>{{ $m->affectationActuelle?->poste?->libelle ?? '—' }}</td>
                    <td>{{ $m->affectationActuelle?->direction?->libelle ?? '—' }}</td>
                    <td>
                        @if ($m->niveau === 'N+1')
                            <em style="color:#94a3b8;">dépend de moi</em>
                        @elseif ($n1)
                            {{ $n1->nom }} {{ $n1->prenom }}
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- SIGNATURE --}}
    <div class="signature">
        Fait à Abidjan, le {{ $date->format('d/m/Y') }}
        <div class="line">
            <strong>{{ trim(($moi->nom ?? '') . ' ' . ($moi->prenom ?? '')) }}</strong>
            <small>Signature du manager</small>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        SI-RH YAKO AFRICA — Document généré automatiquement le {{ $date->format('d/m/Y à H:i') }}
    </div>

</body>
</html>
