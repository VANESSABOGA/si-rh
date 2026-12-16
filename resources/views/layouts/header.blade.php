<header>
    <div class="topbar d-flex align-items-center">
        <nav class="navbar navbar-expand gap-3">
            <div class="mobile-toggle-menu"><i class='bx bx-menu'></i>
            </div>

            {{-- <div class="position-relative search-bar d-lg-block d-none" data-bs-toggle="modal" hidden   data-bs-target="#SearchModal">
                <input class="form-control px-5" disabled type="search" placeholder="Rechercher">
                <span class="position-absolute top-50 search-show ms-3 translate-middle-y start-0 top-50 fs-5"><i
                        class='bx bx-search'></i></span>
            </div> --}}


            <div class="top-menu ms-auto">

                <ul class="navbar-nav align-items-center gap-1">


                    <li class="nav-item dark-mode d-none d-sm-flex" data-bs-toggle="dark-mode">
                        <a class="nav-link dark-mode-icon" href="{{ route('qui-sommes-nous') }}"><img
                                src="{{ asset('assets/images/favicon.png') }}" alt="Logo"
                                style="width: 30px; height: 30px;">
                            <span class="ms-2"></span>
                        </a>
                    </li>

                    <li class="nav-item dark-mode d-none d-sm-flex" data-bs-toggle="dark-mode">
                        <a class="nav-link nav-pill" href="{{ route('bibliotheque.index') }}">
                            <i class='bx bx-book-content'></i>
                            <span></span>
                        </a>
                    </li>



                    {{-- Notifications --}}
                    @include('partials.notifications-cloche')
                </ul>
            </div>

            {{-- Bloc utilisateur --}}
            <div class="user-box dropdown px-3">
                @php
                    // Variables locales : ne jamais modifier le modèle Agent ici
                    // (il est partagé avec le reste de la page).
                    $utilisateur = Auth::user();
                    $agentConnecte = $utilisateur->agent;
                    $nomAffiche = $agentConnecte
                        ? trim($agentConnecte->prenom . ' ' . $agentConnecte->nom)
                        : $utilisateur->name;
                    $matricule = $agentConnecte?->matricule;
                    $photoExiste = $matricule && file_exists(public_path("assets/images/agents/IMG_{$matricule}.JPG"));
                    $photoUrl = $matricule ? asset("assets/images/agents/IMG_{$matricule}.JPG") : null;
                    $initiales = $agentConnecte
                        ? strtoupper(Str::substr($agentConnecte->prenom, 0, 1) . Str::substr($agentConnecte->nom, 0, 1))
                        : strtoupper(Str::substr($utilisateur->name, 0, 2));
                    $libellesRoles = [
                        'admin' => 'Administrateur', 'rh' => 'Ressources humaines', 'n1' => 'Responsable',
                        'manager' => 'Directeur', 'conformite' => 'Conformité', 'agent' => 'Collaborateur',
                        'direction' => 'Direction', 'dg' => 'Direction générale', 'superviseur' => 'Superviseur',
                    ];
                    $role = $utilisateur->getRoleNames()->first();
                    $libelleRole = $libellesRoles[$role] ?? ($role ? ucfirst($role) : 'Collaborateur');
                @endphp

                <a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret"
                    href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">

                    {{-- Photo de profil ou initiales --}}
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-light shadow-sm"
                        style="width: 40px; height: 40px; overflow: hidden; position: relative;">
                        @if ($photoExiste)
                            <img src="{{ $photoUrl }}" alt="Photo de {{ $nomAffiche }}"
                                class="rounded-circle img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <span class="fw-bold" style="color:#033f1f">{{ $initiales }}</span>
                        @endif
                    </div>

                    <div class="user-info">
                        <p class="user-name mb-0">{{ $nomAffiche }}</p>
                        <p class="designattion mb-0">{{ $libelleRole }}</p>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item d-flex align-items-center" href="{{ route('ficheAgent') }}"><i
                                class="bx bx-user fs-5"></i><span>Ma fiche</span></a>
                    </li>
                    <li><a class="dropdown-item d-flex align-items-center" href="{{ route('conflits.index') }}"><i
                                class="bx bx-check-shield fs-5"></i><span>Mes déclarations de conflits d'intérêts</span></a>

                    </li>
                    <li><a class="dropdown-item d-flex align-items-center" href="{{ route('dashboard') }}"><i
                                class="bx bx-home-circle fs-5"></i><span>Tableau de bord</span></a>
                    </li>
                    <li>
                        <div class="dropdown-divider mb-0"></div>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <button type="submit"
                                class="dropdown-item d-flex align-items-center border-0 bg-transparent w-100 text-start">
                                <i class="bx bx-log-out-circle"></i><span class="ms-2">Déconnexion</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>
