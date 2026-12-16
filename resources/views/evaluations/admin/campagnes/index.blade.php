@extends('layouts.main')

@section('content')
@include('evaluations.partials.styles')
@php $badge = ['PREPARATION' => 'ev-or', 'OUVERTE' => 'ev-ok', 'CLOTUREE' => 'ev-neutre']; @endphp

<div class="page-content">
    <div class="ev-entete d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h4>Campagnes d'évaluation</h4>
            <p>Une campagne par exercice : fixation des objectifs en début d'année, évaluation en fin d'année.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.evaluations.parametres.index') }}" class="btn btn-sm btn-light"><i class="bx bx-slider-alt"></i> Paramètres</a>
            <a href="{{ route('admin.evaluations.campagnes.create') }}" class="btn btn-sm btn-warning fw-semibold"><i class="bx bx-plus"></i> Nouvelle campagne</a>
        </div>
    </div>

    @include('evaluations.partials.messages')

    <div class="ev-carte">
        <div class="ev-corps py-2">
            @if ($campagnes->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bx bx-flag fs-1 d-block mb-2"></i>
                    Aucune campagne. Créez la campagne de l'exercice à venir, vérifiez les contrôles, puis ouvrez-la.
                </div>
            @else
                <table class="ev-table">
                    <thead><tr><th>Campagne</th><th>Exercice</th><th>Fixation des objectifs</th><th>Évaluation</th><th>Statut</th><th></th></tr></thead>
                    @foreach ($campagnes as $c)
                        <tr>
                            <td class="fw-semibold"><a href="{{ route('admin.evaluations.campagnes.show', $c) }}" class="text-decoration-none" style="color: var(--ev-green);">{{ $c->libelle }}</a></td>
                            <td>{{ $c->exercice }}</td>
                            <td>{{ $c->date_ouverture_objectifs->format('d/m/Y') }} → {{ $c->date_cloture_objectifs->format('d/m/Y') }}</td>
                            <td>{{ $c->date_ouverture_eval->format('d/m/Y') }} → {{ $c->date_cloture_eval->format('d/m/Y') }}</td>
                            <td><span class="ev-badge {{ $badge[$c->statut] ?? 'ev-neutre' }}">{{ $c->libelle_statut }}</span></td>
                            <td class="text-end"><a href="{{ route('admin.evaluations.campagnes.show', $c) }}" class="btn btn-sm btn-outline-secondary">Ouvrir la fiche</a></td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
