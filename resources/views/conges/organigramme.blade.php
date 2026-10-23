@extends('layouts.main')

@section('content')

    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-light: rgba(3, 63, 31, 0.06);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-gold-light: rgba(249, 178, 51, 0.12);
            --rh-danger: #dc3545;
            --rh-success: #198754;
            --rh-info: #0d6efd;
            --rh-warning: #f59e0b;
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
            --rh-radius: 14px;
        }

        /* HERO */
        .og-hero {
            border-radius: var(--rh-radius);
            padding: 1.5rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
        }

        .og-hero h1 {
            color: #fff;
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0 0 .35rem;
        }

        .og-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .82);
            font-size: .85rem;
        }

        /* TOOLBAR */
        .og-toolbar {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: 12px;
            padding: .75rem 1rem;
            margin-bottom: 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: .5rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }

        .og-toolbar h5 {
            margin: 0;
            color: var(--rh-primary);
            font-weight: 700;
            font-size: .95rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .og-toolbar h5 i {
            color: var(--rh-gold);
        }

        .og-toolbar .actions {
            display: flex;
            gap: .4rem;
            flex-wrap: wrap;
        }

        .og-btn {
            background: #fff;
            border: 1px solid var(--rh-border);
            color: var(--rh-primary);
            font-weight: 600;
            font-size: .82rem;
            padding: .5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            transition: all .15s ease;
            text-decoration: none;
        }

        .og-btn:hover {
            background: var(--rh-primary-light);
            border-color: var(--rh-primary);
            color: var(--rh-primary);
        }

        .og-btn.gold {
            background: var(--rh-gold);
            color: var(--rh-primary);
            border-color: var(--rh-gold);
        }

        .og-btn.gold:hover {
            background: var(--rh-gold-hover);
            color: var(--rh-primary);
        }

        /* ============================================================
           ARBRE INDENTÉ
        ============================================================ */
        .og-tree {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 1.5rem 1.25rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }

        .og-root-label {
            font-size: .78rem;
            font-weight: 700;
            color: var(--rh-muted);
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .og-root-label i {
            color: var(--rh-gold);
        }

        /* Racine (moi) */
        .og-root-card {
            background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            color: #fff;
            border-radius: 12px;
            padding: 1rem 1.15rem;
            display: flex;
            align-items: center;
            gap: .85rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 6px 20px rgba(3, 63, 31, .2);
            border-left: 4px solid var(--rh-gold);
        }

        .og-root-card .og-info {
            flex: 1;
            min-width: 0;
        }

        .og-root-card .og-name {
            font-weight: 800;
            color: #fff;
            font-size: 1rem;
            margin: 0;
            line-height: 1.2;
        }

        .og-root-card .og-poste {
            font-size: .78rem;
            color: rgba(255, 255, 255, .75);
            margin: .15rem 0 0;
        }

        /* Branche */
        .og-branch {
            position: relative;
            padding-left: 2rem;
            margin-bottom: 1.25rem;
            border-left: 2px dashed rgba(249, 178, 51, .4);
        }

        .og-branch:last-child {
            margin-bottom: 0;
        }

        /* Noeud principal du N+1 */
        .og-node {
            position: relative;
            background: linear-gradient(180deg, rgba(249, 178, 51, .05) 0%, #fff 60%);
            border: 1px solid var(--rh-border);
            border-left: 4px solid var(--rh-gold);
            border-radius: 12px;
            padding: .9rem 1.1rem;
            display: flex;
            align-items: center;
            gap: .85rem;
            margin-bottom: .75rem;
            transition: all .2s ease;
        }

        .og-node:hover {
            transform: translateX(3px);
            box-shadow: 0 6px 18px rgba(15, 23, 42, .08);
        }

        .og-node::before {
            content: '';
            position: absolute;
            left: -2rem;
            top: 50%;
            width: 2rem;
            height: 2px;
            background: rgba(249, 178, 51, .4);
        }

        /* Sous-branche : agents du N+1 */
        .og-subtree {
            position: relative;
            padding-left: 2rem;
            margin-bottom: .5rem;
            border-left: 2px dashed rgba(3, 63, 31, .15);
        }

        .og-subtree:last-child {
            margin-bottom: 0;
        }

        .og-leaf {
            position: relative;
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: 10px;
            padding: .7rem .9rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-bottom: .6rem;
            transition: all .2s ease;
        }

        .og-leaf:hover {
            border-color: rgba(3, 63, 31, .25);
            box-shadow: 0 4px 12px rgba(15, 23, 42, .06);
            transform: translateX(3px);
        }

        .og-leaf::before {
            content: '';
            position: absolute;
            left: -2rem;
            top: 50%;
            width: 2rem;
            height: 2px;
            background: rgba(3, 63, 31, .15);
        }

        /* Avatar générique */
        .og-avatar-wrap {
            position: relative;
            flex-shrink: 0;
            width: 46px;
            height: 46px;
        }

        .og-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--rh-gold);
            background: #f1f5f9;
        }

        .og-avatar-sm {
            width: 38px;
            height: 38px;
        }

        .og-avatar-init {
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            color: var(--rh-gold);
            font-weight: 800;
            font-size: .85rem;
            letter-spacing: .5px;
            text-transform: uppercase;
            user-select: none;
        }

        .og-status-dot {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        .og-status-dot.present {
            background: var(--rh-success);
        }

        .og-status-dot.conge {
            background: var(--rh-warning);
        }

        /* Infos */
        .og-info {
            flex: 1;
            min-width: 0;
        }

        .og-name {
            font-weight: 700;
            color: var(--rh-primary);
            font-size: .9rem;
            margin: 0;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .og-poste {
            font-size: .74rem;
            color: var(--rh-muted);
            margin: .15rem 0 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Badges */
        .og-badge {
            font-size: .62rem;
            font-weight: 700;
            padding: .2rem .55rem;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: .03em;
        }

        .og-badge-n1 {
            background: rgba(249, 178, 51, .18);
            color: #b97d0c;
            border: 1px solid rgba(249, 178, 51, .4);
        }

        .og-badge-agents {
            background: rgba(3, 63, 31, .08);
            color: var(--rh-primary);
            border: 1px solid rgba(3, 63, 31, .2);
        }

        .og-badge-count {
            background: rgba(3, 63, 31, .06);
            color: var(--rh-primary);
            border: 1px solid rgba(3, 63, 31, .15);
        }

        /* Actions */
        .og-actions {
            display: flex;
            gap: .3rem;
            flex-shrink: 0;
        }

        .og-action {
            background: #fff;
            border: 1px solid var(--rh-border);
            color: var(--rh-primary);
            font-weight: 600;
            font-size: .72rem;
            padding: .35rem .7rem;
            border-radius: 7px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            transition: all .15s ease;
            white-space: nowrap;
        }

        .og-action:hover {
            background: var(--rh-primary-light);
            border-color: var(--rh-primary);
            color: var(--rh-primary);
        }

        .og-action.primary {
            background: var(--rh-primary);
            color: #fff;
            border-color: var(--rh-primary);
        }

        .og-action.primary:hover {
            background: var(--rh-primary-dark);
            color: #fff;
        }

        /* Section "agents directs" */
        .og-section {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 1.25rem;
            margin-top: 1.5rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }

        .og-section-title {
            font-size: .78rem;
            font-weight: 700;
            color: var(--rh-muted);
            text-transform: uppercase;
            letter-spacing: .05em;
            margin: 0 0 1rem;
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .og-section-title i {
            color: var(--rh-gold);
        }

        /* EMPTY */
        .og-empty {
            padding: 3rem 1rem;
            text-align: center;
            color: var(--rh-muted);
        }

        .og-empty i {
            font-size: 3rem;
            color: #cbd5e1;
            display: block;
            margin-bottom: 1rem;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {

            .og-branch,
            .og-subtree {
                padding-left: 1rem;
            }

            .og-node::before,
            .og-leaf::before {
                width: 1rem;
                left: -1rem;
            }

            .og-node,
            .og-leaf {
                padding: .75rem .85rem;
            }

            .og-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .og-toolbar .actions {
                justify-content: center;
            }

            .og-actions .og-action span {
                display: none;
            }
        }

        /* IMPRESSION */
        @media print {

            .og-toolbar,
            .og-actions,
            nav.breadcrumb {
                display: none !important;
            }

            .og-tree,
            .og-section {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }

            .og-node,
            .og-leaf {
                page-break-inside: avoid;
            }
        }
    </style>

    <div class="page-content">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3" style="color:var(--rh-primary); font-weight:700;">MON ÉQUIPE</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" style="color:var(--rh-primary);">
                                <i class="bx bx-home-alt"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('conges.mon-equipe.liste') }}" style="color:var(--rh-primary);">
                                Mon équipe
                            </a>
                        </li>
                        <li class="breadcrumb-item active">Organigramme</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- HERO --}}
        <div class="og-hero mb-4">
            <div
                class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                <div>
                    <h1 class="d-flex align-items-center gap-2">
                        <i class="bx bx-sitemap" style="color: var(--rh-gold);"></i>
                        Organigramme de mon équipe
                    </h1>
                    <p>
                        {{ $nbTotal }} collaborateur(s) sous votre responsabilité
                        @if ($nbN1 > 0)
                            — dont <strong style="color: var(--rh-gold);">{{ $nbN1 }}</strong> N+1 direct(s)
                        @endif
                        @if ($nbAgentsDesN1 + $nbAgentsDirects > 0)
                            et <strong style="color: var(--rh-gold);">{{ $nbAgentsDesN1 + $nbAgentsDirects }}</strong>
                            agent(s)
                        @endif
                    </p>

                    @if ($monSuperieur)
                        <div class="mt-2 pt-2" style="border-top: 1px solid rgba(255,255,255,.15);">
                            <span class="small" style="opacity: .7;">Mon supérieur :</span>
                            <strong style="color: var(--rh-gold);">
                                {{ $monSuperieur->nom }} {{ $monSuperieur->prenom }}
                            </strong>
                            @if ($monSuperieur->affectationActuelle?->poste)
                                <span class="small" style="opacity: .75;">
                                    — {{ $monSuperieur->affectationActuelle->poste->libelle }}
                                </span>
                            @endif
                        </div>
                    @endif
                </div>

                <div>
                    <a href="{{ route('conges.mon-equipe.liste') }}" class="og-btn gold">
                        <i class="bx bx-list-ul"></i> Vue liste
                    </a>
                </div>
            </div>
        </div>

        {{-- TOOLBAR --}}
        <div class="og-toolbar" >
            <h5>
                <i class="bx bx-sitemap"></i>
                Hiérarchie de mon équipe
            </h5>

            <div class="actions">
                <a href="{{ route('conges.mon-equipe.export.csv') }} " class="og-btn">
                    <i class="bx bx-file"></i> Export CSV
                </a>
                <a href="{{ route('conges.mon-equipe.export.pdf') }}" class="og-btn">
                    <i class="bx bx-file-pdf"></i> Export PDF
                </a>
                <button type="button" class="og-btn gold" onclick="window.print()">
                    <i class="bx bx-printer"></i> Imprimer
                </button>
            </div>
        </div>

        {{-- ARBRE --}}
        @if ($arbre->isEmpty() && $agentsDirects->isEmpty())
            <div class="og-tree">
                <div class="og-empty">
                    <i class="bx bx-sitemap"></i>
                    <h5>Aucun membre à afficher</h5>
                    <p>Votre équipe est vide pour le moment.</p>
                </div>
            </div>
        @else
            <div class="og-tree">

                {{-- Racine : moi --}}
                <div class="og-root-label">
                    <i class="bx bx-crown"></i>
                    Manager
                </div>

                @php
                    $moiPhotoPath = 'assets/images/agents/IMG_' . ($moi->matricule ?? '') . '.JPG';
                    $moiPhoto = file_exists(public_path($moiPhotoPath));
                    $moiIni = strtoupper(substr($moi->nom ?? '', 0, 1) . substr($moi->prenom ?? '', 0, 1));
                @endphp

                <div class="og-root-card">
                    <div class="og-avatar-wrap">
                        @if ($moiPhoto)
                            <img src="{{ asset($moiPhotoPath) }}" alt="" class="og-avatar">
                        @else
                            <div class="og-avatar og-avatar-init">{{ $moiIni ?: '?' }}</div>
                        @endif
                    </div>
                    <div class="og-info">
                        <p class="og-name">{{ $moi->nom }} {{ $moi->prenom }}</p>
                        <p class="og-poste">
                            {{ $moi->affectationActuelle?->poste?->libelle ?? 'Manager' }}
                        </p>
                    </div>
                    <span class="og-badge og-badge-count">
                        <i class="bx bx-group"></i> {{ $nbTotal }} membre(s)
                    </span>
                </div>

                {{-- Branches N+1 --}}
                @foreach ($arbre as $bloc)
                    @php
                        $n1 = $bloc['n1'];
                        $agentsDuN1 = $bloc['agents'];

                        $n1PhotoPath = 'assets/images/agents/IMG_' . ($n1->matricule ?? '') . '.JPG';
                        $n1Photo = file_exists(public_path($n1PhotoPath));
                        $n1Ini = strtoupper(substr($n1->nom ?? '', 0, 1) . substr($n1->prenom ?? '', 0, 1));

                        $n1EnConge = $n1->en_conge_actuel ?? false;
                    @endphp

                    <div class="og-branch">

                        {{-- Noeud N+1 --}}
                        <div class="og-node">
                            <div class="og-avatar-wrap">
                                @if ($n1Photo)
                                    <img src="{{ asset($n1PhotoPath) }}" alt="" class="og-avatar">
                                @else
                                    <div class="og-avatar og-avatar-init">{{ $n1Ini ?: '?' }}</div>
                                @endif
                                <span class="og-status-dot {{ $n1EnConge ? 'conge' : 'present' }}"></span>
                            </div>

                            <div class="og-info">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <p class="og-name">
                                        {{ $n1->nom }} {{ $n1->prenom }}
                                    </p>
                                    <span class="og-badge og-badge-n1">
                                        <i class="bx bx-shield-quarter"></i> N+1 direct
                                    </span>
                                </div>
                                <p class="og-poste">
                                    {{ $n1->affectationActuelle?->poste?->libelle ?? 'Agent' }}
                                    @if ($n1->affectationActuelle?->direction)
                                        • {{ $n1->affectationActuelle->direction->libelle }}
                                    @endif
                                </p>
                            </div>

                            <span class="og-badge og-badge-count">
                                <i class="bx bx-user"></i> {{ $agentsDuN1->count() }} agent(s)
                            </span>

                            <div class="og-actions">
                                <a href="{{ route('agents.fiche', $n1) }}" class="og-action">
                                    <i class="bx bx-user"></i> <span>Fiche</span>
                                </a>
                                <a href="{{ route('conges.validation-n1.index', ['agent' => $n1->id]) }}"
                                    class="og-action primary">
                                    <i class="bx bx-calendar"></i> <span>Congés</span>
                                </a>
                            </div>
                        </div>

                        {{-- Sous-arbre : agents du N+1 --}}
                        @if ($agentsDuN1->count() > 0)
                            @foreach ($agentsDuN1 as $agent)
                                @php
                                    $aPhotoPath = 'assets/images/agents/IMG_' . ($agent->matricule ?? '') . '.JPG';
                                    $aPhoto = file_exists(public_path($aPhotoPath));
                                    $aIni = strtoupper(
                                        substr($agent->nom ?? '', 0, 1) . substr($agent->prenom ?? '', 0, 1),
                                    );

                                    $aEnConge = $agent->en_conge_actuel ?? false;
                                @endphp

                                <div class="og-subtree">
                                    <div class="og-leaf">
                                        <div class="og-avatar-wrap">
                                            @if ($aPhoto)
                                                <img src="{{ asset($aPhotoPath) }}" alt=""
                                                    class="og-avatar og-avatar-sm">
                                            @else
                                                <div class="og-avatar og-avatar-sm og-avatar-init">
                                                    {{ $aIni ?: '?' }}
                                                </div>
                                            @endif
                                            <span class="og-status-dot {{ $aEnConge ? 'conge' : 'present' }}"></span>
                                        </div>

                                        <div class="og-info">
                                            <p class="og-name">{{ $agent->nom }} {{ $agent->prenom }}</p>
                                            <p class="og-poste">
                                                {{ $agent->affectationActuelle?->poste?->libelle ?? 'Agent' }}
                                                @if ($agent->affectationActuelle?->direction)
                                                    • {{ $agent->affectationActuelle->direction->libelle }}
                                                @endif
                                            </p>
                                        </div>

                                        <div class="og-actions">
                                            <a href="{{ route('agents.fiche', $agent) }}" class="og-action">
                                                <i class="bx bx-user"></i> <span>Fiche</span>
                                            </a>
                                            <a href="{{ route('conges.validation-n1.index', ['agent' => $agent->id]) }}"
                                                class="og-action">
                                                <i class="bx bx-calendar"></i> <span>Congés</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="og-subtree">
                                <div class="og-leaf" style="background: #f8fafc; color: var(--rh-muted);">
                                    <i class="bx bx-info-circle" style="color: #cbd5e1; font-size: 1.2rem;"></i>
                                    <div class="og-info">
                                        <p class="og-name"
                                            style="color: var(--rh-muted); font-weight: 500; font-size: .82rem;">
                                            Aucun agent sous la supervision de {{ $n1->prenom }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>
                @endforeach

                {{-- Agents directs (sans N+1) --}}
                @if ($agentsDirects->count() > 0)
                    <div class="og-section">
                        <div class="og-section-title">
                            <i class="bx bx-user-check"></i>
                            Agents rattachés directement à moi
                            <span class="og-badge og-badge-agents ms-2">
                                {{ $agentsDirects->count() }} agent(s)
                            </span>
                        </div>

                        <div class="og-branch" style="border-left-color: rgba(3,63,31,.15);">
                            @foreach ($agentsDirects as $agent)
                                @php
                                    $aPhotoPath = 'assets/images/agents/IMG_' . ($agent->matricule ?? '') . '.JPG';
                                    $aPhoto = file_exists(public_path($aPhotoPath));
                                    $aIni = strtoupper(
                                        substr($agent->nom ?? '', 0, 1) . substr($agent->prenom ?? '', 0, 1),
                                    );

                                    $aEnConge = $agent->en_conge_actuel ?? false;
                                @endphp

                                <div class="og-leaf">
                                    <div class="og-avatar-wrap">
                                        @if ($aPhoto)
                                            <img src="{{ asset($aPhotoPath) }}" alt=""
                                                class="og-avatar og-avatar-sm">
                                        @else
                                            <div class="og-avatar og-avatar-sm og-avatar-init">
                                                {{ $aIni ?: '?' }}
                                            </div>
                                        @endif
                                        <span class="og-status-dot {{ $aEnConge ? 'conge' : 'present' }}"></span>
                                    </div>

                                    <div class="og-info">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <p class="og-name">{{ $agent->nom }} {{ $agent->prenom }}</p>
                                            <span class="og-badge og-badge-agents">
                                                <i class="bx bx-user-check"></i> Agent direct
                                            </span>
                                        </div>
                                        <p class="og-poste">
                                            {{ $agent->affectationActuelle?->poste?->libelle ?? 'Agent' }}
                                            @if ($agent->affectationActuelle?->direction)
                                                • {{ $agent->affectationActuelle->direction->libelle }}
                                            @endif
                                        </p>
                                    </div>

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
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        @endif

    </div>

@endsection
