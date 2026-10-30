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
        --rh-success: #198754;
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
    .og-hero h1 { color: #fff; font-size: 1.25rem; font-weight: 700; margin: 0 0 .35rem; }
    .og-hero p  { margin: 0; color: rgba(255, 255, 255, .82); font-size: .85rem; }

    /* TOOLBAR */
    .og-toolbar {
        background: #fff; border: 1px solid var(--rh-border); border-radius: 12px;
        padding: .75rem 1rem; margin-bottom: 1.25rem;
        display: flex; justify-content: space-between; align-items: center;
        flex-wrap: wrap; gap: .5rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
    }
    .og-toolbar h5 {
        margin: 0; color: var(--rh-primary); font-weight: 700; font-size: .95rem;
        display: flex; align-items: center; gap: .5rem;
    }
    .og-toolbar h5 i { color: var(--rh-gold); }
    .og-toolbar .actions { display: flex; gap: .4rem; flex-wrap: wrap; }

    .og-btn {
        background: #fff; border: 1px solid var(--rh-border); color: var(--rh-primary);
        font-weight: 600; font-size: .82rem; padding: .5rem 1rem; border-radius: 8px;
        cursor: pointer; display: inline-flex; align-items: center; gap: .35rem;
        transition: all .15s ease; text-decoration: none;
    }
    .og-btn:hover { background: var(--rh-primary-light); border-color: var(--rh-primary); color: var(--rh-primary); }
    .og-btn.gold { background: var(--rh-gold); color: var(--rh-primary); border-color: var(--rh-gold); }
    .og-btn.gold:hover { background: var(--rh-gold-hover); color: var(--rh-primary); }

    /* CONTENEUR */
    .og-tree {
        background: #fff; border: 1px solid var(--rh-border); border-radius: var(--rh-radius);
        padding: 1.5rem 1.25rem; box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
    }

    .og-root-label {
        font-size: .78rem; font-weight: 700; color: var(--rh-muted);
        text-transform: uppercase; letter-spacing: .05em;
        margin-bottom: 1rem; display: flex; align-items: center; gap: .4rem;
    }
    .og-root-label i { color: var(--rh-gold); }

    /* RACINE */
    .og-root-card {
        background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
        color: #fff; border-radius: 12px; padding: 1rem 1.15rem;
        display: flex; align-items: center; gap: .85rem; margin-bottom: 1.5rem;
        box-shadow: 0 6px 20px rgba(3, 63, 31, .2); border-left: 4px solid var(--rh-gold);
    }
    .og-root-card .og-info { flex: 1; min-width: 0; }
    .og-root-card .og-name {
        font-weight: 800; color: #fff; font-size: 1rem; margin: 0; line-height: 1.2;
    }
    .og-root-card .og-poste {
        font-size: .78rem; color: rgba(255, 255, 255, .75); margin: .15rem 0 0;
    }

    /* ARBRE RÉCURSIF */
    .og-tree-container { padding-left: 0; }

    .og-tree-node {
        position: relative; padding-left: 2rem; margin-bottom: 1rem;
        border-left: 2px dashed rgba(249, 178, 51, .4);
    }
    .og-tree-node:last-child { margin-bottom: 0; }
    .og-tree-node::before {
        content: ''; position: absolute; left: 0; top: 1.5rem;
        width: 2rem; height: 2px; background: rgba(249, 178, 51, .4);
    }

    .og-node-card {
        position: relative;
        background: linear-gradient(180deg, rgba(249, 178, 51, .05) 0%, #fff 60%);
        border: 1px solid var(--rh-border); border-left: 4px solid var(--rh-gold);
        border-radius: 12px; padding: .9rem 1.1rem;
        display: flex; align-items: center; gap: .85rem; transition: all .2s ease;
    }
    .og-node-card:hover { transform: translateX(3px); box-shadow: 0 6px 18px rgba(15, 23, 42, .08); }

    /* Couleurs par niveau */
    .og-tree-node.og-level-1  > .og-node-card { border-left-color: #F9B233; }
    .og-tree-node.og-level-2  > .og-node-card { border-left-color: #d99317; }
    .og-tree-node.og-level-3  > .og-node-card { border-left-color: #b97d0c; }
    .og-tree-node.og-level-4  > .og-node-card { border-left-color: #8a5e05; }
    .og-tree-node.og-level-5  > .og-node-card { border-left-color: #6b4a00; }
    .og-tree-node.og-level-6  > .og-node-card { border-left-color: #4a3200; }
    .og-tree-node.og-level-7  > .og-node-card { border-left-color: #2d1f00; }
    .og-tree-node.og-level-8  > .og-node-card { border-left-color: #033f1f; }
    .og-tree-node.og-level-9  > .og-node-card { border-left-color: #022b15; }
    .og-tree-node.og-level-10 > .og-node-card { border-left-color: #011a0d; }

    .og-children {
        position: relative; margin-top: .75rem; padding-left: 2rem;
        border-left: 2px dashed rgba(3, 63, 31, .15);
    }
    .og-children .og-tree-node { padding-left: 1.75rem; }
    .og-children .og-tree-node::before { width: 1.75rem; }

    /* Compacter au-delà du niveau 5 */
    .og-tree-node.og-level-5  { padding-left: 1.5rem; }
    .og-tree-node.og-level-6  { padding-left: 1.25rem; }
    .og-tree-node.og-level-7  { padding-left: 1rem; }
    .og-tree-node.og-level-8  { padding-left: .85rem; }
    .og-tree-node.og-level-9  { padding-left: .75rem; }
    .og-tree-node.og-level-10 { padding-left: .65rem; }
    .og-tree-node.og-level-5::before  { width: 1.5rem; }
    .og-tree-node.og-level-6::before  { width: 1.25rem; }
    .og-tree-node.og-level-7::before  { width: 1rem; }
    .og-tree-node.og-level-8::before  { width: .85rem; }
    .og-tree-node.og-level-9::before  { width: .75rem; }
    .og-tree-node.og-level-10::before { width: .65rem; }

    /* AVATARS */
    .og-avatar-wrap { position: relative; flex-shrink: 0; width: 46px; height: 46px; }
    .og-avatar {
        width: 46px; height: 46px; border-radius: 50%; object-fit: cover;
        border: 2px solid var(--rh-gold); background: #f1f5f9;
    }
    .og-avatar-init {
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
        color: var(--rh-gold); font-weight: 800; font-size: .85rem;
        letter-spacing: .5px; text-transform: uppercase; user-select: none;
    }
    .og-status-dot {
        position: absolute; bottom: 0; right: 0; width: 12px; height: 12px;
        border-radius: 50%; border: 2px solid #fff;
    }
    .og-status-dot.present { background: var(--rh-success); }
    .og-status-dot.conge   { background: var(--rh-warning); }

    /* INFOS */
    .og-info { flex: 1; min-width: 0; }
    .og-name {
        font-weight: 700; color: var(--rh-primary); font-size: .9rem;
        margin: 0; line-height: 1.2;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .og-poste {
        font-size: .74rem; color: var(--rh-muted); margin: .15rem 0 0;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }

    /* BADGES GÉNÉRIQUES */
    .og-badge {
        font-size: .62rem; font-weight: 700; padding: .2rem .55rem;
        border-radius: 50rem; display: inline-flex; align-items: center; gap: .25rem;
        white-space: nowrap; text-transform: uppercase; letter-spacing: .03em;
    }
    .og-badge-count {
        background: rgba(3, 63, 31, .06); color: var(--rh-primary);
        border: 1px solid rgba(3, 63, 31, .15);
    }
    .og-badge-niveau {
        background: rgba(3, 63, 31, .08); color: var(--rh-primary);
        border: 1px solid rgba(3, 63, 31, .2);
    }
    .og-tree-node.og-level-2 .og-badge-niveau { background: rgba(249, 178, 51, .15); color: #8a5e05; border-color: rgba(249, 178, 51, .35); }
    .og-tree-node.og-level-3 .og-badge-niveau { background: rgba(138, 94, 5, .15);  color: #6b4a00; border-color: rgba(138, 94, 5, .35); }
    .og-tree-node.og-level-4 .og-badge-niveau { background: rgba(107, 74, 0, .15);  color: #4a3200; border-color: rgba(107, 74, 0, .35); }

    /* ============================================================
       BADGES DE RÔLE (Directeur / Dir. Adjoint / Chef Dépt / Resp / Agent)
    ============================================================ */
    .og-role-badge {
        display: inline-flex; align-items: center; gap: .25rem;
        font-size: .64rem; font-weight: 700; padding: .22rem .6rem;
        border-radius: 50rem; text-transform: uppercase; letter-spacing: .03em;
        white-space: nowrap;
    }
    .og-role-badge i { font-size: .8rem; }

    /* Directeur — or vif */
    .og-role-dir {
        background: linear-gradient(135deg, #F9B233 0%, #b97d0c 100%);
        color: #033f1f; border: 1px solid #8a5e05;
        box-shadow: 0 2px 6px rgba(185, 125, 12, .35);
    }
    /* Directeur Adjoint — or clair */
    .og-role-dir-adj {
        background: linear-gradient(135deg, #fbc55e 0%, #F9B233 100%);
        color: #033f1f; border: 1px solid #d99317;
        box-shadow: 0 1px 4px rgba(217, 147, 23, .3);
    }
    /* Chef de Département — brun */
    .og-role-dept {
        background: linear-gradient(135deg, #8a5e05 0%, #6b4a00 100%);
        color: #fff; border: 1px solid #4a3200;
    }
    /* Responsable / Chef de service — vert primaire */
    .og-role-service {
        background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
        color: var(--rh-gold); border: 1px solid var(--rh-primary-dark);
    }
    /* Agent — gris neutre */
    .og-role-agent {
        background: rgba(100, 116, 139, .1); color: var(--rh-muted);
        border: 1px solid rgba(100, 116, 139, .25);
    }

    /* ============================================================
       CONTEXTE ORGANISATIONNEL (Département / Service)
    ============================================================ */
    .og-context {
        display: flex; gap: .35rem; flex-wrap: wrap; margin-top: .35rem;
    }
    .og-context-chip {
        display: inline-flex; align-items: center; gap: .25rem;
        font-size: .68rem; font-weight: 600; padding: .18rem .55rem;
        border-radius: 50rem; line-height: 1.2; white-space: nowrap;
    }
    .og-context-chip i { font-size: .78rem; }

    .og-chip-dept {
        background: rgba(185, 125, 12, .12); color: #8a5e05;
        border: 1px solid rgba(185, 125, 12, .3);
    }
    .og-chip-service {
        background: rgba(3, 63, 31, .08); color: var(--rh-primary);
        border: 1px solid rgba(3, 63, 31, .2);
    }

    /* ACTIONS */
    .og-actions { display: flex; gap: .3rem; flex-shrink: 0; }
    .og-action {
        background: #fff; border: 1px solid var(--rh-border); color: var(--rh-primary);
        font-weight: 600; font-size: .72rem; padding: .35rem .7rem;
        border-radius: 7px; text-decoration: none;
        display: inline-flex; align-items: center; gap: .25rem;
        transition: all .15s ease; white-space: nowrap;
    }
    .og-action:hover { background: var(--rh-primary-light); border-color: var(--rh-primary); color: var(--rh-primary); }
    .og-action.primary { background: var(--rh-primary); color: #fff; border-color: var(--rh-primary); }
    .og-action.primary:hover { background: var(--rh-primary-dark); color: #fff; }

    /* EMPTY */
    .og-empty { padding: 3rem 1rem; text-align: center; color: var(--rh-muted); }
    .og-empty i { font-size: 3rem; color: #cbd5e1; display: block; margin-bottom: 1rem; }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .og-tree-node { padding-left: 1rem; }
        .og-tree-node::before { width: 1rem; }
        .og-children { padding-left: 1rem; }
        .og-children .og-tree-node { padding-left: 1rem; }
        .og-children .og-tree-node::before { width: 1rem; }

        .og-node-card { padding: .75rem .85rem; flex-wrap: wrap; }
        .og-toolbar { flex-direction: column; align-items: stretch; }
        .og-toolbar .actions { justify-content: center; }
        .og-actions .og-action span { display: none; }

        .og-role-badge { font-size: .58rem; padding: .15rem .45rem; }
        .og-role-badge i { font-size: .7rem; }

        .og-context-chip {
            font-size: .62rem; padding: .14rem .45rem;
            max-width: 160px; overflow: hidden; text-overflow: ellipsis;
        }
    }

    /* IMPRESSION */
    @media print {
        .og-toolbar, .og-actions, nav.breadcrumb { display: none !important; }
        .og-tree { box-shadow: none !important; border: 1px solid #ddd !important; }
        .og-node-card { page-break-inside: avoid; }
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
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
            <div>
                <h1 class="d-flex align-items-center gap-2">
                    <i class="bx bx-sitemap" style="color: var(--rh-gold);"></i>
                    Organigramme de mon équipe
                </h1>
                <p>
                    {{ $nbTotal }} collaborateur(s) sous votre responsabilité
                    @if (!empty($nbParNiveau))
                        @foreach ($nbParNiveau as $niveau => $count)
                            @if ($count > 0)
                                — <strong style="color: var(--rh-gold);">N+{{ $niveau }} : {{ $count }}</strong>
                            @endif
                        @endforeach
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
    <div class="og-toolbar">
        <h5>
            <i class="bx bx-sitemap"></i>
            Hiérarchie de mon équipe
        </h5>

        <div class="actions">
            <a href="{{ route('conges.mon-equipe.export.csv') }}" class="og-btn">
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

    {{-- ARBRE RÉCURSIF --}}
    @if (empty($arbre))
        <div class="og-tree">
            <div class="og-empty">
                <i class="bx bx-sitemap"></i>
                <h5>Aucun membre à afficher</h5>
                <p>Votre équipe est vide pour le moment.</p>
            </div>
        </div>
    @else
        <div class="og-tree">

            <div class="og-root-label">
                <i class="bx bx-crown"></i> Manager
            </div>

            @php
                $moiPhotoPath = 'assets/images/agents/IMG_' . ($moi->matricule ?? '') . '.JPG';
                $moiPhoto     = $moi->matricule && file_exists(public_path($moiPhotoPath));
                $moiIni       = strtoupper(substr($moi->nom ?? '', 0, 1) . substr($moi->prenom ?? '', 0, 1));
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
                    <p class="og-poste">{{ $moi->affectationActuelle?->poste?->libelle ?? 'Manager' }}</p>
                </div>
                <span class="og-badge og-badge-count">
                    <i class="bx bx-group"></i> {{ $nbTotal }} membre(s)
                </span>
            </div>

            <div class="og-tree-container">
                @foreach ($arbre as $noeud)
                    @include('conges.partials._organigramme_noeud', ['noeud' => $noeud])
                @endforeach
            </div>

        </div>
    @endif

</div>

@endsection
