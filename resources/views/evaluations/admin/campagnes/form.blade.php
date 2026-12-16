@extends('layouts.main')

@section('content')
@include('evaluations.partials.styles')
@php $edition = $campagne->exists; @endphp

<div class="page-content">
    <div class="ev-entete">
        <h4>{{ $edition ? 'Modifier la campagne' : 'Nouvelle campagne' }}</h4>
        <p>Les paramètres de l'évaluation seront figés au moment de l'ouverture, pas à la création.</p>
    </div>

    @include('evaluations.partials.messages')

    <form method="POST" action="{{ $edition ? route('admin.evaluations.campagnes.update', $campagne) : route('admin.evaluations.campagnes.store') }}" class="ev-carte" style="max-width: 820px;">
        @csrf
        @if ($edition) @method('PUT') @endif
        <div class="ev-corps">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Exercice</label>
                    <input type="number" name="exercice" class="form-control" value="{{ old('exercice', $campagne->exercice) }}" required>
                </div>
                <div class="col-md-9">
                    <label class="form-label">Libellé</label>
                    <input name="libelle" class="form-control" value="{{ old('libelle', $campagne->libelle) }}" required>
                </div>

                <div class="col-12 mt-4"><h6 class="mb-0" style="color: var(--ev-green);">Fixation des objectifs</h6></div>
                <div class="col-md-6">
                    <label class="form-label">Ouverture</label>
                    <input type="date" name="date_ouverture_objectifs" class="form-control" value="{{ old('date_ouverture_objectifs', optional($campagne->date_ouverture_objectifs)->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Clôture</label>
                    <input type="date" name="date_cloture_objectifs" class="form-control" value="{{ old('date_cloture_objectifs', optional($campagne->date_cloture_objectifs)->format('Y-m-d')) }}" required>
                </div>

                <div class="col-12 mt-4"><h6 class="mb-0" style="color: var(--ev-green);">Évaluation</h6></div>
                <div class="col-md-6">
                    <label class="form-label">Ouverture</label>
                    <input type="date" name="date_ouverture_eval" class="form-control" value="{{ old('date_ouverture_eval', optional($campagne->date_ouverture_eval)->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Clôture</label>
                    <input type="date" name="date_cloture_eval" class="form-control" value="{{ old('date_cloture_eval', optional($campagne->date_cloture_eval)->format('Y-m-d')) }}" required>
                </div>
            </div>
        </div>
        <div class="border-top px-3 py-3 d-flex justify-content-between">
            <a href="{{ $edition ? route('admin.evaluations.campagnes.show', $campagne) : route('admin.evaluations.campagnes.index') }}" class="btn btn-light border">Annuler</a>
            <button class="btn btn-ev">{{ $edition ? 'Enregistrer' : 'Créer la campagne' }}</button>
        </div>
    </form>
</div>
@endsection
