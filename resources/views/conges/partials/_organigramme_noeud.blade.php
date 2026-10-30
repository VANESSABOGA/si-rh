@php
    $agent       = $noeud['agent'];
    $niveau      = $noeud['niveau'];
    $enfants     = $noeud['subordonnes'] ?? [];
    $aEnfants    = count($enfants) > 0;

    // Contexte organisationnel (fourni par le contrôleur)
    $roleLabel   = $noeud['role_label']   ?? 'Agent';
    $roleIcon    = $noeud['role_icon']    ?? 'bx-user';
    $roleClass   = $noeud['role_class']   ?? 'og-role-agent';
    $departement = $noeud['departement']  ?? null;
    $service     = $noeud['service']      ?? null;

    // Photo
    $photoPath = 'assets/images/agents/IMG_' . ($agent->matricule ?? '') . '.JPG';
    $photo     = $agent->matricule && file_exists(public_path($photoPath));
    $ini       = strtoupper(substr($agent->nom ?? '', 0, 1) . substr($agent->prenom ?? '', 0, 1));
    $enConge   = $agent->en_conge_actuel ?? false;

    $niveauLabel = 'N+' . $niveau;
    $borderClass = 'og-level-' . min($niveau, 10);
@endphp

<div class="og-tree-node {{ $borderClass }}">

    <div class="og-node-card">
        <div class="og-avatar-wrap">
            @if ($photo)
                <img src="{{ asset($photoPath) }}" alt="" class="og-avatar">
            @else
                <div class="og-avatar og-avatar-init">{{ $ini ?: '?' }}</div>
            @endif
            <span class="og-status-dot {{ $enConge ? 'conge' : 'present' }}"></span>
        </div>

        <div class="og-info">
            {{-- Ligne 1 : Nom + niveau + rôle --}}
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <p class="og-name">{{ $agent->nom }} {{ $agent->prenom }}</p>
                <span class="og-badge og-badge-niveau">{{ $niveauLabel }}</span>
                <span class="og-role-badge {{ $roleClass }}">
                    <i class="bx {{ $roleIcon }}"></i>
                    {{ $roleLabel }}
                </span>
            </div>

            {{-- Ligne 2 : Poste --}}
            <p class="og-poste">
                {{ $agent->affectationActuelle?->poste?->libelle ?? 'Agent' }}
            </p>

            {{-- Ligne 3 : Contexte organisationnel --}}
            @if ($departement || $service)
                <div class="og-context">
                    @if ($departement)
                        <span class="og-context-chip og-chip-dept">
                            <i class="bx bx-building-house"></i>
                            {{ $departement }}
                        </span>
                    @endif

                    @if ($service)
                        <span class="og-context-chip og-chip-service">
                            <i class="bx bx-buildings"></i>
                            {{ $service }}
                        </span>
                    @endif
                </div>
            @endif
        </div>

        @if ($aEnfants)
            <span class="og-badge og-badge-count">
                <i class="bx bx-user"></i> {{ count($enfants) }}
            </span>
        @endif

        <div class="og-actions">
            <a href="{{ route('agents.fiche', $agent) }}" class="og-action">
                <i class="bx bx-user"></i> <span>Fiche</span>
            </a>
            <a href="{{ route('conges.validation-n1.index', ['agent' => $agent->id]) }}"
               class="og-action primary">
                <i class="bx bx-calendar"></i> <span>Congés</span>
            </a>
        </div>
    </div>

    @if ($aEnfants)
        <div class="og-children">
            @foreach ($enfants as $enfantNoeud)
                @include('conges.partials._organigramme_noeud', ['noeud' => $enfantNoeud])
            @endforeach
        </div>
    @endif
</div>
