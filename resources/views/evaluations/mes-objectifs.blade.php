@extends('layouts.main')

@section('content')
@include('evaluations.partials.styles')
<div class="page-content">
    <div class="ev-entete">
        <h4>Mes objectifs</h4>
        <p>Fixation des objectifs et évaluation annuelle.</p>
    </div>
    <div class="ev-carte">
        <div class="ev-corps text-center py-5">
            <i class="bx bx-bullseye d-block mb-2" style="font-size: 42px; color: var(--ev-green);"></i>
            @if ($campagne)
                <p class="mb-1 fw-semibold">La campagne « {{ $campagne->libelle }} » est ouverte, mais vous n'avez pas encore de fiche.</p>
                <p class="ev-note mb-0">Les fiches sont créées pour les collaborateurs en CDI ou CDD. Si vous êtes concerné, contactez les RH.</p>
            @else
                <p class="mb-1 fw-semibold">Aucune campagne d'objectifs n'est ouverte pour le moment.</p>
                <p class="ev-note mb-0">Vous recevrez une notification à l'ouverture de la prochaine campagne.</p>
            @endif
        </div>
    </div>
</div>
@endsection
