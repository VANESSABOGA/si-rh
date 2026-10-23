<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHabiliteConflitInteret
{
    public function handle(Request $request, Closure $next): Response
    {
        $agent = $request->user()?->agent;
        $matricules = config('conflit_interet.matricules', []);

        if (!$agent || !in_array($agent->matricule, $matricules, true)) {
            abort(403, "Accès réservé aux agents habilités aux conflits d'intérêt.");
        }

        return $next($request);
    }
}
