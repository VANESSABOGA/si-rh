@extends('layouts.main')

@section('content')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Documents RH</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Code de Déontologie</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container-fluid px-3 py-2 mx-auto" style="max-width: 900px;">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h4 class="mb-0">Code de Déontologie</h4>
                    @if ($signature)
                        <span class="badge bg-success">
                            Signé le {{ $signature->created_at->format('d/m/Y') }}
                        </span>
                    @else
                        <span class="badge bg-warning text-dark">Non signé</span>
                    @endif
                </div>

                {{-- TODO RH : contenu officiel du Code de Déontologie --}}
                <p>En qualité de collaborateur de Yako Africa Assurances Vie, je m'engage à :</p>
                <ul>
                    <li>Respecter la confidentialité des informations clients et de l'entreprise ;</li>
                    <li>Agir avec intégrité, loyauté et professionnalisme dans l'exercice de mes fonctions ;</li>
                    <li>Éviter tout conflit d'intérêts et signaler toute situation ambiguë à ma hiérarchie ;</li>
                    <li>Respecter le règlement intérieur, le dress code et les procédures internes ;</li>
                    <li>Me conformer à la réglementation applicable au secteur des assurances en Côte d'Ivoire.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
