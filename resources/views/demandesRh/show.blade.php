@extends('layouts.main')

@php
    $statut =
        $demande->statut instanceof \App\Enums\StatutDemandeRh ? $demande->statut->value : (string) $demande->statut;

    // SLA (calculé par le contrôleur)
    $slaStatut = $demande->sla_statut ?? null;
    $joursRest = $demande->jours_restants ?? null;
    $deadline = $demande->deadline ?? null;
    $slaDelai = $demande->sla ?? null;

    $slaConfig = [
        'en_retard' => [
            'bg' => '#FEE2E2',
            'color' => '#991B1B',
            'icon' => 'ri-alarm-warning-fill',
            'label' => 'Délai dépassé',
        ],
        'aujourd_hui' => [
            'bg' => '#FEF3C7',
            'color' => '#92400E',
            'icon' => 'ri-timer-flash-line',
            'label' => "Échéance aujourd'hui",
        ],
        'dans_les_delais' => [
            'bg' => '#D1FAE5',
            'color' => '#065F46',
            'icon' => 'ri-checkbox-circle-fill',
            'label' => 'Dans les délais',
        ],
    ];
    $slaInfo = $slaStatut ? $slaConfig[$slaStatut] ?? null : null;

    // Étapes du parcours (vue client)
    $etapes = [
        'soumise' => [
            'label' => 'Envoyée',
            'icon' => 'ri-send-plane-line',
            'description' => 'Votre demande a bien été transmise au service RH.',
        ],
        'a_traiter' => [
            'label' => 'Prise en charge',
            'icon' => 'ri-user-received-line',
            'description' => 'Un gestionnaire RH a pris votre dossier en main.',
        ],
        'en_cours' => [
            'label' => 'En traitement',
            'icon' => 'ri-loader-4-line',
            'description' => 'Votre demande est actuellement en cours de traitement.',
        ],
        'infos_demandees' => [
            'label' => 'Complément attendu',
            'icon' => 'ri-question-line',
            'description' => 'Le service RH vous a demandé des informations supplémentaires.',
        ],
        'validee' => [
            'label' => 'Validée',
            'icon' => 'ri-checkbox-circle-line',
            'description' => 'Bonne nouvelle ! Votre demande a été approuvée.',
        ],
        'rejetee' => [
            'label' => 'Non validée',
            'icon' => 'ri-close-circle-line',
            'description' => 'Votre demande n\'a pas pu être acceptée.',
        ],
        'cloturee' => [
            'label' => 'Clôturée',
            'icon' => 'ri-archive-line',
            'description' => 'Le dossier est définitivement fermé.',
        ],
    ];

    // Parcours "positif" — on exclut rejetee/cloturee
    $ordreEtapes = ['soumise', 'a_traiter', 'en_cours', 'validee'];
    $indexActuel = array_search($statut, $ordreEtapes);
@endphp

<style>
    :root {
        --yako-green: #033f1f;
        --yako-green-dark: #012411;
        --yako-green-light: rgba(3, 63, 31, 0.05);
        --yako-gold: #F9B233;
        --yako-gold-hover: #e09d20;
        --yako-radius: 14px;
    }

    .page-content {
        background: #f8fafc;
    }

    /* ---- En-tête ---- */
    .yako-banner {
        background: linear-gradient(135deg, var(--yako-green) 0%, var(--yako-green-dark) 100%);
        border-radius: var(--yako-radius);
        padding: 2rem;
        color: #fff;
        box-shadow: 0 8px 25px rgba(3, 63, 31, .15);
        position: relative;
        overflow: hidden;
    }

    .yako-banner::after {
        content: '';
        position: absolute;
        right: -50px;
        top: -50px;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(249, 178, 51, .18) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .yako-btn-back {
        color: var(--yako-gold);
        font-weight: 500;
        transition: all .2s ease;
    }

    .yako-btn-back:hover {
        color: #fff;
        transform: translateX(-3px);
    }

    /* ---- Cartes ---- */
    .yako-card {
        border: 1px solid #e2e8f0;
        border-radius: var(--yako-radius);
        box-shadow: 0 4px 12px rgba(0, 0, 0, .03);
        background: #fff;
        overflow: hidden;
    }

    .yako-card-header {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
    }

    .yako-card-title {
        color: var(--yako-green);
        font-weight: 700;
        margin: 0;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .yako-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: var(--yako-green-light);
        color: var(--yako-green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    /* ---- Hero statut ---- */
    .statut-hero {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.8rem;
        margin: 0 auto 1rem;
    }

    .statut-hero.soumise {
        background: #EEF2FF;
        color: #4338CA;
    }

    .statut-hero.a_traiter {
        background: #DBEAFE;
        color: #1D4ED8;
    }

    .statut-hero.en_cours {
        background: #FEF3C7;
        color: #D97706;
    }

    .statut-hero.infos_demandees {
        background: #F3E8FF;
        color: #7E22CE;
    }

    .statut-hero.validee {
        background: #D1FAE5;
        color: #059669;
    }

    .statut-hero.rejetee {
        background: #FEE2E2;
        color: #DC2626;
    }

    .statut-hero.cloturee {
        background: #E2E8F0;
        color: #475569;
    }

    /* ---- Parcours timeline ---- */
    .parcours-timeline {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin: 1.5rem 0 0.5rem;
    }

    .parcours-timeline::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 8%;
        right: 8%;
        height: 3px;
        background: #e2e8f0;
        z-index: 0;
    }

    .parcours-step {
        position: relative;
        z-index: 1;
        text-align: center;
        flex: 1;
    }

    .parcours-dot {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-size: 1.1rem;
        border: 3px solid #fff;
        box-shadow: 0 0 0 2px #e2e8f0;
        transition: all .3s ease;
    }

    .parcours-step.done .parcours-dot {
        background: var(--yako-green);
        color: #fff;
        box-shadow: 0 0 0 2px var(--yako-green);
    }

    .parcours-step.current .parcours-dot {
        background: var(--yako-gold);
        color: var(--yako-green);
        box-shadow: 0 0 0 4px rgba(249, 178, 51, .3);
        animation: pulseGold 1.5s ease-in-out infinite;
    }

    @keyframes pulseGold {

        0%,
        100% {
            box-shadow: 0 0 0 4px rgba(249, 178, 51, .3);
        }

        50% {
            box-shadow: 0 0 0 8px rgba(249, 178, 51, .15);
        }
    }

    .parcours-label {
        font-size: .72rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: .3px;
        line-height: 1.2;
    }

    .parcours-step.done .parcours-label {
        color: var(--yako-green);
    }

    .parcours-step.current .parcours-label {
        color: var(--yako-gold-hover);
    }

    /* ---- SLA ---- */
    .sla-banner-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    /* ---- Infos ---- */
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: .65rem 0;
        border-bottom: 1px dashed #e2e8f0;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-row .label {
        color: #64748b;
        font-size: .85rem;
    }

    .info-row .value {
        color: #1e293b;
        font-weight: 600;
        font-size: .9rem;
        text-align: right;
    }

    /* ---- Empty state ---- */
    .empty-block {
        text-align: center;
        padding: 2.5rem 1rem;
    }

    .empty-block i {
        font-size: 3rem;
        color: #cbd5e1;
    }
</style>
@section('content')
    <div class="page-content py-3">
        <div class="container-fluid">

            {{-- ============================================================
            BANNER
        ============================================================ --}}
            <div class="yako-banner mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 position-relative">

                    <div>
                        <a href="{{ route('mes-demandes-rh.index') }}"
                            class="yako-btn-back text-decoration-none small d-inline-flex align-items-center mb-2">
                            {{-- <i class="ri-arrow-left-line me-1"></i> --}}
                            Mes demandes
                        </a>

                        <h2 class="fw-bold mb-1 text-white">{{ $demande->reference }}</h2>

                        <p class="mb-0 text-white-50 small">
                            <i class="ri-file-list-3-line me-1"></i>
                            {{ $demande->typeDemande?->libelle ?? 'Demande RH' }}
                            <span class="mx-2">•</span>
                            Créée le {{ $demande->created_at?->format('d/m/Y à H:i') }}
                        </p>
                    </div>

                    <div>
                        @include('partials.status', ['statut' => $statut])
                    </div>
                </div>
            </div>

            {{-- ============================================================
            ALERTES
        ============================================================ --}}
            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                    <i class="ri-checkbox-circle-fill text-success fs-5 me-2"></i>
                    <div><strong>Succès :</strong> {{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                    <i class="ri-error-warning-fill text-danger fs-5 me-2"></i>
                    <div><strong>Erreur :</strong> {{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- ============================================================
            MESSAGE D'ACTION REQUISE (le plus important pour le client)
        ============================================================ --}}
            @if ($statut === 'infos_demandees')
                <div class="alert border-0 shadow-sm rounded-3 mb-4"
                    style="background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);">
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 48px; height: 48px; border-radius: 12px; background: rgba(146, 64, 14, .15); color: #92400E; font-size: 1.4rem;">
                            <i class="ri-alert-line"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="fw-bold mb-1" style="color: #92400E;">
                                Action requise de votre part
                            </h5>
                            <p class="mb-2 small" style="color: #92400E;">
                                Le service RH a besoin d'informations complémentaires pour traiter votre demande.
                            </p>

                            @if (!empty($demande->commentaire_rh))
                                <div class="p-3 bg-white rounded-3 mb-2 small">
                                    <strong class="text-dark d-block mb-1">Message du service RH :</strong>
                                    <div class="text-secondary">
                                        {!! nl2br(e($demande->commentaire_rh)) !!}
                                    </div>
                                </div>
                            @endif

                            <a href="{{ route('mes-demandes-rh.index') }}" class="btn btn-warning fw-semibold">
                                <i class="ri-reply-line me-1"></i>
                                Répondre au service RH
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ============================================================
            SLA
        ============================================================ --}}
            @if ($slaInfo && $deadline)
                <div class="card border-0 shadow-sm mb-4" style="background: {{ $slaInfo['bg'] }};">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="sla-banner-icon" style="background: {{ $slaInfo['color'] }}; color: #fff;">
                            <i class="{{ $slaInfo['icon'] }}"></i>
                        </div>

                        <div class="flex-grow-1">
                            <div class="fw-bold" style="color: {{ $slaInfo['color'] }};">
                                {{ $slaInfo['label'] }}
                            </div>
                            <div class="small" style="color: {{ $slaInfo['color'] }}; opacity: .85;">
                                Échéance prévue : <strong>{{ \Carbon\Carbon::parse($deadline)->format('d/m/Y') }}</strong>
                                <span class="mx-1">•</span>
                                Délai : <strong>{{ $slaDelai }} jour(s)</strong>
                                @if (!is_null($joursRest))
                                    <span class="mx-1">•</span>
                                    @if ($joursRest > 0)
                                        <strong>{{ $joursRest }} jour(s) restant(s)</strong>
                                    @elseif ($joursRest === 0)
                                        <strong>Dernier jour</strong>
                                    @else
                                        <strong>{{ abs($joursRest) }} jour(s) de retard</strong>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="row g-4">

                {{-- ========================================================
                COLONNE PRINCIPALE
            ========================================================= --}}
                <div class="col-xl-8">

                    {{-- ============================================
                    PARCOURS DE LA DEMANDE
                ============================================ --}}
                    @if (!in_array($statut, ['rejetee', 'cloturee']))
                        <div class="yako-card mb-4">
                            <div class="yako-card-header">
                                <h5 class="yako-card-title">
                                    <span class="yako-icon-box">
                                        <i class="ri-route-line"></i>
                                    </span>
                                    Où en est ma demande ?
                                </h5>
                            </div>

                            <div class="card-body p-4">
                                <div class="parcours-timeline">
                                    @foreach ($ordreEtapes as $index => $etape)
                                        @php
                                            $stepInfo = $etapes[$etape] ?? null;
                                            $stepIndex = array_search($etape, $ordreEtapes);
                                            $isDone = $indexActuel !== false && $stepIndex < $indexActuel;
                                            $isCurrent = $stepIndex === $indexActuel;
                                            $class = $isDone ? 'done' : ($isCurrent ? 'current' : '');
                                        @endphp

                                        <div class="parcours-step {{ $class }}">
                                            <div class="parcours-dot">
                                                <i class="{{ $stepInfo['icon'] ?? 'ri-circle-line' }}"></i>
                                            </div>
                                            <div class="parcours-label">
                                                {{ $stepInfo['label'] ?? $etape }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- ============================================
                    INFORMATIONS
                ============================================ --}}
                    <div class="yako-card mb-4">
                        <div class="yako-card-header"
                            style="background: var(--yako-green-light); border-bottom: 1px solid #e2e8f0;">
                            <h5 class="yako-card-title">
                                {{-- <span class="yako-icon-box">
                                <i class="ri-file-text-line"></i>
                            </span> --}}
                                Détails de ma demande
                            </h5>
                        </div>

                        <div class="card-body p-4">
                            <div class="row g-4">

                                <div class="col-md-6">
                                    <div class="text-muted small mb-1">Référence</div>
                                    <div class="fw-semibold text-dark">{{ $demande->reference }}</div>
                                </div>

                                <div class="col-md-6">
                                    <div class="text-muted small mb-1">Type de demande</div>
                                    <div class="fw-semibold text-dark">
                                        {{ $demande->typeDemande?->libelle ?? '-' }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="text-muted small mb-1">Date d'envoi</div>
                                    <div class="fw-semibold text-dark">
                                        {{ $demande->date_demande?->format('d/m/Y à H:i') ?? $demande->created_at?->format('d/m/Y à H:i') }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="text-muted small mb-1">Dernière mise à jour</div>
                                    <div class="fw-semibold text-dark">
                                        {{ $demande->updated_at?->format('d/m/Y à H:i') }}
                                    </div>
                                </div>

                                <div class="col-12">
                                    <hr class="my-2">
                                </div>

                                <div class="col-12">
                                    <div class="text-muted small mb-1">Objet</div>
                                    <div class="fw-semibold text-dark">{{ $demande->objet }}</div>
                                </div>

                                <div class="col-12">
                                    <div class="text-muted small mb-2">Description / Motif</div>
                                    <div class="bg-light rounded-3 p-3 text-secondary">
                                        {!! nl2br(e($demande->description)) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================================
                    SUIVI / TIMELINE
                ============================================ --}}
                    <div class="yako-card mb-4">
                        <div class="yako-card-header"
                            style="background: var(--yako-green-light); border-bottom: 1px solid #e2e8f0;">
                            <h5 class="yako-card-title">
                                {{-- <span class="yako-icon-box">
                                <i class="ri-history-line"></i>
                            </span> --}}
                                Historique de ma demande
                            </h5>
                        </div>

                        <div class="card-body p-4">
                            @if (($demande->historiques ?? collect())->count())
                                @include('partials.timeline', [
                                    'historiques' => $demande->historiques,
                                ])
                            @else
                                <div class="empty-block">
                                    <i class="ri-time-line d-block mb-2"></i>
                                    <p class="text-muted mb-0 small">
                                        Aucun évènement enregistré pour le moment.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>


                </div>

                {{-- ========================================================
                COLONNE DROITE
            ========================================================= --}}
                <div class="col-xl-4">

                    {{-- ÉTAT DE MA DEMANDE --}}
                    @php
                        // Configuration des couleurs par statut
                        $statutStyles = [
                            'soumise' => [
                                'bg' => '#EEF2FF',
                                'border' => '#4338CA',
                                'text' => '#4338CA',
                                'icon_bg' => '#C7D2FE',
                            ],
                            'a_traiter' => [
                                'bg' => '#DBEAFE',
                                'border' => '#1D4ED8',
                                'text' => '#1D4ED8',
                                'icon_bg' => '#BFDBFE',
                            ],
                            'en_cours' => [
                                'bg' => '#FEF3C7',
                                'border' => '#D97706',
                                'text' => '#92400E',
                                'icon_bg' => '#FDE68A',
                            ],
                            'infos_demandees' => [
                                'bg' => '#F3E8FF',
                                'border' => '#7E22CE',
                                'text' => '#6B21A8',
                                'icon_bg' => '#E9D5FF',
                            ],
                            'validee' => [
                                'bg' => '#D1FAE5',
                                'border' => '#059669',
                                'text' => '#065F46',
                                'icon_bg' => '#A7F3D0',
                            ],
                            'rejetee' => [
                                'bg' => '#FEE2E2',
                                'border' => '#DC2626',
                                'text' => '#991B1B',
                                'icon_bg' => '#FECACA',
                            ],
                            'cloturee' => [
                                'bg' => '#E2E8F0',
                                'border' => '#475569',
                                'text' => '#334155',
                                'icon_bg' => '#CBD5E1',
                            ],
                        ];

                        $style = $statutStyles[$statut] ?? $statutStyles['soumise'];
                    @endphp

                    <div class="yako-card mb-4 border-0 shadow-sm"
                        style="background: {{ $style['bg'] }};  !important;">

                        <div class="card-body p-4 text-center">

                            {{-- Icône principale --}}
                            {{-- <div class="d-flex align-items-center justify-content-center mx-auto mb-3"
                                style="width: 80px; height: 80px; border-radius: 50%; background: {{ $style['icon_bg'] }}; color: {{ $style['text'] }}; font-size: 2.4rem;">
                                <i class="{{ $etapes[$statut]['icon'] ?? 'ri-file-list-3-line' }}"></i>
                            </div> --}}

                            {{-- Titre --}}
                            <h5 class="fw-bold mb-2" style="color: {{ $style['text'] }};">
                                {{ $etapes[$statut]['label'] ?? 'État actuel' }}
                            </h5>

                            {{-- Description --}}
                            <p class="small mb-3" style="color: {{ $style['text'] }}; opacity: .8;">
                                {{ $etapes[$statut]['description'] ?? 'Aucune information disponible.' }}
                            </p>

                            {{-- Badge statut --}}
                            <div class="mb-3">
                                @include('partials.status', ['statut' => $statut])
                            </div>

                            {{-- Dernière mise à jour --}}
                            <div class="small" style="color: {{ $style['text'] }}; opacity: .7;">
                                <i class="ri-time-line me-1"></i>
                                Dernière mise à jour :
                                <strong class="d-block">
                                    {{ $demande->updated_at?->format('d/m/Y à H:i') }}
                                </strong>
                            </div>

                        </div>
                    </div>

                    {{-- SUIVI RH --}}
                    <div class="yako-card mb-4">
                        <div class="yako-card-header"
                            style="background: var(--yako-green-light); border-bottom: 1px solid #e2e8f0;">
                            <h5 class="yako-card-title">
                                {{-- <span class="yako-icon-box">
                                <i class="ri-information-line"></i>
                            </span> --}}
                                Suivi du dossier
                            </h5>
                        </div>

                        <div class="card-body px-4 py-3">

                            <div class="info-row">
                                <span class="label">Service RH référent</span>
                                <span class="value">{{ $demande->typeDemande?->service?->libelle ?? '-' }}</span>
                            </div>

                            <div class="info-row">
                                <span class="label">Gestionnaire</span>
                                <span class="value">
                                    @if ($demande->traitePar)
                                        {{ $demande->traitePar->nom ?? '' }} {{ $demande->traitePar->prenom ?? '' }}
                                    @else
                                        <span class="text-muted fw-normal">En attente d'affectation</span>
                                    @endif
                                </span>
                            </div>

                            @if ($demande->date_prise_en_charge)
                                <div class="info-row">
                                    <span class="label">Prise en charge</span>
                                    <span class="value">
                                        {{ $demande->date_prise_en_charge->format('d/m/Y à H:i') }}
                                    </span>
                                </div>
                            @endif

                            @if ($demande->date_traitement)
                                <div class="info-row">
                                    <span class="label">Début du traitement</span>
                                    <span class="value">
                                        {{ $demande->date_traitement->format('d/m/Y à H:i') }}
                                    </span>
                                </div>
                            @endif

                            @if ($deadline)
                                <div class="info-row">
                                    <span class="label">Échéance prévue</span>
                                    <span class="value">
                                        {{ \Carbon\Carbon::parse($deadline)->format('d/m/Y') }}
                                    </span>
                                </div>
                            @endif

                            @if ($demande->date_cloture)
                                <div class="info-row">
                                    <span class="label">Clôture</span>
                                    <span class="value">
                                        {{ $demande->date_cloture->format('d/m/Y à H:i') }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>


                    {{-- ============================================
                    PIÈCES JOINTES
                ============================================ --}}
                    <div class="yako-card">
                        <div class="yako-card-header"
                            style="background: var(--yako-green-light); border-bottom: 1px solid #e2e8f0;">
                            <h5 class="yako-card-title">
                                <span class="yako-icon-box">
                                <i class="ri-attachment-line"></i>
                            </span>
                                Mes documents
                            </h5>
                        </div>

                        <div class="card-body p-4">
                            @if (($demande->piecesJointes ?? collect())->count())
                                @include('partials.pieces-jointes', [
                                    'piecesJointes' => $demande->piecesJointes,
                                ])
                            @else
                                <div class="empty-block">
                                    <i class="ri-file-forbid-line d-block mb-2"></i>
                                    <p class="text-muted mb-0 small">
                                        Aucun document joint à cette demande.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- CONTACT RH --}}
                    {{-- <div class="yako-card">
                    <div class="card-body p-4">
                        <div class="d-flex gap-3">
                            <div class="yako-icon-box flex-shrink-0">
                                <i class="ri-customer-service-2-line"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: var(--yako-green);">
                                    Besoin d'aide ?
                                </h6>
                                <p class="text-muted small mb-2">
                                    Pour toute question concernant cette demande, contactez le service des Ressources Humaines.
                                </p>
                                <a href="mailto:rh@yakoafricassur.com"
                                   class="small fw-semibold text-decoration-none"
                                   style="color: var(--yako-green);">
                                    <i class="ri-mail-line me-1"></i> rh@yakoafricassur.com
                                </a>
                            </div>
                        </div>
                    </div> --}}
                </div>

                </div>
            </div>
        </div>
    </div>

@endsection
