<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/png" />

    <!-- Core Plugins CSS -->
    <link href="{{ asset('assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" />

    <!-- Bootstrap & App CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">

    <title>{{ $title ?? 'Gestion RH - YAKO AFRICA' }}</title>

    @php
        $themeColor = $codeCouleur ?? 'green';

        $bgColor = match ($themeColor) {
            'gold' => 'rgba(249, 178, 51, 0.08)',
            'green' => 'rgba(3, 63, 31, 0.05)',
            default => $themeColor,
        };
    @endphp

    <style>
        :root {
            --yako-green: #033f1f;
            --yako-green-dark: #012411;
            --yako-gold: #F9B233;
            --yako-bg-dynamic: {{ $bgColor }};
        }

        body {
            background-color: var(--yako-bg-dynamic);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.3s ease;
        }

        .wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ===== STRUCTURE A DEUX COLONNES (BANNER + CONTENT) ===== */
        .layout-wrapper {
            display: flex;
            flex: 1;
            width: 100%;
        }

        /* Sidebar Banner Image */
        .layout-sidebar-banner {
            width: 320px;
            min-width: 320px;
            background: url("{{ asset($sidebarImage ?? 'assets/images/sidebar-banner.jpg') }}") center/cover no-repeat;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 30px 20px;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.05);
        }

        .layout-sidebar-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(3, 63, 31, 0.2) 0%, rgba(1, 36, 17, 0.85) 100%);
            z-index: 1;
        }

        .banner-content {
            position: relative;
            z-index: 2;
            color: #ffffff;
        }

        /* Zone de contenu principal */
        .layout-main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .page-wrapper {
            flex-grow: 1;
            padding: 20px;
            margin-left: 0 !important;
        }

        /* ===== FOOTER CORRECTIF ===== */
        .page-footer {
            position: static !important;
            left: auto !important;
            bottom: auto !important;
            width: 100% !important;
            background-color: var(--yako-green) !important;
            color: #ffffff !important;
            text-align: center;
            padding: 12px 20px;
            margin-top: auto;
            z-index: 10;
        }

        /* ===== COMPOSANTS PROFILE & UI ===== */
        .profile-hero-cover {
            height: 140px;
            background: linear-gradient(135deg, var(--yako-green-dark) 0%, var(--yako-green) 50%, var(--yako-gold) 100%);
            border-radius: 1rem 1rem 0 0;
        }

        .profile-avatar-wrap {
            margin-top: -65px;
        }

        .profile-avatar {
            width: 130px;
            height: 130px;
            border: 4px solid #ffffff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            background-color: #ffffff;
        }

        .btn-gold {
            background-color: var(--yako-gold);
            border-color: var(--yako-gold);
            color: var(--yako-green-dark);
            font-weight: 600;
        }

        .btn-gold:hover {
            background-color: #e09d20;
            color: #ffffff;
        }

        /* ===== HEADER YAKO AFRICA ===== */
        .top-header {
            background-color: var(--yako-green, #033f1f);
            padding: 8px 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .bg-white-10 {
            background-color: rgba(255, 255, 255, 0.12);
        }

        .bg-white-10:focus {
            background-color: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            box-shadow: none;
        }

        .search-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .fs-7 {
            font-size: 0.875rem;
        }

        .fs-8 {
            font-size: 0.75rem;
        }

        .max-width-400 {
            max-width: 400px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991.98px) {
            .layout-wrapper {
                flex-direction: column;
            }

            .layout-sidebar-banner {
                width: 100%;
                min-width: 100%;
                height: 180px;
            }

            .profile-hero-cover {
                height: 110px;
            }

            .profile-avatar {
                width: 100px;
                height: 100px;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">

        {{-- Header global --}}
        <header class="top-header">
            <nav class="navbar navbar-expand gap-3 align-items-center">

                {{-- Bouton Toggle --}}
                <div class="toggle-icon fs-4 text-white cursor-pointer" id="sidebarToggle">
                    <i class='bx bx-menu'></i>
                </div>

                {{-- Logo & Marque --}}
                <div class="d-flex align-items-center gap-2 me-auto">
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
                        <img src="{{ asset('assets/images/logo-yako.png') }}" class="logo-icon" alt="Yako Africa"
                            height="36">
                        <span class="logo-text ms-2 d-none d-sm-inline-block fw-bold text-white fs-5"
                            style="letter-spacing: 0.5px;">
                            YAKO AFRICA
                        </span>
                    </a>
                </div>

                {{-- Barre de recherche --}}
                <div class="search-bar flex-grow-1 max-width-400 d-none d-md-block px-3">
                    <div class="position-relative">
                        <input type="text"
                            class="form-control search-control rounded-pill ps-5 bg-white-10 text-white border-0"
                            placeholder="Rechercher un agent, document..." hidden>
                        <span class="position-absolute top-50 translate-middle-y ms-3 text-white-50">
                            <i class='bx bx-search fs-5 ' hidden></i>
                        </span>
                    </div>
                </div>

                {{-- Menu Droite (Notifications & Profil) --}}
                <div class="top-right-menu ms-auto">
                    <ul class="navbar-nav align-items-center gap-2">

                        {{-- Section Notifications --}}
                        @include('partials.notifications-cloche', ['boutonClasse' => 'btn btn-outline-light border-0'])

                        {{-- Séparateur --}}
                        <div class="vr bg-white opacity-25 d-none d-sm-block" style="height: 24px;"></div>

                        @php
                            $currentUser = Auth::user();
                            $agent = $currentUser ? $currentUser->agent : null;

                            $nomAffichage = $agent ? $agent->nom : 'ADMIN';
                            $prenomAffichage = $agent ? $agent->prenom : 'RH';

                            if ($currentUser && $currentUser->type === 'RH') {
                                $nomAffichage = 'ADMIN';
                                $prenomAffichage = 'RH';
                            }

                            $matricule = $agent->matricule ?? 'default';
                            $photoPath = public_path("assets/images/agents/IMG_{$matricule}.JPG");
                            $photoUrl = asset("assets/images/agents/IMG_{$matricule}.JPG");
                            $photoExiste = file_exists($photoPath);

                            $initiales = strtoupper(
                                Str::substr($nomAffichage, 0, 1) . Str::substr($prenomAffichage, 0, 1),
                            );
                        @endphp

                        {{-- Profil Utilisateur --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle dropdown-toggle-nocaret d-flex align-items-center gap-2"
                                href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="rounded-circle d-flex align-items-center justify-content-center bg-light shadow-sm"
                                    style="width: 40px; height: 40px; overflow: hidden; position: relative;">
                                    @if ($photoExiste)
                                        <img src="{{ $photoUrl }}" alt="Photo" class="rounded-circle img-fluid"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <span class="text-primary fw-bold">{{ $initiales }}</span>
                                    @endif
                                </div>

                                <div class="user-info d-none d-md-block text-start">
                                    <p class="user-name mb-0 text-white fw-semibold lh-1 fs-7">
                                        {{ $nomAffichage . ' ' . $prenomAffichage }}
                                    </p>
                                    <small class="user-designation text-white-50 fs-8">
                                        <p class="designattion mb-0">
                                            {{ $currentUser ? $currentUser->getRoleNames()->first() ?? 'Utilisateur' : 'Invité' }}
                                        </p>
                                    </small>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                            <i class="bx bx-log-out-circle fs-5"></i>Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>

                    </ul>
                </div>
            </nav>
        </header>

        {{-- Structure principale --}}
        <div class="layout-wrapper">

            {{-- Image latérale dynamique --}}
            <aside class="layout-sidebar-banner">
                <div class="banner-content">
                    <span class="badge bg-warning text-dark mb-2 fw-bold">YAKO AFRICA</span>
                    <h5 class="fw-bold text-white mb-1">Espace RH & Agent</h5>
                    <p class="small text-white-50 mb-0">Accédez à l'ensemble de vos démarches et informations
                        personnelles.</p>
                </div>
            </aside>

            {{-- Zone de contenu dynamique --}}
            <main class="layout-main-content">
                <div class="page-wrapper">
                    @yield('content')
                </div>
            </main>

        </div>

        {{-- Footer principal --}}
        <footer class="page-footer">
            <p class="mb-0 small">Copyright © Yako Africa 2025 | Tous droits réservés</p>
        </footer>

    </div>

    <!-- Scripts JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>

    @stack('scripts')
</body>

</html>
