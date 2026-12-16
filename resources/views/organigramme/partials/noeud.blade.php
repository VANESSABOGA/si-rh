{{-- Nœud récursif de l'organigramme : $noeud = ['agent' => Agent, 'enfants' => [...]], $niveau = profondeur --}}
@php
    $agent = $noeud['agent'];
    $enfants = $noeud['enfants'];
    $aDesEnfants = count($enfants) > 0;

    // Photo / Initiales
    $photoPath = 'assets/images/agents/IMG_' . ($agent->matricule ?? '') . '.JPG';
    $aUnePhoto = file_exists(public_path($photoPath));

    $initialeNom    = strtoupper(substr($agent->nom ?? '', 0, 1));
    $initialePrenom = strtoupper(substr($agent->prenom ?? '', 0, 1));
    $initiales      = $initialeNom . $initialePrenom;

    // Est-ce moi ?
    $estMoi = Auth::check() && Auth::user()->agent?->id === $agent->id;
@endphp

<div class="og-branch" style="padding-left: {{ $niveau > 0 ? '2rem' : '0' }}; border-left: {{ $niveau > 0 ? '2px dashed rgba(249,178,51,.4)' : 'none' }};">

    <div class="og-node {{ $estMoi ? 'is-me' : '' }}">
        <div class="og-avatar-wrap">
            @if ($aUnePhoto)
                <img src="{{ asset($photoPath) }}" alt="" class="og-avatar">
            @else
                <div class="og-avatar og-avatar-init">{{ $initiales ?: '?' }}</div>
            @endif
            <span class="og-status-dot present"></span>
        </div>

        <div class="og-info">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <p class="og-name">
                    {{ $agent->nom }} {{ $agent->prenom }}
                    @if ($estMoi)
                        <span class="og-badge og-badge-n1" style="background:rgba(13,110,253,.15); color:#0d6efd; border-color:rgba(13,110,253,.4);">
                            Moi
                        </span>
                    @endif
                </p>
                @if ($aDesEnfants)
                    <span class="og-badge og-badge-n1">
                        <i class="bx bx-shield-quarter"></i> N+1
                    </span>
                @endif
            </div>
            <p class="og-poste">
                {{ $agent->affectationActuelle?->poste?->libelle ?? 'Agent' }}
                @if ($agent->affectationActuelle?->service)
                    • {{ $agent->affectationActuelle->service->libelle }}
                @endif
            </p>
        </div>

        @if ($aDesEnfants)
            <span class="og-badge og-badge-count">
                <i class="bx bx-user"></i> {{ count($enfants) }}
            </span>
        @endif

        <div class="og-actions">
            <a href="{{ route('agents.fiche', $agent) }}" class="og-action">
                <i class="bx bx-user"></i> <span>Fiche</span>
            </a>
        </div>
    </div>

    {{-- Enfants récursifs --}}
    @if ($aDesEnfants)
        @foreach ($enfants as $enfant)
            @include('organigramme.partials.noeud', [
                'noeud' => $enfant,
                'niveau' => $niveau + 1,
            ])
        @endforeach
    @endif

</div>
