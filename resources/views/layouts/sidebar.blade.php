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
        <div class="toggle-icon ms-auto" id="sidebar-toggle" style="cursor:pointer;">
            <i class='bx bx-menu'></i>
        </div>
    </div>

    @php
        $user = Auth::user();
        $agent = $user?->agent;
        $isAdmin = $user->hasRole('admin');
        $isRH = $user->hasRole('rh');
        $isSuperviseur = $user->hasRole('superviseur');
        $isConformite = $user->hasRole('conformite');
        $isDirection = $user->hasRole('direction') || $user->hasRole('dg');
        // Manager : rôle N+1 OU au moins un collaborateur rattaché dans l'organigramme
        $isManager = $user->hasRole('n1')
            || ($agent && \App\Models\AgentAffectation::where('superieur_id', $agent->id)
                ->where('agent_id', '!=', $agent->id)
                ->where('statut', 'actif')
                ->exists());
    @endphp

    <ul class="metismenu" id="menu">

        {{-- ============================================================
             ACCUEIL — lien simple (pas de sous-menu)
        ============================================================ --}}
        <li class="menu-label">Accueil</li>
        <li>
            <a href="{{ route('dashboard') }}">
                <div class="parent-icon"><i class="bx bx-home text-white"></i></div>
                <div class="menu-title" style="color:#fff">Tableau de bord</div>
            </a>
        </li>

        {{-- ============================================================
             MON ESPACE — REPLIABLE
        ============================================================ --}}
        <li>
            <a href="javascript:;" class="has-arrow" aria-expanded="false">
                <div class="parent-icon"><i class="bx bx-user-circle text-white"></i></div>
                <div class="menu-title" style="color:#fff">Mon espace</div>
            </a>
            <ul class="mm-collapse">
                <li>
                    <a href="{{ route('ficheAgent') }}">
                        <i class="bx bx-id-card"></i> Ma fiche
                    </a>
                </li>
                <li>
                    <a href="{{ route('profile.edit') }}">
                        <i class="bx bx-user-circle"></i> Mon profil
                    </a>
                </li>
            </ul>
        </li>

        {{-- ============================================================
             MES DEMANDES RH — REPLIABLE
        ============================================================ --}}
        <li>
            <a href="javascript:;" class="has-arrow" aria-expanded="false">
                <div class="parent-icon"><i class="bx bx-file text-white"></i></div>
                <div class="menu-title" style="color:#fff">Mes demandes RH</div>
            </a>
            <ul class="mm-collapse">
                <li>
                    <a href="{{ route('mes-demandes-rh.index') }}">
                        <i class="bx bx-list-ul"></i> Mes demandes
                    </a>
                </li>
                <li>
                    <a href="{{ route('mes-demandes-rh.create') }}">
                        <i class="bx bx-plus-circle"></i> Nouvelle demande RH
                    </a>
                </li>
            </ul>
        </li>

        {{-- ============================================================
             MES CONGÉS — REPLIABLE
        ============================================================ --}}
        <li>
            <a href="javascript:;" class="has-arrow" aria-expanded="false">
                <div class="parent-icon"><i class="bx bx-calendar text-white"></i></div>
                <div class="menu-title" style="color:#fff">Mes congés</div>
            </a>
            <ul class="mm-collapse">
                <li>
                    <a href="{{ route('conges.index') }}">
                        <i class="bx bx-calendar"></i> Mes demandes de congé
                    </a>
                </li>
                <li>
                    <a href="{{ route('conges.create') }}">
                        <i class="bx bx-calendar-plus"></i> Nouvelle demande de congé
                    </a>
                </li>
            </ul>
        </li>

        {{-- ============================================================
             CONFORMITÉ — REPLIABLE
        ============================================================ --}}
        <li>
            <a href="javascript:;" class="has-arrow" aria-expanded="false">
                <div class="parent-icon"><i class="bx bx-shield-quarter text-white"></i></div>
                <div class="menu-title" style="color:#fff">Conformité</div>
            </a>
            <ul class="mm-collapse">
                <li>
                    <a href="{{ route('conflits.index') }}">
                        <i class="bx bx-shield-quarter"></i> Mes conflits d'intérêts
                    </a>
                </li>

                @if ($isRH || $isAdmin || $isConformite)
                    <li>
                        <a href="{{ route('admin.conflits.index') }}">
                            <i class="bx bx-shield-check"></i> Administration conflits
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.conflits.campagnes.index') }}">
                            <i class="bx bx-megaphone"></i> Campagnes
                        </a>
                    </li>
                @endif
            </ul>
        </li>

        {{-- ============================================================
             VALIDATION — REPLIABLE (manager / superviseur uniquement)
        ============================================================ --}}
        @if ($isManager || $isSuperviseur)
            <li>
                <a href="javascript:;" class="has-arrow" aria-expanded="false">
                    <div class="parent-icon"><i class="bx bx-check-shield text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Validation</div>
                </a>
                <ul class="mm-collapse">
                    <li>
                        <a href="{{ route('conges.validation-n1.index') }}">
                            <i class="bx bx-check-shield"></i> Congés à valider
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- ============================================================
             MON ÉQUIPE — REPLIABLE (manager / superviseur uniquement)
        ============================================================ --}}
        @if ($isManager || $isSuperviseur)
            <li>
                <a href="javascript:;" class="has-arrow" aria-expanded="false">
                    <div class="parent-icon"><i class="bx bx-group text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Mon équipe</div>
                </a>
                <ul class="mm-collapse">
                    <li>
                        <a href="{{ route('conges.mon-equipe.index') }}">
                            <i class="bx bx-group"></i> Mon équipe
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('conges.mon-equipe.organigramme') }}">
                            <i class="bx bx-sitemap"></i> Organigramme équipe
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- ============================================================
             ORGANISATION — REPLIABLE
        ============================================================ --}}
        <li>
            <a href="javascript:;" class="has-arrow" aria-expanded="false">
                <div class="parent-icon"><i class="bx bx-sitemap text-white"></i></div>
                <div class="menu-title" style="color:#fff">Organisation</div>
            </a>
            <ul class="mm-collapse">
                <li>
                    <a href="{{ route('organigramme.moi') }}">
                        <i class="bx bx-sitemap"></i> Organigramme
                    </a>
                </li>
            </ul>
        </li>

        {{-- ============================================================
             RESSOURCES — REPLIABLE
        ============================================================ --}}
        <li>
            <a href="javascript:;" class="has-arrow" aria-expanded="false">
                <div class="parent-icon"><i class="bx bx-book-content text-white"></i></div>
                <div class="menu-title" style="color:#fff">Ressources</div>
            </a>
            <ul class="mm-collapse">
                <li>
                    <a href="{{ route('bibliotheque.index') }}">
                        <i class="bx bx-book-content"></i> Bibliothèque
                    </a>
                </li>
                <li>
                    <a href="{{ route('NouvelArrivant') }}">
                        <i class="bx bx-book-open"></i> Nouvel arrivant
                    </a>
                </li>
            </ul>
        </li>

        {{-- ============================================================
             COMMUNICATION — REPLIABLE
        ============================================================ --}}
        <li>
            <a href="javascript:;" class="has-arrow" aria-expanded="false">
                <div class="parent-icon"><i class="bx bx-news text-white"></i></div>
                <div class="menu-title" style="color:#fff">Communication</div>
            </a>
            <ul class="mm-collapse">
                <li>
                    <a href="{{ route('actualites.index') }}">
                        <i class="bx bx-news"></i> Actualités
                    </a>
                </li>
                @if ($isRH || $isAdmin || $isDirection)
                    <li>
                        <a href="{{ route('actualites.create') }}">
                            <i class="bx bx-edit"></i> Publier une actualité
                        </a>
                    </li>
                @endif
            </ul>
        </li>

        {{-- ============================================================
             RH — OPÉRATIONS — REPLIABLE (RH / Admin)
        ============================================================ --}}
        @if ($isRH || $isAdmin)
            <li>
                <a href="javascript:;" class="has-arrow" aria-expanded="false">
                    <div class="parent-icon"><i class="bx bx-briefcase text-white"></i></div>
                    <div class="menu-title" style="color:#fff">RH — Opérations</div>
                </a>
                <ul class="mm-collapse">
                    <li>
                        <a href="{{ route('nouvel_agent') }}">
                            <i class="bx bx-user-plus"></i> Nouvel agent (onboarding)
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('list_agents') }}">
                            <i class="bx bx-group"></i> Liste des agents
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admins.carrieres') }}">
                            <i class="bx bx-briefcase"></i> Carrières
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.demandes-rh.liste') }}">
                            <i class="bx bx-list-check"></i> Demandes RH à traiter
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.conges.index') }}">
                            <i class="bx bx-calendar-check"></i> Demandes de congés
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.conges.calendrier') }}">
                            <i class="bx bx-calendar"></i> Calendrier des congés
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.conges.soldes') }}">
                            <i class="bx bx-wallet"></i> Soldes de congés
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- ============================================================
             PERFORMANCE — OBJECTIFS & ÉVALUATION
             Tous : mes objectifs · N+1 : objectifs de l'équipe · RH / Admin : campagnes et paramètres
        ============================================================ --}}
        @php
            $estEvaluateur = $agent && \Illuminate\Support\Facades\Schema::hasTable('eval_fiches')
                && \App\Models\Evaluation\Fiche::where('evaluateur_id', $agent->id)->deLaCampagneOuverte()->exists();
        @endphp
        <li>
            <a href="javascript:;" class="has-arrow" aria-expanded="false">
                <div class="parent-icon"><i class="bx bx-target-lock text-white"></i></div>
                <div class="menu-title" style="color:#fff">Performance</div>
            </a>
            <ul class="mm-collapse">
                <li>
                    <a href="{{ route('evaluations.mes-objectifs') }}">
                        <i class="bx bx-bullseye"></i> Mes objectifs
                    </a>
                </li>
                @if ($isManager || $estEvaluateur)
                    <li>
                        <a href="{{ route('evaluations.equipe') }}">
                            <i class="bx bx-group"></i> Objectifs de l'équipe
                        </a>
                    </li>
                @endif
                @if ($isRH || $isAdmin)
                    <li>
                        <a href="{{ route('admin.evaluations.campagnes.index') }}">
                            <i class="bx bx-flag"></i> Campagnes d'évaluation
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.evaluations.parametres.index') }}">
                            <i class="bx bx-slider-alt"></i> Paramètres de l'évaluation
                        </a>
                    </li>
                @endif
            </ul>
        </li>

        {{-- ============================================================
             PARAMÉTRAGE — REPLIABLE (RH / Admin)
        ============================================================ --}}
        @if ($isRH || $isAdmin)
            <li>
                <a href="javascript:;" class="has-arrow" aria-expanded="false">
                    <div class="parent-icon"><i class="bx bx-cog text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Paramétrage</div>
                </a>
                <ul class="mm-collapse">
                    <li>
                        <a href="{{ route('parametres.index') }}">
                            <i class="bx bx-cog"></i> Paramètres
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('parametres.index') }}#directions">
                            <i class="bx bx-building"></i> Directions
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('parametres.index') }}#departements">
                            <i class="bx bx-buildings"></i> Départements
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('parametres.index') }}#services">
                            <i class="bx bx-network-chart"></i> Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('parametres.index') }}#postes">
                            <i class="bx bx-briefcase-alt"></i> Postes
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('parametres.modules.index') }}">
                            <i class="bx bx-grid-alt"></i> Modules
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- ============================================================
             ÉCOUTE COLLABORATEURS — REPLIABLE (RH / Admin)
        ============================================================ --}}
        @if ($isRH || $isAdmin)
            <li>
                <a href="javascript:;" class="has-arrow" aria-expanded="false">
                    <div class="parent-icon"><i class="bx bx-bar-chart-alt-2 text-white"></i></div>
                    <div class="menu-title" style="color:#fff">Écoute collaborateurs</div>
                </a>
                <ul class="mm-collapse">
                    <li>
                        <a href="{{ route('barometre.index') }}">
                            <i class="bx bx-bar-chart-alt-2"></i> Baromètre social
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('barometre.admin.dashboard') }}">
                            <i class="bx bx-pie-chart-alt"></i> Résultats baromètre
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- ============================================================
             SESSION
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
