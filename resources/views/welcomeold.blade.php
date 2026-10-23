@extends('layouts.main')

@section('content')

    <div class="page-content">
        <div class="container-fluid">

            {{-- ============================================================
                 1. HERO — BIENVENUE
            ============================================================ --}}
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4 animate__animated animate__fadeIn">
                <div class="row g-0">
                    <div class="col-md-5 d-none d-md-block position-relative"
                         style="background-image: url('{{ asset('assets/images/experience.jpg') }}');
                                background-size: cover; background-position: center; min-height: 280px;">
                        <div class="h-100 w-100" style="background: linear-gradient(135deg, rgba(3,63,31,0.7) 0%, rgba(4,109,56,0.5) 100%);"></div>
                        <div class="position-absolute top-50 start-50 translate-middle text-center text-white w-100 px-3">
                            <i class="bx bx-buildings" style="font-size:3.5rem; color:#b5e48c;"></i>
                            <h3 class="fw-bold mt-2 mb-0">YAKO AFRICA</h3>
                            <p class="small mb-0" style="color: rgba(255,255,255,.85);">Assurances Vie</p>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-5">
                            <h1 class="fw-bold mb-3 animate__animated animate__fadeInDown" style="color:#033f1f;">
                                <i class="bx bx-sun"></i>
                                Bonjour {{ $agent?->prenom ?? 'Cher(e) collègue' }} !
                            </h1>
                            <p class="lead text-muted mb-4 animate__animated animate__fadeInLeft">
                                Bienvenue sur votre espace RH, {{ now()->isoFormat('dddd D MMMM YYYY') }}.
                            </p>
                            <p class="fs-6 lh-lg mb-4 animate__animated animate__fadeInUp">
                                Retrouvez ici toutes les actualités de l'entreprise, les anniversaires
                                et les événements à venir.
                            </p>

                            <div class="row g-3 animate__animated animate__fadeInUp">
                                <div class="col-4">
                                    <div class="card border-0 rounded-3 text-center py-3"
                                         style="background: rgba(4,109,56,0.08);">
                                        <div class="fw-bold fs-4" style="color:#033f1f;">{{ $stats['total_agents'] }}</div>
                                        <small class="text-muted">Agents actifs</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="card border-0 rounded-3 text-center py-3"
                                         style="background: rgba(4,109,56,0.08);">
                                        <div class="fw-bold fs-4" style="color:#033f1f;">{{ $stats['nouveaux_mois'] }}</div>
                                        <small class="text-muted">Nouveaux ce mois</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="card border-0 rounded-3 text-center py-3"
                                         style="background: rgba(4,109,56,0.08);">
                                        <div class="fw-bold fs-4" style="color:#033f1f;">{{ $stats['anniv_mois'] }}</div>
                                        <small class="text-muted">Anniv. ce mois</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================================
                 2. PERSONNE DU JOUR
            ============================================================ --}}
            @if ($personneDuJour)
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4 animate__animated animate__fadeIn">
                    <div class="card-body p-4"
                         style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);">
                        <div class="d-flex flex-wrap align-items-center gap-4">
                            <div class="position-relative">
                                <img src="{{ asset('assets/images/agents/IMG_' . $personneDuJour->matricule . '.JPG') }}"
                                     alt="{{ $personneDuJour->nom }}"
                                     class="rounded-circle border border-4 border-white shadow"
                                     style="width:100px; height:100px; object-fit:cover;">
                                <span class="position-absolute bottom-0 end-0 badge rounded-circle p-2"
                                      style="background:#dc3545;">
                                    🎂
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="text-uppercase small fw-bold" style="color:#b45309; letter-spacing:.1em;">
                                    <i class="bx bx-party"></i> Personne du jour
                                </div>
                                <h3 class="fw-bold mb-1" style="color:#78350f;">
                                    {{ $personneDuJour->nom }} {{ $personneDuJour->prenom }}
                                </h3>
                                <p class="mb-0 text-muted small">
                                    {{ $personneDuJour->affectationActuelle?->poste?->libelle ?? 'Agent' }}
                                    @if ($personneDuJour->affectationActuelle?->direction)
                                        — {{ $personneDuJour->affectationActuelle->direction->libelle }}
                                    @endif
                                </p>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold" style="font-size:2.5rem; color:#78350f; line-height:1;">
                                    🎉
                                </div>
                                <div class="fw-bold mt-1" style="color:#78350f;">
                                    {{ $personneDuJour->age ?? \Carbon\Carbon::parse($personneDuJour->date_naissance)->age }} ans
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="row g-4">

                {{-- ====================================================
                     COLONNE PRINCIPALE — ACTUALITÉS
                ==================================================== --}}
                <div class="col-lg-9">

                    <section class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="section-title mb-0">
                                <i class="bx bx-news" style="color:#046d38;"></i> Actualités
                            </h2>
                            <a href="{{ route('actualites.index') }}"
                               class="btn btn-sm btn-outline-success rounded-pill px-3">
                                Tout voir <i class="bx bx-right-arrow-alt ms-1"></i>
                            </a>
                        </div>

                        @if ($aLaUne)
                            @php
                                $ext = strtolower(pathinfo($aLaUne->image ?? '', PATHINFO_EXTENSION));
                                $isVideo = in_array($ext, ['mp4', 'mov', 'webm']);
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                $isPdf   = $ext === 'pdf';
                            @endphp

                            {{-- À LA UNE --}}
                            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4 btn-hover-scale animate__animated animate__fadeIn">
                                <div class="row g-0">
                                    <div class="col-md-6 position-relative"
                                         style="min-height:300px; background:#033f1f;">
                                        @if ($isImage)
                                            <img src="{{ Storage::url($aLaUne->image) }}"
                                                 alt="{{ $aLaUne->titre }}"
                                                 style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0;">
                                        @elseif ($isVideo)
                                            <video controls
                                                   style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0; background:#000;">
                                                <source src="{{ Storage::url($aLaUne->image) }}" type="video/{{ $ext }}">
                                            </video>
                                        @elseif ($isPdf)
                                            <div class="d-flex align-items-center justify-content-center h-100">
                                                <i class="bx bxs-file-pdf" style="font-size:5rem; color:#dc3545;"></i>
                                            </div>
                                        @else
                                            <div class="d-flex align-items-center justify-content-center h-100">
                                                <i class="bx bx-news" style="font-size:5rem; color:#b5e48c;"></i>
                                            </div>
                                        @endif

                                        <span class="position-absolute top-0 start-0 m-3 badge rounded-pill px-3 py-2"
                                              style="background:#F9B233; color:#033f1f; font-weight:700;">
                                            <i class="bx bx-star"></i> À LA UNE
                                        </span>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="card-body p-4 d-flex flex-column h-100">
                                            <h3 class="fw-bold mb-3" style="color:#033f1f;">
                                                {{ $aLaUne->titre }}
                                            </h3>
                                            <p class="text-muted lh-lg flex-grow-1">
                                                {{ Str::limit(strip_tags($aLaUne->contenu), 250) }}
                                            </p>

                                            <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
                                                <span>
                                                    <i class="bx bx-user-circle me-1"></i>
                                                    {{ trim(($aLaUne->auteur->nom ?? '') . ' ' . ($aLaUne->auteur->prenom ?? '')) ?: 'Yako Africa' }}
                                                </span>
                                                <span>
                                                    <i class="bx bx-time-five me-1"></i>
                                                    {{ optional(\Carbon\Carbon::parse($aLaUne->date_publication))->format('d/m/Y') }}
                                                </span>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                                <div class="d-flex gap-3 small text-muted">
                                                    <span><i class="bx bx-heart text-danger me-1"></i>{{ $aLaUne->likes_count ?? 0 }}</span>
                                                    <span><i class="bx bx-chat text-success me-1"></i>{{ $aLaUne->commentaires_count ?? 0 }}</span>
                                                </div>
                                                <a href="{{ route('actualites.show', $aLaUne) }}"
                                                   class="btn btn-success rounded-pill px-4">
                                                    Lire l'article <i class="bx bx-right-arrow-alt ms-1"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- AUTRES ACTUALITÉS --}}
                        @if ($autresActualites->count() > 0)
                            <div class="row g-4">
                                @foreach ($autresActualites as $actu)
                                    @php
                                        $ext2 = strtolower(pathinfo($actu->image ?? '', PATHINFO_EXTENSION));
                                        $isImg2 = in_array($ext2, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    @endphp
                                    <div class="col-md-6 col-xl-4">
                                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 btn-hover-scale">
                                            @if ($isImg2)
                                                <img src="{{ Storage::url($actu->image) }}"
                                                     alt="{{ $actu->titre }}"
                                                     style="height:160px; object-fit:cover;">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center"
                                                     style="height:120px; background:linear-gradient(135deg, #033f1f 0%, #046d38 100%);">
                                                    <i class="bx bx-news" style="font-size:2.5rem; color:#b5e48c;"></i>
                                                </div>
                                            @endif
                                            <div class="card-body p-3 d-flex flex-column">
                                                <h6 class="fw-bold mb-2" style="color:#033f1f;">
                                                    <a href="{{ route('actualites.show', $actu) }}"
                                                       class="text-decoration-none" style="color:#033f1f;">
                                                        {{ Str::limit($actu->titre, 60) }}
                                                    </a>
                                                </h6>
                                                <p class="small text-muted flex-grow-1 mb-2">
                                                    {{ Str::limit(strip_tags($actu->contenu), 90) }}
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center small">
                                                    <span class="text-muted">
                                                        {{ optional(\Carbon\Carbon::parse($actu->date_publication))->format('d/m/Y') }}
                                                    </span>
                                                    <a href="{{ route('actualites.show', $actu) }}"
                                                       class="text-success fw-bold text-decoration-none small">
                                                        Lire <i class="bx bx-right-arrow-alt"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                </div>

                {{-- ====================================================
                     COLONNE LATÉRALE
                ==================================================== --}}
                <div class="col-lg-3">

                    {{-- ANNIVERSAIRES DU MOIS --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-3 animate__animated animate__fadeIn">
                        <div class="card-header bg-white border-0 pt-4 pb-0">
                            <h6 class="fw-bold mb-0" style="color:#033f1f;">
                                <i class="bx bx-cake" style="color:#dc3545;"></i>
                                Anniversaires de {{ now()->isoFormat('MMMM') }}
                            </h6>
                        </div>
                        <div class="card-body">
                            @if ($anniversairesDuMois->isEmpty())
                                <p class="small text-muted mb-0">Aucun anniversaire ce mois.</p>
                            @else
                                <div class="d-flex flex-column gap-2">
                                    @foreach ($anniversairesDuMois->take(6) as $a)
                                        @php
                                            $isToday = $a->date_anniv === now()->day;
                                        @endphp
                                        <div class="d-flex align-items-center gap-2 p-2 rounded-3 {{ $isToday ? 'border border-warning' : '' }}"
                                             style="{{ $isToday ? 'background: rgba(249,178,51,0.1);' : '' }}">
                                            <img src="{{ asset('assets/images/agents/IMG_' . $a->matricule . '.JPG') }}"
                                                 alt="{{ $a->nom }}"
                                                 class="rounded-circle"
                                                 style="width:36px; height:36px; object-fit:cover;">
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="small fw-bold text-truncate" style="color:#033f1f;">
                                                    {{ $a->nom }} {{ $a->prenom }}
                                                </div>
                                                <div class="small text-muted" style="font-size:.7rem;">
                                                    {{ $a->date_anniv }} {{ now()->isoFormat('MMMM') }}
                                                    @if ($isToday)
                                                        <span class="badge bg-warning text-dark ms-1" style="font-size:.6rem;">Aujourd'hui</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if ($anniversairesDuMois->count() > 6)
                                        <div class="text-center mt-1">
                                            <small class="text-muted">
                                                + {{ $anniversairesDuMois->count() - 6 }} autre(s)
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- ANNIVERSAIRES DE TRAVAIL --}}
                    @if ($annivTravail->count() > 0)
                        <div class="card border-0 shadow-sm rounded-4 mb-3 animate__animated animate__fadeIn">
                            <div class="card-header bg-white border-0 pt-4 pb-0">
                                <h6 class="fw-bold mb-0" style="color:#033f1f;">
                                    <i class="bx bx-medal" style="color:#F9B233;"></i>
                                    Anniversaires de travail
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-column gap-2">
                                    @foreach ($annivTravail->take(4) as $a)
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('assets/images/agents/IMG_' . $a->matricule . '.JPG') }}"
                                                 alt="{{ $a->nom }}"
                                                 class="rounded-circle"
                                                 style="width:32px; height:32px; object-fit:cover;">
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="small fw-bold text-truncate" style="color:#033f1f;">
                                                    {{ $a->nom }} {{ $a->prenom }}
                                                </div>
                                                <div class="small text-muted" style="font-size:.7rem;">
                                                    {{ $a->anciennete }} an{{ $a->anciennete > 1 ? 's' : '' }} 🎉
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- NOUVEAUX EMBAUCHÉS --}}
                    @if ($nouveauxEmbauches->count() > 0)
                        <div class="card border-0 shadow-sm rounded-4 mb-3 animate__animated animate__fadeIn">
                            <div class="card-header bg-white border-0 pt-4 pb-0">
                                <h6 class="fw-bold mb-0" style="color:#033f1f;">
                                    <i class="bx bx-user-plus" style="color:#046d38;"></i>
                                    Nouveaux ce mois
                                </h6>
                            </div>
                            <div class="card-body">
                                @foreach ($nouveauxEmbauches->take(3) as $a)
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <img src="{{ asset('assets/images/agents/IMG_' . $a->matricule . '.JPG') }}"
                                             alt="{{ $a->nom }}"
                                             class="rounded-circle"
                                             style="width:32px; height:32px; object-fit:cover;">
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="small fw-bold text-truncate" style="color:#033f1f;">
                                                {{ $a->nom }} {{ $a->prenom }}
                                            </div>
                                            <div class="small text-muted" style="font-size:.7rem;">
                                                Embauché le {{ \Carbon\Carbon::parse($a->date_embauche)->format('d/m') }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- RACCOURCIS --}}
                    <div class="card border-0 shadow-sm rounded-4 animate__animated animate__fadeIn">
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-3" style="color:#033f1f;">
                                <i class="bx bx-link"></i> Raccourcis
                            </h6>

                            <a href="{{ route('NouvelArrivant') }}"
                               class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none mb-1 shortcut-link">
                                <i class="bx bx-user-plus" style="color:#046d38; font-size:1.3rem;"></i>
                                <span class="small fw-semibold" style="color:#033f1f;">Nouvel Arrivant</span>
                            </a>

                            <a href="{{ route('presentation-directions') }}"
                               class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none mb-1 shortcut-link">
                                <i class="bx bx-buildings" style="color:#046d38; font-size:1.3rem;"></i>
                                <span class="small fw-semibold" style="color:#033f1f;">Présentation des Directions</span>
                            </a>

                            <a href="{{ route('bibliotheque.index') }}"
                               class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none shortcut-link">
                                <i class="bx bx-book" style="color:#046d38; font-size:1.3rem;"></i>
                                <span class="small fw-semibold" style="color:#033f1f;">Bibliothèque</span>
                            </a>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

    {{-- ============================================================
         CSS SCOPÉ
    ============================================================ --}}
    <style>
        .btn-hover-scale { transition: transform .25s ease, box-shadow .25s ease; }
        .btn-hover-scale:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(3, 63, 31, .15);
        }

        .btn-success {
            background-color: #046d38;
            border-color: #046d38;
            color: #fff;
        }
        .btn-success:hover,
        .btn-success:focus {
            background-color: #055e30;
            border-color: #055e30;
            color: #fff;
        }

        .btn-outline-success {
            color: #046d38;
            border-color: #046d38;
        }
        .btn-outline-success:hover {
            background-color: #046d38;
            color: #fff;
        }

        .shortcut-link { transition: background .15s ease; }
        .shortcut-link:hover { background: rgba(4, 109, 56, 0.08); }

        .section-title {
            color: #033f1f;
            font-weight: 800;
            font-size: 1.15rem;
        }

        .card-title a:hover { color: #046d38 !important; }
    </style>

@endsection
