@extends('layouts.main')

@section('content')

<style>
    /* Réutilise les styles de ton organigramme existant */
    /* ... copie les styles de ton organigramme.blade.php ... */

    /* Ajout : onglets de périmètre */
    .og-perimetre-tabs {
        display: flex;
        gap: .4rem;
        background: #fff;
        border: 1px solid var(--rh-border);
        border-radius: 10px;
        padding: .4rem;
        margin-bottom: 1rem;
        overflow-x: auto;
    }
    .og-perimetre-tab {
        flex: 1;
        min-width: 140px;
        text-align: center;
        padding: .6rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        color: var(--rh-muted);
        font-size: .82rem;
        font-weight: 600;
        transition: all .2s ease;
        white-space: nowrap;
    }
    .og-perimetre-tab:hover {
        background: var(--rh-primary-light);
        color: var(--rh-primary);
    }
    .og-perimetre-tab.active {
        background: var(--rh-primary);
        color: #fff;
    }
    .og-perimetre-tab i {
        margin-right: .35rem;
    }
</style>

<div class="page-content">

    {{-- BREADCRUMB --}}
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3" style="color:var(--rh-primary); font-weight:700;">ORGANIGRAMME</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}" style="color:var(--rh-primary);">
                            <i class="bx bx-home-alt"></i>
                        </a>
                    </li>
                    <li class="breadcrumb-item active">{{ $titre }}</li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- ONGLETS DE PÉRIMÈTRE --}}
    <div class="og-perimetre-tabs">
        <a href="{{ route('organigramme.moi') }}"
           class="og-perimetre-tab {{ request()->routeIs('organigramme.moi') ? 'active' : '' }}">
            <i class="bx bx-user-circle"></i> Mon équipe
        </a>
        <a href="{{ route('organigramme.service') }}"
           class="og-perimetre-tab {{ request()->routeIs('organigramme.service') ? 'active' : '' }}">
            <i class="bx bx-sitemap"></i> Mon service
        </a>
        <a href="{{ route('organigramme.direction') }}"
           class="og-perimetre-tab {{ request()->routeIs('organigramme.direction') ? 'active' : '' }}">
            <i class="bx bx-buildings"></i> Ma direction
        </a>
    </div>

    {{-- HERO --}}
    <div class="og-hero mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
            <div>
                <h1 class="d-flex align-items-center gap-2">
                    <i class="bx bx-sitemap" style="color: var(--rh-gold);"></i>
                    {{ $titre }}
                </h1>
                <p>
                    @if ($sousTitre)
                        <strong>{{ $sousTitre }}</strong> —
                    @endif
                    {{ $agents->count() }} agent(s)
                </p>
            </div>
            <div>
                <button type="button" class="og-btn gold" onclick="window.print()">
                    <i class="bx bx-printer"></i> Imprimer
                </button>
            </div>
        </div>
    </div>

    {{-- ARBRE --}}
    @if (empty($arbre) || $agents->isEmpty())
        <div class="og-tree">
            <div class="og-empty">
                <i class="bx bx-sitemap"></i>
                <h5>Aucun agent à afficher</h5>
                <p>Aucun agent dans ce périmètre.</p>
            </div>
        </div>
    @else
        <div class="og-tree">
            @foreach ($arbre as $racine)
                @include('organigramme.partials.noeud', [
                    'noeud' => $racine,
                    'niveau' => 0,
                ])
            @endforeach
        </div>
    @endif

</div>

@endsection
