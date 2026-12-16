@extends('layouts.main')

@section('content')
@include('evaluations.partials.styles')
@php
    use App\Models\Evaluation\Fiche;
    $aTraiter = [Fiche::OBJ_SOUMIS, Fiche::AUTOEVAL_SOUMISE];
    $badge = [Fiche::OBJ_BROUILLON => 'ev-or', Fiche::OBJ_SOUMIS => 'ev-ko', Fiche::OBJ_VALIDES => 'ev-ok',
              Fiche::AUTOEVAL_EN_COURS => 'ev-or', Fiche::AUTOEVAL_SOUMISE => 'ev-ko', Fiche::EVAL_N1_SOUMISE => 'ev-ok'];
    $action = [Fiche::OBJ_SOUMIS => ['À valider', 'Examiner'], Fiche::AUTOEVAL_SOUMISE => ['À évaluer', 'Évaluer']];
    $aValider = $fiches->whereIn('statut', $aTraiter)->count();
@endphp
<div class="page-content">
    <div class="ev-entete">
        <h4>Objectifs de l'équipe</h4>
        <p>{{ $campagne ? $campagne->libelle . ' · fixation jusqu\'au ' . $campagne->date_cloture_objectifs->format('d/m/Y') : 'Aucune campagne ouverte' }}</p>
    </div>

    @include('evaluations.partials.messages')

    @if ($fiches->isEmpty())
        <div class="ev-carte"><div class="ev-corps text-center text-muted py-5">
            <i class="bx bx-group fs-1 d-block mb-2"></i>
            {{ $campagne ? "Aucun collaborateur ne vous est rattaché comme évaluateur pour cette campagne." : "Aucune campagne d'objectifs n'est ouverte." }}
        </div></div>
    @else
        <div class="row g-3 mb-3">
            <div class="col-6 col-lg"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">Collaborateurs</div><div class="fs-4 fw-bold" style="color: var(--ev-green);">{{ $fiches->count() }}</div></div></div></div>
            <div class="col-6 col-lg"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">À traiter par vous</div><div class="fs-4 fw-bold text-danger">{{ $aValider }}</div></div></div></div>
            <div class="col-6 col-lg"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">Chez le collaborateur</div><div class="fs-4 fw-bold" style="color: #8a5a00;">{{ $fiches->whereIn('statut', [Fiche::OBJ_BROUILLON, Fiche::AUTOEVAL_EN_COURS])->count() }}</div></div></div></div>
            <div class="col-6 col-lg"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">Objectifs validés</div><div class="fs-4 fw-bold text-success">{{ $fiches->whereNotIn('statut', [Fiche::OBJ_BROUILLON, Fiche::OBJ_SOUMIS])->count() }}</div></div></div></div>
            <div class="col-12 col-lg"><div class="ev-carte mb-0 h-100"><div class="ev-corps"><div class="ev-note">Évaluations terminées</div><div class="fs-4 fw-bold text-success">{{ $fiches->where('statut', Fiche::EVAL_N1_SOUMISE)->count() }}</div></div></div></div>
        </div>

        <div class="ev-carte">
            <div class="ev-corps py-2 table-responsive">
                <table class="ev-table">
                    <thead><tr><th>Collaborateur</th><th>Poste</th><th>Objectifs</th><th>Statut</th><th></th></tr></thead>
                    @foreach ($fiches->sortBy(fn ($f) => [! in_array($f->statut, $aTraiter, true), $f->nom_complet]) as $f)
                        <tr>
                            <td class="fw-semibold">{{ $f->nom_complet }}<div class="ev-note">{{ $f->matricule }}</div></td>
                            <td>{{ $f->poste ?? '—' }}</td>
                            <td>{{ $f->objectifs_count }}</td>
                            <td><span class="ev-badge {{ $badge[$f->statut] ?? 'ev-neutre' }}">{{ $action[$f->statut][0] ?? $f->libelle_court }}</span></td>
                            <td class="text-end"><a href="{{ route('evaluations.fiches.show', $f) }}" class="btn btn-sm {{ isset($action[$f->statut]) ? 'btn-ev' : 'btn-outline-secondary' }}">{{ $action[$f->statut][1] ?? 'Voir' }}</a></td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
