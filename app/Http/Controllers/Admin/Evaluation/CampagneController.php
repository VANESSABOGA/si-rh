<?php

namespace App\Http\Controllers\Admin\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\Evaluation\Campagne;
use App\Services\Evaluation\CampagneService;
use App\Services\Evaluation\ReferentielService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Campagnes d'objectifs et d'évaluation (une par exercice).
 * Préparation (modifiable) → Ouverte (paramètres figés, RG-03) → Clôturée.
 */
class CampagneController extends Controller
{
    public function __construct(private CampagneService $campagnes, private ReferentielService $referentiels)
    {
    }

    public function index(): View
    {
        return view('evaluations.admin.campagnes.index', [
            'campagnes' => Campagne::orderByDesc('exercice')->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        $exercice = now()->month >= 10 ? now()->year + 1 : now()->year;

        return view('evaluations.admin.campagnes.form', [
            'campagne' => new Campagne([
                'exercice'                 => $exercice,
                'libelle'                  => "Campagne {$exercice}",
                'date_ouverture_objectifs' => "{$exercice}-02-01",
                'date_cloture_objectifs'   => "{$exercice}-02-28",
                'date_ouverture_eval'      => "{$exercice}-12-01",
                'date_cloture_eval'        => ($exercice + 1) . '-01-31',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $campagne = Campagne::create($this->valider($request) + ['statut' => Campagne::PREPARATION]);

        return redirect()->route('admin.evaluations.campagnes.show', $campagne)
            ->with('success', "{$campagne->libelle} créée. Vérifiez les contrôles avant de l'ouvrir.");
    }

    public function show(Campagne $campagne): View
    {
        return view('evaluations.admin.campagnes.show', [
            'campagne'  => $campagne,
            'controles' => $campagne->estModifiable() ? $this->referentiels->controles($campagne->exercice) : [],
        ]);
    }

    public function edit(Campagne $campagne): View|RedirectResponse
    {
        if (! $campagne->estModifiable()) {
            return redirect()->route('admin.evaluations.campagnes.show', $campagne)
                ->with('error', 'Une campagne ouverte ou clôturée ne peut plus être modifiée.');
        }

        return view('evaluations.admin.campagnes.form', ['campagne' => $campagne]);
    }

    public function update(Request $request, Campagne $campagne): RedirectResponse
    {
        if (! $campagne->estModifiable()) {
            return back()->with('error', 'Une campagne ouverte ou clôturée ne peut plus être modifiée.');
        }

        $campagne->update($this->valider($request));

        return redirect()->route('admin.evaluations.campagnes.show', $campagne)->with('success', 'Campagne enregistrée.');
    }

    public function destroy(Campagne $campagne): RedirectResponse
    {
        if (! $campagne->estModifiable()) {
            return back()->with('error', 'Seule une campagne en préparation peut être supprimée.');
        }

        $campagne->delete();

        return redirect()->route('admin.evaluations.campagnes.index')->with('success', 'Campagne supprimée.');
    }

    public function ouvrir(Request $request, Campagne $campagne): RedirectResponse
    {
        $this->campagnes->ouvrir($campagne, $request->user());

        return redirect()->route('admin.evaluations.campagnes.show', $campagne)
            ->with('success', "{$campagne->libelle} est ouverte : ses paramètres sont désormais figés.");
    }

    public function cloturer(Request $request, Campagne $campagne): RedirectResponse
    {
        $this->campagnes->cloturer($campagne, $request->user());

        return redirect()->route('admin.evaluations.campagnes.show', $campagne)
            ->with('success', "{$campagne->libelle} est clôturée.");
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'exercice'                 => ['required', 'integer', 'min:2020', 'max:2100'],
            'libelle'                  => ['required', 'string', 'max:255'],
            'date_ouverture_objectifs' => ['required', 'date'],
            'date_cloture_objectifs'   => ['required', 'date', 'after_or_equal:date_ouverture_objectifs'],
            'date_ouverture_eval'      => ['required', 'date', 'after:date_ouverture_objectifs'],
            'date_cloture_eval'        => ['required', 'date', 'after_or_equal:date_ouverture_eval'],
        ], [], [
            'date_ouverture_objectifs' => "date d'ouverture de la fixation des objectifs",
            'date_cloture_objectifs'   => 'date de clôture de la fixation des objectifs',
            'date_ouverture_eval'      => "date d'ouverture de l'évaluation",
            'date_cloture_eval'        => "date de clôture de l'évaluation",
        ]);
    }
}
