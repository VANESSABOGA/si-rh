@extends('layouts.main')

@section('content')

    <div class="page-content">
        <div class="container-fluid">

            {{-- ============================================================
                 BREADCRUMB
            ============================================================ --}}
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}" style="color:#033f1f;">
                            <i class="ri-home-4-line"></i> Accueil
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('actualites.index') }}" style="color:#033f1f;">
                            Actualités
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-muted" aria-current="page">
                        {{ Str::limit($actualite->titre, 50) }}
                    </li>
                </ol>
            </nav>

            {{-- ============================================================
                 MESSAGES
            ============================================================ --}}
            @if (session('success'))
                <div class="alert alert-success rounded-4 border-0 shadow-sm animate__animated animate__fadeIn">
                    <i class="ri-checkbox-circle-line me-1"></i> {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger rounded-4 border-0 shadow-sm animate__animated animate__fadeIn">
                    <strong><i class="ri-error-warning-line me-1"></i> Erreur :</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4">

                {{-- ====================================================
                     COLONNE PRINCIPALE — L'ACTUALITÉ
                ==================================================== --}}
                <div class="col-lg-8">

                    @php
                        $ext     = strtolower(pathinfo($actualite->image ?? '', PATHINFO_EXTENSION));
                        $isVideo = in_array($ext, ['mp4', 'mov', 'webm']);
                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                        $isPdf   = $ext === 'pdf';

                        $nomAuteur = trim(($actualite->auteur->nom ?? '') . ' ' . ($actualite->auteur->prenom ?? ''));
                        if ($nomAuteur === '') $nomAuteur = 'Yako Africa';

                        $initiales = strtoupper(
                            substr($actualite->auteur->nom ?? 'Y', 0, 1) .
                            substr($actualite->auteur->prenom ?? 'A', 0, 1)
                        );

                        $datePub = $actualite->date_publication
                            ? \Carbon\Carbon::parse($actualite->date_publication)
                            : null;

                        $dejaLike = auth()->check() && $actualite->estLikeePar(auth()->user());
                    @endphp

                    <article class="card border-0 shadow-lg rounded-4 overflow-hidden animate__animated animate__fadeIn">

                        {{-- En-tête auteur --}}
                        <div class="card-body pb-0 d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:48px; height:48px;
                                        background: linear-gradient(135deg, #033f1f 0%, #046d38 100%);
                                        color:#b5e48c; font-weight:800; font-size:1rem;">
                                {{ $initiales }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold" style="color:#033f1f;">
                                    {{ $nomAuteur }}
                                </div>
                                <div class="small text-muted">
                                    <i class="ri-time-line me-1"></i>
                                    Publié
                                    @if ($datePub)
                                        le {{ $datePub->format('d/m/Y à H:i') }}
                                        <span class="mx-1">•</span>
                                        {{ $datePub->locale('fr')->diffForHumans() }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Titre --}}
                        <div class="card-body pb-0">
                            <h1 class="fw-bold mb-2" style="color:#033f1f; font-size:1.6rem; line-height:1.3;">
                                {{ $actualite->titre }}
                            </h1>
                        </div>

                        {{-- Média --}}
                        @if ($actualite->image)
                            <div class="mt-3">
                                @if ($isImage)
                                    <img src="{{ Storage::url($actualite->image) }}"
                                         alt="{{ $actualite->titre }}"
                                         class="w-100"
                                         style="max-height:600px; object-fit:cover;">
                                @elseif ($isVideo)
                                    <video controls class="w-100" style="background:#000; max-height:600px;">
                                        <source src="{{ Storage::url($actualite->image) }}" type="video/{{ $ext }}">
                                    </video>
                                @elseif ($isPdf)
                                    <div class="px-4">
                                        <iframe src="{{ Storage::url($actualite->image) }}"
                                                class="w-100 rounded border"
                                                style="height:550px;">
                                            Votre navigateur ne supporte pas l'affichage intégré des PDF.
                                        </iframe>
                                        <div class="text-center mt-2">
                                            <a href="{{ Storage::url($actualite->image) }}"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-success rounded-pill px-3">
                                                <i class="ri-external-link-line"></i> Ouvrir le PDF dans un nouvel onglet
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- Contenu --}}
                        <div class="card-body">
                            <div class="lh-lg" style="color:#334155; font-size:1rem;">
                                {!! nl2br(e($actualite->contenu)) !!}
                            </div>

                            {{-- Document joint --}}
                            @if (!empty($actualite->fichier_joint))
                                <div class="mt-4 p-3 rounded-3 d-flex align-items-center gap-3"
                                     style="background: rgba(4,109,56,0.06); border-left: 4px solid #046d38;">
                                    <i class="ri-file-pdf-2-line" style="font-size:2rem; color:#dc3545;"></i>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold" style="color:#033f1f;">Document joint</div>
                                        <div class="small text-muted">Téléchargez le document associé à cette actualité.</div>
                                    </div>
                                    <a href="{{ route('actualites.document', $actualite->id) }}"
                                       class="btn btn-success rounded-pill px-3">
                                        <i class="ri-download-2-line"></i> Télécharger
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- Barre d'actions --}}
                        <div class="card-body pt-0">
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">

                                <div class="d-flex gap-2 flex-wrap">

                                    {{-- LIKE (formulaire classique, comme tu avais) --}}
                                    <form action="{{ route('actualites.like', $actualite->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-sm rounded-pill px-3 {{ $dejaLike ? 'btn-danger' : 'btn-outline-danger' }}">
                                            <i class="ri-heart-{{ $dejaLike ? 'fill' : 'line' }} me-1"></i>
                                            {{ $dejaLike ? 'Je n\'aime plus' : 'J\'aime' }}
                                            <span class="ms-1">({{ $actualite->likes->count() }})</span>
                                        </button>
                                    </form>

                                    {{-- SCROLL VERS COMMENTAIRES --}}
                                    <a href="#commentaires" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                        <i class="ri-chat-3-line me-1"></i> Commenter
                                    </a>

                                    {{-- PARTAGER --}}
                                    <button type="button"
                                            class="btn btn-sm btn-outline-success rounded-pill px-3"
                                            onclick="copierLien(this)">
                                        <i class="ri-share-line me-1"></i> Partager
                                    </button>

                                </div>

                                <div class="small text-muted">
                                    <i class="ri-eye-line me-1"></i>
                                    {{ $actualite->vues_count ?? 0 }} vue(s)
                                </div>

                            </div>
                        </div>

                    </article>

                    {{-- ====================================================
                         SECTION COMMENTAIRES
                    ==================================================== --}}
                    <section id="commentaires" class="mt-4">

                        <div class="card border-0 shadow-lg rounded-4 overflow-hidden animate__animated animate__fadeIn">
                            <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                                <h5 class="fw-bold mb-0" style="color:#033f1f;">
                                    <i class="ri-chat-3-line" style="color:#046d38;"></i>
                                    Commentaires
                                    <span class="badge rounded-pill ms-2"
                                          style="background: rgba(4,109,56,0.1); color:#046d38;">
                                        {{ $actualite->commentaires->count() }}
                                    </span>
                                </h5>
                            </div>

                            <div class="card-body p-4">

                                {{-- FORMULAIRE NOUVEAU COMMENTAIRE --}}
                                @auth
                                    <form action="{{ route('actualites.commentaires.store', $actualite->id) }}"
                                          method="POST"
                                          class="mb-4">
                                        @csrf

                                        <div class="d-flex gap-3">
                                            @php
                                                $userAgent = auth()->user()->agent;
                                                $userInitiales = strtoupper(
                                                    substr($userAgent->nom ?? 'Y', 0, 1) .
                                                    substr($userAgent->prenom ?? 'A', 0, 1)
                                                );
                                            @endphp
                                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                                 style="width:42px; height:42px;
                                                        background: linear-gradient(135deg, #033f1f 0%, #046d38 100%);
                                                        color:#b5e48c; font-weight:700; font-size:.9rem;">
                                                {{ $userInitiales }}
                                            </div>

                                            <div class="flex-grow-1">
                                                <textarea name="contenu"
                                                          rows="3"
                                                          class="form-control rounded-3 @error('contenu') is-invalid @enderror"
                                                          placeholder="Écrivez un commentaire..."
                                                          maxlength="1000"
                                                          required>{{ old('contenu') }}</textarea>
                                                @error('contenu')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror

                                                <div class="d-flex justify-content-end mt-2">
                                                    <button type="submit"
                                                            class="btn btn-success rounded-pill px-4">
                                                        <i class="ri-send-plane-line me-1"></i> Publier
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                @else
                                    <div class="alert alert-secondary rounded-3 mb-4 text-center">
                                        <i class="ri-lock-line me-1"></i>
                                        <a href="{{ route('login') }}" class="fw-bold">Connectez-vous</a>
                                        pour laisser un commentaire.
                                    </div>
                                @endauth

                                {{-- LISTE DES COMMENTAIRES --}}
                                <div class="d-flex flex-column gap-3">
                                    @forelse ($actualite->commentaires as $commentaire)
                                        @php
                                            $cNom = trim(
                                                ($commentaire->auteur->nom ?? '') . ' ' .
                                                ($commentaire->auteur->prenoms ?? $commentaire->auteur->prenom ?? '')
                                            );
                                            if ($cNom === '') $cNom = 'Utilisateur';

                                            $cInit = strtoupper(substr($commentaire->auteur->nom ?? 'U', 0, 1));

                                            $isMine = auth()->check() && $commentaire->user_id === auth()->id();
                                            $isRhAdmin = auth()->check() && auth()->user()->hasRole(['rh', 'admin']);
                                            $canDelete = $isMine || $isRhAdmin;
                                        @endphp

                                        <div class="d-flex gap-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                                 style="width:40px; height:40px;
                                                        background: {{ $isMine ? 'linear-gradient(135deg, #F9B233 0%, #e09d20 100%)' : '#f1f5f9' }};
                                                        color: {{ $isMine ? '#033f1f' : '#64748b' }};
                                                        font-weight:700; font-size:.85rem;">
                                                {{ $cInit }}
                                            </div>

                                            <div class="flex-grow-1 min-w-0">
                                                <div class="p-3 rounded-3" style="background:#f8fafc;">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <div class="fw-bold" style="color:#033f1f; font-size:.9rem;">
                                                            {{ $cNom }}
                                                            @if ($isMine)
                                                                <span class="badge rounded-pill ms-1"
                                                                      style="background:#F9B233; color:#033f1f; font-size:.6rem;">
                                                                    Vous
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="small text-muted" style="font-size:.72rem;">
                                                            {{ $commentaire->created_at->diffForHumans() }}
                                                        </div>
                                                    </div>
                                                    <div class="text-muted small" style="line-height:1.6;">
                                                        {!! nl2br(e($commentaire->contenu)) !!}
                                                    </div>
                                                </div>

                                                @if ($canDelete)
                                                    <div class="mt-1">
                                                        <form action="{{ route('actualites.commentaires.destroy', $commentaire->id) }}"
                                                              method="POST"
                                                              class="d-inline"
                                                              onsubmit="return confirm('Supprimer ce commentaire ?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="btn btn-link p-0 text-danger text-decoration-none small">
                                                                <i class="ri-delete-bin-line"></i> Supprimer
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-4">
                                            <i class="ri-chat-off-line" style="font-size:3rem; color:#cbd5e1;"></i>
                                            <p class="text-muted small mb-0 mt-2">
                                                Aucun commentaire pour le moment.<br>
                                                Soyez le premier à réagir !
                                            </p>
                                        </div>
                                    @endforelse
                                </div>

                            </div>
                        </div>

                    </section>

                </div>

                {{-- ====================================================
                     COLONNE LATÉRALE
                ==================================================== --}}
                <div class="col-lg-4">

                    {{-- INFOS AUTEUR --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-3 animate__animated animate__fadeIn">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                 style="width:70px; height:70px;
                                        background: linear-gradient(135deg, #033f1f 0%, #046d38 100%);
                                        color:#b5e48c; font-weight:800; font-size:1.5rem;">
                                {{ $initiales }}
                            </div>
                            <h6 class="fw-bold mb-1" style="color:#033f1f;">
                                {{ $nomAuteur }}
                            </h6>
                            <p class="small text-muted mb-0">
                                Publié le
                                {{ $datePub ? $datePub->format('d/m/Y') : '—' }}
                            </p>
                        </div>
                    </div>

                    {{-- STATS --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-3 animate__animated animate__fadeIn">
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-3" style="color:#033f1f;">
                                <i class="ri-bar-chart-line"></i> Statistiques
                            </h6>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted">
                                    <i class="ri-heart-line text-danger me-1"></i> J'aime
                                </span>
                                <span class="fw-bold" style="color:#033f1f;">
                                    {{ $actualite->likes->count() }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted">
                                    <i class="ri-chat-3-line text-success me-1"></i> Commentaires
                                </span>
                                <span class="fw-bold" style="color:#033f1f;">
                                    {{ $actualite->commentaires->count() }}
                                </span>
                            </div>
                            @if (isset($actualite->vues_count))
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-muted">
                                        <i class="ri-eye-line me-1"></i> Vues
                                    </span>
                                    <span class="fw-bold" style="color:#033f1f;">{{ $actualite->vues_count }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- AUTRES ACTUALITÉS --}}
                    @if (isset($autresActualites) && $autresActualites->count() > 0)
                        <div class="card border-0 shadow-sm rounded-4 mb-3 animate__animated animate__fadeIn">
                            <div class="card-body p-3">
                                <h6 class="fw-bold mb-3" style="color:#033f1f;">
                                    <i class="ri-newspaper-line" style="color:#046d38;"></i> À lire aussi
                                </h6>

                                <div class="d-flex flex-column gap-3">
                                    @foreach ($autresActualites->take(4) as $autre)
                                        <a href="{{ route('actualites.show', $autre) }}"
                                           class="text-decoration-none d-flex gap-2 shortcut-link p-1 rounded-3">
                                            @php
                                                $extA = strtolower(pathinfo($autre->image ?? '', PATHINFO_EXTENSION));
                                                $isImgA = in_array($extA, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                            @endphp

                                            @if ($isImgA)
                                                <img src="{{ Storage::url($autre->image) }}"
                                                     alt="{{ $autre->titre }}"
                                                     class="rounded-3 flex-shrink-0"
                                                     style="width:60px; height:60px; object-fit:cover;">
                                            @else
                                                <div class="rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center"
                                                     style="width:60px; height:60px;
                                                            background: linear-gradient(135deg, #033f1f 0%, #046d38 100%);">
                                                    <i class="ri-newspaper-line" style="color:#b5e48c; font-size:1.5rem;"></i>
                                                </div>
                                            @endif

                                            <div class="flex-grow-1 min-w-0">
                                                <div class="fw-bold small text-truncate-2"
                                                     style="color:#033f1f; line-height:1.3;">
                                                    {{ Str::limit($autre->titre, 60) }}
                                                </div>
                                                <div class="text-muted" style="font-size:.7rem;">
                                                    {{ $autre->date_publication ? \Carbon\Carbon::parse($autre->date_publication)->format('d/m/Y') : '—' }}
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- RETOUR --}}
                    <a href="{{ route('actualites.index') }}"
                       class="btn btn-outline-success rounded-pill w-100">
                        <i class="ri-arrow-left-line me-1"></i> Retour aux actualités
                    </a>

                </div>

            </div>

        </div>
    </div>

    {{-- ============================================================
         CSS SCOPÉ
    ============================================================ --}}
    <style>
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

        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        textarea.form-control:focus {
            border-color: #046d38;
            box-shadow: 0 0 0 .2rem rgba(4, 109, 56, .15);
        }
    </style>

    <script>
        window.copierLien = function (btn) {
            const url = window.location.href;

            if (navigator.clipboard?.writeText) {
                navigator.clipboard.writeText(url).then(() => {
                    const original = btn.innerHTML;
                    btn.innerHTML = '<i class="ri-check-line me-1"></i> Lien copié !';
                    setTimeout(() => { btn.innerHTML = original; }, 1800);
                });
            } else {
                prompt('Copiez ce lien :', url);
            }
        };
    </script>

@endsection
