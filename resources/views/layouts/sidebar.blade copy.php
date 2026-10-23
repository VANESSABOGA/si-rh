<div class="sidebar-wrapper" style="background-color: #033f1f; color: white!important;" data-simplebar="true">

    {{-- ============================================================
         HEADER
    ============================================================ --}}
    <div class="sidebar-header d-flex align-items-center justify-content-between px-3">
        <div>
            <a href="https://www.yakoafricassur.com">
                <img src="{{ asset('assets/images/logo-yako.png') }}" width="60" class="logo-icon" alt="Logo Yako">
            </a>
        </div>
        <div>
            <h4 class="logo-text text-success fw-bold mb-0" style="font-size: 16px;">SI-RH</h4>
        </div>
        <div class="toggle-icon ms-auto">
            <i class='bx bx-menu'></i>
        </div>
    </div>

    {{-- ============================================================
         NAVIGATION
    ============================================================ --}}
    <ul class="metismenu" id="menu">

        {{-- ACCUEIL (commun à tous) --}}
        <li class="menu-label">Accueil</li>
        <li>
            <a href="{{ route('dashboard') }}">
                <div class="parent-icon"><i class="bx bx-home text-white"></i></div>
                <div class="menu-title" style="color:#fff">Tableau de bord</div>
            </a>
        </li>

        @php
            $user = Auth::user();
            $agent = $user?->agent;
        @endphp

        {{-- ============================================================
             ESPACE ADMIN
        ============================================================ --}}
        @if ($user->hasRole('admin'))
            <li class="menu-label">Administration</li>

            <li>
                <a href="{{ route('list_agents') }}">
                    <div class="parent-icon"><i class="bx bx-group text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Liste des agents</div>
                </a>
            </li>

            <li>
                <a href="{{ route('nouvel_agent') }}">
                    <div class="parent-icon"><i class="bx bx-user-plus text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Nouvel agent</div>
                </a>
            </li>

            <li>
                <a href="{{ route('admins.carrieres') }}">
                    <div class="parent-icon"><i class="bx bx-briefcase text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Carrière agent</div>
                </a>
            </li>

            <li class="menu-label">Conformité</li>
            <li>
                <a href="{{ route('admin.conflits.index') }}">
                    <div class="parent-icon"><i class="bx bx-shield-quarter text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Conflits d'intérêts</div>
                </a>
            </li>

            <li class="menu-label">Congés — Administration</li>
            <li>
                <a href="{{ route('admin.conges.index') }}">
                    <div class="parent-icon"><i class="bx bx-calendar-check text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Demandes de congés</div>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.conges.soldes') }}">
                    <div class="parent-icon"><i class="bx bx-wallet text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Soldes de congés</div>
                </a>
            </li>

            <li class="menu-label">Demandes RH</li>
            <li>
                <a href="{{ route('mes-demandes-rh.index') }}">
                    <div class="parent-icon"><i class="bx bx-file text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Toutes les demandes</div>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.demandes-rh.liste') }}">
                    <div class="parent-icon"><i class="bx bx-list-check text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Traitement RH</div>
                </a>
            </li>

            <li class="menu-label">Mon espace</li>
            <li>
                <a href="{{ route('mes-demandes-rh.create') }}">
                    <div class="parent-icon"><i class="bx bx-plus-circle text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Nouvelle demande RH</div>
                </a>
            </li>
            <li>
                <a href="{{ route('conges.index') }}">
                    <div class="parent-icon"><i class="bx bx-calendar text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Mes congés</div>
                </a>
            </li>

            <li class="menu-label">Paramétrage</li>
            <li>
                <a href="{{ route('parametres.index') }}">
                    <div class="parent-icon"><i class="bx bx-cog text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Paramètres</div>
                </a>
            </li>
            <li>
                <a href="{{ route('parametres.modules.index') }}">
                    <div class="parent-icon"><i class="bx bx-grid-alt text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Modules</div>
                </a>
            </li>

            {{-- ============================================================
             ESPACE RH
        ============================================================ --}}
        @elseif ($user->hasRole('rh'))
            <li class="menu-label">Gestion RH</li>

            <li>
                <a href="{{ route('list_agents') }}">
                    <div class="parent-icon"><i class="bx bx-group text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Agents</div>
                </a>
            </li>

            <li>
                <a href="{{ route('nouvel_agent') }}">
                    <div class="parent-icon"><i class="bx bx-user-plus text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Nouvel agent</div>
                </a>
            </li>

            <li>
                <a href="{{ route('admins.carrieres') }}">
                    <div class="parent-icon"><i class="bx bx-briefcase text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Carrière</div>
                </a>
            </li>



            <li class="menu-label">Congés — RH</li>
            <li>
                <a href="{{ route('admin.conges.index') }}">
                    <div class="parent-icon"><i class="bx bx-calendar-check text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Demandes de congés</div>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.conges.soldes') }}">
                    <div class="parent-icon"><i class="bx bx-wallet text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Soldes de congés</div>
                </a>
            </li>

            <li class="menu-label">Demandes RH</li>
            <li>
                <a href="{{ route('mes-demandes-rh.liste-demandes') }}">
                    <div class="parent-icon"><i class="bx bx-file text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Demandes RH</div>
                </a>
            </li>

            <li class="menu-label">Actualites</li>
            <li>
                <a href="{{ route('actualites.index') }}">
                    <div class="parent-icon"><i class="bx bx-file text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Actualites RH</div>
                </a>
            </li>

            <li>
                <a href="{{ route('actualites.create') }}">
                    <div class="parent-icon"><i class="bx bx-file text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Nouvelle Actualites</div>
                </a>
            </li>

            <li class="menu-label">Paramètres</li>
            <li>
                <a href="{{ route('parametres.index') }}">
                    <div class="parent-icon"><i class="bx bx-cog text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Paramètres</div>
                </a>
            </li>


            <li class="menu-label">Conformité</li>
            <li>
                <a href="{{ route('admin.conflits.index') }}">
                    <div class="parent-icon"><i class="bx bx-shield-quarter text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Conflits d'intérêts</div>
                </a>
            </li>


            <li class="menu-label">Mon espace</li>
            <li>
                <a href="{{ route('mes-demandes-rh.index') }}">
                    <div class="parent-icon"><i class="bx bx-file text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Mes demandes</div>
                </a>
            </li>
            <li>
                <a href="{{ route('mes-demandes-rh.create') }}">
                    <div class="parent-icon"><i class="bx bx-plus-circle text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Nouvelle demande RH</div>
                </a>
            </li>
            <li>
                <a href="{{ route('conges.index') }}">
                    <div class="parent-icon"><i class="bx bx-calendar text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Mes congés</div>
                </a>
            </li>


            {{-- ============================================================
             ESPACE SUPERVISEUR
        ============================================================ --}}
        @elseif ($user->hasRole('superviseur'))
            <li class="menu-label">Supervision</li>

            <li>
                <a href="{{ route('list_agents') }}">
                    <div class="parent-icon"><i class="bx bx-group text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Équipe</div>
                </a>
            </li>

            <li class="menu-label">Validation</li>
            <li>
                <a href="{{ route('conges.validation-n1.index') }}">
                    <div class="parent-icon"><i class="bx bx-check-shield text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Congés à valider</div>
                </a>
            </li>

            <li class="menu-label">Mon espace</li>
            <li>
                <a href="{{ route('conges.index') }}">
                    <div class="parent-icon"><i class="bx bx-calendar text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Mes congés</div>
                </a>
            </li>
            <li>
                <a href="{{ route('mes-demandes-rh.index') }}">
                    <div class="parent-icon"><i class="bx bx-file text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Mes demandes RH</div>
                </a>
            </li>

            {{-- ============================================================
             ESPACE N+1 (manager direct) — ATTENTION au nom du rôle !
        ============================================================ --}}
        @elseif ($user->hasRole('n1') || $user->hasRole('n+1'))
            <li class="menu-label">Mon espace</li>

            <li>
                <a href="{{ route('ficheAgent') }}">
                    <div class="parent-icon"><i class="bx bx-id-card text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Ma fiche</div>
                </a>
            </li>
            <li>
                <a href="{{ route('conges.index') }}">
                    <div class="parent-icon"><i class="bx bx-calendar text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Mes congés</div>
                </a>
            </li>
            <li>

                <a href="{{ route('conges.mon-equipe.index') }}">
                    <div class="parent-icon"><i class="bx bx-group text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Équipe</div>
                </a>
            </li>

            <li>

                <a href="{{ route('conges.mon-equipe.organigramme') }}">
                    <div class="parent-icon"><i class="bx bx-group text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Organigramme</div>
                </a>
            </li>

            <li>
                <a href="{{ route('mes-demandes-rh.index') }}">
                    <div class="parent-icon"><i class="bx bx-file text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Mes demandes RH</div>
                </a>
            </li>

            <li class="menu-label">Espace Manager</li>
            <li>
                <a href="{{ route('conges.validation-n1.index') }}">
                    <div class="parent-icon"><i class="bx bx-check-shield text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Congés à valider</div>
                </a>
            </li>

            {{-- ============================================================
             ESPACE AGENT (par défaut)
        ============================================================ --}}
        @else
            <li class="menu-label">Mon espace</li>
            <li>
                <a href="{{ route('ficheAgent') }}">
                    <div class="parent-icon"><i class="bx bx-id-card text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Ma fiche</div>
                </a>
            </li>

            <li class="menu-label">Mes congés</li>
            <li>
                <a href="{{ route('conges.index') }}">
                    <div class="parent-icon"><i class="bx bx-calendar text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Mes demandes de congé</div>
                </a>
            </li>
            <li>
                <a href="{{ route('conges.create') }}">
                    <div class="parent-icon"><i class="bx bx-calendar-plus text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Nouvelle demande de congé</div>
                </a>
            </li>

            <li class="menu-label">Mes demandes RH</li>
            <li>
                <a href="{{ route('mes-demandes-rh.index') }}">
                    <div class="parent-icon"><i class="bx bx-file text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Mes demandes</div>
                </a>
            </li>
            <li>
                <a href="{{ route('mes-demandes-rh.create') }}">
                    <div class="parent-icon"><i class="bx bx-plus-circle text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Nouvelle demande RH</div>
                </a>
            </li>

            <li class="menu-label">Conformité</li>
            <li>
                <a href="{{ route('conflits.index') }}">
                    <div class="parent-icon"><i class="bx bx-shield-quarter text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Mes conflits d'intérêts</div>
                </a>
            </li>
        @endif

        {{-- ============================================================
             COMMUN — Bibliothèque
        ============================================================ --}}
        <li class="menu-label">Ressources</li>
        <li>
            <a href="{{ route('bibliotheque.index') }}">
                <div class="parent-icon"><i class="bx bx-book-content text-white"></i></div>
                <div class="menu-title" style="color:#fff">Bibliothèque</div>
            </a>
        </li>

        {{-- @can('voir-organigramme') --}}
            <li>
                <a href="{{ route('organigramme.moi') }}">
                    <i class="bx bx-sitemap"></i> Organigramme
                </a>
            </li>
        {{-- @endcan --}}

        {{-- ============================================================
             DÉCONNEXION
        ============================================================ --}}

        <li class="menu-label">Session</li>
        <li>
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <div class="parent-icon"><i class="bx bx-log-out-circle text-danger"></i></div>
                <div class="menu-title text-danger">Déconnexion</div>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>

    </ul>
</div>
