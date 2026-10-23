@php
    // Statut
    $enCongeActuel = $membre->en_conge_actuel ?? false;

    // Anniversaire
    $dateNaissance = $membre->date_naissance
        ? \Carbon\Carbon::parse($membre->date_naissance)
        : null;

    $annivAujourdhui = $dateNaissance
        && $dateNaissance->day === now()->day
        && $dateNaissance->month === now()->month;

    $annivCeMois = $dateNaissance
        && $dateNaissance->month === now()->month;

    // Card class
    if ($membre->est_n1_direct ?? false) {
        $cardClass = 'is-n1';
    } elseif ($annivAujourdhui) {
        $cardClass = 'is-anniv';
    } elseif ($enCongeActuel) {
        $cardClass = 'is-absent';
    } else {
        $cardClass = 'is-present';
    }

    $dotClass = $enCongeActuel ? 'conge' : 'present';

    // Photo / Initiales
    $photoPath = 'assets/images/agents/IMG_' . ($membre->matricule ?? '') . '.JPG';
    $aUnePhoto = file_exists(public_path($photoPath));

    $initialeNom    = strtoupper(substr($membre->nom ?? '', 0, 1));
    $initialePrenom = strtoupper(substr($membre->prenom ?? '', 0, 1));
    $initiales      = $initialeNom . $initialePrenom;

    // Couleur variée par agent
    $couleurs = [
        'linear-gradient(135deg, #033f1f 0%, #012411 100%)',
        'linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%)',
        'linear-gradient(135deg, #6f42c1 0%, #59359a 100%)',
        'linear-gradient(135deg, #dc3545 0%, #b02a37 100%)',
        'linear-gradient(135deg, #fd7e14 0%, #d96704 100%)',
        'linear-gradient(135deg, #20c997 0%, #1aa179 100%)',
    ];
    $couleurAvatar = $couleurs[crc32(($membre->nom ?? '') . ($membre->prenom ?? '')) % count($couleurs)];
@endphp

<div class="ci-member-card {{ $cardClass }}">

    {{-- Header --}}
    <div class="ci-member-header">
        <div class="ci-avatar-wrapper">
            @if ($aUnePhoto)
                <img src="{{ asset($photoPath) }}"
                     alt="{{ $membre->nom }} {{ $membre->prenom }}"
                     class="ci-avatar">
            @else
                <div class="ci-avatar ci-avatar-initials" style="background: {{ $couleurAvatar }};">
                    {{ $initiales ?: '?' }}
                </div>
            @endif

            <span class="ci-status-dot {{ $dotClass }}"
                  title="{{ $enCongeActuel ? 'En congé' : 'Présent' }}"></span>

            @if ($annivAujourdhui)
                <span class="ci-badge-cake" title="Anniversaire aujourd'hui !">🎂</span>
            @endif
        </div>

        <div class="ci-member-info">
            <h6 class="ci-member-name">
                {{ $membre->nom }} {{ $membre->prenom }}
            </h6>
            <p class="ci-member-role">
                {{ $membre->affectationActuelle?->poste?->libelle ?? 'Agent' }}
            </p>

            {{-- Badge niveau --}}
            @if ($membre->est_n1_direct ?? false)
                <span class="ci-badge ci-badge-warn" style="font-size:.65rem; margin-top:.25rem;">
                    <i class="bx bx-shield-quarter"></i> N+1 direct
                </span>
            @elseif ($membre->affectationActuelle?->superviseur)
                <span class="ci-badge ci-badge-muted" style="font-size:.65rem; margin-top:.25rem;">
                    <i class="bx bx-user"></i>
                    Sous {{ $membre->affectationActuelle->superviseur->prenom }}
                    {{ $membre->affectationActuelle->superviseur->nom }}
                </span>
            @endif
        </div>
    </div>

    {{-- Détails --}}
    <div class="ci-member-details">
        <div class="row-item">
            <i class="bx bx-id-card"></i>
            <span class="font-monospace">{{ $membre->matricule ?? '—' }}</span>
        </div>

        <div class="row-item">
            <i class="bx bx-buildings"></i>
            <span>{{ $membre->affectationActuelle?->direction?->libelle ?? '—' }}</span>
        </div>

        @if ($enCongeActuel)
            <div class="row-item">
                <i class="bx bx-plane" style="color: var(--rh-info);"></i>
                <span style="color: var(--rh-info); font-weight: 600;">
                    En congé jusqu'au
                    {{ $congeEnCours[$membre->id]?->date_fin
                        ? \Carbon\Carbon::parse($congeEnCours[$membre->id]->date_fin)->format('d/m/Y')
                        : '—' }}
                </span>
            </div>
        @endif

        @if ($dateNaissance)
            <div class="row-item">
                <i class="bx bx-cake"
                   style="color: {{ $annivCeMois ? 'var(--rh-danger)' : 'var(--rh-gold)' }};"></i>
                <span>
                    {{ $dateNaissance->locale('fr')->translatedFormat('d F') }}
                    @if ($annivCeMois)
                        <span class="ci-badge ci-badge-ko ms-1" style="font-size:.65rem;">
                            {{ $annivAujourdhui ? 'Aujourd\'hui' : 'Ce mois' }}
                        </span>
                    @endif
                </span>
            </div>
        @endif
    </div>

    {{-- Actions --}}
    <div class="ci-member-actions">
        <a href="{{ route('agents.fiche', $membre) }}" class="ci-member-action">
            <i class="bx bx-user"></i> Fiche
        </a>

        <a href="{{ route('conges.validation-n1.index', ['agent' => $membre->id]) }}"
           class="ci-member-action primary">
            <i class="bx bx-calendar"></i> Congés
        </a>
    </div>
</div>
