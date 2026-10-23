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

        .ci-page-title { color: var(--rh-primary); font-weight: 700; }

        .ci-hero {
            border-radius: var(--rh-radius);
            padding: 1.6rem 2rem;
            color: #fff;
            background: radial-gradient(circle at 92% 0%, rgba(249, 178, 51, .25) 0, transparent 38%),
                        linear-gradient(135deg, var(--rh-primary) 0%, var(--rh-primary-dark) 100%);
            border-bottom: 4px solid var(--rh-gold);
            box-shadow: 0 10px 30px rgba(3, 63, 31, .12);
        }
        .ci-hero h1 { color: #fff; font-size: 1.25rem; font-weight: 700; margin: 0 0 .35rem; }
        .ci-hero p  { margin: 0; color: rgba(255, 255, 255, .82); font-size: .85rem; }

        .ci-card {
            background: #fff; border: 1px solid var(--rh-border);
            border-radius: var(--rh-radius); overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04); margin-bottom: 1.25rem;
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
            padding: .7rem 0; border-bottom: 1px dashed var(--rh-border); gap: 1rem;
        }
        .ci-info-row:last-child { border-bottom: none; }
        .ci-info-label { font-size: .78rem; color: var(--rh-muted); font-weight: 600; flex-shrink: 0; }
        .ci-info-value { font-size: .85rem; color: #1e293b; font-weight: 600; text-align: right; word-break: break-word; }

        .ci-badge {
            font-size: .72rem; font-weight: 600;
            padding: .3rem .7rem; border-radius: 50rem;
            display: inline-flex; align-items: center; gap: .35rem; white-space: nowrap;
        }
        .ci-badge-ok    { background: rgba(25, 135, 84, .1);   color: var(--rh-success); border: 1px solid rgba(25, 135, 84, .25); }
        .ci-badge-ko    { background: rgba(220, 53, 69, .08);  color: var(--rh-danger);  border: 1px solid rgba(220, 53, 69, .2); }
        .ci-badge-warn  { background: rgba(249, 178, 51, .15); color: #b97d0c;          border: 1px solid rgba(249, 178, 51, .4); }
        .ci-badge-info  { background: rgba(13, 110, 253, .08); color: var(--rh-info);   border: 1px solid rgba(13, 110, 253, .2); }
        .ci-badge-muted { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

        .ci-depassement-alert {
            background: rgba(220, 53, 69, .08);
            border: 1px solid rgba(220, 53, 69, .25);
            border-radius: 10px;
            padding: .85rem 1rem;
            margin-bottom: 1rem;
            color: var(--rh-danger);
            font-size: .82rem;
        }
        .ci-depassement-alert strong { font-weight: 800; }

        /* Timeline */
        .ci-timeline { position: relative; padding-left: 28px; }
        .ci-timeline::before {
            content: ''; position: absolute; left: 9px; top: 6px; bottom: 6px;
            width: 2px; background: var(--rh-border);
        }
        .ci-timeline-item { position: relative; padding-bottom: 1.25rem; }
        .ci-timeline-item:last-child { padding-bottom: 0; }
        .ci-timeline-item::before {
            content: ''; position: absolute; left: -26px; top: 4px;
            width: 14px; height: 14px; border-radius: 50%;
            background: #fff; border: 2px solid var(--rh-border);
        }
        .ci-timeline-item.done::before { border-color: var(--rh-success); background: var(--rh-success); }
        .ci-timeline-item.active::before { border-color: var(--rh-warning); background: var(--rh-warning); }
        .ci-timeline-item.rejected::before { border-color: var(--rh-danger); background: var(--rh-danger); }

        .ci-timeline-title { font-size: .85rem; font-weight: 700; color: var(--rh-primary); }
        .ci-timeline-meta   { font-size: .72rem; color: var(--rh-muted); margin-top: .15rem; }
        .ci-timeline-comment { font-size: .78rem; color: #334155; margin-top: .25rem; font-style: italic; }

        .ci-btn-success {
            background: var(--rh-success); color: #fff;
            border: 1px solid var(--rh-success);
            font-weight: 700; padding: .8rem 1.5rem;
            border-radius: 10px; transition: all .2s ease;
            font-size: .9rem; width: 100%;
        }
        .ci-btn-success:hover { background: #146c43; color: #fff; transform: translateY(-1px); }

        .ci-btn-danger {
            background: var(--rh-danger); color: #fff;
            border: 1px solid var(--rh-danger);
            font-weight: 700; padding: .8rem 1.5rem;
            border-radius: 10px; transition: all .2s ease;
            font-size: .9rem; width: 100%;
        }
        .ci-btn-danger:hover { background: #b02a37; color: #fff; transform: translateY(-1px); }

        .ci-btn-outline {
            background: #fff; color: var(--rh-muted);
            border: 1px solid var(--rh-border);
            font-weight: 500; padding: .65rem 1.15rem;
            border-radius: 10px; transition: all .2s ease;
            text-decoration: none; display: inline-flex;
            align-items: center; gap: .35rem; font-size: .85rem;
        }
        .ci-btn-outline:hover { background: #f8fafc; color: #334155; border-color: #94a3b8; }

        textarea.form-control {
            font-size: .88rem; border: 1px solid var(--rh-border);
            border-radius: 10px; padding: .65rem .9rem;
            min-height: 100px; resize: vertical; line-height: 1.6;
        }
        textarea.form-control:focus {
            border-color: var(--rh-primary);
            box-shadow: 0 0 0 .2rem var(--rh-primary-light);
        }
    </style>

    @php
        $formaterDate      = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '—';
        $formaterDateHeure = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y à H:i') : '—';
        $statut            = $demande->statut;
    @endphp

    <div class="page-content">

        {{-- BREADCRUMB --}}
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
            <div class="breadcrumb-title pe-3 ci-page-title">CONGÉS — ADMIN</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                <i class="bx bx-home-alt fs-6"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.conges.index') }}" class="text-decoration-none" style="color: var(--rh-primary);">
                                Gestion des congés
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-muted" style="font-size: .85rem;">
                            {{ $demande->reference }}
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
                        <i class="bx bx-file" style="color: var(--rh-gold);"></i>
                        Demande {{ $demande->reference }}
                    </h1>
                    <p>
                        {{ $demande->agent?->nom }} {{ $demande->agent?->prenom }} —
                        {{ $demande->typeConge?->libelle }}
                        du {{ $formaterDate($demande->date_debut) }} au {{ $formaterDate($demande->date_fin) }}
                        ({{ $demande->nb_jours }} jour(s))
                    </p>
                </div>
                <div>
                    @switch($statut)
                        @case(\App\Enums\StatutDemandeConge::EN_ATTENTE_N1)
                            <span class="ci-badge ci-badge-warn"><i class="bx bx-time-five"></i> En attente N+1</span>
                            @break
                        @case(\App\Enums\StatutDemandeConge::VALIDEE_N1)
                            <span class="ci-badge ci-badge-info"><i class="bx bx-check"></i> En attente RH</span>
                            @break
                        @case(\App\Enums\StatutDemandeConge::VALIDEE_RH)
                            <span class="ci-badge ci-badge-ok"><i class="bx bx-check-double"></i> Validée définitivement</span>
                            @break
                        @case(\App\Enums\StatutDemandeConge::REJETEE_N1)
                            <span class="ci-badge ci-badge-ko"><i class="bx bx-x"></i> Rejetée N+1</span>
                            @break
                        @case(\App\Enums\StatutDemandeConge::REJETEE_RH)
                            <span class="ci-badge ci-badge-ko"><i class="bx bx-x"></i> Rejetée RH</span>
                            @break
                        @case(\App\Enums\StatutDemandeConge::ANNULEE)
                            <span class="ci-badge ci-badge-muted"><i class="bx bx-block"></i> Annulée</span>
                            @break
                    @endswitch
                </div>
            </div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success mb-4 border-0 rounded-3">
                <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger mb-4 border-0 rounded-3">
                <strong><i class="bx bx-error-circle me-1"></i> Erreurs :</strong>
                <ul class="mb-0 mt-2" style="padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ALERTE DÉPASSEMENT --}}
        @if ($demande->depassement_solde)
            <div class="ci-depassement-alert">
                <strong><i class="bx bx-error-circle me-1"></i> Dépassement de solde :</strong>
                Cette demande dépasse le solde disponible de l'agent. Une validation renforcée a été effectuée.
            </div>
        @endif

        <div class="row g-4">

            {{-- COLONNE GAUCHE --}}
            <div class="col-lg-7">

                {{-- DEMANDEUR --}}
                <div class="ci-card">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-user-circle"></i> Collaborateur</h6>
                    </div>
                    <div class="ci-card-body">
                        <div class="ci-info-row">
                            <span class="ci-info-label">Nom et Prénoms</span>
                            <span class="ci-info-value">{{ $demande->agent?->nom }} {{ $demande->agent?->prenom }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Matricule</span>
                            <span class="ci-info-value font-monospace">{{ $demande->agent?->matricule }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Fonction</span>
                            <span class="ci-info-value">{{ $demande->agent?->affectationActuelle?->poste?->libelle ?? '—' }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Direction</span>
                            <span class="ci-info-value">{{ $demande->agent?->affectationActuelle?->direction?->libelle ?? '—' }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Département</span>
                            <span class="ci-info-value">{{ $demande->agent?->affectationActuelle?->departement?->libelle ?? '—' }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Email pro</span>
                            <span class="ci-info-value">{{ $demande->agent?->contacts?->email_pro ?? '—' }}</span>
                        </div>
                    </div>
                </div>

                {{-- DÉTAIL --}}
                <div class="ci-card">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-detail"></i> Détail de la demande</h6>
                    </div>
                    <div class="ci-card-body">
                        <div class="ci-info-row">
                            <span class="ci-info-label">Type de congé</span>
                            <span class="ci-info-value">{{ $demande->typeConge?->libelle ?? '—' }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Date de début</span>
                            <span class="ci-info-value">{{ $formaterDate($demande->date_debut) }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Date de fin</span>
                            <span class="ci-info-value">{{ $formaterDate($demande->date_fin) }}</span>
                        </div>
                        <div class="ci-info-row">
                            <span class="ci-info-label">Nombre de jours</span>
                            <span class="ci-info-value">
                                <strong>{{ $demande->nb_jours }}</strong> jour(s)
                                @if ($demande->depassement_solde)
                                    <span class="ci-badge ci-badge-ko ms-2">
                                        <i class="bx bx-error-circle"></i> Dépassement
                                    </span>
                                @endif
                            </span>
                        </div>
                        @if ($demande->solde_avant !== null)
                            <div class="ci-info-row">
                                <span class="ci-info-label">Solde avant validation</span>
                                <span class="ci-info-value">{{ $demande->solde_avant }} jour(s)</span>
                            </div>
                        @endif
                        @if ($demande->solde_apres !== null)
                            <div class="ci-info-row">
                                <span class="ci-info-label">Solde après validation</span>
                                <span class="ci-info-value">{{ $demande->solde_apres }} jour(s)</span>
                            </div>
                        @endif
                        @if ($demande->motif)
                            <div class="ci-info-row">
                                <span class="ci-info-label">Motif</span>
                                <span class="ci-info-value" style="max-width:60%; text-align:right;">{{ $demande->motif }}</span>
                            </div>
                        @endif
                        @if ($demande->piece_jointe)
                            <div class="ci-info-row">
                                <span class="ci-info-label">Justificatif</span>
                                <span class="ci-info-value">
                                    <a href="{{ \Illuminate\Support\Facades\Storage::url($demande->piece_jointe) }}"
                                       target="_blank" class="fw-bold" style="color: var(--rh-primary);">
                                        <i class="bx bx-file me-1"></i> Voir le fichier
                                    </a>
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- TIMELINE --}}
                <div class="ci-card">
                    <div class="ci-card-header">
                        <h6><i class="bx bx-list-check"></i> Suivi de la demande</h6>
                    </div>
                    <div class="ci-card-body">
                        <div class="ci-timeline">

                            {{-- Soumise --}}
                            <div class="ci-timeline-item done">
                                <div class="ci-timeline-title">Demande soumise</div>
                                <div class="ci-timeline-meta">{{ $formaterDateHeure($demande->created_at) }}</div>
                            </div>

                            {{-- N+1 --}}
                            <div class="ci-timeline-item
                                @if ($demande->manager_valide_le) done
                                @elseif ($statut === \App\Enums\StatutDemandeConge::EN_ATTENTE_N1) active
                                @elseif ($statut === \App\Enums\StatutDemandeConge::REJETEE_N1) rejected
                                @endif">
                                <div class="ci-timeline-title">
                                    Validation N+1
                                    @if ($demande->manager)
                                        <span class="text-muted" style="font-weight:400;">
                                            — {{ $demande->manager->nom }} {{ $demande->manager->prenom }}
                                        </span>
                                    @endif
                                </div>
                                @if ($demande->manager_valide_le)
                                    <div class="ci-timeline-meta">{{ $formaterDateHeure($demande->manager_valide_le) }}</div>
                                    @if ($demande->manager_commentaire)
                                        <div class="ci-timeline-comment">{{ $demande->manager_commentaire }}</div>
                                    @endif
                                @elseif ($statut === \App\Enums\StatutDemandeConge::EN_ATTENTE_N1)
                                    <div class="ci-timeline-meta">En attente du manager</div>
                                @elseif ($statut === \App\Enums\StatutDemandeConge::REJETEE_N1)
                                    <div class="ci-timeline-meta">{{ $formaterDateHeure($demande->rejete_le) }}</div>
                                    @if ($demande->motif_rejet)
                                        <div class="ci-timeline-comment">{{ $demande->motif_rejet }}</div>
                                    @endif
                                @endif
                            </div>

                            {{-- RH --}}
                            <div class="ci-timeline-item
                                @if ($demande->rh_valide_le) done
                                @elseif ($statut === \App\Enums\StatutDemandeConge::VALIDEE_N1) active
                                @elseif ($statut === \App\Enums\StatutDemandeConge::REJETEE_RH) rejected
                                @endif">
                                <div class="ci-timeline-title">
                                    Validation RH
                                    @if ($demande->rh)
                                        <span class="text-muted" style="font-weight:400;">
                                            — {{ $demande->rh->nom }} {{ $demande->rh->prenom }}
                                        </span>
                                    @endif
                                </div>
                                @if ($demande->rh_valide_le)
                                    <div class="ci-timeline-meta">{{ $formaterDateHeure($demande->rh_valide_le) }}</div>
                                    @if ($demande->rh_commentaire)
                                        <div class="ci-timeline-comment">{{ $demande->rh_commentaire }}</div>
                                    @endif
                                @elseif ($statut === \App\Enums\StatutDemandeConge::VALIDEE_N1)
                                    <div class="ci-timeline-meta">En attente de validation RH</div>
                                @elseif ($statut === \App\Enums\StatutDemandeConge::REJETEE_RH)
                                    <div class="ci-timeline-meta">{{ $formaterDateHeure($demande->rejete_le) }}</div>
                                    @if ($demande->motif_rejet)
                                        <div class="ci-timeline-comment">{{ $demande->motif_rejet }}</div>
                                    @endif
                                @endif
                            </div>

                            {{-- Annulation --}}
                            @if ($statut === \App\Enums\StatutDemandeConge::ANNULEE)
                                <div class="ci-timeline-item rejected">
                                    <div class="ci-timeline-title">Annulée par l'agent</div>
                                    <div class="ci-timeline-meta">{{ $formaterDateHeure($demande->annule_le) }}</div>
                                    @if ($demande->motif_annulation)
                                        <div class="ci-timeline-comment">{{ $demande->motif_annulation }}</div>
                                    @endif
                                </div>
                            @endif

                        </div>
                    </div>
                </div>

            </div>

            {{-- COLONNE DROITE --}}
            <div class="col-lg-5">

                {{-- ACTION RH --}}
                @if ($demande->statut === \App\Enums\StatutDemandeConge::VALIDEE_N1)
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-check-shield"></i> Validation finale RH</h6>
                        </div>
                        <div class="ci-card-body">

                            {{-- VALIDER --}}
                            <form action="{{ route('admin.conges.valider', $demande) }}" method="POST" class="mb-4">
                                @csrf
                                @method('PATCH')

                                <label class="ci-info-label d-block mb-2" style="text-align:left;">
                                    Commentaire <span class="text-muted">(optionnel)</span>
                                </label>
                                <textarea name="commentaire" rows="2" maxlength="1000"
                                          class="form-control mb-2"
                                          placeholder="Ex. Congé accordé conformément à la politique interne...">{{ old('commentaire') }}</textarea>

                                <button type="submit" class="ci-btn-success"
                                        onclick="return confirm('Confirmer la validation définitive de cette demande ? Le solde sera débité.');">
                                    <i class="bx bx-check-double me-1"></i> Valider définitivement
                                </button>
                            </form>

                            <hr>

                            {{-- REJETER --}}
                            <form action="{{ route('admin.conges.rejeter', $demande) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <label class="ci-info-label d-block mb-2" style="text-align:left;">
                                    Motif du rejet <span style="color:var(--rh-danger);">*</span>
                                </label>
                                <textarea name="motif_rejet" rows="3" minlength="10" maxlength="1000"
                                          class="form-control @error('motif_rejet') is-invalid @enderror mb-2"
                                          placeholder="Expliquez la raison du rejet (minimum 10 caractères)...">{{ old('motif_rejet') }}</textarea>
                                @error('motif_rejet')
                                    <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                                @enderror

                                <button type="submit" class="ci-btn-danger"
                                        onclick="return confirm('Confirmer le rejet de cette demande ?');">
                                    <i class="bx bx-x-circle me-1"></i> Rejeter la demande
                                </button>
                            </form>

                        </div>
                    </div>
                @else
                    <div class="ci-card">
                        <div class="ci-card-header">
                            <h6><i class="bx bx-info-circle"></i> Statut</h6>
                        </div>
                        <div class="ci-card-body text-center">
                            @switch($statut)
                                @case(\App\Enums\StatutDemandeConge::EN_ATTENTE_N1)
                                    <div class="alert alert-warning mb-0">
                                        <i class="bx bx-time-five me-1"></i>
                                        Cette demande est en attente de validation par le N+1.
                                    </div>
                                    @break
                                @case(\App\Enums\StatutDemandeConge::VALIDEE_RH)
                                    <div class="alert alert-success mb-0">
                                        <i class="bx bx-check-double me-1"></i>
                                        Cette demande a été <strong>validée définitivement</strong>.
                                        Le solde de l'agent a été débité de {{ $demande->nb_jours }} jour(s).
                                    </div>
                                    @break
                                @case(\App\Enums\StatutDemandeConge::REJETEE_N1)
                                    <div class="alert alert-danger mb-0">
                                        <i class="bx bx-x me-1"></i>
                                        Cette demande a été rejetée par le N+1.
                                        @if ($demande->motif_rejet)
                                            <br><small>{{ $demande->motif_rejet }}</small>
                                        @endif
                                    </div>
                                    @break
                                @case(\App\Enums\StatutDemandeConge::REJETEE_RH)
                                    <div class="alert alert-danger mb-0">
                                        <i class="bx bx-x me-1"></i>
                                        Cette demande a été rejetée par les RH.
                                        @if ($demande->motif_rejet)
                                            <br><small>{{ $demande->motif_rejet }}</small>
                                        @endif
                                    </div>
                                    @break
                                @case(\App\Enums\StatutDemandeConge::ANNULEE)
                                    <div class="alert alert-secondary mb-0">
                                        <i class="bx bx-block me-1"></i>
                                        Cette demande a été annulée par l'agent.
                                    </div>
                                    @break
                            @endswitch
                        </div>
                    </div>
                @endif

                {{-- RETOUR --}}
                <div class="ci-card">
                    <div class="ci-card-body">
                        <a href="{{ route('admin.conges.index') }}" class="ci-btn-outline w-100 justify-content-center">
                            <i class="bx bx-arrow-back"></i> Retour à la liste
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection
