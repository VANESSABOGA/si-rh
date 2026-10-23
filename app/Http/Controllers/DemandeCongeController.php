<?php

namespace App\Http\Controllers;

use App\Enums\StatutDemandeConge;
use App\Http\Requests\StoreDemandeCongeRequest;
use App\Models\Agent;
use App\Models\DemandeConge;
use App\Models\TypeConge;
use App\Services\CongeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DemandeCongeController extends Controller
{
    public function __construct(private readonly CongeService $service) {}

    private function agentConnecte(): Agent
    {
        $agent = Auth::user()?->agent;
        if (! $agent) abort(403, "Aucun agent associé à ce compte.");
        return $agent;
    }

    /**
     * Liste des demandes de l'agent connecté.
     */
    public function index(Request $request): View
    {
        $agent = $this->agentConnecte();

        $demandes = DemandeConge::query()
            ->with(['typeConge', 'manager', 'rh'])
            ->pourAgent($agent->id)
            ->orderByDesc('created_at')
            ->paginate(15);


// dd($demandes);
        return view('conges.index', compact('agent', 'demandes'));
    }

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        $agent = $this->agentConnecte();

        $types = TypeConge::where('actif', true)->orderBy('libelle')->get();

        return view('conges.create', compact('agent', 'types'));
    }

    /**
     * Enregistrement.
     */
    public function store(StoreDemandeCongeRequest $request): RedirectResponse
    {
        $agent = $this->agentConnecte();
        $type  = TypeConge::findOrFail($request->input('type_conge_id'));

        $data = $request->validated();

        // Upload pièce jointe si présente
        if ($request->hasFile('piece_jointe')) {
            $data['piece_jointe'] = $request->file('piece_jointe')
                ->store("conges/{$agent->id}/justificatifs", 'public');
        }

        $demande = $this->service->creer($agent, $type, $data);

        return redirect()
            ->route('conges.show', $demande)
            ->with('success', 'Votre demande a été soumise. Elle est en attente de validation par votre manager.');
    }

    /**
     * Détail.
     */
    public function show(DemandeConge $demande): View
    {
        $this->authorize('view', $demande);

        $demande->load(['agent', 'typeConge', 'manager', 'rh', 'rejetePar']);

        return view('conges.show', compact('demande'));
    }

    /**
     * Formulaire de modification (statut = EN_ATTENTE_N1 uniquement).
     */
    public function edit(DemandeConge $demande): View
    {
        $this->authorize('update', $demande);

        $agent = $this->agentConnecte();
        $types = TypeConge::where('actif', true)->orderBy('libelle')->get();

        return view('conges.edit', compact('agent', 'types', 'demande'));
    }

    /**
     * Mise à jour.
     */
    public function update(StoreDemandeCongeRequest $request, DemandeConge $demande): RedirectResponse
    {
        $this->authorize('update', $demande);

        $type = TypeConge::findOrFail($request->input('type_conge_id'));
        $data = $request->validated();

        // Recalcul complet
        $debut = \Carbon\Carbon::parse($data['date_debut']);
        $fin   = \Carbon\Carbon::parse($data['date_fin']);
        $nbJours = $this->service->calculerJoursOuvrables($debut, $fin, $type);
        $solde   = $this->service->soldePour($demande->agent, $type, $debut->year);

        $payload = [
            'type_conge_id'     => $type->id,
            'date_debut'        => $debut,
            'date_fin'          => $fin,
            'nb_jours'          => $nbJours,
            'depassement_solde' => $this->service->depasseSolde($solde, $nbJours),
            'solde_avant'       => $solde?->solde_restant,
            'motif'             => $data['motif'] ?? null,
        ];

        if ($request->hasFile('piece_jointe')) {
            // supprime l'ancienne
            if ($demande->piece_jointe) Storage::disk('public')->delete($demande->piece_jointe);
            $payload['piece_jointe'] = $request->file('piece_jointe')
                ->store("conges/{$demande->agent_id}/justificatifs", 'public');
        }

        $demande->update($payload);

        return redirect()
            ->route('conges.show', $demande)
            ->with('success', 'Votre demande a été mise à jour.');
    }

    /**
     * Annulation par l'agent.
     */
    public function annuler(Request $request, DemandeConge $demande): RedirectResponse
    {
        $this->authorize('annuler', $demande);

        $request->validate([
            'motif_annulation' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->service->annuler($demande, $request->input('motif_annulation'));

        return redirect()
            ->route('conges.show', $demande)
            ->with('success', 'Votre demande a été annulée.');
    }
}
