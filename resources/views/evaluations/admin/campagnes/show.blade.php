@extends('layouts.main')

@section('content')
@include('evaluations.partials.styles')
@php
    $badge = ['PREPARATION' => 'ev-or', 'OUVERTE' => 'ev-ok', 'CLOTUREE' => 'ev-neutre'];
    $pct = fn ($f) => rtrim(rtrim(number_format($f * 100, 2, ',', ' '), '0'), ',') . ' %';
    $num = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, ',', ' '), '0'), ',');
    $ref = $campagne->referentiel;
    $toutOk = collect($controles)->every(fn ($c) => $c['ok']);
@endphp

<div class="page-content">
    <div class="ev-entete d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h4>{{ $campagne->libelle }}</h4>
            <p>Exercice {{ $campagne->exercice }}</p>
        </div>
        <span class="ev-badge {{ $badge[$campagne->statut] ?? 'ev-neutre' }}" style="font-size: 13px;">{{ $campagne->libelle_statut }}</span>
    </div>

    @include('evaluations.partials.messages')

    @if ($campagne->statut !== 'PREPARATION')
        @php
            $stats = $campagne->fiches()->selectRaw('statut, count(*) as n')->groupBy('statut')->pluck('n', 'statut');
            $nbFiches = $stats->sum();
            $sansEvaluateur = $campagne->fiches()->whereNull('evaluateur_id')->count();
        @endphp
        <div class="ev-carte">
            <div class="ev-corps d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex flex-wrap gap-4">
                    <div><div class="ev-note">Fiches</div><div class="fs-5 fw-bold" style="color: var(--ev-green);">{{ $nbFiches }}</div></div>
                    <div><div class="ev-note">En saisie</div><div class="fs-5 fw-bold" style="color: #8a5a00;">{{ $stats['OBJ_BROUILLON'] ?? 0 }}</div></div>
                    <div><div class="ev-note">Soumises</div><div class="fs-5 fw-bold">{{ $stats['OBJ_SOUMIS'] ?? 0 }}</div></div>
                    <div><div class="ev-note">Validées</div><div class="fs-5 fw-bold text-success">{{ $stats['OBJ_VALIDES'] ?? 0 }}</div></div>
                    <div><div class="ev-note">Sans évaluateur</div><div class="fs-5 fw-bold {{ $sansEvaluateur ? 'text-danger' : 'text-success' }}">{{ $sansEvaluateur }}</div></div>
                </div>
                <a href="{{ route('admin.evaluations.fiches.index', $campagne) }}" class="btn btn-ev"><i class="bx bx-list-check"></i> Suivre les fiches</a>
            </div>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-xl-5">
            <div class="ev-carte h-100 mb-0">
                <div class="ev-carte-entete"><h6>Calendrier</h6>
                    @if ($campagne->estModifiable())
                        <a href="{{ route('admin.evaluations.campagnes.edit', $campagne) }}" class="btn btn-sm btn-outline-secondary"><i class="bx bx-edit"></i> Modifier</a>
                    @endif
                </div>
                <div class="ev-corps">
                    <table class="ev-table">
                        <tr><td class="ev-note">Fixation des objectifs</td><td class="fw-semibold">du {{ $campagne->date_ouverture_objectifs->format('d/m/Y') }} au {{ $campagne->date_cloture_objectifs->format('d/m/Y') }}</td></tr>
                        <tr><td class="ev-note">Évaluation</td><td class="fw-semibold">du {{ $campagne->date_ouverture_eval->format('d/m/Y') }} au {{ $campagne->date_cloture_eval->format('d/m/Y') }}</td></tr>
                        @if ($campagne->ouverte_le)
                            <tr><td class="ev-note">Ouverte le</td><td>{{ $campagne->ouverte_le->format('d/m/Y à H:i') }} par {{ $campagne->ouvertePar?->name ?? '—' }}</td></tr>
                        @endif
                        @if ($campagne->cloturee_le)
                            <tr><td class="ev-note">Clôturée le</td><td>{{ $campagne->cloturee_le->format('d/m/Y à H:i') }} par {{ $campagne->clotureePar?->name ?? '—' }}</td></tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="ev-carte h-100 mb-0">
                @if ($campagne->statut === 'PREPARATION')
                    <div class="ev-carte-entete">
                        <h6>Contrôles avant ouverture</h6>
                        <a href="{{ route('admin.evaluations.parametres.index', ['exercice' => $campagne->exercice]) }}" class="btn btn-sm btn-outline-secondary">Paramètres</a>
                    </div>
                    <div class="ev-corps py-2">
                        <table class="ev-table">
                            @foreach ($controles as $c)
                                <tr>
                                    <td style="width: 70px;"><span class="ev-code">{{ $c['code'] }}</span></td>
                                    <td>{{ $c['libelle'] }}<div class="ev-note">{{ $c['detail'] }}</div></td>
                                    <td class="text-end"><span class="ev-badge {{ $c['ok'] ? 'ev-ok' : 'ev-ko' }}">{{ $c['ok'] ? 'OK' : 'À corriger' }}</span></td>
                                </tr>
                            @endforeach
                        </table>
                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-2 gap-2 flex-wrap">
                            <form method="POST" action="{{ route('admin.evaluations.campagnes.destroy', $campagne) }}" onsubmit="return confirm('Supprimer cette campagne ?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bx bx-trash"></i> Supprimer</button>
                            </form>
                            <form method="POST" action="{{ route('admin.evaluations.campagnes.ouvrir', $campagne) }}"
                                  onsubmit="return confirm('Ouvrir la campagne ? Les paramètres actuels seront figés et une fiche d\'objectifs sera créée pour chaque collaborateur en CDI ou CDD.');">
                                @csrf
                                <button class="btn btn-ev" @disabled(! $toutOk)><i class="bx bx-lock-alt"></i> Ouvrir la campagne et figer les paramètres</button>
                            </form>
                        </div>
                        @unless ($toutOk)
                            <div class="ev-note text-end mt-2">Corrigez les contrôles en rouge pour pouvoir ouvrir la campagne.</div>
                        @endunless
                    </div>
                @else
                    <div class="ev-carte-entete">
                        <h6><i class="bx bx-lock-alt me-1"></i> Paramètres figés de la campagne</h6>
                        @if ($campagne->statut === 'OUVERTE')
                            <form method="POST" action="{{ route('admin.evaluations.campagnes.cloturer', $campagne) }}" onsubmit="return confirm('Clôturer la campagne ?');">
                                @csrf
                                <button class="btn btn-sm btn-outline-secondary">Clôturer la campagne</button>
                            </form>
                        @endif
                    </div>
                    <div class="ev-corps py-2">
                        <div class="ev-note mb-2">Copie prise le {{ \Carbon\Carbon::parse($ref['genere_le'] ?? $campagne->ouverte_le)->format('d/m/Y à H:i') }}. Les changements de paramètres faits depuis ne s'appliquent pas à cette campagne.</div>
                        <table class="ev-table">
                            <thead><tr><th>Dimension</th><th>Pondération</th><th>Sous-dimensions (poids)</th></tr></thead>
                            @foreach ($ref['dimensions'] ?? [] as $d)
                                <tr>
                                    <td><span class="ev-code">{{ $d['code'] }}</span> {{ $d['libelle'] }}</td>
                                    <td class="fw-semibold">{{ $pct($d['ponderation']) }}</td>
                                    <td class="ev-note">@foreach ($d['sous_dimensions'] as $s){{ $s['code'] }} ({{ $pct($s['poids']) }})@if (! $loop->last) · @endif @endforeach</td>
                                </tr>
                            @endforeach
                        </table>
                        <div class="row mt-3 g-3">
                            <div class="col-md-6">
                                <div class="ev-note mb-1">Tranches</div>
                                @foreach ($ref['tranches'] ?? [] as $t)
                                    <div class="small">{{ $t['libelle'] }} — à partir de {{ $num($t['borne_min']) }}</div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <div class="ev-note mb-1">Objectifs stratégiques et imposés</div>
                                @foreach ($ref['axes_strategiques'] ?? [] as $a)
                                    <div class="small">{{ $a['code'] }} – {{ $a['chantier'] }}</div>
                                @endforeach
                                @foreach ($ref['objectifs_imposes'] ?? [] as $o)
                                    <div class="small">{{ $o['code'] }} ({{ $o['sous_dimension_code'] }}) · {{ implode(', ', $o['populations']) }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
