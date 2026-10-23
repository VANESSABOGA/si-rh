<?php

namespace App\Http\Controllers;

use App\Models\Actualites;
use App\Models\Agent;
use App\Models\Contrat;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $user  = Auth::user();
        $agent = $user?->agent;

        $moisActuel = (int) now()->month;
        $anneeActuelle = (int) now()->year;

        // ============================================================
        // 1. ACTUALITÉS
        // ============================================================
        $actualites = Actualites::with('auteur')
            ->withCount(['likes', 'commentaires'])
            ->orderByDesc('date_publication')
            ->limit(9)
            ->get();

        $aLaUne           = $actualites->first();
        $autresActualites = $actualites->skip(1)->values();

        // ============================================================
        // 2. PERSONNE DU JOUR (anniversaire de naissance aujourd'hui)
        // ============================================================
        $personneDuJour = Agent::query()
            ->whereNotNull('date_naissance')
            ->whereMonth('date_naissance', now()->month)
            ->whereDay('date_naissance', now()->day)
            ->where('statut', 'actif')
            ->with(['affectationActuelle.direction', 'affectationActuelle.poste'])
            ->first();

        if ($personneDuJour) {
            $personneDuJour->age = Carbon::parse($personneDuJour->date_naissance)->age;
        }

        // ============================================================
        // 3. ANNIVERSAIRES DE NAISSANCE DU MOIS
        // ============================================================
        $anniversairesDuMois = Agent::query()
            ->whereNotNull('date_naissance')
            ->whereMonth('date_naissance', $moisActuel)
            ->where('statut', 'actif')
            ->orderByRaw('DAY(date_naissance)')
            ->with(['affectationActuelle.direction'])
            ->get()
            ->map(function ($a) {
                $a->age         = Carbon::parse($a->date_naissance)->age;
                $a->date_anniv  = Carbon::parse($a->date_naissance)->day;
                return $a;
            });

        // ============================================================
        // 4. ANNIVERSAIRES DE TRAVAIL DU MOIS
        //    → on regarde les CONTRATS dont date_debut est dans le mois
        //      et qui ne sont PAS la 1ʳᵉ année (ancienneté ≥ 1 an)
        // ============================================================
        $annivTravail = Agent::query()
            ->where('statut', 'actif')
            ->whereHas('contrats', function ($q) use ($moisActuel) {
                $q->whereMonth('date_debut', $moisActuel)
                    ->whereYear('date_debut', '<', now()->year);
            })
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.poste',
                // On charge le contrat du mois pour calculer l'ancienneté
                'contrats' => function ($q) use ($moisActuel) {
                    $q->whereMonth('date_debut', $moisActuel)
                        ->orderBy('date_debut', 'asc');
                },
            ])
            ->get()
            ->map(function ($a) {
                $contratAncien = $a->contrats->first();
                $a->date_embauche = $contratAncien?->date_debut;
                $a->anciennete    = $contratAncien
                    ? Carbon::parse($contratAncien->date_debut)->diffInYears(now())
                    : 0;
                $a->jour_embauche = $contratAncien
                    ? Carbon::parse($contratAncien->date_debut)->day
                    : null;
                return $a;
            })
            ->filter(fn($a) => $a->anciennete >= 1)
            ->sortBy('jour_embauche')
            ->values();

        // ============================================================
        // 5. NOUVEAUX EMBAUCHÉS DU MOIS
        //    → contrats dont date_debut est dans le mois en cours
        // ============================================================
        $nouveauxEmbauches = Agent::query()
            ->where('statut', 'actif')
            ->whereHas('contrats', function ($q) use ($moisActuel, $anneeActuelle) {
                $q->whereMonth('date_debut', $moisActuel)
                    ->whereYear('date_debut', $anneeActuelle);
            })
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.poste',
                'contrats' => function ($q) use ($moisActuel, $anneeActuelle) {
                    $q->whereMonth('date_debut', $moisActuel)
                        ->whereYear('date_debut', $anneeActuelle)
                        ->orderByDesc('date_debut');
                },
            ])
            ->get()
            ->map(function ($a) {
                $a->date_embauche = $a->contrats->first()?->date_debut;
                return $a;
            })
            ->sortByDesc('date_embauche')
            ->values();

        // ============================================================
        // 6. STATS RAPIDES
        // ============================================================
        $stats = [
            'total_agents'  => Agent::where('statut', 'actif')->count(),
            'nouveaux_mois' => $nouveauxEmbauches->count(),
            'anniv_mois'    => $anniversairesDuMois->count(),
        ];

        return view('home', compact(
            'user',
            'agent',
            'aLaUne',
            'autresActualites',
            'personneDuJour',
            'anniversairesDuMois',
            'nouveauxEmbauches',
            'annivTravail',
            'stats'
        ));
    }


}
