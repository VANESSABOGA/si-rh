<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrganigrammeController extends Controller
{
    /**
     * Organigramme restreint à mon entourage direct (moi + mon N+1 + mes collègues).
     */
    public function monEquipe(): View
    {
        $agent = Auth::user()?->agent;
        abort_if(!$agent, 403);

        // Mon N+1
        $monSuperieur = $agent->affectationActuelle?->superieur;

        // Mes collègues = agents qui ont le même supérieur que moi
        $mesCollegues = collect();
        if ($monSuperieur) {
            $mesCollegues = Agent::query()
                ->whereHas('affectationActuelle', function ($q) use ($monSuperieur) {
                    $q->where('agent_affectations.superieur_id', $monSuperieur->id)
                        ->where('agent_affectations.statut', 'actif')
                        ->where('agent_affectations.agent_id', '!=', Auth::user()->agent->id);
                })
                ->with(['affectationActuelle.poste', 'affectationActuelle.direction'])
                ->orderBy('nom')
                ->get();
        }

        return view('organigramme.mon-equipe', [
            'moi'          => $agent,
            'monSuperieur' => $monSuperieur,
            'mesCollegues' => $mesCollegues,
        ]);
    }

    /**
     * Organigramme de mon service (tous les agents de mon service).
     */
    public function monService():View
    {
        $agent = Auth::user()?->agent;
        abort_if(!$agent, 403);

        $serviceId = $agent->affectationActuelle?->service_id;
        abort_if(!$serviceId, 403, "Aucun service associé.");

        $agents = Agent::query()
            ->whereHas('affectationActuelle', function ($q) use ($serviceId) {
                $q->where('service_id', $serviceId)
                    ->where('statut', 'actif');
            })
            ->with([
                'affectationActuelle.service',
                'affectationActuelle.poste',
                'affectationActuelle.superieur',
            ])
            ->orderBy('nom')
            ->get();

        // Organiser en arbre : par supérieur
        $arbre = $this->construireArbre($agents);

        return view('organigramme.par-perimetre', [
            'titre'  => 'Mon service',
            'sousTitre' => $agent->affectationActuelle?->service?->libelle,
            'arbre'  => $arbre,
            'agents' => $agents,
        ]);

// return
// response()->json([

// 'titre'  => 'Mon service',
//             'sousTitre' => $agent->affectationActuelle?->service?->libelle,
//             'arbre'  => $arbre,
//             'agents' => $agents,
// ]);
    }

    /**
     * Organigramme de ma direction (tous les agents de ma direction).
     */
    public function maDirection(): View
    {
        $agent = Auth::user()?->agent;
        abort_if(!$agent, 403);

        $directionId = $agent->affectationActuelle?->direction_id;
        abort_if(!$directionId, 403, "Aucune direction associée.");

        $agents = Agent::query()
            ->whereHas('affectationActuelle', function ($q) use ($directionId) {
                $q->where('direction_id', $directionId)
                    ->where('statut', 'actif');
            })
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.service',
                'affectationActuelle.poste',
                'affectationActuelle.superieur',
            ])
            ->orderBy('nom')
            ->get();

        $arbre = $this->construireArbre($agents);

        return view('organigramme.par-perimetre', [
            'titre'     => 'Ma direction',
            'sousTitre' => $agent->affectationActuelle?->direction?->libelle,
            'arbre'     => $arbre,
            'agents'    => $agents,
        ]);
    }

    /**
     * Construit un arbre hiérarchique depuis une collection plate.
     */
    private function construireArbre($agents)
    {
        // Grouper les agents par superieur_id
        $parSuperieur = $agents->groupBy(function ($a) {
            return (string) ($a->affectationActuelle?->superieur_id ?? 'root');
        });

        // Trouver les racines = agents sans supérieur dans la collection
        $idsPresents = $agents->pluck('id')->map(fn($id) => (string) $id)->toArray();
        $racines = $agents->filter(function ($a) use ($idsPresents) {
            $sup = (string) ($a->affectationActuelle?->superieur_id ?? '');
            return empty($sup) || !in_array($sup, $idsPresents);
        })->values();

        // Construire récursivement
        return $racines->map(function ($racine) use ($parSuperieur) {
            return [
                'agent'   => $racine,
                'enfants' => $this->recupererEnfants((string) $racine->id, $parSuperieur),
            ];
        });
    }

    private function recupererEnfants(string $agentId, $parSuperieur, int $profondeur = 0): array
    {
        if ($profondeur > 5 || !$parSuperieur->has($agentId)) {
            return [];
        }

        return $parSuperieur->get($agentId)->map(function ($enfant) use ($parSuperieur, $profondeur) {
            return [
                'agent'   => $enfant,
                'enfants' => $this->recupererEnfants((string) $enfant->id, $parSuperieur, $profondeur + 1),
            ];
        })->toArray();
    }
}
