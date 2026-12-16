@extends('layouts.main')

{{--
    Tableau de bord RH (rôles rh / admin).
    Données : App\Services\TableauBordRhService::donnees()
--}}

@section('content')
@php
    $nom      = fn ($a) => $a ? mb_strtoupper($a->nom) . ' ' . $a->prenom : '—';
    $initiales = fn ($a) => $a ? mb_strtoupper(mb_substr($a->prenom ?? '', 0, 1) . mb_substr($a->nom ?? '', 0, 1)) : '?';
    $nombre   = fn ($n) => number_format((float) $n, 0, ',', ' ');
    $jours    = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, ',', ' '), '0'), ',');

    $kpis = [
        [
            'libelle' => 'Effectif',
            'valeur'  => $nombre($effectif),
            'detail'  => $demographie['femmes'] . ' femme(s) · ' . $demographie['hommes'] . ' homme(s)'
                . ($demographie['age_moyen'] ? ' · âge moyen ' . $jours($demographie['age_moyen']) . ' ans' : ''),
            'icone'   => 'bxs-group', 'teinte' => 'green',
            'lien'    => route('list_agents'),
        ],
        [
            'libelle' => "En congé aujourd'hui",
            'valeur'  => $absentsAujourdhui->count(),
            'detail'  => $effectif > 0 ? round($absentsAujourdhui->count() / $effectif * 100, 1) . ' % de l\'effectif' : '—',
            'icone'   => 'bx-calendar', 'teinte' => 'blue',
            'lien'    => route('admin.conges.calendrier'),
        ],
        [
            'libelle' => 'Congés à valider',
            'valeur'  => $nbCongesAValider,
            'detail'  => 'Validés N+1 · ' . $nbCongesAttenteN1 . ' encore chez le N+1',
            'icone'   => 'bxs-calendar-exclamation', 'teinte' => 'gold',
            'lien'    => route('admin.conges.index', ['statut' => 'VALIDEE_N1']),
        ],
        [
            'libelle' => 'Demandes RH en cours',
            'valeur'  => $demandesRh['total'],
            'detail'  => $demandesRh['nouvelles'] . ' nouvelle(s)' . ($demandesRh['en_retard'] ? ' · ' . $demandesRh['en_retard'] . ' en retard' : ''),
            'icone'   => 'bxs-file', 'teinte' => $demandesRh['en_retard'] ? 'danger' : 'green',
            'lien'    => route('admin.demandes-rh.liste'),
        ],
        [
            'libelle' => 'Contrats à échéance',
            'valeur'  => $contratsEcheance->count(),
            'detail'  => 'Dans les 60 prochains jours',
            'icone'   => 'bxs-file-doc', 'teinte' => $contratsEcheance->isNotEmpty() ? 'danger' : 'green',
            'lien'    => '#contrats',
        ],
        [
            'libelle' => 'Arrivées à finaliser',
            'valeur'  => $onboarding['total'],
            'detail'  => $onboarding['total']
                ? 'Profil ou code de déontologie en attente' . ($onboarding['jamais_connect'] ? ' · ' . $onboarding['jamais_connect'] . ' jamais connecté(s)' : '')
                : 'Tous les agents ont finalisé leur arrivée',
            'icone'   => 'bx-user-plus', 'teinte' => $onboarding['total'] ? 'gold' : 'green',
            'lien'    => '#onboarding',
        ],
        [
            'libelle' => 'Taux d\'absence (30 j)',
            'valeur'  => $jours($tauxAbsence['taux']) . ' %',
            'detail'  => $tauxAbsence['jours'] . ' jour(s) de congé · ' . $joursCongeMois . ' j ce mois',
            'icone'   => 'bx-time-five', 'teinte' => 'gold',
            'lien'    => null,
        ],
        [
            'libelle' => 'Masse salariale',
            'valeur'  => $masseSalariale ? $nombre($masseSalariale) : '—',
            'unite'   => $masseSalariale ? 'FCFA' : null,
            'detail'  => $masseSalariale ? 'Salaires de base des contrats actifs' : 'Salaires non renseignés dans les contrats',
            'icone'   => 'bx-wallet', 'teinte' => 'green',
            'lien'    => null,
        ],
    ];
@endphp

<style>
    :root {
        --yako-green: #033f1f;
        --yako-green-dark: #012411;
        --yako-gold: #F9B233;
        --yako-gold-dark: #b7791f;
        --yako-muted: #7a8793;
        --yako-border: #edf0ee;
    }

    .tb-entete {
        background: var(--yako-green-dark); border-radius: 16px; padding: 22px 26px; color: #fff;
        margin-bottom: 20px; border-bottom: 4px solid var(--yako-gold);
    }
    .tb-entete h4 { font-weight: 700; margin-bottom: 4px; color: #fff; }
    .tb-entete p { margin: 0; opacity: .8; font-size: 13px; }

    .tb-carte { border: 0; border-radius: 14px; box-shadow: 0 1px 3px rgba(16, 24, 40, .08); }
    .tb-carte .card-header {
        background: #fff; border-bottom: 1px solid var(--yako-border); padding: 16px 20px;
        display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    }
    .tb-carte .card-body { padding: 18px 20px; }
    .tb-titre { color: var(--yako-green); font-weight: 700; margin: 0; font-size: .95rem; }
    .tb-sous-titre { color: var(--yako-muted); font-size: 12px; }

    .tb-kpi { display: block; height: 100%; text-decoration: none; color: inherit; }
    .tb-kpi .card-body { display: flex; align-items: flex-start; gap: 12px; }
    a.tb-kpi:hover .tb-carte { box-shadow: 0 4px 14px rgba(16, 24, 40, .10); }
    .tb-kpi-libelle { color: var(--yako-muted); font-size: 13px; margin-bottom: 6px; }
    .tb-kpi-valeur { color: var(--yako-green); font-size: 26px; font-weight: 700; line-height: 1; margin-bottom: 6px; }
    .tb-kpi-valeur small { font-size: 12px; font-weight: 600; }
    .tb-kpi-detail { color: #8a949c; font-size: 12px; }
    .tb-icone { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; margin-left: auto; }
    .t-green  { background: rgba(3, 63, 31, .10);  color: var(--yako-green); }
    .t-gold   { background: rgba(249, 178, 51, .16); color: var(--yako-gold-dark); }
    .t-danger { background: rgba(220, 53, 69, .10); color: #dc3545; }
    .t-blue   { background: rgba(13, 110, 253, .10); color: #0d6efd; }

    .tb-ligne { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid #f2f4f3; text-decoration: none; color: inherit; }
    .tb-ligne:last-child { border-bottom: 0; }
    a.tb-ligne:hover .tb-ligne-nom { text-decoration: underline; }
    .tb-avatar { width: 34px; height: 34px; border-radius: 50%; background: rgba(3, 63, 31, .08); color: var(--yako-green); font-weight: 700; font-size: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .tb-ligne-nom { font-weight: 600; font-size: 13px; color: #1e293b; }
    .tb-ligne-detail { font-size: 12px; color: var(--yako-muted); }
    .tb-ligne-droite { margin-left: auto; text-align: right; font-size: 12px; color: var(--yako-muted); white-space: nowrap; }
    .tb-ligne-droite strong { display: block; color: #1e293b; font-size: 12.5px; }
    .tb-vide { text-align: center; color: var(--yako-muted); padding: 26px 0; font-size: 13px; }
    .tb-vide i { font-size: 30px; display: block; margin-bottom: 4px; color: #9fb3a8; }
    .tb-badge-attente { background: rgba(249, 178, 51, .16); color: #8a5a00; font-weight: 600; font-size: 11px; border-radius: 20px; padding: 3px 9px; }

    .tb-graph { position: relative; height: 270px; }
    .tb-jour { width: 38px; text-align: center; flex-shrink: 0; line-height: 1.1; }
    .tb-jour strong { display: block; font-size: 16px; color: var(--yako-green); }
    .tb-jour span { font-size: 10px; text-transform: uppercase; color: var(--yako-muted); letter-spacing: .04em; }
    .tb-ligne.passe { opacity: .55; }
    .tb-pastille { font-size: 11px; font-weight: 600; border-radius: 20px; padding: 2px 8px; background: rgba(3, 63, 31, .08); color: var(--yako-green); }
    .tb-pastille.or { background: rgba(249, 178, 51, .18); color: #8a5a00; }
    .tb-barre { height: 6px; border-radius: 6px; background: #eef1ef; overflow: hidden; margin-top: 4px; }
    .tb-barre > div { height: 100%; background: var(--yako-green); border-radius: 6px; }
    .tb-note { font-size: 11.5px; color: var(--yako-muted); }
    .btn-tb { background: var(--yako-green); color: #fff; font-size: 12px; border-radius: 8px; padding: 5px 11px; white-space: nowrap; }
    .btn-tb:hover { background: var(--yako-green-dark); color: #fff; }
</style>

<div class="page-content">

    {{-- EN-TÊTE --}}
    <div class="tb-entete d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h4>Tableau de bord RH</h4>
            <p>Pilotage et suivi de l'activité des ressources humaines</p>
        </div>
        <div class="small text-md-end" style="opacity:.85;">
            <i class="bx bx-calendar me-1"></i>{{ now()->locale('fr')->translatedFormat('l d F Y') }}
        </div>
    </div>

    {{-- INDICATEURS --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-3">
        @foreach ($kpis as $kpi)
            <div class="col">
                @if ($kpi['lien'])
                    <a href="{{ $kpi['lien'] }}" class="tb-kpi">
                @else
                    <div class="tb-kpi">
                @endif
                    <div class="card tb-carte h-100 mb-0">
                        <div class="card-body">
                            <div style="min-width: 0;">
                                <div class="tb-kpi-libelle">{{ $kpi['libelle'] }}</div>
                                <div class="tb-kpi-valeur">{{ $kpi['valeur'] }} @if (!empty($kpi['unite']))<small>{{ $kpi['unite'] }}</small>@endif</div>
                                <div class="tb-kpi-detail">{{ $kpi['detail'] }}</div>
                            </div>
                            <div class="tb-icone t-{{ $kpi['teinte'] }}"><i class="bx {{ $kpi['icone'] }}"></i></div>
                        </div>
                    </div>
                @if ($kpi['lien'])
                    </a>
                @else
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    {{-- CONGÉS À VALIDER + ABSENTS --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-7">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bxs-calendar-check me-1"></i> Congés à valider</h6>
                        <span class="tb-sous-titre">Validés par le N+1, en attente de la décision RH — les plus anciens d'abord</span>
                    </div>
                    <a href="{{ route('admin.conges.index', ['statut' => 'VALIDEE_N1']) }}" class="btn btn-sm btn-tb">Tout voir</a>
                </div>
                <div class="card-body py-2">
                    @forelse ($congesAValider as $demande)
                        <a class="tb-ligne" href="{{ route('admin.conges.show', $demande->id) }}">
                            <span class="tb-avatar">{{ $initiales($demande->agent) }}</span>
                            <div style="min-width: 0;">
                                <div class="tb-ligne-nom text-truncate">{{ $nom($demande->agent) }}</div>
                                <div class="tb-ligne-detail text-truncate">
                                    {{ $demande->typeConge?->libelle ?? 'Congé' }} · {{ $jours($demande->nb_jours) }} j ·
                                    du {{ $demande->date_debut?->format('d/m') }} au {{ $demande->date_fin?->format('d/m/Y') }}
                                </div>
                            </div>
                            <div class="tb-ligne-droite">
                                <span class="tb-badge-attente">À valider</span>
                                <div class="mt-1">
                                    N+1 {{ ($demande->manager_valide_le ?? $demande->created_at)?->locale('fr')->diffForHumans() }}
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="tb-vide"><i class="bx bx-check-circle"></i> Aucune demande de congé en attente de validation RH.</div>
                    @endforelse
                    @if ($nbCongesAValider > $congesAValider->count())
                        <div class="small text-muted pt-2">+ {{ $nbCongesAValider - $congesAValider->count() }} autre(s) demande(s)</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bx-user-x me-1"></i> En congé aujourd'hui</h6>
                        <span class="tb-sous-titre">Congés validés en cours et date de reprise</span>
                    </div>
                    <a href="{{ route('admin.conges.calendrier') }}" class="btn btn-sm btn-tb">Calendrier</a>
                </div>
                <div class="card-body py-2" style="max-height: 420px; overflow-y: auto;">
                    @forelse ($absentsAujourdhui as $demande)
                        <a class="tb-ligne" href="{{ route('admin.conges.show', $demande->id) }}">
                            <span class="tb-avatar">{{ $initiales($demande->agent) }}</span>
                            <div style="min-width: 0;">
                                <div class="tb-ligne-nom text-truncate">{{ $nom($demande->agent) }}</div>
                                <div class="tb-ligne-detail text-truncate">
                                    {{ $demande->typeConge?->libelle }} · {{ $demande->agent?->affectationActuelle?->direction?->libelle ?? '—' }}
                                </div>
                            </div>
                            <div class="tb-ligne-droite">
                                Jusqu'au {{ $demande->date_fin->format('d/m') }}
                                <strong>Reprise {{ $demande->date_reprise?->locale('fr')->translatedFormat('D d/m') }}</strong>
                            </div>
                        </a>
                    @empty
                        <div class="tb-vide"><i class="bx bx-calendar-check"></i> Personne n'est en congé validé aujourd'hui.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- GRAPHIQUES --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-7">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bx-bar-chart-alt-2 me-1"></i> Demandes de congé par mois</h6>
                        <span class="tb-sous-titre">Demandes déposées sur les 12 derniers mois, selon leur issue</span>
                    </div>
                </div>
                <div class="card-body"><div class="tb-graph"><canvas id="graphDemandesMois"></canvas></div></div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bx-pie-chart-alt-2 me-1"></i> Jours de congé par type</h6>
                        <span class="tb-sous-titre">Congés validés débutant en {{ now()->year }}</span>
                    </div>
                </div>
                <div class="card-body">
                    @if (empty($graphTypes))
                        <div class="tb-vide"><i class="bx bx-pie-chart-alt"></i> Aucun congé validé cette année.</div>
                    @else
                        <div class="tb-graph"><canvas id="graphTypes"></canvas></div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- DÉMOGRAPHIE --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-7">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bx-group me-1"></i> Pyramide des âges</h6>
                        <span class="tb-sous-titre">Agents en poste par tranche d'âge et par sexe</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tb-graph"><canvas id="graphPyramide"></canvas></div>
                    @if ($pyramideAges['non_renseigne'] > 0)
                        <div class="tb-note mt-2"><i class="bx bx-info-circle"></i> {{ $pyramideAges['non_renseigne'] }} agent(s) sans date de naissance non comptés.</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bx-file me-1"></i> Types de contrat</h6>
                        <span class="tb-sous-titre">Contrats actifs des agents en poste</span>
                    </div>
                </div>
                <div class="card-body">
                    @php $totalContrats = max(1, array_sum($typesContrat)); @endphp
                    @forelse ($typesContrat as $type => $nb)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between" style="font-size: 13px;">
                                <span class="fw-semibold {{ $type === 'Sans contrat actif' ? 'text-warning' : 'text-dark' }}">{{ $type }}</span>
                                <span class="text-muted">{{ $nb }} · {{ round($nb / $totalContrats * 100) }} %</span>
                            </div>
                            <div class="tb-barre"><div style="width: {{ round($nb / $totalContrats * 100) }}%; {{ $type === 'Sans contrat actif' ? 'background: var(--yako-gold);' : '' }}"></div></div>
                        </div>
                    @empty
                        <div class="tb-vide"><i class="bx bx-file"></i> Aucun contrat enregistré.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-xl-7">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bx-buildings me-1"></i> Effectif par direction</h6>
                        <span class="tb-sous-titre">Agents en poste selon leur affectation actuelle</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tb-graph" style="height: {{ max(220, count($graphDirections) * 38 + 40) }}px;"><canvas id="graphDirections"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-xl-5" id="contrats">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bxs-file-doc me-1"></i> Contrats arrivant à échéance</h6>
                        <span class="tb-sous-titre">Contrats actifs se terminant dans les 60 jours</span>
                    </div>
                </div>
                <div class="card-body py-2" style="max-height: 420px; overflow-y: auto;">
                    @forelse ($contratsEcheance as $contrat)
                        @php $reste = (int) today()->diffInDays($contrat->date_fin, false); @endphp
                        <a class="tb-ligne" href="{{ $contrat->agent ? route('admins.agents.show', $contrat->agent_id) : '#' }}">
                            <span class="tb-avatar">{{ $initiales($contrat->agent) }}</span>
                            <div style="min-width: 0;">
                                <div class="tb-ligne-nom text-truncate">{{ $nom($contrat->agent) }}</div>
                                <div class="tb-ligne-detail">{{ $contrat->type_contrat }} · fin le {{ \Carbon\Carbon::parse($contrat->date_fin)->format('d/m/Y') }}</div>
                            </div>
                            <div class="tb-ligne-droite">
                                <strong class="{{ $reste <= 15 ? 'text-danger' : '' }}">{{ $reste === 0 ? "Aujourd'hui" : "J-{$reste}" }}</strong>
                            </div>
                        </a>
                    @empty
                        <div class="tb-vide"><i class="bx bx-check-shield"></i> Aucun contrat n'arrive à échéance dans les 60 jours.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- CE MOIS-CI --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-4">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bx-cake me-1"></i> Anniversaires de {{ now()->locale('fr')->translatedFormat('F') }}</h6>
                        <span class="tb-sous-titre">Pour souhaiter un bon anniversaire</span>
                    </div>
                </div>
                <div class="card-body py-2" style="max-height: 380px; overflow-y: auto;">
                    @forelse ($anniversaires as $agent)
                        <a class="tb-ligne {{ $agent->passe ? 'passe' : '' }}" href="{{ route('admins.agents.show', $agent->id) }}">
                            <div class="tb-jour"><strong>{{ $agent->jour }}</strong><span>{{ now()->locale('fr')->translatedFormat('M') }}</span></div>
                            <div style="min-width: 0;">
                                <div class="tb-ligne-nom text-truncate">{{ $nom($agent) }}</div>
                                <div class="tb-ligne-detail">{{ $agent->age_atteint }} ans</div>
                            </div>
                            @if ($agent->aujourdhui)
                                <span class="tb-pastille or ms-auto">Aujourd'hui</span>
                            @endif
                        </a>
                    @empty
                        <div class="tb-vide"><i class="bx bx-cake"></i> Aucun anniversaire ce mois-ci.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bx-award me-1"></i> Anniversaires d'entrée</h6>
                        <span class="tb-sous-titre">1 an, 5 ans, 10 ans… dans l'entreprise ce mois-ci</span>
                    </div>
                </div>
                <div class="card-body py-2" style="max-height: 380px; overflow-y: auto;">
                    @forelse ($jubiles as $agent)
                        <a class="tb-ligne" href="{{ route('admins.agents.show', $agent->id) }}">
                            <div class="tb-jour"><strong>{{ $agent->jour }}</strong><span>{{ now()->locale('fr')->translatedFormat('M') }}</span></div>
                            <div style="min-width: 0;">
                                <div class="tb-ligne-nom text-truncate">{{ $nom($agent) }}</div>
                                <div class="tb-ligne-detail">Entré(e) le {{ $agent->date_embauche->format('d/m/Y') }}</div>
                            </div>
                            <span class="tb-pastille ms-auto">{{ $agent->annees }} an{{ $agent->annees > 1 ? 's' : '' }}</span>
                        </a>
                    @empty
                        <div class="tb-vide"><i class="bx bx-award"></i> Aucun anniversaire d'entrée marquant ce mois-ci.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-xl-4" id="onboarding">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bx-user-plus me-1"></i> Arrivées à finaliser</h6>
                        <span class="tb-sous-titre">Profil ou code de déontologie pas encore validés</span>
                    </div>
                </div>
                <div class="card-body py-2" style="max-height: 380px; overflow-y: auto;">
                    @forelse ($onboarding['liste'] as $agent)
                        <a class="tb-ligne" href="{{ route('admins.agents.show', $agent->id) }}">
                            <span class="tb-avatar">{{ $initiales($agent) }}</span>
                            <div style="min-width: 0;">
                                <div class="tb-ligne-nom text-truncate">{{ $nom($agent) }}</div>
                                <div class="tb-ligne-detail">Compte créé {{ $agent->created_at?->locale('fr')->diffForHumans() }}</div>
                            </div>
                            <span class="tb-pastille {{ $agent->first_connexion ? '' : 'or' }} ms-auto">
                                {{ $agent->first_connexion ? 'En cours' : 'Jamais connecté' }}
                            </span>
                        </a>
                    @empty
                        <div class="tb-vide"><i class="bx bx-check-circle"></i> Tous les agents ont finalisé leur arrivée.</div>
                    @endforelse
                    @if ($onboarding['total'] > $onboarding['liste']->count())
                        <div class="small text-muted pt-2">+ {{ $onboarding['total'] - $onboarding['liste']->count() }} autre(s)</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- SOLDES + DEMANDES RH --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-6">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bx-wallet me-1"></i> Soldes de congés les plus élevés</h6>
                        <span class="tb-sous-titre">Congés payés {{ now()->year }} restant à prendre — à planifier</span>
                    </div>
                    <a href="{{ route('admin.conges.soldes') }}" class="btn btn-sm btn-tb">Soldes</a>
                </div>
                <div class="card-body py-2">
                    @php $maxSolde = max(1, (float) ($soldesEleves->first()?->solde_restant ?? 1)); @endphp
                    @forelse ($soldesEleves as $solde)
                        <div class="tb-ligne">
                            <span class="tb-avatar">{{ $initiales($solde->employe) }}</span>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="d-flex justify-content-between">
                                    <span class="tb-ligne-nom text-truncate">{{ $nom($solde->employe) }}</span>
                                    <strong style="font-size: 13px; color: var(--yako-green);">{{ $jours($solde->solde_restant) }} j</strong>
                                </div>
                                <div class="tb-barre"><div style="width: {{ round($solde->solde_restant / $maxSolde * 100) }}%;"></div></div>
                            </div>
                        </div>
                    @empty
                        <div class="tb-vide"><i class="bx bx-wallet"></i> Aucun solde de congé pour {{ now()->year }}.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card tb-carte h-100 mb-0">
                <div class="card-header">
                    <div>
                        <h6 class="tb-titre"><i class="bx bxs-file me-1"></i> Demandes RH en cours par type</h6>
                        <span class="tb-sous-titre">Attestations, certificats, courriers… à traiter</span>
                    </div>
                    <a href="{{ route('admin.demandes-rh.liste') }}" class="btn btn-sm btn-tb">Traiter</a>
                </div>
                <div class="card-body">
                    @php $maxDemandes = max(1, ...array_values($demandesRhParType ?: [1])); @endphp
                    @forelse ($demandesRhParType as $type => $nb)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between" style="font-size: 13px;">
                                <span class="fw-semibold text-dark text-truncate me-2">{{ $type }}</span>
                                <span class="text-muted">{{ $nb }}</span>
                            </div>
                            <div class="tb-barre"><div style="width: {{ round($nb / $maxDemandes * 100) }}%; background: var(--yako-gold);"></div></div>
                        </div>
                    @empty
                        <div class="tb-vide"><i class="bx bx-check-circle"></i> Aucune demande RH en cours.</div>
                    @endforelse
                    @if ($demandesRh['en_retard'] > 0)
                        <div class="tb-note mt-2 text-danger"><i class="bx bx-error-circle"></i> {{ $demandesRh['en_retard'] }} demande(s) dépassent le délai de traitement prévu.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') return;

        const vert = '#033f1f', or = '#F9B233', gris = '#cbd5e1', rouge = '#dc3545';
        const grille = { color: '#edf1ee' };
        Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;

        // Demandes par mois (barres empilées)
        const mois = @json($graphDemandesMois);
        new Chart(document.getElementById('graphDemandesMois'), {
            type: 'bar',
            data: {
                labels: mois.libelles,
                datasets: [
                    { label: 'Validées',            data: mois.validees, backgroundColor: vert, borderRadius: 4 },
                    { label: 'En cours',            data: mois.en_cours, backgroundColor: or,   borderRadius: 4 },
                    { label: 'Refusées / annulées', data: mois.refusees, backgroundColor: gris, borderRadius: 4 },
                ],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } },
                scales: {
                    x: { stacked: true, grid: { display: false } },
                    y: { stacked: true, beginAtZero: true, ticks: { precision: 0 }, grid: grille },
                },
            },
        });

        // Jours par type (anneau)
        const types = @json($graphTypes);
        const canvasTypes = document.getElementById('graphTypes');
        if (canvasTypes) {
            new Chart(canvasTypes, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(types),
                    datasets: [{
                        data: Object.values(types),
                        backgroundColor: [vert, or, '#2563eb', rouge, '#7c3aed', '#0e7490', '#64748b'],
                        borderWidth: 0,
                    }],
                },
                options: {
                    responsive: true, maintainAspectRatio: false, cutout: '62%',
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
                        tooltip: { callbacks: { label: (c) => ' ' + c.label + ' : ' + c.raw + ' jour(s)' } },
                    },
                },
            });
        }

        // Pyramide des âges (femmes à gauche, hommes à droite)
        const pyramide = @json($pyramideAges);
        new Chart(document.getElementById('graphPyramide'), {
            type: 'bar',
            data: {
                labels: pyramide.libelles,
                datasets: [
                    { label: 'Femmes', data: pyramide.femmes.map((v) => -v), backgroundColor: or, borderRadius: 4, barThickness: 22 },
                    { label: 'Hommes', data: pyramide.hommes, backgroundColor: vert, borderRadius: 4, barThickness: 22 },
                ],
            },
            options: {
                indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
                    tooltip: { callbacks: { label: (c) => ' ' + c.dataset.label + ' : ' + Math.abs(c.raw) } },
                },
                scales: {
                    x: { stacked: true, ticks: { precision: 0, callback: (v) => Math.abs(v) }, grid: grille },
                    y: { stacked: true, grid: { display: false } },
                },
            },
        });

        // Effectif par direction (barres horizontales)
        const directions = @json($graphDirections);
        new Chart(document.getElementById('graphDirections'), {
            type: 'bar',
            data: {
                labels: Object.keys(directions),
                datasets: [{ label: 'Agents', data: Object.values(directions), backgroundColor: vert, borderRadius: 4, barThickness: 18 }],
            },
            options: {
                indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 }, grid: grille },
                    y: { grid: { display: false }, ticks: { callback: function (v) { const l = this.getLabelForValue(v); return l.length > 38 ? l.slice(0, 36) + '…' : l; } } },
                },
            },
        });
    });
</script>
@endpush
