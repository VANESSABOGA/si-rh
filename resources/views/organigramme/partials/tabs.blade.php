{{-- resources/views/organigramme/partials/tabs.blade.php --}}

@php
    $moi = auth()->user()?->agent;

    // On affiche les onglets seulement si l'agent a un contexte
    $aUnService   = $moi?->affectationActuelle?->service_id;
    $aUneDirection = $moi?->affectationActuelle?->direction_id;
    $aUnSuperieur  = $moi?->affectationActuelle?->superieur_id;
@endphp

@if ($moi)
    <div class="og-perimetre-tabs">
        <a href="{{ route('organigramme.moi') }}"
           class="og-perimetre-tab {{ request()->routeIs('organigramme.moi') ? 'active' : '' }}">
            <i class="bx bx-user-circle"></i> Mon entourage
        </a>

        @if ($aUnService)
            <a href="{{ route('organigramme.service') }}"
               class="og-perimetre-tab {{ request()->routeIs('organigramme.service') ? 'active' : '' }}">
                <i class="bx bx-sitemap"></i> Mon service
            </a>
        @endif

        @if ($aUneDirection)
            <a href="{{ route('organigramme.direction') }}"
               class="og-perimetre-tab {{ request()->routeIs('organigramme.direction') ? 'active' : '' }}">
                <i class="bx bx-buildings"></i> Ma direction
            </a>
        @endif

        {{-- Lien "Mon équipe" (managers) : à afficher seulement si l'utilisateur a des subordonnés --}}
        @if (auth()->user()->can('voir-mon-equipe-organigramme') ?? false)
            <a href="{{ route('conges.mon-equipe.organigramme') }}"
               class="og-perimetre-tab">
                <i class="bx bx-group"></i> Mon équipe (manager)
            </a>
        @endif
    </div>
@endif
