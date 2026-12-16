@extends('layouts.main')

@section('content')

    @include('organigramme.partials.styles')

    <div class="page-content">

        {{-- ONGLETS --}}
        @include('organigramme.partials.tabs')

        {{-- HERO --}}
        <div class="og-hero mb-4">
            <h1><i class="bx bx-user-circle" style="color:var(--rh-gold);"></i> Mon entourage professionnel</h1>
            <p>Mon supérieur et mes collègues directs</p>
        </div>

        {{-- Mon supérieur --}}
        @if ($monSuperieur)
            <div class="og-tree mb-3">
                <div class="og-root-label">
                    <i class="bx bx-chevron-up"></i> Mon supérieur
                </div>
                <div class="og-node">
                    @include('organigramme.partials.mini-avatar', ['agent' => $monSuperieur])
                    <div class="og-info">
                        <p class="og-name">{{ $monSuperieur->nom }} {{ $monSuperieur->prenom }}</p>
                        <p class="og-poste">{{ $monSuperieur->affectationActuelle?->poste?->libelle ?? 'Agent' }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Moi --}}
        <div class="og-tree mb-3">
            <div class="og-root-label">
                <i class="bx bx-user"></i> Moi
            </div>
            <div class="og-node is-me">
                {{-- @include('organigramme.partials.mini-avatar', ['agent' => $moi]) --}}
                @include('organigramme.partials.mini-avatar', [
                    'agent' => $moi,
                    'size' => 'sm',
                ])
                <div class="og-info">
                    <p class="og-name">{{ $moi->nom }} {{ $moi->prenom }}</p>
                    <p class="og-poste">{{ $moi->affectationActuelle?->poste?->libelle ?? 'Agent' }}</p>
                </div>
            </div>
        </div>

        {{-- Mes collègues --}}
        @if ($mesCollegues->count() > 0)
            <div class="og-tree">
                <div class="og-root-label">
                    <i class="bx bx-group"></i>
                    Mes collègues ({{ $mesCollegues->count() }})
                </div>
                <div class="row g-2">
                    @foreach ($mesCollegues as $collegue)
                        <div class="col-md-6 col-lg-4">
                            <div class="og-leaf">
                                @include('organigramme.partials.mini-avatar', ['agent' => $collegue])
                                <div class="og-info">
                                    <p class="og-name">{{ $collegue->nom }} {{ $collegue->prenom }}</p>
                                    <p class="og-poste">{{ $collegue->affectationActuelle?->poste?->libelle ?? 'Agent' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

@endsection
