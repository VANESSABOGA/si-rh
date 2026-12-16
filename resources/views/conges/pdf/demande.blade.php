@php
    $agent       = $demande->agent;
    $affectation = $agent?->affectationActuelle;
    $date        = fn ($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '—';
    $dateHeure   = fn ($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y à H:i') : '—';
    $jours       = fn ($n) => $n === null ? '—' : rtrim(rtrim(number_format((float) $n, 1, ',', ' '), '0'), ',') . ' jour(s)';
    $nom         = fn ($a) => $a ? trim(mb_strtoupper($a->nom) . ' ' . $a->prenom) : '—';
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demande de congé {{ $demande->reference }}</title>
    <style>
        @page { margin: 28px 34px 50px 34px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; margin: 0; }

        .entete { width: 100%; border-bottom: 3px solid #033f1f; padding-bottom: 10px; margin-bottom: 18px; }
        .entete td { vertical-align: middle; }
        .societe { font-size: 9px; color: #64748b; line-height: 1.5; }
        .societe strong { color: #033f1f; font-size: 11px; }
        .ref { text-align: right; font-size: 9px; color: #64748b; line-height: 1.6; }
        .ref strong { color: #1e293b; }

        h1 { text-align: center; color: #033f1f; font-size: 17px; letter-spacing: 1px; margin: 0 0 4px 0; }
        .sous-titre { text-align: center; color: #64748b; font-size: 10px; margin-bottom: 16px; }

        .statut { text-align: center; margin-bottom: 18px; }
        .statut span { display: inline-block; border: 1.5px solid #198754; color: #198754; font-weight: bold;
                       padding: 5px 14px; border-radius: 4px; font-size: 10px; letter-spacing: .5px; }

        .section { margin-bottom: 14px; }
        .section-titre { background: #033f1f; color: #fff; font-weight: bold; font-size: 10px;
                         padding: 5px 8px; letter-spacing: .5px; }
        table.infos { width: 100%; border-collapse: collapse; }
        table.infos td { border: 1px solid #e2e8f0; padding: 6px 8px; vertical-align: top; }
        table.infos td.label { background: #f8fafc; color: #64748b; width: 22%; font-size: 9px; }
        table.infos td.valeur { width: 28%; font-weight: bold; }

        table.circuit { width: 100%; border-collapse: collapse; }
        table.circuit th { background: #f1f5f9; color: #334155; font-size: 9px; text-align: left;
                           padding: 6px 8px; border: 1px solid #e2e8f0; }
        table.circuit td { border: 1px solid #e2e8f0; padding: 7px 8px; vertical-align: top; }
        .ok { color: #198754; font-weight: bold; }
        .muted { color: #64748b; font-size: 9px; }
        .commentaire { font-style: italic; color: #475569; font-size: 9px; margin-top: 3px; }

        table.visas { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin-top: 6px; }
        table.visas td { width: 33.33%; border: 1px solid #cbd5e1; height: 92px; vertical-align: top; padding: 7px; }
        .visa-titre { font-weight: bold; color: #033f1f; font-size: 9px; text-transform: uppercase; margin-bottom: 4px; }
        .visa-nom { font-weight: bold; font-size: 10px; }
        .visa-mention { color: #198754; font-size: 8.5px; margin-top: 18px; }

        .pied { position: fixed; bottom: -32px; left: 0; right: 0; border-top: 1px solid #e2e8f0;
                padding-top: 5px; font-size: 8px; color: #94a3b8; }
        .pied td { font-size: 8px; color: #94a3b8; }
    </style>
</head>
<body>

    <table class="pied" width="100%">
        <tr>
            <td>Demande {{ $demande->reference }} — document généré le {{ $genereLe->format('d/m/Y à H:i') }}</td>
            <td style="text-align:right;">Validations électroniques enregistrées dans le SI-RH</td>
        </tr>
    </table>

    {{-- EN-TÊTE --}}
    <table class="entete">
        <tr>
            <td style="width: 60%;">
                <table><tr>
                    @if ($logo)
                        <td style="padding-right: 10px;"><img src="{{ $logo }}" style="height: 48px;"></td>
                    @endif
                    <td class="societe">
                        <strong>YAKO AFRICA ASSURANCES VIE</strong><br>
                        Direction des Ressources Humaines
                    </td>
                </tr></table>
            </td>
            <td class="ref">
                Référence : <strong>{{ $demande->reference }}</strong><br>
                Demande du : <strong>{{ $date($demande->created_at) }}</strong>
            </td>
        </tr>
    </table>

    <h1>DEMANDE DE CONGÉ</h1>
    <div class="sous-titre">{{ $demande->typeConge?->libelle ?? 'Congé' }}</div>

    <div class="statut">
        <span>VALIDÉE PAR LE SUPÉRIEUR HIÉRARCHIQUE ET LES RESSOURCES HUMAINES</span>
    </div>

    {{-- DEMANDEUR --}}
    <div class="section">
        <div class="section-titre">1. DEMANDEUR</div>
        <table class="infos">
            <tr>
                <td class="label">Nom et prénoms</td>
                <td class="valeur">{{ $nom($agent) }}</td>
                <td class="label">Matricule</td>
                <td class="valeur">{{ $agent?->matricule ?? '—' }}</td>
            </tr>
            <tr>
                <td class="label">Fonction</td>
                <td class="valeur">{{ $affectation?->poste?->libelle ?? '—' }}</td>
                <td class="label">Direction</td>
                <td class="valeur">{{ $affectation?->direction?->libelle ?? '—' }}</td>
            </tr>
            <tr>
                <td class="label">Département</td>
                <td class="valeur">{{ $affectation?->departement?->libelle ?? '—' }}</td>
                <td class="label">Service</td>
                <td class="valeur">{{ $affectation?->service?->libelle ?? '—' }}</td>
            </tr>
        </table>
    </div>

    {{-- CONGÉ --}}
    <div class="section">
        <div class="section-titre">2. CONGÉ ACCORDÉ</div>
        <table class="infos">
            <tr>
                <td class="label">Type de congé</td>
                <td class="valeur">{{ $demande->typeConge?->libelle ?? '—' }}</td>
                <td class="label">Durée</td>
                <td class="valeur">{{ $jours($demande->nb_jours) }}</td>
            </tr>
            <tr>
                <td class="label">Du</td>
                <td class="valeur">{{ $date($demande->date_debut) }}</td>
                <td class="label">Au (inclus)</td>
                <td class="valeur">{{ $date($demande->date_fin) }}</td>
            </tr>
            <tr>
                <td class="label">Date de reprise</td>
                <td class="valeur">{{ $date($dateReprise) }}</td>
                <td class="label">Solde avant / après</td>
                <td class="valeur">{{ $jours($demande->solde_avant) }} / {{ $jours($demande->solde_apres) }}</td>
            </tr>
            <tr>
                <td class="label">Motif</td>
                <td colspan="3">{{ $demande->motif ?: '—' }}</td>
            </tr>
        </table>
    </div>

    {{-- CIRCUIT --}}
    <div class="section">
        <div class="section-titre">3. CIRCUIT DE VALIDATION</div>
        <table class="circuit">
            <thead>
                <tr>
                    <th style="width: 22%;">Étape</th>
                    <th style="width: 34%;">Intervenant</th>
                    <th style="width: 20%;">Date</th>
                    <th>Décision</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Soumission</td>
                    <td>{{ $nom($agent) }}<div class="muted">Demandeur</div></td>
                    <td>{{ $dateHeure($demande->created_at) }}</td>
                    <td>Demande soumise</td>
                </tr>
                <tr>
                    <td>Supérieur hiérarchique (N+1)</td>
                    <td>{{ $nom($demande->manager) }}
                        <div class="muted">{{ $demande->manager?->affectationActuelle?->poste?->libelle }}</div></td>
                    <td>{{ $dateHeure($demande->manager_valide_le) }}</td>
                    <td><span class="ok">Validée</span>
                        @if ($demande->manager_commentaire)
                            <div class="commentaire">« {{ $demande->manager_commentaire }} »</div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Ressources humaines</td>
                    <td>{{ $nom($demande->rh) }}
                        <div class="muted">{{ $demande->rh?->affectationActuelle?->poste?->libelle }}</div></td>
                    <td>{{ $dateHeure($demande->rh_valide_le) }}</td>
                    <td><span class="ok">Validée</span>
                        @if ($demande->rh_commentaire)
                            <div class="commentaire">« {{ $demande->rh_commentaire }} »</div>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- VISAS --}}
    <div class="section">
        <div class="section-titre">4. VISAS</div>
        <table class="visas">
            <tr>
                <td>
                    <div class="visa-titre">Le demandeur</div>
                    <div class="visa-nom">{{ $nom($agent) }}</div>
                    <div class="visa-mention">Demande soumise le {{ $dateHeure($demande->created_at) }}</div>
                </td>
                <td>
                    <div class="visa-titre">Le supérieur hiérarchique</div>
                    <div class="visa-nom">{{ $nom($demande->manager) }}</div>
                    <div class="visa-mention">Validé électroniquement le {{ $dateHeure($demande->manager_valide_le) }}</div>
                </td>
                <td>
                    <div class="visa-titre">Les ressources humaines</div>
                    <div class="visa-nom">{{ $nom($demande->rh) }}</div>
                    <div class="visa-mention">Validé électroniquement le {{ $dateHeure($demande->rh_valide_le) }}</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
