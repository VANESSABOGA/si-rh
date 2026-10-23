@extends('layouts.main')

@section('content')

    <div class="page-content">
        <div class="container-fluid">

            {{-- ============================================================
                 HERO style "Bienvenue"
            ============================================================ --}}
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4 animate__animated animate__fadeIn">
                <div class="row g-0">
                    <div class="col-md-4 d-none d-md-block position-relative"
                        style="background-image: url('{{ asset('assets/images/experience.jpg') }}');
                                background-size: cover; background-position: center;">
                        <div class="h-100 w-100" style="background-color: rgba(3,63,31,0.5);"></div>
                    </div>
                    <div class="col-md-8">
                        <div class="card-body p-5">
                            <h1 class="fw-bold mb-3 animate__animated animate__fadeInDown" style="color:#033f1f;">
                                <i class="bx bx-news"></i>
                                Actualités
                            </h1>
                            <p class="lead text-muted mb-4 animate__animated animate__fadeInLeft">
                                Toute la vie de <strong>YAKO AFRICA ASSURANCES VIE</strong> :
                                annonces, événements, communications internes.
                            </p>
                            <p class="fs-6 lh-lg animate__animated animate__fadeInUp mb-4">
                                Retrouvez les publications des Ressources Humaines et de la Direction.
                                Réagissez, commentez et partagez avec vos collègues.
                            </p>

                            @can('creerActualite')
                                <a href="{{ route('actualites.create') }}"
                                    class="btn btn-success rounded-pill px-4 btn-hover-scale animate__animated animate__fadeInUp">
                                    <i class="bx bx-plus-circle"></i> Publier une actualité
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================================
                 MESSAGE SUCCÈS
            ============================================================ --}}
            @if (session('success'))
                <div class="alert alert-success rounded-4 border-0 shadow-sm animate__animated animate__fadeIn">
                    <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
                </div>
            @endif

            {{-- ============================================================
                 GRILLE DES ACTUALITÉS
            ============================================================ --}}
            @if ($actualites->isEmpty())
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden animate__animated animate__fadeIn">
                    <div class="card-body text-center py-5">
                        <i class="bx bx-news" style="font-size:4rem; color:#cbd5e1;"></i>
                        <h4 class="fw-bold mt-3 mb-2" style="color:#033f1f;">
                            Aucune actualité pour le moment
                        </h4>
                        <p class="text-muted mb-4">
                            Les communications internes apparaîtront ici dès leur publication.
                        </p>
                        @can('creerActualite')
                            <a href="{{ route('actualites.create') }}"
                                class="btn btn-success rounded-pill px-4 btn-hover-scale">
                                <i class="bx bx-plus-circle"></i> Publier la première actualité
                            </a>
                        @endcan
                    </div>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($actualites as $actualite)
                        @php
                            // On regarde d'abord l'image principale, sinon le fichier joint
                            $fichier = $actualite->image ?: $actualite->fichier_joint;

                            $ext = strtolower(pathinfo($fichier ?? '', PATHINFO_EXTENSION));
                            $isVideo = in_array($ext, ['mp4', 'mov', 'webm']);
                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            $isPdf = $ext === 'pdf';

                            $nomAuteur = trim(
                                ($actualite->auteur->nom ?? '') . ' ' . ($actualite->auteur->prenom ?? ''),
                            );
                            if ($nomAuteur === '') {
                                $nomAuteur = 'Yako Africa';
                            }

                            $datePub = '—';
                            if ($actualite->date_publication) {
                                try {
                                    $datePub = \Carbon\Carbon::parse($actualite->date_publication)->format(
                                        'd/m/Y à H:i',
                                    );
                                } catch (\Throwable $e) {
                                    $datePub = $actualite->date_publication;
                                }
                            }
                        @endphp

                        <div class="col-md-6 col-xl-4">
                            <div
                                class="card border-0 shadow-lg rounded-4 overflow-hidden h-100 btn-hover-scale animate__animated animate__fadeIn">

                                {{-- Image / Vidéo / PDF --}}
                                @if ($actualite->image)
                                    @if ($isVideo)
                                        <video class="card-img-top" controls
                                            style="height:200px; object-fit:cover; background:#000;">
                                            <source src="{{ asset('assets/actualites/' . $actualite->image) }}"
                                                type="video/{{ $ext }}">
                                        </video>
                                    @elseif ($isImage)
                                        <img src="{{ asset('assets/images/actualites/' . $actualite->image) }}"
                                            class="card-img-top" alt="{{ $actualite->titre }}"
                                            style="height:200px; object-fit:cover;">
                                    @endif
                                @elseif ($actualite->fichier_joint && $isPdf)
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="height:200px; background:linear-gradient(135deg, rgba(3,63,31,0.08) 0%, rgba(4,109,56,0.15) 100%);">
                                        <i class="bx bxs-file-pdf" style="font-size:4rem; color:#dc3545;"></i>
                                    </div>
                                @else
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="height:120px; background:linear-gradient(135deg, #033f1f 0%, #046d38 100%);">
                                        <i class="bx bx-news" style="font-size:3rem; color:#b5e48c;"></i>
                                    </div>
                                @endif

                                {{-- Corps --}}
                                <div class="card-body d-flex flex-column p-4">
                                    <h5 class="card-title fw-bold mb-2" style="color:#033f1f;">
                                        <a href="{{ route('actualites.show', $actualite) }}" class="text-decoration-none"
                                            style="color:#033f1f;">
                                            {{ $actualite->titre }}
                                        </a>
                                    </h5>

                                    <p class="text-muted small mb-3 flex-grow-1">
                                        {{ Str::limit(strip_tags($actualite->contenu), 120) }}
                                    </p>

                                    {{-- Auteur + date --}}
                                    <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
                                        <span>
                                            <i class="bx bx-user-circle me-1"></i>
                                            {{ $nomAuteur }}
                                        </span>
                                        <span>
                                            <i class="bx bx-time-five me-1"></i>
                                            {{ $datePub }}
                                        </span>
                                    </div>

                                    {{-- Stats + bouton --}}
                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                        <div class="d-flex gap-3 small text-muted">
                                            <span>
                                                <i class="bx bx-heart text-danger me-1"></i>
                                                {{ $actualite->likes_count ?? 0 }}
                                            </span>
                                            <span>
                                                <i class="bx bx-chat text-success me-1"></i>
                                                {{ $actualite->commentaires_count ?? 0 }}
                                            </span>
                                        </div>

                                        <a href="{{ route('actualites.show', $actualite) }}"
                                            class="btn btn-sm btn-success rounded-pill px-3">
                                            Lire <i class="bx bx-right-arrow-alt ms-1"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if ($actualites instanceof \Illuminate\Contracts\Pagination\Paginator && $actualites->hasPages())
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $actualites->links() }}
                    </div>
                @endif
            @endif

        </div>
    </div>

    {{-- ============================================================
         CSS SCOPÉ (cohérent avec ta page d'accueil)
    ============================================================ --}}
    <style>
        .btn-hover-scale {
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .btn-hover-scale:hover {
            transform: scale(1.03);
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

        .card-title a {
            transition: color .15s ease;
        }

        .card-title a:hover {
            color: #046d38 !important;
        }
    </style>

@endsection
