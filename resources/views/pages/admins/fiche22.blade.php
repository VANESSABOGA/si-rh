@extends('layouts.main')

@section('content')

    {{-- ========================================================================
    CSS — Charte RH YAKO (#033f1f / #F9B233) — Style fiche2
========================================================================= --}}
    {{-- <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-light: rgba(3, 63, 31, 0.06);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-card-radius: 12px;
            --rh-border: #e2e8f0;
            --rh-muted: #64748b;
            --rh-text: #1e293b;
        }

        .rh-page {
            background: #f7f9f8;
            min-height: 100vh;
        }

        .rh-page-title {
            color: var(--rh-primary);
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        /* ---------- HERO (style fiche2) ---------- */
        .rh-hero {
            position: relative;
            border-radius: var(--rh-card-radius);
            overflow: hidden;
            background: var(--rh-primary);
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
        }

        .rh-hero-cover {
            height: 90px;
            background: rgba(2, 43, 21, 0.9);
            position: relative;
        }

        .rh-hero-cover::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 30px solid rgba(249, 178, 51, 0.08);
            border-radius: 50%;
            right: -60px;
            top: -100px;
        }

        .rh-hero-body {
            margin-top: -50px;
            padding: 0 1.5rem 1.5rem;
            position: relative;
        }

        .rh-avatar-wrap {
            position: relative;
            flex-shrink: 0;
        }

        .rh-avatar-frame {
            width: 100px;
            height: 100px;
            border: 4px solid #ffffff;
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
            background-color: #ffffff;
        }

        .rh-avatar-placeholder {
            width: 100%;
            height: 100%;
            background: rgba(249, 178, 51, 0.15);
            color: var(--rh-gold);
            font-weight: 700;
            border: 2px solid var(--rh-gold);
            font-size: 1.75rem;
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
            border-radius: 50%;
            transition: transform .2s, background-color .2s;
        }

        .rh-avatar-edit:hover {
            transform: scale(1.08);
            background-color: var(--rh-gold-hover);
            color: var(--rh-primary);
        }

        .rh-hero-title {
            color: #fff;
            font-weight: 700;
            font-size: 1.35rem;
            margin: 0;
        }

        /* ---------- STATS RAPIDES ---------- */
        .rh-stat-card {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: var(--rh-card-radius);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: transform .2s, box-shadow .2s;
        }

        .rh-stat-card:hover {
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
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

        /* ---------- CARDS ---------- */
        .rh-card {
            background: #ffffff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-card-radius);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            overflow: hidden;
            height: 100%;
        }

        .rh-card-header {
            background-color: #f8fafc;
            border-bottom: 1px solid var(--rh-border);
            padding: .85rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .rh-card-header h6 {
            color: var(--rh-primary);
            font-weight: 700;
            text-transform: uppercase;
            font-size: .8rem;
            letter-spacing: .05em;
            display: flex;
            align-items: center;
            margin: 0;
        }

        .rh-card-header h6 i {
            color: var(--rh-gold);
            font-size: 1.15rem;
            margin-right: .4rem;
        }

        /* .rh-info-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: .65rem 0;
                border-bottom: 1px dashed var(--rh-border);
                gap: 1rem;
            } */

        .rh-info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: .65rem .75rem;
            border-bottom: 1px dashed var(--rh-border);
            gap: 1rem;
        }

        .rh-info-row:last-child {
            border-bottom: none;
        }

        .rh-info-row .label {
            color: var(--rh-muted);
            font-size: .8rem;
            flex-shrink: 0;
        }

        .rh-info-row .value {
            color: var(--rh-text);
            font-weight: 600;
            font-size: .85rem;
            text-align: right;
            word-break: break-word;
        }

        /* ---------- BADGES & BOUTONS ---------- */
        .rh-badge {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            padding: .3rem .7rem;
            border-radius: 50rem;
            font-size: .72rem;
            font-weight: 600;
        }

        .rh-badge-primary {
            background: var(--rh-primary);
            color: #fff;
        }

        .rh-badge-gold {
            background: var(--rh-gold);
            color: var(--rh-primary);
        }

        .rh-badge-soft {
            background: var(--rh-primary-light);
            color: var(--rh-primary);
        }

        .rh-badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .rh-badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .rh-badge-warn {
            background: #fef3c7;
            color: #92400e;
        }

        .rh-badge-info {
            background: #dbeafe;
            color: #1e40af;
        }

        .rh-badge-muted {
            background: #f1f5f9;
            color: #475569;
        }

        .rh-btn-gold {
            background-color: var(--rh-gold);
            color: var(--rh-primary);
            border: 1px solid var(--rh-gold);
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all .2s;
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
            border-radius: 10px;
            transition: all .2s;
        }

        .rh-btn-light:hover {
            background-color: rgba(255, 255, 255, 0.25);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.5);
        }

        .rh-btn-soft {
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            border: 1px solid transparent;
            font-weight: 600;
            border-radius: 10px;
            transition: all .2s;
        }

        .rh-btn-soft:hover {
            background: var(--rh-primary);
            color: #fff;
        }

        /* ---------- NAVIGATION ONGLETS ---------- */
        .rh-tabs {
            position: sticky;
            top: 60px;
            z-index: 50;
            background: #fff;
            border-bottom: 1px solid var(--rh-border);
            border-radius: var(--rh-card-radius) var(--rh-card-radius) 0 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            overflow-x: auto;
            margin-bottom: 1.5rem;
        }

        .rh-tabs .nav {
            flex-wrap: nowrap;
        }

        .rh-tabs .nav-link {
            color: var(--rh-muted);
            font-weight: 600;
            font-size: .85rem;
            padding: .95rem 1.2rem;
            border: none;
            border-bottom: 3px solid transparent;
            border-radius: 0;
            white-space: nowrap;
            transition: .2s;
        }

        .rh-tabs .nav-link:hover {
            color: var(--rh-primary);
        }

        .rh-tabs .nav-link.active {
            color: var(--rh-primary);
            border-bottom-color: var(--rh-gold);
            background: transparent;
        }

        .rh-tabs .nav-link i {
            margin-right: .35rem;
            font-size: 1rem;
        }

        /* ---------- TABLEAUX ---------- */
        .rh-table {
            margin: 0;
        }

        .rh-table thead th {
            background-color: #f1f5f9;
            color: var(--rh-primary);
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            font-weight: 700;
            border-bottom: 2px solid #cbd5e1;
            padding: .85rem 1rem;
            white-space: nowrap;
        }

        .rh-table tbody td {
            padding: .85rem 1rem;
            vertical-align: middle;
            font-size: .85rem;
            color: var(--rh-text);
            border-color: #f1f5f9;
        }

        .rh-table tbody tr:hover {
            background: #fafcfb;
        }

        /* ---------- TIMELINE ---------- */
        .rh-timeline {
            position: relative;
            padding-left: 2rem;
        }

        .rh-timeline::before {
            content: "";
            position: absolute;
            left: 10px;
            top: 8px;
            bottom: 8px;
            width: 2px;
            background: var(--rh-gold);
        }

        .rh-timeline-item {
            position: relative;
            padding-bottom: 1.4rem;
        }

        .rh-timeline-item:last-child {
            padding-bottom: 0;
        }

        .rh-timeline-item::before {
            content: "";
            position: absolute;
            left: -1.5rem;
            top: .35rem;
            width: 14px;
            height: 14px;
            background: var(--rh-gold);
            border: 3px solid #fff;
            border-radius: 50%;
            box-shadow: 0 0 0 2px rgba(249, 178, 51, .3);
        }

        .rh-timeline-date {
            font-size: .72rem;
            color: var(--rh-muted);
            font-weight: 600;
        }

        .rh-timeline-title {
            font-weight: 700;
            color: var(--rh-text);
            font-size: .9rem;
            margin: .15rem 0;
        }

        /* ---------- CONSENTEMENTS ---------- */
        .rh-consent-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: .6rem 0;
            border-bottom: 1px dashed var(--rh-border);
            gap: 1rem;
        }

        .rh-consent-row:last-child {
            border-bottom: none;
        }

        .rh-consent-label {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .8rem;
            color: #475569;
        }

        .rh-consent-label i {
            font-size: 1rem;
        }

        .rh-consent-status {
            font-size: .72rem;
            font-weight: 600;
            padding: .25rem .65rem;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: .25rem;
        }

        .rh-consent-status.ok {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
            border: 1px solid rgba(25, 135, 84, 0.25);
        }

        .rh-consent-status.ko {
            background-color: rgba(220, 53, 69, 0.08);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .rh-consent-date {
            display: block;
            font-size: .68rem;
            color: #94a3b8;
            font-weight: 400;
            margin-top: .15rem;
        }

        /* ---------- PROGRESS ---------- */
        .rh-consent-progress {
            height: 6px;
            border-radius: 3px;
            background: rgba(255, 255, 255, .15);
            overflow: hidden;
            margin-top: .35rem;
        }

        .rh-consent-progress-bar {
            height: 100%;
            background: var(--rh-gold);
            transition: width .6s ease;
        }

        /* ---------- BADGE CONFORMITÉ ---------- */
        .rh-badge-conformite {
            background-color: rgba(25, 135, 84, 0.15);
            color: #d1fae5;
            border: 1px solid rgba(25, 135, 84, 0.4);
            font-size: .72rem;
            padding: .3rem .7rem;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-weight: 600;
        }

        .rh-badge-conformite.ko {
            background-color: rgba(249, 178, 51, 0.15);
            color: #fef3c7;
            border-color: rgba(249, 178, 51, 0.4);
        }

        /* ---------- EMPTY STATE ---------- */
        .rh-empty {
            text-align: center;
            padding: 2rem 1rem;
            color: var(--rh-muted);
        }

        .rh-empty i {
            font-size: 2.5rem;
            color: #cbd5e1;
            display: block;
            margin-bottom: .5rem;
        }

        .rh-empty p {
            margin: 0;
            font-size: .85rem;
        }

        /* ---------- URGENCE ---------- */
        .rh-urgence-card {
            border-left: 4px solid #dc3545;
        }

        .rh-urgence-card .rh-card-header {
            background: #fef2f2;
            border-color: #fecaca;
        }

        /* .rh-urgence-card .rh-card-header h6 {
                color: #991b1b;
            } */

        /* .rh-urgence-card .rh-card-header h6 i {
                color: #dc3545;
            } */

        /* ---------- HERO ACTIONS ---------- */
        .rh-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            align-items: center;
        }

        .rh-hero-actions .btn {
            border-radius: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .rh-hero-actions .dropdown-menu {
            padding: .4rem;
            border: 1px solid var(--rh-border);
            border-radius: 12px;
            min-width: 220px;
            box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
        }

        .rh-hero-actions .dropdown-item {
            border-radius: 8px;
            padding: .6rem .8rem;
            font-size: .88rem;
            font-weight: 500;
            color: var(--rh-text);
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .rh-hero-actions .dropdown-item:hover {
            background-color: var(--rh-primary-light);
            color: var(--rh-primary);
        }

        .rh-hero-actions .dropdown-item i {
            color: var(--rh-primary);
            font-size: 1.05rem;
        }

        /* ---------- UTILITAIRE ---------- */
        .min-width-0 {
            min-width: 0;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 991px) {
            .rh-hero-body {
                margin-top: 0;
                padding: 1.25rem;
                text-align: center;
            }

            .rh-hero-title {
                font-size: 1.2rem;
                justify-content: center !important;
            }

            .rh-hero-actions {
                justify-content: center;
                width: 100%;
            }

            .rh-tabs {
                top: 0;
            }
        }

        @media (max-width: 575px) {
            .rh-avatar-frame {
                width: 84px;
                height: 84px;
            }

            .rh-avatar-placeholder {
                font-size: 1.4rem;
            }

            .rh-hero-title {
                font-size: 1.05rem;
            }

            .rh-hero-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .rh-hero-actions .btn {
                justify-content: center;
            }
        }
    </style> --}}

<style>
    :root {
        --rh-primary: #033f1f;
        --rh-primary-dark: #012411;
        --rh-primary-light: rgba(3, 63, 31, 0.06);
        --rh-gold: #F9B233;
        --rh-gold-hover: #e09d20;
        --rh-card-radius: 12px;
        --rh-border: #e2e8f0;
        --rh-muted: #64748b;
        --rh-text: #1e293b;
    }

    /* ---------- PAGE ---------- */
    .rh-page {
        background: #f7f9f8;
        min-height: 100vh;
    }

    .rh-page-title {
        color: var(--rh-primary);
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    /* ---------- HERO ---------- */
    .rh-hero {
        position: relative;
        border-radius: var(--rh-card-radius);
        overflow: hidden;
        background: var(--rh-primary);
        box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
    }

    .rh-hero-cover {
        height: 90px;
        background: rgba(2, 43, 21, 0.9);
        position: relative;
    }

    .rh-hero-cover::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border: 30px solid rgba(249, 178, 51, 0.08);
        border-radius: 50%;
        right: -60px;
        top: -100px;
    }

    .rh-hero-body {
        margin-top: -50px;
        padding: 0 1.5rem 1.5rem;
        position: relative;
    }

    .rh-avatar-wrap {
        position: relative;
        flex-shrink: 0;
    }

    .rh-avatar-frame {
        width: 100px;
        height: 100px;
        border: 4px solid #ffffff;
        box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
        background-color: #ffffff;
    }

    .rh-avatar-placeholder {
        width: 100%;
        height: 100%;
        background: rgba(249, 178, 51, 0.15);
        color: var(--rh-gold);
        font-weight: 700;
        border: 2px solid var(--rh-gold);
        font-size: 1.75rem;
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
        border-radius: 50%;
        transition: transform .2s, background-color .2s;
    }

    .rh-avatar-edit:hover {
        transform: scale(1.08);
        background-color: var(--rh-gold-hover);
        color: var(--rh-primary);
    }

    .rh-hero-title {
        color: #fff;
        font-weight: 700;
        font-size: 1.35rem;
        margin: 0;
    }

    /* ---------- STATS RAPIDES ---------- */
    .rh-stat-card {
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: var(--rh-card-radius);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        transition: transform .2s, box-shadow .2s;
    }

    .rh-stat-card:hover {
        box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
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

    /* ---------- CARDS ---------- */
    .rh-card {
        background: #ffffff;
        border: 1px solid var(--rh-border);
        border-radius: var(--rh-card-radius);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        overflow: hidden;
        height: 100%;
    }

    .rh-card-header {
        background-color: #f8fafc;
        border-bottom: 1px solid var(--rh-border);
        padding: .85rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .rh-card-header h6 {
        color: var(--rh-primary);
        font-weight: 700;
        text-transform: uppercase;
        font-size: .8rem;
        letter-spacing: .05em;
        display: flex;
        align-items: center;
        margin: 0;
    }

    .rh-card-header h6 i {
        color: var(--rh-gold);
        font-size: 1.15rem;
        margin-right: .4rem;
    }

    /* ---------- CONTENU DES CARDS ---------- */
    .rh-card .card-body {
        padding: 1rem 1.25rem;
    }

    /* ---------- LIGNES D'INFORMATIONS ---------- */
    .rh-info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: .8rem 0;
        border-bottom: 1px dashed var(--rh-border);
        gap: 1rem;
        min-width: 0;
    }

    .rh-info-row:last-child {
        border-bottom: none;
    }

    .rh-info-row .label {
        color: var(--rh-muted);
        font-size: .8rem;
        font-weight: 500;
        flex: 0 0 42%;
        min-width: 0;
    }

    .rh-info-row .value {
        color: var(--rh-text);
        font-weight: 600;
        font-size: .85rem;
        text-align: right;
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .rh-info-row .value a {
        color: inherit;
        text-decoration: none;
    }

    .rh-info-row .value a:hover {
        color: var(--rh-primary);
    }

    /* ---------- BADGES ---------- */
    .rh-badge {
        display: inline-flex;
        align-items: center;
        gap: .25rem;
        padding: .3rem .7rem;
        border-radius: 50rem;
        font-size: .72rem;
        font-weight: 600;
    }

    .rh-badge-primary {
        background: var(--rh-primary);
        color: #fff;
    }

    .rh-badge-gold {
        background: var(--rh-gold);
        color: var(--rh-primary);
    }

    .rh-badge-soft {
        background: var(--rh-primary-light);
        color: var(--rh-primary);
    }

    .rh-badge-success {
        background: #d1fae5;
        color: #065f46;
    }

    .rh-badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .rh-badge-warn {
        background: #fef3c7;
        color: #92400e;
    }

    .rh-badge-info {
        background: #dbeafe;
        color: #1e40af;
    }

    .rh-badge-muted {
        background: #f1f5f9;
        color: #475569;
    }

    /* ---------- BOUTONS ---------- */
    .rh-btn-gold {
        background-color: var(--rh-gold);
        color: var(--rh-primary);
        border: 1px solid var(--rh-gold);
        font-weight: 600;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        transition: all .2s;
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
        border-radius: 10px;
        transition: all .2s;
    }

    .rh-btn-light:hover {
        background-color: rgba(255, 255, 255, 0.25);
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.5);
    }

    .rh-btn-soft {
        background: var(--rh-primary-light);
        color: var(--rh-primary);
        border: 1px solid transparent;
        font-weight: 600;
        border-radius: 10px;
        transition: all .2s;
    }

    .rh-btn-soft:hover {
        background: var(--rh-primary);
        color: #fff;
    }

    /* ---------- NAVIGATION ONGLETS ---------- */
    .rh-tabs {
        position: sticky;
        top: 60px;
        z-index: 50;
        background: #fff;
        border-bottom: 1px solid var(--rh-border);
        border-radius: var(--rh-card-radius) var(--rh-card-radius) 0 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        overflow-x: auto;
        margin-bottom: 1.5rem;
    }

    .rh-tabs .nav {
        flex-wrap: nowrap;
    }

    .rh-tabs .nav-link {
        color: var(--rh-muted);
        font-weight: 600;
        font-size: .85rem;
        padding: .95rem 1.2rem;
        border: none;
        border-bottom: 3px solid transparent;
        border-radius: 0;
        white-space: nowrap;
        transition: .2s;
    }

    .rh-tabs .nav-link:hover {
        color: var(--rh-primary);
    }

    .rh-tabs .nav-link.active {
        color: var(--rh-primary);
        border-bottom-color: var(--rh-gold);
        background: transparent;
    }

    .rh-tabs .nav-link i {
        margin-right: .35rem;
        font-size: 1rem;
    }

    /* ---------- TABLEAUX ---------- */
    .rh-table {
        margin: 0;
    }

    .rh-table thead th {
        background-color: #f1f5f9;
        color: var(--rh-primary);
        font-size: .75rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-weight: 700;
        border-bottom: 2px solid #cbd5e1;
        padding: .85rem 1rem;
        white-space: nowrap;
    }

    .rh-table tbody td {
        padding: .85rem 1rem;
        vertical-align: middle;
        font-size: .85rem;
        color: var(--rh-text);
        border-color: #f1f5f9;
    }

    .rh-table tbody tr:hover {
        background: #fafcfb;
    }

    /* ---------- TIMELINE ---------- */
    .rh-timeline {
        position: relative;
        padding-left: 2rem;
    }

    .rh-timeline::before {
        content: "";
        position: absolute;
        left: 10px;
        top: 8px;
        bottom: 8px;
        width: 2px;
        background: var(--rh-gold);
    }

    .rh-timeline-item {
        position: relative;
        padding-bottom: 1.4rem;
    }

    .rh-timeline-item:last-child {
        padding-bottom: 0;
    }

    .rh-timeline-item::before {
        content: "";
        position: absolute;
        left: -1.5rem;
        top: .35rem;
        width: 14px;
        height: 14px;
        background: var(--rh-gold);
        border: 3px solid #fff;
        border-radius: 50%;
        box-shadow: 0 0 0 2px rgba(249, 178, 51, .3);
    }

    .rh-timeline-date {
        font-size: .72rem;
        color: var(--rh-muted);
        font-weight: 600;
    }

    .rh-timeline-title {
        font-weight: 700;
        color: var(--rh-text);
        font-size: .9rem;
        margin: .15rem 0;
    }

    /* ---------- CONSENTEMENTS ---------- */
    .rh-consent-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: .6rem 0;
        border-bottom: 1px dashed var(--rh-border);
        gap: 1rem;
    }

    .rh-consent-row:last-child {
        border-bottom: none;
    }

    .rh-consent-label {
        display: flex;
        align-items: center;
        gap: .5rem;
        font-size: .8rem;
        color: #475569;
    }

    .rh-consent-label i {
        font-size: 1rem;
    }

    .rh-consent-status {
        font-size: .72rem;
        font-weight: 600;
        padding: .25rem .65rem;
        border-radius: 50rem;
        display: inline-flex;
        align-items: center;
        gap: .25rem;
    }

    .rh-consent-status.ok {
        background-color: rgba(25, 135, 84, 0.1);
        color: #198754;
        border: 1px solid rgba(25, 135, 84, 0.25);
    }

    .rh-consent-status.ko {
        background-color: rgba(220, 53, 69, 0.08);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.2);
    }

    .rh-consent-date {
        display: block;
        font-size: .68rem;
        color: #94a3b8;
        font-weight: 400;
        margin-top: .15rem;
    }

    /* ---------- PROGRESS ---------- */
    .rh-consent-progress {
        height: 6px;
        border-radius: 3px;
        background: rgba(255, 255, 255, .15);
        overflow: hidden;
        margin-top: .35rem;
    }

    .rh-consent-progress-bar {
        height: 100%;
        background: var(--rh-gold);
        transition: width .6s ease;
    }

    /* ---------- BADGE CONFORMITÉ ---------- */
    .rh-badge-conformite {
        background-color: rgba(25, 135, 84, 0.15);
        color: #d1fae5;
        border: 1px solid rgba(25, 135, 84, 0.4);
        font-size: .72rem;
        padding: .3rem .7rem;
        border-radius: 50rem;
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        font-weight: 600;
    }

    .rh-badge-conformite.ko {
        background-color: rgba(249, 178, 51, 0.15);
        color: #fef3c7;
        border-color: rgba(249, 178, 51, 0.4);
    }

    /* ---------- EMPTY STATE ---------- */
    .rh-empty {
        text-align: center;
        padding: 2rem 1rem;
        color: var(--rh-muted);
    }

    .rh-empty i {
        font-size: 2.5rem;
        color: #cbd5e1;
        display: block;
        margin-bottom: .5rem;
    }

    .rh-empty p {
        margin: 0;
        font-size: .85rem;
    }

    /* ---------- URGENCE ---------- */
    .rh-urgence-card {
        border-left: 4px solid #dc3545;
    }

    .rh-urgence-card .rh-card-header {
        background: #fef2f2;
        border-color: #fecaca;
    }

    .rh-urgence-card .rh-card-header h6 {
        color: #991b1b;
    }

    .rh-urgence-card .rh-card-header h6 i {
        color: #dc3545;
    }

    /* ---------- HERO ACTIONS ---------- */
    .rh-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        align-items: center;
    }

    .rh-hero-actions .btn {
        border-radius: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .rh-hero-actions .dropdown-menu {
        padding: .4rem;
        border: 1px solid var(--rh-border);
        border-radius: 12px;
        min-width: 220px;
        box-shadow: 0 1px 3px rgba(16, 24, 40, .08);
    }

    .rh-hero-actions .dropdown-item {
        border-radius: 8px;
        padding: .6rem .8rem;
        font-size: .88rem;
        font-weight: 500;
        color: var(--rh-text);
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .rh-hero-actions .dropdown-item:hover {
        background-color: var(--rh-primary-light);
        color: var(--rh-primary);
    }

    .rh-hero-actions .dropdown-item i {
        color: var(--rh-primary);
        font-size: 1.05rem;
    }

    /* ---------- UTILITAIRES ---------- */
    .min-width-0 {
        min-width: 0;
    }

    /* ---------- RESPONSIVE TABLETTES ---------- */
    @media (max-width: 991px) {
        .rh-hero-body {
            margin-top: 0;
            padding: 1.25rem;
            text-align: center;
        }

        .rh-hero-title {
            font-size: 1.2rem;
            justify-content: center !important;
        }

        .rh-hero-actions {
            justify-content: center;
            width: 100%;
        }

        .rh-tabs {
            top: 0;
        }
    }

    /* ---------- RESPONSIVE MOBILES ---------- */
    @media (max-width: 575px) {
        .rh-avatar-frame {
            width: 84px;
            height: 84px;
        }

        .rh-avatar-placeholder {
            font-size: 1.4rem;
        }

        .rh-hero-title {
            font-size: 1.05rem;
        }

        .rh-hero-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .rh-hero-actions .btn {
            justify-content: center;
        }

        .rh-card .card-body {
            padding: .75rem 1rem;
        }

        .rh-info-row {
            gap: .75rem;
            padding: .7rem 0;
        }

        .rh-info-row .label {
            flex-basis: 40%;
            font-size: .76rem;
        }

        .rh-info-row .value {
            font-size: .8rem;
        }
    }
</style>


    @php
        /* ================= HELPERS ENUM ================= */
        $enumToStr = function ($value, $default = null) {
            if ($value instanceof \BackedEnum) {
                return $value->value;
            }
            if ($value instanceof \UnitEnum) {
                return $value->name;
            }
            return $value ?? $default;
        };

        $badgeClass = function ($statut) {
            return match (strtolower((string) $statut)) {
                'valide', 'validee', 'approuve', 'signe', 'signé' => 'rh-badge-success',
                'refuse', 'rejetee', 'rejete' => 'rh-badge-danger',
                'en_cours', 'a_traiter' => 'rh-badge-info',
                'infos_demandees', 'en_attente' => 'rh-badge-warn',
                default => 'rh-badge-muted',
            };
        };

        $badgeLabel = function ($value) {
            if ($value instanceof \App\Enums\StatutDemandeRh && method_exists($value, 'label')) {
                return $value->label();
            }
            $str =
                $value instanceof \BackedEnum
                    ? $value->value
                    : ($value instanceof \UnitEnum
                        ? $value->name
                        : (string) $value);
            return ucfirst(str_replace('_', ' ', $str));
        };

        /* ================= DONNÉES ================= */
        $contact = $agent->contacts;
        $urgence = $agent->urgences->first();

        $photoFilename = "IMG_{$agent->matricule}.JPG";
        $photoRelative = "assets/images/agents/{$photoFilename}";
        $photoExiste = file_exists(public_path($photoRelative));
        $photoUrl = asset($photoRelative);

        // $photoExiste = $agent->hasPhoto();
        // $photoUrl = $agent->photo_url;

        $initiales = strtoupper(
            \Illuminate\Support\Str::substr($agent->nom ?? '', 0, 1) .
                \Illuminate\Support\Str::substr($agent->prenom ?? '', 0, 1),
        );

        $formaterDate = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '—';
        $formaterDateHeure = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y à H:i') : null;

        $nomAffiche = $agent->nom ?? '';
        $prenomAffiche = $agent->prenom ?? '';
        $modalId = 'agentModal' . $agent->id;

        /* Consentements */
        $totalConsentements = 3;
        $nbConsentements =
            (int) $agent->accepte_cgu + (int) $agent->accepte_notice + (int) $agent->signature_deontologie;
        $pourcentageConsentements = ($nbConsentements / $totalConsentements) * 100;
        $tousConsentements = $nbConsentements === $totalConsentements;

        /* Statistiques */
        $nbDocuments = $agent->documents?->count() ?? 0;
        $nbDemandes = $agent->demandes?->count() ?? 0;
        $nbConges = $agent->conges?->count() ?? 0;
        $nbAffectations = $agent->affectations?->count() ?? 0;
        $nbContrats = $agent->contrats?->count() ?? 0;
    @endphp

    <div class="page-content rh-page">

        {{-- ====================================================================
        BREADCRUMB
    ==================================================================== --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 rh-page-title">
                {{ $isAdminView ? 'ADMIN RH' : 'MES DONNÉES' }}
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
                            <li class="breadcrumb-item active text-muted">{{ $agent->nom }} {{ $agent->prenom }}</li>
                        @else
                            <li class="breadcrumb-item active text-muted">Ma fiche signalétique</li>
                        @endif
                    </ol>
                </nav>
            </div>
        </div>

        {{-- ====================================================================
        HERO (style fiche2)
    ==================================================================== --}}
        <div class="rh-hero mb-4">
            <div class="rh-hero-cover"></div>

            <div class="rh-hero-body d-flex flex-column flex-lg-row align-items-center align-items-lg-end gap-3">

                {{-- AVATAR --}}
                <div class="rh-avatar-wrap">
                    <div
                        class="rounded-circle rh-avatar-frame overflow-hidden d-flex align-items-center justify-content-center bg-white shadow">
                        @if ($photoExiste)
                            <img id="avatarPreviewHeader" src="{{ $photoUrl }}"
                                alt="Photo de {{ $nomAffiche }} {{ $prenomAffiche }}"
                                style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <span id="avatarPlaceholderHeader"
                                class="rh-avatar-placeholder d-flex align-items-center justify-content-center rounded-circle">
                                {{ $initiales ?: '?' }}
                            </span>
                        @endif
                    </div>

                    <button type="button" class="btn btn-sm rounded-circle rh-avatar-edit shadow-sm" data-bs-toggle="modal"
                        data-bs-target="#updatePhotoModal" title="Modifier la photo de profil">
                        <i class="bx bx-camera fs-6"></i>
                    </button>
                </div>

                {{-- IDENTITÉ --}}
                <div class="flex-grow-1 text-center text-lg-start mb-2 mb-lg-0 text-white min-width-0">
                    <h1
                        class="rh-hero-title d-flex align-items-center justify-content-center justify-content-lg-start flex-wrap gap-2">
                        <span>{{ $nomAffiche }} {{ $prenomAffiche }}</span>

                        @if ($agent->statut === 'actif')
                            <span
                                class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fs-7">
                                ● Actif
                            </span>
                        @else
                            <span
                                class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1 fs-7">
                                {{ ucfirst($agent->statut ?? 'Inactif') }}
                            </span>
                        @endif

                        @if ($tousConsentements)
                            <span class="rh-badge-conformite" title="Tous les consentements ont été signés">
                                <i class="bx bx-shield-quarter"></i> Conforme
                            </span>
                        @else
                            <span class="rh-badge-conformite ko" title="Certains consentements sont manquants">
                                <i class="bx bx-shield-x"></i> Incomplet
                            </span>
                        @endif
                    </h1>

                    <div
                        class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start gap-3 opacity-90 fs-6 mt-2">
                        <span>
                            <i class="bx bx-id-card me-1" style="color: var(--rh-gold);"></i>
                            Matricule : <strong class="text-white">{{ $agent->matricule ?? '—' }}</strong>
                        </span>
                        <span class="opacity-25">|</span>
                        <span>
                            <i class="bx bx-briefcase me-1" style="color: var(--rh-gold);"></i>
                            <span
                                class="text-white">{{ $affectationActuelle?->poste?->libelle ?? 'Poste non renseigné' }}</span>
                            @if ($affectationActuelle?->direction)
                                <small class="text-white-50">({{ $affectationActuelle->direction->libelle }})</small>
                            @endif
                        </span>
                        <span class="opacity-25">|</span>
                        <span>
                            <i class="bx bx-time-five me-1" style="color: var(--rh-gold);"></i>
                            Ancienneté : <strong class="text-white">{{ $anciennete ?? 'Non renseignée' }}</strong>
                        </span>
                    </div>

                    @if (!$tousConsentements)
                        <div class="mt-3 mx-auto mx-lg-0" style="max-width: 320px;">
                            <div class="d-flex justify-content-between small text-white-50 mb-1">
                                <span>Complétion du dossier</span>
                                <span>{{ $nbConsentements }} / {{ $totalConsentements }}</span>
                            </div>
                            <div class="rh-consent-progress">
                                <div class="rh-consent-progress-bar" style="width: {{ $pourcentageConsentements }}%;">
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- ACTIONS --}}
                <div class="rh-hero-actions">
                    <a href="https://e-card.yakoafricassur.com/qrcode/{{ $contact?->email_pro ?? ($contact?->email_perso ?? '') }}"
                        target="_blank" class="btn rh-btn-gold px-3 py-2" aria-label="Voir ma carte de visite">
                        <i class="bx bxs-id-card me-1"></i> Carte de visite
                    </a>

                    <button type="button" class="btn rh-btn-gold px-3 py-2" data-bs-toggle="modal"
                        data-bs-target="#{{ $modalId }}">
                        <i class="bx bx-edit me-1"></i> Modifier
                    </button>

                    <div class="dropdown">
                        <button class="btn rh-btn-light px-3 py-2" type="button" data-bs-toggle="dropdown"
                            data-bs-auto-close="true" aria-expanded="false" title="Plus d'actions">
                            <i class="bx bx-dots-horizontal-rounded fs-5"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <button type="button" class="dropdown-item" onclick="window.print()">
                                    <i class="bx bx-printer"></i> Imprimer la fiche
                                </button>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); new bootstrap.Modal(document.getElementById('updatePhotoModal')).show();">
                                    <i class="bx bx-camera"></i> Changer la photo
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('codeDeontologie') }}">
                                    <i class="bx bx-book-content"></i> Code de déontologie
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('bibliotheque.index') }}">
                                    <i class="bx bx-folder-open"></i> Bibliothèque
                                </a>
                            </li>
                            @if ($isAdminView)
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('list_agents') }}">
                                        <i class="bx bx-arrow-back"></i> Retour à la liste
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>

            </div>
        </div>

        {{-- ====================================================================
        STATS RAPIDES (style fiche2)
    ==================================================================== --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-badge-check fs-4"></i></div>
                        <div class="min-width-0">
                            <div class="text-muted fs-7">Matricule</div>
                            <div class="fw-bold text-dark text-truncate">{{ $agent->matricule ?? '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-calendar-check fs-4"></i></div>
                        <div class="min-width-0">
                            <div class="text-muted fs-7">Ancienneté</div>
                            <div class="fw-bold text-dark text-truncate">{{ $anciennete ?: '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-buildings fs-4"></i></div>
                        <div class="min-width-0">
                            <div class="text-muted fs-7">Service</div>
                            <div class="fw-bold text-dark text-truncate"
                                title="{{ $affectationActuelle?->service?->libelle }}">
                                {{ $affectationActuelle?->service?->libelle ?? '—' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rh-stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="rh-stat-icon"><i class="bx bx-calendar-event fs-4"></i></div>
                        <div class="min-width-0">
                            <div class="text-muted fs-7">Date d'embauche</div>
                            <div class="fw-bold text-dark text-truncate">
                                {{ $formaterDate($contratActuel->date_debut ?? null) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ====================================================================
        ONGLETS
    ==================================================================== --}}
        <nav class="rh-tabs">
            <ul class="nav" id="agentTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-overview" type="button"
                        role="tab">
                        <i class="bx bx-grid-alt"></i> Vue d'ensemble
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-career" type="button"
                        role="tab">
                        <i class="bx bx-briefcase"></i> Carrière
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-docs" type="button"
                        role="tab">
                        <i class="bx bx-folder-open"></i> Documents
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-rh" type="button"
                        role="tab">
                        <i class="bx bx-list-check"></i> Demandes & Congés
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-conformite" type="button"
                        role="tab">
                        <i class="bx bx-check-shield"></i> Conformité
                    </button>
                </li>
            </ul>
        </nav>

        <div class="tab-content">

            {{-- ============================================================
            TAB 1 : VUE D'ENSEMBLE
        ============================================================ --}}
            <div class="tab-pane fade show active" id="tab-overview" role="tabpanel">

                <div class="card rh-card mb-4">
                    <div class="card-header rh-card-header">
                        <h6><i class="bx bx-message-square-detail"></i> À propos de moi</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0 text-secondary fs-7 lh-lg">
                            {{ $agent->about_me ?: 'Aucune description renseignée pour le moment.' }}
                        </p>
                    </div>
                </div>

                <div class="row g-4">

                    {{-- IDENTITÉ --}}
                    <div class="col-lg-4">
                        <div class="rh-card">
                            <div class="rh-card-header">
                                <h6><i class="bx bx-user-circle"></i> Identité</h6>
                            </div>
                            <div class="card-body py-2">
                                <div class="rh-info-row">
                                    <span class="label">Sexe</span>
                                    <span class="value">
                                        {{ $agent->sexe === 'M' ? 'Masculin' : ($agent->sexe === 'F' ? 'Féminin' : '—') }}
                                    </span>
                                </div>
                                <div class="rh-info-row">
                                    <span class="label">Date de naissance</span>
                                    <span class="value">{{ $formaterDate($agent->date_naissance) }}</span>
                                </div>
                                <div class="rh-info-row">
                                    <span class="label">Lieu de naissance</span>
                                    <span class="value">{{ $agent->lieu_naissance ?? '—' }}</span>
                                </div>
                                <div class="rh-info-row">
                                    <span class="label">Nationalité</span>
                                    <span class="value">{{ $agent->nationalite ?? '—' }}</span>
                                </div>
                                <div class="rh-info-row">
                                    <span class="label">Situation familiale</span>
                                    <span class="value">{{ $agent->situation_familiale ?? '—' }}</span>
                                </div>
                                <div class="rh-info-row">
                                    <span class="label">Identifiant</span>
                                    <span class="value font-monospace">{{ $agent->identifiant_agent ?? '—' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CONTACT --}}
                    <div class="col-lg-4">
                        <div class="rh-card">
                            <div class="rh-card-header">
                                <h6><i class="bx bx-phone"></i> Contact</h6>
                            </div>
                            <div class="card-body py-2">
                                <div class="rh-info-row">
                                    <span class="label">Tél. professionnel</span>
                                    <span class="value">{{ $contact?->telephone_pro ?? '—' }}</span>
                                </div>
                                <div class="rh-info-row">
                                    <span class="label">Tél. personnel</span>
                                    <span class="value">{{ $contact?->telephone_perso ?? '—' }}</span>
                                </div>
                                <div class="rh-info-row">
                                    <span class="label">WhatsApp</span>
                                    <span class="value">{{ $contact?->whatsapp ?? '—' }}</span>
                                </div>
                                <div class="rh-info-row">
                                    <span class="label">Email pro</span>
                                    <span class="value text-truncate" title="{{ $contact?->email_pro }}"
                                        style="max-width:180px;">
                                        {{ $contact?->email_pro ?? '—' }}
                                    </span>
                                </div>
                                <div class="rh-info-row">
                                    <span class="label">Email perso</span>
                                    <span class="value text-truncate" title="{{ $contact?->email_perso }}"
                                        style="max-width:180px;">
                                        {{ $contact?->email_perso ?? '—' }}
                                    </span>
                                </div>
                                <div class="rh-info-row">
                                    <span class="label">Adresse</span>
                                    <span class="value text-end">
                                        {{ $contact?->adresse ?? '—' }}
                                        @if ($contact?->ville || $contact?->commune)
                                            <br>
                                            <small class="text-muted fw-normal">
                                                {{ trim(($contact?->commune ?? '') . ' ' . ($contact?->ville ?? '')) }}
                                            </small>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- URGENCE --}}
                    <div class="col-lg-4">
                        <div class="rh-card rh-urgence-card">
                            <div class="rh-card-header">
                                <h6><i class="bx bx-error-circle"></i> Contact d'urgence</h6>
                            </div>
                            <div class="card-body py-2">
                                @if ($urgence)
                                    <div class="rh-info-row">
                                        <span class="label">Nom</span>
                                        <span class="value">{{ $urgence->nom }}</span>
                                    </div>
                                    <div class="rh-info-row">
                                        <span class="label">Téléphone</span>
                                        <span class="value">
                                            <a href="tel:{{ $urgence->telephone }}" class="text-decoration-none"
                                                style="color: inherit;">
                                                {{ $urgence->telephone ?? '—' }}
                                            </a>
                                        </span>
                                    </div>
                                    <div class="rh-info-row">
                                        <span class="label">Lien de parenté</span>
                                        <span class="value">{{ $urgence->lien_parente ?? '—' }}</span>
                                    </div>
                                    <div class="rh-info-row">
                                        <span class="label">Adresse</span>
                                        <span class="value">{{ $urgence->adresse ?? '—' }}</span>
                                    </div>
                                @else
                                    <div class="rh-empty py-3">
                                        <i class="bx bx-user-x"></i>
                                        <p>Aucun contact d'urgence renseigné.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>

                {{-- DOCUMENTS SOCIAUX --}}
                <div class="rh-card mt-4">
                    <div class="rh-card-header">
                        <h6><i class="bx bx-folder-open"></i> Documents sociaux &amp; fiscaux 22</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="rh-info-row">
                                    <span class="label"><i class="bx bx-shield-alt-2 me-1"></i> N° CNPS</span>
                                    <span class="value font-monospace">{{ $agent->numero_cnps ?? '—' }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="rh-info-row">
                                    <span class="label"><i class="bx bx-receipt me-1"></i> N° Contribuable</span>
                                    <span class="value font-monospace">{{ $agent->numero_contribuable ?? '—' }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="rh-info-row">
                                    <span class="label"><i class="bx bx-credit-card me-1"></i> RIB</span>
                                    <span class="value font-monospace" style="word-break: break-all;">
                                        {{ $agent->rib ?? '—' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @if (!$agent->numero_cnps && !$agent->numero_contribuable && !$agent->rib)
                            <div class="rh-empty py-3">
                                <i class="bx bx-info-circle"></i>
                                <p>Aucun document social ou fiscal renseigné.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- ============================================================
            TAB 2 : CARRIÈRE
        ============================================================ --}}
            <div class="tab-pane fade" id="tab-career" role="tabpanel">

                <div class="rh-card mb-4">
                    <div class="rh-card-header">
                        <h6><i class="bx bx-buildings"></i> Affectation actuelle</h6>
                    </div>
                    <div class="card-body">
                        @if ($affectationActuelle)
                            <div class="row g-3">
                                @foreach ([
            'Direction' => $affectationActuelle->direction?->libelle,
            'Département' => $affectationActuelle->departement?->libelle,
            'Service' => $affectationActuelle->service?->libelle,
            'Poste' => $affectationActuelle->poste?->libelle,
            'Supérieur' => $affectationActuelle->superviseur ? trim($affectationActuelle->superviseur->nom . ' ' . $affectationActuelle->superviseur->prenom) : null,
            'Début' => $formaterDate($affectationActuelle->date_debut ?? null),
        ] as $label => $value)
                                    <div class="col-sm-6 col-lg-4">
                                        <div class="p-3 rounded-3" style="background: var(--rh-primary-light);">
                                            <p class="mb-1 text-muted fs-7">{{ $label }}</p>
                                            <p class="fw-semibold mb-0 fs-7" style="color: var(--rh-text);">
                                                {{ $value ?: '—' }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="rh-empty">
                                <i class="bx bx-buildings"></i>
                                <p>Aucune affectation active.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="rh-card mb-4">
                    <div class="rh-card-header">
                        <h6><i class="bx bx-file"></i> Contrat &amp; Habilitation</h6>
                    </div>
                    <div class="card-body">
                        @if ($contratActuel)
                            <div class="row g-3">
                                <div class="col-sm-6 col-lg-3">
                                    <div class="p-3 rounded-3" style="background: var(--rh-primary-light);">
                                        <p class="mb-2 text-muted fs-7">Type de contrat</p>
                                        <span class="rh-badge rh-badge-primary">
                                            {{ strtoupper($contratActuel->type_contrat ?? '—') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="p-3 rounded-3" style="background: var(--rh-primary-light);">
                                        <p class="mb-1 text-muted fs-7">Référence</p>
                                        <p class="fw-semibold mb-0 fs-7">
                                            {{ $contratActuel->reference ?? '—' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="p-3 rounded-3" style="background: var(--rh-primary-light);">
                                        <p class="mb-1 text-muted fs-7">Début</p>
                                        <p class="fw-semibold mb-0 fs-7">
                                            {{ $formaterDate($contratActuel->date_debut ?? null) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="p-3 rounded-3" style="background: var(--rh-primary-light);">
                                        <p class="mb-1 text-muted fs-7">Fin</p>
                                        <p class="fw-semibold mb-0 fs-7">
                                            {{ $contratActuel->date_fin ? $formaterDate($contratActuel->date_fin) : 'CDI / Indéterminé' }}
                                        </p>
                                    </div>
                                </div>
                                @if ($agent->habilitation)
                                    <div class="col-sm-6">
                                        <div class="p-3 rounded-3" style="background: var(--rh-primary-light);">
                                            <p class="mb-1 text-muted fs-7">Carte professionnelle</p>
                                            <p class="fw-semibold mb-0 fs-7">
                                                {{ $agent->habilitation->numero_carte_professionnelle ?? '—' }}
                                                @if (!empty($agent->habilitation->expiration_carte))
                                                    <br><small class="text-muted fw-normal">
                                                        Expire le
                                                        {{ $formaterDate($agent->habilitation->expiration_carte) }}
                                                    </small>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="p-3 rounded-3" style="background: var(--rh-primary-light);">
                                            <p class="mb-1 text-muted fs-7">Visite médicale</p>
                                            <p class="fw-semibold mb-0 fs-7">
                                                {{ $formaterDate($agent->habilitation->derniere_visite_medicale ?? null) }}
                                                @if (!empty($agent->habilitation->prochaine_visite_medicale))
                                                    <br><small class="text-muted fw-normal">
                                                        Prochaine :
                                                        {{ $formaterDate($agent->habilitation->prochaine_visite_medicale) }}
                                                    </small>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="rh-empty">
                                <i class="bx bx-file-blank"></i>
                                <p>Aucun contrat actif.</p>
                            </div>
                        @endif
                    </div>
                </div>

                @if ($agent->carrieres && $agent->carrieres->isNotEmpty())
                    <div class="rh-card mb-4">
                        <div class="rh-card-header">
                            <h6><i class="bx bx-time"></i> Évolution de carrière</h6>
                            <span class="rh-badge rh-badge-soft">{{ $agent->carrieres->count() }} étape(s)</span>
                        </div>
                        <div class="card-body">
                            <div class="rh-timeline">
                                @foreach ($agent->carrieres->sortByDesc('date_effet') as $c)
                                    <div class="rh-timeline-item">
                                        <div class="rh-timeline-date">
                                            {{ $formaterDate($c->date_effet) }}
                                            @if ($c->type_carriere)
                                                · {{ $c->type_carriere }}
                                            @endif
                                        </div>
                                        <div class="rh-timeline-title">
                                            {{ $c->poste?->libelle ?? 'Poste non renseigné' }}
                                        </div>
                                        <div class="small text-muted">
                                            @if ($c->direction)
                                                {{ $c->direction->libelle }}
                                            @endif
                                            @if ($c->service)
                                                · {{ $c->service->libelle }}
                                            @endif
                                        </div>
                                        @if ($c->commentaire)
                                            <p class="small text-muted mt-2 mb-0">{{ $c->commentaire }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                @if (($showHistorique ?? $isAdminView) && $nbAffectations > 1)
                    <div class="rh-card mb-4">
                        <div class="rh-card-header">
                            <h6><i class="bx bx-history"></i> Historique des affectations</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table rh-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Direction</th>
                                            <th>Poste</th>
                                            <th>Début</th>
                                            <th>Fin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($agent->affectations as $aff)
                                            <tr>
                                                <td class="fw-semibold">{{ $aff->direction?->libelle ?? '—' }}</td>
                                                <td>{{ $aff->poste?->libelle ?? '—' }}</td>
                                                <td>{{ $formaterDate($aff->date_debut ?? null) }}</td>
                                                <td>
                                                    @if ($aff->date_fin)
                                                        {{ $formaterDate($aff->date_fin) }}
                                                    @else
                                                        <span class="rh-badge rh-badge-gold">En cours</span>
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

                @if (($showHistorique ?? $isAdminView) && $nbContrats > 1)
                    <div class="rh-card mb-4">
                        <div class="rh-card-header">
                            <h6><i class="bx bx-history"></i> Historique des contrats</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table rh-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>Référence</th>
                                            <th>Début</th>
                                            <th>Fin</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($agent->contrats as $c)
                                            <tr>
                                                <td>
                                                    <span class="rh-badge rh-badge-primary">
                                                        {{ strtoupper($c->type_contrat ?? '—') }}
                                                    </span>
                                                </td>
                                                <td>{{ $c->reference ?? '—' }}</td>
                                                <td>{{ $formaterDate($c->date_debut ?? null) }}</td>
                                                <td>{{ $c->date_fin ? $formaterDate($c->date_fin) : 'CDI' }}</td>
                                                <td>
                                                    @if ($c->statut === 'actif')
                                                        <span class="rh-badge rh-badge-success">Actif</span>
                                                    @else
                                                        <span
                                                            class="rh-badge rh-badge-muted">{{ ucfirst($c->statut ?? '—') }}</span>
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

                @if ($isAdminView && $agent->connexions && $agent->connexions->isNotEmpty())
                    <div class="rh-card mb-4">
                        <div class="rh-card-header">
                            <h6><i class="bx bx-log-in-circle"></i> Connexions récentes</h6>
                        </div>
                        <div class="card-body py-2">
                            @foreach ($agent->connexions->take(8) as $connexion)
                                <div class="rh-info-row">
                                    <span class="value">
                                        <i class="bx bx-time me-1" style="color: var(--rh-primary);"></i>
                                        {{ optional($connexion->created_at)->format('d/m/Y H:i') ?? '—' }}
                                    </span>
                                    <span class="label font-monospace">
                                        {{ $connexion->ip_address ?? ($connexion->adresse_ip ?? '—') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

            {{-- ============================================================
            TAB 3 : DOCUMENTS
        ============================================================ --}}
            <div class="tab-pane fade" id="tab-docs" role="tabpanel">

                <div class="rh-card">
                    <div class="rh-card-header">
                        <h6><i class="bx bx-folder-open"></i> Documents de l'agent</h6>
                        <span class="rh-badge rh-badge-soft">{{ $nbDocuments }} document(s)</span>
                    </div>
                    <div class="card-body p-0">
                        @if ($agent->documents && $agent->documents->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table rh-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>Libellé</th>
                                            <th>Statut</th>
                                            <th>Date</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($agent->documents->sortByDesc('created_at') as $doc)
                                            @php
                                                $statutDoc = $enumToStr($doc->statut, '');
                                                $classeDoc = $badgeClass($statutDoc);
                                                $labelDoc = $badgeLabel($doc->statut);
                                            @endphp
                                            <tr>
                                                <td>
                                                    <i class="bx bx-file me-1" style="color: var(--rh-gold);"></i>
                                                    <span class="fw-semibold">{{ $doc->type_document ?? '—' }}</span>
                                                </td>
                                                <td>{{ $doc->libelle ?? ($doc->nom ?? '—') }}</td>
                                                <td>
                                                    <span class="rh-badge {{ $classeDoc }}">{{ $labelDoc }}</span>
                                                </td>
                                                <td>{{ optional($doc->created_at)->format('d/m/Y') ?? '—' }}</td>
                                                <td class="text-end">
                                                    @if (!empty($doc->chemin))
                                                        <a href="{{ asset('storage/' . ltrim($doc->chemin, '/')) }}"
                                                            target="_blank" class="btn btn-sm rh-btn-soft"
                                                            title="Télécharger">
                                                            <i class="bx bx-download"></i>
                                                        </a>
                                                    @else
                                                        <span class="text-muted small">—</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="rh-empty">
                                <i class="bx bx-folder-open"></i>
                                <p>Aucun document disponible pour cet agent.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- ============================================================
            TAB 4 : DEMANDES & CONGÉS
        ============================================================ --}}
            <div class="tab-pane fade" id="tab-rh" role="tabpanel">

                <div class="rh-card mb-4">
                    <div class="rh-card-header">
                        <h6><i class="bx bx-list-check"></i> Demandes RH</h6>
                        <span class="rh-badge rh-badge-soft">{{ $nbDemandes }} demande(s)</span>
                    </div>
                    <div class="card-body p-0">
                        @if ($agent->demandes && $agent->demandes->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table rh-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Réf.</th>
                                            <th>Type</th>
                                            <th>Objet</th>
                                            <th>Statut</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($agent->demandes->sortByDesc('created_at') as $demande)
                                            @php
                                                $statutDem = $enumToStr($demande->statut, 'soumise');
                                                $classeDem = $badgeClass($statutDem);
                                                $labelDem = $badgeLabel($demande->statut);
                                            @endphp
                                            <tr>
                                                <td class="font-monospace small">
                                                    {{ $demande->reference ?? 'DEM-' . str_pad($demande->id, 5, '0', STR_PAD_LEFT) }}
                                                </td>
                                                <td class="fw-semibold">
                                                    {{ $demande->type_demande ?? ($demande->type ?? '—') }}
                                                </td>
                                                <td>{{ $demande->objet ?? ($demande->motif ?? '—') }}</td>
                                                <td>
                                                    <span class="rh-badge {{ $classeDem }}">{{ $labelDem }}</span>
                                                </td>
                                                <td>{{ optional($demande->created_at)->format('d/m/Y') ?? '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="rh-empty">
                                <i class="bx bx-file-blank"></i>
                                <p>Aucune demande RH enregistrée.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="rh-card">
                    <div class="rh-card-header">
                        <h6><i class="bx bx-calendar"></i> Congés</h6>
                        <span class="rh-badge rh-badge-soft">{{ $nbConges }} congé(s)</span>
                    </div>
                    <div class="card-body p-0">
                        @if ($agent->conges && $agent->conges->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table rh-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Réf.</th>
                                            <th>Type</th>
                                            <th>Du</th>
                                            <th>Au</th>
                                            <th>Jours</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($agent->conges->sortByDesc('date_debut') as $c)
                                            @php
                                                $statutC = $enumToStr($c->statut, 'soumise');
                                                $classeC = $badgeClass($statutC);
                                                $labelC = $badgeLabel($c->statut);
                                                $nbJours =
                                                    $c->nombre_jours ??
                                                    ($c->date_debut && $c->date_fin
                                                        ? \Carbon\Carbon::parse($c->date_debut)->diffInDays(
                                                                \Carbon\Carbon::parse($c->date_fin),
                                                            ) + 1
                                                        : '—');
                                            @endphp
                                            <tr>
                                                <td class="font-monospace small">
                                                    {{ $c->reference ?? 'CGE-' . str_pad($c->id, 5, '0', STR_PAD_LEFT) }}
                                                </td>
                                                <td>{{ $c->type_conge ?? ($c->type ?? '—') }}</td>
                                                <td>{{ $formaterDate($c->date_debut ?? null) }}</td>
                                                <td>{{ $formaterDate($c->date_fin ?? null) }}</td>
                                                <td class="fw-semibold">{{ $nbJours }}</td>
                                                <td>
                                                    <span
                                                        class="rh-badge {{ $classeC }}">{{ $labelC }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="rh-empty">
                                <i class="bx bx-calendar-x"></i>
                                <p>Aucun congé enregistré.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- ============================================================
            TAB 5 : CONFORMITÉ
        ============================================================ --}}
            <div class="tab-pane fade" id="tab-conformite" role="tabpanel">

                <div class="row g-4">

                    <div class="col-lg-8">
                        <div class="rh-card">
                            <div class="rh-card-header">
                                <h6><i class="bx bx-check-shield"></i> Consentements &amp; engagements</h6>
                                <span class="rh-badge {{ $tousConsentements ? 'rh-badge-success' : 'rh-badge-warn' }}">
                                    {{ $nbConsentements }} / {{ $totalConsentements }}
                                </span>
                            </div>
                            <div class="card-body py-2">

                                @php
                                    $consentements = [
                                        [
                                            'label' => "Conditions Générales d'Utilisation",
                                            'icon' => 'bx-file',
                                            'ok' => (bool) $agent->accepte_cgu,
                                            'date' => $agent->date_acceptation_cgu,
                                        ],
                                        [
                                            'label' => 'Notice de confidentialité',
                                            'icon' => 'bx-lock-alt',
                                            'ok' => (bool) $agent->accepte_notice,
                                            'date' => $agent->date_acceptation_notice,
                                        ],
                                        [
                                            'label' => 'Charte de déontologie',
                                            'icon' => 'bx-award',
                                            'ok' => (bool) $agent->signature_deontologie,
                                            'date' => $agent->date_signature_deontologie,
                                        ],
                                    ];
                                @endphp

                                @foreach ($consentements as $c)
                                    <div class="rh-consent-row">
                                        <span class="rh-consent-label">
                                            <i class="bx {{ $c['icon'] }}" style="color: var(--rh-primary);"></i>
                                            {{ $c['label'] }}
                                        </span>
                                        <span class="text-end">
                                            @if ($c['ok'])
                                                <span class="rh-consent-status ok">
                                                    <i class="bx bx-check"></i> Signé
                                                </span>
                                                @if ($c['date'])
                                                    <span class="rh-consent-date">
                                                        {{ $formaterDateHeure($c['date']) }}
                                                    </span>
                                                @endif
                                            @else
                                                <span class="rh-consent-status ko">
                                                    <i class="bx bx-x"></i> Non signé
                                                </span>
                                            @endif
                                        </span>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="rh-card">
                            <div class="rh-card-header">
                                <h6><i class="bx bx-pie-chart"></i> État global</h6>
                            </div>
                            <div class="card-body text-center">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                                    style="width: 110px; height: 110px;
                                        background: var(--rh-gold);
                                        position: relative;">
                                    <div
                                        style="width: 84px; height: 84px; background:#fff; border-radius:50%;
                                            display:flex; align-items:center; justify-content:center;
                                            font-weight:800; color: var(--rh-primary); font-size: 1.4rem;">
                                        {{ (int) $pourcentageConsentements }}%
                                    </div>
                                </div>
                                <p class="fw-semibold mb-0" style="color: var(--rh-primary);">
                                    {{ $tousConsentements ? 'Conformité complète' : 'À compléter' }}
                                </p>
                                <p class="small text-muted mb-0">
                                    {{ $nbConsentements }} sur {{ $totalConsentements }} consentements signés
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================================
    MODALE — Modification de l'agent (Admin / Self)
======================================================================== --}}


    @include('modale._modal_modifier_agent_admin_form', [
        'agent' => $agent,
        'modalId' => $modalId,
    ])


    {{-- ========================================================================
    MODALE — Modification de la photo de profil
======================================================================== --}}
    <div class="modal fade" id="updatePhotoModal" tabindex="-1" aria-labelledby="updatePhotoModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">

                <form action="{{ route('agents.update_photo', $agent->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-header text-white" style="background-color: #033f1f;">
                        <h5 class="modal-title text-white m-0 fs-6 fw-bold" id="updatePhotoModalLabel">
                            <i class="bx bx-camera me-2" style="color: #F9B233;"></i> Changer la photo de profil
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Fermer"></button>
                    </div>

                    <div class="modal-body p-4 text-center">

                        <div class="mb-3 d-flex justify-content-center">
                            <div class="rounded-circle border border-3 border-light shadow-sm overflow-hidden"
                                style="width: 130px; height: 130px;">
                                <img id="photoModalPreview" src="{{ $photoExiste ? $photoUrl : '' }}"
                                    class="w-100 h-100 {{ $photoExiste ? '' : 'd-none' }}" style="object-fit: cover;"
                                    alt="Aperçu">

                                <div id="photoModalPlaceholder"
                                    class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted fw-bold fs-2 {{ $photoExiste ? 'd-none' : '' }}">
                                    {{ $initiales ?: '?' }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 text-start">
                            <label for="photoInput" class="form-label fw-semibold text-dark small">
                                Sélectionner une nouvelle photo
                            </label>
                            <input type="file" class="form-control" id="photoInput" name="photo"
                                accept="image/jpeg,image/png,image/jpg" required>
                            <div class="form-text small text-muted">
                                Formats autorisés : JPG, PNG. Taille maximale : 2 Mo.
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-outline-secondary px-3 py-2 rounded-3"
                            data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn rh-btn-gold px-4 py-2 rounded-3">
                            <i class="bx bx-upload me-1"></i> Enregistrer
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ---- Toggle menu ----
            const el = document.getElementById('wrapper');
            const toggleButton = document.getElementById('toggle-menu');
            if (el && toggleButton) {
                toggleButton.onclick = () => el.classList.toggle('toggled');
            }

            // ---- Aperçu photo modal ----
            const photoInput = document.getElementById('photoInput');
            const photoPreview = document.getElementById('photoModalPreview');
            const photoPlaceholder = document.getElementById('photoModalPlaceholder');
            if (photoInput && photoPreview) {
                photoInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = ev => {
                        photoPreview.src = ev.target.result;
                        photoPreview.classList.remove('d-none');
                        photoPlaceholder?.classList.add('d-none');
                    };
                    reader.readAsDataURL(file);
                });
            }

            // ---- Persistance de l'onglet actif via URL hash ----
            const tabs = document.querySelectorAll('#agentTabs .nav-link');
            const hash = window.location.hash;
            if (hash) {
                const target = document.querySelector(`#agentTabs .nav-link[data-bs-target="${hash}"]`);
                if (target) new bootstrap.Tab(target).show();
            }
            tabs.forEach(tab => {
                tab.addEventListener('shown.bs.tab', e => {
                    history.replaceState(null, '', e.target.dataset.bsTarget);
                });
            });

        });
    </script>
@endpush
