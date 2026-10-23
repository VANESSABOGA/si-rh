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
            --rh-danger-light: rgba(220, 53, 69, 0.08);
            --rh-success: #198754;
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
            --rh-radius: 14px;
        }

        * {
            box-sizing: border-box;
        }

        .page-content {
            max-width: 1000px;
            margin: 0 auto;
            padding: 1.5rem 1rem;
        }

        /* ==================== HERO ==================== */
        .ci-hero {
            border-radius: var(--rh-radius);
            padding: 1.75rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
            margin-bottom: 1.5rem;
        }

        .ci-hero.danger {
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                linear-gradient(135deg, #7a1a24 0%, #4a0f16 100%);
            border-bottom-color: #ff9e9e;
        }

        .ci-hero h1 {
            color: #fff;
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0 0 .35rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .ci-hero h1 i {
            color: var(--rh-gold);
        }

        .ci-hero.danger h1 i {
            color: #ff9e9e;
        }

        .ci-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .82);
            font-size: .88rem;
        }

        /* ==================== ÉCRAN DE CHOIX ==================== */
        .ci-choice-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 768px) {
            .ci-choice-grid {
                grid-template-columns: 1fr;
            }
        }

        .ci-choice-card {
            display: block;
            background: #fff;
            border: 2px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 2rem;
            text-decoration: none;
            color: inherit;
            transition: all .3s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .ci-choice-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--rh-primary);
            transition: height .3s ease;
        }

        .ci-choice-card.den::before {

            background: var(--rh-danger);
        }

        .ci-choice-card:hover {
            border-color: var(--rh-primary);
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(3, 63, 31, .15);
        }

        .ci-choice-card:hover::before {
            height: 6px;
        }

        .ci-choice-card.den:hover {
            border-color: var(--rh-danger);
            box-shadow: 0 12px 30px rgba(220, 53, 69, .15);
        }

        .ci-choice-card.den:hover::before {
            background: var(--rh-danger);
            height: 6px;
        }

        .ci-choice-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.25rem;
        }

        .ci-choice-card.den .ci-choice-icon {
            background: var(--rh-danger-light);
            color: var(--rh-danger);
        }

        .ci-choice-card h3 {
            color: var(--rh-primary);
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: .65rem;
        }

        .ci-choice-card.den h3 {
            color: var(--rh-danger);
        }

        .ci-choice-card p {
            font-size: .88rem;
            color: #475569;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .ci-choice-list {
            list-style: none;
            padding: 0;
            margin: 1.25rem 0;
            font-size: .83rem;
            color: var(--rh-muted);
        }

        .ci-choice-list li {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: .4rem;
        }

        .ci-choice-list i {
            color: var(--rh-gold);
        }

        .ci-choice-card.den .ci-choice-list i {
            color: var(--rh-danger);
        }

        .ci-choice-cta {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-weight: 700;
            color: var(--rh-primary);
            font-size: .9rem;
        }

        .ci-choice-card.den .ci-choice-cta {
            color: var(--rh-danger);
        }

        /* ==================== BANDEAU INFO ==================== */
        .ci-info-banner {
            background: var(--rh-primary-light);
            border-left: 4px solid var(--rh-primary);
            border-radius: 10px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: .85rem;
            font-size: .85rem;
            color: #334155;
            line-height: 1.6;
        }

        .ci-info-banner i {
            color: var(--rh-primary);
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .ci-info-banner.den {
            background: var(--rh-danger-light);
            border-left-color: var(--rh-danger);
        }

        .ci-info-banner.den i {
            color: var(--rh-danger);
        }

        /* ==================== STEPPER ==================== */
        .ci-progress-bar-container {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            padding: 1.5rem 1.5rem 1rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .03);
        }

        .ci-steps {
            display: flex;
            justify-content: space-between;
            gap: .5rem;
        }

        .ci-step {
            flex: 1;
            text-align: center;
            padding: 0 .35rem;
            position: relative;
        }

        .ci-step::after {
            content: '';
            position: absolute;
            top: 19px;
            left: calc(50% + 24px);
            right: calc(-50% + 24px);
            height: 2px;
            background: #e5e9ef;
            z-index: 0;
            transition: background .3s ease;
        }

        .ci-step:last-child::after {
            display: none;
        }

        .ci-step.completed::after {
            background: var(--rh-gold);
        }

        .ci-step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .9rem;
            background: #f1f5f9;
            color: var(--rh-muted);
            border: 2px solid transparent;
            transition: all .3s ease;
            margin: 0 auto .5rem;
            position: relative;
            z-index: 1;
        }

        .ci-step-circle.active {
            background: var(--rh-primary);
            color: #fff;
            box-shadow: 0 0 0 4px rgba(3, 63, 31, .1);
        }

        .ci-step-circle.done {
            background: var(--rh-gold);
            color: var(--rh-primary);
        }

        .ci-step-label {
            font-size: .74rem;
            font-weight: 600;
            color: var(--rh-muted);
            line-height: 1.3;
        }

        .ci-step.active .ci-step-label,
        .ci-step.done .ci-step-label {
            color: var(--rh-primary);
        }

        .ci-progress-line {
            height: 4px;
            background: #e5e9ef;
            border-radius: 4px;
            margin-top: 1rem;
            overflow: hidden;
        }

        .ci-progress-line-fill {
            height: 100%;
            width: 20%;
            background: linear-gradient(90deg, var(--rh-primary), var(--rh-gold));
            border-radius: 4px;
            transition: width .4s ease;
        }

        /* ==================== CARD ==================== */
        .ci-card {
            background: #fff;
            border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius);
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
            overflow: hidden;
            margin-bottom: 1.25rem;
        }

        .ci-card-header {
            background: linear-gradient(90deg, #f8fafc 0%, #fff 100%);
            border-bottom: 1px solid var(--rh-border);
            padding: .95rem 1.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .ci-card-header h6 {
            color: var(--rh-primary);
            font-weight: 700;
            text-transform: uppercase;
            font-size: .78rem;
            letter-spacing: .06em;
            display: flex;
            align-items: center;
            margin: 0;
        }

        .ci-card-header h6 i {
            color: var(--rh-gold);
            font-size: 1.2rem;
            margin-right: .55rem;
        }

        .ci-card-header .ci-step-badge {
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            font-size: .68rem;
            font-weight: 700;
            padding: .25rem .65rem;
            border-radius: 50rem;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .ci-card-body {
            padding: 1.5rem;
        }

        /* ==================== FORM ==================== */
        .ci-label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: .4rem;
            line-height: 1.4;
        }

        .ci-label .required {
            color: var(--rh-danger);
            font-weight: 700;
            margin-left: .1rem;
        }

        .ci-label .ci-optional {
            color: var(--rh-muted);
            font-weight: 400;
            font-size: .72rem;
            font-style: italic;
            margin-left: .3rem;
        }

        .form-control,
        .form-select {
            font-size: .88rem;
            border: 1px solid var(--rh-border);
            border-radius: 10px;
            padding: .65rem .9rem;
            transition: border-color .2s ease, box-shadow .2s ease;
            min-height: 44px;
            width: 100%;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem var(--rh-primary-light);
            outline: none;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
            line-height: 1.6;
            font-family: inherit;
        }

        .ci-readonly {
            background: #f8fafc !important;
            color: #475569 !important;
            cursor: not-allowed;
            border-style: dashed !important;
        }

        .form-text {
            font-size: .72rem;
            color: var(--rh-muted);
            margin-top: .35rem;
            display: flex;
            align-items: flex-start;
            gap: .3rem;
        }

        .form-text i {
            margin-top: .15rem;
            flex-shrink: 0;
        }

        .ci-char-count {
            font-size: .72rem;
            color: var(--rh-muted);
            text-align: right;
            margin-top: .25rem;
        }

        .ci-char-count.warn {
            color: var(--rh-danger);
        }

        /* ==================== RADIO CARDS ==================== */
        .ci-radio-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: .85rem;
        }

        .ci-radio {
            position: relative;
        }

        .ci-radio input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .ci-radio label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            padding: 1rem 1.15rem;
            border: 2px solid var(--rh-border);
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: .88rem;
            color: var(--rh-muted);
            transition: all .2s ease;
            background: #fff;
            text-align: center;
            height: 100%;
            margin: 0;
        }

        .ci-radio label i {
            font-size: 1.35rem;
        }

        .ci-radio:hover label {
            border-color: var(--rh-gold);
            background: var(--rh-gold-light);
        }

        .ci-radio input[type="radio"]:checked+label {
            border-color: var(--rh-primary);
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            box-shadow: 0 0 0 3px rgba(3, 63, 31, .08);
        }

        .ci-radio.ci-radio-oui input[type="radio"]:checked+label {
            border-color: var(--rh-danger);
            background: var(--rh-danger-light);
            color: var(--rh-danger);
        }

        .ci-radio.ci-radio-critique input[type="radio"]:checked+label {
            border-color: #7a1a24;
            background: #f5d5d8;
            color: #7a1a24;
        }

        /* ==================== CHECKBOX CARDS ==================== */
        .ci-checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: .65rem;
        }

        .ci-checkbox {
            display: flex;
            align-items: flex-start;
            gap: .65rem;
            padding: .85rem 1rem;
            border: 2px solid var(--rh-border);
            border-radius: 10px;
            cursor: pointer;
            transition: all .2s ease;
            background: #fff;
            font-size: .84rem;
            color: #334155;
            margin: 0;
            line-height: 1.5;
        }

        .ci-checkbox:hover {
            border-color: var(--rh-gold);
            background: var(--rh-gold-light);
            transform: translateY(-1px);
        }

        .ci-checkbox input[type="checkbox"] {
            margin-top: .15rem;
            accent-color: var(--rh-primary);
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .ci-checkbox:has(input:checked) {
            border-color: var(--rh-primary);
            background: var(--rh-primary-light);
            box-shadow: 0 0 0 3px rgba(3, 63, 31, .06);
        }

        /* ==================== DYNAMIC BLOCKS ==================== */
        .ci-section-hidden {
            display: none !important;
        }

        .ci-dynamic-block {
            background: linear-gradient(135deg, #f8fafc 0%, #fff 100%);
            border: 1px solid var(--rh-border);
            border-left: 4px solid var(--rh-gold);
            border-radius: 12px;
            padding: 1.25rem 1.35rem;
            margin-bottom: 1.25rem;
            animation: slideDown .3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .ci-dynamic-block .ci-block-title {
            font-size: .78rem;
            font-weight: 700;
            color: var(--rh-primary);
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: .85rem;
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .ci-dynamic-block .ci-block-title i {
            color: var(--rh-gold);
            font-size: 1rem;
        }

        /* ==================== HONNEUR ==================== */
        .ci-honneur {
            background: linear-gradient(135deg, var(--rh-primary-light) 0%, #fff 100%);
            border-left: 4px solid var(--rh-primary);
            border-radius: 12px;
            padding: 1.15rem 1.35rem;
            font-size: .86rem;
            color: #334155;
            line-height: 1.7;
            font-style: italic;
            margin-bottom: 1rem;
        }

        .ci-honneur strong {
            font-style: normal;
            color: var(--rh-primary);
            display: block;
            margin-bottom: .35rem;
        }

        .ci-honneur.danger {
            background: linear-gradient(135deg, var(--rh-danger-light) 0%, #fff 100%);
            border-left-color: var(--rh-danger);
        }

        .ci-honneur.danger strong {
            color: var(--rh-danger);
        }

        /* ==================== CONSENT BOX ==================== */
        .ci-consent-box {
            border: 2px dashed var(--rh-border);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            background: #fafbfc;
        }

        .ci-notice {
            font-size: .83rem;
            color: #334155;
            line-height: 1.7;
            max-height: 280px;
            overflow-y: auto;
            padding-right: .75rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid var(--rh-border);
            padding-bottom: 1rem;
        }

        .ci-notice::-webkit-scrollbar {
            width: 6px;
        }

        .ci-notice::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .ci-notice h5 {
            color: var(--rh-primary);
            font-size: .95rem;
            font-weight: 700;
            margin-bottom: .85rem;
        }

        .ci-notice h6 {
            color: var(--rh-primary);
            font-size: .82rem;
            font-weight: 700;
            margin: 1rem 0 .4rem;
        }

        .ci-notice p {
            margin-bottom: .55rem;
        }

        .ci-notice ul {
            padding-left: 1.25rem;
            margin-bottom: .55rem;
        }

        .ci-notice li {
            margin-bottom: .25rem;
        }

        .ci-consent-item {
            display: flex;
            align-items: flex-start;
            gap: .65rem;
            padding: .85rem 1rem;
            border: 2px solid var(--rh-border);
            border-radius: 10px;
            margin-bottom: .6rem;
            cursor: pointer;
            transition: all .2s ease;
            background: #fff;
        }

        .ci-consent-item:hover {
            border-color: var(--rh-gold);
            background: var(--rh-gold-light);
        }

        .ci-consent-item:has(input:checked) {
            border-color: var(--rh-primary);
            background: var(--rh-primary-light);
        }

        .ci-consent-item input[type="checkbox"] {
            margin-top: .15rem;
            accent-color: var(--rh-primary);
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .ci-consent-item label {
            cursor: pointer;
            margin: 0;
            font-size: .83rem;
            color: #334155;
            line-height: 1.55;
        }

        /* ==================== BUTTONS ==================== */
        .ci-btn {
            font-weight: 700;
            padding: .8rem 1.75rem;
            border-radius: 10px;
            transition: all .2s ease;
            font-size: .9rem;
            border: 1px solid transparent;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .35rem;
            text-decoration: none;
        }

        .ci-btn-primary {
            background: var(--rh-primary);
            color: #fff;
            border-color: var(--rh-primary);
        }

        .ci-btn-primary:hover {
            background: var(--rh-primary-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(3, 63, 31, .2);
        }

        .ci-btn-danger {
            background: var(--rh-danger);
            color: #fff;
            border-color: var(--rh-danger);
        }

        .ci-btn-danger:hover {
            background: #b02a37;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(220, 53, 69, .25);
        }

        .ci-btn-gold {
            background: var(--rh-gold);
            color: var(--rh-primary);
            border-color: var(--rh-gold);
        }

        .ci-btn-gold:hover {
            background: var(--rh-gold-hover);
            color: var(--rh-primary);
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(249, 178, 51, .25);
        }

        .ci-btn-outline {
            background: #fff;
            color: var(--rh-muted);
            border-color: var(--rh-border);
            font-weight: 500;
        }

        .ci-btn-outline:hover {
            background: #f8fafc;
            color: #334155;
            border-color: #94a3b8;
        }

        .ci-btn:disabled {
            background: #cbd5e1 !important;
            border-color: #cbd5e1 !important;
            color: #64748b !important;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        /* ==================== STEP PANEL ==================== */
        .ci-step-panel {
            display: none;
            animation: fadeIn .35s ease;
        }

        .ci-step-panel.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(12px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* ==================== NAV BAR ==================== */
        .ci-nav-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            flex-wrap: wrap;
        }

        .ci-nav-info {
            font-size: .8rem;
            color: var(--rh-muted);
            font-weight: 600;
        }

        /* ==================== RECAP ==================== */
        .ci-recap {
            font-size: .85rem;
            color: #334155;
            line-height: 1.9;
        }

        .ci-recap .ci-recap-row {
            display: flex;
            gap: .5rem;
            padding: .35rem 0;
            border-bottom: 1px dashed #e5e9ef;
        }

        .ci-recap .ci-recap-row:last-child {
            border-bottom: none;
        }

        .ci-recap strong {
            color: var(--rh-primary);
            min-width: 180px;
            flex-shrink: 0;
        }

        /* ==================== UPLOAD ==================== */
        .ci-upload-zone {
            border: 2px dashed var(--rh-border);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all .2s ease;
            background: #fafbfc;
        }

        .ci-upload-zone:hover {
            border-color: var(--rh-primary);
            background: var(--rh-primary-light);
        }

        .ci-upload-zone i {
            font-size: 2.5rem;
            color: var(--rh-primary);
            display: block;
            margin-bottom: .5rem;
        }

        .ci-upload-zone p {
            margin: 0;
            font-size: .85rem;
            color: #475569;
        }

        .ci-upload-zone small {
            font-size: .72rem;
            color: var(--rh-muted);
        }

        .ci-upload-list {
            list-style: none;
            padding: 0;
            margin: 1rem 0 0;
        }

        .ci-upload-list li {
            display: flex;
            align-items: center;
            gap: .5rem;
            padding: .5rem .75rem;
            background: #f8fafc;
            border-radius: 8px;
            margin-bottom: .35rem;
            font-size: .82rem;
        }

        .ci-upload-list li i {
            color: var(--rh-primary);
        }

        .ci-upload-list li .ci-remove {
            margin-left: auto;
            color: var(--rh-danger);
            cursor: pointer;
            background: none;
            border: none;
            font-size: 1.1rem;
        }

        /* ==================== TEMOIN DYNAMIQUE ==================== */
        .ci-temoin-row {
            display: flex;
            gap: .5rem;
            margin-bottom: .5rem;
        }

        .ci-temoin-row input {
            flex: 1;
        }

        .ci-temoin-row button {
            background: var(--rh-danger-light);
            color: var(--rh-danger);
            border: none;
            width: 44px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.2rem;
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 768px) {
            .ci-hero {
                padding: 1.25rem 1.35rem;
            }

            .ci-hero h1 {
                font-size: 1.1rem;
            }

            .ci-card-body {
                padding: 1.15rem;
            }

            .ci-step-label {
                font-size: .62rem;
            }

            .ci-step-circle {
                width: 32px;
                height: 32px;
                font-size: .78rem;
            }

            .ci-step::after {
                top: 15px;
                left: calc(50% + 18px);
                right: calc(-50% + 18px);
            }

            .ci-nav-bar {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .ci-nav-bar .ci-btn {
                width: 100%;
            }

            .ci-nav-bar .ci-nav-info {
                text-align: center;
                order: -1;
                margin-bottom: .5rem;
            }

            .ci-recap .ci-recap-row {
                flex-direction: column;
                gap: .15rem;
            }

            .ci-recap strong {
                min-width: auto;
            }
        }
    </style>

    @php
        // Données agent (fallback si non fourni par le contrôleur)
        $agent = $agent ?? auth()->user()?->agent;
        $contact = $agent?->contacts;
        $affectation = $agent?->affectations?->firstWhere('statut', 'active');
        $direction = $affectation?->direction?->libelle ?? '—';
        $departement = $affectation?->departement?->libelle ?? '—';
        $fonction = $affectation?->poste?->libelle ?? '—';
        $n1 = $affectation?->superviseur;
        $nomN1 = $n1 ? trim($n1->nom . ' ' . $n1->prenom) : '—';
        $nomComplet = trim(($agent?->nom ?? '') . ' ' . ($agent?->prenom ?? ''));

        // Liste agents pour dénonciation
        $agents =
            $agents ??
            \App\Models\Agent::where('statut', 'actif')
                ->where('id', '!=', $agent?->id)
                ->orderBy('nom')
                ->orderBy('prenom')
                ->get();
    @endphp

    <div class="page-content" id="appRoot">

        {{-- ============================================================
         BREADCRUMB
    ============================================================ --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3" style="color:var(--rh-primary);font-weight:700;">CONFORMITÉ</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('conflits.index') }}" class="text-decoration-none"
                                style="color: var(--rh-primary);">
                                Mes déclarations
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                            Nouvelle déclaration
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- MESSAGES SESSION --}}
        @if (session('success'))
            <div class="alert alert-success mb-4 border-0 rounded-3" role="alert">
                <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger mb-4 border-0 rounded-3" role="alert">
                <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        {{-- ============================================================
         ÉCRAN 0 : CHOIX DU TYPE
    ============================================================ --}}
        <div id="screenChoice">
            <div class="ci-hero">
                <h1><i class="bx bx-shield-quarter"></i> Nouvelle déclaration de conformité</h1>
                <p>Choisissez le type de déclaration que vous souhaitez effectuer.</p>
            </div>

            <div class="ci-choice-grid">
                {{-- Auto-déclaration --}}
                <a class="ci-choice-card" onclick="App.startFlow('AUTO')">
                    <div class="ci-choice-icon"><i class="bx bx-user-check"></i></div>
                    <h3>Déclaration pour moi-même</h3>
                    <p>Vous déclarez une situation de conflit d'intérêts qui vous concerne personnellement
                        (participation financière, lien familial, activité externe…).</p>
                    <ul class="ci-choice-list">
                        <li><i class="bx bx-time"></i> Environ 3 minutes</li>
                        <li><i class="bx bx-shield"></i> Traitement confidentiel</li>
                        <li><i class="bx bx-check-circle"></i> Réponse sous 5 jours ouvrés</li>
                    </ul>
                    <span class="ci-choice-cta">Commencer <i class="bx bx-right-arrow-alt"></i></span>
                </a>

                {{-- Dénonciation --}}
                <a class="ci-choice-card den" onclick="App.startFlow('DEN')">
                    <div class="ci-choice-icon"><i class="bx bx-error-alt"></i></div>
                    <h3>Dénoncer un autre agent</h3>
                    <p>Vous signalez une situation de conflit d'intérêts impliquant un autre collaborateur. Votre
                        identité sera protégée.</p>
                    <ul class="ci-choice-list">
                        <li><i class="bx bx-time"></i> Environ 5 minutes</li>
                        <li><i class="bx bx-lock"></i> Anonymat garanti (optionnel)</li>
                        <li><i class="bx bx-shield-quarter"></i> Protection du lanceur d'alerte</li>
                    </ul>
                    <span class="ci-choice-cta">Dénoncer <i class="bx bx-right-arrow-alt"></i></span>
                </a>
            </div>

            <div class="ci-info-banner">
                <i class="bx bx-info-circle"></i>
                <div>
                    <strong>Bon à savoir :</strong> Les déclarations sont traitées par la cellule Conformité.
                    Aucune sanction ne peut être prise contre un déclarant de bonne foi, conformément à la politique
                    interne.
                </div>
            </div>
        </div>

        {{-- ============================================================
         FLUX AUTO : 4 ÉTAPES
    ============================================================ --}}
        <div id="flowAuto" class="ci-section-hidden">
            <div class="ci-hero">
                <h1><i class="bx bx-user-check"></i> Déclaration pour moi-même</h1>
                <p>Merci de compléter ce formulaire pour déclarer tout conflit d'intérêts réel, potentiel ou apparent.</p>
            </div>

            <div class="ci-progress-bar-container">
                <div class="ci-steps" id="stepperAuto"></div>
                <div class="ci-progress-line">
                    <div class="ci-progress-line-fill" id="progressFillAuto"></div>
                </div>
            </div>
            {{-- action="{{ route('conflits.storeAuto') }}" --}}
            <form id="formAuto" action="{{ route('conflits.storeAuto') }}" method="POST" novalidate>
                @csrf

                {{-- ÉTAPE 1 --}}
                <div class="ci-step-panel active" data-step="1">
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-user-circle"></i> 1. Identification du collaborateur</h6>
                            <span class="ci-step-badge">Étape 1 / 4</span>
                        </div>
                        <div class="ci-card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="ci-label">Nom et Prénoms</label>
                                    <input type="text" class="form-control ci-readonly" value="{{ $nomComplet }}"
                                        readonly>
                                </div>
                                <div class="col-md-3">
                                    <label class="ci-label">Matricule</label>
                                    <input type="text" class="form-control ci-readonly"
                                        value="{{ $agent?->matricule ?? '—' }}" readonly>
                                </div>
                                <div class="col-md-3">
                                    <label class="ci-label">Fonction</label>
                                    <input type="text" class="form-control ci-readonly" value="{{ $fonction }}"
                                        readonly>
                                </div>
                                <div class="col-md-4">
                                    <label class="ci-label">Direction</label>
                                    <input type="text" class="form-control ci-readonly" value="{{ $direction }}"
                                        readonly>
                                </div>
                                <div class="col-md-4">
                                    <label class="ci-label">Département</label>
                                    <input type="text" class="form-control ci-readonly" value="{{ $departement }}"
                                        readonly>
                                </div>
                                <div class="col-md-4">
                                    <label class="ci-label">Adresse e-mail professionnelle</label>
                                    <input type="email" class="form-control ci-readonly"
                                        value="{{ $contact?->email_pro ?? '—' }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="ci-label">Nom et prénoms du N+1</label>
                                    <input type="text" class="form-control ci-readonly" value="{{ $nomN1 }}"
                                        readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ÉTAPE 2 --}}
                <div class="ci-step-panel" data-step="2">
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-help-circle"></i> 2. Déclaration</h6>
                            <span class="ci-step-badge">Étape 2 / 4</span>
                        </div>
                        <div class="ci-card-body">
                            <div class="mb-4">
                                <label class="ci-label d-block mb-3">
                                    <span class="required">*</span>
                                    Avez-vous actuellement connaissance d'une situation de conflit d'intérêts réel,
                                    potentiel ou apparent à votre niveau ?
                                </label>
                                <div class="ci-radio-group">
                                    <div class="ci-radio ci-radio-oui">
                                        <input type="radio" id="auto_oui" name="reponse_q1" value="OUI"
                                            @checked(old('reponse_q1') === 'OUI')>
                                        <label for="auto_oui"><i class="bx bx-check-circle"></i> Oui</label>
                                    </div>
                                    <div class="ci-radio">
                                        <input type="radio" id="auto_non" name="reponse_q1" value="NON"
                                            @checked(old('reponse_q1') === 'NON')>
                                        <label for="auto_non"><i class="bx bx-x-circle"></i> Non</label>
                                    </div>
                                </div>
                                @error('reponse_q1')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div id="auto_blocNon" class="ci-section-hidden">
                                <div class="ci-dynamic-block">
                                    <div class="ci-block-title"><i class="bx bx-check-shield"></i> Déclaration sur
                                        l'honneur</div>
                                    <div class="ci-honneur">
                                        <strong>Engagement du déclarant</strong>
                                        Je certifie sur l'honneur ne pas être en situation de conflit d'intérêts réel,
                                        potentiel ou apparent à la date de la présente déclaration et m'engage à
                                        signaler toute situation future pouvant constituer un conflit d'intérêts.
                                    </div>
                                    <div class="ci-consent-item">
                                        <input type="checkbox" id="auto_certification" name="certification_honneur"
                                            value="1" @checked(old('certification_honneur'))>
                                        <label for="auto_certification"><span class="required">*</span> Je certifie sur
                                            l'honneur l'exactitude des informations déclarées ci-dessus.</label>
                                    </div>
                                    @error('certification_honneur')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div id="auto_blocOui" class="ci-section-hidden">
                                <div class="mb-4">
                                    <label class="ci-label d-block mb-3">
                                        <span class="required">*</span> Nature du conflit d'intérêts
                                        <span
                                            style="background:var(--rh-danger-light);color:var(--rh-danger);font-size:.68rem;font-weight:700;padding:.2rem .55rem;border-radius:4px;text-transform:uppercase;margin-left:.5rem;">Plusieurs
                                            choix possibles</span>
                                    </label>
                                    <div class="ci-checkbox-group">
                                        @php
                                            $natures = [
                                                'PARTICIPATION_FINANCIERE' =>
                                                    'Participation financière dans une entreprise partenaire ou prestataire',
                                                'LIEN_FAMILIAL' =>
                                                    'Lien familial avec un client, fournisseur ou partenaire',
                                                'ACTIVITE_EXTERNE' => 'Activité professionnelle externe',
                                                'FONCTION_ADMINISTRATEUR' =>
                                                    "Fonction d'administrateur ou de dirigeant dans une autre structure",
                                                'RELATION_PERSONNELLE' =>
                                                    'Relation personnelle pouvant influencer une décision professionnelle',
                                                'CADEAUX_AVANTAGES' => 'Cadeaux, avantages ou invitations reçus',
                                                'AUTRE' => 'Autre',
                                            ];
                                            $selected = old('nature_conflit', []);
                                        @endphp
                                        @foreach ($natures as $key => $label)
                                            <label class="ci-checkbox">
                                                <input type="checkbox" name="nature_conflit[]"
                                                    value="{{ $key }}" class="nature-checkbox"
                                                    data-nature="{{ $key }}" @checked(in_array($key, $selected))>
                                                <span>{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('nature_conflit')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div id="auto_blocSociete" class="ci-section-hidden">
                                    <div class="ci-dynamic-block">
                                        <div class="ci-block-title"><i class="bx bx-buildings"></i> Société ou
                                            organisation concernée</div>
                                        <label class="ci-label"><span class="required">*</span> Nom de la société ou
                                            organisation</label>
                                        <input type="text" class="form-control" name="personne_societe_concernee"
                                            maxlength="255" value="{{ old('personne_societe_concernee') }}"
                                            placeholder="Ex. Société ABC, Cabinet XYZ...">
                                        @error('personne_societe_concernee')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div id="auto_blocClient" class="ci-section-hidden">
                                    <div class="ci-dynamic-block">
                                        <div class="ci-block-title"><i class="bx bx-link"></i> Client, fournisseur ou
                                            partenaire concerné</div>
                                        <label class="ci-label"><span class="required">*</span> Nom du client, fournisseur
                                            ou partenaire</label>
                                        <input type="text" class="form-control" name="client_fournisseur_partenaire"
                                            maxlength="255" value="{{ old('client_fournisseur_partenaire') }}"
                                            placeholder="Ex. Client ABC...">
                                        @error('client_fournisseur_partenaire')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div id="auto_blocRelation" class="ci-section-hidden">
                                    <div class="ci-dynamic-block">
                                        <div class="ci-block-title"><i class="bx bx-user"></i> Relation personnelle —
                                            Personne concernée</div>
                                        <label class="ci-label d-block mb-2"><span class="required">*</span> La personne
                                            est-elle en interne ou en externe ?</label>
                                        <div class="ci-radio-group mb-3">
                                            <div class="ci-radio">
                                                <input type="radio" id="auto_rel_int" name="relation_type"
                                                    value="INTERNE" @checked(old('relation_type') === 'INTERNE')>
                                                <label for="auto_rel_int"><i class="bx bx-buildings"></i> En interne
                                                    (Agent YAKO AFRICA)</label>
                                            </div>
                                            <div class="ci-radio">
                                                <input type="radio" id="auto_rel_ext" name="relation_type"
                                                    value="EXTERNE" @checked(old('relation_type') === 'EXTERNE')>
                                                <label for="auto_rel_ext"><i class="bx bx-world"></i> En externe
                                                    (Fournisseur , partenaire ou personnage public)</label>
                                            </div>
                                        </div>
                                        <div id="auto_rel_interne" class="ci-section-hidden">
                                            <label class="ci-label"><span class="required">*</span> Sélectionnez l'agent
                                                concerné</label>
                                            <select class="form-select" name="relation_agent_id">
                                                <option value="">— Sélectionner un agent —</option>
                                                @foreach ($agents as $a)
                                                    <option value="{{ $a->id }}" @selected(old('relation_agent_id') == $a->id)>
                                                        {{ $a->nom }} {{ $a->prenom }} - {{ $a->matricule }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('relation_agent_id')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div id="auto_rel_externe" class="ci-section-hidden">
                                            <label class="ci-label"><span class="required">*</span> Nom et prénoms de la
                                                personne</label>
                                            <input type="text" class="form-control" name="relation_nom_externe"
                                                maxlength="255" value="{{ old('relation_nom_externe') }}"
                                                placeholder="Ex. M. KOUAME Jean">
                                            @error('relation_nom_externe')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div id="auto_blocCadeaux" class="ci-section-hidden">
                                    <div class="ci-dynamic-block">
                                        <div class="ci-block-title"><i class="bx bx-gift"></i> Cadeaux, avantages ou
                                            invitations</div>
                                        <label class="ci-label d-block mb-2"><span class="required">*</span> Interne ou
                                            externe ?</label>
                                        <div class="ci-radio-group mb-3">
                                            <div class="ci-radio">
                                                <input type="radio" id="auto_cad_int" name="cadeau_type"
                                                    value="INTERNE" @checked(old('cadeau_type') === 'INTERNE')>
                                                <label for="auto_cad_int"><i class="bx bx-buildings"></i> En interne
                                                    (Agent YAKO AFRICA) </label>
                                            </div>
                                            <div class="ci-radio">
                                                <input type="radio" id="auto_cad_ext" name="cadeau_type"
                                                    value="EXTERNE" @checked(old('cadeau_type') === 'EXTERNE')>
                                                <label for="auto_cad_ext"><i class="bx bx-world"></i> En externe
                                                    (Fournisseur , partenaire ou personnage public)</label>
                                            </div>
                                        </div>
                                        <div id="auto_cad_interne" class="ci-section-hidden">
                                            <label class="ci-label"><span class="required">*</span> Agent concerné</label>
                                            <select class="form-select" name="cadeau_agent_id">
                                                <option value="">— Sélectionner —</option>
                                                @foreach ($agents as $a)
                                                    <option value="{{ $a->id }}" @selected(old('cadeau_agent_id') == $a->id)>
                                                        {{ $a->nom }} {{ $a->prenom }} - {{ $a->matricule }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('cadeau_agent_id')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div id="auto_cad_externe" class="ci-section-hidden">
                                            <label class="ci-label"><span class="required">*</span> Nom et prénoms</label>
                                            <input type="text" class="form-control" name="cadeau_nom_externe"
                                                maxlength="255" value="{{ old('cadeau_nom_externe') }}"
                                                placeholder="Ex. M. KONE Ibrahim">
                                            @error('cadeau_nom_externe')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="ci-label"><span class="required">*</span> Description détaillée</label>
                                    <textarea class="form-control" name="description_detaillee" rows="4" maxlength="2000"
                                        placeholder="Décrivez précisément la situation...">{{ old('description_detaillee') }}</textarea>
                                    <div class="ci-char-count"><span class="count">0</span> / 2000 caractères (min. 10)
                                    </div>
                                    @error('description_detaillee')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="ci-label">Depuis quelle date cette situation existe-t-elle ? <span
                                                class="ci-optional">(optionnel)</span></label>
                                        <input type="date" class="form-control" name="date_debut_situation"
                                            value="{{ old('date_debut_situation') }}" max="{{ date('Y-m-d') }}">
                                        @error('date_debut_situation')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="ci-label d-block mb-2"><span class="required">*</span> Cette
                                            situation influence-t-elle vos décisions professionnelles ?</label>
                                        <div class="d-flex gap-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="influence_decisions"
                                                    id="auto_inf_oui" value="OUI" @checked(old('influence_decisions') === 'OUI')>
                                                <label class="form-check-label ci-label" for="auto_inf_oui">Oui</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="influence_decisions"
                                                    id="auto_inf_non" value="NON" @checked(old('influence_decisions') === 'NON')>
                                                <label class="form-check-label ci-label" for="auto_inf_non">Non</label>
                                            </div>
                                        </div>
                                        @error('influence_decisions')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label class="ci-label">Mesures déjà prises <span
                                            class="ci-optional">(optionnel)</span></label>
                                    <textarea class="form-control" name="mesures_prises" rows="3" maxlength="1000"
                                        placeholder="Ex. J'ai informé mon supérieur...">{{ old('mesures_prises') }}</textarea>
                                    @error('mesures_prises')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ÉTAPE 3 --}}
                <div class="ci-step-panel" data-step="3">
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-lock-alt"></i> 3. Notice de confidentialité et consentement</h6>
                            <span class="ci-step-badge">Étape 3 / 4</span>
                        </div>
                        <div class="ci-card-body">
                            <div class="ci-consent-box">
                                <div class="ci-notice">
                                    <h5>Notice de confidentialité — Déclaration des conflits d'intérêts</h5>
                                    <p>Dans le cadre de son dispositif de gouvernance, d'éthique et de conformité, la
                                        société procède à la collecte des déclarations de conflits d'intérêts de
                                        l'ensemble de son personnel.</p>
                                    <p>Les informations recueillies ont pour finalité de détecter, prévenir et gérer les
                                        situations de conflits d'intérêts réelles, potentielles ou apparentes.</p>
                                    <h6>Utilisation des données</h6>
                                    <ul>
                                        <li>L'analyse des situations déclarées ;</li>
                                        <li>L'évaluation des risques de conflits d'intérêts ;</li>
                                        <li>La mise en œuvre de mesures adaptées ;</li>
                                        <li>Le respect des exigences réglementaires.</li>
                                    </ul>
                                    <h6>Engagement du déclarant</h6>
                                    <p>Chaque collaborateur est tenu de fournir des informations exactes, complètes et
                                        sincères.</p>
                                </div>
                                <div class="ci-consent-item">
                                    <input type="checkbox" id="auto_lecture" name="lecture_notice" value="1"
                                        @checked(old('lecture_notice'))>
                                    <label for="auto_lecture"><span class="required">*</span> J'ai lu et j'accepte la
                                        présente notice de confidentialité.</label>
                                </div>
                                @error('lecture_notice')
                                    <div class="text-danger small mt-1 mb-2">{{ $message }}</div>
                                @enderror
                                <div class="ci-consent-item">
                                    <input type="checkbox" id="auto_autorisation" name="autorisation_traitement"
                                        value="1" @checked(old('autorisation_traitement'))>
                                    <label for="auto_autorisation"><span class="required">*</span> J'autorise le
                                        traitement de mes données dans le cadre de la gestion des conflits
                                        d'intérêts.</label>
                                </div>
                                @error('autorisation_traitement')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ÉTAPE 4 --}}
                <div class="ci-step-panel" data-step="4">
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-check-shield"></i> 4. Déclaration et engagement</h6>
                            <span class="ci-step-badge">Étape 4 / 4</span>
                        </div>
                        <div class="ci-card-body">
                            <div class="ci-honneur">
                                <strong>Engagement final</strong>
                                En soumettant cette déclaration, je reconnais avoir pris connaissance de la politique de
                                gestion des conflits d'intérêts de l'entreprise et je certifie sincères les informations
                                communiquées.
                            </div>
                            <div class="ci-consent-item">
                                <input type="checkbox" id="auto_engagement" name="engagement_declarant" value="1"
                                    @checked(old('engagement_declarant'))>
                                <label for="auto_engagement"><span class="required">*</span> Je reconnais avoir pris
                                    connaissance de la politique et certifie sincères les informations communiquées.</label>
                            </div>
                            @error('engagement_declarant')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror

                            <div class="ci-dynamic-block mt-4">
                                <div class="ci-block-title"><i class="bx bx-list-check"></i> Récapitulatif</div>
                                <div class="ci-recap" id="auto_recap"><em class="text-muted">Le récapitulatif s'affichera
                                        automatiquement.</em></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- NAV --}}
                <div class="ci-nav-bar">
                    <button type="button" class="ci-btn ci-btn-outline" data-action="prev">
                        <i class="bx bx-chevron-left"></i> Précédent
                    </button>
                    <div class="ci-nav-info" data-info>Étape 1 sur 4</div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('conflits.index') }}" class="ci-btn ci-btn-outline d-none d-sm-inline-flex">
                            <i class="bx bx-x"></i> Annuler
                        </a>
                        <button type="button" class="ci-btn ci-btn-primary" data-action="next">
                            Suivant <i class="bx bx-chevron-right"></i>
                        </button>
                        <button type="submit" class="ci-btn ci-btn-gold ci-section-hidden" data-action="submit">
                            <i class="bx bx-send"></i> Soumettre
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- ============================================================
         FLUX DEN : 5 ÉTAPES
    ============================================================ --}}
        <div id="flowDen" class="ci-section-hidden">
            <div class="ci-hero danger">
                <h1><i class="bx bx-error-alt"></i> Dénonciation d'un agent</h1>
                <p>Vous signalez une situation impliquant un autre collaborateur. Votre identité sera protégée.</p>
            </div>

            <div class="ci-progress-bar-container">
                <div class="ci-steps" id="stepperDen"></div>
                <div class="ci-progress-line">
                    <div class="ci-progress-line-fill" id="progressFillDen"></div>
                </div>
            </div>
            {{-- {{ route('conflits.storeDenonciation') }} --}}
            <form id="formDen" action="{{ route('conflits.storeDenonciation') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

                {{-- ÉTAPE 1 : Dénonciateur --}}
                <div class="ci-step-panel active" data-step="1">
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-user-circle"></i> 1. Identification du dénonciateur</h6>
                            <span class="ci-step-badge">Étape 1 / 5</span>
                        </div>
                        <div class="ci-card-body">
                            <div class="ci-info-banner den mb-3">
                                <i class="bx bx-lock"></i>
                                <div>Vos informations personnelles ne seront pas communiquées à l'agent concerné.</div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="ci-label">Nom et Prénoms</label>
                                    <input type="text" class="form-control ci-readonly" value="{{ $nomComplet }}"
                                        readonly>
                                </div>
                                <div class="col-md-3">
                                    <label class="ci-label">Matricule</label>
                                    <input type="text" class="form-control ci-readonly"
                                        value="{{ $agent?->matricule ?? '—' }}" readonly>
                                </div>
                                <div class="col-md-3">
                                    <label class="ci-label">Fonction</label>
                                    <input type="text" class="form-control ci-readonly" value="{{ $fonction }}"
                                        readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="ci-label">Direction</label>
                                    <input type="text" class="form-control ci-readonly" value="{{ $direction }}"
                                        readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="ci-label">E-mail professionnel</label>
                                    <input type="email" class="form-control ci-readonly"
                                        value="{{ $contact?->email_pro ?? '—' }}" readonly>
                                </div>
                            </div>
                            <div class="ci-consent-item mt-3">
                                <input type="checkbox" id="den_anonyme" name="souhaite_anonyme" value="1"
                                    @checked(old('souhaite_anonyme'))>
                                <label for="den_anonyme"><i class="bx bx-hide"></i> Je souhaite rester anonyme vis-à-vis
                                    de l'agent dénoncé</label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ÉTAPE 2 : Agent dénoncé --}}
                <div class="ci-step-panel" data-step="2">
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-user-x"></i> 2. Identification de l'agent dénoncé</h6>
                            <span class="ci-step-badge">Étape 2 / 5</span>
                        </div>
                        <div class="ci-card-body">
                            <div class="mb-4">
                                <label class="ci-label"><span class="required">*</span> Sélectionnez l'agent concerné par
                                    la dénonciation</label>
                                <select class="form-select" id="den_agent_id" name="agent_denonce_id">
                                    <option value="">— Rechercher un agent —</option>
                                    @foreach ($agents as $a)
                                        <option value="{{ $a->id }}" @selected(old('agent_denonce_id') == $a->id)>
                                            {{ $a->nom }} {{ $a->prenom }} - {{ $a->matricule }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text"><i class="bx bx-info-circle"></i> Si l'agent n'est pas dans la
                                    liste, cochez la case ci-dessous.</div>
                                @error('agent_denonce_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="ci-consent-item">
                                <input type="checkbox" id="den_agent_externe" name="agent_externe" value="1"
                                    @checked(old('agent_externe'))>
                                <label for="den_agent_externe">L'agent concerné n'est pas dans la liste (externe, ancien
                                    agent, prestataire...)</label>
                            </div>
                            <div id="den_agent_externe_bloc" class="ci-section-hidden mt-3">
                                <div class="ci-dynamic-block">
                                    <div class="ci-block-title"><i class="bx bx-user-plus"></i> Informations sur la
                                        personne</div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="ci-label"><span class="required">*</span> Nom et prénoms</label>
                                            <input type="text" class="form-control" name="agent_denonce_nom"
                                                maxlength="255" value="{{ old('agent_denonce_nom') }}"
                                                placeholder="Ex. M. KONE Ibrahim">
                                            @error('agent_denonce_nom')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="ci-label">Fonction / société</label>
                                            <input type="text" class="form-control" name="agent_denonce_fonction"
                                                maxlength="255" value="{{ old('agent_denonce_fonction') }}"
                                                placeholder="Ex. Directeur Commercial">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ÉTAPE 3 : Faits constatés --}}
                <div class="ci-step-panel" data-step="3">
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-file-find"></i> 3. Faits constatés</h6>
                            <span class="ci-step-badge">Étape 3 / 5</span>
                        </div>
                        <div class="ci-card-body">
                            <div class="mb-4">
                                <label class="ci-label d-block mb-3">
                                    <span class="required">*</span> Nature du conflit observé
                                </label>
                                <div class="ci-checkbox-group">
                                    @php $selectedDen = old('nature_conflit', []); @endphp
                                    @foreach ($natures as $key => $label)
                                        <label class="ci-checkbox">
                                            <input type="checkbox" name="nature_conflit[]" value="{{ $key }}"
                                                class="nature-checkbox" data-nature="{{ $key }}"
                                                @checked(in_array($key, $selectedDen))>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('nature_conflit')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="ci-label"><span class="required">*</span> Description détaillée des faits
                                    constatés</label>
                                <textarea class="form-control" name="faits_constates" rows="5" maxlength="3000"
                                    placeholder="Décrivez précisément les faits observés : contexte, dates, personnes impliquées, décisions concernées...">{{ old('faits_constates') }}</textarea>
                                <div class="ci-char-count"><span class="count">0</span> / 3000 caractères (min. 50)</div>
                                @error('faits_constates')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="ci-label">Date des faits <span
                                            class="ci-optional">(optionnel)</span></label>
                                    <input type="date" class="form-control" name="date_faits"
                                        value="{{ old('date_faits') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="ci-label">Lieu des faits <span
                                            class="ci-optional">(optionnel)</span></label>
                                    <input type="text" class="form-control" name="lieu_faits" maxlength="255"
                                        value="{{ old('lieu_faits') }}" placeholder="Ex. Siège social, Agence Cocody...">
                                </div>
                            </div>

                            {{-- Témoins dynamiques --}}
                            <div class="mb-4">
                                <label class="ci-label d-block mb-2">Témoins éventuels <span
                                        class="ci-optional">(optionnel)</span></label>
                                <div id="den_temoins_container">
                                    @if (old('temoins'))
                                        @foreach (old('temoins') as $t)
                                            <div class="ci-temoin-row">
                                                <input type="text" class="form-control" name="temoins[]"
                                                    value="{{ $t }}" placeholder="Nom et prénoms du témoin">
                                                <button type="button"
                                                    onclick="this.parentElement.remove(); App.decrementTemoin();">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <button type="button" class="ci-btn ci-btn-outline" id="den_add_temoin">
                                    <i class="bx bx-plus"></i> Ajouter un témoin
                                </button>
                            </div>

                            {{-- Preuves --}}
                            <div class="mb-4">
                                <label class="ci-label d-block mb-2">Pièces justificatives <span
                                        class="ci-optional">(optionnel)</span></label>
                                <div class="ci-upload-zone" id="den_upload_zone">
                                    <i class="bx bx-cloud-upload"></i>
                                    <p><strong>Cliquez</strong> ou glissez-déposez vos fichiers ici</p>
                                    <small>PDF, JPG, PNG — Max 5 Mo par fichier (5 fichiers max)</small>
                                    <input type="file" id="den_files" name="fichiers[]" multiple
                                        accept=".pdf,.jpg,.jpeg,.png" style="display:none;">
                                </div>
                                <ul class="ci-upload-list" id="den_files_list"></ul>
                                @error('fichiers.*')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Niveau d'urgence --}}
                            <div class="mb-4">
                                <label class="ci-label d-block mb-3"><span class="required">*</span> Niveau
                                    d'urgence</label>
                                <div class="ci-radio-group">
                                    <div class="ci-radio">
                                        <input type="radio" id="den_urg_faible" name="niveau_urgence" value="FAIBLE"
                                            @checked(old('niveau_urgence') === 'FAIBLE')>
                                        <label for="den_urg_faible"><i class="bx bx-time"></i> Faible</label>
                                    </div>
                                    <div class="ci-radio">
                                        <input type="radio" id="den_urg_moyen" name="niveau_urgence" value="MOYEN"
                                            @checked(old('niveau_urgence') === 'MOYEN')>
                                        <label for="den_urg_moyen"><i class="bx bx-error"></i> Moyen</label>
                                    </div>
                                    <div class="ci-radio">
                                        <input type="radio" id="den_urg_eleve" name="niveau_urgence" value="ELEVE"
                                            @checked(old('niveau_urgence') === 'ELEVE')>
                                        <label for="den_urg_eleve"><i class="bx bx-error-circle"></i> Élevé</label>
                                    </div>
                                    <div class="ci-radio ci-radio-critique">
                                        <input type="radio" id="den_urg_critique" name="niveau_urgence"
                                            value="CRITIQUE" @checked(old('niveau_urgence') === 'CRITIQUE')>
                                        <label for="den_urg_critique"><i class="bx bx-alarm-exclamation"></i>
                                            Critique</label>
                                    </div>
                                </div>
                                @error('niveau_urgence')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="ci-label">Impact estimé <span class="ci-optional">(optionnel)</span></label>
                                <textarea class="form-control" name="impact_estime" rows="3" maxlength="1000"
                                    placeholder="Ex. Risque financier, atteinte à l'image, décision biaisée...">{{ old('impact_estime') }}</textarea>
                            </div>

                            <div class="ci-consent-item mb-3">
                                <input type="checkbox" id="den_deja_signale" name="deja_signale" value="1"
                                    @checked(old('deja_signale'))>
                                <label for="den_deja_signale">Cette situation a déjà été signalée en interne</label>
                            </div>
                            <div id="den_signale_bloc" class="ci-section-hidden">
                                <div class="ci-dynamic-block">
                                    <label class="ci-label">À qui a-t-elle été signalée ?</label>
                                    <input type="text" class="form-control" name="signale_a" maxlength="255"
                                        value="{{ old('signale_a') }}" placeholder="Ex. Manager, RH, Compliance...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ÉTAPE 4 : Consentement + Protection --}}
                <div class="ci-step-panel" data-step="4">
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-lock-alt"></i> 4. Consentement et protection</h6>
                            <span class="ci-step-badge">Étape 4 / 5</span>
                        </div>
                        <div class="ci-card-body">
                            <div class="ci-consent-box">
                                <div class="ci-notice">
                                    <h5>Notice spécifique — Dénonciation de conflit d'intérêts</h5>
                                    <p>Cette procédure s'inscrit dans le dispositif de <strong>protection du lanceur
                                            d'alerte</strong> de YAKO AFRICA.</p>
                                    <p>Conformément à la politique interne et aux dispositions légales en vigueur :</p>
                                    <ul>
                                        <li>Aucune mesure de rétorsion ne peut être prise contre un déclarant de bonne foi ;
                                        </li>
                                        <li>Votre identité ne sera pas divulguée à l'agent dénoncé sans votre accord ;</li>
                                        <li>Vous pouvez demander à rester anonyme vis-à-vis de l'agent concerné ;</li>
                                        <li>Vous pouvez demander la protection du lanceur d'alerte.</li>
                                    </ul>
                                    <h6>Vos droits</h6>
                                    <p>Vous disposez d'un droit d'accès, de rectification et d'effacement de vos données,
                                        dans les limites prévues par la réglementation.</p>
                                </div>
                                <div class="ci-consent-item">
                                    <input type="checkbox" id="den_lecture" name="lecture_notice" value="1"
                                        @checked(old('lecture_notice'))>
                                    <label for="den_lecture"><span class="required">*</span> J'ai lu et j'accepte la
                                        présente notice de confidentialité.</label>
                                </div>
                                @error('lecture_notice')
                                    <div class="text-danger small mt-1 mb-2">{{ $message }}</div>
                                @enderror
                                <div class="ci-consent-item">
                                    <input type="checkbox" id="den_autorisation" name="autorisation_traitement"
                                        value="1" @checked(old('autorisation_traitement'))>
                                    <label for="den_autorisation"><span class="required">*</span> J'autorise le traitement
                                        de mes données.</label>
                                </div>
                                @error('autorisation_traitement')
                                    <div class="text-danger small mt-1 mb-2">{{ $message }}</div>
                                @enderror
                                <div class="ci-consent-item">
                                    <input type="checkbox" id="den_protection" name="protection_denonciateur"
                                        value="1" @checked(old('protection_denonciateur'))>
                                    <label for="den_protection"><i class="bx bx-shield-quarter"></i> Je demande la
                                        protection du lanceur d'alerte.</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ÉTAPE 5 : Engagement + Récap --}}
                <div class="ci-step-panel" data-step="5">
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-check-shield"></i> 5. Déclaration et engagement</h6>
                            <span class="ci-step-badge">Étape 5 / 5</span>
                        </div>
                        <div class="ci-card-body">
                            <div class="ci-honneur danger">
                                <strong>Engagement du dénonciateur</strong>
                                Je certifie que les faits rapportés sont exacts, rapportés de bonne foi et sans
                                intention de nuire. Je comprends que toute fausse déclaration intentionnelle pourrait
                                entraîner des sanctions disciplinaires.
                            </div>
                            <div class="ci-consent-item">
                                <input type="checkbox" id="den_engagement" name="engagement_declarant" value="1"
                                    @checked(old('engagement_declarant'))>
                                <label for="den_engagement"><span class="required">*</span> Je certifie l'exactitude des
                                    faits rapportés et déclare agir de bonne foi.</label>
                            </div>
                            @error('engagement_declarant')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror

                            <div class="ci-dynamic-block mt-4">
                                <div class="ci-block-title"><i class="bx bx-list-check"></i> Récapitulatif</div>
                                <div class="ci-recap" id="den_recap"><em class="text-muted">Le récapitulatif s'affichera
                                        automatiquement.</em></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- NAV --}}
                <div class="ci-nav-bar">
                    <button type="button" class="ci-btn ci-btn-outline" data-action="prev">
                        <i class="bx bx-chevron-left"></i> Précédent
                    </button>
                    <div class="ci-nav-info" data-info>Étape 1 sur 5</div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('conflits.index') }}" class="ci-btn ci-btn-outline d-none d-sm-inline-flex">
                            <i class="bx bx-x"></i> Annuler
                        </a>
                        <button type="button" class="ci-btn ci-btn-danger" data-action="next">
                            Suivant <i class="bx bx-chevron-right"></i>
                        </button>
                        <button type="submit" class="ci-btn ci-btn-gold ci-section-hidden" data-action="submit">
                            <i class="bx bx-send"></i> Soumettre la dénonciation
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>

    <script>
        /* ====================================================================
       APP — Wizard multi-étapes (AUTO & DEN)
       ==================================================================== */
        const App = (function() {

            const FLOWS = {
                AUTO: {
                    rootId: 'flowAuto',
                    formId: 'formAuto',
                    stepperId: 'stepperAuto',
                    progressId: 'progressFillAuto',
                    totalSteps: 4,
                    steps: [{
                        label: 'Identification'
                    }, {
                        label: 'Déclaration'
                    }, {
                        label: 'Consentement'
                    }, {
                        label: 'Engagement'
                    }]
                },
                DEN: {
                    rootId: 'flowDen',
                    formId: 'formDen',
                    stepperId: 'stepperDen',
                    progressId: 'progressFillDen',
                    totalSteps: 5,
                    steps: [{
                        label: 'Dénonciateur'
                    }, {
                        label: 'Agent visé'
                    }, {
                        label: 'Faits'
                    }, {
                        label: 'Consentement'
                    }, {
                        label: 'Engagement'
                    }]
                }
            };

            let currentFlow = null;
            let currentStep = 1;
            let tempFiles = [];
            let temoinCounter = 0;

            /* ---- NAVIGATION ---- */
            function showScreen(id) {
                ['screenChoice', 'flowAuto', 'flowDen'].forEach(sid => {
                    const el = document.getElementById(sid);
                    if (el) el.classList.toggle('ci-section-hidden', sid !== id);
                });
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function startFlow(type) {
                currentFlow = type;
                currentStep = 1;
                buildStepper(type);
                showScreen(FLOWS[type].rootId);
                updateStepper(type);
            }

            /* ---- STEPPER ---- */
            function buildStepper(type) {
                const cfg = FLOWS[type];
                const container = document.getElementById(cfg.stepperId);
                container.innerHTML = '';
                cfg.steps.forEach((s, i) => {
                    const step = i + 1;
                    const div = document.createElement('div');
                    div.className = 'ci-step';
                    div.dataset.step = step;
                    div.innerHTML =
                        `<div class="ci-step-circle">${step}</div><div class="ci-step-label">${s.label}</div>`;
                    div.addEventListener('click', () => {
                        if (step < currentStep) {
                            currentStep = step;
                            updateStepper(type);
                        } else if (step > currentStep) {
                            for (let i = currentStep; i < step; i++) {
                                const errs = validateStep(type, i);
                                if (errs.length) {
                                    alert(errs.join('\n'));
                                    return;
                                }
                            }
                            currentStep = step;
                            updateStepper(type);
                        }
                    });
                    container.appendChild(div);
                });
            }

            function updateStepper(type) {
                const cfg = FLOWS[type];
                const root = document.getElementById(cfg.rootId);
                const stepEls = root.querySelectorAll('.ci-step');
                const panels = root.querySelectorAll('.ci-step-panel');
                const progressFill = document.getElementById(cfg.progressId);
                const info = root.querySelector('[data-info]');
                const btnPrev = root.querySelector('[data-action="prev"]');
                const btnNext = root.querySelector('[data-action="next"]');
                const btnSubmit = root.querySelector('[data-action="submit"]');

                stepEls.forEach(el => {
                    const step = parseInt(el.dataset.step);
                    const circle = el.querySelector('.ci-step-circle');
                    el.classList.remove('active', 'done', 'completed');
                    if (step < currentStep) {
                        el.classList.add('done', 'completed');
                        circle.classList.add('done');
                        circle.innerHTML = '<i class="bx bx-check"></i>';
                    } else if (step === currentStep) {
                        el.classList.add('active');
                        circle.classList.add('active');
                        circle.textContent = step;
                    } else {
                        circle.classList.remove('active', 'done');
                        circle.textContent = step;
                    }
                });

                progressFill.style.width = ((currentStep / cfg.totalSteps) * 100) + '%';
                info.textContent = `Étape ${currentStep} sur ${cfg.totalSteps}`;

                btnPrev.disabled = currentStep === 1;
                if (currentStep === cfg.totalSteps) {
                    btnNext.classList.add('ci-section-hidden');
                    btnSubmit.classList.remove('ci-section-hidden');
                } else {
                    btnNext.classList.remove('ci-section-hidden');
                    btnSubmit.classList.add('ci-section-hidden');
                }

                panels.forEach(p => p.classList.toggle('active', parseInt(p.dataset.step) === currentStep));
                if (currentStep === cfg.totalSteps) buildRecap(type);
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            /* ---- VALIDATION ---- */
            function validateStep(type, step) {
                const errors = [];
                const form = document.getElementById(FLOWS[type].formId);
                const $ = (sel) => form.querySelector(sel);

                if (type === 'AUTO') {
                    if (step === 1) return errors;
                    if (step === 2) {
                        const rep = form.querySelector('input[name="reponse_q1"]:checked');
                        if (!rep) {
                            errors.push('Veuillez répondre à la question principale.');
                            return errors;
                        }
                        if (rep.value === 'NON') {
                            if (!$('#auto_certification').checked) errors.push(
                                "Veuillez certifier votre déclaration sur l'honneur.");
                        } else {
                            const natures = Array.from(form.querySelectorAll('.nature-checkbox:checked')).map(c => c
                                .value);
                            if (!natures.length) {
                                errors.push('Veuillez sélectionner au moins une nature de conflit.');
                                return errors;
                            }
                            const besoinSociete = ['PARTICIPATION_FINANCIERE', 'ACTIVITE_EXTERNE',
                                'FONCTION_ADMINISTRATEUR'
                            ].some(n => natures.includes(n));
                            const besoinClient = natures.includes('LIEN_FAMILIAL');
                            const besoinRelation = natures.includes('RELATION_PERSONNELLE');
                            const besoinCadeaux = natures.includes('CADEAUX_AVANTAGES');

                            if (besoinSociete && !$('input[name="personne_societe_concernee"]').value.trim())
                                errors.push("Veuillez préciser la société ou l'organisation concernée.");
                            if (besoinClient && !$('input[name="client_fournisseur_partenaire"]').value.trim())
                                errors.push('Veuillez préciser le client, fournisseur ou partenaire.');

                            if (besoinRelation) {
                                const relType = form.querySelector('input[name="relation_type"]:checked')?.value;
                                if (!relType) errors.push(
                                    'Veuillez préciser si la relation est interne ou externe.');
                                else if (relType === 'INTERNE' && !$('select[name="relation_agent_id"]').value)
                                    errors.push("Veuillez sélectionner l'agent concerné.");
                                else if (relType === 'EXTERNE' && !$('input[name="relation_nom_externe"]').value
                                    .trim())
                                    errors.push('Veuillez préciser le nom et prénoms de la personne.');
                            }
                            if (besoinCadeaux) {
                                const cadType = form.querySelector('input[name="cadeau_type"]:checked')?.value;
                                if (!cadType) errors.push(
                                    'Veuillez préciser si les cadeaux sont internes ou externes.');
                                else if (cadType === 'INTERNE' && !$('select[name="cadeau_agent_id"]').value)
                                    errors.push("Veuillez sélectionner l'agent concerné.");
                                else if (cadType === 'EXTERNE' && !$('input[name="cadeau_nom_externe"]').value
                                    .trim())
                                    errors.push('Veuillez préciser le nom et prénoms de la personne.');
                            }
                            if ($('textarea[name="description_detaillee"]').value.trim().length < 10)
                                errors.push('Description détaillée : minimum 10 caractères.');
                            if (!form.querySelector('input[name="influence_decisions"]:checked'))
                                errors.push('Veuillez préciser si la situation influence vos décisions.');
                        }
                    }
                    if (step === 3) {
                        if (!$('#auto_lecture').checked) errors.push(
                            'Veuillez accepter la notice de confidentialité.');
                        if (!$('#auto_autorisation').checked) errors.push(
                            'Veuillez autoriser le traitement des données.');
                    }
                }

                if (type === 'DEN') {
                    if (step === 1) return errors;
                    if (step === 2) {
                        const agentExterne = $('#den_agent_externe').checked;
                        if (!agentExterne && !$('#den_agent_id').value)
                            errors.push('Veuillez sélectionner un agent dans la liste.');
                        if (agentExterne && !$('input[name="agent_denonce_nom"]').value.trim())
                            errors.push("Veuillez préciser le nom et prénoms de la personne.");
                    }
                    if (step === 3) {
                        const natures = form.querySelectorAll('.nature-checkbox:checked');
                        if (!natures.length) errors.push('Veuillez sélectionner au moins une nature.');
                        if ($('textarea[name="faits_constates"]').value.trim().length < 50)
                            errors.push('Description des faits : minimum 50 caractères.');
                        if (!form.querySelector('input[name="niveau_urgence"]:checked'))
                            errors.push("Veuillez préciser le niveau d'urgence.");
                    }
                    if (step === 4) {
                        if (!$('#den_lecture').checked) errors.push('Veuillez accepter la notice.');
                        if (!$('#den_autorisation').checked) errors.push('Veuillez autoriser le traitement.');
                    }
                }

                return errors;
            }

            /* ---- RECAP ---- */
            function buildRecap(type) {
                const form = document.getElementById(FLOWS[type].formId);
                const recapEl = document.getElementById(type === 'AUTO' ? 'auto_recap' : 'den_recap');
                const $ = (sel) => form.querySelector(sel);
                let html = '';
                const row = (label, value) =>
                    `<div class="ci-recap-row"><strong>${label}</strong><span>${value}</span></div>`;

                if (type === 'AUTO') {
                    const rep = form.querySelector('input[name="reponse_q1"]:checked')?.value;
                    html += row('Réponse principale', rep === 'OUI' ?
                        '<span style="color:var(--rh-danger)">OUI — conflit déclaré</span>' :
                        '<span style="color:var(--rh-success)">NON — aucun conflit</span>');
                    if (rep === 'OUI') {
                        const natures = Array.from(form.querySelectorAll('.nature-checkbox:checked'))
                            .map(c => c.closest('.ci-checkbox').querySelector('span').textContent.trim());
                        if (natures.length) html += row('Nature(s)', natures.join(' • '));
                        const desc = $('textarea[name="description_detaillee"]')?.value.trim() || '';
                        if (desc) html += row('Description', desc.length > 120 ? desc.substring(0, 120) + '…' :
                            desc);
                    } else if (rep === 'NON') {
                        html += row('Certification', $('#auto_certification').checked ? '✓ Signée' :
                        '✗ Non signée');
                    }
                    html += row('Notice', $('#auto_lecture').checked ? '✓ Acceptée' : '✗ Non acceptée');
                    html += row('Traitement des données', $('#auto_autorisation').checked ? '✓ Autorisé' :
                        '✗ Non autorisé');
                }

                if (type === 'DEN') {
                    const agentSel = $('#den_agent_id');
                    const agentNom = agentSel.options[agentSel.selectedIndex]?.text || '—';
                    html += row('Agent concerné', agentNom);
                    if ($('#den_anonyme')?.checked) html += row('Anonymat', '✓ Demandé');
                    const natures = Array.from(form.querySelectorAll('.nature-checkbox:checked'))
                        .map(c => c.closest('.ci-checkbox').querySelector('span').textContent.trim());
                    if (natures.length) html += row('Nature(s)', natures.join(' • '));
                    const faits = $('textarea[name="faits_constates"]')?.value.trim() || '';
                    if (faits) html += row('Faits', faits.length > 120 ? faits.substring(0, 120) + '…' : faits);
                    const urgence = form.querySelector('input[name="niveau_urgence"]:checked')?.value;
                    if (urgence) html += row('Urgence', urgence);
                    html += row('Témoins', temoinCounter);
                    html += row('Pièces jointes', tempFiles.length);
                    html += row('Protection lanceur d\'alerte', $('#den_protection').checked ? '✓ Demandée' : '—');
                    html += row('Notice', $('#den_lecture').checked ? '✓ Acceptée' : '✗ Non acceptée');
                    html += row('Traitement des données', $('#den_autorisation').checked ? '✓ Autorisé' :
                        '✗ Non autorisé');
                }

                recapEl.innerHTML = html || '<em class="text-muted">Aucune donnée.</em>';
            }

            /* ---- LIENS DYNAMIQUES ---- */
            function initDynamicLinks(type) {
                const form = document.getElementById(FLOWS[type].formId);

                // OUI / NON
                if (type === 'AUTO') {
                    const blocOui = document.getElementById('auto_blocOui');
                    const blocNon = document.getElementById('auto_blocNon');
                    const radios = form.querySelectorAll('input[name="reponse_q1"]');
                    const toggle = () => {
                        const v = form.querySelector('input[name="reponse_q1"]:checked')?.value;
                        blocOui.classList.toggle('ci-section-hidden', v !== 'OUI');
                        blocNon.classList.toggle('ci-section-hidden', v !== 'NON');
                    };
                    radios.forEach(r => r.addEventListener('change', toggle));
                    toggle();

                    // Natures
                    const checkboxes = form.querySelectorAll('.nature-checkbox');
                    const blocSociete = document.getElementById('auto_blocSociete');
                    const blocClient = document.getElementById('auto_blocClient');
                    const blocRelation = document.getElementById('auto_blocRelation');
                    const blocCadeaux = document.getElementById('auto_blocCadeaux');

                    const toggleNatures = () => {
                        const checked = Array.from(checkboxes).filter(c => c.checked).map(c => c.dataset
                        .nature);
                        const show = (el, cond) => {
                            if (!el) return;
                            el.classList.toggle('ci-section-hidden', !cond);
                            el.querySelectorAll('input, select, textarea').forEach(i => i.disabled = !cond);
                        };
                        show(blocSociete, ['PARTICIPATION_FINANCIERE', 'ACTIVITE_EXTERNE',
                            'FONCTION_ADMINISTRATEUR'
                        ].some(n => checked.includes(n)));
                        show(blocClient, checked.includes('LIEN_FAMILIAL'));
                        show(blocRelation, checked.includes('RELATION_PERSONNELLE'));
                        show(blocCadeaux, checked.includes('CADEAUX_AVANTAGES'));
                    };
                    checkboxes.forEach(c => c.addEventListener('change', toggleNatures));
                    toggleNatures();

                    // Relation type
                    const relRadios = form.querySelectorAll('input[name="relation_type"]');
                    const relInt = document.getElementById('auto_rel_interne');
                    const relExt = document.getElementById('auto_rel_externe');
                    const toggleRel = () => {
                        const v = form.querySelector('input[name="relation_type"]:checked')?.value;
                        relInt.classList.toggle('ci-section-hidden', v !== 'INTERNE');
                        relExt.classList.toggle('ci-section-hidden', v !== 'EXTERNE');
                        relInt.querySelectorAll('input, select').forEach(i => i.disabled = v !== 'INTERNE');
                        relExt.querySelectorAll('input, select').forEach(i => i.disabled = v !== 'EXTERNE');
                    };
                    relRadios.forEach(r => r.addEventListener('change', toggleRel));
                    toggleRel();

                    // Cadeau type
                    const cadRadios = form.querySelectorAll('input[name="cadeau_type"]');
                    const cadInt = document.getElementById('auto_cad_interne');
                    const cadExt = document.getElementById('auto_cad_externe');
                    const toggleCad = () => {
                        const v = form.querySelector('input[name="cadeau_type"]:checked')?.value;
                        cadInt.classList.toggle('ci-section-hidden', v !== 'INTERNE');
                        cadExt.classList.toggle('ci-section-hidden', v !== 'EXTERNE');
                        cadInt.querySelectorAll('input, select').forEach(i => i.disabled = v !== 'INTERNE');
                        cadExt.querySelectorAll('input, select').forEach(i => i.disabled = v !== 'EXTERNE');
                    };
                    cadRadios.forEach(r => r.addEventListener('change', toggleCad));
                    toggleCad();
                }

                if (type === 'DEN') {
                    const agentExt = document.getElementById('den_agent_externe');
                    const agentExtBloc = document.getElementById('den_agent_externe_bloc');
                    const agentSelect = document.getElementById('den_agent_id');
                    if (agentExt) {
                        const toggleAgent = () => {
                            const isExt = agentExt.checked;
                            agentExtBloc.classList.toggle('ci-section-hidden', !isExt);
                            agentSelect.disabled = isExt;
                            agentExtBloc.querySelectorAll('input').forEach(i => i.disabled = !isExt);
                        };
                        agentExt.addEventListener('change', toggleAgent);
                        toggleAgent();
                    }

                    const dejaSignale = document.getElementById('den_deja_signale');
                    const signaleBloc = document.getElementById('den_signale_bloc');
                    if (dejaSignale) {
                        const toggleSignale = () => {
                            signaleBloc.classList.toggle('ci-section-hidden', !dejaSignale.checked);
                            signaleBloc.querySelectorAll('input').forEach(i => i.disabled = !dejaSignale
                                .checked);
                        };
                        dejaSignale.addEventListener('change', toggleSignale);
                        toggleSignale();
                    }

                    // Témoins
                    const temoinsContainer = document.getElementById('den_temoins_container');
                    document.getElementById('den_add_temoin').addEventListener('click', () => {
                        temoinCounter++;
                        const row = document.createElement('div');
                        row.className = 'ci-temoin-row';
                        row.innerHTML = `
                    <input type="text" class="form-control" name="temoins[]" placeholder="Nom et prénoms du témoin">
                    <button type="button" onclick="this.parentElement.remove(); App.decrementTemoin();">
                        <i class="bx bx-trash"></i>
                    </button>
                `;
                        temoinsContainer.appendChild(row);
                    });

                    // Upload
                    const uploadZone = document.getElementById('den_upload_zone');
                    const fileInput = document.getElementById('den_files');
                    const fileList = document.getElementById('den_files_list');

                    uploadZone.addEventListener('click', () => fileInput.click());
                    uploadZone.addEventListener('dragover', e => {
                        e.preventDefault();
                        uploadZone.style.borderColor = 'var(--rh-primary)';
                    });
                    uploadZone.addEventListener('dragleave', () => {
                        uploadZone.style.borderColor = '';
                    });
                    uploadZone.addEventListener('drop', e => {
                        e.preventDefault();
                        uploadZone.style.borderColor = '';
                        handleFiles(e.dataTransfer.files);
                    });
                    fileInput.addEventListener('change', e => handleFiles(e.target.files));

                    function handleFiles(files) {
                        Array.from(files).forEach(f => {
                            if (f.size > 5 * 1024 * 1024) {
                                alert(`Fichier trop volumineux : ${f.name} (max 5 Mo)`);
                                return;
                            }
                            if (tempFiles.length >= 5) {
                                alert('Maximum 5 fichiers.');
                                return;
                            }
                            tempFiles.push(f);
                            renderFiles();
                        });
                    }

                    function renderFiles() {
                        fileList.innerHTML = '';
                        tempFiles.forEach((f, idx) => {
                            const li = document.createElement('li');
                            li.innerHTML = `
                        <i class="bx bx-file"></i>
                        <span>${f.name}</span>
                        <small style="color:var(--rh-muted);margin-left:.5rem;">(${(f.size/1024).toFixed(1)} Ko)</small>
                        <button type="button" class="ci-remove" data-idx="${idx}"><i class="bx bx-x"></i></button>
                    `;
                            li.querySelector('.ci-remove').addEventListener('click', () => {
                                tempFiles.splice(idx, 1);
                                renderFiles();
                            });
                            fileList.appendChild(li);
                        });
                    }
                }

                // Compteurs
                form.querySelectorAll('textarea[maxlength]').forEach(ta => {
                    const counter = ta.parentElement.querySelector('.ci-char-count .count');
                    if (!counter) return;
                    const update = () => {
                        counter.textContent = ta.value.length;
                        const max = parseInt(ta.maxLength);
                        if (ta.value.length > max * 0.9) counter.parentElement.classList.add('warn');
                        else counter.parentElement.classList.remove('warn');
                    };
                    ta.addEventListener('input', update);
                    update();
                });
            }

            /* ---- NAVIGATION BOUTONS ---- */
            function initNavigation(type) {
                const root = document.getElementById(FLOWS[type].rootId);
                const cfg = FLOWS[type];

                root.querySelector('[data-action="prev"]').addEventListener('click', () => {
                    if (currentStep > 1) {
                        currentStep--;
                        updateStepper(type);
                    }
                });

                root.querySelector('[data-action="next"]').addEventListener('click', () => {
                    const errs = validateStep(type, currentStep);
                    if (errs.length) {
                        alert(errs.join('\n'));
                        return;
                    }
                    if (currentStep < cfg.totalSteps) {
                        currentStep++;
                        updateStepper(type);
                    }
                });

                // Soumission native : on laisse le POST se faire si tout est OK
                const form = document.getElementById(cfg.formId);
                form.addEventListener('submit', e => {
                    for (let i = 1; i <= cfg.totalSteps; i++) {
                        const errs = validateStep(type, i);
                        if (errs.length) {
                            e.preventDefault();
                            alert(errs.join('\n'));
                            currentStep = i;
                            updateStepper(type);
                            return;
                        }
                    }
                    const engagementId = type === 'AUTO' ? 'auto_engagement' : 'den_engagement';
                    if (!document.getElementById(engagementId).checked) {
                        e.preventDefault();
                        alert("Veuillez cocher la case de déclaration et d'engagement.");
                        return;
                    }
                    // Soumission OK → le formulaire part vers la route Laravel
                });
            }

            function init() {
                buildStepper('AUTO');
                initDynamicLinks('AUTO');
                initNavigation('AUTO');

                buildStepper('DEN');
                initDynamicLinks('DEN');
                initNavigation('DEN');
            }

            return {
                init,
                startFlow,
                decrementTemoin: () => {
                    temoinCounter = Math.max(0, temoinCounter - 1);
                }
            };
        })();

        document.addEventListener('DOMContentLoaded', App.init);
    </script>

@endsection
