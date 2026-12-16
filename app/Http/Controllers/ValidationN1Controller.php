<?php

namespace App\Http\Controllers;

use App\Enums\StatutDemandeConge;
use App\Http\Requests\RejeterCongeRequest;
use App\Http\Requests\ValiderCongeRequest;
use App\Models\Agent;
use App\Models\DemandeConge;
use App\Models\TypeConge;
use App\Services\CongeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ValidationN1Controller extends Controller
{
    public function __construct(private readonly CongeService $service) {}

    private function agentConnecte(): Agent
    {
        $agent = Auth::user()?->agent;
        if (! $agent) abort(403, "Aucun agent associé à ce compte.");
        return $agent;
    }

    /**
     * Demandes à valider par le N+1 connecté.
     */
    public function index2(): View
    {

        $n1 = $this->agentConnecte();

        // Récupère les IDs des agents dont je suis le N+1
        $idsSubordonnes = Agent::query()
            ->whereHas('affectationActuelle', function ($q) use ($n1) {
                $q->where('superieur_id', $n1->id)
                    ->where('statut', 'actif');
            })
            ->pluck('id');

        // dd($idsSubordonnes);

        $demandes = DemandeConge::query()
            ->with(['agent', 'typeConge'])
            ->whereIn('agent_id', $idsSubordonnes)
            ->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)
            ->orderBy('date_debut')
            ->paginate(20);


        return view('conges.validation-n1.index', compact('demandes'));
    }

    public function index(Request $request): View
    {
        $n1 = $this->agentConnecte();

        // ============================================================
        // CAS 1 : consultation d'un agent spécifique (?agent=58)
        // ============================================================
        if ($request->filled('agent')) {
            $agentId = $request->integer('agent');
            $agent   = Agent::with([
                'affectationActuelle.direction',
                'affectationActuelle.poste',
            ])->findOrFail($agentId);

            // Toutes les demandes de cet agent (avec filtres éventuels)
            $query = DemandeConge::query()
                ->with(['typeConge', 'manager', 'rh'])
                ->where('agent_id', $agentId)
                ->orderByDesc('created_at');

            if ($request->filled('statut')) {
                $query->where('statut', $request->input('statut'));
            }

            if ($request->filled('type')) {
                $query->where('type_conge_id', $request->integer('type'));
            }

            if ($request->filled('annee')) {
                $query->whereYear('date_debut', $request->integer('annee'));
            }

            $demandes = $query->paginate(20)->withQueryString();

            // KPI par type de congé
            $kpisParType = $this->kpisParType($agentId);

            // Totaux globaux
            $kpisGlobaux = $this->kpisGlobaux($agentId);

            $types = TypeConge::where('actif', true)->orderBy('libelle')->get();

            return view('conges.validation-n1.index', [
                'mode'         => 'agent',
                'agent'        => $agent,
                'demandes'     => $demandes,
                'kpisParType'  => $kpisParType,
                'kpisGlobaux'  => $kpisGlobaux,
                'types'        => $types,
                'filters'      => $request->only(['statut', 'type', 'annee']),
                'demandesEnAttente' => 0,
            ]);
        }

        // ============================================================
        // CAS 2 : validation standard (mes subordonnés)
        // ============================================================
        $idsSubordonnes = Agent::query()
            ->whereHas('affectationActuelle', function ($q) use ($n1) {
                $q->where('superieur_id', $n1->id)
                    ->where('statut', 'actif');
            })
            ->pluck('id');

        $demandes = DemandeConge::query()
            ->with(['agent', 'typeConge'])
            ->whereIn('agent_id', $idsSubordonnes)
            ->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)
            ->orderBy('date_debut')
            ->paginate(20);

        $demandesEnAttente = $demandes->total();

        return view('conges.validation-n1.index', [
            'mode'         => 'validation',
            'demandes'     => $demandes,
            'demandesEnAttente' => $demandesEnAttente,
            'filters'      => [],
        ]);
    }


    /**
     * Détail pour le N+1.
     */
    public function show(DemandeConge $demande): View
    {
        $this->authorize('voirCommeN1', $demande);

        $demande->load(['agent', 'typeConge', 'manager', 'rh']);

        return view('conges.validation-n1.show', compact('demande'));
    }

    /**
     * Validation N+1.
     */
    public function valider(ValiderCongeRequest $request, DemandeConge $demande): RedirectResponse
    {
        $this->authorize('validerN1', $demande);

        $n1 = $this->agentConnecte();
        $this->service->validerN1($demande, $n1, $request->input('commentaire'));

        return redirect()
            ->route('conges.validation-n1.index')
            ->with('success', 'Demande validée. Elle est transmise aux RH pour validation finale.');
    }

    /**
     * Rejet N+1.
     */
    public function rejeter(RejeterCongeRequest $request, DemandeConge $demande): RedirectResponse
    {
        $this->authorize('rejeterN1', $demande);

        $n1 = $this->agentConnecte();
        $this->service->rejeter(
            $demande,
            $n1,
            $request->input('motif_rejet'),
            parN1: true
        );

        return redirect()
            ->route('conges.validation-n1.index')
            ->with('success', 'Demande rejetée.');
    }

    /**
     * KPI par type de congé pour un agent donné.
     */
    private function kpisParType(int $agentId)
    {
        $types = TypeConge::where('actif', true)->orderBy('libelle')->get();

        return $types->map(function ($type) use ($agentId) {
            $base = DemandeConge::query()
                ->where('agent_id', $agentId)
                ->where('type_conge_id', $type->id);

            return [
                'id'         => $type->id,
                'code'       => $type->code,
                'libelle'    => $type->libelle,
                'total'      => (clone $base)->count(),
                'en_attente' => (clone $base)->whereIn('statut', [
                    StatutDemandeConge::EN_ATTENTE_N1->value,
                    StatutDemandeConge::VALIDEE_N1->value,
                ])->count(),
                'validees'   => (clone $base)->where('statut', StatutDemandeConge::VALIDEE_RH->value)->count(),
                'rejetees'   => (clone $base)->whereIn('statut', [
                    StatutDemandeConge::REJETEE_N1->value,
                    StatutDemandeConge::REJETEE_RH->value,
                ])->count(),
                'jours_total'      => (clone $base)->sum('nb_jours'),
                'jours_valides'    => (clone $base)->where('statut', StatutDemandeConge::VALIDEE_RH->value)->sum('nb_jours'),
            ];
        })->filter(fn($k) => $k['total'] > 0)->values();
    }

    /**
     * KPI globaux pour un agent donné.
     */
    private function kpisGlobaux(int $agentId): array
    {
        $base = DemandeConge::query()->where('agent_id', $agentId);

        return [
            'total'     => (clone $base)->count(),
            'attente'   => (clone $base)->whereIn('statut', [
                StatutDemandeConge::EN_ATTENTE_N1->value,
                StatutDemandeConge::VALIDEE_N1->value,
            ])->count(),
            'validees'  => (clone $base)->where('statut', StatutDemandeConge::VALIDEE_RH->value)->count(),
            'rejetees'  => (clone $base)->whereIn('statut', [
                StatutDemandeConge::REJETEE_N1->value,
                StatutDemandeConge::REJETEE_RH->value,
            ])->count(),
            'jours_total'   => (clone $base)->sum('nb_jours'),
            'jours_valides' => (clone $base)->where('statut', StatutDemandeConge::VALIDEE_RH->value)->sum('nb_jours'),
        ];
    }
}
