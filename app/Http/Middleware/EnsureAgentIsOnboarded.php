<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * EnsureAgentIsOnboarded
 * -----------------------------------------------------------------
 * A la toute première connexion d'un agent (agents.verifier = 0),
 * ce middleware le redirige de force vers le parcours d'onboarding :
 *   1) Mise à jour de son profil (coordonnées, contact d'urgence...)
 *   2) Signature électronique du Code de Déontologie
 *
 * Tant que ces deux étapes ne sont pas validées, l'agent ne peut
 * accéder à aucune autre page protégée de l'application (dashboard,
 * congés, etc.). Une fois les deux étapes terminées, on repasse
 * agents.verifier à 1 et l'agent retrouve un accès normal.
 *
 * Cf. CDC SI-RH Yako Africa - Mod. F "Onboarding Digital".
 */
class EnsureAgentIsOnboarded
{
    /**
     * Routes toujours accessibles, même pendant l'onboarding forcé
     * (le parcours d'onboarding lui-même + la déconnexion).
     */
    private const ROUTES_EXCLUES = [
        'onboarding.profil',
        'onboarding.profil.update',
        'onboarding.deontologie',
        'onboarding.deontologie.sign',
        'logout',
    ];

    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        $agent = $user->agent;

        // Un compte sans fiche agent rattachée (ex: admin technique) n'est pas concerné.
        if (!$agent) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();

        if (in_array($routeName, self::ROUTES_EXCLUES, true)) {
            return $next($request);
        }

        if (!$agent->verifier) {
            // On dirige l'agent vers l'étape qu'il lui reste à accomplir.
            if (!$agent->profilComplet()) {
                return redirect()->route('onboarding.profil')
                    ->with('info', 'Merci de compléter votre profil avant de continuer.');
            }

            return redirect()->route('onboarding.deontologie')
                ->with('info', 'Merci de lire et signer le Code de Déontologie pour finaliser votre inscription.');
        }

        return $next($request);
    }
}
