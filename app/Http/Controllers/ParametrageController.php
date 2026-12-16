<?php

namespace App\Http\Controllers;

use App\Models\Carriere;
use App\Notifications\CarriereMiseAJour;
use App\Services\NotificationService;

use App\Models\Agent;
use App\Models\AgentAffectation;
use App\Models\Contrat;
use App\Models\Departement;
use App\Models\Direction;
use App\Models\Formation;
use App\Models\Poste;
use App\Models\RangHierarchique;
use App\Services\HierarchieService;
use App\Models\Service;
use App\Models\User;
use Illuminate\View\View;
use App\Notifications\AgentCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ParametrageController extends Controller
{
    /**
     * parametrage.
     */

    public const STATUTS = [
        [
            'id' => '1',
            'libelle' => 'Actif',
        ],
        [
            'id' => '2',
            'libelle' => 'Inactif',
        ],
        [
            'id' => '3',
            'libelle' => 'En congé',
        ],
        [
            'id' => '4',
            'libelle' => 'En disponibilité',
        ],
        [
            'id' => '5',
            'libelle' => 'En détachement',
        ],
        [
            'id' => '6',
            'libelle' => 'En mission',
        ],
        [
            'id' => '7',
            'libelle' => 'En formation',
        ],
        [
            'id' => '8',
            'libelle' => 'En période d\'essai',
        ],
        [
            'id' => '9',
            'libelle' => 'Suspendu',
        ],
        [
            'id' => '10',
            'libelle' => 'Démissionnaire',
        ],
        [
            'id' => '11',
            'libelle' => 'Licencié',
        ],
        [
            'id' => '12',
            'libelle' => 'Fin de contrat',
        ],
        [
            'id' => '13',
            'libelle' => 'Retraité',
        ],
        [
            'id' => '14',
            'libelle' => 'Décédé',
        ],
        [
            'id' => '15',
            'libelle' => 'Muté',
        ],
        [
            'id' => '16',
            'libelle' => 'Transféré',
        ],
        [
            'id' => '17',
            'libelle' => 'Promu',
        ],
        [
            'id' => '18',
            'libelle' => 'Révoqué',
        ],
        [
            'id' => '19',
            'libelle' => 'Licenciement en cours',
        ],
        [
            'id' => '20',
            'libelle' => 'Départ négocié',
        ],
    ];


    public const ROLES = [
        [
            'id' => '1',
            'role' => 'agent',
            'libelle' => 'Agent (par défaut)',
        ],
        [
            'id' => '2',
            'role' => 'n1',
            'libelle' => 'Responsable (N+1)',
        ],
        [
            'id' => '3',
            'role' => 'manager',
            'libelle' => 'Directeur',
        ],
        [
            'id' => '4',
            'role' => 'rh',
            'libelle' => 'Gestionnaire RH',
        ],
        [
            'id' => '5',
            'role' => 'admin',
            'libelle' => 'Administrateur système',
        ],
    ];

    /**
     * Types de carrière qui nécessitent direction + département + poste.
     */
    private const TYPES_AVEC_AFFECTATION = [
        'promotion',
        'mutation',
        'changement_poste',
        'reorganisation',
    ];

    /**
     * Types qui nécessitent uniquement le poste.
     */
    private const TYPES_AVEC_POSTE_SEUL = [
        'promotion',
        'changement_poste',
    ];

    public function index()
    {
        // return view('pages.parametrages.index', [
        //     'directions'   => Direction::all(),
        //     'departements' => Departement::with('direction')->get(),
        //     // 'postes'       => Poste::with('departement')->get(),
        //     'postes'       => Poste::all(),
        //     'agents'       => Agent::all(),
        //     'roles'        => Role::all(),         // si utilisation de Spatie / Roles
        //     'permissions'  => Permission::all(),   // si utilisation de Spatie / Permissions
        // ]);

        return view('pages.parametrages.index', [
            'directions'   => Direction::all(),
            'departements' => Departement::with('direction')->get(),
            'services'       => Service::with('departement')->get(),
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
        $departements = Departement::where('direction_id', $key)->get();
        return response()->json($departements);
    }

    /**
     * Retourne les services d'un département donné, pour la liste
     * déroulante en cascade "Service" du formulaire nouvel agent.
     *
     * HYPOTHÈSE À VÉRIFIER : la colonne qui relie un Service à son
     * Département s'appelle `id_departement`, par cohérence avec
     * `id_direction` déjà confirmé sur la table `departements`. Si le
     * vrai nom de colonne diffère, change uniquement la ligne ci-dessous.
     */
    public function showServicesDepartements($key)
    {
        $services = Service::where('direction_id', $key)->get();
        return response()->json($services);
    }

    /**
     * Retourne les agents rattachés à un service donné, utilisés comme
     * candidats possibles pour le champ "Supérieur hiérarchique" du
     * formulaire nouvel agent.
     *
     * HYPOTHÈSE À VÉRIFIER : la colonne qui relie un Agent à son Service
     * s'appelle `id_service` (même convention que `id_direction` /
     * `id_departement`). Adapte cette ligne si le vrai nom diffère.
     */
    public function showAgentsServices($key)
    {
        // $agents = Agent::where('id_service', $key)
        //     ->select('id', 'nom', 'prenom')
        //     ->get();

        // return response()->json($agents);

        $agents = Agent::join(
            'agent_affectations',
            'agents.id',
            '=',
            'agent_affectations.agent_id'
        )
            ->where('agent_affectations.direction_id', $key)
            ->select(
                'agents.id',
                'agents.nom',
                'agents.prenom'
            )
            ->distinct()
            ->orderBy('agents.nom')
            ->get();

        return response()->json($agents);
    }


    public function getRetourneDepartements()
    {
        $departements = Departement::all();
        // return view('parametrage.index', compact('departements'));
        return response()->json($departements);
    }

    public function getRetourneServices()
    {
        return response()->json(Service::with('departement')->orderBy('libelle')->get());
    }

    public function getRetournePostes()
    {
        $postes = Poste::all();
        // return view('parametrage.index', compact('postes'));
        return response()->json($postes);
    }

    public function showPostesDepartements($key)
    {

        // dd($key);
        $postes = Poste::where('departement_id', $key)->get();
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

        $departementLibelle = trim($request->libelle);
        $direction = Direction::findOrFail($request->id_direction);

        $directionLibelle = trim($direction->libelle);

        $motDepartement = preg_split('/\s+/', $departementLibelle);

        $initialesDepartement = '';

        foreach ($motDepartement as $mot) {

            // Ignorer les petits mots
            if (in_array(strtolower($mot), ['de', 'du', 'des', 'la', 'le', 'les', 'd'])) {
                continue;
            }

            $initialesDepartement .= strtoupper(mb_substr($mot, 0, 1));
        }

        $deuxDerniersDirection = strtoupper(mb_substr(preg_replace('/\s+/', '', $directionLibelle), -2));

        // $code = $initialesDepartement . $deuxDerniersDirection;
        $code = $initialesDepartement;



        // dd($direction, $initialesDepartement, $deuxDerniersDirection, $code);

        // Departement::create($validated);
        Departement::create([
            'direction_id' => $request->id_direction,
            'libelle'      => $request->libelle,
            'code'         => $code
        ]);

        return redirect()
            ->route('parametres.index')
            ->with('success', 'Le département a été ajouté avec succès.');
    }

    public function storeService(Request $request)
    {


        $request->validate([
            'id_departement' => 'required|exists:departements,id',
            'libelle'        => 'required|string|max:255',
        ], [
            'id_departement.required' => 'Veuillez sélectionner un département.',
            'id_departement.exists'   => 'Le département sélectionné est invalide.',
            'libelle.required'        => 'Le nom du service est obligatoire.',
            'libelle.string'          => 'Le nom du service doit être une chaîne de caractères.',
            'libelle.max'             => 'Le nom du service ne doit pas dépasser 255 caractères.',
        ]);

        $departement = Departement::findOrFail($request->id_departement);
        $mots = preg_split('/\s+/', trim($request->libelle));

        $code = '';

        foreach ($mots as $mot) {

            $mot = trim($mot);

            if ($mot === '') {
                continue;
            }

            // Ignorer certains petits mots
            if (in_array(
                mb_strtolower($mot),
                ['de', 'du', 'des', 'la', 'le', 'les', 'd', 'et', 'en'],
                true
            )) {
                continue;
            }

            $code .= strtoupper(mb_substr($mot, 0, 1));
        }


        $direction = $departement->direction;

        if ($direction) {

            $directionLibelle = preg_replace(
                '/\s+/',
                '',
                trim($direction->libelle)
            );

            $code .= strtoupper(
                mb_substr($directionLibelle, -2)
            );
        }

        $codeBase = $code;
        $compteur = 1;

        while (Service::where('code', $code)->exists()) {

            $code = $codeBase . $compteur;

            $compteur++;
        }


        Service::create([
            'libelle'        => trim($request->libelle),
            'code'           => $code,
            'departement_id' => $request->id_departement,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Le service "' . $request->libelle . '" a été créé avec succès.');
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

        $departement_direction = Departement::findOrFail($request->id_departement);

        //code poste

        $code = $this->genererCode($request->libelle);
        $categorie = $departement_direction->code;

        Poste::create([
            'nom'            => trim($request->libelle),
            'libelle'        => trim($request->libelle),
            'departement_id' => $request->id_departement,
            'direction_id' => $departement_direction->direction_id,
            'categorie' => $departement_direction->code,
            'code'           => $code,
        ]);


        return redirect()
            ->route('parametres.index')
            ->with('success', 'Le poste a été ajouté avec succès.');
    }

    public function modifierService(Request $request, $id)
    {


        // $departement_direction = Departement::findOrFail($request->departement_id);
        // dd($request->all());

        $request->validate([
            'departement_id' => 'required|exists:departements,id',
            'libelle'        => 'required|string|max:255',
        ]);

        $service = Service::findOrFail($id);

        $service->update([
            'departement_id' => $request->departement_id,
            'libelle'        => $request->libelle,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Le service a été modifié avec succès.');
    }

    private function genererCode($libelle)
    {
        $mots = preg_split('/\s+/', trim($libelle));

        $code = '';

        foreach ($mots as $mot) {

            $mot = trim($mot);

            if ($mot === '') {
                continue;
            }

            // Ignorer certains petits mots
            if (in_array(
                mb_strtolower($mot),
                ['de', 'du', 'des', 'la', 'le', 'les', 'd', 'et', 'en'],
                true
            )) {
                continue;
            }

            $code .= strtoupper(mb_substr($mot, 0, 1));
        }
        return $code;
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

    public function carrieres()
    {
        $agents = Agent::select([
            'id',
            'uuid',
            'identifiant_agent',
            'matricule',
            'nom',
            'prenom',
            'statut',
            'photo_cv',
        ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();


        $statuts = [
            [
                'id' => '1',
                'libelle' => 'Actif',
            ],
            [
                'id' => '2',
                'libelle' => 'Inactif',
            ],
            [
                'id' => '3',
                'libelle' => 'En congé',
            ],
            [
                'id' => '4',
                'libelle' => 'En disponibilité',
            ],
            [
                'id' => '5',
                'libelle' => 'En détachement',
            ],
            [
                'id' => '6',
                'libelle' => 'En mission',
            ],
            [
                'id' => '7',
                'libelle' => 'En formation',
            ],
            [
                'id' => '8',
                'libelle' => 'En période d\'essai',
            ],
            [
                'id' => '9',
                'libelle' => 'Suspendu',
            ],
            [
                'id' => '10',
                'libelle' => 'Démissionnaire',
            ],
            [
                'id' => '11',
                'libelle' => 'Licencié',
            ],
            [
                'id' => '12',
                'libelle' => 'Fin de contrat',
            ],
            [
                'id' => '13',
                'libelle' => 'Retraité',
            ],
            [
                'id' => '14',
                'libelle' => 'Décédé',
            ],
            [
                'id' => '15',
                'libelle' => 'Muté',
            ],
            [
                'id' => '16',
                'libelle' => 'Transféré',
            ],
            [
                'id' => '17',
                'libelle' => 'Promu',
            ],
            [
                'id' => '18',
                'libelle' => 'Révoqué',
            ],
            [
                'id' => '19',
                'libelle' => 'Licenciement en cours',
            ],
            [
                'id' => '20',
                'libelle' => 'Départ négocié',
            ],
        ];
        $postes = Poste::orderBy('libelle')->get();
        // dd($postes);
        return view('pages.admins.carrieres', [
            'directions'   => Direction::orderBy('libelle')->get(),
            'departements' => Departement::with('direction')
                ->orderBy('libelle')
                ->get(),
            'postes'       => $postes,
            'agents'       => $agents,
            'statuts'       => $statuts,
            'roles'        => Role::orderBy('name')->get(),
            'rangs'        => RangHierarchique::where('actif', true)->orderBy('niveau')->get(['id', 'code', 'libelle', 'niveau']),
        ]);
    }

    public function updateCarriere22(Request $request, $agentId)
    {
        $agent = Agent::findOrFail($agentId);

        $validated = $request->validate([
            'direction_id'   => 'required|exists:directions,id',
            'departement_id' => 'required|exists:departements,id',
            'poste_id'       => 'required|exists:postes,id',
            'statut'         => 'required|string|max:50',
            'date_effet'     => 'required|date',
        ]);

        $agent->direction_id   = $validated['direction_id'];
        $agent->departement_id = $validated['departement_id'];
        $agent->poste_id       = $validated['poste_id'];
        $agent->statut         = $validated['statut'];
        $agent->date_effet     = $validated['date_effet'];

        $agent->save();

        dd($agent);

        return redirect()
            ->back()
            ->with('success', 'La carrière de l’agent a été mise à jour avec succès.');
    }
    public function updateCarriere_2(Request $request)
    {

        $agent = Agent::findOrFail($request->agent_id);

        //selection tout sur l'agent

        $agentAffectation = AgentAffectation::where('agent_id', $agent->id)->first();
        if (!$agentAffectation) {
            return redirect()->back()->with('error', 'L’agent n’existe pas.');
        }



        $direction = Direction::findOrFail($request['direction_id']);
        if (!$direction) {
            return redirect()->back()->with('error', 'La direction n’existe pas.');
        }

        $poste = Poste::findOrFail($request['poste_id']);
        if (!$poste) {
            return redirect()->back()->with('error', 'Le poste n’existe pas.');
        }
        $departement = Departement::findOrFail($request['departement_id']);
        if (!$departement) {
            return redirect()->back()->with('error', 'Le département n’existe pas.');
        }

        if ($direction->id != $agentAffectation->direction_id) {
            $agentAffectation->direction_id = $direction->id;
        }

        if ($departement->id != $agentAffectation->departement_id) {
            $agentAffectation->departement_id = $departement->id;
        }

        if ($poste->id != $agentAffectation->poste_id) {
            $agentAffectation->poste_id = $poste->id;
        }


        //selection du superrieur

        $directionId = $agentAffectation->direction_id;
        $departementId = $agentAffectation->departement_id;

        $superieur = Agent::with(['direction', 'departement', 'poste'])
            ->role([
                'n1',
                'superviseur',
                'rh',
                'admin'
            ])
            ->where('id', '!=', $agent->id)
            ->whereHas('affectations', function ($query) use ($directionId, $departementId) {
                $query->where('direction_id', $directionId);
                // ->where('departement_id', $departementId);
            })
            ->orderBy('nom')
            ->first();


        if ($superieur) {
            $agentAffectation->superieur_id = $superieur->id;
        } else {
            $agentAffectation->superieur_id = null;
        }

        // dd($superieursListe);

        $agentAffectation->save();

        $statuts = self::STATUTS;
        $statut = $statuts[$request['statut'] - 1];

        $agent->update([
            'statut' => $statut['libelle'],
        ]);

        $carriere = $agent->carrieres()->create([

            'type_carriere'  => $request['motif'] ?? null,

            'statut'         => $statut['libelle'],

            'role_id'        => $request['role'],

            'direction_id'   => $agentAffectation->direction_id,

            'departement_id' => $agentAffectation->departement_id,

            'service_id'     => $request['service_id'] ?? null,

            'poste_id'       => $agentAffectation->poste_id,

            'date_effet'     => $request['date_effet'],

            'motif'          => $request['motif'],

            'commentaire'    => $request['commentaire'] ?? null,
        ]);


        //roles

        $user  = $agent->user ?? null;


        //recupere tous le role ou $request['role']
        $roles = Role::where('id', $request['role'])->get();
        // $roles = self::ROLES[$request['role']];

        $role = $roles[0]['name'];
        // dd($request->all(), $role);
        $user->syncRoles([$role]);


        // dd($request->all(), $statut, $user, $agent);
        Redirect()->back()->with('success', 'La carriere de l’agent a été mise à jour avec succès.');
    }

    // public function updateCarriere(Request $request)
    // {

    //     $type = $request->input('type_carriere');
    //     $motif = $request->input('motif', $type);

    //     // ============================================================
    //     // 1. VALIDATION ADAPTÉE SELON LE TYPE DE CARRIÈRE
    //     // ============================================================

    //     $rules = [
    //         'agent_id'      => ['required', 'exists:agents,id'],
    //         'type_carriere' => ['required', 'string', 'in:promotion,mutation,changement_poste,changement_role,changement_statut,reorganisation,changement_type_contrat'],
    //         'date_effet'    => ['required', 'date'],
    //         'motif'         => ['required', 'string'],
    //         'commentaire'   => ['nullable', 'string', 'max:1000'],
    //     ];

    //     // Règles conditionnelles selon le type de carrière
    //     if (in_array($type, self::TYPES_AVEC_AFFECTATION, true)) {
    //         // Direction / Département / Poste requis
    //         $rules['direction_id']   = ['required', 'exists:directions,id'];
    //         $rules['departement_id'] = ['required', 'exists:departements,id'];
    //         $rules['poste_id']       = ['required', 'exists:postes,id'];
    //     }

    //     if ($type === 'changement_role') {
    //         $rules['role'] = ['required', 'exists:roles,id'];
    //     }

    //     if ($type === 'changement_statut') {
    //         $rules['statut'] = ['required'];
    //     }

    //     if ($type === 'changement_type_contrat') {
    //         $rules['nouveau_type_contrat']         = ['required', 'string', 'in:CDI,CDD,Stage,Consultant,Interim,Autre'];
    //         $rules['nouvelle_date_debut_contrat']  = ['required', 'date'];
    //         $rules['nouvelle_date_fin_contrat']    = ['nullable', 'date', 'after:nouvelle_date_debut_contrat'];
    //     }

    //     $validated = $request->validate($rules);

    //     // ============================================================
    //     // 2. RÉCUPÉRATION DE L'AGENT
    //     // ============================================================
    //     $agent = Agent::findOrFail($validated['agent_id']);
    //     $user  = $agent->user;

    //     if (!$user) {
    //         return back()->with('error', "Cet agent n'a pas de compte utilisateur associé.");
    //     }

    //     $affectation = AgentAffectation::where('agent_id', $agent->id)
    //         ->whereNull('date_fin')
    //         ->latest()
    //         ->first();

    //     // ============================================================
    //     // 3. TRAITEMENT DANS UNE TRANSACTION
    //     // ============================================================
    //     try {
    //         DB::beginTransaction();



    //         // Si aucune affectation active → en créer une
    //         if (!$affectation && in_array($type, self::TYPES_AVEC_AFFECTATION, true)) {
    //             $affectation = new AgentAffectation();
    //             $affectation->agent_id = $agent->id;
    //             $affectation->date_debut = now();
    //         }

    //         // ========================================================
    //         // 3.1 GESTION DE L'AFFECTATION (Direction / Dép. / Poste)
    //         // ========================================================
    //         if (in_array($type, self::TYPES_AVEC_AFFECTATION, true)) {
    //             $direction   = Direction::findOrFail($validated['direction_id']);
    //             $departement = Departement::findOrFail($validated['departement_id']);
    //             $poste       = Poste::findOrFail($validated['poste_id']);

    //             // Clôturer l'ancienne affectation si changement
    //             if ($affectation->exists && ($affectation->direction_id != $direction->id || $affectation->departement_id != $departement->id || $affectation->poste_id != $poste->id)) {

    //                 $affectation->date_fin = $validated['date_effet'];
    //                 $affectation->save();

    //                 // Nouvelle affectation
    //                 $affectation = new AgentAffectation();
    //                 $affectation->agent_id = $agent->id;
    //                 $affectation->date_debut = $validated['date_effet'];
    //             }

    //             $affectation->direction_id   = $direction->id;
    //             $affectation->departement_id = $departement->id;
    //             $affectation->poste_id       = $poste->id;
    //             $affectation->service_id     = $validated['service_id'] ?? null;

    //             // Recherche auto du supérieur hiérarchique
    //             $superieur = Agent::where('id', '!=', $agent->id)
    //                 ->whereHas('affectations', function ($query) use ($direction) {
    //                     $query->where('direction_id', $direction->id)
    //                         ->whereNull('date_fin');
    //                 })
    //                 ->whereHas('user', function ($q) {
    //                     $q->whereHas('roles', function ($r) {
    //                         $r->whereIn('name', ['n1', 'superviseur', 'rh', 'admin']);
    //                     });
    //                 })
    //                 ->orderBy('nom')
    //                 ->first();

    //             $affectation->superieur_id = $superieur?->id;
    //             $affectation->save();

    //             // Mettre à jour le rang hiérarchique de l'agent si fourni
    //             if (!empty($validated['rang_hierarchique_id'])) {
    //                 $agent->rang_hierarchique_id = $validated['rang_hierarchique_id'];
    //             }
    //         }

    //         // ========================================================
    //         // 3.2 GESTION DU STATUT
    //         // ========================================================
    //         $libelleStatut = null;

    //         if ($type === 'changement_statut') {
    //             $statut = collect(self::STATUTS)->firstWhere('id', (int) $validated['statut']);

    //             if (!$statut) {
    //                 DB::rollBack();
    //                 return back()->with('error', 'Statut invalide.');
    //             }

    //             $libelleStatut = $statut['libelle'];
    //             $agent->statut = $libelleStatut;
    //         }

    //         // ========================================================
    //         // 3.3 GESTION DU RÔLE
    //         // ========================================================
    //         $role = null;

    //         if ($type === 'changement_role') {
    //             $role = Role::find($validated['role']);

    //             if (!$role) {
    //                 DB::rollBack();
    //                 return back()->with('error', 'Rôle invalide.');
    //             }

    //             $user->syncRoles([$role->name]);
    //         }

    //         // ========================================================
    //         // 3.4 GESTION DU CHANGEMENT DE CONTRAT
    //         // ========================================================
    //         if ($type === 'changement_type_contrat') {
    //             $ancienContrat = Contrat::where('agent_id', $agent->id)
    //                 ->where('statut', 'actif')
    //                 ->latest()
    //                 ->first();

    //             // Clôturer l'ancien contrat
    //             if ($ancienContrat) {
    //                 $ancienContrat->statut   = 'termine';
    //                 $ancienContrat->date_fin = $validated['nouvelle_date_debut_contrat'];
    //                 $ancienContrat->save();
    //             }

    //             // Créer le nouveau contrat
    //             Contrat::create([
    //                 'agent_id'     => $agent->id,
    //                 'type_contrat' => $validated['nouveau_type_contrat'],
    //                 'date_debut'   => $validated['nouvelle_date_debut_contrat'],
    //                 'date_fin'     => $validated['nouvelle_date_fin_contrat'] ?? null,
    //                 'statut'       => 'actif',
    //             ]);
    //         }

    //         // ========================================================
    //         // 3.5 SAUVEGARDE DE L'AGENT
    //         // ========================================================
    //         $agent->save();

    //         // ========================================================
    //         // 3.6 HISTORIQUE DE CARRIÈRE
    //         // ========================================================
    //         $agent->carrieres()->create([
    //             'type_carriere'  => $type,
    //             'statut'         => $libelleStatut ?? $agent->statut,
    //             'role_id'        => $role?->id,
    //             'direction_id'   => $affectation?->direction_id,
    //             'departement_id' => $affectation?->departement_id,
    //             'service_id'     => $affectation?->service_id,
    //             'poste_id'       => $affectation?->poste_id,
    //             'date_effet'     => $validated['date_effet'],
    //             'motif'          => $validated['motif'],
    //             'commentaire'    => $validated['commentaire'] ?? null,
    //         ]);


    //         // dd($agent, $affectation, $validated, $libelleStatut, $role);
    //         DB::commit();

    //         // ============================================================
    //         // 4. NOTIFICATION
    //         // ============================================================
    //         try {
    //             $this->envoyerNotificationCarriere($agent, $user, $request);
    //         } catch (\Throwable $e) {
    //             // Ne pas bloquer si la notification échoue
    //             report($e);
    //         }

    //         // return back()->with('success', "La carrière de l'agent {$agent->nom} {$agent->prenom} a été mise à jour avec succès.");

    //         return redirect()
    //             ->route('admins.agents.show', $agent->id)
    //             ->with('success', "La carrière de {$agent->nom} {$agent->prenom} a été mise à jour avec succès.")
    //             ->with('career_updated', true);
    //     } catch (\Throwable $e) {
    //         DB::rollBack();
    //         report($e);

    //         //  dd($e->getMessage(), $e->getTraceAsString());
    //         return back()
    //             ->withInput()
    //             ->with('error', "Erreur lors de la mise à jour : " . $e->getMessage());
    //     }
    // }


    public function updateCarriere2222222222(Request $request)
    {
        $type  = $request->input('type_carriere');
        $motif = $request->input('motif', $type);

        // ============================================================
        // 1. VALIDATION ADAPTÉE SELON LE TYPE DE CARRIÈRE
        // ============================================================
        $rules = [
            'agent_id'      => ['required', 'exists:agents,id'],
            'type_carriere' => [
                'required',
                'string',
                'in:promotion,mutation,changement_poste,changement_role,changement_statut,reorganisation,changement_type_contrat,formation,certification,detachement'
            ],
            'date_effet'    => ['required', 'date'],
            'motif'         => ['required', 'string'],
            'commentaire'   => ['nullable', 'string', 'max:1000'],

            // Nouveau : responsable hiérarchique
            'est_top'        => ['nullable', 'boolean'],
            'responsable_id' => ['nullable', 'exists:agents,id'],
        ];

        // Règles conditionnelles selon le type
        if (in_array($type, self::TYPES_AVEC_AFFECTATION, true)) {
            $rules['direction_id']   = ['required', 'exists:directions,id'];
            $rules['departement_id'] = ['required', 'exists:departements,id'];
            $rules['poste_id']       = ['required', 'exists:postes,id'];
        }

        if ($type === 'changement_role') {
            $rules['role'] = ['required', 'exists:roles,id'];
        }

        if ($type === 'changement_statut') {
            $rules['statut'] = ['required'];
        }

        if ($type === 'changement_type_contrat') {
            $rules['nouveau_type_contrat']        = ['required', 'string', 'in:CDI,CDD,Stage,Consultant,Interim,Autre'];
            $rules['nouvelle_date_debut_contrat'] = ['required', 'date'];
            $rules['nouvelle_date_fin_contrat']   = ['nullable', 'date', 'after:nouvelle_date_debut_contrat'];
        }

        // FORMATION
        // if ($type === 'formation') {
        //     $rules['formation_intitule']  = ['required', 'string', 'max:255'];
        //     $rules['formation_organisme'] = ['required', 'string', 'max:255'];
        //     $rules['formation_duree']     = ['nullable', 'integer', 'min:0'];
        //     $rules['formation_date_debut'] = ['nullable', 'date'];
        //     $rules['formation_date_fin']  = ['nullable', 'date', 'after_or_equal:formation_date_debut'];
        // }

        // // CERTIFICATION
        // if ($type === 'certification') {
        //     $rules['certification_intitule']         = ['required', 'string', 'max:255'];
        //     $rules['certification_organisme']        = ['required', 'string', 'max:255'];
        //     $rules['certification_numero']           = ['nullable', 'string', 'max:100'];
        //     $rules['certification_date_obtention']   = ['nullable', 'date'];
        //     $rules['certification_date_expiration']  = ['nullable', 'date', 'after_or_equal:certification_date_obtention'];
        // }

        // // DÉTACHEMENT
        // if ($type === 'detachement') {
        //     $rules['detachement_structure']  = ['required', 'string', 'max:255'];
        //     $rules['detachement_pays']       = ['nullable', 'string', 'max:100'];
        //     $rules['detachement_date_debut'] = ['required', 'date'];
        //     $rules['detachement_date_fin']   = ['required', 'date', 'after:detachement_date_debut'];
        // }

        // Responsable requis SAUF si est_top
        if (in_array($type, ['promotion', 'mutation', 'changement_poste', 'reorganisation', 'detachement'], true)) {
            $rules['responsable_id'] = [
                'nullable',
                'required_unless:est_top,1',
                'exists:agents,id',
            ];
        }

        $validated = $request->validate($rules);

        // dd($validated);

        // ============================================================
        // 2. RÉCUPÉRATION DE L'AGENT
        // ============================================================
        $agent = Agent::findOrFail($validated['agent_id']);
        $user  = $agent->user;

        if (!$user) {
            return back()->with('error', "Cet agent n'a pas de compte utilisateur associé.");
        }

        // Récupération de l'affectation ACTIVE (peut être null)
        $affectation = AgentAffectation::where('agent_id', $agent->id)
            ->first();



        // ============================================================
        // 3. TRAITEMENT DANS UNE TRANSACTION
        // ============================================================
        try {
            DB::beginTransaction();

            // ========================================================
            // 3.1 GESTION DE L'AFFECTATION
            // ========================================================
            if (in_array($type, self::TYPES_AVEC_AFFECTATION, true)) {

                $direction   = Direction::findOrFail($validated['direction_id']);
                $departement = Departement::findOrFail($validated['departement_id']);
                $poste       = Poste::findOrFail($validated['poste_id']);

                // Si aucune affectation active → en créer une
                if (!$affectation) {
                    $affectation = new AgentAffectation();
                    $affectation->agent_id   = $agent->id;
                    $affectation->date_debut = $validated['date_effet'];
                }

                // Détecter un vrai changement (direction, département, poste)
                $changementReel =
                    $affectation->exists && (
                        (int) $affectation->direction_id   !== (int) $direction->id   ||
                        (int) $affectation->departement_id !== (int) $departement->id ||
                        (int) $affectation->poste_id       !== (int) $poste->id
                    );

                if ($changementReel) {
                    // Clôturer l'ancienne affectation
                    $affectation->date_fin = $validated['date_effet'];
                    $affectation->save();

                    // Créer la nouvelle
                    $affectation = new AgentAffectation();
                    $affectation->agent_id   = $agent->id;
                    $affectation->date_debut = $validated['date_effet'];
                }

                $affectation->direction_id   = $direction->id;
                $affectation->departement_id = $departement->id;
                $affectation->poste_id       = $poste->id;
                $affectation->service_id     = $validated['service_id'] ?? $affectation->service_id;

                // RESPONSABLE HIÉRARCHIQUE
                if (!empty($validated['est_top'])) {
                    // L'agent est le top → aucun supérieur
                    $affectation->est_top        = true;
                    $affectation->superviseur_id = null;
                } else {
                    $affectation->est_top = false;

                    if (!empty($validated['responsable_id'])) {
                        // Responsable choisi manuellement
                        $affectation->superviseur_id = $validated['responsable_id'];
                    } else {
                        // Fallback : auto-recherche (comportement d'origine)
                        $superieur = Agent::where('id', '!=', $agent->id)
                            ->whereHas('affectations', function ($query) use ($direction) {
                                $query->where('direction_id', $direction->id)
                                    ->first();
                            })
                            ->whereHas('user', function ($q) {
                                $q->whereHas('roles', function ($r) {
                                    $r->whereIn('name', ['n1', 'superviseur', 'rh', 'admin']);
                                });
                            })
                            ->orderBy('nom')
                            ->first();
                        $affectation->superviseur_id = $superieur?->id;
                    }
                }



                $affectation->save();

                // Mettre à jour le rang hiérarchique si fourni
                if (!empty($validated['rang_hierarchique_id'])) {
                    $agent->rang_hierarchique_id = $validated['rang_hierarchique_id'];
                }
            }

            // ========================================================
            // 3.2 GESTION DU STATUT
            // ========================================================
            $libelleStatut = null;

            if ($type === 'changement_statut') {
                $statut = collect(self::STATUTS)->firstWhere('id', (int) $validated['statut']);

                if (!$statut) {
                    DB::rollBack();
                    return back()->with('error', 'Statut invalide.');
                }

                $libelleStatut = $statut['libelle'];
                $agent->statut = $libelleStatut;
            }

            // ========================================================
            // 3.3 GESTION DU RÔLE
            // ========================================================
            $role = null;

            if ($type === 'changement_role') {
                $role = Role::find($validated['role']);

                if (!$role) {
                    DB::rollBack();
                    return back()->with('error', 'Rôle invalide.');
                }

                $user->syncRoles([$role->name]);
            }

            // ========================================================
            // 3.4 GESTION DU CHANGEMENT DE CONTRAT
            // ========================================================
            if ($type === 'changement_type_contrat') {
                $ancienContrat = Contrat::where('agent_id', $agent->id)
                    ->where('statut', 'actif')
                    ->latest()
                    ->first();

                if ($ancienContrat) {
                    $ancienContrat->statut   = 'termine';
                    $ancienContrat->date_fin = $validated['nouvelle_date_debut_contrat'];
                    $ancienContrat->save();
                }

                Contrat::create([
                    'agent_id'     => $agent->id,
                    'type_contrat' => $validated['nouveau_type_contrat'],
                    'date_debut'   => $validated['nouvelle_date_debut_contrat'],
                    'date_fin'     => $validated['nouvelle_date_fin_contrat'] ?? null,
                    'statut'       => 'actif',
                ]);
            }

            // ========================================================
            // 3.5 GESTION FORMATION
            // ========================================================
            // if ($type === 'formation') {
            //     $agent->formations()->create([
            //         'intitule'   => $validated['formation_intitule'],
            //         'organisme'  => $validated['formation_organisme'],
            //         'duree'      => $validated['formation_duree'] ?? null,
            //         'date_debut' => $validated['formation_date_debut'] ?? $validated['date_effet'],
            //         'date_fin'   => $validated['formation_date_fin'] ?? null,
            //         'statut'     => 'terminée',
            //     ]);
            // }

            // ========================================================
            // 3.6 GESTION CERTIFICATION
            // ========================================================
            // if ($type === 'certification') {
            //     $agent->certifications()->create([
            //         'intitule'        => $validated['certification_intitule'],
            //         'organisme'       => $validated['certification_organisme'],
            //         'numero'          => $validated['certification_numero'] ?? null,
            //         'date_obtention'  => $validated['certification_date_obtention'] ?? $validated['date_effet'],
            //         'date_expiration' => $validated['certification_date_expiration'] ?? null,
            //     ]);
            // }

            // ========================================================
            // 3.7 GESTION DÉTACHEMENT
            // ========================================================
            // if ($type === 'detachement') {
            //     $agent->detachements()->create([
            //         'structure'  => $validated['detachement_structure'],
            //         'pays'       => $validated['detachement_pays'] ?? null,
            //         'date_debut' => $validated['detachement_date_debut'],
            //         'date_fin'   => $validated['detachement_date_fin'],
            //         'statut'     => 'en_cours',
            //     ]);
            // }

            // ========================================================
            // 3.8 SAUVEGARDE DE L'AGENT
            // ========================================================
            $agent->save();

            // ========================================================
            // 3.9 HISTORIQUE DE CARRIÈRE
            // ========================================================
            $agent->carrieres()->create([
                'type_carriere'  => $type,
                'statut'         => $libelleStatut ?? $agent->statut,
                'role_id'        => $role?->id,
                'direction_id'   => $affectation?->direction_id,
                'departement_id' => $affectation?->departement_id,
                'service_id'     => $affectation?->service_id,
                'poste_id'       => $affectation?->poste_id,
                'date_effet'     => $validated['date_effet'],
                'motif'          => $validated['motif'],
                'commentaire'    => $validated['commentaire'] ?? null,
            ]);

            DB::commit();




            // ============================================================
            // 4. NOTIFICATION
            // ============================================================
            // try {
            //     $this->envoyerNotificationCarriere($agent, $user, $request);
            // } catch (\Throwable $e) {
            //     report($e);
            // }

            // ============================================================
            // 5. REDIRECTION
            // ============================================================
            return redirect()
                ->route('admins.agents.show', $agent->id)
                ->with('success', "La carrière de {$agent->nom} {$agent->prenom} a été mise à jour avec succès.")
                ->with('career_updated', true);
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()
                ->withInput()
                ->with('error', "Erreur lors de la mise à jour : " . $e->getMessage());
        }
    }

    public function updateCarriere(Request $request, HierarchieService $hierarchie)
    {
        $type = $request->input('type_carriere');

        // ============================================================
        // 1. VALIDATION
        // ============================================================
        $rules = [
            'agent_id'      => ['required', 'exists:agents,id'],
            'type_carriere' => [
                'required',
                'string',
                'in:promotion,mutation,changement_poste,changement_role,changement_statut,reorganisation,changement_type_contrat,formation,certification,detachement',
            ],
            'date_effet'    => ['required', 'date'],
            'motif'         => ['required', 'string', 'max:100'],
            'commentaire'   => ['nullable', 'string', 'max:1000'],
        ];

        $avecAffectation = in_array($type, self::TYPES_AVEC_AFFECTATION, true);

        if ($avecAffectation) {
            $rules['direction_id']         = ['required', 'exists:directions,id'];
            $rules['departement_id']       = ['nullable', 'exists:departements,id'];
            $rules['poste_id']             = ['required', 'exists:postes,id'];
            $rules['rang_hierarchique_id'] = ['nullable', 'exists:rangs_hierarchiques,id'];
            $rules['est_top']              = ['nullable', 'boolean'];
            $rules['responsable_id']       = ['nullable', 'exists:agents,id', 'different:agent_id'];
        }

        if ($type === 'changement_role') {
            $rules['role'] = ['required', 'exists:roles,id'];
        }

        if ($type === 'changement_statut') {
            $rules['statut'] = ['required', 'integer', 'between:1,' . count(self::STATUTS)];
        }

        if ($type === 'changement_type_contrat') {
            $rules['nouveau_type_contrat']        = ['required', 'string', 'in:CDI,CDD,Stage,Consultant,Interim,Autre'];
            $rules['nouvelle_date_debut_contrat'] = ['required', 'date'];
            $rules['nouvelle_date_fin_contrat']   = ['nullable', 'date', 'after:nouvelle_date_debut_contrat'];
        }

        if ($type === 'formation') {
            $rules['formation_intitule']   = ['required', 'string', 'max:255'];
            $rules['formation_organisme']  = ['required', 'string', 'max:255'];
            $rules['formation_duree']      = ['nullable', 'integer', 'min:0', 'max:10000'];
            $rules['formation_date_debut'] = ['nullable', 'date'];
            $rules['formation_date_fin']   = ['nullable', 'date', 'after_or_equal:formation_date_debut'];
        }

        if ($type === 'certification') {
            $rules['certification_intitule']        = ['required', 'string', 'max:255'];
            $rules['certification_organisme']       = ['required', 'string', 'max:255'];
            $rules['certification_numero']          = ['nullable', 'string', 'max:100'];
            $rules['certification_date_obtention']  = ['nullable', 'date'];
            $rules['certification_date_expiration'] = ['nullable', 'date', 'after_or_equal:certification_date_obtention'];
        }

        if ($type === 'detachement') {
            $rules['detachement_structure']  = ['required', 'string', 'max:255'];
            $rules['detachement_pays']       = ['nullable', 'string', 'max:100'];
            $rules['detachement_date_debut'] = ['required', 'date'];
            $rules['detachement_date_fin']   = ['required', 'date', 'after_or_equal:detachement_date_debut'];
        }

        $validated = $request->validate($rules, [
            'poste_id.required'        => 'Veuillez choisir le poste.',
            'direction_id.required'    => 'Veuillez choisir la direction.',
            'responsable_id.different' => "L'agent ne peut pas être son propre responsable hiérarchique.",
        ]);

        $agent = Agent::with('affectationActuelle')->findOrFail($validated['agent_id']);

        // Le compte utilisateur n'est indispensable que pour changer l'habilitation
        if ($type === 'changement_role' && !$agent->user) {
            return back()->withInput()->with('error', "Cet agent n'a pas de compte utilisateur : impossible de changer son habilitation.");
        }

        if ($avecAffectation) {
            $this->verifierCoherenceAffectation($validated);
        }

        // ============================================================
        // 2. TRAITEMENT
        // ============================================================
        try {
            $carriere = DB::transaction(function () use ($validated, $type, $agent, $avecAffectation, $hierarchie) {

                $affectation   = $agent->affectationActuelle;
                $libelleStatut = null;
                $role          = null;

                // ---------- 2.1 Affectation ----------
                if ($avecAffectation) {
                    $affectation = $this->appliquerAffectation($agent, $affectation, $validated, $hierarchie);
                }

                // ---------- 2.2 Statut ----------
                if ($type === 'changement_statut') {
                    $libelleStatut = self::STATUTS[(int) $validated['statut'] - 1]['libelle'];
                    $agent->statut = $libelleStatut;
                    $agent->save();
                }

                // ---------- 2.3 Habilitation ----------
                if ($type === 'changement_role') {
                    $role = Role::findOrFail($validated['role']);
                    $agent->user->syncRoles([$role->name]);
                }

                // ---------- 2.4 Contrat ----------
                if ($type === 'changement_type_contrat') {
                    Contrat::where('agent_id', $agent->id)
                        ->where('statut', 'actif')
                        ->update([
                            'statut'   => 'termine',
                            'date_fin' => $validated['nouvelle_date_debut_contrat'],
                        ]);

                    Contrat::create([
                        'agent_id'     => $agent->id,
                        'reference'    => $this->referenceContrat($agent, $validated['nouvelle_date_debut_contrat']),
                        'type_contrat' => $validated['nouveau_type_contrat'],
                        'date_debut'   => $validated['nouvelle_date_debut_contrat'],
                        'date_fin'     => $validated['nouvelle_date_fin_contrat'] ?? null,
                        'statut'       => 'actif',
                    ]);
                }

                // ---------- 2.5 Formation / certification ----------
                if ($type === 'formation') {
                    $this->enregistrerFormation($agent, [
                        'titre'      => $validated['formation_intitule'],
                        'organisme'  => $validated['formation_organisme'],
                        'date_debut' => $validated['formation_date_debut'] ?? $validated['date_effet'],
                        'date_fin'   => $validated['formation_date_fin'] ?? null,
                        'certificat' => null,
                        'statut'     => !empty($validated['formation_date_fin']) && $validated['formation_date_fin'] < now()->toDateString()
                            ? 'terminee' : 'en_cours',
                    ]);
                }

                if ($type === 'certification') {
                    $this->enregistrerFormation($agent, [
                        'titre'      => $validated['certification_intitule'],
                        'organisme'  => $validated['certification_organisme'],
                        'date_debut' => $validated['certification_date_obtention'] ?? $validated['date_effet'],
                        'date_fin'   => $validated['certification_date_expiration'] ?? null,
                        'certificat' => $validated['certification_numero'] ?? $validated['certification_intitule'],
                        'statut'     => 'certifiee',
                    ]);
                }

                // ---------- 2.6 Historique ----------
                return $agent->carrieres()->create([
                    'type_carriere'  => $type,
                    'statut'         => $libelleStatut ?? ($agent->statut ?: 'actif'),
                    'role_id'        => $role?->id,
                    'direction_id'   => $affectation?->direction_id,
                    'departement_id' => $affectation?->departement_id,
                    'service_id'     => $affectation?->service_id,
                    'poste_id'       => $affectation?->poste_id,
                    'date_effet'     => $validated['date_effet'],
                    'motif'          => $validated['motif'],
                    'commentaire'    => $this->commentaireCarriere($type, $validated),
                ]);
            });
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', "La mise à jour n'a pas pu être enregistrée. Détail : " . $e->getMessage());
        }

        // Notification de l'agent (applicative + email) : un échec d'envoi ne bloque pas l'enregistrement
        try {
            $this->envoyerNotificationCarriere($agent, $carriere);
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('admins.agents.show', $agent->id)
            ->with('success', "La carrière de {$agent->nom} {$agent->prenom} a été mise à jour avec succès.")
            ->with('career_updated', true);
    }

    /**
     * Le département doit appartenir à la direction, le poste au département
     * (ou, à défaut de département, à la direction).
     */
    private function verifierCoherenceAffectation(array $v): void
    {
        $erreurs = [];

        $departement = !empty($v['departement_id']) ? Departement::find($v['departement_id']) : null;
        $poste       = Poste::find($v['poste_id']);

        if ($departement && (int) $departement->direction_id !== (int) $v['direction_id']) {
            $erreurs['departement_id'] = "Le département « {$departement->libelle} » n'appartient pas à la direction choisie.";
        }

        if ($poste) {
            $posteDirection = $poste->direction_id ?: $poste->departement?->direction_id;

            if ($departement && $poste->departement_id && (int) $poste->departement_id !== (int) $departement->id) {
                $erreurs['poste_id'] = "Le poste « {$poste->libelle} » n'appartient pas au département choisi.";
            } elseif ($posteDirection && (int) $posteDirection !== (int) $v['direction_id']) {
                $erreurs['poste_id'] = "Le poste « {$poste->libelle} » n'appartient pas à la direction choisie.";
            }
        }

        if ($erreurs) {
            throw \Illuminate\Validation\ValidationException::withMessages($erreurs);
        }
    }

    /**
     * Met à jour l'affectation en cours ou, si la direction / le département / le poste
     * changent, clôt l'affectation en cours et en ouvre une nouvelle (historique conservé).
     */
    private function appliquerAffectation(Agent $agent, ?AgentAffectation $actuelle, array $v, HierarchieService $hierarchie): AgentAffectation
    {
        $departementId = !empty($v['departement_id']) ? (int) $v['departement_id'] : null;
        $rangId        = $v['rang_hierarchique_id'] ?? $actuelle?->rang_hierarchique_id;
        $rang          = $rangId ? RangHierarchique::find($rangId) : null;

        $changement = !$actuelle
            || (int) $actuelle->direction_id !== (int) $v['direction_id']
            || (int) $actuelle->departement_id !== (int) $departementId
            || (int) $actuelle->poste_id !== (int) $v['poste_id'];

        if ($changement) {
            if ($actuelle) {
                $actuelle->update([
                    'date_fin' => $v['date_effet'],
                    'statut'   => 'termine',
                ]);
            }

            $affectation = new AgentAffectation([
                'agent_id'           => $agent->id,
                'service_id'         => $actuelle && (int) $actuelle->departement_id === (int) $departementId ? $actuelle->service_id : null,
                'date_debut'         => $v['date_effet'],
                'statut'             => 'actif',
            ]);
        } else {
            $affectation = $actuelle;
        }

        $affectation->direction_id         = $v['direction_id'];
        $affectation->departement_id       = $departementId;
        $affectation->poste_id             = $v['poste_id'];
        $affectation->rang_hierarchique_id = $rangId;

        // Responsable hiérarchique : top (son propre supérieur), choisi, sinon proposé
        // (chef du département → directeur de la direction → Directeur Général).
        if (filter_var($v['est_top'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            $affectation->superieur_id = $agent->id;
        } elseif (!empty($v['responsable_id'])) {
            $affectation->superieur_id = $v['responsable_id'];
        } else {
            $proposition = $hierarchie->proposerSuperieur((int) $v['direction_id'], $departementId, $rang, $agent->id);
            $affectation->superieur_id = $proposition['agent']?->id;
        }

        $affectation->save();

        return $affectation;
    }

    /** Référence unique du contrat (colonne unique) : CTR-<matricule>-<AAAAMMJJ>[-n]. */
    private function referenceContrat(Agent $agent, string $dateDebut): string
    {
        $base = 'CTR-' . ($agent->matricule ?: $agent->id) . '-' . \Carbon\Carbon::parse($dateDebut)->format('Ymd');
        $reference = $base;

        for ($i = 2; Contrat::where('reference', $reference)->exists(); $i++) {
            $reference = $base . '-' . $i;
        }

        return $reference;
    }

    private function enregistrerFormation(Agent $agent, array $donnees): void
    {
        $formation = new Formation();
        $formation->agent_id = $agent->id;
        foreach ($donnees as $champ => $valeur) {
            $formation->{$champ} = $valeur;
        }
        $formation->save();
    }

    /**
     * Commentaire enregistré dans l'historique : le commentaire saisi, complété
     * des informations propres à la formation / certification / au détachement.
     */
    private function commentaireCarriere(string $type, array $v): ?string
    {
        $details = match ($type) {
            'formation' => array_filter([
                'Formation : ' . $v['formation_intitule'],
                'Organisme : ' . $v['formation_organisme'],
                !empty($v['formation_duree']) ? 'Durée : ' . $v['formation_duree'] . ' h' : null,
                !empty($v['formation_date_debut']) ? 'Du ' . \Carbon\Carbon::parse($v['formation_date_debut'])->format('d/m/Y')
                    . (!empty($v['formation_date_fin']) ? ' au ' . \Carbon\Carbon::parse($v['formation_date_fin'])->format('d/m/Y') : '') : null,
            ]),
            'certification' => array_filter([
                'Certification : ' . $v['certification_intitule'],
                'Organisme : ' . $v['certification_organisme'],
                !empty($v['certification_numero']) ? 'N° : ' . $v['certification_numero'] : null,
                !empty($v['certification_date_obtention']) ? 'Obtenue le ' . \Carbon\Carbon::parse($v['certification_date_obtention'])->format('d/m/Y') : null,
                !empty($v['certification_date_expiration']) ? 'Expire le ' . \Carbon\Carbon::parse($v['certification_date_expiration'])->format('d/m/Y') : null,
            ]),
            'detachement' => array_filter([
                'Détachement auprès de : ' . $v['detachement_structure'] . (!empty($v['detachement_pays']) ? ' (' . $v['detachement_pays'] . ')' : ''),
                'Du ' . \Carbon\Carbon::parse($v['detachement_date_debut'])->format('d/m/Y')
                    . ' au ' . \Carbon\Carbon::parse($v['detachement_date_fin'])->format('d/m/Y'),
            ]),
            default => [],
        };

        $texte = trim(implode("\n", array_filter([implode(' — ', $details), $v['commentaire'] ?? null])));

        return $texte !== '' ? $texte : null;
    }

    /**
     * Informe l'agent d'un événement de carrière (promotion, mutation…).
     * Remplace l'ancienne méthode inachevée (variables non définies + dd()).
     */
    public function envoyerNotificationCarriere(Agent $agent, Carriere $carriere): void
    {
        app(NotificationService::class)->envoyer($agent, new CarriereMiseAJour($agent, $carriere));
    }

    public function getAllDirectionPrametrer(string $code): View
    {

        // dd($code);
        // 1. Récupérer la direction
        $direction = Direction::where('code', $code)

            ->firstOrFail();

        // 2. Récupérer les agents actifs de cette direction
        //    On suppose qu'un agent a une affectation active pointant vers la direction
        $agents = Agent::query()
            ->where('statut', 'actif')
            ->whereHas('affectationActuelle', function ($q) use ($direction) {
                $q->where('direction_id', $direction->id);
            })
            ->with([
                'affectationActuelle' => function ($q) {
                    $q->with(['direction', 'departement', 'service', 'poste', 'superieur']);
                },
                'contacts',
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get()
            ->map(function ($agent) {
                // Enrichir chaque agent avec des données calculées
                $agent->poste_libelle = $agent->affectationActuelle?->poste?->libelle
                    ?? 'Poste non renseigné';
                $agent->email_pro = $agent->contacts?->email_pro
                    ?? $agent->email
                    ?? null;
                $agent->photo_url = $this->photoUrl($agent->matricule);

                return $agent;
            });

        // 3. Séparer Top Managers et Collaborateurs
        $topManagers = $agents->filter(fn($agent) => $this->estManager($agent->poste_libelle));
        $collaborateurs = $agents->reject(fn($agent) => $this->estManager($agent->poste_libelle));

        return view('directions', compact(
            'direction',
            'agents',
            'topManagers',
            'collaborateurs',
        ));
    }

    public function getDirection(): View
    {
        $directions = Direction::query()
            ->withCount([
                'agents' => function ($q) {
                    $q->where('statut', 'actif');
                },
            ])
            ->orderBy('libelle')
            ->get();

        return view('directions.index', compact('directions'));
    }

    /**
     * Détermine si un poste correspond à un rôle de manager.
     */
    private function estManager(?string $poste): bool
    {
        if (!$poste) {
            return false;
        }

        $posteLower = strtolower($poste);

        $motsCles = [
            'directeur',
            'directrice',
            'cto',
            'ceo',
            'manager',
            'responsable',
            'chef de',
            'chief of',
            'head of',
            'lead',
        ];

        foreach ($motsCles as $mot) {
            if (str_contains($posteLower, $mot)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Retourne l'URL de la photo ou un avatar par défaut.
     */
    private function photoUrl(?string $matricule): string
    {
        if (!$matricule) {
            return asset('assets/images/avatar-default.png');
        }

        $photoPath = public_path("assets/images/agents/IMG_{$matricule}.JPG");

        return file_exists($photoPath)
            ? asset("assets/images/agents/IMG_{$matricule}.JPG")
            : asset('assets/images/avatar-default.png');
    }

    public function presentationDirections()
    {
        $directions = Direction::query()
            ->orderBy('libelle')
            ->get();

        return view('directionsYako', compact('directions'));
    }
}
