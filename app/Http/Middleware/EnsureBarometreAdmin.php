<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBarometreAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('barometre_admin_authenticated')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Non autorisé.'], 401);
            }

            return redirect()->route('barometre.admin.login');
        }

        return $next($request);
    }
}
