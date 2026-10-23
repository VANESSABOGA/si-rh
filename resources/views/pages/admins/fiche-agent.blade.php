@extends('layouts.main')

@section('content')

    {{-- ========================================================================
    CSS Scopé — Charte RH (#033f1f & #F9B233) — VERSION PREMIUM
========================================================================= --}}
    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-light: rgba(3, 63, 31, 0.06);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-gold-light: #fff8eb;
            --rh-card-radius: 12px;
            --rh-border: #e2e8f0;
            --rh-muted: #64748b;
        }

        .rh-page-title {
            color: var(--rh-primary);
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        /* ============================================================
           HERO
        ============================================================ */
        .rh-hero {
            position: relative;
            border-radius: var(--rh-card-radius);
            overflow: hidden;
            background: linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            box-shadow: 0 10px 30px rgba(3, 63, 31, 0.12);
        }

        .rh-hero-cover {
            height: 110px;
            background:
                radial-gradient(circle at 15% 30%, rgba(249, 178, 51, 0.18) 0%, transparent 40%),
                radial-gradient(circle at 85% 70%, rgba(249, 178, 51, 0.12) 0%, transparent 45%),
                linear-gradient(120deg, rgba(2, 43, 21, 0.9) 0%, rgba(3, 63, 31, 0.7) 50%, rgba(249, 178, 51, 0.25) 100%);
        }

        .rh-hero-body {
            margin-top: -50px;
            padding: 0 2rem 1.75rem;
        }

        .rh-avatar-wrap {
            position: relative;
            flex-shrink: 0;
        }

        .rh-avatar-frame {
            width: 110px;
            height: 110px;
            border: 4px solid #ffffff;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            background-color: #ffffff;
        }

        .rh-avatar-placeholder {
            width: 100%;
            height: 100%;
            background: rgba(249, 178, 51, 0.15);
            color: var(--rh-gold);
            font-weight: 700;
            border: 2px solid var(--rh-gold);
        }

        .rh-avatar-edit {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
            background-color: var(--rh-gold);
            color: var(--rh-primary);
            transition: transform 0.2s ease, background-color 0.2s ease;
        }

        .rh-avatar-edit:hover {
            transform: scale(1.08);
            background-color: var(--rh-gold-hover);
            color: var(--rh-primary);
        }

        /* ============================================================
           STATS
        ============================================================ */
        .rh-stat-card {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: var(--rh-card-radius);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }

        .rh-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
        }

        .rh-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: var(--rh-primary-light);
            color: var(--rh-primary);
        }

        /* ============================================================
           CARTES
        ============================================================ */
        .rh-card {
            background: #ffffff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-card-radius);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            overflow: hidden;
        }

        .rh-card-header {
            background-color: #f8fafc;
            border-bottom: 1px solid var(--rh-border);
            padding: 0.85rem 1.25rem;
        }

        .rh-card-header h6 {
            color: var(--rh-primary);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            display: flex;
            align-items: center;
            margin: 0;
        }

        .rh-card-header h6 i {
            color: var(--rh-gold);
            font-size: 1.15rem;
        }

        .rh-info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.65rem 0;
            border-bottom: 1px dashed var(--rh-border);
        }

        .rh-info-row:last-child {
            border-bottom: none;
        }

        /* ============================================================
           BADGES & BOUTONS
        ============================================================ */
        .rh-badge-secondary {
            background-color: var(--rh-gold) !important;
            color: var(--rh-primary) !important;
            font-weight: 700;
        }

        .rh-badge-primary {
            background-color: var(--rh-primary) !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        .rh-btn-gold {
            background-color: var(--rh-gold);
            color: var(--rh-primary);
            border: 1px solid var(--rh-gold);
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }

        .rh-btn-gold:hover {
            background-color: var(--rh-gold-hover);
            color: var(--rh-primary);
            border-color: var(--rh-gold-hover);
        }

        .rh-btn-light {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            font-weight: 600;
            backdrop-filter: blur(4px);
            transition: all 0.2s ease;
        }

        .rh-btn-light:hover {
            background-color: rgba(255, 255, 255, 0.25);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.5);
        }

        .rh-table th {
            background-color: #f1f5f9;
            color: var(--rh-primary);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 700;
            border-bottom: 2px solid #cbd5e1;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        /* ============================================================
           HISTORIQUE DE CARRIÈRE — TIMELINE PREMIUM
        ============================================================ */
        .career-section {
            position: relative;
            padding: 8px 0;
        }

        /* En-tête de section avec dégradé */
        .career-header-premium {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            background: linear-gradient(120deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-radius: 10px;
            margin-bottom: 24px;
            box-shadow: 0 4px 14px rgba(3, 63, 31, 0.15);
            position: relative;
            overflow: hidden;
        }

        .career-header-premium::after {
            content: '';
            position: absolute;
            right: -30px;
            top: -30px;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(249, 178, 51, 0.22) 0%, transparent 70%);
            pointer-events: none;
        }

        .career-header-premium .career-header-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: rgba(249, 178, 51, 0.18);
            border: 1px solid rgba(249, 178, 51, 0.3);
            color: var(--rh-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .career-header-premium .career-header-text {
            flex-grow: 1;
        }

        .career-header-premium .career-header-title {
            color: #ffffff;
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            margin: 0;
            line-height: 1.2;
        }

        .career-header-premium .career-header-subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.78rem;
            margin: 2px 0 0 0;
        }

        .career-header-premium .career-header-count {
            background: var(--rh-gold);
            color: var(--rh-primary);
            font-weight: 800;
            font-size: 0.78rem;
            padding: 5px 12px;
            border-radius: 999px;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }

        /* Timeline verticale élégante */
        .career-timeline {
            position: relative;
            padding-left: 40px;
        }

        .career-timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 10px;
            bottom: 10px;
            width: 2px;
            background: linear-gradient(180deg,
                var(--rh-gold) 0%,
                rgba(249, 178, 51, 0.5) 40%,
                #e2e8f0 100%);
            border-radius: 2px;
        }

        .career-timeline-item {
            position: relative;
            padding-bottom: 20px;
            animation: fadeInUp 0.5s ease backwards;
        }

        .career-timeline-item:nth-child(1) { animation-delay: 0.05s; }
        .career-timeline-item:nth-child(2) { animation-delay: 0.10s; }
        .career-timeline-item:nth-child(3) { animation-delay: 0.15s; }
        .career-timeline-item:nth-child(4) { animation-delay: 0.20s; }
        .career-timeline-item:nth-child(5) { animation-delay: 0.25s; }

        .career-timeline-item:last-child {
            padding-bottom: 0;
        }

        /* Point sur la timeline */
        .career-timeline-dot {
            position: absolute;
            left: -40px;
            top: 6px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rh-gold) 0%, var(--rh-gold-hover) 100%);
            border: 3px solid #ffffff;
            box-shadow:
                0 0 0 2px rgba(249, 178, 51, 0.3),
                0 4px 10px rgba(249, 178, 51, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--rh-primary);
            font-size: 0.9rem;
            z-index: 2;
            transition: transform 0.3s ease;
        }

        .career-timeline-item:hover .career-timeline-dot {
            transform: scale(1.12);
        }

        /* Couleur différenciée selon le type */
        .career-timeline-dot.type-promotion {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #fff;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.25), 0 4px 10px rgba(16, 185, 129, 0.25);
        }

        .career-timeline-dot.type-mutation {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: #fff;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.25), 0 4px 10px rgba(59, 130, 246, 0.25);
        }

        .career-timeline-dot.type-changement_poste {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: #fff;
            box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.25), 0 4px 10px rgba(139, 92, 246, 0.25);
        }

        .career-timeline-dot.type-changement_role {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #fff;
            box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.25), 0 4px 10px rgba(245, 158, 11, 0.25);
        }

        .career-timeline-dot.type-changement_statut {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            color: #fff;
            box-shadow: 0 0 0 2px rgba(6, 182, 212, 0.25), 0 4px 10px rgba(6, 182, 212, 0.25);
        }

        .career-timeline-dot.type-reorganisation {
            background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
            color: #fff;
            box-shadow: 0 0 0 2px rgba(236, 72, 153, 0.25), 0 4px 10px rgba(236, 72, 153, 0.25);
        }

        .career-timeline-dot.type-changement_type_contrat {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
            color: #fff;
            box-shadow: 0 0 0 2px rgba(100, 116, 139, 0.25), 0 4px 10px rgba(100, 116, 139, 0.25);
        }

        /* Carte de carrière */
        .career-timeline-card {
            background: #ffffff;
            border: 1px solid var(--rh-border);
            border-radius: 12px;
            padding: 16px 18px;
            transition: all 0.25s ease;
            position: relative;
        }

        .career-timeline-card::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 18px;
            width: 0;
            height: 0;
            border-style: solid;
            border-width: 7px 8px 7px 0;
            border-color: transparent var(--rh-border) transparent transparent;
            transition: border-color 0.25s ease;
        }

        .career-timeline-card:hover {
            border-color: var(--rh-gold);
            box-shadow: 0 8px 24px rgba(3, 63, 31, 0.08);
            transform: translateX(4px);
        }

        .career-timeline-card:hover::before {
            border-right-color: var(--rh-gold);
        }

        /* En-tête de la carte */
        .career-card-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .career-card-title {
            font-size: 1rem;
            font-weight: 800;
            color: var(--rh-primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
            line-height: 1.3;
        }

        .career-card-title .title-badge {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 3px 8px;
            border-radius: 4px;
            background: var(--rh-primary-light);
            color: var(--rh-primary);
        }

        .career-card-date {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--rh-gold-hover);
            background: var(--rh-gold-light);
            padding: 4px 10px;
            border-radius: 999px;
            border: 1px solid rgba(249, 178, 51, 0.3);
            flex-shrink: 0;
        }

        .career-card-date i {
            font-size: 0.85rem;
        }

        /* Grille de détails */
        .career-card-details {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 8px;
            margin-top: 10px;
        }

        .career-detail-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .career-detail-chip:hover {
            background: var(--rh-gold-light);
            border-color: rgba(249, 178, 51, 0.3);
        }

        .career-detail-chip .chip-icon {
            width: 26px;
            height: 26px;
            border-radius: 6px;
            background: #ffffff;
            color: var(--rh-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.85rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .career-detail-chip .chip-content {
            min-width: 0;
            flex: 1;
        }

        .career-detail-chip .chip-label {
            font-size: 0.65rem;
            color: var(--rh-muted);
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.03em;
            display: block;
            line-height: 1.2;
        }

        .career-detail-chip .chip-value {
            font-size: 0.82rem;
            color: #1e293b;
            font-weight: 700;
            display: block;
            line-height: 1.3;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Commentaire */
        .career-card-comment {
            margin-top: 12px;
            padding: 10px 14px;
            background: linear-gradient(90deg, var(--rh-gold-light) 0%, #fffdf7 100%);
            border-left: 3px solid var(--rh-gold);
            border-radius: 6px;
            font-size: 0.82rem;
            color: #78350f;
            line-height: 1.5;
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        .career-card-comment i {
            color: var(--rh-gold-hover);
            font-size: 1rem;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* État vide */
        .career-empty {
            text-align: center;
            padding: 48px 20px;
            background: linear-gradient(135deg, #fafbfc 0%, #f8fafc 100%);
            border: 2px dashed var(--rh-border);
            border-radius: 12px;
        }

        .career-empty-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: var(--rh-gold-light);
            color: var(--rh-gold-hover);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 14px;
            border: 2px dashed rgba(249, 178, 51, 0.4);
        }

        .career-empty-title {
            font-size: 1rem;
            font-weight: 800;
            color: var(--rh-primary);
            margin-bottom: 4px;
        }

        .career-empty-text {
            font-size: 0.85rem;
            color: var(--rh-muted);
            margin: 0;
        }

        /* ============================================================
           TOAST NOTIFICATIONS
        ============================================================ */
        .yako-toast {
            min-width: 320px;
            max-width: 420px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12), 0 2px 8px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            animation: slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: 4px solid #10b981;
            margin-bottom: 12px;
        }

        .yako-toast.toast-error   { border-left-color: #ef4444; }
        .yako-toast.toast-warning { border-left-color: var(--rh-gold); }
        .yako-toast.toast-info    { border-left-color: #3b82f6; }

        .yako-toast-header {
            display: flex;
            align-items: center;
            padding: 14px 18px;
            gap: 12px;
        }

        .yako-toast-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
            background: #d1fae5;
            color: #10b981;
        }

        .yako-toast.toast-error .yako-toast-icon   { background: #fee2e2; color: #ef4444; }
        .yako-toast.toast-warning .yako-toast-icon { background: #fef3c7; color: #d97706; }
        .yako-toast.toast-info .yako-toast-icon    { background: #dbeafe; color: #3b82f6; }

        .yako-toast-title {
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--rh-primary);
            margin: 0 0 2px 0;
        }

        .yako-toast-message {
            font-size: 0.82rem;
            color: var(--rh-muted);
            margin: 0;
            line-height: 1.4;
        }

        .yako-toast-close {
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 4px;
            margin-left: auto;
            transition: color 0.2s;
        }

        .yako-toast-close:hover { color: #475569; }

        /* ============================================================
           ANIMATIONS
        ============================================================ */
        @keyframes slideInRight {
            from { transform: translateX(120%); opacity: 0; }
            to   { transform: translateX(0);    opacity: 1; }
        }

        @keyframes slideOutRight {
            from { transform: translateX(0);    opacity: 1; }
            to   { transform: translateX(120%); opacity: 0; }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .yako-toast.hiding {
            animation: slideOutRight 0.3s ease forwards;
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 991px) {
            .rh-hero-body {
                margin-top: 0;
                padding-top: 1.5rem;
            }
        }

        @media (max-width: 767px) {
            .career-header-premium {
                padding: 12px 16px;
                gap: 10px;
            }

            .career-header-premium .career-header-title {
                font-size: 0.9rem;
            }

            .career-header-premium .career-header-count {
                font-size: 0.7rem;
                padding: 4px 10px;
            }

            .career-timeline {
                padding-left: 32px;
            }

            .career-timeline::before {
                left: 11px;
            }

            .career-timeline-dot {
                left: -32px;
                width: 26px;
                height: 26px;
                font-size: 0.75rem;
            }

            .career-timeline-card {
                padding: 12px 14px;
            }

            .career-card-title {
                font-size: 0.9rem;
            }

            .career-card-details {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            }

            .career-detail-chip {
                padding: 6px 8px;
            }

            .career-detail-chip .chip-value {
                font-size: 0.78rem;
            }
        }
    </style>

    @php
        $contact = $agent->contacts;
        $urgence = $agent->urgences->first();

        $photoUrl = asset("assets/images/agents/IMG_{$agent->matricule}.JPG");
        $photoExiste = file_exists(public_path("assets/images/agents/IMG_{$agent->matricule}.JPG"));
        $initiales = strtoupper(Str::substr($agent->nom ?? '', 0, 1) . Str::substr($agent->prenom ?? '', 0, 1));

        $formaterDate = fn($date) => $date ? \Carbon\Carbon::parse($date)->format('d/m/Y') : '--';

        $nomAffiche = $agent->nom;
        $prenomAffiche = $agent->prenom;

        $modalId = 'agentModal' . $agent->id;

        // Historique de carrière
        $historiqueCarriere = $agent->carrieres()
            ->with(['direction', 'departement', 'poste', 'service', 'role'])
            ->orderBy('date_effet', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $iconesCarriere = [
            'promotion'               => 'bx-up-arrow-alt',
            'mutation'                => 'bx-transfer-alt',
            'changement_poste'        => 'bx-briefcase',
            'changement_role'         => 'bx-user-badge',
            'changement_statut'       => 'bx-refresh',
            'reorganisation'          => 'bx-sitemap',
            'changement_type_contrat' => 'bx-file-blank',
        ];

        $labelsCarriere = [
            'promotion'               => 'Promotion',
            'mutation'                => 'Mutation',
            'changement_poste'        => 'Changement de poste',
            'changement_role'         => 'Changement de rôle',
            'changement_statut'       => 'Changement de statut',
            'reorganisation'          => 'Réorganisation',
            'changement_type_contrat' => 'Changement de contrat',
        ];
    @endphp

    <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;"></div>

    <div class="page-content">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 rh-page-title">
                {{ $isAdminView ? 'ADMIN RH' : 'Mes données' }}
            </div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        @if ($isAdminView)
                            <li class="breadcrumb-item">
                                <a href="{{ route('list_agents') }}" class="text-decoration-none"
                                    style="color: var(--rh-primary);">
                                    Gestion des agents
                                </a>
                            </li>
                            <li class="breadcrumb-item active text-muted">
                                {{ $agent->nom }} {{ $agent->prenom }}
                            </li>
                        @else
                            <li class="breadcrumb-item active text-muted">
                                Ma fiche signalétique
                            </li>
                        @endif
                    </ol>
                </nav>
            </div>
        </div>

        {{-- HERO --}}
        <div class="rh-hero mb-4">
            <div class="rh-hero-cover"></div>

            <div class="rh-hero-body d-flex flex-column flex-lg-row align-items-center align-items-lg-end gap-3">

                <div class="rh-avatar-wrap">
                    <div
                        class="rounded-circle rh-avatar-frame overflow-hidden d-flex align-items-center justify-content-center bg-white shadow">
                        @if ($photoExiste)
                            <img id="avatarPreviewHeader" src="{{ $photoUrl }}"
                                alt="Photo de {{ $nomAffiche }} {{ $prenomAffiche }}"
                                style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <span id="avatarPlaceholderHeader"
                                class="rh-avatar-placeholder d-flex align-items-center justify-content-center rounded-circle fs-3 fw-bold">
                                {{ $initiales ?: '?' }}
                            </span>
                        @endif
                    </div>

                    <button type="button" class="btn btn-sm rounded-circle rh-avatar-edit shadow-sm"
                        data-bs-toggle="modal" data-bs-target="#updatePhotoModal" title="Modifier la photo">
                        <i class="bx bx-camera fs-6"></i>
                    </button>
                </div>

                <div class="flex-grow-1 text-center text-lg-start mb-2 mb-lg-0 text-white">
                    <h1
                        class="h3 fw-bold mb-1 text-white d-flex align-items-center justify-content-center justify-content-lg-start flex-wrap gap-2">
                        <span>{{ $nomAffiche }} {{ $prenomAffiche }}</span>

                        @if ($agent->statut === 'actif')
                            <span
                                class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fs-7">●
                                Actif</span>
                        @else
                            <span
                                class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1 fs-7">{{ ucfirst($agent->statut ?? 'Inactif') }}</span>
                        @endif
                    </h1>

                    <div
                        class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start gap-3 opacity-90 fs-6 mt-2">
                        <span>
                            <i class="bx bx-id-card me-1" style="color: var(--rh-gold, #F9B233);"></i>
                            Matricule : <strong class="text-white">{{ $agent->matricule ?? '-' }}</strong>
                        </span>
                        <span class="opacity-25">|</span>
                        <span>
                            <i class="bx bx-briefcase me-1" style="color: var(--rh-gold, #F9B233);"></i>
                            <span
                                class="text-white">{{ $affectationActuelle?->poste?->libelle ?? 'Poste non renseigné' }}</span>
                            @if ($affectationActuelle?->direction)
                                <small class="text-white-50">({{ $affectationActuelle->direction->libelle }})</small>
                            @endif
                        </span>
                        <span class="opacity-25">|</span>
                        <span>
                            <i class="bx bx-time-five me-1" style="color: var(--rh-gold, #F9B233);"></i>
                            Ancienneté : <strong class="text-white">{{ $anciennete ?? 'Non renseignée' }}</strong>
                        </span>
                    </div>
                </div>

                <div class="d-flex align-items-center flex-wrap gap-2">
                    <a href="https://e-card.yakoafricassur.com/qrcode/{{ $contact?->email_pro ?? ($contact?->email_perso ?? '') }}"
                        target="_blank" aria-label="Voir ma carte de visite"
                        class="btn rh-btn-gold px-3 py-2 rounded-3">
                        <i class="bx bxs-id-card me-1"></i> Carte de visite
                    </a>

                    <button type="button" class="btn rh-btn-gold px-3 py-2 rounded-3" data-bs-toggle="modal"
                        data-bs-target="#{{ $modalId }}">
                        <i class="bx bx-edit me-1"></i> Modifier
                    </button>

                    @if ($isAdminView)
                        <a href="{{ route('list_agents') }}" class="btn rh-btn-light px-3 py-2 rounded-3">
                            <i class="bx bx-arrow-back me-1"></i> Retour
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- MODAL PHOTO --}}
        <div class="modal fade" id="updatePhotoModal" tabindex="-1" aria-labelledby="updatePhotoModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">

                    <form action="{{ route('agents.update_photo', $agent->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-header text-white" style="background-color: #033f1f;">
                            <h5 class="modal-header-title text-white m-0 fs-6 fw-bold" id="updatePhotoModalLabel">
                                <i class="bx bx-camera me-2" style="color: #F9B233;"></i> Changer la photo de profil
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-4 text-center">
                            <div class="mb-3 d-flex justify-content-center">
                                <div class="rounded-circle border border-3 border-light shadow-sm overflow-hidden"
                                    style="width: 130px; height: 130px;">
                                    <img id="photoModalPreview" src="{{ $photoExiste ? $photoUrl : '' }}"
                                        class="w-100 h-100 {{ $photoExiste ? '' : 'd-none' }}"
                                        style="object-fit: cover;" alt="Aperçu">

                                    <div id="photoModalPlaceholder"
                                        class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted fw-bold fs-2 {{ $photoExiste ? 'd-none' : '' }}">
                                        {{ $initiales ?: '?' }}
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 text-start">
                                <label for="photoInput" class="form-label fw-semibold text-dark fs-7">
                                    Sélectionner une nouvelle photo
                                </label>
                                <input type="file" class="form-control" id="photoInput" name="photo"
                                    accept="image/jpeg,image/png,image/jpg" required>
                                <div class="form-text fs-8 text-muted">Formats autorisés : JPG, PNG. Taille maximale :
                                    2 Mo.</div>
                            </div>
                        </div>

                        <div class="modal-footer bg-light border-0">
                            <button type="button" class="btn btn-outline-secondary px-3 py-2 rounded-3 fs-7"
                                data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn rh-btn-gold px-4 py-2 rounded-3 fs-7">
                                <i class="bx bx-upload me-1"></i> Enregistrer
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        {{-- STATS --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-badge-check fs-4"></i></div>
                        <div>
                            <div class="text-muted fs-7">Matricule</div>
                            <div class="fw-bold text-dark">{{ $agent->matricule ?? '--' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-calendar-check fs-4"></i></div>
                        <div>
                            <div class="text-muted fs-7">Ancienneté</div>
                            <div class="fw-bold text-dark">{{ $anciennete ?: '--' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-buildings fs-4"></i></div>
                        <div>
                            <div class="text-muted fs-7">Service</div>
                            <div class="fw-bold text-dark text-truncate" style="max-width: 140px;"
                                title="{{ $affectationActuelle?->service?->libelle }}">
                                {{ $affectationActuelle?->service?->libelle ?? '--' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-calendar-event fs-4"></i></div>
                        <div>
                            <div class="text-muted fs-7">Date d'embauche</div>
                            <div class="fw-bold text-dark">{{ $formaterDate($contratActuel->date_debut ?? null) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- À PROPOS --}}
        <div class="card rh-card mb-4">
            <div class="card-header rh-card-header">
                <h6><i class="bx bx-message-square-detail me-2"></i> À propos de moi</h6>
            </div>
            <div class="card-body">
                <p class="mb-0 text-secondary fs-7 lh-lg">
                    {{ $agent->about_me ?? 'Aucune description disponible.' }}
                </p>
            </div>
        </div>

        <div class="row g-4">

            {{-- COLONNE GAUCHE --}}
            <div class="col-lg-4">

                {{-- IDENTITE --}}
                <div class="card rh-card mb-4">
                    <div class="card-header rh-card-header">
                        <h6><i class="bx bx-user-circle me-2"></i> Identité</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Sexe</span>
                            <span class="fw-semibold text-dark fs-7">
                                {{ $agent->sexe === 'M' ? 'Masculin' : ($agent->sexe === 'F' ? 'Féminin' : '-') }}
                            </span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Date de naissance</span>
                            <span class="fw-semibold text-dark fs-7">{{ $formaterDate($agent->date_naissance) }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Lieu de naissance</span>
                            <span class="fw-semibold text-dark fs-7">{{ $agent->lieu_naissance ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Nationalité</span>
                            <span class="fw-semibold text-dark fs-7">{{ $agent->nationalite ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Situation familiale</span>
                            <span class="fw-semibold text-dark fs-7">{{ $agent->situation_familiale ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Identifiant</span>
                            <span class="fw-semibold text-dark fs-7">{{ $agent->identifiant_agent ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- CONTACT --}}
                <div class="card rh-card mb-4">
                    <div class="card-header rh-card-header">
                        <h6><i class="bx bx-phone me-2"></i> Contact</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Tél. professionnel</span>
                            <span class="fw-semibold text-dark fs-7">{{ $contact?->telephone_pro ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Tél. personnel</span>
                            <span class="fw-semibold text-dark fs-7">{{ $contact?->telephone_perso ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">WhatsApp</span>
                            <span class="fw-semibold text-dark fs-7">{{ $contact?->whatsapp ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Email pro</span>
                            <span class="fw-semibold text-dark fs-7 text-truncate" style="max-width: 180px;"
                                title="{{ $contact?->email_pro }}">{{ $contact?->email_pro ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Email perso</span>
                            <span class="fw-semibold text-dark fs-7 text-truncate" style="max-width: 180px;"
                                title="{{ $contact?->email_perso }}">{{ $contact?->email_perso ?? '-' }}</span>
                        </div>
                        <div class="rh-info-row">
                            <span class="text-muted fs-7">Adresse</span>
                            <span class="text-end fw-semibold text-dark fs-7">
                                {{ $contact?->adresse ?? '-' }}
                                @if ($contact?->ville || $contact?->commune)
                                    <br>
                                    <small class="text-muted fw-normal">{{ $contact?->commune }}
                                        {{ $contact?->ville }}</small>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                {{-- URGENCE --}}
                <div class="card rh-card mb-4 border-danger-subtle">
                    <div class="card-header rh-card-header bg-danger-subtle border-danger-subtle">
                        <h6 class="text-danger"><i class="bx bx-error-circle me-2"></i> Contact d'urgence</h6>
                    </div>
                    <div class="card-body py-2">
                        @if ($urgence)
                            <div class="rh-info-row">
                                <span class="text-muted fs-7">Nom</span>
                                <span class="fw-semibold text-dark fs-7">{{ $urgence->nom }}</span>
                            </div>
                            <div class="rh-info-row">
                                <span class="text-muted fs-7">Téléphone</span>
                                <span class="fw-semibold text-dark fs-7">{{ $urgence->telephone ?? '-' }}</span>
                            </div>
                            <div class="rh-info-row">
                                <span class="text-muted fs-7">Lien de parenté</span>
                                <span class="fw-semibold text-dark fs-7">{{ $urgence->lien_parente ?? '-' }}</span>
                            </div>
                            <div class="rh-info-row">
                                <span class="text-muted fs-7">Adresse</span>
                                <span class="fw-semibold text-dark fs-7">{{ $urgence->adresse ?? '-' }}</span>
                            </div>
                        @else
                            <p class="text-muted mb-0 fs-7 py-2">Aucun contact d'urgence renseigné.</p>
                        @endif
                    </div>
                </div>

            </div>

            {{-- COLONNE DROITE --}}
            <div class="col-lg-8">

                {{-- AFFECTATION --}}
                <div class="card rh-card mb-4">
                    <div class="card-header rh-card-header">
                        <h6><i class="bx bx-buildings me-2"></i> Affectation actuelle</h6>
                    </div>
                    <div class="card-body">
                        @if ($affectationActuelle)
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Direction</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $affectationActuelle->direction?->libelle ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Département</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $affectationActuelle->departement?->libelle ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Service</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $affectationActuelle->service?->libelle ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Poste</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $affectationActuelle->poste?->libelle ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Supérieur hiérarchique</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            @if ($affectationActuelle->superviseur)
                                                {{ $affectationActuelle->superviseur->nom }}
                                                {{ $affectationActuelle->superviseur->prenom }}
                                            @else
                                                -
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Date de début</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $formaterDate($affectationActuelle->date_debut ?? null) }}</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-muted mb-0 fs-7 py-2">Aucune affectation active.</p>
                        @endif
                    </div>
                </div>

                {{-- CONTRAT --}}
                <div class="card rh-card mb-4">
                    <div class="card-header rh-card-header">
                        <h6><i class="bx bx-file me-2"></i> Contrat &amp; habilitation</h6>
                    </div>
                    <div class="card-body">
                        @if ($contratActuel)
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Type de contrat</p>
                                        <p class="mb-0">
                                            <span
                                                class="badge rh-badge-primary px-3 py-1 fs-7">{{ strtoupper($contratActuel->type_contrat) }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Référence</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">{{ $contratActuel->reference ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Date de début</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $formaterDate($contratActuel->date_debut ?? null) }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-2 bg-light-subtle">
                                        <p class="mb-1 text-muted fs-7">Date de fin</p>
                                        <p class="fw-semibold text-dark mb-0 fs-7">
                                            {{ $formaterDate($contratActuel->date_fin ?? null) !== '--' ? $formaterDate($contratActuel->date_fin) : 'CDI' }}
                                        </p>
                                    </div>
                                </div>
                                @if ($agent->habilitation)
                                    <div class="col-sm-6">
                                        <div class="p-2 border rounded-2 bg-light-subtle">
                                            <p class="mb-1 text-muted fs-7">Carte professionnelle</p>
                                            <p class="fw-semibold text-dark mb-0 fs-7">
                                                {{ $agent->habilitation->numero_carte_professionnelle ?? '-' }}
                                                @if (!empty($agent->habilitation->expiration_carte))
                                                    <br><small class="text-muted fw-normal">Expire le
                                                        {{ $formaterDate($agent->habilitation->expiration_carte) }}</small>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="p-2 border rounded-2 bg-light-subtle">
                                            <p class="mb-1 text-muted fs-7">Visite médicale</p>
                                            <p class="fw-semibold text-dark mb-0 fs-7">
                                                {{ $formaterDate($agent->habilitation->derniere_visite_medicale ?? null) }}
                                                @if (!empty($agent->habilitation->prochaine_visite_medicale))
                                                    <br><small class="text-muted fw-normal">Prochaine le
                                                        {{ $formaterDate($agent->habilitation->prochaine_visite_medicale) }}</small>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-muted mb-0 fs-7 py-2">Aucun contrat actif.</p>
                        @endif
                    </div>
                </div>

                {{-- ============================================================
                    HISTORIQUE DE CARRIÈRE — VERSION PREMIUM
                ============================================================ --}}
                <div class="card rh-card mb-4" id="historiqueCarriere">
                    <div class="card-body">

                        {{-- En-tête premium --}}
                        <div class="career-header-premium">
                            <div class="career-header-icon">
                                <i class="bx bx-trending-up"></i>
                            </div>
                            <div class="career-header-text">
                                <h5 class="career-header-title">Historique de carrière</h5>
                                <p class="career-header-subtitle">Parcours et évolutions enregistrés</p>
                            </div>
                            @if ($historiqueCarriere->isNotEmpty())
                                <div class="career-header-count">
                                    {{ $historiqueCarriere->count() }}
                                    {{ $historiqueCarriere->count() > 1 ? 'évolutions' : 'évolution' }}
                                </div>
                            @endif
                        </div>

                        {{-- Timeline --}}
                        @if ($historiqueCarriere->isEmpty())
                            <div class="career-empty">
                                <div class="career-empty-icon">
                                    <i class="bx bx-history"></i>
                                </div>
                                <div class="career-empty-title">Aucune évolution enregistrée</div>
                                <p class="career-empty-text">
                                    Les évolutions de carrière de cet agent apparaîtront ici.
                                </p>
                            </div>
                        @else
                            <div class="career-timeline">
                                @foreach ($historiqueCarriere as $carriere)
                                    @php
                                        $icone =
                                            $iconesCarriere[$carriere->type_carriere] ?? 'bx-star';
                                        $label =
                                            $labelsCarriere[$carriere->type_carriere] ??
                                            ucfirst(str_replace('_', ' ', $carriere->type_carriere));
                                        $typeClass = 'type-' . $carriere->type_carriere;
                                    @endphp

                                    <div class="career-timeline-item">
                                        <div class="career-timeline-dot {{ $typeClass }}">
                                            <i class="bx {{ $icone }}"></i>
                                        </div>

                                        <div class="career-timeline-card">
                                            <div class="career-card-head">
                                                <h6 class="career-card-title">
                                                    {{ $label }}
                                                    @if ($loop->first)
                                                        <span class="title-badge">Récent</span>
                                                    @endif
                                                </h6>
                                                <span class="career-card-date">
                                                    <i class="bx bx-calendar"></i>
                                                    {{ $formaterDate($carriere->date_effet) }}
                                                </span>
                                            </div>

                                            <div class="career-card-details">
                                                @if ($carriere->direction)
                                                    <div class="career-detail-chip">
                                                        <div class="chip-icon">
                                                            <i class="bx bx-buildings"></i>
                                                        </div>
                                                        <div class="chip-content">
                                                            <span class="chip-label">Direction</span>
                                                            <span class="chip-value"
                                                                title="{{ $carriere->direction->libelle }}">
                                                                {{ $carriere->direction->libelle }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($carriere->departement)
                                                    <div class="career-detail-chip">
                                                        <div class="chip-icon">
                                                            <i class="bx bx-sitemap"></i>
                                                        </div>
                                                        <div class="chip-content">
                                                            <span class="chip-label">Département</span>
                                                            <span class="chip-value"
                                                                title="{{ $carriere->departement->libelle }}">
                                                                {{ $carriere->departement->libelle }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($carriere->service)
                                                    <div class="career-detail-chip">
                                                        <div class="chip-icon">
                                                            <i class="bx bx-purchase-tag"></i>
                                                        </div>
                                                        <div class="chip-content">
                                                            <span class="chip-label">Service</span>
                                                            <span class="chip-value"
                                                                title="{{ $carriere->service->libelle }}">
                                                                {{ $carriere->service->libelle }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($carriere->poste)
                                                    <div class="career-detail-chip">
                                                        <div class="chip-icon">
                                                            <i class="bx bx-briefcase"></i>
                                                        </div>
                                                        <div class="chip-content">
                                                            <span class="chip-label">Poste</span>
                                                            <span class="chip-value"
                                                                title="{{ $carriere->poste->libelle }}">
                                                                {{ $carriere->poste->libelle }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($carriere->statut)
                                                    <div class="career-detail-chip">
                                                        <div class="chip-icon">
                                                            <i class="bx bx-check-circle"></i>
                                                        </div>
                                                        <div class="chip-content">
                                                            <span class="chip-label">Statut</span>
                                                            <span class="chip-value">{{ $carriere->statut }}</span>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($carriere->role)
                                                    <div class="career-detail-chip">
                                                        <div class="chip-icon">
                                                            <i class="bx bx-user-badge"></i>
                                                        </div>
                                                        <div class="chip-content">
                                                            <span class="chip-label">Rôle</span>
                                                            <span class="chip-value">{{ $carriere->role->name }}</span>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>

                                            @if ($carriere->commentaire)
                                                <div class="career-card-comment">
                                                    <i class="bx bx-comment-detail"></i>
                                                    <div>{{ $carriere->commentaire }}</div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                    </div>
                </div>

                {{-- HISTORIQUE AFFECTATIONS --}}
                @if (($showHistorique ?? $isAdminView) && $agent->affectations->count() > 1)
                    <div class="card rh-card mb-4">
                        <div class="card-header rh-card-header">
                            <h6><i class="bx bx-history me-2"></i> Historique des affectations</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table rh-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-3">Direction</th>
                                            <th>Poste</th>
                                            <th>Début</th>
                                            <th class="pe-3">Fin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($agent->affectations as $affectation)
                                            <tr>
                                                <td class="ps-3 fw-semibold text-dark fs-7">
                                                    {{ $affectation->direction?->libelle ?? '-' }}</td>
                                                <td class="fs-7">{{ $affectation->poste?->libelle ?? '-' }}</td>
                                                <td class="fs-7">{{ $formaterDate($affectation->date_debut ?? null) }}
                                                </td>
                                                <td class="pe-3 fs-7">
                                                    @if ($affectation->date_fin)
                                                        {{ $formaterDate($affectation->date_fin) }}
                                                    @else
                                                        <span
                                                            class="badge rh-badge-secondary rounded-pill px-2 py-1 fs-8">En
                                                            cours</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- HISTORIQUE CONTRATS --}}
                @if (($showHistorique ?? $isAdminView) && $agent->contrats->count() > 1)
                    <div class="card rh-card mb-4">
                        <div class="card-header rh-card-header">
                            <h6><i class="bx bx-history me-2"></i> Historique des contrats</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table rh-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-3">Type</th>
                                            <th>Référence</th>
                                            <th>Début</th>
                                            <th>Fin</th>
                                            <th class="pe-3">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($agent->contrats as $contrat)
                                            <tr>
                                                <td class="ps-3">
                                                    <span
                                                        class="badge rh-badge-primary rounded-1">{{ strtoupper($contrat->type_contrat) }}</span>
                                                </td>
                                                <td class="fs-7">{{ $contrat->reference ?? '-' }}</td>
                                                <td class="fs-7">{{ $formaterDate($contrat->date_debut ?? null) }}</td>
                                                <td class="fs-7">
                                                    {{ $formaterDate($contrat->date_fin ?? null) !== '--' ? $formaterDate($contrat->date_fin) : 'CDI' }}
                                                </td>
                                                <td class="pe-3 fs-7">
                                                    @if ($contrat->statut === 'actif')
                                                        <span
                                                            class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">Actif</span>
                                                    @else
                                                        <span
                                                            class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2 py-1">{{ ucfirst($contrat->statut ?? '-') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- CONNEXIONS --}}
                @if ($isAdminView && $agent->connexions->isNotEmpty())
                    <div class="card rh-card mb-4">
                        <div class="card-header rh-card-header">
                            <h6><i class="bx bx-log-in-circle me-2"></i> Connexions récentes</h6>
                        </div>
                        <div class="card-body py-2">
                            @foreach ($agent->connexions as $connexion)
                                <div class="rh-info-row">
                                    <span class="fs-7 text-dark">
                                        <i class="bx bx-time me-1" style="color: var(--rh-primary);"></i>
                                        {{ optional($connexion->created_at)->format('d/m/Y H:i') ?? '-' }}
                                    </span>
                                    <span
                                        class="text-muted fs-7 font-monospace">{{ $connexion->ip_address ?? ($connexion->adresse_ip ?? '-') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

        </div>

    </div>

    {{-- MODALES --}}
    @include('modale._modal_modifier_agent_admin_form', [
        'agent' => $agent,
        'modalId' => $modalId,
    ])

    @if (!$isAdminView)
        @include('modale._modale_update_photo')
    @endif

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById("wrapper");
            var toggleButton = document.getElementById("toggle-menu");
            if (el && toggleButton) {
                toggleButton.onclick = function() {
                    el.classList.toggle("toggled");
                };
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const photoInput = document.getElementById('photoInput');
            const photoPreview = document.getElementById('photoModalPreview');
            const photoPlaceholder = document.getElementById('photoModalPlaceholder');

            if (photoInput) {
                photoInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            photoPreview.src = e.target.result;
                            photoPreview.classList.remove('d-none');
                            if (photoPlaceholder) {
                                photoPlaceholder.classList.add('d-none');
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });

        /* ============================================================
           TOAST
        ============================================================ */
        window.showToast = function(message, type = 'success', title = null, duration = 5000) {
            const container = document.getElementById('toastContainer');
            if (!container) return;

            const icons = {
                success: 'bx bx-check-circle',
                error: 'bx bx-error-circle',
                warning: 'bx bx-error',
                info: 'bx bx-info-circle',
            };

            const titles = {
                success: title || 'Succès',
                error: title || 'Erreur',
                warning: title || 'Attention',
                info: title || 'Information',
            };

            const toast = document.createElement('div');
            toast.className = `yako-toast toast-${type}`;
            toast.innerHTML = `
                <div class="yako-toast-header">
                    <div class="yako-toast-icon">
                        <i class="${icons[type] || icons.info}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="yako-toast-title">${titles[type]}</div>
                        <div class="yako-toast-message">${message}</div>
                    </div>
                    <button type="button" class="yako-toast-close" aria-label="Fermer">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
            `;

            container.appendChild(toast);

            toast.querySelector('.yako-toast-close').addEventListener('click', function() {
                fermerToast(toast);
            });

            if (duration > 0) {
                setTimeout(() => fermerToast(toast), duration);
            }
        };

        function fermerToast(toast) {
            if (!toast || toast.classList.contains('hiding')) return;
            toast.classList.add('hiding');
            setTimeout(() => toast.remove(), 300);
        }

        /* ============================================================
           FLASH LARAVEL
        ============================================================ */
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                showToast(@json(session('success')), 'success', 'Bien reçu !', 6000);
            @endif

            @if (session('error'))
                showToast(@json(session('error')), 'error', 'Erreur', 7000);
            @endif

            @if (session('warning'))
                showToast(@json(session('warning')), 'warning', 'Attention', 6000);
            @endif

            @if (session('info'))
                showToast(@json(session('info')), 'info', 'Information', 5000);
            @endif
        });

        /* ============================================================
           SCROLL VERS L'HISTORIQUE APRÈS MISE À JOUR
        ============================================================ */
        @if (session('career_updated'))
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(() => {
                    const historique = document.getElementById('historiqueCarriere');
                    if (historique) {
                        historique.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }, 800);
            });
        @endif
    </script>
@endpush