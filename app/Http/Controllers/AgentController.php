<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\AgentAffectation;
use App\Models\AgentContact;
use App\Models\AgentUrgence;
use App\Models\Contrat;
use App\Models\DemandeConge;
use App\Models\Departement;
use App\Models\Direction;
use App\Models\Poste;
use App\Models\RangHierarchique;
use App\Models\Service;
use App\Models\User;
use App\Notifications\AgentCreatedNotification;
use App\Notifications\BienvenueCompteAgent;
use App\Services\HierarchieService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Storage;
use Symfony\Component\HttpFoundation\Response;



class AgentController extends Controller
{
    private const PER_PAGE = 20;

    /**
     * Liste paginée des agents avec filtres (statut, direction, département, recherche libre).
     */
    /**
     * Ancienne URL /admins/agents : la liste des agents est servie par listeAgents().
     */
    public function index(Request $request)
    {
        return redirect()->route('list_agents', $request->query());
    }





    public function create2()
    {


        // $superieursListe = Agent::role([
        //     'n1',
        //     'superviseur',
        //     'rh',
        //     'admin'
        // ])->orderBy('nom')->get(['id', 'nom', 'prenom']);

        // //         $superieursListe = Agent::where('rang', '<=', 4)
        // //             ->orderBy('nom')
        // //             ->get(['id', 'nom', 'prenom']);
        // //  $rangsHierarchiquesListe = RangHierarchique::orderBy('libelle')->get();

        // $rangsHierarchiquesListe = RangHierarchique::orderBy('niveau')->get();

        // $superieursListe = Agent::whereHas('rangHierarchique', function ($query) {
        //     $query->where('niveau', '<=', 4);
        //     })->orderBy('nom')->get(['id', 'nom', 'prenom']);

        // $directionsListe = Direction::orderBy('libelle')->get();
        // $departementsListe = Departement::orderBy('libelle')->get();
        // $servicesListe = Service::orderBy('libelle')->get();

        // $postesListe = Poste::orderBy('libelle')->get();

        // //je veux rang en ordre decroissant
        // // $rangsHierarchiquesListe = RangHierarchique::orderBy('niveau')->get()->reverse();
        // $rangsHierarchiquesListe = RangHierarchique::orderBy('libelle')->get();

        // return view('pages.admins.nouvel-agent', compact('directionsListe', 'departementsListe', 'servicesListe', 'postesListe', 'superieursListe', 'rangsHierarchiquesListe'));

        $directionsListe = Direction::orderBy('libelle')->get();
        $departementsListe = Departement::orderBy('libelle')->get();
        $servicesListe = Service::orderBy('libelle')->get();
        $postesListe = Poste::orderBy('libelle')->get();

        // Rangs hiérarchiques
        // Le niveau le plus élevé est affiché en premier
        $rangsHierarchiquesListe = RangHierarchique::orderBy('niveau')->get()->reverse();

        // Aucun supérieur n'est chargé au départ.
        // Il sera déterminé dynamiquement selon :
        // Direction + Département + Rang
        $superieursListe = collect();

        return view(
            'pages.admins.nouvel-agent',
            compact(
                'directionsListe',
                'departementsListe',
                'servicesListe',
                'postesListe',
                'superieursListe',
                'rangsHierarchiquesListe'
            )
        );
    }


    public function create()
    {


        // $superieursListe = Agent::role([
        //     'n1',
        //     'superviseur',
        //     'rh',
        //     'admin'
        // ])->orderBy('nom')->get(['id', 'nom', 'prenom']);

        // //         $superieursListe = Agent::where('rang', '<=', 4)
        // //             ->orderBy('nom')
        // //             ->get(['id', 'nom', 'prenom']);
        // //  $rangsHierarchiquesListe = RangHierarchique::orderBy('libelle')->get();

        // $rangsHierarchiquesListe = RangHierarchique::orderBy('niveau')->get();

        // $superieursListe = Agent::whereHas('rangHierarchique', function ($query) {
        //     $query->where('niveau', '<=', 4);
        //     })->orderBy('nom')->get(['id', 'nom', 'prenom']);

        // $directionsListe = Direction::orderBy('libelle')->get();
        // $departementsListe = Departement::orderBy('libelle')->get();
        // $servicesListe = Service::orderBy('libelle')->get();

        // $postesListe = Poste::orderBy('libelle')->get();

        // //je veux rang en ordre decroissant
        // // $rangsHierarchiquesListe = RangHierarchique::orderBy('niveau')->get()->reverse();
        // $rangsHierarchiquesListe = RangHierarchique::orderBy('libelle')->get();

        // return view('pages.admins.nouvel-agent', compact('directionsListe', 'departementsListe', 'servicesListe', 'postesListe', 'superieursListe', 'rangsHierarchiquesListe'));

        $directions = Direction::orderBy('libelle')->get();
        $departements = Departement::orderBy('libelle')->get();
        $services = Service::orderBy('libelle')->get();

        // Chaque poste porte la direction de son département (filtrage dans le formulaire)
        $postes = Poste::with('departement:id,direction_id')->orderBy('libelle')->get();

        // Catégories : de la direction générale (niveau 1) aux stagiaires
        $rangs = RangHierarchique::where('actif', true)->orderBy('niveau')->get();

        // Liste complète pour un choix manuel ; le supérieur conseillé est
        // proposé par le formulaire (route nouvel_agent.hierarchie).
        $superieurs = Agent::query()
            ->whereNotIn('statut', ['inactif', 'sorti'])
            ->with('affectationActuelle.poste')
            ->orderBy('nom')
            ->get(['id', 'nom', 'prenom', 'matricule']);

        $directionGeneraleId = app(HierarchieService::class)->directionGenerale()?->id;

        return view(
            'pages.admins.nouvel-agent',
            compact(
                'directions',
                'departements',
                'services',
                'postes',
                'superieurs',
                'rangs',
                'directionGeneraleId'
            )
        );
    }

    /**
     * Formulaire « Nouvel agent » : supérieur conseillé et responsable actuel
     * selon la direction, le département et la catégorie choisis (JSON).
     */
    public function hierarchieProposee(Request $request)
    {
        $validated = $request->validate([
            'direction_id'         => ['nullable', 'integer'],
            'departement_id'       => ['nullable', 'integer'],
            'rang_hierarchique_id' => ['nullable', 'integer'],
        ]);

        $service = app(HierarchieService::class);
        $rang = isset($validated['rang_hierarchique_id']) ? RangHierarchique::find($validated['rang_hierarchique_id']) : null;
        $directionId = $validated['direction_id'] ?? null;
        $departementId = $validated['departement_id'] ?? null;

        $proposition = $service->proposerSuperieur($directionId, $departementId, $rang);
        $responsable = $service->responsableActuel($directionId, $departementId, $rang);
        $equipe = $service->equipeARattacher($directionId, $departementId, $rang)->count();

        $resume = fn (?Agent $a) => $a ? [
            'id'        => $a->id,
            'nom'       => trim($a->prenom . ' ' . $a->nom),
            'matricule' => $a->matricule,
        ] : null;

        return response()->json([
            'type'               => $service->type($rang),
            'superieur'          => $resume($proposition['agent']),
            'raison'             => $proposition['raison'],
            'responsable_actuel' => $resume($responsable),
            'equipe'             => $equipe,
        ]);
    }
    /**
     * Fiche complète d'un agent, consultée par un administrateur ou un RH.
     */
    public function show(Agent $agent)
    {
        // Accès : RH / administrateur, l'agent lui-même ou son supérieur direct (N+1)
        $user = Auth::user();
        $moi  = $user->agent;
        $estRh = $user->hasAnyRole(['rh', 'admin']);
        $estMoi = $moi && (int) $moi->id === (int) $agent->id;
        $estSonN1 = $moi && (int) ($agent->affectationActuelle?->superieur_id) === (int) $moi->id;

        abort_unless($estRh || $estMoi || $estSonN1, 403, "Vous n'avez pas accès à cette fiche.");

        $agent->load([
            'contacts',
            'urgences',
            'affectations' => fn($q) => $q->orderByDesc('date_debut'),
            'affectations.direction',
            'affectations.departement',
            'affectations.service',
            'affectations.poste',
            'affectations.superviseur',
            'contrats' => fn($q) => $q->orderByDesc('date_debut'),
            'contrats.avenants',
            'connexions' => fn($q) => $q->latest()->limit(10),
        ]);

        $affectationActuelle = $agent->affectations->firstWhere('date_fin', null) ?? $agent->affectations->first();
        $contratActuel = $agent->contrats->firstWhere('statut', 'actif') ?? $agent->contrats->first();

        return view('pages.admins.fiche-agent', [
            'agent' => $agent,
            'affectationActuelle' => $affectationActuelle,
            'contratActuel' => $contratActuel,
            'anciennete' => $this->calculerAnciennete($contratActuel?->date_debut),
            'isAdminView'         => $estRh,            // true = RH regarde un agent, false = consultation
        ]);
    }

    /**
     * Met à jour l'identité, le contact et le contact d'urgence d'un agent.
     * Les changements d'affectation/contrat passent par des actions dédiées
     * (à créer : changerAffectation / renouvelerContrat) pour garder l'historique.
     */
    public function update2(Request $request, Agent $agent)
    {
        $validated = $this->validerAgent($request, $agent);

        $user = Auth()->user();







        $isAdminView = false;
        $estPropritaire = false;

        if ($agent->id == $user->id) {

            $estPropritaire = true;
            dd($agent, $validated, $user);
        } else {
            $rolePrincipal = $user->getRoleNames()->first() ?? 'agent';

            // Tous les rôles
            $tousLesRoles = $user->getRoleNames();

            // Flag admin
            $isAdminView = $user->hasAnyRole(['admin', 'rh']);
            dd($agent, $validated, $user, $tousLesRoles, $isAdminView);
        }

        if ($estPropritaire || $isAdminView) {

            DB::transaction(function () use ($validated, $agent) {
                $agent->update([
                    'identifiant_agent' => $validated['identifiant_agent'],
                    'matricule' => $validated['matricule'],
                    'nom' => $validated['nom'],
                    'prenom' => $validated['prenom'],
                    'sexe' => $validated['sexe'] ?? $agent->sexe,
                    'date_naissance' => $validated['date_naissance'] ?? $agent->date_naissance,
                    'lieu_naissance' => $validated['lieu_naissance'] ?? $agent->lieu_naissance,
                    'nationalite' => $validated['nationalite'] ?? $agent->nationalite,
                    'situation_familiale' => $validated['situation_familiale'] ?? $agent->situation_familiale,
                    'statut' => $validated['statut'] ?? $agent->statut,
                ]);

                $agent->contacts()->updateOrCreate(['agent_id' => $agent->id], [
                    'telephone_pro' => $validated['telephone_pro'] ?? null,
                    'telephone_perso' => $validated['telephone_perso'] ?? null,
                    'whatsapp' => $validated['whatsapp'] ?? null,
                    'email_pro' => $validated['email_pro'] ?? null,
                    'email_perso' => $validated['email_perso'] ?? null,
                    'adresse' => $validated['adresse'] ?? null,
                    'ville' => $validated['ville'] ?? null,
                    'commune' => $validated['commune'] ?? null,
                ]);

                if (!empty($validated['urgence_nom'])) {
                    $agent->urgences()->updateOrCreate(
                        ['agent_id' => $agent->id],
                        [
                            'nom' => $validated['urgence_nom'],
                            'telephone' => $validated['urgence_telephone'] ?? null,
                            'lien_parente' => $validated['urgence_lien_parente'] ?? null,
                            'adresse' => $validated['urgence_adresse'] ?? null,
                        ]
                    );
                }
            });


            if ($isAdminView) {
                return redirect()
                    ->route('admins.agents.show', $agent)
                    ->with('success', "Les informations de l'agent ont été mises à jour.");
            }

            if ($estPropritaire) {
                return redirect()
                    ->route('ficheAgent', $agent)
                    ->with('success', "Les informations de l'agent ont été mises à jour.");
            }
        }

        // return redirect()
        //     ->route('admins.agents.show', $agent)
        //     ->with('success', "Les informations de l'agent ont été mises à jour.");
    }

    public function update(Request $request, Agent $agent)
    {
        // ==================== 1. VALIDATION ====================
        $validated = $this->validerAgent($request, $agent);

    // ==================== 2. CONTEXTE UTILISATEUR ====================
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Vérifier si l'utilisateur courant EST cet agent
        $estProprietaire = $user->agent && $user->agent->id === $agent->id;

        // Vérifier si l'utilisateur est admin/rh
        $isAdminView = $user->hasAnyRole(['admin', 'rh']);

        // ==================== 3. AUTORISATION ====================
        if (!$estProprietaire && !$isAdminView) {
            abort(403, "Vous n'êtes pas autorisé à modifier ces informations.");
        }

        // ==================== 4. MISE À JOUR ====================
        DB::transaction(function () use ($validated, $agent, $isAdminView) {

            // ---------- Champs de base ----------
            $agent->update([
                'nom'                  => $validated['nom']                  ?? $agent->nom,
                'prenom'               => $validated['prenom']               ?? $agent->prenom,
                'sexe'                 => $validated['sexe']                 ?? $agent->sexe,
                'date_naissance'       => $validated['date_naissance']       ?? $agent->date_naissance,
                'lieu_naissance'       => $validated['lieu_naissance']       ?? $agent->lieu_naissance,
                'nationalite'          => $validated['nationalite']          ?? $agent->nationalite,
                'situation_familiale'  => $validated['situation_familiale']  ?? $agent->situation_familiale,
            ]);

            // ---------- Champs réservés ADMIN/RH ----------
            if ($isAdminView) {
                $agent->update([
                    'identifiant_agent' => $validated['identifiant_agent'] ?? $agent->identifiant_agent,
                    'matricule'         => $validated['matricule']         ?? $agent->matricule,
                    'statut'            => $validated['statut']            ?? $agent->statut,
                ]);
            }

            // ---------- Documents sociaux (admin/rh uniquement) ----------
            if ($isAdminView) {
                $agent->update([
                    'numero_cnps'         => $validated['numero_cnps']         ?? $agent->numero_cnps,
                    'numero_contribuable' => $validated['numero_contribuable'] ?? $agent->numero_contribuable,
                    'rib'                 => $validated['rib']                 ?? $agent->rib,
                ]);
            }

            // ---------- Contacts ----------
            $agent->contacts()->updateOrCreate(
                ['agent_id' => $agent->id],
                [
                    'telephone_pro'   => $validated['telephone_pro']   ?? null,
                    'telephone_perso' => $validated['telephone_perso'] ?? null,
                    'whatsapp'        => $validated['whatsapp']        ?? null,
                    'email_pro'       => $validated['email_pro']       ?? null,
                    'email_perso'     => $validated['email_perso']     ?? null,
                    'adresse'         => $validated['adresse']         ?? null,
                    'ville'           => $validated['ville']           ?? null,
                    'commune'         => $validated['commune']         ?? null,
                ]
            );

            // ---------- Contact d'urgence ----------
            if (!empty($validated['urgence_nom'])) {
                $agent->urgences()->updateOrCreate(
                    ['agent_id' => $agent->id],
                    [
                        'nom'          => $validated['urgence_nom'],
                        'telephone'    => $validated['urgence_telephone']    ?? null,
                        'lien_parente' => $validated['urgence_lien_parente'] ?? null,
                        'adresse'      => $validated['urgence_adresse']      ?? null,
                    ]
                );
            }
        });

        // ==================== 5. REDIRECTION ====================
        $message = "Les informations ont été mises à jour avec succès.";

        if ($isAdminView && !$estProprietaire) {
            return redirect()
                ->route('admins.agents.show', $agent)
                ->with('success', "Les informations de l'agent {$agent->nom} {$agent->prenom} ont été mises à jour.");
        }

        return redirect()
            ->route('ficheAgent')
            ->with('success', $message);
    }

    public function maMethode()
    {
        $user = auth()->user();
        $roles = $user->roles;                 // Collection

        // Option A — Un seul rôle attendu
        $roleName = $roles->first()?->name;    // "rh"
        // ou
        $roleName = $user->getRoleNames()->first();

        // Option B — Plusieurs rôles possibles
        $roleNames = $roles->pluck('name');    // Collection
        // ou
        $roleNames = $user->getRoleNames();

        // // Option C — Détection de rôle (le plus propre)
        // if ($user->hasRole('rh')) {
        //     // L'utilisateur est RH
        // }

        // if ($user->hasAnyRole(['admin', 'rh'])) {
        //     // L'utilisateur est admin OU rh
        // }

        // dd pour vérifier
        dd($roleName, $roleNames);
    }

    /**
     * Suppression logique d'un agent (SoftDeletes activé sur le modèle).
     */
    public function destroy(Agent $agent)
    {
        $agent->delete();

        return redirect()
            ->route('admins.agents.index')
            ->with('success', "L'agent {$agent->prenom} {$agent->nom} a été désactivé.");
    }

    /**
     * Fiche signalétique de l'agent connecté ("Mes données").
     * Remplace l'ancienne méthode retourneInfoAgent_All (variable $agent inexistante,
     * aucune récupération de l'agent réel).
     */
    public function moi()
    {
        //je veux faire une api qui renvoie les infos de l'agent connecté paramétré par l'id de l'utilisateur
        $agent = Auth::user()->agent()
            ->with([
                'contacts',
                'urgences',
                'affectations' => fn($q) => $q->whereNull('date_fin')->latest('date_debut')->limit(1),
                'affectations.direction',
                'affectations.departement',
                'affectations.service',
                'affectations.poste',
                'affectations.superviseur',
                'contrats' => fn($q) => $q->where('statut', 'actif')->latest('date_debut')->limit(1),
            ])
            ->firstOrFail();

        $affectationActuelle = $agent->affectations->first();
        $contratActuel = $agent->contrats->first();

        return view('admins.agents.fiche', [
            'agent' => $agent,
            'contact' => $agent->contacts,
            'urgence' => $agent->urgences->first(),
            'affectationActuelle' => $affectationActuelle,
            'contratActuel' => $contratActuel,
            'anciennete' => $this->calculerAnciennete($contratActuel?->date_debut),
        ]);
    }

    /**
     * Met à jour la photo de profil de l'agent connecté.
     * Convention de nommage reprise de la vue existante : IMG_{matricule}.JPG
     */
    public function mettreAJourPhoto(Request $request)
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:4096'],
        ]);

        $agent = Auth::user()->agent;

        if (!$agent) {
            abort(Response::HTTP_NOT_FOUND, 'Aucun agent rattaché à ce compte.');
        }

        $request->file('photo')->move(
            public_path('assets/images/agents'),
            "IMG_{$agent->matricule}.JPG"
        );

        return back()->with('success', 'Votre photo de profil a été mise à jour.');
    }

    /**
     * Calcule une ancienneté lisible ("2 ans 3 mois") à partir d'une date de début,
     * qui peut arriver en string faute de cast Carbon sur les modèles.
     */
    private function calculerAnciennete(string|Carbon|null $dateDebut): ?string
    {
        if (!$dateDebut) {
            return null;
        }

        $dateDebut = $dateDebut instanceof Carbon ? $dateDebut : Carbon::parse($dateDebut);
        $diff = $dateDebut->diff(now());

        return trim(
            ($diff->y > 0 ? $diff->y . ' an' . ($diff->y > 1 ? 's ' : ' ') : '') .
                ($diff->m > 0 ? $diff->m . ' mois ' : '') .
                ($diff->y === 0 && $diff->m === 0 ? $diff->d . ' jour' . ($diff->d > 1 ? 's' : '') : '')
        );
    }



    /**
     * Validation partagée entre store() et update().
     */
    private function validerAgent(Request $request, ?Agent $agent = null): array
    {
        return $request->validate([
            'user_id' => [Rule::requiredIf(!$agent), 'integer', 'exists:users,id'],
            'identifiant_agent' => ['required', 'string', 'max:50', Rule::unique('agents', 'identifiant_agent')->ignore($agent?->id)],
            'matricule' => ['required', 'string', 'max:50', Rule::unique('agents', 'matricule')->ignore($agent?->id)],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'sexe' => ['nullable', 'in:M,F'],
            'date_naissance' => ['nullable', 'date'],
            'lieu_naissance' => ['nullable', 'string', 'max:150'],
            'nationalite' => ['nullable', 'string', 'max:100'],
            'situation_familiale' => ['nullable', 'string', 'max:50'],
            'statut' => ['nullable', 'in:actif,inactif'],

            'telephone_pro' => ['nullable', 'string', 'max:30'],
            'telephone_perso' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email_pro' => ['nullable', 'email', 'max:150'],
            'email_perso' => ['nullable', 'email', 'max:150'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'ville' => ['nullable', 'string', 'max:100'],
            'commune' => ['nullable', 'string', 'max:100'],

            'urgence_nom' => ['nullable', 'string', 'max:150'],
            'urgence_telephone' => ['nullable', 'string', 'max:30'],
            'urgence_lien_parente' => ['nullable', 'string', 'max:100'],
            'urgence_adresse' => ['nullable', 'string', 'max:255'],

            'direction_id' => [Rule::requiredIf(!$agent), 'integer', 'exists:directions,id'],
            'departement_id' => [Rule::requiredIf(!$agent), 'integer', 'exists:departements,id'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'poste_id' => [Rule::requiredIf(!$agent), 'integer', 'exists:postes,id'],
            'superieur_id' => ['nullable', 'integer', 'exists:agents,id'],
            'date_embauche' => [Rule::requiredIf(!$agent), 'date'],

            'contrat_reference' => ['nullable', 'string', 'max:100'],
            'type_contrat' => [Rule::requiredIf(!$agent), 'string', 'max:20'],
            'contrat_date_fin' => ['nullable', 'date', 'after:date_embauche'],
            'salaire_base' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    /**
     * Retourne les informations complètes d'un agent, à partir de l'id de l'agent
     * lui-même (Agent::id), et non de l'id du compte utilisateur.
     * Route suggérée : GET /api/agents/{agentId}/infos
     */


    public function infoParAgent(int $agentId)
    {
        $agent = Agent::with([
            'contacts',
            'urgences',
            'habilitation',
            'affectations' => fn($q) => $q->orderBy('date_debut', 'desc'),
            'affectations.direction',
            'affectations.departement',
            'affectations.service',
            'affectations.poste',
            'affectations.superviseur',
            'contrats' => fn($q) => $q->where('statut', 'actif')
                ->orderBy('date_debut', 'desc'),

            // NOUVEAU
            'documents' => fn($q) => $q->orderBy('created_at', 'desc')->limit(20),
            'demandes'  => fn($q) => $q->orderBy('created_at', 'desc')->limit(20),
            'conges'    => fn($q) => $q->orderBy('date_debut', 'desc')->limit(20),
        ])->find($agentId);

        if (!$agent) {
            return response()->json(['message' => "Agent introuvable."], 404);
        }

        // ---------- Affectation active robuste ----------
        $affectationActuelle = $agent->affectations
            ->filter(fn($a) => empty($a->date_fin)
                || $a->date_fin === '0000-00-00'
                || $a->date_fin === '0000-00-00 00:00:00')
            ->sortByDesc('date_debut')
            ->first();

        if (!$affectationActuelle) {
            $affectationActuelle = $agent->affectations->sortByDesc('date_debut')->first();
        }

        $contratActuel = $agent->contrats->sortByDesc('date_debut')->first();
        $urgence       = $agent->urgences->first();

        // ---------- Supérieur ----------
        $contact_superieur   = null;
        $matricule_superieur = null;

        if ($affectationActuelle && $affectationActuelle->superviseur) {
            $sup = $affectationActuelle->superviseur;
            $contact_superieur   = $sup->contacts?->telephone_pro;
            $matricule_superieur = $sup->matricule;
        }

        // ---------- Historique carrière ----------
        $historique = $agent->carrieres()
            ->with(['direction', 'departement', 'poste', 'service', 'role'])
            ->orderBy('date_effet', 'desc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($c) {
                return [
                    'id'            => $c->id,
                    'date_effet'    => $c->date_effet
                        ? \Carbon\Carbon::parse($c->date_effet)->format('d/m/Y')
                        : '-',
                    'type_carriere' => $c->type_carriere ?? $c->motif ?? 'Évolution',
                    'motif'         => $c->motif,
                    'statut'        => $c->statut,
                    'direction'     => $c->direction?->libelle,
                    'departement'   => $c->departement?->libelle,
                    'service'       => $c->service?->libelle,
                    'poste'         => $c->poste?->libelle,
                    'role'          => $c->role?->name,
                    'commentaire'   => $c->commentaire,
                    'created_at'    => $c->created_at?->format('d/m/Y H:i'),
                ];
            })
            ->values()
            ->toArray();

        // ---------- DOCUMENTS ----------
        $documents = $agent->documents
            ->map(function ($d) {
                return [
                    'id'             => $d->id,
                    'type_document'  => $d->type_document,
                    'libelle'        => $d->libelle ?? $d->nom ?? null,
                    'nom_fichier'    => $d->nom_fichier ?? basename($d->chemin ?? ''),
                    'chemin'         => $d->chemin ?? null,
                    'url'            => !empty($d->chemin)
                        ? asset('storage/' . ltrim($d->chemin, '/'))
                        : null,
                    'taille'         => $d->taille ?? null,
                    'mime_type'      => $d->mime_type ?? null,
                    'statut'         => $d->statut ?? null,
                    'date_ajout'     => $d->created_at?->format('d/m/Y H:i'),
                    'date_expiration' => $d->date_expiration
                        ? \Carbon\Carbon::parse($d->date_expiration)->format('d/m/Y')
                        : null,
                ];
            })
            ->values()
            ->toArray();

        // ---------- DEMANDES RH ----------
        $demandes = $agent->demandes
            ->map(function ($d) {
                return [
                    'id'             => $d->id,
                    'reference'      => $d->reference ?? ('DEM-' . str_pad($d->id, 5, '0', STR_PAD_LEFT)),
                    'type_demande'   => $d->type_demande ?? $d->type ?? null,
                    'objet'          => $d->objet ?? $d->motif ?? null,
                    'description'    => $d->description ?? null,
                    'statut'         => $d->statut ?? null,
                    'priorite'       => $d->priorite ?? null,
                    'date_demande'   => $d->created_at?->format('d/m/Y H:i'),
                    'date_souhaitee' => $d->date_souhaitee
                        ? \Carbon\Carbon::parse($d->date_souhaitee)->format('d/m/Y')
                        : null,
                    'date_traitement' => $d->date_traitement
                        ? \Carbon\Carbon::parse($d->date_traitement)->format('d/m/Y H:i')
                        : null,
                    'traite_par'     => $d->traite_par ?? null,
                    'commentaire'    => $d->commentaire ?? null,
                ];
            })
            ->values()
            ->toArray();

        // ---------- CONGÉS ----------
        $conges = $agent->conges
            ->map(function ($c) {
                return [
                    'id'             => $c->id,
                    'reference'      => $c->reference ?? ('CGE-' . str_pad($c->id, 5, '0', STR_PAD_LEFT)),
                    'type_conge'     => $c->type_conge ?? $c->type ?? null,
                    'motif'          => $c->motif ?? null,
                    'date_debut'     => $c->date_debut
                        ? \Carbon\Carbon::parse($c->date_debut)->format('d/m/Y')
                        : null,
                    'date_fin'       => $c->date_fin
                        ? \Carbon\Carbon::parse($c->date_fin)->format('d/m/Y')
                        : null,
                    'nombre_jours'   => $c->nombre_jours
                        ?? ($c->date_debut && $c->date_fin
                            ? \Carbon\Carbon::parse($c->date_debut)
                            ->diffInDays(\Carbon\Carbon::parse($c->date_fin)) + 1
                            : null),
                    'statut'         => $c->statut ?? null,
                    'valide_par'     => $c->valide_par ?? null,
                    'date_validation' => $c->date_validation
                        ? \Carbon\Carbon::parse($c->date_validation)->format('d/m/Y H:i')
                        : null,
                    'commentaire'    => $c->commentaire ?? null,
                ];
            })
            ->values()
            ->toArray();

        // ---------- STATISTIQUES ----------
        $stats = [
            'documents' => [
                'total'    => $agent->documents->count(),
                'signes'   => $agent->documents->where('statut', 'signe')->count(),
                'en_attente' => $agent->documents->where('statut', 'en_attente')->count(),
            ],
            'demandes' => [
                'total'      => $agent->demandes->count(),
                'en_attente' => $agent->demandes->where('statut', 'en_attente')->count(),
                'validees'   => $agent->demandes->where('statut', 'valide')->count(),
                'refusees'   => $agent->demandes->where('statut', 'refuse')->count(),
            ],
            'conges' => [
                'total'      => $agent->conges->count(),
                'en_attente' => $agent->conges->where('statut', 'en_attente')->count(),
                'valides'    => $agent->conges->whereIn('statut', ['valide', 'approuve'])->count(),
                'jours_pris' => $agent->conges
                    ->whereIn('statut', ['valide', 'approuve'])
                    ->sum(fn($c) => $c->nombre_jours
                        ?? (\Carbon\Carbon::parse($c->date_debut)
                            ->diffInDays(\Carbon\Carbon::parse($c->date_fin)) + 1)),
            ],
        ];

        // ---------- RÉPONSE ----------
        return response()->json([
            'agent' => [
                'id'                  => $agent->id,
                'uuid'                => $agent->uuid,
                'identifiant_agent'   => $agent->identifiant_agent,
                'matricule'           => $agent->matricule,
                'nom'                 => $agent->nom,
                'prenom'              => $agent->prenom,
                'sexe'                => $agent->sexe,
                'date_naissance'      => $agent->date_naissance ? \Carbon\Carbon::parse($agent->date_naissance)->format('d/m/Y') : null,
                'lieu_naissance'      => $agent->lieu_naissance,
                'nationalite'         => $agent->nationalite,
                'situation_familiale' => $agent->situation_familiale,
                'statut'              => $agent->statut,
                'photo'               => "IMG_" . $agent->matricule . '.JPG',
                'photo_cv'            => $agent->photo_cv,
                'about_me'            => $agent->about_me,
            ],
            'contact' => $agent->contacts ? [
                'telephone_pro' => $agent->contacts->telephone_pro,
                'telephone_perso' => $agent->contacts->telephone_perso,
                'whatsapp' => $agent->contacts->whatsapp,
                'email_pro' => $agent->contacts->email_pro,
                'email_perso' => $agent->contacts->email_perso,
                'adresse' => $agent->contacts->adresse,
                'ville' => $agent->contacts->ville,
                'commune' => $agent->contacts->commune,
            ] : null,
            'urgence' => $urgence ? [
                'nom' => $urgence->nom,
                'telephone' => $urgence->telephone,
                'lien_parente' => $urgence->lien_parente,
                'adresse' => $urgence->adresse,
            ] : null,
            'affectation' => $affectationActuelle ? [
                // Identifiants : pré-remplissage du formulaire de carrière
                'direction_id'         => $affectationActuelle->direction_id,
                'departement_id'       => $affectationActuelle->departement_id,
                'service_id'           => $affectationActuelle->service_id,
                'poste_id'             => $affectationActuelle->poste_id,
                'rang_hierarchique_id' => $affectationActuelle->rang_hierarchique_id,
                'responsable_id'       => (int) $affectationActuelle->superieur_id === (int) $agent->id ? null : $affectationActuelle->superieur_id,
                'est_top'              => (int) $affectationActuelle->superieur_id === (int) $agent->id,
                'date_affectation'     => $affectationActuelle->date_debut
                    ? \Carbon\Carbon::parse($affectationActuelle->date_debut)->format('d/m/Y')
                    : null,
                'anciennete'           => $this->calculerAnciennete($affectationActuelle->date_debut),
                'direction'           => $affectationActuelle->direction?->libelle,
                'departement'         => $affectationActuelle->departement?->libelle,
                'service'             => $affectationActuelle->service?->libelle,
                'poste'               => $affectationActuelle->poste?->libelle,
                'superieur'           => $affectationActuelle->superviseur && (int) $affectationActuelle->superieur_id !== (int) $agent->id
                    ? mb_strtoupper($affectationActuelle->superviseur->nom) . ' ' . $affectationActuelle->superviseur->prenom
                    : ((int) $affectationActuelle->superieur_id === (int) $agent->id ? 'Aucun (sommet de la hiérarchie)' : null),
                'matricule_superieur' => $matricule_superieur,
                'contact_superieur'   => $contact_superieur,
                'date_debut'          => $affectationActuelle->date_debut,
                'date_fin'            => $affectationActuelle->date_fin,
            ] : null,
            'contrat' => $contratActuel ? [
                'type_contrat' => $contratActuel->type_contrat,
                'date_debut'   => $contratActuel->date_debut ? \Carbon\Carbon::parse($contratActuel->date_debut)->format('d/m/Y') : null,
                'date_fin'     => $contratActuel->date_fin ? \Carbon\Carbon::parse($contratActuel->date_fin)->format('d/m/Y') : null,
                'statut'       => $contratActuel->statut,
            ] : null,
            'habilitation' => $agent->habilitation ? [/* … idem … */] : null,

            // NOUVEAUX BLOCS
            'documents'   => $documents,
            'demandes'    => $demandes,
            'conges'      => $conges,
            'statistiques' => $stats,

            'anciennete'  => $this->calculerAnciennete($contratActuel?->date_debut),
            'historique'  => $historique,
            'formations'  => \App\Models\Formation::where('agent_id', $agent->id)
                ->orderByDesc('date_debut')
                ->get()
                ->map(fn ($f) => [
                    'intitule'   => $f->titre,
                    'organisme'  => $f->organisme,
                    'date_debut' => $f->date_debut ? \Carbon\Carbon::parse($f->date_debut)->format('d/m/Y') : null,
                    'date_fin'   => $f->date_fin ? \Carbon\Carbon::parse($f->date_fin)->format('d/m/Y') : null,
                    'certificat' => $f->certificat,
                    'statut'     => match ($f->statut) {
                        'en_cours'  => 'En cours',
                        'terminee'  => 'Terminée',
                        'certifiee' => 'Certification obtenue',
                        default     => $f->statut,
                    },
                ])
                ->values(),
        ]);
    }

    public function getRetourneMonEquipe()
    {
        //role superviseur : doit toute la direction
        //et n+1  doit voir toutes les affectations de l equipe


    }

    public function infoAgent(int $agentId)
    {
        $agent = Agent::with($this->relationsCompletesAgent())->find($agentId);

        if (!$agent) {
            return response()->json(['message' => "Agent introuvable."], 404);
        }

        // if ((string) $agent->uuid !== (string) Auth::id() && !Auth::user()->hasAnyRole(['admin', 'rh'])) {
        //     return response()->json(['message' => "Accès non autorisé."], 403);
        // }

        return response()->json($this->construireInfosAgent($agent));
    }

    /**
     * Relations nécessaires pour construireInfosAgent(), centralisées pour être
     * réutilisées à la fois par l'API et par les appels internes (dashboard, etc.).
     */
    public function relationsCompletesAgent2(): array
    {
        return [
            'contacts',
            'urgences',
            'habilitation',
            'affectations' => fn($q) => $q->whereNull('date_fin')->latest('date_debut')->limit(1),
            'affectations.direction',
            'affectations.departement',
            'affectations.service',
            'affectations.poste',
            'affectations.superviseur',
            'contrats' => fn($q) => $q->where('statut', 'actif')->latest('date_debut')->limit(1),
        ];
    }
    public function relationsCompletesAgent(): array
    {
        return [
            // Infos personnelles
            'contacts',
            'urgences',
            'habilitation',

            // Affectation + sous-relations
            'affectations' => fn($q) => $q->orderBy('date_debut', 'desc'),
            'affectations.direction',
            'affectations.departement',
            'affectations.service',
            'affectations.poste',
            'affectations.superviseur',
            'affectations.superviseur.contacts',

            // Contrats
            'contrats' => fn($q) => $q->orderBy('date_debut', 'desc'),

            // Carrière
            'carrieres.direction',
            'carrieres.departement',
            'carrieres.poste',
            'carrieres.service',
            'carrieres.role',

            // NOUVEAU
            'documents',
            'demandes',
            'conges',
        ];
    }
    /**
     * Construit le tableau d'infos complet d'un agent. L'agent passé en paramètre
     * doit déjà avoir ses relations chargées via relationsCompletesAgent().
     */
    public function construireInfosAgent3(Agent $agent): array
    {
        $affectationActuelle = $agent->affectations->first();
        $contratActuel = $agent->contrats->first();
        $urgence = $agent->urgences->first();

        return [
            'agent' => [
                'id' => $agent->id,
                'identifiant_agent' => $agent->identifiant_agent,
                'matricule' => $agent->matricule,
                'nom' => $agent->nom,
                'prenom' => $agent->prenom,
                'sexe' => $agent->sexe,
                'date_naissance' => $agent->date_naissance,
                'lieu_naissance' => $agent->lieu_naissance,
                'nationalite' => $agent->nationalite,
                'situation_familiale' => $agent->situation_familiale,
                'statut' => $agent->statut,
            ],
            'contact' => $agent->contacts ? [
                'telephone_pro' => $agent->contacts->telephone_pro,
                'telephone_perso' => $agent->contacts->telephone_perso,
                'whatsapp' => $agent->contacts->whatsapp,
                'email_pro' => $agent->contacts->email_pro,
                'email_perso' => $agent->contacts->email_perso,
                'adresse' => $agent->contacts->adresse,
                'ville' => $agent->contacts->ville,
                'commune' => $agent->contacts->commune,
            ] : null,
            'urgence' => $urgence ? [
                'nom' => $urgence->nom,
                'telephone' => $urgence->telephone,
                'lien_parente' => $urgence->lien_parente,
                'adresse' => $urgence->adresse,
            ] : null,
            'affectation' => $affectationActuelle ? [
                'direction' => $affectationActuelle->direction?->libelle,
                'departement' => $affectationActuelle->departement?->libelle,
                'service' => $affectationActuelle->service?->libelle,
                'poste' => $affectationActuelle->poste?->libelle,
                'superieur' => $affectationActuelle->superviseur
                    ? "{$affectationActuelle->superviseur->prenom} {$affectationActuelle->superviseur->nom}"
                    : null,
                'date_debut' => $affectationActuelle->date_debut,
            ] : null,
            'contrat' => $contratActuel ? [
                'type_contrat' => $contratActuel->type_contrat,
                'date_debut' => $contratActuel->date_debut,
                'date_fin' => $contratActuel->date_fin,
                'statut' => $contratActuel->statut,
            ] : null,
            'habilitation' => $agent->habilitation ? [
                'numero_carte_professionnelle' => $agent->habilitation->numero_carte_professionnelle,
                'expiration_carte' => $agent->habilitation->expiration_carte,
                'numero_permis_port_arme' => $agent->habilitation->numero_permis_port_arme,
                'expiration_permis' => $agent->habilitation->expiration_permis,
                'derniere_visite_medicale' => $agent->habilitation->derniere_visite_medicale,
                'prochaine_visite_medicale' => $agent->habilitation->prochaine_visite_medicale,
            ] : null,
            'anciennete' => $this->calculerAnciennete($contratActuel?->date_debut),
        ];
    }

    public function construireInfosAgent2(Agent $agent): array
    {
        // ---------- AFFECTATION ACTIVE (robuste) ----------
        $affectationActuelle = $agent->affectations
            ->filter(fn($a) => empty($a->date_fin)
                || $a->date_fin === '0000-00-00'
                || $a->date_fin === '0000-00-00 00:00:00')
            ->sortByDesc('date_debut')
            ->first()
            ?? $agent->affectations->sortByDesc('date_debut')->first();

        $contratActuel = $agent->contrats
            ->where('statut', 'actif')
            ->sortByDesc('date_debut')
            ->first()
            ?? $agent->contrats->sortByDesc('date_debut')->first();

        $urgence = $agent->urgences->first();

        // ---------- SUPÉRIEUR ----------
        $contact_superieur   = null;
        $matricule_superieur = null;

        if ($affectationActuelle && $affectationActuelle->superviseur) {
            $sup = $affectationActuelle->superviseur;
            $contact_superieur   = $sup->contacts?->telephone_pro;
            $matricule_superieur = $sup->matricule;
        }

        // ---------- DOCUMENTS ----------
        $documents = $agent->documents
            ->sortByDesc('created_at')
            ->take(20)
            ->map(function ($d) {
                return [
                    'id'              => $d->id,
                    'type_document'   => $d->type_document ?? null,
                    'libelle'         => $d->libelle ?? $d->nom ?? null,
                    'nom_fichier'     => $d->nom_fichier ?? basename($d->chemin ?? ''),
                    'chemin'          => $d->chemin ?? null,
                    'url'             => !empty($d->chemin)
                        ? asset('storage/' . ltrim($d->chemin, '/'))
                        : null,
                    'taille'          => $d->taille ?? null,
                    'mime_type'       => $d->mime_type ?? null,
                    'statut'          => $d->statut ?? null,
                    'date_ajout'      => $d->created_at?->format('d/m/Y H:i'),
                    'date_expiration' => $d->date_expiration
                        ? \Carbon\Carbon::parse($d->date_expiration)->format('d/m/Y')
                        : null,
                ];
            })
            ->values()
            ->toArray();

        // ---------- DEMANDES RH ----------
        $demandes = $agent->demandes
            ->sortByDesc('created_at')
            ->take(20)
            ->map(function ($d) {
                return [
                    'id'              => $d->id,
                    'reference'       => $d->reference
                        ?? ('DEM-' . str_pad($d->id, 5, '0', STR_PAD_LEFT)),
                    'type_demande'    => $d->type_demande ?? $d->type ?? null,
                    'objet'           => $d->objet ?? $d->motif ?? null,
                    'description'     => $d->description ?? null,
                    'statut'          => $d->statut ?? null,
                    'priorite'        => $d->priorite ?? null,
                    'date_demande'    => $d->created_at?->format('d/m/Y H:i'),
                    'date_souhaitee'  => $d->date_souhaitee
                        ? \Carbon\Carbon::parse($d->date_souhaitee)->format('d/m/Y')
                        : null,
                    'date_traitement' => $d->date_traitement
                        ? \Carbon\Carbon::parse($d->date_traitement)->format('d/m/Y H:i')
                        : null,
                    'traite_par'      => $d->traite_par ?? null,
                    'commentaire'     => $d->commentaire ?? null,
                ];
            })
            ->values()
            ->toArray();

        // ---------- CONGÉS ----------
        // Si votre relation conges() existe :
        $conges = $agent->conges
            ->sortByDesc('date_debut')
            ->take(20)
            ->map(function ($c) {
                $nbJours = $c->nombre_jours
                    ?? (($c->date_debut && $c->date_fin)
                        ? \Carbon\Carbon::parse($c->date_debut)
                        ->diffInDays(\Carbon\Carbon::parse($c->date_fin)) + 1
                        : null);

                return [
                    'id'              => $c->id,
                    'reference'       => $c->reference
                        ?? ('CGE-' . str_pad($c->id, 5, '0', STR_PAD_LEFT)),
                    'type_conge'      => $c->type_conge ?? $c->type ?? null,
                    'motif'           => $c->motif ?? null,
                    'date_debut'      => $c->date_debut
                        ? \Carbon\Carbon::parse($c->date_debut)->format('d/m/Y')
                        : null,
                    'date_fin'        => $c->date_fin
                        ? \Carbon\Carbon::parse($c->date_fin)->format('d/m/Y')
                        : null,
                    'nombre_jours'    => $nbJours,
                    'statut'          => $c->statut ?? null,
                    'valide_par'      => $c->valide_par ?? null,
                    'date_validation' => $c->date_validation
                        ? \Carbon\Carbon::parse($c->date_validation)->format('d/m/Y H:i')
                        : null,
                    'commentaire'     => $c->commentaire ?? null,
                ];
            })
            ->values()
            ->toArray();

        // ---------- STATISTIQUES ----------
        $stats = [
            'documents' => [
                'total'      => $agent->documents->count(),
                'signes'     => $agent->documents->where('statut', 'signe')->count(),
                'en_attente' => $agent->documents->where('statut', 'en_attente')->count(),
            ],
            'demandes' => [
                'total'      => $agent->demandes->count(),
                'en_attente' => $agent->demandes->where('statut', 'en_attente')->count(),
                'validees'   => $agent->demandes->whereIn('statut', ['valide', 'approuve'])->count(),
                'refusees'   => $agent->demandes->whereIn('statut', ['refuse', 'rejete'])->count(),
            ],
            'conges' => [
                'total'      => $agent->conges->count(),
                'en_attente' => $agent->conges->where('statut', 'en_attente')->count(),
                'valides'    => $agent->conges->whereIn('statut', ['valide', 'approuve'])->count(),
                'jours_pris' => $agent->conges
                    ->whereIn('statut', ['valide', 'approuve'])
                    ->sum(function ($c) {
                        return $c->nombre_jours
                            ?? (($c->date_debut && $c->date_fin)
                                ? \Carbon\Carbon::parse($c->date_debut)
                                ->diffInDays(\Carbon\Carbon::parse($c->date_fin)) + 1
                                : 0);
                    }),
            ],
        ];

        // ---------- RETOUR ----------
        return [
            'agent' => [
                'id'                  => $agent->id,
                'identifiant_agent'   => $agent->identifiant_agent,
                'matricule'           => $agent->matricule,
                'nom'                 => $agent->nom,
                'prenom'              => $agent->prenom,
                'sexe'                => $agent->sexe,
                'date_naissance'      => $agent->date_naissance,
                'lieu_naissance'      => $agent->lieu_naissance,
                'nationalite'         => $agent->nationalite,
                'situation_familiale' => $agent->situation_familiale,
                'statut'              => $agent->statut,
                'photo'               => "IMG_" . $agent->matricule . '.JPG',
            ],
            'contact' => $agent->contacts ? [
                'telephone_pro'   => $agent->contacts->telephone_pro,
                'telephone_perso' => $agent->contacts->telephone_perso,
                'whatsapp'        => $agent->contacts->whatsapp,
                'email_pro'       => $agent->contacts->email_pro,
                'email_perso'     => $agent->contacts->email_perso,
                'adresse'         => $agent->contacts->adresse,
                'ville'           => $agent->contacts->ville,
                'commune'         => $agent->contacts->commune,
            ] : null,
            'urgence' => $urgence ? [
                'nom'          => $urgence->nom,
                'telephone'    => $urgence->telephone,
                'lien_parente' => $urgence->lien_parente,
                'adresse'      => $urgence->adresse,
            ] : null,
            'affectation' => $affectationActuelle ? [
                'direction'           => $affectationActuelle->direction?->libelle,
                'departement'         => $affectationActuelle->departement?->libelle,
                'service'             => $affectationActuelle->service?->libelle,
                'poste'               => $affectationActuelle->poste?->libelle,
                'superieur'           => $affectationActuelle->superviseur
                    ? "{$affectationActuelle->superviseur->prenom} {$affectationActuelle->superviseur->nom}"
                    : null,
                'matricule_superieur' => $matricule_superieur,
                'contact_superieur'   => $contact_superieur,
                'date_debut'          => $affectationActuelle->date_debut,
                'date_fin'            => $affectationActuelle->date_fin,
            ] : null,
            'contrat' => $contratActuel ? [
                'type_contrat' => $contratActuel->type_contrat,
                'date_debut'   => $contratActuel->date_debut,
                'date_fin'     => $contratActuel->date_fin,
                'statut'       => $contratActuel->statut,
            ] : null,
            'habilitation' => $agent->habilitation ? [
                'numero_carte_professionnelle' => $agent->habilitation->numero_carte_professionnelle,
                'expiration_carte'             => $agent->habilitation->expiration_carte,
                'numero_permis_port_arme'      => $agent->habilitation->numero_permis_port_arme,
                'expiration_permis'            => $agent->habilitation->expiration_permis,
                'derniere_visite_medicale'     => $agent->habilitation->derniere_visite_medicale,
                'prochaine_visite_medicale'    => $agent->habilitation->prochaine_visite_medicale,
            ] : null,

            // NOUVEAUX BLOCS
            'documents'    => $documents,
            'demandes'     => $demandes,
            'conges'       => $conges,
            'statistiques' => $stats,

            'anciennete' => $this->calculerAnciennete($contratActuel?->date_debut),
        ];
    }

    public function construireInfosAgent(Agent $agent): array
    {
        $agent->load([
            'affectationActuelle.direction',
            'affectationActuelle.departement',
            'affectationActuelle.service',
            'affectationActuelle.poste',
            'affectationActuelle.superviseur.contacts',
            'contacts',
            'documents',
            'contrats',
            'demandes',
            'declarations',
        ]);

        // ============================================================
        // Helper : formatage de date safe (null → null)
        // ============================================================
        $safeDate = function ($date, string $format = 'd/m/Y'): ?string {
            if (! $date) return null;
            try {
                return \Carbon\Carbon::parse($date)->format($format);
            } catch (\Throwable $e) {
                return null;
            }
        };

        // ============================================================
        // 1. Demandes RH
        // ============================================================
        $demandes = $agent->demandes()
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($d) => [
                'id'           => $d->id,
                'reference'    => $d->reference ?? '#' . $d->id,
                'type_demande' => $d->typeDemande?->libelle ?? $d->type ?? 'Demande RH',
                'objet'        => $d->objet ?? null,
                'date_demande' => $d->created_at?->format('d/m/Y'),
                'statut'       => $d->statut,
            ]);

        $demandesStats = [
            'total'      => $agent->demandes()->count(),
            'en_attente' => $agent->demandes()->whereIn('statut', ['soumise', 'en_cours', 'a_traiter'])->count(),
            'validees'   => $agent->demandes()->whereIn('statut', ['valide', 'validee', 'approuve'])->count(),
            'refusees'   => $agent->demandes()->whereIn('statut', ['refuse', 'rejetee', 'rejete'])->count(),
        ];

        // ============================================================
        // 2. Congés
        // ============================================================
        $conges = \App\Models\DemandeConge::query()
            ->where('agent_id', $agent->id)
            ->with(['typeConge'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(fn($c) => [
                'id'           => $c->id,
                'reference'    => $c->reference ?? '#' . $c->id,
                'type_conge'   => $c->typeConge?->libelle ?? '—',
                'date_debut'   => $c->date_debut?->format('d/m/Y') ?? '—',
                'date_fin'     => $c->date_fin?->format('d/m/Y') ?? '—',
                'nombre_jours' => $c->nb_jours,
                'statut'       => $c->statut,
            ]);

        $congesStats = [
            'total'      => \App\Models\DemandeConge::where('agent_id', $agent->id)->count(),
            'en_attente' => \App\Models\DemandeConge::where('agent_id', $agent->id)
                ->whereIn('statut', ['EN_ATTENTE_N1', 'VALIDEE_N1'])
                ->count(),
            'valides'    => \App\Models\DemandeConge::where('agent_id', $agent->id)
                ->where('statut', 'VALIDEE_RH')
                ->count(),
            'jours_pris' => (float) \App\Models\DemandeConge::where('agent_id', $agent->id)
                ->where('statut', 'VALIDEE_RH')
                ->sum('nb_jours'),
            'jours_acquis' => 30, // à remplacer par un calcul depuis soldes_conges si dispo
        ];

        // ============================================================
        // 3. Documents
        // ============================================================
        $documents = $agent->documents()
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($d) => [
                'id'           => $d->id,
                'libelle'      => $d->libelle ?? $d->nom ?? $d->type_document,
                'type_document' => $d->type_document,
                'statut'       => $d->statut,
                'date_ajout'   => $d->created_at?->format('d/m/Y'),
                'url'          => $d->fichier ? \Storage::url($d->fichier) : null,
            ]);

        $documentsStats = [
            'total' => $agent->documents()->count(),
        ];

        // ============================================================
        // 4. Affectation
        // ============================================================
        $affectation = $agent->affectationActuelle;

        // ============================================================
        // 5. Contrat (safe, null si absent)
        // ============================================================
        $contrat = $agent->contrats()
            ->orderByDesc('date_debut')
            ->orderByDesc('id')
            ->first();

        $contratArray = null;

        if ($contrat) {
            $contratArray = [
                'type_contrat' => $contrat->typeContrat?->libelle
                    ?? $contrat->type
                    ?? null,
                'date_debut'   => $safeDate($contrat->date_debut),
                'date_fin'     => $safeDate($contrat->date_fin),
                'statut'       => $contrat->statut ?? null,
            ];
        }

        // ============================================================
        // 6. Ancienneté (safe, null si pas de contrat)
        // ============================================================
        $contratPremier = $agent->contrats()
            ->whereNotNull('date_debut')
            ->orderBy('date_debut')
            ->first();

        $anciennete = null;

        if ($contratPremier && $contratPremier->date_debut) {
            // « 5 ans 2 mois » (diffForHumans donnait « 5 ans 13 heures avant »)
            $anciennete = $this->calculerAnciennete($contratPremier->date_debut);
        }

        // ============================================================
        // 7. Tableau final
        // ============================================================
        return [
            'agent' => [
                'id'        => $agent->id,
                'nom'       => $agent->nom,
                'prenom'    => $agent->prenom,
                'matricule' => $agent->matricule,
                'email'     => $agent->email,
            ],

            'affectation' => $affectation ? [
                'poste'             => $affectation->poste?->libelle,
                'direction'         => $affectation->direction?->libelle,
                'departement'       => $affectation->departement?->libelle,
                'service'           => $affectation->service?->libelle,
                'superieur'         => $affectation->superviseur
                    ? trim($affectation->superviseur->nom . ' ' . $affectation->superviseur->prenom)
                    : null,
                'contact_superieur' => $affectation->superviseur?->contacts?->telephone_pro,
                'date_debut'        => $safeDate($affectation->date_debut),
            ] : null,

            'contrat'    => $contratArray,
            'anciennete' => $anciennete,
            'documents'  => $documents,
            'demandes'   => $demandes,
            'conges'     => $conges,

            'statistiques' => [
                'documents' => $documentsStats,
                'demandes'  => $demandesStats,
                'conges'    => $congesStats,
            ],
        ];
    }


    public function infoTousLesAgents()
    {
        $agents = Agent::with([
            'contacts',
            'urgences',
            'habilitation',

            'affectations' => fn($q) =>
            $q->whereNull('date_fin')
                ->latest('date_debut')
                ->limit(1),

            'affectations.direction',
            'affectations.departement',
            'affectations.service',
            'affectations.poste',
            'affectations.superviseur',
            'affectations.superviseur.contacts',

            'contrats' => fn($q) =>
            $q->where('statut', 'actif')
                ->latest('date_debut')
                ->limit(1),
        ])
            ->get();

        return response()->json([
            'status' => 'success',
            'count' => $agents->count(),
            'agents' => $agents->map(function ($agent) {

                $affectationActuelle = $agent->affectations->first();
                $contratActuel = $agent->contrats->first();
                $urgence = $agent->urgences->first();

                return [
                    'agent' => [
                        'id' => $agent->id,
                        'uuid' => $agent->uuid,
                        'identifiant_agent' => $agent->identifiant_agent,
                        'matricule' => $agent->matricule,
                        'nom' => $agent->nom,
                        'prenom' => $agent->prenom,
                        'sexe' => $agent->sexe,
                        'date_naissance' => $agent->date_naissance,
                        'lieu_naissance' => $agent->lieu_naissance,
                        'nationalite' => $agent->nationalite,
                        'situation_familiale' => $agent->situation_familiale,
                        'statut' => $agent->statut,
                        'photo' => $agent->matricule
                            ? "IMG_" . $agent->matricule . '.JPG'
                            : null,
                        'photo_cv' => $agent->photo_cv,
                        'about_me' => $agent->about_me,
                    ],

                    'contact' => $agent->contacts ? [
                        'telephone_pro' => $agent->contacts->telephone_pro,
                        'telephone_perso' => $agent->contacts->telephone_perso,
                        'whatsapp' => $agent->contacts->whatsapp,
                        'email_pro' => $agent->contacts->email_pro,
                        'email_perso' => $agent->contacts->email_perso,
                        'adresse' => $agent->contacts->adresse,
                        'ville' => $agent->contacts->ville,
                        'commune' => $agent->contacts->commune,
                    ] : null,

                    'urgence' => $urgence ? [
                        'nom' => $urgence->nom,
                        'telephone' => $urgence->telephone,
                        'lien_parente' => $urgence->lien_parente,
                        'adresse' => $urgence->adresse,
                    ] : null,

                    'affectation' => $affectationActuelle ? [
                        'direction' => $affectationActuelle->direction?->libelle,
                        'departement' => $affectationActuelle->departement?->libelle,
                        'service' => $affectationActuelle->service?->libelle,
                        'poste' => $affectationActuelle->poste?->libelle,

                        'superieur' => $affectationActuelle->superviseur
                            ? "{$affectationActuelle->superviseur->prenom} {$affectationActuelle->superviseur->nom}"
                            : null,

                        'matricule_superieur' =>
                        $affectationActuelle->superviseur?->matricule,

                        'contact_superieur' =>
                        $affectationActuelle->superviseur?->contacts?->telephone_pro,

                        'date_debut' => $affectationActuelle->date_debut,
                    ] : null,

                    'contrat' => $contratActuel ? [
                        'type_contrat' => $contratActuel->type_contrat,
                        'date_debut' => $contratActuel->date_debut,
                        'date_fin' => $contratActuel->date_fin,
                        'statut' => $contratActuel->statut,
                    ] : null,

                    'habilitation' => $agent->habilitation ? [
                        'numero_carte_professionnelle' =>
                        $agent->habilitation->numero_carte_professionnelle,

                        'expiration_carte' =>
                        $agent->habilitation->expiration_carte,

                        'numero_permis_port_arme' =>
                        $agent->habilitation->numero_permis_port_arme,

                        'expiration_permis' =>
                        $agent->habilitation->expiration_permis,

                        'derniere_visite_medicale' =>
                        $agent->habilitation->derniere_visite_medicale,

                        'prochaine_visite_medicale' =>
                        $agent->habilitation->prochaine_visite_medicale,
                    ] : null,

                    'anciennete' => $this->calculerAnciennete(
                        $contratActuel?->date_debut
                    ),
                ];
            })->values(),
        ]);
    }



    private function queryAgents()
    {
        return Agent::query()
            // ->whereNotIn('statut', ['inactif', 'Inactif', 'sorti', 'Sorti'])
            ->with([
                'contacts',
                'urgences',
                'habilitation',

                // Affectations en cours, la plus récente en premier.
                // (Pas de limit(1) : en Laravel 10 il s'appliquerait à TOUS les agents
                //  à la fois — un seul agent recevait alors son affectation.)
                'affectations' => fn($q) => $q->whereNull('date_fin')
                    ->orderByDesc('date_debut')
                    ->orderByDesc('id'),
                'affectations.direction',
                'affectations.departement',
                'affectations.service',
                'affectations.poste',
                'affectations.superviseur',
                'affectations.superviseur.contacts',

                // Tous les contrats, le plus récent en premier : le contrat actif sert
                // au type de contrat, le premier contrat à la date d'embauche (ancienneté).
                'contrats' => fn($q) => $q->orderByDesc('date_debut')->orderByDesc('id'),
            ]);
    }



    /**
     * Liste des agents (affichage RH).
     * Charge les relations nécessaires à la vue, applique les filtres optionnels
     * et retourne la vue avec les listes de référence pour les filtres.
     */
    public function listeAgents555(Request $request)
    {
        $mesAGENTS = $this->queryAgents()
            // Filtres optionnels (facultatifs, la vue peut aussi filtrer côté client)
            ->when($request->filled('recherche'), function ($q) use ($request) {
                $terme = $request->string('recherche');
                $q->where(function ($sub) use ($terme) {
                    $sub->where('nom', 'like', "%{$terme}%")
                        ->orWhere('prenom', 'like', "%{$terme}%")
                        ->orWhere('matricule', 'like', "%{$terme}%")
                        ->orWhere('identifiant_agent', 'like', "%{$terme}%");
                });
            })
            ->when(
                $request->filled('statut'),
                fn($q) =>
                $q->where('statut', $request->string('statut'))
            )
            ->when(
                $request->filled('direction_id'),
                fn($q) =>
                $q->whereHas(
                    'affectations',
                    fn($sub) =>
                    $sub->whereNull('date_fin')
                        ->where('direction_id', $request->integer('direction_id'))
                )
            )
            ->orderBy('nom')
            ->orderBy('prenom')
            // Si vous voulez tout charger d'un coup, remplacez paginate() par get()
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view(
            'pages.admins.liste-agents',
            array_merge(
                ['mesAGENTS' => $mesAGENTS],
                $this->donneesFormulaire()
            )
        );
    }


    public function updatePhoto222(Request $request, Agent $agent)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // dd($request->all());

        if (!$agent) {
            abort(Response::HTTP_NOT_FOUND, 'Aucun agent rattaché à ce compte.');
        }

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = "IMG_{$agent->matricule}." . $file->getClientOriginalExtension();

            $fileName = "IMG_{$agent->matricule}." . "JPG";

            // dd($fileName, $request->all());

            // Dossier de destination : public/assets/images/agents
            $destinationPath = public_path('assets/images/agents');

            // Créer le dossier s'il n'existe pas
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            // Déplacer et remplacer l'image existante
            $file->move($destinationPath, $fileName);

            $agent->photo = $fileName;
            $agent->save();
        }

        return redirect()->back()->with('success', 'La photo de profil a été mise à jour avec succès.');
    }

    /**
     * Photo de profil depuis "Ma fiche" : réservé à l'agent lui-même (ou aux RH).
     */
    public function updatePhoto(Request $request, Agent $agent)
    {
        $user = Auth::user();
        $estProprietaire = (int) ($user->agent?->id) === (int) $agent->id;

        abort_unless($estProprietaire || $user->hasAnyRole(['rh', 'admin']), 403);

        $this->enregistrerPhoto($request, $agent);

        return redirect()->back()->with('success', 'La photo de profil a été mise à jour.');
    }

    /**
     * Enregistre la photo sous public/assets/images/agents/IMG_<matricule>.JPG :
     * c'est le nom que toutes les vues utilisent pour afficher la photo.
     */
    private function enregistrerPhoto(Request $request, Agent $agent): void
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fileName = str_replace(' ', '', "IMG_{$agent->matricule}.JPG");
        $destinationPath = public_path('assets/images/agents');

        if (! File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $request->file('photo')->move($destinationPath, $fileName);

        $agent->photo = $fileName;
        $agent->save();
    }

    public function updatePhotoAdmin(Request $request, Agent $agent)
    {
        $this->enregistrerPhoto($request, $agent);

        return redirect()
            ->route('admins.agents.show', $agent->id)
            ->with('success', 'La photo de profil a été mise à jour.');
    }

    /**
     * Listes partagées par les formulaires d'ajout/modification d'agent.
     */


    private function donneesFormulaire(): array
    {
        return [
            'utilisateursDisponibles' => User::whereDoesntHave('agent')
                ->orderBy('name')
                ->get(),

            // Noms utilisés dans la vue liste-agents.blade.php
            'directions'   => Direction::orderBy('libelle')->get(),
            'departements' => Departement::orderBy('libelle')->get(),
            'services'     => Service::orderBy('libelle')->get(),
            'postes'       => Poste::orderBy('libelle')->get(),

            // Si la vue utilise aussi les "listes" pour les modales
            'directionsListe'   => Direction::orderBy('libelle')->get(),
            'departementsListe' => Departement::orderBy('libelle')->get(),
            'servicesListe'     => Service::orderBy('libelle')->get(),
            'postesListe'       => Poste::orderBy('libelle')->get(),

            'superieursListe' => Agent::orderBy('nom')->get(['id', 'nom', 'prenom']),
        ];
    }


    public function listeAgents222(Request $request)
    {
        $mesAGENTS = $this->queryAgents()
            // ->whereNotIn('statut', ['inactif', 'Inactif', 'sorti', 'Sorti'])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        // Préparation des données pour la vue (évite les calculs lourds dans Blade)
        $donnees = $this->preparerDonneesListe($mesAGENTS);

        return view(
            'pages.admins.liste-agents',
            array_merge(
                ['mesAGENTS' => $mesAGENTS],
                $donnees,
                $this->donneesFormulaire()
            )
        );
    }

    /**
     * Prépare les statistiques et listes dérivées pour la vue liste-agents
     * à partir d'une Collection (pas d'un paginator).
     */
    private function preparerDonneesListePourCollection($agents): array
    {
        $now = \Carbon\Carbon::now();

        $transformes = $agents->map(function ($agent) {
            $affectation = $agent->affectations->first();
            $contrat     = $agent->contrats->first(fn ($c) => strtolower((string) $c->statut) === 'actif');
            $embauche    = $agent->contrats->pluck('date_debut')->filter()->min();

            return [
                'agent'          => $agent,
                'affectation'    => $affectation,
                'contrat'        => $contrat,
                'contact'        => $agent->contacts,
                'direction'      => strtoupper($affectation?->direction?->libelle ?? ''),
                'departement'    => strtoupper($affectation?->departement?->libelle ?? ''),
                'service'        => strtoupper($affectation?->service?->libelle ?? ''),
                'poste'          => $affectation?->poste?->libelle ?? '-',
                'type_contrat'   => $contrat ? self::libelleTypeContrat($contrat->type_contrat) : null,
                'statut_libelle' => self::estActif($agent) ? 'Actif' : 'Inactif',
                'embauche'       => $embauche,
            ];
        });

        // Directions / départements / services uniques (uniquement ceux des agents)
        $directions = $transformes->pluck('affectation.direction')
            ->filter()->unique('id')->sortBy('libelle')->values();

        $departements = $transformes->pluck('affectation.departement')
            ->filter()->unique('id')->sortBy('libelle')->values();

        $services = $transformes->pluck('affectation.service')
            ->filter()->unique('id')->sortBy('libelle')->values();

        // Répartition contrats
        $repartitionContrats = $transformes->pluck('type_contrat')
            ->filter()->countBy()->sortDesc();

        $agentsSansContrat = $transformes->whereNull('type_contrat')->count();

        // Ancienneté
        // Ancienneté : depuis le premier contrat de l'agent (date d'embauche)
        $anciennetes = $transformes
            ->filter(fn($i) => $i['embauche'])
            ->map(function ($i) use ($now) {
                try {
                    return ['date' => \Carbon\Carbon::parse($i['embauche'])];
                } catch (\Exception $e) {
                    return null;
                }
            })->filter()->values();

        $ancienneteMoyenne = $anciennetes->isNotEmpty()
            ? round($anciennetes->avg(fn($i) => $i['date']->diffInYears($now)), 1)
            : 0;

        $nouvellesRecrues90j = $anciennetes
            ->filter(fn($i) => $i['date']->diffInDays($now) <= 90)->count();

        $embauchesCetteAnnee = $anciennetes
            ->filter(fn($i) => $i['date']->year === $now->year)->count();

        $agentsSansDateEmbauche = $agents->count() - $anciennetes->count();

        // Tranches ancienneté
        $tranchesAnciennete = [
            '< 1 an'      => 0,
            '1 - 3 ans'   => 0,
            '3 - 5 ans'   => 0,
            '5 - 10 ans'  => 0,
            '10 ans et +' => 0,
        ];
        foreach ($anciennetes as $item) {
            $annees = $item['date']->diffInYears($now);
            if ($annees < 1)        $tranchesAnciennete['< 1 an']++;
            elseif ($annees < 3)    $tranchesAnciennete['1 - 3 ans']++;
            elseif ($annees < 5)    $tranchesAnciennete['3 - 5 ans']++;
            elseif ($annees < 10)   $tranchesAnciennete['5 - 10 ans']++;
            else                    $tranchesAnciennete['10 ans et +']++;
        }

        // Agents par direction (groupement O(n))
        $agentsParDirection = $transformes
            ->filter(fn($i) => $i['affectation']?->direction)
            ->groupBy(fn($i) => $i['affectation']->direction->id)
            ->map->count();

        return [
            'agentsTransformes'      => $transformes,
            'totalAgents'            => $agents->count(),
            'agentsActifs'           => $agents->filter(fn ($a) => self::estActif($a))->count(),
            'agentsInactifs'         => $agents->reject(fn ($a) => self::estActif($a))->count(),
            'repartitionStatuts'     => $agents->countBy(fn ($a) => self::libelleStatut($a))->sortDesc(),
            'directions'             => $directions,
            'departements'           => $departements,
            'services'               => $services,
            'nombreDirections'       => $directions->count(),
            'repartitionContrats'    => $repartitionContrats,
            'agentsSansContrat'      => $agentsSansContrat,
            'agentsParDirection'     => $agentsParDirection,
            'ancienneteMoyenne'      => $ancienneteMoyenne,
            'nouvellesRecrues90j'    => $nouvellesRecrues90j,
            'embauchesCetteAnnee'    => $embauchesCetteAnnee,
            'agentsSansDateEmbauche' => $agentsSansDateEmbauche,
            'tranchesAnciennete'     => $tranchesAnciennete,
            'maxTranche'             => max($tranchesAnciennete) ?: 1,
        ];
    }

    /** Statut « actif », quelle que soit la casse saisie (actif, Actif, ACTIF). */
    public static function estActif($agent): bool
    {
        return strtolower(trim((string) $agent->statut)) === 'actif';
    }

    /** CDI, CDD… en majuscules ; les autres types avec une majuscule initiale. */
    public static function libelleTypeContrat(?string $type): string
    {
        $type = trim(str_replace('_', ' ', (string) $type));

        return in_array(strtoupper($type), ['CDI', 'CDD', 'CTT'], true)
            ? strtoupper($type)
            : \Illuminate\Support\Str::ucfirst(mb_strtolower($type));
    }

    /** Libellé du statut pour l'affichage (« Non renseigné » si vide). */
    public static function libelleStatut($agent): string
    {
        $statut = trim((string) $agent->statut);

        return $statut === '' ? 'Non renseigné' : \Illuminate\Support\Str::ucfirst(mb_strtolower($statut));
    }

    // public function listeAgents()
    // {
    //     $mesAGENTS = $this->queryAgents()
    //         // ->whereNotIn('statut', ['inactif', 'Inactif', 'sorti', 'Sorti'])
    //         ->orderBy('nom')->orderBy('prenom')
    //         ->get();                    // Tous les agents

    //     // $donnees = $this->preparerDonneesListe($mesAGENTS);

    //     // return response()->json(['exists' => $mesAGENTS]);
    //     return view(
    //         'pages.admins.liste-agents',
    //         array_merge(compact('mesAGENTS'), $this->donneesFormulaire())
    //     );
    // }

    public function listeAgents()
    {
        $mesAGENTS = $this->queryAgents()
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        // Préparer les données dérivées pour éviter les calculs lourds dans Blade
        $donnees = $this->preparerDonneesListePourCollection($mesAGENTS);

        return view(
            'pages.admins.liste-agents',
            array_merge(
                ['mesAGENTS' => $mesAGENTS],
                $donnees,
                $this->donneesFormulaire()
            )
        );
    }

    /**
     * Prépare les statistiques et listes dérivées pour la vue liste-agents.
     */
    private function preparerDonneesListe($agents): array
    {
        $now = \Carbon\Carbon::now();

        // Collection transformée pour éviter les accès répétés aux relations
        $transformes = $agents->getCollection()->map(function ($agent) {
            $affectation = $agent->affectations->first();
            $contrat     = $agent->contrats->first();

            return [
                'agent'        => $agent,
                'affectation'  => $affectation,
                'contrat'      => $contrat,
                'direction'    => strtoupper($affectation?->direction?->libelle ?? ''),
                'departement'  => strtoupper($affectation?->departement?->libelle ?? ''),
                'service'      => strtoupper($affectation?->service?->libelle ?? ''),
                'type_contrat' => $contrat
                    ? ucfirst(str_replace('_', ' ', $contrat->type_contrat))
                    : null,
            ];
        });

        // Répartition contrats
        $repartitionContrats = $transformes->pluck('type_contrat')
            ->filter()->countBy()->sortDesc();

        // Groupement par direction (O(n) au lieu de O(n²))
        $agentsParDirection = $transformes
            ->filter(fn($i) => $i['affectation']?->direction)
            ->groupBy(fn($i) => $i['affectation']->direction->id)
            ->map->count();

        // Directions / départements / services uniques
        $directions   = $transformes->pluck('affectation.direction')->filter()->unique('id')->sortBy('libelle')->values();
        $departements = $transformes->pluck('affectation.departement')->filter()->unique('id')->sortBy('libelle')->values();
        $services     = $transformes->pluck('affectation.service')->filter()->unique('id')->sortBy('libelle')->values();

        // Ancienneté
        $anciennetes = $transformes->filter(fn($i) => $i['contrat']?->date_debut)
            ->map(function ($i) use ($now) {
                $date = $i['contrat']->date_debut;
                if (!$date instanceof \Carbon\Carbon) {
                    try {
                        $date = \Carbon\Carbon::parse($date);
                    } catch (\Exception $e) {
                        return null;
                    }
                }
                return ['date' => $date];
            })->filter()->values();

        $ancienneteMoyenne = $anciennetes->isNotEmpty()
            ? round($anciennetes->avg(fn($i) => $i['date']->diffInYears($now)), 1)
            : 0;

        $tranchesAnciennete = [
            '< 1 an'      => 0,
            '1 - 3 ans'   => 0,
            '3 - 5 ans'   => 0,
            '5 - 10 ans'  => 0,
            '10 ans et +' => 0,
        ];

        foreach ($anciennetes as $item) {
            $annees = $item['date']->diffInYears($now);
            if ($annees < 1)        $tranchesAnciennete['< 1 an']++;
            elseif ($annees < 3)    $tranchesAnciennete['1 - 3 ans']++;
            elseif ($annees < 5)    $tranchesAnciennete['3 - 5 ans']++;
            elseif ($annees < 10)   $tranchesAnciennete['5 - 10 ans']++;
            else                    $tranchesAnciennete['10 ans et +']++;
        }

        return [
            'transformes'            => $transformes,
            'totalAgents'            => $agents->total(),
            'agentsActifs'           => $agents->where('statut', 'actif')->count(),
            'agentsInactifs'         => $agents->where('statut', '!=', 'actif')->count(),
            'directions'             => $directions,
            'departements'           => $departements,
            'services'               => $services,
            'nombreDirections'       => $directions->count(),
            'repartitionContrats'    => $repartitionContrats,
            'agentsSansContrat'      => $transformes->whereNull('type_contrat')->count(),
            'agentsParDirection'     => $agentsParDirection,
            'ancienneteMoyenne'      => $ancienneteMoyenne,
            'nouvellesRecrues90j'    => $anciennetes->filter(fn($i) => $i['date']->diffInDays($now) <= 90)->count(),
            'embauchesCetteAnnee'    => $anciennetes->filter(fn($i) => $i['date']->year === $now->year)->count(),
            'agentsSansDateEmbauche' => $agents->total() - $anciennetes->count(),
            'tranchesAnciennete'     => $tranchesAnciennete,
            'maxTranche'             => max($tranchesAnciennete) ?: 1,
        ];
    }



    public function store_old(Request $request)
    {
        $validated = $this->validerAgentCreation($request);

        // dd($request->all(), $validated);
        // Vérifier si le matricule existe déjà
        $matriculeExiste = Agent::where('matricule', $validated['matricule'])->exists();

        // dd($matriculeExiste);
        if ($matriculeExiste) {
            return back()
                ->withInput()
                ->withErrors([
                    'matricule' => 'Ce matricule est déjà utilisé par un autre agent.'
                ]);
        }

        $agent = DB::transaction(function () use ($validated) {

            $utilisateur = $this->creerCompteUtilisateur($validated);

            $agent = Agent::create([
                'uuid'              => $utilisateur->id,
                'identifiant_agent' => $validated['matricule'],
                'matricule'         => $validated['matricule'],
                'nom'               => $validated['nom'],
                'prenom'            => $validated['prenom'],
                'email'             => $validated['email'],
                'statut'            => 'actif',
            ]);

            AgentAffectation::create([
                'agent_id'       => $agent->id,
                'direction_id'   => $validated['direction_id'],
                'departement_id' => $validated['departement_id'],
                'service_id'     => $validated['service_id'] ?? null,
                'poste_id'       => $validated['poste_id'],
                'superieur_id'   => $validated['superieur_id'] ?? null,
                'date_debut'     => $validated['date_embauche'],
                'statut'         => 'actif',
            ]);

            AgentContact::create([
                'agent_id' => $agent->id,
                'email_pro'    => $validated['email'],
                'telephone_pro' => $validated['telephone'],
            ]);

            $contrat = [
                'agent_id'     => $agent->id,
                'reference'    => $validated['matricule'] ?? null,
                'type_contrat' => $validated['type_contrat'] ?? null,
                'date_debut'   => $validated['date_embauche'] ?? null,
                'date_fin'     => $validated['contrat_date_fin'] ?? null,
                'salaire_base' => $validated['salaire_base'] ?? null,
                'statut'       => 'actif',
            ];

            $contrat = array_map(
                fn($value) => $value === '' ? null : $value,
                $contrat
            );

            Contrat::create($contrat);

            return $agent;
        });

        // dd($agent);
        //$this->envoyerEmailInvitation($agent);

        // auth()->user()->notify(new AgentCreatedNotification($agent));

        // return redirect()
        //     ->route('admins.agents.show', $agent)
        //     ->with(
        //         'success',
        //         "L'agent {$agent->prenom} {$agent->nom} a été créé. Un email d'invitation doit lui être envoyé."
        //     );

        //////////////////////////////////////////////////
        // Remplacer :
        // return redirect()->route('admins.agents.index')->with('success', "L'agent a été créé avec succès.");

        $result = $this->infoParAgent($agent->id);

        return view('pages.admins.resume', [
            $result
        ])->with('success', "L'agent a été créé avec succès.");
    }



    public function store(Request $request)
    {

        $email = trim($request->input('email'));
        $matricule = trim($request->input('matricule'));

        # 1. Vérification de l'email dans la table users

        $agentEmail = null;
        $userEmail = User::where('email', $email)->first();

        if ($userEmail) {

            # 2. Récupération de l'agent lié à cet utilisateur et  adapter selon la relation entre users et agents
            $agentEmail = Agent::where('uuid', $userEmail->id)->first();

            $notification = "<strong>Un agent utilisant l'adresse email {$email} existe déjà.</strong><br><br>";

            if ($agentEmail) {

                return view(
                    'errors.index',
                    [
                        'code' => 402,
                        'title' => 'Opération impossible',
                        'message' => "Un utilisateur avec l'adresse email {$email} existe déjà.",
                        'agent' => $agentEmail,
                        'typeErreur' => 'email',
                        'reference' => 'EMAIL-' . $userEmail->id,
                        'homeUrl' => route('nouvel_agent'),
                    ]
                );
            } else {

                $notification .= "<br>L'utilisateur existe dans le système, mais aucun agent associé n'a été trouvé.";
            }
        }


        #2. Vérification du matricule dans la table agents

        $agentMatricule = Agent::where('matricule', $matricule)->first();

        if ($agentMatricule) {

            return view('errors.index', ['code' => 422, 'title' => 'Opération impossible', 'message' => "Un agent avec le matricule {$matricule} existe déjà.", 'agent' => $agentMatricule, 'typeErreur' => 'matricule', 'reference' => 'MATRICULE-' . $agentMatricule->id, 'homeUrl' => route('nouvel_agent'),]);
        }



        #3. Aucun doublon trouvé

        return $this->storeSAVE($request);
    }



    public function storeSAVE(Request $request)
    {

        // dd($request->all());
        // 1. Validation
        $validated = $this->validerAgentCreation($request);

        // 3. Création de l'agent + données associées
        $rattachement = $validated['rattacher_equipe'] ?? false;
        $equipeRattachee = 0;

        $agent = DB::transaction(function () use ($validated, $rattachement, &$equipeRattachee) {

            // Création du compte utilisateur
            $utilisateur = $this->creerCompteUtilisateur($validated);

            // Création de l'agent
            $agent = Agent::create([
                'uuid'              => $utilisateur->id,
                'identifiant_agent' => $validated['matricule'],
                'matricule'         => $validated['matricule'],
                'nom'               => $validated['nom'],
                'prenom'            => $validated['prenom'],
                'email'             => $validated['email'],
                'statut'            => 'actif',
            ]);

            // 4. Affectation (supérieur conseillé si aucun n'a été choisi)
            $hierarchie = app(HierarchieService::class);
            $rang = $validated['rang_hierarchique_id'] ? RangHierarchique::find($validated['rang_hierarchique_id']) : null;

            $superieurId = $validated['superieur_id']
                ?? $hierarchie->proposerSuperieur($validated['direction_id'], $validated['departement_id'], $rang, $agent->id)['agent']?->id;

            AgentAffectation::create([
                'agent_id'             => $agent->id,
                'direction_id'         => $validated['direction_id'],
                'departement_id'       => $validated['departement_id'],
                'service_id'           => $validated['service_id'] ?? null,
                'poste_id'             => $validated['poste_id'],
                'rang_hierarchique_id' => $validated['rang_hierarchique_id'],
                'superieur_id'         => $superieurId,
                'date_debut'           => $validated['date_embauche'],
                'statut'               => 'actif',
            ]);

            // Nouveau chef de département / directeur : il devient le supérieur de son équipe
            if ($rattachement) {
                $equipeRattachee = $hierarchie->rattacherEquipe(
                    $agent,
                    $validated['direction_id'],
                    $validated['departement_id'],
                    $rang
                );
            }

            // 5. Contact professionnel
            AgentContact::create([
                'agent_id'       => $agent->id,
                'email_pro'      => $validated['email'],
                'telephone_pro'  => $validated['telephone'],
            ]);

            // 6. Contrat
            $contrat = [
                'agent_id'     => $agent->id,
                'reference'    => $validated['matricule'] ?? null,
                'type_contrat' => $validated['type_contrat'] ?? null,
                'date_debut'   => $validated['date_embauche'] ?? null,
                'date_fin'     => $validated['contrat_date_fin'] ?? null,
                'salaire_base' => $validated['salaire_base'] ?? null,
                'statut'       => 'actif',
            ];

            // Transformer les chaînes vides en NULL
            $contrat = array_map(
                fn($value) => $value === '' ? null : $value,
                $contrat
            );

            Contrat::create($contrat);

            return $agent;
        });

        // 6 bis. Notifications : invitation à l'agent + information de l'équipe RH
        $this->envoyerEmailInvitation($agent);
        app(NotificationService::class)->envoyer(
            app(NotificationService::class)->equipeRh(),
            new AgentCreatedNotification($agent, auth()->user()?->name),
            exclureUserIds: array_filter([auth()->id()])
        );

        // 7. Recharger l'agent avec toutes les relations nécessaires
        $agent->load([
            'contacts',
            'urgences',
            'habilitation',

            'affectations' => function ($query) {
                $query->whereNull('date_fin')
                    ->latest('date_debut');
            },

            'affectations.direction',
            'affectations.departement',
            'affectations.service',
            'affectations.poste',
            'affectations.superviseur',
            'affectations.superviseur.contacts',

            'contrats' => function ($query) {
                $query->where('statut', 'actif')
                    ->latest('date_debut');
            },
        ]);

        // 8. Récupérer l'affectation actuelle
        $affectation = $agent->affectations->first();

        // 9. Récupérer le contrat actuel
        $contrat = $agent->contrats->first();

        // 10. Ajouter dynamiquement les propriétés attendues par le Blade
        $agent->telephone = $agent->contacts?->telephone_pro;

        $agent->direction = $affectation?->direction;
        $agent->departement = $affectation?->departement;
        $agent->service = $affectation?->service;
        $agent->poste = $affectation?->poste;
        $agent->superieur = $affectation?->superviseur;

        $agent->type_contrat = $contrat?->type_contrat;
        $agent->date_embauche = $contrat?->date_debut;
        $agent->contrat_date_fin = $contrat?->date_fin;

        // 11. Rôles disponibles pour le formulaire
        $roles = [
            'agent' => 'Agent',
            'manager' => 'Manager',
            'rh' => 'Ressources Humaines',
            'admin' => 'Administrateur',
        ];

        // 12. Afficher la page de résumé
        $message = "L'agent {$agent->prenom} {$agent->nom} a été créé avec succès.";
        if ($equipeRattachee > 0) {
            $message .= " {$equipeRattachee} collaborateur(s) lui sont désormais rattachés.";
        }

        return view('pages.admins.resume', [
            'agent' => $agent,
            'roles' => $roles,
        ])->with('success', $message);
    }

    /**
     * Validation dédiée à la création : identité minimale + affectation + contrat.
     * Distincte de validerAgent() qui reste utilisée par update() pour l'identité
     * complémentaire, le contact et l'urgence.
     */
    private function validerAgentCreation(Request $request): array
    {

        $validated = $request->validate([
            'email'     => ['required', 'email', 'max:150', 'unique:users,email'],
            'matricule' => ['required', 'string', 'max:50', 'unique:agents,matricule'],
            'telephone' => ['required', 'string', 'max:20'],
            'nom'       => ['required', 'string', 'max:100'],
            'prenom'    => ['required', 'string', 'max:100'],
            // 'role' => ['required', 'string', 'in:rh,admin,manager,superviseur,n+1,agent'],

            'rang_hierarchique_id' => ['nullable', 'integer', 'exists:rangs_hierarchiques,id'],
            'direction_id'         => ['nullable', 'integer', 'exists:directions,id'],
            'departement_id'       => ['nullable', 'integer', 'exists:departements,id'],
            'service_id'           => ['nullable', 'integer', 'exists:services,id'],
            'poste_id'             => ['nullable', 'integer', 'exists:postes,id'],
            'superieur_id'         => ['nullable', 'integer', 'exists:agents,id'],
            'rattacher_equipe'     => ['nullable', 'boolean'],
            'date_embauche'        => ['required', 'date'],

            'contrat_reference' => ['nullable', 'string', 'max:100'],
            'type_contrat'      => ['required', 'string', 'max:20'],
            'contrat_date_fin'  => ['nullable', 'date', 'after:date_embauche'],
            'salaire_base'      => ['nullable', 'numeric', 'min:0'],
        ]);

        return $this->validerAffectationInitiale($validated);
    }

    /**
     * Cohérence de l'affectation : direction ⊃ département ⊃ poste, et champs
     * exigés selon la fonction (directeur, chef de département…).
     */
    private function validerAffectationInitiale(array $v): array
    {
        $hierarchie = app(HierarchieService::class);
        $rang = ! empty($v['rang_hierarchique_id']) ? RangHierarchique::find($v['rang_hierarchique_id']) : null;
        $type = $hierarchie->type($rang);
        $erreurs = [];

        foreach (['rang_hierarchique_id', 'direction_id', 'departement_id', 'service_id', 'poste_id', 'superieur_id'] as $champ) {
            $v[$champ] = ! empty($v[$champ]) ? (int) $v[$champ] : null;
        }

        $departement = $v['departement_id'] ? Departement::find($v['departement_id']) : null;
        $poste = $v['poste_id'] ? Poste::with('departement')->find($v['poste_id']) : null;

        // Direction générale : direction fixée d'office
        if ($type === HierarchieService::TYPE_DIRECTION_GENERALE && ! $v['direction_id']) {
            $v['direction_id'] = $hierarchie->directionGenerale()?->id;
        }

        // Direction déduite du département ou du poste si elle manque
        $v['direction_id'] ??= $departement?->direction_id ? (int) $departement->direction_id : null;
        $v['direction_id'] ??= $poste?->departement?->direction_id ? (int) $poste->departement->direction_id : null;

        if ($type === HierarchieService::TYPE_DIRECTEUR) {
            // Un directeur dirige la direction : pas de département
            $v['departement_id'] = null;
            if (! $v['direction_id']) {
                $erreurs['direction_id'] = 'Choisissez la direction que ce directeur va diriger.';
            }
        }

        if ($type === HierarchieService::TYPE_CHEF_DEPARTEMENT && ! $v['departement_id']) {
            $erreurs['departement_id'] = 'Choisissez le département que ce chef va diriger.';
        }

        if ($departement && $v['direction_id'] && (int) $departement->direction_id !== $v['direction_id']) {
            $erreurs['departement_id'] = "Ce département n'appartient pas à la direction choisie.";
        }

        if ($poste && $poste->departement_id) {
            if ($v['departement_id'] && (int) $poste->departement_id !== $v['departement_id']) {
                $erreurs['poste_id'] = "Ce poste n'appartient pas au département choisi.";
            } elseif (! $v['departement_id'] && $v['direction_id'] && (int) $poste->departement?->direction_id !== $v['direction_id']) {
                $erreurs['poste_id'] = "Ce poste n'appartient pas à la direction choisie.";
            }
        }

        if (! empty($v['rattacher_equipe']) && ! in_array($rang?->code, ['CHEF_DEPARTEMENT', 'DIRECTEUR'], true)) {
            $v['rattacher_equipe'] = false;
        }

        if ($erreurs) {
            throw \Illuminate\Validation\ValidationException::withMessages($erreurs);
        }

        return $v;
    }

    /**
     * Crée le compte utilisateur associé à un nouvel agent, avec un mot de passe
     * temporaire aléatoire. À compléter : envoi d'un email d'invitation permettant
     * à l'agent de définir son propre mot de passe.
     */

    private function creerCompteUtilisateur(array $validated): User
    {
        // $password = $validated['matricule'] . strtoupper(substr($validated['nom'], 0, 3));
        $password = $validated['telephone'];

        $user = User::create([
            'name'     => trim($validated['prenom'] . ' ' . $validated['nom']),
            'email'    => $validated['email'],
            'password' => bcrypt($password),
        ]);

        $user->assignRole('agent');
        // Le rôle SI-RH choisi pour l'agent
        // $user->assignRole($validated['role'] ?? 'agent');
        return $user;
    }


    public function verifierMatricule(Request $request)
    {
        // if($request->ajax()) {

        // }

        $matricule = $request->input('matricule');
        $agent = Agent::where('matricule', $matricule)->first();
        if ($agent) {
            return response()->json(['exists' => true]);
        } else {
            return response()->json(['exists' => false]);
        }
    }


    public function afficheFicheAgent(Request $request)
    {
        // $id = $request->input('id');
        // $agent = Agent::find($id);
        // return view('pages.ficheAgent', compact('agent'));
        // dd(Auth::user()->agent);

        $agent = Auth::user()->agent;
        $user = Auth::user();
        $isAdminView = $user->hasAnyRole(['admin', 'rh']);

        // $agent->load([
        //     'contacts',
        //     'urgences',
        //     'affectations' => fn($q) => $q->orderByDesc('date_debut'),
        //     'affectations.direction',
        //     'affectations.departement',
        //     'affectations.service',
        //     'affectations.poste',
        //     'affectations.superviseur',
        //     'contrats' => fn($q) => $q->orderByDesc('date_debut'),
        //     'contrats.avenants',
        //     'connexions' => fn($q) => $q->latest()->limit(10),
        // ]);

        $agent->load([
            'contacts',
            'urgences',
            'habilitation',
            'affectations.direction',
            'affectations.departement',
            'affectations.service',
            'affectations.poste',
            'affectations.superviseur',
            'contrats',
            'carrieres.direction',
            'carrieres.departement',
            'carrieres.poste',
            'carrieres.service',
            'documents',
            'demandes',
            'conges',
            'connexions',
        ]);

        $affectationActuelle = $agent->affectations->firstWhere('date_fin', null) ?? $agent->affectations->first();
        $contratActuel = $agent->contrats->firstWhere('statut', 'actif') ?? $agent->contrats->first();

        // return view('pages.admins.fiche22', [
        //     'agent' => $agent,
        //     'affectationActuelle' => $affectationActuelle,
        //     'contratActuel' => $contratActuel,
        //     'anciennete' => $this->calculerAnciennete($contratActuel?->date_debut),
        //     'isAdminView'         => true | false,            // true = RH regarde un agent, false = self-service
        // ]);

        $anciennete = $this->calculerAnciennete($contratActuel?->date_debut);
        return view('pages.admins.fiche22', [
            'agent'               => $agent,
            'isAdminView'         => $isAdminView,
            'affectationActuelle' => $affectationActuelle,
            'contratActuel'       => $contratActuel,
            'anciennete'          => $anciennete,
            'showHistorique'      => $showHistorique ?? false,
        ]);
    }



    /**
     * Test d'envoi : renvoie l'email de bienvenue à l'utilisateur connecté.
     * Désactivé en production.
     */
    public function testEnvoiMail()
    {
        abort_if(app()->environment('production'), 404);

        $agent = Auth::user()?->agent;

        if (! $agent) {
            return response()->json(['success' => false, 'message' => 'Aucun agent associé à votre compte'], 404);
        }

        $ok = $this->envoyerEmailInvitation($agent);

        return response()->json([
            'success' => $ok,
            'message' => $ok
                ? 'Email envoyé à ' . app(NotificationService::class)->emailAgent($agent)
                : 'Échec de l\'envoi (voir storage/logs/laravel.log)',
        ], $ok ? 200 : 500);
    }

    /**
     * Envoie l'email de bienvenue / invitation au nouvel agent.
     * (L'adresse de test codée en dur a été supprimée : en recette,
     *  utiliser MAIL_REDIRECT_TO dans le .env.)
     */
    public function envoyerEmailInvitation(Agent $agent, $email = null): bool
    {
        $agent->loadMissing(['user', 'contacts']);

        $service = app(NotificationService::class);

        if (! $email && ! $service->emailAgent($agent)) {
            Log::warning('envoyerEmailInvitation - aucune adresse email pour l\'agent', ['agent_id' => $agent->id]);
            return false;
        }

        return $service->envoyer($email ?: $agent, new BienvenueCompteAgent($agent)) > 0;
    }

    public function resume(Agent $agent)
    {

        dd($agent);
        $agent->load(['direction', 'departement', 'service', 'poste', 'superieur']);

        return view('admins.agents.resume', [
            'agent' => $agent,
            'roles' => $this->rolesDisponibles(),
        ]);
    }

    /**
     * Attribue un rôle applicatif à l'agent (remplace ses rôles actuels).
     */
    public function habiliter(Request $request, Agent $agent)
    {
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(array_keys($this->rolesDisponibles()))],
        ]);

        abort_unless($agent->user, 422, "Cet agent n'a pas encore de compte utilisateur.");

        $role = \Spatie\Permission\Models\Role::findOrCreate($validated['role'], 'web');
        $agent->user->syncRoles([$role]);

        return redirect()
            ->route('admins.agents.show', $agent->id)
            ->with('success', "Le rôle « {$this->rolesDisponibles()[$validated['role']]} » a été attribué à {$agent->prenom} {$agent->nom}.");
    }

    /**
     * Ajoute un rôle à un agent sans retirer ses autres rôles.
     */
    public function donne_role(Request $request)
    {
        $validated = $request->validate([
            'agent_id' => ['required', 'integer', 'exists:agents,id'],
            'role'     => ['required', 'string', Rule::in(array_keys($this->rolesDisponibles()))],
        ]);

        $agent = Agent::with('user')->findOrFail($validated['agent_id']);

        if (! $agent->user) {
            return back()->with('error', "Aucun compte utilisateur n'est associé à cet agent.");
        }

        $agent->user->assignRole(\Spatie\Permission\Models\Role::findOrCreate($validated['role'], 'web'));

        return back()->with('success', "Rôle « {$this->rolesDisponibles()[$validated['role']]} » attribué à {$agent->prenom} {$agent->nom}.");
    }

    private function rolesDisponibles(): array
    {
        return [
            'agent'      => 'Agent (par défaut)',
            'n1'         => 'Responsable (N+1)',
            'manager'    => 'Directeur',
            'rh'         => 'Gestionnaire RH',
            'admin'      => 'Administrateur système',
            'conformite' => 'Responsable conformité',
        ];
    }




    public function resumetest($id)
    {
        // Récupérer l'agent avec ses relations
        $agent = Agent::with([
            'contacts',
            'urgences',
            'habilitation',

            'affectations' => function ($query) {
                $query->whereNull('date_fin')
                    ->latest('date_debut');
            },

            'affectations.direction',
            'affectations.departement',
            'affectations.service',
            'affectations.poste',
            'affectations.superviseur',
            'affectations.superviseur.contacts',

            'contrats' => function ($query) {
                $query->where('statut', 'actif')
                    ->latest('date_debut');
            },
        ])->find($id);

        // Agent introuvable
        if (!$agent) {
            abort(404, 'Agent introuvable.');
        }

        // Affectation actuelle
        $affectation = $agent->affectations->first();

        // Contrat actuel
        $contrat = $agent->contrats->first();

        // Ajouter les informations attendues par resume.blade.php
        $agent->telephone = $agent->contacts?->telephone_pro;

        $agent->direction = $affectation?->direction;
        $agent->departement = $affectation?->departement;
        $agent->service = $affectation?->service;
        $agent->poste = $affectation?->poste;
        $agent->superieur = $affectation?->superviseur;

        $agent->type_contrat = $contrat?->type_contrat;
        $agent->date_embauche = $contrat?->date_debut;
        $agent->contrat_date_fin = $contrat?->date_fin;

        // Rôles disponibles
        $roles = [
            'agent' => 'Agent',
            'manager' => 'Manager',
            'rh' => 'Ressources Humaines',
            'admin' => 'Administrateur',
        ];

        return view('pages.admins.resume', [
            'agent' => $agent,
            'roles' => $roles,
        ]);
    }
}
