@extends('layouts.main')

@section('content')

    <style>
        :root {
            --rh-primary: #033f1f;
            --rh-primary-dark: #012411;
            --rh-primary-light: rgba(3, 63, 31, 0.06);
            --rh-gold: #F9B233;
            --rh-gold-hover: #e09d20;
            --rh-danger: #dc3545;
            --rh-success: #198754;
            --rh-info: #0d6efd;
            --rh-border: #e5e9ef;
            --rh-muted: #64748b;
            --rh-radius: 14px;
        }

        .ci-page-title { color: var(--rh-primary); font-weight: 700; }

        .ci-hero {
            border-radius: var(--rh-radius);
            padding: 1.75rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                        linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
        }
        .ci-hero h1 { color: #fff; font-size: 1.35rem; font-weight: 700; margin: 0 0 .35rem; }
        .ci-hero p  { margin: 0; color: rgba(255, 255, 255, .82); font-size: .88rem; }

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
        }
        .ci-card-header h6 {
            color: var(--rh-primary); font-weight: 700;
            text-transform: uppercase; font-size: .78rem;
            letter-spacing: .06em; display: flex; align-items: center; margin: 0;
        }
        .ci-card-header h6 i { color: var(--rh-gold); font-size: 1.2rem; margin-right: .55rem; }
        .ci-card-body { padding: 1.35rem 1.5rem; }

        .ci-info-row {
            display: flex; justify-content: space-between; align-items: flex-start;
            padding: .7rem 0; border-bottom: 1px dashed var(--rh-border);
            gap: 1rem;
        }
        .ci-info-row:last-child { border-bottom: none; }
        .ci-info-label { font-size: .78rem; color: var(--rh-muted); font-weight: 600; flex-shrink: 0; }
        .ci-info-value { font-size: .85rem; color: #1e293b; font-weight: 600; text-align: right; word-break: break-word; }

        .ci-badge {
            font-size: .72rem; font-weight: 600;
            padding: .3rem .7rem; border-radius: 50rem;
            display: inline-flex; align-items: center; gap: .35rem;
        }
        .ci-badge-ok   { background: rgba(25, 135, 84, .1);   color: var(--rh-success); border: 1px solid rgba(25, 135, 84, .25); }
        .ci-badge-ko   { background: rgba(220, 53, 69, .08);  color: var(--rh-danger);  border: 1px solid rgba(220, 53, 69, .2); }
        .ci-badge-warn { background: rgba(249, 178, 51, .15); color: #b97d0c;          border: 1px solid rgba(249, 178, 51, .4); }
        .ci-badge-info { background: rgba(13, 110, 253, .08); color: var(--rh-info);   border: 1px solid rgba(13, 110, 253, .2); }

        .ci-tag {
            display: inline-block;
            background: var(--rh-primary-light);
            color: var(--rh-primary);
            border: 1px solid rgba(3, 63, 31, .15);
            font-size: .75rem; font-weight: 600;
            padding: .25rem .65rem; border-radius: 6px;
            margin: .15rem .25rem .15rem 0;
        }

        .ci-honneur {
            background: linear-gradient(135deg, var(--rh-primary-light) 0%, #fff 100%);
            border-left: 4px solid var(--rh-primary);
            border-radius: 12px;
            padding: 1.15rem 1.35rem;
            font-size: .86rem; color: #334155;
            line-height: 1.7; font-style: italic;
        }
        .ci-honneur strong { font-style: normal; color: var(--rh-primary); display: block; margin-bottom: .35rem; }

        .ci-btn-gold {
            background: var(--rh-gold); color: var(--rh-primary);
            border: 1px solid var(--rh-gold);
            font-weight: 700; padding: .65rem 1.35rem;
            border-radius: 10px; transition: all .2s ease;
            text-decoration: none; display: inline-block;
        }
        .ci-btn-gold:hover { background: var(--rh-gold-hover); color: var(--rh-primary); transform: translateY(-1px); }

        .ci-btn-primary {
            background: var(--rh-primary); color: #fff;
            border: 1px solid var(--rh-primary);
            font-weight: 600; padding: .65rem 1.35rem;
            border-radius: 10px; transition: all .2s ease;
            text-decoration: none; display: inline-block;
        }
        .ci-btn-primary:hover { background: var(--rh-primary-dark); color: #fff; transform: translateY(-1px); }

        .ci-btn-outline {
            background: #fff; color: var(--rh-muted);
            border: 1px solid var(--rh-border);
            font-weight: 500; padding: .65rem 1.15rem;
            border-radius: 10px; transition: all .2s ease;
            text-decoration: none; display: inline-block;
        }
        .ci-btn-outline:hover { background: #f8fafc; color: #334155; }

        /* Historique */
        .ci-timeline { position: relative; padding-left: 24px; }
        .ci-timeline::before {
            content: ''; position: absolute; left: 7px; top: 4px; bottom: 4px;
            width: 2px; background: var(--rh-border);
        }
        .ci-timeline-item { position: relative; padding-bottom: 1rem; }
        .ci-timeline-item:last-child { padding-bottom: 0; }
        .ci-timeline-item::before {
            content: ''; position: absolute; left: -22px; top: 4px;
            width: 12px; height: 12px; border-radius: 50%;
            background: #fff; border: 2px solid var(--rh-gold);
        }
        .ci-timeline-action { font-size: .82rem; font-weight: 700; color: var(--rh-primary); }
        .ci-timeline-meta   { font-size: .72rem; color: var(--rh-muted); margin-top: .15rem; }
        .ci-timeline-comment { font-size: .78rem; color: #334155; margin-top: .25rem; font-style: italic; }
    </style>

    @php
        $formaterDate      = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '—';
        $formaterDateHeure = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y à H:i') : '—';

        $naturesLabels = [
            'PARTICIPATION_FINANCIERE' => 'Participation financière',
            'LIEN_FAMILIAL'            => 'Lien familial',
            'ACTIVITE_EXTERNE'         => 'Activité externe',
            'FONCTION_ADMINISTRATEUR'  => 'Fonction d\'administrateur',
            'RELATION_PERSONNELLE'     => 'Relation personnelle',
            'CADEAUX_AVANTAGES'        => 'Cadeaux / avantages',
            'AUTRE'                    => 'Autre',
        ];

        $natures = [];
        if ($declaration->conflit?->nature_conflit) {
            $natures = is_string($declaration->conflit->nature_conflit)
                ? (json_decode($declaration->conflit->nature_conflit, true) ?? [])
                : $declaration->conflit->nature_conflit;
        }
    @endphp

    <div class="page-content">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 ci-page-title">CONFORMITÉ</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('conflits.index') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                Mes déclarations
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                            {{ $declaration->reference }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- HERO --}}
        <div class="ci-hero mb-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                <div>
                    <h1 class="d-flex align-items-center gap-2">
                        <i class="bx bx-check-shield" style="color: var(--rh-gold);"></i>
                        Ma déclaration de conflit d'intérêts
                    </h1>
                    <p>
                        Référence : <strong>{{ $declaration->reference ?? 'DECL-' . $declaration->id }}</strong> —
                        Soumise le {{ $formaterDateHeure($declaration->date_soumission) }}
                    </p>
                </div>
                <div>
                    @if ($declaration->reponse_q1 === 'OUI')
                        <span class="ci-badge ci-badge-ko">
                            <i class="bx bx-error-circle"></i> Conflit déclaré
                        </span>
                    @else
                    @else
                        <span class="ci-badge ci-badge-ok">
                            <i class="bx bx-check-circle"></i> Absence de conflit
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- MESSAGES --}}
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

        <div class="row g-4">

            {{-- COLONNE GAUCHE --}}
            <div class="col-lg-7">

                {{-- IDENTIFICATION --}}
                <div class="ci-card">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-user-circle"></i> Identification du collaborateur</h6>
                    </div>
                    <div class="ci-card-body">
                        <div class="ci-info-row">
                            <span class="ci-info-label">Nom et Prénoms</span>
                            <span class="ci-info-value">{{ $declaration->nom_prenoms }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Matricule</span>
                            <span class="ci-info-value font-monospace">{{ $declaration->matricule }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Fonction</span>
                            <span class="ci-info-value">{{ $declaration->fonction ?? '—' }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Direction</span>
                            <span class="ci-info-value">{{ $declaration->direction ?? '—' }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Département</span>
                            <span class="ci-info-value">{{ $declaration->departement ?? '—' }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Adresse e-mail professionnelle</span>
                            <span class="ci-info-value">{{ $declaration->email_pro ?? '—' }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">N+1</span>
                            <span class="ci-info-value">{{ $declaration->nom_n1 ?? '—' }}</span>
                        </div>
                    </div>
                </div>

                {{-- RÉPONSE --}}
                <div class="ci-card">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-help-circle"></i> Réponse à la déclaration</h6>
                    </div>
                    <div class="ci-card-body">

                        @if ($declaration->reponse_q1 === 'NON')
                            <div class="mb-3">
                                <span class="ci-badge ci-badge-ok">
                                    <i class="bx bx-check-circle"></i> Aucun conflit d'intérêts déclaré
                                </span>
                            </div>

                            @if ($declaration->declarationHonneur)
                                <div class="ci-honneur">
                                    <strong>Déclaration sur l'honneur</strong>
                                    Je certifie sur l'honneur ne pas être en situation de conflit d'intérêts réel,
                                    potentiel ou apparent à la date de la présente déclaration et m'engage à signaler
                                    toute situation future pouvant constituer un conflit d'intérêts.
                                    <div class="mt-2 text-muted" style="font-size:.78rem; font-style:normal;">
                                        Certifiée le {{ $formaterDateHeure($declaration->declarationHonneur->date_certification) }}
                                    </div>
                                </div>
                            @endif

                        @else
                            <div class="mb-3">
                                <span class="ci-badge ci-badge-ko">
                                    <i class="bx bx-error-circle"></i> Conflit d'intérêts déclaré
                                </span>
                            </div>

                            @if ($declaration->conflit)
                                <div class="ci-info-row">
                                    <span class="ci-info-label">Nature du conflit</span>
                                    <span class="ci-info-value" style="max-width:60%;">
                                        @foreach ($natures as $n)
                                            <span class="ci-tag">{{ $naturesLabels[$n] ?? $n }}</span>
                                        @endforeach
                                    </span>
                                </div>

                                <div class="ci-info-row">
                                    <span class="ci-info-label">Description détaillée</span>
                                    <span class="ci-info-value" style="max-width:60%; text-align:right;">
                                        {{ $declaration->conflit->description_detaillee }}
                                    </span>
                                </div>

                                @if ($declaration->conflit->personne_societe_concernee)
                                    <div class="ci-info-row">
                                        <span class="ci-info-label">Société / organisation concernée</span>
                                        <span class="ci-info-value">
                                            {{ $declaration->conflit->personne_societe_concernee }}
                                        </span>
                                    </div>
                                @endif

                                @if ($declaration->conflit->client_fournisseur_partenaire)
                                    <div class="ci-info-row">
                                        <span class="ci-info-label">Client / fournisseur / partenaire</span>
                                        <span class="ci-info-value">
                                            {{ $declaration->conflit->client_fournisseur_partenaire }}
                                        </span>
                                    </div>
                                @endif

                                @if ($declaration->conflit->relation_type)
                                    <div class="ci-info-row">
                                        <span class="ci-info-label">Relation personnelle</span>
                                        <span class="ci-info-value">
                                            <span class="ci-badge {{ $declaration->conflit->relation_type === 'INTERNE' ? 'ci-badge-info' : 'ci-badge-warn' }}">
                                                {{ $declaration->conflit->relation_type === 'INTERNE' ? 'Interne' : 'Externe' }}
                                            </span>
                                            @if ($declaration->conflit->relation_type === 'INTERNE' && $declaration->conflit->relationAgent)
                                                — {{ $declaration->conflit->relationAgent->nom }} {{ $declaration->conflit->relationAgent->prenom }}
                                            @elseif ($declaration->conflit->relation_nom_externe)
                                                — {{ $declaration->conflit->relation_nom_externe }}
                                            @endif
                                        </span>
                                    </div>
                                @endif

                                @if ($declaration->conflit->cadeau_type)
                                    <div class="ci-info-row">
                                        <span class="ci-info-label">Cadeaux / avantages</span>
                                        <span class="ci-info-value">
                                            <span class="ci-badge {{ $declaration->conflit->cadeau_type === 'INTERNE' ? 'ci-badge-info' : 'ci-badge-warn' }}">
                                                {{ $declaration->conflit->cadeau_type === 'INTERNE' ? 'Interne' : 'Externe' }}
                                            </span>
                                            @if ($declaration->conflit->cadeau_type === 'INTERNE' && $declaration->conflit->cadeauAgent)
                                                — {{ $declaration->conflit->cadeauAgent->nom }} {{ $declaration->conflit->cadeauAgent->prenom }}
                                            @elseif ($declaration->conflit->cadeau_nom_externe)
                                                — {{ $declaration->conflit->cadeau_nom_externe }}
                                            @endif
                                        </span>
                                    </div>
                                @endif

                                <div class="ci-info-row">
                                    <span class="ci-info-label">Date de début</span>
                                    <span class="ci-info-value">{{ $formaterDate($declaration->conflit->date_debut_situation) }}</span>
                                </div>

                                <div class="ci-info-row">
                                    <span class="ci-info-label">Influence sur les décisions</span>
                                    <span class="ci-info-value">
                                        @if ($declaration->conflit->influence_decisions === 'OUI')
                                            <span class="ci-badge ci-badge-ko"><i class="bx bx-error"></i> Oui</span>
                                        @else
                                            <span class="ci-badge ci-badge-ok"><i class="bx bx-check"></i> Non</span>
                                        @endif
                                    </span>
                                </div>

                                @if ($declaration->conflit->mesures_prises)
                                    <div class="ci-info-row">
                                        <span class="ci-info-label">Mesures déjà prises</span>
                                        <span class="ci-info-value" style="max-width:60%; text-align:right;">
                                            {{ $declaration->conflit->mesures_prises }}
                                        </span>
                                    </div>
                                @endif
                            @endif
                        @endif

                    </div>
                </div>

                {{-- HISTORIQUE --}}
                @if ($declaration->historiques && $declaration->historiques->count() > 0)
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-history"></i> Historique de la déclaration</h6>
                        </div>
                        <div class="ci-card-body">
                            <div class="ci-timeline">
                                @foreach ($declaration->historiques as $h)
                                    <div class="ci-timeline-item">
                                        <div class="ci-timeline-action">
                                            {{ $h->action ?? 'Action' }}
                                            @if ($h->ancien_statut || $h->nouveau_statut)
                                                <span class="text-muted" style="font-weight:400;">
                                                    ({{ $h->ancien_statut ?? '—' }} → {{ $h->nouveau_statut ?? '—' }})
                                                </span>
                                            @endif
                                        </div>
                                        <div class="ci-timeline-meta">
                                            {{ $formaterDateHeure($h->created_at) }}
                                            @if ($h->user)
                                                — par {{ $h->user->name ?? $h->user->email ?? 'utilisateur' }}
                                            @endif
                                        </div>
                                        @if ($h->commentaire)
                                            <div class="ci-timeline-comment">{{ $h->commentaire }}</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

            </div>

            {{-- COLONNE DROITE --}}
            <div class="col-lg-5">

                {{-- MÉTADONNÉES --}}
                <div class="ci-card">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-info-circle"></i> Métadonnées</h6>
                    </div>
                    <div class="ci-card-body">
                        <div class="ci-info-row">
                            <span class="ci-info-label">Référence</span>
                            <span class="ci-info-value font-monospace">
                                {{ $declaration->reference ?? 'DECL-' . $declaration->id }}
                            </span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Statut</span>
                            <span class="ci-info-value">
                                @switch($declaration->statut)
                                    @case('SOUMISE')
                                        <span class="ci-badge ci-badge-info"><i class="bx bx-send"></i> Soumise</span>
                                        @break
                                    @case('MODIFIEE')
                                        <span class="ci-badge ci-badge-warn"><i class="bx bx-edit"></i> Modifiée</span>
                                        @break
                                    @case('VALIDEE')
                                        <span class="ci-badge ci-badge-ok"><i class="bx bx-check-double"></i> Validée</span>
                                        @break
                                    @case('REJETEE')
                                        <span class="ci-badge ci-badge-ko"><i class="bx bx-x"></i> Rejetée</span>
                                        @break
                                    @default
                                        <span class="ci-badge ci-badge-info">{{ $declaration->statut }}</span>
                                @endswitch
                            </span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Date de soumission</span>
                            <span class="ci-info-value">{{ $formaterDateHeure($declaration->date_soumission) }}</span>
                        </div>
                        @if ($declaration->date_derniere_modif)
                            <div class="ci-info-row">
                                <span class="ci-info-label">Dernière modification</span>
                                <span class="ci-info-value">{{ $formaterDateHeure($declaration->date_derniere_modif) }}</span>
                            </div>
                        @endif
                        @if ($declaration->date_validation)
                            <div class="ci-info-row">
                                <span class="ci-info-label">Date de validation</span>
                                <span class="ci-info-value">{{ $formaterDateHeure($declaration->date_validation) }}</span>
                            </div>
                        @endif
                        @if ($declaration->date_rejet)
                            <div class="ci-info-row">
                                <span class="ci-info-label">Date de rejet</span>
                                <span class="ci-info-value">{{ $formaterDateHeure($declaration->date_rejet) }}</span>
                            </div>
                            @if ($declaration->motif_rejet)
                                <div class="ci-info-row">
                                    <span class="ci-info-label">Motif du rejet</span>
                                    <span class="ci-info-value" style="max-width:60%; text-align:right; color:var(--rh-danger);">
                                        {{ $declaration->motif_rejet }}
                                    </span>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

                {{-- CONSENTEMENT --}}
                <div class="ci-card">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-lock-alt"></i> Consentement</h6>
                    </div>
                    <div class="ci-card-body">
                        <div class="ci-info-row">
                            <span class="ci-info-label">Notice de confidentialité</span>
                            <span class="ci-info-value">
                                @if ($declaration->consentement?->lecture_notice)
                                    <span class="ci-badge ci-badge-ok"><i class="bx bx-check"></i> Acceptée</span>
                                @else
                                    <span class="ci-badge ci-badge-ko"><i class="bx bx-x"></i> Non acceptée</span>
                                @endif
                            </span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Traitement des données</span>
                            <span class="ci-info-value">
                                @if ($declaration->consentement?->autorisation_traitement)
                                    <span class="ci-badge ci-badge-ok"><i class="bx bx-check"></i> Autorisé</span>
                                @else
                                    <span class="ci-badge ci-badge-ko"><i class="bx bx-x"></i> Non autorisé</span>
                                @endif
                            </span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Engagement du déclarant</span>
                            <span class="ci-info-value">
                                @if ($declaration->consentement?->engagement_declarant)
                                    <span class="ci-badge ci-badge-ok"><i class="bx bx-check"></i> Signé</span>
                                @else
                                    <span class="ci-badge ci-badge-ko"><i class="bx bx-x"></i> Non signé</span>
                                @endif
                            </span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Date du consentement</span>
                            <span class="ci-info-value">
                                {{ $formaterDateHeure($declaration->consentement?->date_consentement) }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="ci-card">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-cog"></i> Actions</h6>
                    </div>
                    <div class="ci-card-body">
                        <div class="d-grid gap-2">

                            <a href="{{ route('conflits.accuse.pdf', $declaration) }}" class="ci-btn-gold text-center">
                                <i class="bx bx-download me-1"></i> Télécharger l'accusé de réception
                            </a>

                            {{-- Modification possible si la déclaration n'est pas encore traitée --}}
                            @if (in_array($declaration->statut, ['SOUMISE', 'MODIFIEE']))
                                <a href="{{ route('conflits.edit', $declaration) }}" class="ci-btn-primary text-center">
                                    <i class="bx bx-edit me-1"></i> Modifier cette déclaration
                                </a>
                            @endif

                            <a href="{{ route('conflits.index') }}" class="ci-btn-outline text-center">
                                <i class="bx bx-list-ul me-1"></i> Mes déclarations
                            </a>

                            <a href="{{ route('conflits.create') }}" class="ci-btn-outline text-center">
                                <i class="bx bx-plus me-1"></i> Nouvelle déclaration
                            </a>

                            <a href="{{ url('/') }}" class="ci-btn-outline text-center">
                                <i class="bx bx-arrow-back me-1"></i> Retour à l'accueil
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection
