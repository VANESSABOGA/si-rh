@extends('layouts.main')

@section('content')

    <style>
        /* ============================================================
       ORGANIGRAMME — Styles Yako
       ============================================================ */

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

        /* ============================================================
       HERO
    ============================================================ */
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

        /* ============================================================
       ONGLETS DE PÉRIMÈTRE
    ============================================================ */
        .og-perimetre-tabs {
            display: flex;
            gap: .4rem;
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: 10px;
            padding: .4rem;
            margin-bottom: 1rem;
            overflow-x: auto;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            -webkit-overflow-scrolling: touch;
        }

        .og-perimetre-tabs::-webkit-scrollbar {
            height: 4px;
        }

        .og-perimetre-tabs::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .35rem;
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
            font-size: 1rem;
            line-height: 1;
        }

        /* ============================================================
       TOOLBAR
    ============================================================ */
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

        /* Boutons génériques */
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
            transform: translateY(-1px);
        }

        /* ============================================================
       ARBRE INDENTÉ (branches verticales)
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

        /* Carte racine (moi / manager) */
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

        /* Branche (N+1) */
        .og-branch {
            position: relative;
            padding-left: 2rem;
            margin-bottom: 1.25rem;
            border-left: 2px dashed rgba(249, 178, 51, .4);
        }

        .og-branch:last-child {
            margin-bottom: 0;
        }

        /* Nœud principal (N+1) */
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

        /* Nœud : c'est moi */
        .og-node.is-me {
            background: linear-gradient(180deg, rgba(13, 110, 253, .05) 0%, #fff 60%);
            border-left-color: var(--rh-info);
            box-shadow: 0 4px 16px rgba(13, 110, 253, .15);
        }

        /* Sous-branche (agents du N+1) */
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

        /* ============================================================
       ARBRE HORIZONTAL (mode canvas)
    ============================================================ */
        .og-canvas-wrapper {
            background: #f8fafc;
            border: 1px solid var(--rh-border);
            border-radius: 14px;
            overflow: auto;
            position: relative;
            min-height: 600px;
            max-height: calc(100vh - 240px);
            cursor: grab;
        }

        .og-canvas-wrapper:active {
            cursor: grabbing;
        }

        .og-canvas {
            padding: 3rem 2rem;
            display: flex;
            justify-content: center;
            transform-origin: top center;
            transition: transform .2s ease;
            min-width: max-content;
        }

        .og-h-tree {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .og-h-root {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .og-h-children {
            display: flex;
            gap: 1.5rem;
            padding-top: 2.5rem;
            position: relative;
            justify-content: center;
        }

        .og-h-children::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            width: 2px;
            height: 2rem;
            background: var(--rh-gold);
            opacity: .5;
        }

        .og-h-child {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .og-h-child::before {
            content: '';
            position: absolute;
            top: -1.25rem;
            left: 50%;
            width: 2px;
            height: 1.25rem;
            background: var(--rh-gold);
            opacity: .5;
        }

        .og-h-child:not(:only-child)::after {
            content: '';
            position: absolute;
            top: -1.25rem;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--rh-gold);
            opacity: .5;
        }

        .og-h-child:first-child::after {
            left: 50%;
        }

        .og-h-child:last-child::after {
            right: 50%;
        }

        /* ============================================================
       AVATARS
    ============================================================ */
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

        /* Tailles */
        .og-avatar-sm {
            width: 38px;
            height: 38px;
        }

        .og-avatar-lg {
            width: 56px;
            height: 56px;
        }

        /* Fallback initiales */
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

        .og-avatar-init.og-avatar-sm {
            font-size: .75rem;
        }

        .og-avatar-init.og-avatar-lg {
            font-size: 1.1rem;
        }

        /* Point de statut */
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

        .og-status-dot.absent {
            background: var(--rh-info);
        }

        /* ============================================================
       INFOS (nom, poste)
    ============================================================ */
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

        /* ============================================================
       BADGES
    ============================================================ */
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

        .og-badge-info {
            background: rgba(13, 110, 253, .12);
            color: var(--rh-info);
            border: 1px solid rgba(13, 110, 253, .3);
        }

        /* ============================================================
       ACTIONS
    ============================================================ */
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
            cursor: pointer;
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

        /* ============================================================
       SECTION (agents directs)
    ============================================================ */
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

        /* ============================================================
       EMPTY STATE
    ============================================================ */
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

        .og-empty h5 {
            color: var(--rh-primary);
            font-weight: 700;
            margin-bottom: .5rem;
        }

        .og-empty p {
            color: var(--rh-muted);
            font-size: .88rem;
            margin-bottom: 0;
        }

        /* ============================================================
       DRAG & DROP
    ============================================================ */
        .og-card.dragging {
            opacity: .4;
            cursor: grabbing;
        }

        .og-card.drop-target {
            border: 2px dashed var(--rh-gold);
            background: rgba(249, 178, 51, .05);
        }

        /* ============================================================
       SCROLLBAR (pour le canvas)
    ============================================================ */
        .og-canvas-wrapper::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        .og-canvas-wrapper::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        .og-canvas-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .og-canvas-wrapper::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* ============================================================
       RESPONSIVE
    ============================================================ */
        @media (max-width: 768px) {
            .og-hero {
                padding: 1.25rem 1.35rem;
            }

            .og-hero h1 {
                font-size: 1.05rem;
            }

            .og-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .og-toolbar .actions {
                justify-content: center;
            }

            .og-perimetre-tab {
                min-width: 110px;
                font-size: .75rem;
                padding: .5rem .75rem;
            }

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

            .og-actions .og-action span {
                display: none;
            }

            .og-canvas-wrapper {
                max-height: 500px;
            }

            .og-canvas {
                padding: 1.5rem 1rem;
            }

            .og-h-children {
                gap: 1rem;
            }
        }

        @media (max-width: 576px) {
            .og-name {
                font-size: .82rem;
            }

            .og-poste {
                font-size: .68rem;
            }

            .og-badge {
                font-size: .58rem;
            }

            .og-avatar {
                width: 40px;
                height: 40px;
            }

            .og-avatar-wrap {
                width: 40px;
                height: 40px;
            }
        }

        /* ============================================================
       IMPRESSION
    ============================================================ */
        @media print {

            .og-toolbar,
            .og-perimetre-tabs,
            .og-actions,
            nav.breadcrumb,
            .og-btn {
                display: none !important;
            }

            .og-tree,
            .og-section {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }

            .og-node,
            .og-leaf,
            .og-root-card {
                page-break-inside: avoid;
                box-shadow: none !important;
            }

            .og-hero {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                color: #000;
                background: #fff;
                border-bottom: 2px solid #033f1f;
            }

            .og-hero h1,
            .og-hero p {
                color: #033f1f;
            }

            .og-canvas-wrapper {
                max-height: none;
                min-height: auto;
                overflow: visible;
                border: 1px solid #ddd;
            }
        }
    </style>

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
