<?php

namespace App\Http\Controllers\Admin\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Evaluation\Campagne;
use App\Models\Evaluation\Fiche;
use App\Services\Evaluation\FicheAcces;
use App\Services\Evaluation\EvaluationService;
use App\Services\Evaluation\FicheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Suivi RH des fiches d'une campagne (lot 2). */
class FicheAdminController extends Controller
{
    public function __construct(private FicheService $service, private FicheAcces $acces)
    {
    }

    public function index(Request $request, Campagne $campagne): View
    {
        abort_if($campagne->statut === Campagne::PREPARATION, 404);

        $toutes = $campagne->fiches()->with('evaluateur')->withCount('objectifs')->orderBy('nom_complet')->get();
        $fiches = $toutes
            ->when($request->filled('statut'), fn ($c) => $c->where('statut', $request->statut))
            ->when($request->filled('direction'), fn ($c) => $c->where('direction', $request->direction))
            ->when($request->boolean('sans_evaluateur'), fn ($c) => $c->whereNull('evaluateur_id'))
            ->when($request->filled('q'), fn ($c) => $c->filter(fn ($f) => str_contains(mb_strtolower($f->nom_complet . ' ' . $f->matricule), mb_strtolower($request->q))));

        $presents = $toutes->pluck('agent_id')->map(fn ($id) => (int) $id)->all();
        $manquants = $campagne->statut === Campagne::OUVERTE
            ? $this->service->population()->reject(fn ($a) => in_array((int) $a->id, $presents, true))->values()
            : collect();

        return view('evaluations.admin.fiches.index', [
            'campagne'   => $campagne,
            'fiches'     => $fiches->values(),
            'compteurs'  => $toutes->countBy('statut'),
            'total'      => $toutes->count(),
            'sansEval'   => $toutes->whereNull('evaluateur_id')->count(),
            'directions' => $toutes->pluck('direction')->filter()->unique()->sort()->values(),
            'manquants'  => $manquants,
            'enRetard'   => $campagne->date_cloture_objectifs->isPast() ? $toutes->whereIn('statut', [Fiche::OBJ_BROUILLON, Fiche::OBJ_SOUMIS])->count() : 0,
        ]);
    }

    public function generer(Request $request, Campagne $campagne): RedirectResponse
    {
        abort_unless($campagne->statut === Campagne::OUVERTE, 404);
        $r = $this->service->genererFiches($campagne, $request->user());

        return back()->with('success', $r['creees'] ? "{$r['creees']} fiche(s) créée(s)." : 'Aucune fiche à créer : tous les collaborateurs ont déjà leur fiche.');
    }

    /** Étape 5 du workflow sans attendre la date prévue (ou pour reprendre des fiches validées en retard). */
    public function ouvrirEvaluation(Request $request, Campagne $campagne, EvaluationService $evaluations): RedirectResponse
    {
        abort_unless($campagne->statut === Campagne::OUVERTE, 404);
        $n = $evaluations->ouvrirEvaluation($campagne, $request->user());

        return back()->with('success', $n ? "{$n} fiche(s) passée(s) en autoévaluation. Les collaborateurs ont été prévenus." : "Aucune fiche aux objectifs validés n'attend l'ouverture de l'évaluation.");
    }

    public function evaluateur(Request $request, Fiche $fiche): RedirectResponse
    {
        abort_unless($this->acces->peutGerer($request->user(), $fiche), 403);
        $data = $request->validate([
            'evaluateur_id' => ['nullable', 'integer', 'exists:agents,id'],
            'motif'         => ['nullable', 'string', 'max:500'],
        ]);
        $this->service->changerEvaluateur($fiche, $data['evaluateur_id'] ? Agent::find($data['evaluateur_id']) : null, $request->user(), $data['motif'] ?? null);

        return back()->with('success', "Évaluateur de {$fiche->nom_complet} mis à jour.");
    }

    public function rouvrir(Request $request, Fiche $fiche): RedirectResponse
    {
        abort_unless($this->acces->peutGerer($request->user(), $fiche), 403);
        $data = $request->validate(['motif' => ['required', 'string', 'min:5', 'max:2000']], [], ['motif' => 'motif']);
        $this->service->rouvrir($fiche, $request->user(), $data['motif']);

        return back()->with('success', "La fiche de {$fiche->nom_complet} est de nouveau en saisie.");
    }
}
