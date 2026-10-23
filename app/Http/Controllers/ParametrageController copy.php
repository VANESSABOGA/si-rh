<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Departement;
use App\Models\Direction;
use App\Models\Formation;
use App\Models\Poste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ParametrageController22 extends Controller
{
    /**
     * parametrage.
     */
    public function index2()
    {
        $formations = Formation::all();
        // return view('parametrage.index', compact('formations'));
    }

    public function index()
    {
        return view('pages.parametrages.index', [
            'directions'   => Direction::all(),
            'departements' => Departement::with('direction')->get(),
            // 'postes'       => Poste::with('departement')->get(),
            'postes'       => Poste::all(),
            'agents'       => Agent::all(),
            'roles'        => Role::all(),         // si utilisation de Spatie / Roles
            'permissions'  => Permission::all(),   // si utilisation de Spatie / Permissions
        ]);
    }


    /////////////////////////// DIRECTIONS //////////////////////////

    public function getRetourneDirections()
    {
        $directions = Direction::all();
        // return view('parametrage.index', compact('directions'));
        return response()->json($directions);
    }


    public function showDirection($key)
    {
        $directions = Direction::where('code', $key)->get();
        return response()->json($directions);
    }


    public function modifierDirection2(Request $request)
    {


        $champ = $request->champ;
        $valeur = $request->valeur;
        $code = $request->code;

        $champsAutorises = [
            'libelle',
            'description',
            'etat',
            'statut'
        ];

        if (!in_array($champ, $champsAutorises)) {
            return response()->json([
                'message' => 'Champ non autorisé'
            ], 400);
        }

        $direction = Direction::where('code', $code)->first();

        if (!$direction) {
            return response()->json([
                'message' => 'Direction introuvable'
            ], 404);
        }

        $direction->$champ = $valeur;
        $direction->save();

        return response()->json([
            'message' => 'Modification effectuée avec succès',
            'data' => $direction
        ]);
    }

    public function modifierDirection(Request $request, $key)
    {
        $direction = Direction::findOrFail($key);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
            ],

            'libelle' => [
                'required',
                'string',
                'max:255',
            ],
        ], [
            'code.required' => 'Le code est obligatoire.',
            'libelle.required' => 'Le nom de la direction est obligatoire.',
        ]);

        $direction->update($validated);

        return redirect()
            ->route('parametres.index')
            ->with('success', 'La direction a été modifiée avec succès.');
    }

    /**
     * Enregistre une nouvelle direction depuis le formulaire de la page
     * de paramétrage (soumission classique, avec redirection + message
     * flash — contrairement à AjouterDirections() plus bas qui répond
     * en JSON et est prévue pour un usage API/AJAX séparé).
     */
    public function storeDirection(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'libelle' => ['required', 'string', 'max:255'],
        ], [
            'code.required' => 'Le code est obligatoire.',
            'libelle.required' => 'Le nom de la direction est obligatoire.',
        ]);

        $code = trim(strtoupper($validated['code']));

        $direction = Direction::where('code', $code)->first();

        if ($direction) {
            return redirect()
                ->route('parametres.index')
                ->with('error', "Une direction avec le code {$code} existe déjà.");
        }

        Direction::create([
            'code'    => $code,
            'libelle' => $validated['libelle'],
            'statut'  => 'actif',
            'etat'    => '1',
        ]);

        return redirect()
            ->route('parametres.index')
            ->with('success', 'La direction a été ajoutée avec succès.');
    }

    public function AjouterDirections(Request $request)
    {
        //find or create

        if (!empty($request->code)) {
            $code = trim(strtoupper($request->code));

            $direction = Direction::where('code', $code)->first();
            if ($direction) {
                $direction->update([
                    'libelle' => trim(strtoupper($request->libelle)),
                    'description' => trim(ucfirst($request->description)),
                    'etat' => '1',
                    'statut' => 'actif'
                ]);

                $direction->save();
                return response()->json($direction);
                //return response()->json($direction);
            } else {
                $direction = Direction::create([
                    'code' => $code,
                    'libelle' => $request->libelle,
                    'description' => $request->description,
                    'statut' => 'actif',
                    'etat' => '1',
                ]);
                return response()->json($direction);
            }
        } else {
            return response()->json(['message' => 'Veuillez renseigner le code de la direction']);
        }
    }

    //fonction qui retour les direction et les departements de la direction

    public function showDirectionDepartements()
    {

        //toute les directions
        $directions = Direction::all();

        return response()->json($directions);
    }


    function showDepartementsDirections($key)
    {
        $departements = Departement::where('id_direction', $key)->get();
        return response()->json($departements);
    }


    public function getRetourneDepartements()
    {
        $departements = Departement::all();
        // return view('parametrage.index', compact('departements'));
        return response()->json($departements);
    }

    public function getRetournePostes()
    {
        $postes = Poste::all();
        // return view('parametrage.index', compact('postes'));
        return response()->json($postes);
    }

    /////////////////////////// DÉPARTEMENTS //////////////////////////

    /**
     * NB: comme dans showDepartementsDirections() plus haut, la clé
     * étrangère vers la direction s'appelle `id_direction` (et non
     * `direction_id`) dans ce projet.
     */
    public function storeDepartement(Request $request)
    {
        $validated = $request->validate([
            'id_direction' => ['required', 'exists:directions,id'],
            'libelle'      => ['required', 'string', 'max:255'],
        ], [
            'id_direction.required' => 'La direction de rattachement est obligatoire.',
            'id_direction.exists'   => "La direction sélectionnée n'existe pas.",
            'libelle.required'      => 'Le nom du département est obligatoire.',
        ]);

        Departement::create($validated);

        return redirect()
            ->route('parametres.index')
            ->with('success', 'Le département a été ajouté avec succès.');
    }

    public function modifierDepartement(Request $request, $key)
    {
        $departement = Departement::findOrFail($key);

        $validated = $request->validate([
            'id_direction' => ['required', 'exists:directions,id'],
            'libelle'      => ['required', 'string', 'max:255'],
        ], [
            'id_direction.required' => 'La direction de rattachement est obligatoire.',
            'id_direction.exists'   => "La direction sélectionnée n'existe pas.",
            'libelle.required'      => 'Le nom du département est obligatoire.',
        ]);

        $departement->update($validated);

        return redirect()
            ->route('parametres.index')
            ->with('success', 'Le département a été modifié avec succès.');
    }

    /////////////////////////// POSTES //////////////////////////

    /**
     * NB: par cohérence avec Departement::id_direction, on suppose que la
     * clé étrangère vers le département s'appelle `id_departement`.
     * À adapter si le nom de colonne réel diffère dans la migration.
     */
    public function storePoste(Request $request)
    {
        $validated = $request->validate([
            'id_departement' => ['required', 'exists:departements,id'],
            'libelle'        => ['required', 'string', 'max:255'],
        ], [
            'id_departement.required' => 'Le département de rattachement est obligatoire.',
            'id_departement.exists'   => "Le département sélectionné n'existe pas.",
            'libelle.required'        => 'L\'intitulé du poste est obligatoire.',
        ]);

        Poste::create($validated);

        return redirect()
            ->route('parametres.index')
            ->with('success', 'Le poste a été ajouté avec succès.');
    }

    public function modifierPoste(Request $request, $key)
    {
        $poste = Poste::findOrFail($key);

        $validated = $request->validate([
            'id_departement' => ['required', 'exists:departements,id'],
            'libelle'        => ['required', 'string', 'max:255'],
        ], [
            'id_departement.required' => 'Le département de rattachement est obligatoire.',
            'id_departement.exists'   => "Le département sélectionné n'existe pas.",
            'libelle.required'        => 'L\'intitulé du poste est obligatoire.',
        ]);

        $poste->update($validated);

        return redirect()
            ->route('parametres.index')
            ->with('success', 'Le poste a été modifié avec succès.');
    }

    /////////////////////////// HABILITATIONS AGENT //////////////////////////

    /**
     * Attribue un rôle principal et des permissions spécifiques à
     * l'agent sélectionné.
     *
     * IMPORTANT — hypothèse à valider : les rôles/permissions Spatie sont
     * portés par le modèle `User` (trait HasRoles), et non directement par
     * `Agent`. On suppose donc une relation `Agent::user()` (belongsTo ou
     * hasOne vers App\Models\User). Si le nom de cette relation diffère
     * dans ton modèle Agent, adapte simplement la ligne `$agent->user`
     * ci-dessous.
     */
    public function storeHabilitation(Request $request)
    {
        $validated = $request->validate([
            'agent_id'        => ['required', 'exists:agents,id'],
            'role'            => ['required', 'string', 'exists:roles,name'],
            'permissions'     => ['nullable', 'array'],
            'permissions.*'   => ['string', 'exists:permissions,name'],
        ], [
            'agent_id.required' => "L'agent concerné est obligatoire.",
            'role.required'     => 'Le rôle principal est obligatoire.',
        ]);

        $agent = Agent::findOrFail($validated['agent_id']);
        $user  = $agent->user ?? null;

        if (!$user) {
            return redirect()
                ->route('parametres.index')
                ->with('error', "Cet agent n'est rattaché à aucun compte utilisateur ; impossible de lui attribuer un rôle.");
        }

        $user->syncRoles([$validated['role']]);
        $user->syncPermissions($validated['permissions'] ?? []);

        return redirect()
            ->route('parametres.index')
            ->with('success', 'Les habilitations ont été mises à jour avec succès.');
    }
}
