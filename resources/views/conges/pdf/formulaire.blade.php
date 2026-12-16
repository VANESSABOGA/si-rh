{{--
    Formulaire officiel Yako (public/documents/FICHES-D-AUTORISATION-ABSENCE-YAKO.pdf),
    rempli avec les données de la demande validée.
      - Congé payé (CP)        → « DEMANDE DE DEPART EN CONGE »
      - Autres types           → « DEMANDE D'AUTORISATION D'ABSENCE »
--}}
@php
    $agent       = $demande->agent;
    $affectation = $agent?->affectationActuelle;
    $d           = fn ($x) => $x ? \Carbon\Carbon::parse($x) : null;
    $jj          = fn ($x) => $x ? $d($x)->format('d') : '';
    $mm          = fn ($x) => $x ? $d($x)->format('m') : '';
    $aaaa        = fn ($x) => $x ? $d($x)->format('Y') : '';
    $dateHeure   = fn ($x) => $x ? $d($x)->format('d/m/Y à H:i') : '';
    $nom         = fn ($a) => $a ? trim(mb_strtoupper($a->nom) . ' ' . $a->prenom) : '';
    $nbJours     = rtrim(rtrim(number_format((float) $demande->nb_jours, 1, ',', ''), '0'), ',');
    $codeType    = $demande->typeConge?->code;
    $estCongeAnnuel = $codeType === \App\Models\TypeConge::CP;

    $directionService = collect([
        $affectation?->direction?->libelle,
        $affectation?->service?->libelle ?? $affectation?->departement?->libelle,
    ])->filter()->implode(' / ');

    $dateEmbauche = $agent?->contrats?->whereNotNull('date_debut')->sortBy('date_debut')->first()?->date_debut;

    // Cases « Je souhaiterais que ces jours soient déduits de »
    $deduction = match ($codeType) {
        \App\Models\TypeConge::PERMISSIONS => 'permissions',
        \App\Models\TypeConge::CP          => 'conges',
        default                            => null,
    };

    $faitLe = $demande->created_at;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $estCongeAnnuel ? 'Demande de départ en congé' : 'Demande d\'autorisation d\'absence' }} — {{ $demande->reference }}</title>
    <style>
        @page { margin: 26px 48px 78px 48px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10.5px; color: #111; margin: 0; }

        .logo { height: 54px; margin-bottom: 6px; }
        .titre { text-align: center; margin: 2px 0 12px 0; }
        .titre span { display: inline-block; border: 1px solid #111; padding: 5px 22px;
                      font-weight: bold; font-size: 14px; }

        .ligne { margin: 0 0 7px 0; line-height: 1.45; }
        .champ { font-weight: bold; border-bottom: 1px dotted #555; padding: 0 4px; }
        .champ-long { display: inline-block; min-width: 330px; }
        .vide { display: inline-block; min-width: 90px; border-bottom: 1px dotted #555; }

        .destinataire { margin: 8px 0 12px 300px; font-weight: bold; line-height: 1.45; }
        .destinataire .trait { border-bottom: 1px solid #111; width: 180px; margin-top: 4px; }

        .cases { margin: 4px 0 10px 175px; }
        .case { display: inline-block; width: 11px; height: 11px; border: 1px solid #111;
                border-radius: 2px; text-align: center; line-height: 10px; font-size: 10px;
                font-weight: bold; margin-right: 10px; vertical-align: middle; }
        .cases div { margin-bottom: 5px; }

        .fait-le { margin: 12px 0 2px 300px; }
        .interesse { margin: 6px 0 0 390px; }
        .mention { color: #1a7f4b; font-size: 8.5px; }

        table.visas { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.visas th { background: #d9d9d9; border: 1px solid #111; padding: 6px; font-size: 10px; width: 33.33%; }
        table.visas td { border: 1px solid #111; height: 80px; vertical-align: top; padding: 7px; text-align: center; }
        .visa-nom { font-weight: bold; font-size: 10px; }
        .visa-role { font-size: 8.5px; color: #555; margin-top: 2px; }
        .visa-ok { color: #1a7f4b; font-size: 8.5px; margin-top: 12px; }
        .dga { text-decoration: underline; font-size: 10px; }

        .note { font-size: 8.3px; margin-top: 10px; text-align: justify; line-height: 1.4; }
        table.liste { margin: 3px 0 0 50px; font-size: 8.3px; border-collapse: collapse; }
        table.liste td { padding: 0 6px 1px 0; }

        .pied { position: fixed; bottom: -58px; left: 0; right: 0; text-align: center;
                font-size: 7.3px; color: #666; line-height: 1.45; }
        .ref-si { position: fixed; bottom: -70px; right: 0; font-size: 7px; color: #999; }
    </style>
</head>
<body>

    <div class="pied">
        Société Anonyme d’Assurance Vie au capital de 3 000 000 000 F CFA. Entreprise régie par le code des Assurances CIMA<br>
        Siège social : Abidjan-Plateau – Immeuble Woodin Center 4ème étage - Avenue Noguès 01 BP 11885 Abidjan 01<br>
        Tél : (225) 27 20 22 94 64/27 20 33 15 00 – Fax : (225) 27 20 22 95 92 • RCC : CI-ABJ-09-M2-483-C.C N 9511213Y<br>
        Email : infos@yakoafricassur.com • Site Web : www.yakoafricassur.com
    </div>
    <div class="ref-si">Réf. SI-RH {{ $demande->reference }} — généré le {{ $genereLe->format('d/m/Y à H:i') }}</div>

    @if ($logo)
        <img src="{{ $logo }}" class="logo" alt="Yako Africa">
    @endif

    <div class="titre">
        <span>{{ $estCongeAnnuel ? 'DEMANDE DE DEPART EN CONGE' : 'DEMANDE D’AUTORISATION D’ABSENCE' }}</span>
    </div>

    {{-- IDENTIFICATION --}}
    <div class="ligne">NOM &amp; PRENOMS : <span class="champ champ-long">{{ $nom($agent) }}</span></div>
    <div class="ligne">DIRECTION/SERVICE : <span class="champ champ-long">{{ $directionService ?: ' ' }}</span></div>
    <div class="ligne">
        FONCTION : <span class="champ" style="display:inline-block; min-width: 250px;">{{ $affectation?->poste?->libelle }}</span>
        &nbsp; MATRICULE : <span class="champ">{{ $agent?->matricule }}</span>
    </div>
    @if ($estCongeAnnuel)
        <div class="ligne">DATE D’EMBAUCHE : <span class="champ" style="display:inline-block; min-width: 160px;">{{ $dateEmbauche ? $d($dateEmbauche)->format('d/m/Y') : '' }}</span></div>
        <div class="ligne">MEDAILLE DE TRAVAIL : <span class="vide" style="min-width: 260px;">&nbsp;</span></div>
    @endif

    <div class="destinataire">
        A<br>
        Monsieur le Directeur Général<br>
        YAKO AFRICA Assurances Vie<br>
        ABIDJAN
        <div class="trait"></div>
    </div>

    <div class="ligne">Monsieur le Directeur Général,</div>

    @if ($estCongeAnnuel)
        {{-- DEMANDE DE DEPART EN CONGE --}}
        <div class="ligne">
            J’ai l’honneur de venir par la présente vous prier de bien vouloir m’autoriser à prendre mon congé annuel
            <span class="champ">{{ $aaaa($demande->date_debut) }}</span> de <span class="champ">{{ $nbJours }}</span> jours
            à compter du <span class="champ">{{ $jj($demande->date_debut) }}/{{ $mm($demande->date_debut) }}/{{ $aaaa($demande->date_debut) }}</span>
            au <span class="champ">{{ $jj($demande->date_fin) }}/{{ $mm($demande->date_fin) }}/{{ $aaaa($demande->date_fin) }}</span>.
        </div>
        <div class="ligne" style="margin-top: 6px;">
            Je reprends le service le : <span class="champ">{{ $dateReprise?->format('d/m/Y') }}</span>
        </div>
    @else
        {{-- DEMANDE D'AUTORISATION D'ABSENCE --}}
        <div class="ligne">
            J’ai l’honneur de venir par la présente vous prier de bien vouloir m’autoriser une absence de
            <span class="champ">{{ $nbJours }}</span> <strong>jours</strong>
            du <span class="champ">{{ $jj($demande->date_debut) }}/{{ $mm($demande->date_debut) }}/{{ $aaaa($demande->date_debut) }}</span>
            au <span class="champ">{{ $jj($demande->date_fin) }}/{{ $mm($demande->date_fin) }}/{{ $aaaa($demande->date_fin) }}</span>.
        </div>
        <div class="ligne">Motif : <span class="champ champ-long">{{ $demande->motif ?: $demande->typeConge?->libelle }}</span></div>
        <div class="ligne">
            Je reprends le service le : <span class="champ" style="display:inline-block; min-width: 200px;">{{ $dateReprise?->format('d/m/Y') }}</span>
            à <span class="vide">&nbsp;</span>
        </div>

        <div class="ligne" style="margin-left: 110px;">Je souhaiterais que ces jours soient déduits de :</div>
        <div class="cases">
            <div><span class="case">{{ $deduction === 'permissions' ? 'X' : '' }}</span>Mes permissions exceptionnelles ¹</div>
            <div><span class="case">{{ $deduction === 'conges' ? 'X' : '' }}</span>Mes congés annuels</div>
            <div><span class="case">{{ $deduction === 'remuneration' ? 'X' : '' }}</span>Ma rémunération</div>
        </div>
    @endif

    <div class="ligne" style="margin-top: 8px;">
        Je vous prie d’agréer, Monsieur le Directeur Général, l’expression de mon profond respect.
    </div>

    <div class="fait-le">
        {{ $estCongeAnnuel ? 'Abidjan' : 'Fait à Abidjan' }}, le
        <span class="champ">{{ $jj($faitLe) }}/{{ $mm($faitLe) }}/{{ $aaaa($faitLe) }}</span>
    </div>
    <div class="interesse">
        L’Intéressé (e)<br>
        <strong>{{ $nom($agent) }}</strong><br>
        <span class="mention">Demande soumise le {{ $dateHeure($demande->created_at) }}</span>
    </div>

    {{-- VISAS --}}
    <table class="visas">
        <tr>
            <th>DIRECTEUR</th>
            <th>DRH</th>
            <th>DIRECTION GENERALE</th>
        </tr>
        <tr>
            <td>
                <div class="visa-nom">{{ $nom($demande->manager) }}</div>
                <div class="visa-role">{{ $demande->manager?->affectationActuelle?->poste?->libelle ?? 'Supérieur hiérarchique' }}</div>
                <div class="visa-ok">Validé électroniquement<br>le {{ $dateHeure($demande->manager_valide_le) }}</div>
            </td>
            <td>
                <div class="visa-nom">{{ $nom($demande->rh) }}</div>
                <div class="visa-role">{{ $demande->rh?->affectationActuelle?->poste?->libelle ?? 'Ressources humaines' }}</div>
                <div class="visa-ok">Validé électroniquement<br>le {{ $dateHeure($demande->rh_valide_le) }}</div>
            </td>
            <td>
                <span class="dga">Le Directeur Général Adjoint</span>
            </td>
        </tr>
    </table>

    @unless ($estCongeAnnuel)
        <div class="note">
            ¹-Le Travailleur comptant au moins 6 mois de présence dans l’entreprise et touché par les événements familiaux dûment justifiés,
            énumérés ci-après, bénéficie, dans la limite de 10 jours ouvrables par an, non déductibles du congé règlementaire et n’entraînant
            aucune retenue de salaire, d’une permission exceptionnelle dans les cas suivants :
        </div>
        <table class="liste">
            @foreach ([
                ['Mariage du Travailleur', '4 jours ouvrables'],
                ['Mariage d’un de ses enfants, d’un frère, d’une sœur', '2 jours ouvrables'],
                ['Décès du conjoint', '5 jours ouvrables'],
                ['Décès d’un enfant, du père, de la mère du Travailleur', '5 jours ouvrables'],
                ['Décès d’un frère ou d’une sœur', '2 jours ouvrables'],
                ['Décès d’un beau-père ou d’une belle-mère', '2 jours ouvrables'],
                ['Naissance d’un enfant', '2 jours ouvrables'],
                ['Baptême d’un enfant', '1 jour ouvrable'],
                ['Première communion', '1 jour ouvrable'],
                ['Déménagement', '1 jour ouvrable'],
            ] as [$evenement, $duree])
                <tr><td>✓ {{ $evenement }}</td><td>{{ $duree }}</td></tr>
            @endforeach
        </table>
    @endunless

</body>
</html>
