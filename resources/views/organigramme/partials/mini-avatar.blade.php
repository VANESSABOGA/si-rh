{{-- resources/views/organigramme/partials/mini-avatar.blade.php --}}
 {{-- {{dd($agent)}} --}}
@php
    $agent   = $agent ?? null;
    $size    = $size ?? 'md';        // 'sm' (38px) | 'md' (46px) | 'lg' (56px)
    $showDot = $showDot ?? false;


    // point de statut

    // Classe taille
    $sizeClass = match ($size) {
        'sm' => 'og-avatar-sm',
        'lg' => 'og-avatar-lg',
        default => '',
    };

    // Photo / Initiales
    $photoPath = $agent
        ? 'assets/images/agents/IMG_' . ($agent->matricule ?? '') . '.JPG'
        : null;

    $aUnePhoto = $agent && $photoPath && file_exists(public_path($photoPath));

    $initialeNom    = strtoupper(substr($agent->nom ?? '', 0, 1));
    $initialePrenom = strtoupper(substr($agent->prenom ?? '', 0, 1));
    $initiales      = $initialeNom . $initialePrenom;

    // Statut (optionnel)
    $enConge = $agent->en_conge_actuel ?? false;
@endphp

@if ($agent)
    <div class="og-avatar-wrap">
        @if ($aUnePhoto)
            <img src="{{ asset($photoPath) }}"
                 alt="{{ $agent->nom }} {{ $agent->prenom }}"
                 class="og-avatar {{ $sizeClass }}">
        @else
            <div class="og-avatar og-avatar-init {{ $sizeClass }}">
                {{ $initiales ?: '?' }}
            </div>
        @endif

        @if ($showDot)
            <span class="og-status-dot {{ $enConge ? 'conge' : 'present' }}"></span>
        @endif
    </div>
@endif
