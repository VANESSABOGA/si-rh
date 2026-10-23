<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BarometreStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class BarometreAdminController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->get('barometre_admin_authenticated')) {
            return redirect()->route('barometre.admin.dashboard');
        }

        return view('barometre.admin.login');
    }

    public function login(Request $request)
    {
        $request->validate(['password' => 'required|string']);

        $key = 'barometre-admin-login:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'password' => "Trop de tentatives. Réessayez dans {$seconds} secondes.",
            ]);
        }

        $hash = config('barometre.admin_password_hash');

        if (! $hash || ! Hash::check($request->input('password'), $hash)) {
            RateLimiter::hit($key, 60);

            return back()->withErrors(['password' => 'Mot de passe incorrect.']);
        }

        RateLimiter::clear($key);

        $request->session()->regenerate();
        $request->session()->put('barometre_admin_authenticated', true);

        return redirect()->route('barometre.admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('barometre_admin_authenticated');
        $request->session()->regenerateToken();

        return redirect()->route('barometre.admin.login');
    }

    public function dashboard()
    {
        return view('barometre.admin.dashboard', [
            'steps' => config('barometre.steps'),
            'kpiDefs' => config('barometre.kpi_defs'),
        ]);
    }

    /**
     * Données brutes consommées par le JS du tableau de bord (filtres,
     * statistiques, export). Protégée par le middleware barometre.admin.
     */
    public function apiResponses(BarometreStorage $storage)
    {
        return response()->json(['results' => $storage->all()]);
    }

    public function exportJson(BarometreStorage $storage)
    {
        $data = $storage->all();

        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, 'barometre-yako-reponses.json', ['Content-Type' => 'application/json']);
    }
}
