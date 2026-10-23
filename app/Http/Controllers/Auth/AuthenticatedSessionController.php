<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Mapping rôle => nom de route du dashboard correspondant.
     * Un utilisateur peut avoir plusieurs rôles : on prend le premier
     * qui matche dans l'ordre de priorité défini ici.
     */

    // SAVERH12102026
    // private const DASHBOARD_ROUTE_PAR_ROLE = [
    //     'admin'       => 'dashboard.admin',
    //     'rh'          => 'dashboard.rh',
    //     'superviseur' => 'dashboard.superviseur',
    //     'n1'          => 'dashboard.n1',
    //     'agent'       => 'dashboard.agent',
    // ];

    private const DASHBOARD_ROUTE_PAR_ROLE = [
        'admin'       => 'dashboard',
        'rh'          => 'dashboard',
        'superviseur' => 'dashboard',
        'n1'          => 'dashboard',
        'agent'       => 'dashboard',
    ];

    /**
     * Route de secours si l'utilisateur n'a aucun rôle reconnu.
     */

    // SAVERH12102026
    // private const DASHBOARD_ROUTE_PAR_DEFAUT = 'dashboard.agent';

    private const DASHBOARD_ROUTE_PAR_DEFAUT = 'dashboard';
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        $this->tracerConnexionAgent($user);

        // Si l'agent n'est pas encore "verifié" (1ère connexion / profil
        // incomplet / Code de Déontologie non signé), on l'envoie
        // directement sur le parcours d'onboarding plutôt que sur son
        // dashboard habituel.
        $agent = $user->agent;

        if ($agent && !$agent->verifier) {
            $route = $agent->profilComplet() ? 'onboarding.deontologie' : 'onboarding.profil';

            return redirect()->route($route);
        }

        return redirect()->intended(
            route($this->dashboardRouteForUser($user))
        );
    }

    /**
     * Met à jour agents.first_connexion (si vide) et agents.last_connexion.
     */
    private function tracerConnexionAgent(User $user): void
    {
        $agent = $user->agent;

        if (!$agent) {
            return;
        }

        if (is_null($agent->first_connexion)) {
            $agent->first_connexion = now();
        }

        $agent->last_connexion = now();
        $agent->save();
    }

    /**
     * Détermine la route de dashboard à utiliser en fonction du
     * (premier) rôle de l'utilisateur connecté.
     */
    private function dashboardRouteForUser(User $user): string
    {
        foreach (self::DASHBOARD_ROUTE_PAR_ROLE as $role => $route) {
            if ($user->hasRole($role)) {
                return $route;
            }
        }

        return self::DASHBOARD_ROUTE_PAR_DEFAUT;
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
