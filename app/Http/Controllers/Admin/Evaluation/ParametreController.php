<?php

namespace App\Http\Controllers\Admin\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\Evaluation\AxeStrategique;
use App\Models\Evaluation\Bareme;
use App\Models\Evaluation\Dimension;
use App\Models\Evaluation\ObjectifImpose;
use App\Models\Evaluation\Parametre;
use App\Models\Evaluation\SousDimension;
use App\Models\Evaluation\Tranche;
use App\Models\RangHierarchique;
use App\Services\Evaluation\ReferentielService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Paramètres du module Objectifs & Évaluation (onglet 1 du template DRT).
 * Les pondérations et poids se saisissent en pourcentage et sont stockés en fraction (0–1).
 * Une modification ne touche jamais une campagne déjà ouverte (copie figée, RG-03).
 */
class ParametreController extends Controller
{
    public function __construct(private ReferentielService $referentiels)
    {
    }

    public function index(Request $request): View
    {
        $exercice = (int) $request->query('exercice', AxeStrategique::max('exercice') ?: now()->year + 1);

        return view('evaluations.admin.parametres', [
            'exercice'   => $exercice,
            'controles'  => $this->referentiels->controles($exercice),
            'parametres' => Parametre::orderBy('id')->get(),
            'dimensions' => Dimension::orderBy('ordre')->with('sousDimensions')->get(),
            'bareme'     => Bareme::orderBy('note')->get(),
            'tranches'   => Tranche::orderBy('ordre')->get(),
            'axes'       => AxeStrategique::orderByDesc('exercice')->orderBy('code')->get(),
            'imposes'    => ObjectifImpose::with(['sousDimension', 'axeStrategique'])->orderBy('code')->get(),
            'sousDims'   => SousDimension::orderBy('ordre')->get(),
            'rangs'      => RangHierarchique::orderBy('niveau')->get(['id', 'code', 'libelle']),
            'noteMax'    => Parametre::valeur(Parametre::NOTE_MAX, 4),
        ]);
    }

    public function updateParametres(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'parametres'                => ['required', 'array'],
            'parametres.P_NOTE_MIN'     => ['required', 'integer', 'min:1', 'max:10'],
            'parametres.P_NOTE_MAX'     => ['required', 'integer', 'min:2', 'max:10', 'gt:parametres.P_NOTE_MIN'],
            'parametres.P_SEUIL_ECART'  => ['required', 'numeric', 'min:0', 'max:100'],
            'parametres.P_NB_OBJ_MIN'   => ['required', 'integer', 'min:1', 'max:10'],
            'parametres.P_NB_OBJ_MAX'   => ['required', 'integer', 'min:1', 'max:10', 'gte:parametres.P_NB_OBJ_MIN'],
        ], [], [
            'parametres.P_NOTE_MIN'    => 'note minimale',
            'parametres.P_NOTE_MAX'    => 'note maximale',
            'parametres.P_SEUIL_ECART' => "seuil d'alerte",
            'parametres.P_NB_OBJ_MIN'  => "nombre minimum d'objectifs",
            'parametres.P_NB_OBJ_MAX'  => "nombre maximum d'objectifs",
        ]);

        foreach ($v['parametres'] as $code => $valeur) {
            Parametre::where('code', $code)->update(['valeur' => $valeur]);
        }

        return $this->retour('Paramètres généraux enregistrés.', 'generaux');
    }

    public function updateDimensions(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'dimensions'                 => ['required', 'array'],
            'dimensions.*.libelle'       => ['required', 'string', 'max:255'],
            'dimensions.*.definition'    => ['nullable', 'string', 'max:2000'],
            'dimensions.*.description'   => ['nullable', 'string', 'max:3000'],
            'dimensions.*.ponderation'   => ['required', 'numeric', 'min:0', 'max:100'],
            'dimensions.*.ordre'         => ['required', 'integer', 'min:1', 'max:99'],
            'dimensions.*.actif'         => ['nullable', 'boolean'],
        ], [], ['dimensions.*.ponderation' => 'pondération', 'dimensions.*.libelle' => 'libellé']);

        DB::transaction(function () use ($v) {
            foreach ($v['dimensions'] as $id => $d) {
                Dimension::whereKey($id)->update([
                    'libelle'     => $d['libelle'],
                    'definition'  => $d['definition'] ?? null,
                    'description' => $d['description'] ?? null,
                    'ponderation' => round($d['ponderation'] / 100, 6),
                    'ordre'       => $d['ordre'],
                    'actif'       => (bool) ($d['actif'] ?? false),
                ]);
            }
        });

        return $this->retour('Dimensions enregistrées.', 'dimensions');
    }

    public function updateSousDimensions(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'sous_dimensions'               => ['required', 'array'],
            'sous_dimensions.*.libelle'     => ['required', 'string', 'max:255'],
            'sous_dimensions.*.description' => ['nullable', 'string', 'max:2000'],
            'sous_dimensions.*.poids'       => ['required', 'numeric', 'min:0', 'max:100'],
            'sous_dimensions.*.actif'       => ['nullable', 'boolean'],
        ], [], ['sous_dimensions.*.poids' => 'poids', 'sous_dimensions.*.libelle' => 'libellé']);

        DB::transaction(function () use ($v) {
            foreach ($v['sous_dimensions'] as $id => $s) {
                SousDimension::whereKey($id)->update([
                    'libelle'     => $s['libelle'],
                    'description' => $s['description'] ?? null,
                    'poids'       => round($s['poids'] / 100, 6),
                    'actif'       => (bool) ($s['actif'] ?? false),
                ]);
            }
        });

        return $this->retour('Sous-dimensions enregistrées.', 'sous-dimensions');
    }

    public function storeSousDimension(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'dimension_id' => ['required', 'exists:eval_dimensions,id'],
            'code'         => ['required', 'string', 'max:12', 'regex:/^[A-Z0-9_-]+$/', 'unique:eval_sous_dimensions,code'],
            'libelle'      => ['required', 'string', 'max:255'],
            'poids'        => ['required', 'numeric', 'min:0', 'max:100'],
        ], ['code.regex' => 'Le code ne contient que des majuscules, chiffres, tirets.']);

        SousDimension::create([
            'dimension_id' => $v['dimension_id'],
            'code'         => $v['code'],
            'libelle'      => $v['libelle'],
            'poids'        => round($v['poids'] / 100, 6),
            'ordre'        => (int) SousDimension::max('ordre') + 1,
            'actif'        => true,
        ]);

        return $this->retour("Sous-dimension {$v['code']} ajoutée. Pensez à rééquilibrer les poids de sa dimension.", 'sous-dimensions');
    }

    public function updateBareme(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'bareme'           => ['required', 'array'],
            'bareme.*.libelle' => ['required', 'string', 'max:255'],
            'bareme.*.lecture' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($v['bareme'] as $id => $b) {
            Bareme::whereKey($id)->update(['libelle' => $b['libelle'], 'lecture' => $b['lecture'] ?? null]);
        }

        return $this->retour('Barème enregistré.', 'bareme');
    }

    public function updateTranches(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'tranches'               => ['required', 'array'],
            'tranches.*.libelle'     => ['required', 'string', 'max:255'],
            'tranches.*.borne_min'   => ['required', 'numeric', 'min:0', 'max:100'],
            'tranches.*.equivalence' => ['nullable', 'string', 'max:50'],
        ], [], ['tranches.*.borne_min' => 'borne basse']);

        foreach ($v['tranches'] as $id => $t) {
            Tranche::whereKey($id)->update([
                'libelle'     => $t['libelle'],
                'borne_min'   => $t['borne_min'],
                'equivalence' => $t['equivalence'] ?? null,
            ]);
        }

        return $this->retour('Tranches enregistrées.', 'tranches');
    }

    public function storeAxe(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'code'     => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9_-]+$/', 'unique:eval_axes_strategiques,code'],
            'exercice' => ['required', 'integer', 'min:2020', 'max:2100'],
            'axe'      => ['required', 'string', 'max:255'],
            'chantier' => ['required', 'string', 'max:255'],
        ], ['code.regex' => 'Le code ne contient que des majuscules, chiffres, tirets.']);

        AxeStrategique::create($v + ['actif' => true]);

        return $this->retour("Objectif stratégique {$v['code']} ajouté.", 'axes');
    }

    public function updateAxe(Request $request, AxeStrategique $axe): RedirectResponse
    {
        $v = $request->validate([
            'exercice' => ['required', 'integer', 'min:2020', 'max:2100'],
            'axe'      => ['required', 'string', 'max:255'],
            'chantier' => ['required', 'string', 'max:255'],
            'actif'    => ['nullable', 'boolean'],
        ]);

        $axe->update($v + ['actif' => (bool) ($v['actif'] ?? false)]);

        return $this->retour("Objectif stratégique {$axe->code} enregistré.", 'axes');
    }

    public function destroyAxe(AxeStrategique $axe): RedirectResponse
    {
        if (ObjectifImpose::where('axe_strategique_id', $axe->id)->exists()) {
            return back()->with('error', "L'objectif stratégique {$axe->code} est utilisé par un objectif imposé : désactivez-le plutôt.");
        }

        $axe->delete();

        return $this->retour("Objectif stratégique {$axe->code} supprimé.", 'axes');
    }

    public function updateObjectifImpose(Request $request, ObjectifImpose $objectif): RedirectResponse
    {
        $v = $request->validate([
            'sous_dimension_id'  => ['required', 'exists:eval_sous_dimensions,id'],
            'axe_strategique_id' => ['nullable', 'exists:eval_axes_strategiques,id'],
            'populations'        => ['required', 'array', 'min:1'],
            'populations.*'      => ['string', Rule::exists('rangs_hierarchiques', 'code')],
            'libelle'            => ['required', 'string', 'max:500'],
            'indicateur'         => ['required', 'string', 'max:255'],
            'cible'              => ['required', 'string', 'max:100'],
            'echeance'           => ['required', 'string', 'regex:/^\d{2}\/\d{2}$/'],
            'actif'              => ['nullable', 'boolean'],
        ], ['echeance.regex' => "L'échéance s'écrit jj/mm (ex. 31/12).", 'populations.required' => 'Cochez au moins une catégorie de poste.']);

        $objectif->update($v + ['actif' => (bool) ($v['actif'] ?? false)]);

        return $this->retour("Objectif imposé {$objectif->code} enregistré.", 'imposes');
    }

    private function retour(string $message, string $ancre): RedirectResponse
    {
        return redirect()->to(url()->previous() . '#' . $ancre)->with('success', $message);
    }
}
