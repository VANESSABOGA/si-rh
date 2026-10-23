<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * Affiche la page de gestion des modules.
     */
    public function index()
    {
        return view('pages.parametrages.modules', [
            'modules' => Modules::orderBy('libelle')->get(),
        ]);
    }

    /**
     * Enregistre un nouveau module.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:50', 'unique:modules,code'],
            'libelle'     => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'actif'       => ['nullable', 'boolean'],
        ], [
            'code.required'    => 'Le code est obligatoire.',
            'code.unique'      => 'Ce code de module est déjà utilisé.',
            'libelle.required' => 'Le libellé est obligatoire.',
        ]);

        Module::create([
            'code'        => trim(strtoupper($validated['code'])),
            'libelle'     => $validated['libelle'],
            'description' => $validated['description'] ?? null,
            // La case à cocher n'est envoyée dans la requête que si elle
            // est cochée : son absence doit donc être traitée comme "false".
            'actif'       => $request->boolean('actif'),
        ]);

        return redirect()
            ->route('parametres.modules.index')
            ->with('success', 'Le module a été ajouté avec succès.');
    }

    /**
     * Met à jour un module existant.
     */
    public function update(Request $request, $id)
    {
        $module = Module::findOrFail($id);

        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:50', 'unique:modules,code,' . $module->id],
            'libelle'     => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'actif'       => ['nullable', 'boolean'],
        ], [
            'code.required'    => 'Le code est obligatoire.',
            'code.unique'      => 'Ce code de module est déjà utilisé.',
            'libelle.required' => 'Le libellé est obligatoire.',
        ]);

        $module->update([
            'code'        => trim(strtoupper($validated['code'])),
            'libelle'     => $validated['libelle'],
            'description' => $validated['description'] ?? null,
            'actif'       => $request->boolean('actif'),
        ]);

        return redirect()
            ->route('parametres.modules.index')
            ->with('success', 'Le module a été modifié avec succès.');
    }
}