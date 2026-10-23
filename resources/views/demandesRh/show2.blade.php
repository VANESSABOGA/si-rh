@extends('layouts.main')

@php
    $statut = $demande->statut instanceof \App\Enums\StatutDemandeRh
        ? $demande->statut->value
        : (string) $demande->statut;

    $priorite = $demande->priorite instanceof \App\Enums\PrioriteDemandeRh
        ? $demande->priorite->value
        : ($demande->priorite ?? 'normale');

    $agent = $demande->agent;
    $gestionnaire = $demande->traitePar;
    $piecesJointes = $demande->piecesJointes ?? collect();

    $configStatuts = [
        'soumise'         => ['label' => 'Soumise',           'color' => 'info',      'icon' => 'ri-send-plane-line',        'desc' => 'En attente de prise en charge'],
        'a_traiter'       => ['label' => 'À traiter',          'color' => 'primary',   'icon' => 'ri-inbox-archive-line',     'desc' => 'Dossier affecté'],
        'en_cours'        => ['label' => 'En cours',          'color' => 'warning',   'icon' => 'ri-loader-4-line',          'desc' => 'Instruction RH en cours'],
        'infos_demandees' => ['label' => 'Infos demandées',   'color' => 'warning',   'icon' => 'ri-question-line',          'desc' => 'Attente du collaborateur'],
        'validee'         => ['label' => 'Validée',           'color' => 'success',   'icon' => 'ri-checkbox-circle-line',   'desc' => 'Prête pour clôture'],
        'rejetee'         => ['label' => 'Rejetée',           'color' => 'danger',    'icon' => 'ri-close-circle-line',      'desc' => 'Prête pour clôture'],
        'cloturee'        => ['label' => 'Clôturée',          'color' => 'secondary', 'icon' => 'ri-archive-line',           'desc' => 'Archivée'],
    ];
    $cfg = $configStatuts[$statut] ?? null;

    $configPriorite = [
        'urgente' => ['label' => 'Urgente',  'color' => 'danger',  'icon' => 'ri-alarm-warning-line'],
        'haute'   => ['label' => 'Haute',    'color' => 'warning', 'icon' => 'ri-arrow-up-line'],
        'normale' => ['label' => 'Normale',  'color' => 'secondary','icon' => 'ri-checkbox-blank-circle-line'],
    ];
    $cfgPrio = $configPriorite[$priorite] ?? $configPriorite['normale'];
@endphp

<style>
    :root {
        --yk-green: #033f1f;
        --yk-green-h: #022b15;
        --yk-green-l: rgba(3, 63, 31, .08);
        --yk-gold: #F9B233;
        --yk-gold-l: rgba(249, 178, 51, .15);
        --yk-text: #0F172A;
        --yk-muted: #64748B;
        --yk-bg: #F8FAFC;
        --yk-border: #E2E8F0;
    }

    .page-shell { background: var(--yk-bg); min-height: 100vh; }

    /* ============ HEADER COMPACT ============ */
    .rh-header {
        background: linear-gradient(135deg, var(--yk-green) 0%, #045a2c 100%);
        color: #fff;
        border-radius: 16px;
        padding: 24px 28px;
        box-shadow: 0 8px 24px rgba(3, 63, 31, .18);
    }
    .rh-header .ref {
        font-size: 1.4rem; font-weight: 800; letter-spacing: .5px;
    }
    .rh-header .meta { color: rgba(255,255,255,.75); font-size: .85rem; }
    .rh-header .back-link {
        color: rgba(255,255,255,.85);
        text-decoration: none;
        font-size: .85rem;
        display: inline-flex; align-items: center; gap: 6px;
        transition: .2s;
    }
    .rh-header .back-link:hover { color: #fff; }

    .pill {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 14px; border-radius: 30px;
        font-size: .78rem; font-weight: 600;
        background: rgba(255,255,255,.15);
        color: #fff;
        backdrop-filter: blur(4px);
    }
    .pill.danger  { background: rgba(220, 53, 69, .25); }
    .pill.warning { background: rgba(249, 178, 51, .3); }

    /* ============ CARDS ============ */
    .card-yk {
        background: #fff;
        border: 1px solid var(--yk-border);
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(0,0,0,.03);
    }
    .card-yk-header {
        padding: 18px 22px;
        border-bottom: 1px solid var(--yk-border);
        display: flex; align-items: center; gap: 12px;
    }
    .card-yk-header h6 {
        margin: 0; font-weight: 700; color: var(--yk-text); font-size: 1rem;
    }
    .card-yk-header .sub {
        color: var(--yk-muted); font-size: .8rem; margin-top: 2px;
    }
    .card-yk-body { padding: 22px; }

    .icon-badge {
        width: 40px; height: 40px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .icon-badge.green  { background: var(--yk-green-l); color: var(--yk-green); }
    .icon-badge.gold   { background: var(--yk-gold-l);  color: #b87400; }
    .icon-badge.muted  { background: #F1F5F9;           color: var(--yk-muted); }

    /* ============ INFO GRID ============ */
    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; }
    .info-item .lbl {
        font-size: .72rem; text-transform: uppercase; letter-spacing: .5px;
        color: var(--yk-muted); font-weight: 600; margin-bottom: 4px;
    }
    .info-item .val {
        color: var(--yk-text); font-weight: 600; font-size: .92rem;
    }

    /* ============ KPI ROW ============ */
    .kpi-card {
        border-radius: 12px; padding: 16px;
        background: #fff; border: 1px solid var(--yk-border);
        display: flex; align-items: center; gap: 12px;
        transition: .2s;
    }
    .kpi-card:hover { border-color: var(--yk-green); box-shadow: 0 4px 12px rgba(3,63,31,.06); }
    .kpi-card .kpi-icon {
        width: 42px; height: 42px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; flex-shrink: 0;
    }
    .kpi-card .kpi-label { font-size: .72rem; text-transform: uppercase; letter-spacing: .5px; color: var(--yk-muted); font-weight: 600; }
    .kpi-card .kpi-value { font-size: .95rem; font-weight: 700; color: var(--yk-text); }

    /* ============ WORKFLOW BUTTONS ============ */
    .workflow-stack { display: flex; flex-direction: column; gap: 10px; }
    .workflow-stack .btn {
        border-radius: 10px; padding: 12px 16px; font-weight: 600;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        font-size: .9rem;
    }

    .btn-yk-primary {
        background: var(--yk-green); color: #fff; border: none;
    }
    .btn-yk-primary:hover { background: var(--yk-green-h); color: #fff; }
    .btn-yk-gold {
        background: var(--yk-gold); color: #1E293B; border: none;
    }
    .btn-yk-gold:hover { background: #e09b1f; color: #000; }

    /* ============ TIMELINE COMPACTE ============ */
    .timeline { position: relative; padding-left: 28px; }
    .timeline::before {
        content: ''; position: absolute; left: 9px; top: 6px; bottom: 6px;
        width: 2px; background: var(--yk-border);
    }
    .tl-item { position: relative; padding-bottom: 20px; }
    .tl-item:last-child { padding-bottom: 0; }
    .tl-item::before {
        content: ''; position: absolute; left: -24px; top: 4px;
        width: 12px; height: 12px; border-radius: 50%;
        background: #fff; border: 3px solid var(--yk-green);
    }
    .tl-item.gold::before  { border-color: var(--yk-gold); }
    .tl-item.gray::before  { border-color: #94A3B8; }
    .tl-item .tl-title { font-weight: 600; color: var(--yk-text); font-size: .9rem; }
    .tl-item .tl-meta  { color: var(--yk-muted); font-size: .78rem; margin-top: 2px; }
    .tl-item .tl-body  {
        margin-top: 6px; background: var(--yk-bg); padding: 10px 14px;
        border-radius: 8px; font-size: .85rem; color: var(--yk-text);
    }

    /* ============ DOCUMENTS ============ */
    .doc-item {
        display: flex; align-items: center; gap: 14px;
        padding: 14px; border-radius: 10px;
        border: 1px solid var(--yk-border);
        transition: .2s;
        margin-bottom: 10px;
    }
    .doc-item:hover { background: var(--yk-bg); border-color: var(--yk-green); }
    .doc-item .doc-icon {
        width: 42px; height: 42px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; flex-shrink: 0;
    }
    .doc-item.agent .doc-icon { background: #EFF6FF; color: #2563EB; }
    .doc-item.rh    .doc-icon { background: var(--yk-green-l); color: var(--yk-green); }

    /* ============ EMPTY STATE ============ */
    .empty-state {
        text-align: center; padding: 30px 20px;
    }
    .empty-state .icon {
        width: 64px; height: 64px; border-radius: 50%;
        background: var(--yk-bg); color: var(--yk-muted);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.8rem; margin-bottom: 12px;
    }

    /* ============ STICKY SIDEBAR ============ */
    @media (min-width: 1200px) {
        .sticky-col { position: sticky; top: 20px; }
    }

    /* ============ ALERTES ============ */
    .yk-alert {
        border-radius: 12px; padding: 14px 18px;
        display: flex; align-items: flex-start; gap: 12px;
        border: none;
    }
    .yk-alert.info    { background: #EFF6FF; color: #1E40AF; }
    .yk-alert.success { background: #ECFDF5; color: #065F46; }
    .yk-alert.warning { background: #FFFBEB; color: #92400E; }
    .yk-alert.danger  { background: #FEF2F2; color: #991B1B; }
</style>

@section('content')
<div class="page-shell py-4">
    <div class="container-fluid px-3 px-lg-4">

        {{-- ═══════════ EN-TÊTE ═══════════ --}}
        <div class="rh-header mb-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                <div class="flex-grow-1">
                    <a href="{{ route('mes-demandes-rh.liste-demandes') }}" class="btn btn-light fw-semibold" >
                        <i class="ri-arrow-left-line"></i> Retour à la liste
                    </a>

                    <div class="d-flex align-items-center gap-3 flex-wrap mt-2">
                        <h1 class="ref mb-0 text-warning">{{ $demande->reference }}</h1>

                        @if ($cfg)
                            <span class="pill">
                                <i class="{{ $cfg['icon'] }}"></i> {{ $cfg['label'] }}
                            </span>
                        @endif

                        <span class="pill {{ $cfgPrio['color'] === 'danger' ? 'danger' : ($cfgPrio['color'] === 'warning' ? 'warning' : '') }}">
                            <i class="{{ $cfgPrio['icon'] }}"></i> {{ $cfgPrio['label'] }}
                        </span>
                    </div>

                    <div class="meta mt-2">
                        <strong style="color:#fff;">{{ $demande->typeDemande->libelle ?? 'Demande RH' }}</strong>
                        <span class="mx-2">•</span>
                        Créée le {{ $demande->created_at?->format('d/m/Y à H:i') }}
                        @if ($agent)
                            <span class="mx-2">•</span> par {{ $agent->nom }} {{ $agent->prenom ?? '' }}
                        @endif
                    </div>
                </div>

                @if ($statut !== 'cloturee')
                    <button type="button" class="btn btn-light fw-semibold px-3 py-2"
                            data-bs-toggle="modal" data-bs-target="#modalAffectation">
                        <i class="ri-user-settings-line me-1"></i>
                        {{ $gestionnaire ? 'Réaffecter' : 'Affecter' }}
                    </button>
                @endif
            </div>
        </div>

        {{-- ═══════════ ALERTES ═══════════ --}}
        @if (session('success'))
            <div class="yk-alert success mb-4">
                <i class="ri-checkbox-circle-fill fs-5"></i>
                <div><strong>Succès :</strong> {{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="yk-alert danger mb-4">
                <i class="ri-error-warning-fill fs-5"></i>
                <div><strong>Erreur :</strong> {{ session('error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="yk-alert danger mb-4">
                <i class="ri-error-warning-line fs-5"></i>
                <div>
                    <strong>Veuillez corriger :</strong>
                    <ul class="mb-0 mt-1 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- ═══════════ KPI RAPIDES ═══════════ --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-4">
                <div class="kpi-card">
                    {{-- <div class="kpi-icon" style="background:var(--yk-green-l); color:var(--yk-green);">
                        <i class="ri-file-list-3-line"></i>
                    </div> --}}
                    <div>
                        <div class="kpi-label">Type</div>
                        {{-- <div class="kpi-value">{{ Str::limit($demande->typeDemande->libelle ?? '-', 18) }}</div> --}}
                        <div class="kpi-value">{{ $demande->typeDemande->libelle ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-4">
                <div class="kpi-card">
                    {{-- <div class="kpi-icon" style="background:#EFF6FF; color:#2563EB;">
                        <i class="ri-calendar-line"></i>
                    </div> --}}
                    <div>
                        <div class="kpi-label">Soumise le</div>
                        <div class="kpi-value">
                            {{ ($demande->date_demande ?? $demande->created_at)?->format('d/m/Y') }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div class="col-6 col-lg-3">
                <div class="kpi-card">
                    <div class="kpi-icon" style="background:var(--yk-gold-l); color:#b87400;">
                        <i class="ri-user-star-line"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Gestionnaire</div>
                        <div class="kpi-value">
                            {{ $gestionnaire ? Str::limit($gestionnaire->nom . ' ' . ($gestionnaire->prenoms ?? ''), 18) : 'Non affecté' }}
                        </div>
                    </div>
                </div>
            </div> --}}

            <div class="col-6 col-lg-4">
                <div class="kpi-card">
                    {{-- <div class="kpi-icon" style="background:#F1F5F9; color:var(--yk-muted);">
                        <i class="ri-attachment-2"></i>
                    </div> --}}
                    <div>
                        <div class="kpi-label">Documents</div>
                        <div class="kpi-value">{{ $piecesJointes->count() }} pièce(s)</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════ CONTENU PRINCIPAL ═══════════ --}}
        <div class="row g-4">

            {{-- ────────── COLONNE GAUCHE (contenu long) ────────── --}}
            <div class="col-xl-8">

                {{-- Détails de la demande --}}
                <div class="card-yk mb-4">
                    <div class="card-yk-header" style="background-color: whitesmoke">
                        {{-- <div class="icon-badge green"><i class="ri-file-text-line"></i></div> --}}
                        <div>
                            <h6>Détails de la demande</h6>
                            <div class="sub">Objet et description soumis par le collaborateur</div>
                        </div>
                    </div>
                    <div class="card-yk-body">
                        <div class="mb-4">
                            <div class="info-item mb-3">
                                <div class="lbl">Objet</div>
                                <div class="val fs-6">{{ $demande->objet ?: '-' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="lbl mb-2">Description</div>
                                <div style="background:var(--yk-bg); padding:16px; border-radius:10px; color:var(--yk-text); line-height:1.7;">
                                    {!! nl2br(e($demande->description ?: 'Aucune description fournie.')) !!}
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 pt-3 border-top">
                            <div class="col-md-6 info-item">
                                <div class="lbl">Référence</div>
                                <div class="val">{{ $demande->reference }}</div>
                            </div>
                            <div class="col-md-6 info-item">
                                <div class="lbl">Dernière mise à jour</div>
                                <div class="val">{{ $demande->updated_at?->format('d/m/Y à H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Collaborateur --}}
                <div class="card-yk mb-4">
                    <div class="card-yk-header" style="background-color: whitesmoke">
                        {{-- <div class="icon-badge gold"><i class="ri-user-3-line"></i></div> --}}
                        <div class="flex-grow-1" >
                            <h6>Collaborateur demandeur</h6>
                            <div class="sub">Profil et rattachement administratif</div>
                        </div>
                        @if ($agent?->matricule)
                            <span class="badge bg-warning text-dark border px-3 py-2">
                                {{ $agent->matricule }}
                            </span>
                        @endif
                    </div>

                    <div class="card-yk-body">
                        @if ($agent)
                            <div class="info-grid mb-4">
                                <div class="info-item">
                                    <div class="lbl">Nom & Prénoms</div>
                                    <div class="val">{{ $agent->nom }} {{ $agent->prenoms ?? $agent->prenom ?? '' }}</div>
                                </div>
                                <div class="info-item">
                                    <div class="lbl">Email</div>
                                    <div class="val text-lowercase">{{ $agent->email ?? '-' }}</div>
                                </div>
                                <div class="info-item">
                                    <div class="lbl">Téléphone</div>
                                    <div class="val">{{ $agent->contacts->telephone_pro ?? '-' }}</div>
                                </div>
                                <div class="info-item">
                                    <div class="lbl">Statut</div>
                                    <div class="val">{{ $agent->statut ?? '-' }}</div>
                                </div>
                            </div>

                            <div class="pt-4 border-top">
                                <div class="lbl mb-3">Rattachement</div>
                                <div class="info-grid">
                                    <div class="info-item">
                                        <div class="lbl">Direction</div>
                                        <div class="val">{{ $agent->affectationActuelle->direction->libelle ?? '-' }}</div>
                                    </div>
                                    <div class="info-item">
                                        <div class="lbl">Département</div>
                                        <div class="val">{{ $agent->affectationActuelle->departement->libelle ?? '-' }}</div>
                                    </div>
                                    <div class="info-item">
                                        <div class="lbl">Service</div>
                                        <div class="val">{{ $agent->affectationActuelle->service->libelle ?? '-' }}</div>
                                    </div>
                                    <div class="info-item">
                                        <div class="lbl">Poste</div>
                                        <div class="val">{{ $agent->affectationActuelle->poste->libelle ?? '-' }}</div>
                                    </div>
                                    <div class="info-item">
                                        <div class="lbl">Supérieur</div>
                                        <div class="val">
                                            @if ($agent->affectationActuelle->superieur)
                                                {{ $agent->affectationActuelle->superieur->nom }}
                                                {{ $agent->affectationActuelle->superieur->prenom ?? '' }}
                                            @else
                                                <span class="text-muted">Non défini</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="yk-alert warning">
                                <i class="ri-information-line fs-5"></i>
                                <div>Les informations du demandeur ne sont pas rattachées à ce dossier.</div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Documents --}}
                <div class="card-yk mb-4">
                    <div class="card-yk-header" style="background-color: whitesmoke">
                        {{-- <div class="icon-badge gold"><i class="ri-attachment-2"></i></div> --}}
                        <div class="flex-grow-1">
                            <h6>Documents & Pièces jointes</h6>
                            <div class="sub">{{ $piecesJointes->count() }} fichier(s) dans ce dossier</div>
                        </div>
                    </div>
                    <div class="card-yk-body">
                        @forelse ($piecesJointes as $piece)
                            <div class="doc-item {{ $piece->depose_par_collaborateur ? 'agent' : 'rh' }}">
                                <div class="doc-icon">
                                    <i class="ri-file-text-line"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold text-dark">
                                        {{ $piece->nom_original ?? 'Document' }}
                                    </div>
                                    <div class="small text-muted mt-1">
                                        @if (isset($piece->taille))
                                            {{ number_format($piece->taille / 1024, 0) }} Ko
                                            <span class="mx-1">•</span>
                                        @endif
                                        {{ $piece->depose_par_collaborateur ? 'Déposé par le collaborateur' : 'Transmis par le RH' }}
                                    </div>
                                </div>
                                @if (Route::has('admin.demandes-rh.pieces.downloadAdmin'))
                                    <a href="{{ route('admin.demandes-rh.pieces.downloadAdmin', $piece->uuid) }}" target="_blank"
                                       class="btn btn-sm btn-outline-success rounded-pill">
                                        <i class="ri-download-2-line"></i>
                                    </a>
                                @endif
                            </div>
                        @empty
                            <div class="empty-state">
                                <div class="icon"><i class="ri-file-forbid-line"></i></div>
                                <h6 class="fw-semibold text-muted">Aucun document joint</h6>
                                <p class="small text-muted mb-0">Aucune pièce jointe transmise pour le moment.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Historique --}}
                <div class="card-yk">
                    <div class="card-yk-header" style="background-color: whitesmoke">
                        {{-- <div class="icon-badge green"><i class="ri-history-line"></i></div> --}}
                        <div>
                            <h6>Historique & Traçabilité</h6>
                            <div class="sub">Chronologie du traitement</div>
                        </div>
                    </div>
                    <div class="card-yk-body">
                        @php $historiques = $demande->historiques ?? collect(); @endphp

                        @if ($historiques->count())
                            <div class="timeline">
                                @foreach ($historiques->sortByDesc('created_at') as $h)
                                    <div class="tl-item {{ $loop->first ? '' : 'gray' }}">
                                        <div class="tl-title">{{ $h->action ?? 'Action' }}</div>
                                        <div class="tl-meta">
                                            <i class="ri-user-line"></i>
                                            {{ $h->user->nom ?? 'Système' }}
                                            <span class="mx-1">•</span>
                                            {{ $h->created_at?->format('d/m/Y à H:i') }}
                                        </div>
                                        @if (!empty($h->commentaire))
                                            <div class="tl-body">{!! nl2br(e($h->commentaire)) !!}</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="icon"><i class="ri-history-line"></i></div>
                                <p class="small text-muted mb-0">Aucun historique disponible.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- ────────── COLONNE DROITE (actions sticky) ────────── --}}
            <div class="col-xl-4">
                <div class="sticky-col">

                    {{-- État actuel --}}
                    @if ($cfg)
                        <div class="card-yk mb-3">
                            <div class="card-yk-body">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="icon-badge" style="background:var(--bs-{{ $cfg['color'] }}-bg-subtle, #F1F5F9); color:var(--bs-{{ $cfg['color'] }}, var(--yk-muted));">
                                        <i class="{{ $cfg['icon'] }}"></i>
                                    </div>
                                    <div>
                                        <div class="lbl info-item" style="font-size:.72rem; color:var(--yk-muted); font-weight:600; text-transform:uppercase;">État actuel</div>
                                        <div class="fw-bold" style="color:var(--yk-text);">{{ $cfg['label'] }}</div>
                                        <div class="small text-muted">{{ $cfg['desc'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- WORKFLOW RH --}}
                    <div class="card-yk mb-3">
                        <div class="card-yk-header">
                            <div class="icon-badge green"><i class="ri-settings-4-line"></i></div>
                            <div>
                                <h6>Actions RH</h6>
                                <div class="sub">Workflow de traitement</div>
                            </div>
                        </div>
                        <div class="card-yk-body">

                            {{-- Étape 1 : Prise en charge --}}
                            @if ($statut === 'soumise')
                                <div class="yk-alert info mb-3">
                                    <i class="ri-information-line"></i>
                                    <div class="small">Prenez en charge ce dossier pour commencer l'analyse.</div>
                                </div>
                                <form action="{{ route('demandes-rh.prise-en-charge', $demande->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-info text-white w-100 py-2 w-100">
                                        <i class="ri-user-received-line"></i> Prendre en charge
                                    </button>
                                </form>
                            @endif

                            {{-- Étape 2 : Démarrer le traitement --}}
                            @if ($statut === 'a_traiter')
                                <div class="yk-alert info mb-3">
                                    <i class="ri-checkbox-circle-line"></i>
                                    <div class="small">Dossier pris en charge. Vous pouvez démarrer le traitement.</div>
                                </div>
                                <form action="{{ route('demandes-rh.mettre-en-cours', $demande->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-primary w-100 py-2 w-100">
                                        <i class="ri-play-circle-line"></i> Démarrer le traitement
                                    </button>
                                </form>
                            @endif

                            {{-- Étape 3 : Actions de traitement --}}
                            @if ($statut === 'en_cours')
                                <div class="yk-alert warning mb-3">
                                    <i class="ri-loader-4-line"></i>
                                    <div class="small">Traitement en cours. Choisissez une action :</div>
                                </div>
                                <div class="workflow-stack">
                                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalInformations">
                                        <i class="ri-question-line"></i> Demander des informations
                                    </button>
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalValidation">
                                        <i class="ri-checkbox-circle-line"></i> Valider la demande
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalRejet">
                                        <i class="ri-close-circle-line"></i> Rejeter la demande
                                    </button>
                                </div>
                            @endif

                            {{-- Attente infos --}}
                            @if ($statut === 'infos_demandees')
                                <div class="yk-alert warning mb-3">
                                    <i class="ri-time-line"></i>
                                    <div class="small">En attente du complément d'information du collaborateur.</div>
                                </div>
                                @if (!empty($demande->commentaire_rh))
                                    <div style="background:var(--yk-bg); padding:12px; border-radius:8px; font-size:.85rem;">
                                        <strong class="d-block mb-1 small text-dark">Note envoyée :</strong>
                                        {!! nl2br(e($demande->commentaire_rh)) !!}
                                    </div>
                                @endif
                            @endif

                            {{-- Validée --}}
                            @if ($statut === 'validee')
                                <div class="text-center py-3">
                                    <i class="ri-checkbox-circle-fill text-success" style="font-size:3rem;"></i>
                                    <h6 class="fw-bold text-success mt-2 mb-1">Demande validée</h6>
                                    <p class="small text-muted mb-3">Le dossier est prêt à être clôturé.</p>
                                </div>
                                <form action="{{ route('demandes-rh.cloturer', $demande->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-dark w-100">
                                        <i class="ri-archive-line"></i> Clôturer le dossier
                                    </button>
                                </form>
                            @endif

                            {{-- Rejetée --}}
                            @if ($statut === 'rejetee')
                                <div class="text-center py-3">
                                    <i class="ri-close-circle-fill text-danger" style="font-size:3rem;"></i>
                                    <h6 class="fw-bold text-danger mt-2 mb-1">Demande rejetée</h6>
                                </div>
                                @if (!empty($demande->motif_rejet))
                                    <div style="background:#FEF2F2; padding:12px; border-radius:8px; font-size:.85rem; border-left:3px solid #dc3545; margin-bottom:14px;">
                                        <strong class="d-block mb-1 small text-dark">Motif :</strong>
                                        {!! nl2br(e($demande->motif_rejet)) !!}
                                    </div>
                                @endif
                                <form action="{{ route('demandes-rh.cloturer', $demande->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-dark w-100">
                                        <i class="ri-archive-line"></i> Clôturer le dossier
                                    </button>
                                </form>
                            @endif

                            {{-- Clôturée --}}
                            @if ($statut === 'cloturee')
                                <div class="text-center py-3">
                                    <i class="ri-archive-line text-secondary" style="font-size:3rem;"></i>
                                    <h6 class="fw-bold mt-2 mb-1">Dossier clôturé</h6>
                                    <p class="small text-muted mb-0">Aucune action ultérieure requise.</p>
                                </div>
                            @endif

                        </div>
                    </div>

                    {{-- Note interne --}}
                    @if ($statut !== 'cloturee')
                        <div class="card-yk">
                            <div class="card-yk-header">
                                <div class="icon-badge muted"><i class="ri-chat-3-line"></i></div>
                                <div>
                                    <h6>Note interne</h6>
                                    <div class="sub">Visible uniquement par les RH</div>
                                </div>
                            </div>
                            <div class="card-yk-body">
                                <form action="{{ route('demandes-rh.commentaire', $demande->id) }}" method="POST">
                                    @csrf
                                    <textarea name="commentaire" class="form-control mb-3" rows="3"
                                              placeholder="Ajoutez une note de suivi..." required
                                              style="border-radius:10px;"></textarea>
                                    <button class="btn btn-yk-primary w-100">
                                        <i class="ri-save-line"></i> Enregistrer la note
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>

{{-- ═══════════ MODALES ═══════════ --}}

{{-- Modale : Affectation --}}
<div class="modal fade" id="modalAffectation" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('demandes-rh.affecter', $demande->id) }}" method="POST">
                @csrf @method('PATCH')
                <div class="modal-header bg-yako-primary text-white">
                    <h5 class="modal-title text-white">
                        <i class="ri-user-settings-line me-2"></i> Affecter le dossier
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <label class="form-label fw-semibold">Gestionnaire RH</label>
                    <select name="gestionnaire_id" class="form-select" required>
                        <option value="">Choisir...</option>
                        @foreach ($gestionnaires ?? [] as $g)
                            <option value="{{ $g->id }}" @selected(optional($demande->traitePar)->id === $g->id)>
                                {{ $g->nom }} {{ $g->prenoms ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-yako-primary">Confirmer</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modale : Demander informations --}}
<div class="modal fade" id="modalInformations" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('demandes-rh.demander-informations', $demande->id) }}" method="POST">
                @csrf @method('PATCH')
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold">
                        <i class="ri-question-line me-2"></i> Demander des informations
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="yk-alert warning mb-3">
                        <i class="ri-information-line"></i>
                        <div class="small">Le collaborateur recevra une notification.</div>
                    </div>
                    <label class="form-label fw-semibold">
                        Pièces manquantes / Explications <span class="text-danger">*</span>
                    </label>
                    <textarea name="commentaire" class="form-control" rows="4" required
                              placeholder="Précisez ce qui est attendu..."></textarea>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-yk-gold">Envoyer</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modale : Validation --}}
<div class="modal fade" id="modalValidation" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('demandes-rh.valider', $demande->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PATCH')
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title text-white">
                        <i class="ri-checkbox-circle-line me-2"></i> Valider la demande
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-3 small">Confirmez-vous l'approbation de cette demande ?</p>

                    <label class="form-label fw-semibold">Commentaire (optionnel)</label>
                    <textarea name="commentaire" class="form-control mb-3" rows="3"></textarea>

                    <label class="form-label fw-semibold">Pièce jointe (optionnel)</label>
                    <input type="file" name="pieces_jointes[]" class="form-control" multiple
                           accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
                    <div class="form-text">PDF, Images, Word, Excel — max 5 Mo/fichier</div>

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="confirmVal" required>
                        <label class="form-check-label small" for="confirmVal">
                            Je confirme la validation effective du dossier.
                        </label>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Valider</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modale : Rejet --}}
<div class="modal fade" id="modalRejet" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('demandes-rh.rejeter', $demande->id) }}" method="POST">
                @csrf @method('PATCH')
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title text-white">
                        <i class="ri-close-circle-line me-2"></i> Rejeter la demande
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <label class="form-label fw-semibold">
                        Motif du rejet <span class="text-danger">*</span>
                    </label>
                    <textarea name="motif_rejet" class="form-control mb-3" rows="4" required
                              placeholder="Indiquez le motif clairement..."></textarea>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="confirmRej" required>
                        <label class="form-check-label small" for="confirmRej">
                            Je confirme le rejet de ce dossier.
                        </label>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Rejeter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
