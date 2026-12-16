@extends('layouts.main')

@section('content')
@include('evaluations.partials.styles')
@php
    use App\Models\Evaluation\Fiche;
    $badge = [Fiche::OBJ_BROUILLON => 'ev-or', Fiche::OBJ_SOUMIS => 'ev-neutre', Fiche::OBJ_VALIDES => 'ev-ok',
              Fiche::AUTOEVAL_EN_COURS => 'ev-or', Fiche::AUTOEVAL_SOUMISE => 'ev-neutre', Fiche::EVAL_N1_SOUMISE => 'ev-ok'];
    $nbValidees = $total - ($compteurs[Fiche::OBJ_BROUILLON] ?? 0) - ($compteurs[Fiche::OBJ_SOUMIS] ?? 0);
    $pct = $total ? round($nbValidees * 100 / $total) : 0;
    $enEval = collect(Fiche::PHASE_EVALUATION)->sum(fn ($st) => $compteurs[$st] ?? 0);
    $attente = $compteurs[Fiche::OBJ_VALIDES] ?? 0;
@endphp
<div class="page-content">
    <div class="ev-entete d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h4>Fiches d'objectifs — {{ $campagne->libelle }}</h4>
            <p>Fixation des objectifs du {{ $campagne->date_ouverture_objectifs->format('d/m/Y') }} au {{ $campagne->date_cloture_objectifs->format('d/m/Y') }}</p>
        </div>
        <a href="{{ route('admin.evaluations.campagnes.show', $campagne) }}" class="btn btn-sm btn-light"><i class="bx bx-arrow-back"></i> Campagne</a>
    </div>

    @include('evaluations.partials.messages')

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">Fiches</div><div class="fs-4 fw-bold" style="color: var(--ev-green);">{{ $total }}</div></div></div></div>
        <div class="col-6 col-lg"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">En saisie</div><div class="fs-4 fw-bold" style="color: #8a5a00;">{{ $compteurs[Fiche::OBJ_BROUILLON] ?? 0 }}</div></div></div></div>
        <div class="col-6 col-lg"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">Soumises au N+1</div><div class="fs-4 fw-bold">{{ $compteurs[Fiche::OBJ_SOUMIS] ?? 0 }}</div></div></div></div>
        <div class="col-6 col-lg"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">Objectifs validés</div><div class="fs-4 fw-bold text-success">{{ $nbValidees }} <span class="fs-6 text-muted">({{ $pct }} %)</span></div></div></div></div>
        <div class="col-12 col-lg"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">Sans évaluateur</div><div class="fs-4 fw-bold {{ $sansEval ? 'text-danger' : 'text-success' }}">{{ $sansEval }}</div></div></div></div>
    </div>

    @if ($enEval)
        <div class="row g-3 mb-3">
            <div class="col-4"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">Autoévaluation en cours</div><div class="fs-4 fw-bold" style="color: #8a5a00;">{{ $compteurs[Fiche::AUTOEVAL_EN_COURS] ?? 0 }}</div></div></div></div>
            <div class="col-4"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">Évaluation N+1 en cours</div><div class="fs-4 fw-bold">{{ $compteurs[Fiche::AUTOEVAL_SOUMISE] ?? 0 }}</div></div></div></div>
            <div class="col-4"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">Évaluations N+1 soumises</div><div class="fs-4 fw-bold text-success">{{ $compteurs[Fiche::EVAL_N1_SOUMISE] ?? 0 }}</div></div></div></div>
        </div>
    @endif
    @if ($attente && $campagne->statut === 'OUVERTE')
        <div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div><i class="bx bx-calendar-check"></i> <strong>{{ $attente }}</strong> fiche(s) aux objectifs validés attendent l'ouverture de l'évaluation, prévue automatiquement le {{ $campagne->date_ouverture_eval->format('d/m/Y') }}.</div>
            <form method="POST" action="{{ route('admin.evaluations.campagnes.ouvrir-evaluation', $campagne) }}" onsubmit="return confirm('Ouvrir l\'autoévaluation maintenant pour ces {{ $attente }} fiche(s) ? Les collaborateurs seront prévenus.');">
                @csrf <button class="btn btn-sm btn-outline-success">Ouvrir l'évaluation maintenant</button>
            </form>
        </div>
    @endif
    @if ($enRetard)
        <div class="alert alert-danger d-flex gap-2"><i class="bx bx-alarm-exclamation fs-5"></i><div>La date limite est passée : <strong>{{ $enRetard }}</strong> fiche(s) n'ont pas encore leurs objectifs validés.</div></div>
    @endif
    @if ($sansEval)
        <div class="alert alert-warning d-flex gap-2"><i class="bx bx-user-x fs-5"></i><div><strong>{{ $sansEval }}</strong> fiche(s) sans évaluateur : ces collaborateurs ne peuvent pas soumettre leurs objectifs. Ouvrez la fiche pour désigner le N+1. <a href="?sans_evaluateur=1">Afficher</a></div></div>
    @endif
    @if ($manquants->isNotEmpty())
        <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div><i class="bx bx-user-plus"></i> {{ $manquants->count() }} collaborateur(s) en CDI ou CDD n'ont pas encore de fiche (arrivées depuis l'ouverture) :
                <span class="ev-note">{{ $manquants->take(6)->map(fn ($a) => $a->prenom . ' ' . $a->nom)->implode(', ') }}{{ $manquants->count() > 6 ? '…' : '' }}</span></div>
            <form method="POST" action="{{ route('admin.evaluations.fiches.generer', $campagne) }}">@csrf<button class="btn btn-sm btn-ev">Créer leurs fiches</button></form>
        </div>
    @endif

    <form method="GET" class="ev-carte">
        <div class="ev-corps py-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Nom ou matricule"></div>
                <div class="col-md-3">
                    <select name="statut" class="form-select form-select-sm">
                        <option value="">Tous les statuts</option>
                        @foreach (Fiche::LIBELLES_STATUT as $code => $lib)<option value="{{ $code }}" @selected(request('statut') === $code)>{{ $lib }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="direction" class="form-select form-select-sm">
                        <option value="">Toutes les directions</option>
                        @foreach ($directions as $d)<option @selected(request('direction') === $d)>{{ $d }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-sm btn-ev flex-fill">Filtrer</button>
                    @if (request()->query())<a href="{{ url()->current() }}" class="btn btn-sm btn-light border">×</a>@endif
                </div>
            </div>
        </div>
    </form>

    <div class="ev-carte">
        <div class="ev-corps py-2 table-responsive">
            <table class="ev-table">
                <thead><tr><th>Collaborateur</th><th>Direction</th><th>Catégorie</th><th>Évaluateur</th><th>Objectifs</th><th>Statut</th><th></th></tr></thead>
                @forelse ($fiches as $f)
                    <tr>
                        <td class="fw-semibold">{{ $f->nom_complet }}<div class="ev-note">{{ $f->matricule }} · {{ $f->poste ?? '—' }}</div></td>
                        <td style="min-width: 160px; max-width: 240px; white-space: normal; font-size: 12px;">{{ $f->direction ?? '—' }}</td>
                        <td>{{ $f->categorie_libelle ?? '—' }}</td>
                        <td>@if ($f->evaluateur){{ $f->evaluateur->prenom }} {{ $f->evaluateur->nom }}@else<span class="ev-badge ev-ko">À désigner</span>@endif</td>
                        <td>{{ $f->objectifs_count }}</td>
                        <td><span class="ev-badge {{ $badge[$f->statut] ?? 'ev-neutre' }}">{{ $f->libelle_court }}</span>
                            @if ($f->date_fixation)<div class="ev-note">le {{ $f->date_fixation->format('d/m/Y') }}</div>@endif</td>
                        <td class="text-end"><a href="{{ route('evaluations.fiches.show', $f) }}" class="btn btn-sm btn-outline-secondary">Ouvrir</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Aucune fiche ne correspond aux filtres.</td></tr>
                @endforelse
            </table>
        </div>
    </div>
</div>
@endsection
