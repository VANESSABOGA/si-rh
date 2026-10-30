<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatutDemandeConge;
use App\Http\Controllers\Controller;
use App\Http\Requests\RejeterCongeRequest;
use App\Http\Requests\ValiderCongeRequest;
use App\Models\Agent;
use App\Models\DemandeConge;
use App\Models\SoldeConge;
use App\Models\TypeConge;
use App\Services\CongeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CongeAdminController extends Controller
{
    public function __construct(private readonly CongeService $service) {}

    private function agentConnecte(): Agent
    {
        $agent = Auth::user()?->agent;
        if (! $agent) abort(403, "Aucun agent associé à ce compte.");
        return $agent;
    }

    /**
     * Liste globale avec filtres + KPIs.
     */
    public function index(Request $request): View
    {
        $query = DemandeConge::query()
            ->with(['agent', 'typeConge', 'manager', 'rh'])
            ->orderByDesc('created_at');

        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->whereHas('agent', function ($sub) use ($q) {
                $sub->where('nom', 'like', "%{$q}%")
                    ->orWhere('prenom', 'like', "%{$q}%")
                    ->orWhere('matricule', 'like', "%{$q}%");
            });
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->input('statut'));
        }

        if ($request->filled('type')) {
            $query->where('type_conge_id', $request->integer('type'));
        }

        if ($request->filled('du')) {
            $query->whereDate('date_debut', '>=', $request->input('du'));
        }

        if ($request->filled('au')) {
            $query->whereDate('date_debut', '<=', $request->input('au'));
        }

        $demandes = $query->paginate(20)->withQueryString();


        // KPIs
        $base = DemandeConge::query();




        $kpis = [
            'total'           => (clone $base)->count(),
            'attente_n1'      => (clone $base)->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)->count(),
            'attente_rh'      => (clone $base)->where('statut', StatutDemandeConge::VALIDEE_N1->value)->count(),
            'validees'        => (clone $base)->where('statut', StatutDemandeConge::VALIDEE_RH->value)->count(),
            'rejetees'        => (clone $base)->whereIn('statut', [
                StatutDemandeConge::REJETEE_N1->value,
                StatutDemandeConge::REJETEE_RH->value,
            ])->count(),
        ];

        $types = TypeConge::orderBy('libelle')->get();

        // dd($demandes, $kpis,$types);

        return view('conges.admin.index', compact('demandes', 'kpis', 'types'));
    }

    /**
     * Détail.
     */
    public function show(DemandeConge $demande): View
    {
        $this->authorize('view', $demande);

        $demande->load(['agent', 'typeConge', 'manager', 'rh', 'rejetePar']);

        return view('conges.admin.show', compact('demande'));
    }

    /**
     * Validation RH finale.
     */
    public function valider(ValiderCongeRequest $request, DemandeConge $demande): RedirectResponse
    {
        $this->authorize('validerRh', $demande);

        $rh = $this->agentConnecte();
        $this->service->validerRh($demande, $rh, $request->input('commentaire'));

        return redirect()
            ->route('admin.conges.show', $demande)
            ->with('success', 'Demande validée définitivement. Le solde a été débité.');
    }

    /**
     * Rejet RH.
     */
    public function rejeter(RejeterCongeRequest $request, DemandeConge $demande): RedirectResponse
    {
        $this->authorize('rejeter', $demande);

        $rh = $this->agentConnecte();
        $this->service->rejeter(
            $demande,
            $rh,
            $request->input('motif_rejet'),
            parN1: false
        );

        return redirect()
            ->route('admin.conges.show', $demande)
            ->with('success', 'Demande rejetée.');
    }

    /**
     * Vue des soldes par agent.
     */
    public function soldes2(Request $request): View
    {
        $annee = $request->integer('annee') ?: now()->year;

        $soldes = SoldeConge::query()
            ->with(['employe', 'typeConge'])
            ->where('annee', $annee)
            ->when($request->filled('type'), fn($q) => $q->where('type_conge_id', $request->integer('type')))
            ->paginate(30);

        $types = TypeConge::orderBy('libelle')->get();

        return view('conges.admin.soldes', compact('soldes', 'types', 'annee'));
    }

    /**
     * Mise à jour manuelle d'un solde (par RH).
     */
    public function updateSolde(Request $request, SoldeConge $solde): RedirectResponse
    {
        $data = $request->validate([
            'solde_initial' => ['required', 'numeric', 'min:0', 'max:365'],
            'solde_reporte' => ['required', 'numeric', 'min:0', 'max:365'],
        ]);

        $solde->update($data);

        return back()->with('success', 'Solde mis à jour.');
    }

    public function soldes(Request $request)
    {
        $annee = $request->integer('annee') ?: now()->year;

        $soldes = SoldeConge::query()
            ->with(['employe.affectationActuelle', 'typeConge'])
            ->where('annee', $annee)
            ->when($request->filled('type'), fn($q) => $q->where('type_conge_id', $request->integer('type')))
            ->orderBy('agent_id')
            ->paginate(30)
            ->withQueryString();

        $types = TypeConge::orderBy('libelle')->get();

        return view('conges.admin.soldes', compact('soldes', 'types', 'annee'));
    }


    public function indexEquipesOnly(Request $request): View
    {
        $user  = Auth::user();
        $agent = $user?->agent;

        abort_if(! $agent, 403, "Aucun agent associé à ce compte.");

        // ============================================================
        // Membres de l'équipe = agents dont je suis le N+1 (affectation active)
        // ============================================================
        $query = Agent::query()
            ->whereHas('affectationActuelle', function ($q) use ($agent) {
                $q->where('superieur_id', $agent->id)
                    ->where('statut', 'actif');
            })
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.poste',
            ]);

        // Filtres
        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('nom', 'like', "%{$q}%")
                    ->orWhere('prenom', 'like', "%{$q}%")
                    ->orWhere('matricule', 'like', "%{$q}%");
            });
        }

        $membres = $query->orderBy('nom')->orderBy('prenom')->get();

        // ============================================================
        // Congés en cours (pour badge "En congé jusqu'au")
        // ============================================================
        $agentIds = $membres->pluck('id');

        $congeEnCours = DemandeConge::query()
            ->whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::VALIDEE_RH->value)
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())
            ->orderByDesc('date_debut')
            ->get()
            ->keyBy('agent_id');

        // Marquer chaque membre comme "en congé actuellement"
        $membres->each(function ($m) use ($congeEnCours) {
            $m->en_conge_actuel = $congeEnCours->has($m->id);
        });

        // ============================================================
        // Demandes en attente de validation
        // ============================================================
        $demandesEnAttente = DemandeConge::query()
            ->whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)
            ->count();

        // Filtre statut (côté serveur, après chargement)
        if ($request->filled('statut')) {
            $statut = $request->input('statut');

            if ($statut === 'conge') {
                $membres = $membres->filter(fn($m) => $m->en_conge_actuel)->values();
            } elseif ($statut === 'present') {
                $membres = $membres->filter(fn($m) => ! $m->en_conge_actuel)->values();
            }
        }

        // dd($membres, $congeEnCours, $demandesEnAttente);

        return view('conges.mon-equipe', [
            'membres'           => $membres,
            'congeEnCours'      => $congeEnCours,
            'demandesEnAttente' => $demandesEnAttente,
            'filters'           => $request->only(['q', 'statut']),
        ]);
    }

    public function indexEquipes(Request $request): View
    {
        $user  = Auth::user();
        $agent = $user?->agent;

        abort_if(! $agent, 403, "Aucun agent associé à ce compte.");

        // ============================================================
        // NIVEAU 1 : mes N+1 directs
        // ============================================================
        $mesN1 = Agent::query()
            ->whereHas('affectationActuelle', function ($q) use ($agent) {
                $q->where('superieur_id', $agent->id)
                    ->where('statut', 'actif');
            })
            ->pluck('id');

        // ============================================================
        // NIVEAU 2 : agents dont mes N+1 sont le supérieur
        // ============================================================
        $mesN2 = Agent::query()
            ->whereHas('affectationActuelle', function ($q) use ($mesN1) {
                $q->whereIn('superieur_id', $mesN1)
                    ->where('statut', 'actif');
            })
            ->pluck('id');

        // ============================================================
        // TOUS : mes N+1 + leurs agents + moi (optionnel)
        // ============================================================
        $tousIds = $mesN1
            ->merge($mesN2)
            // ->push($agent->id) // décommente si tu veux t'inclure
            ->unique()
            ->values();

        // ============================================================
        // Requête principale : on charge tous ces agents
        // ============================================================
        $query = Agent::query()
            ->whereIn('id', $tousIds)
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.poste',
                'affectationActuelle.superviseur', // pour afficher le N+1 de chaque agent
            ]);

        // Filtre recherche
        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('nom', 'like', "%{$q}%")
                    ->orWhere('prenom', 'like', "%{$q}%")
                    ->orWhere('matricule', 'like', "%{$q}%");
            });
        }

        $membres = $query->orderBy('nom')->orderBy('prenom')->get();

        // Ajouter un marqueur "est-ce un N+1 direct ou un agent de N+1 ?"
        $membres->each(function ($m) use ($mesN1) {
            $m->est_n1_direct = $mesN1->contains($m->id);
        });

        // ============================================================
        // Congés en cours
        // ============================================================
        $agentIds = $membres->pluck('id');

        $congeEnCours = DemandeConge::query()
            ->whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::VALIDEE_RH->value)
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())
            ->orderByDesc('date_debut')
            ->get()
            ->keyBy('agent_id');

        $membres->each(function ($m) use ($congeEnCours) {
            $m->en_conge_actuel = $congeEnCours->has($m->id);
        });

        // ============================================================
        // Demandes en attente
        // ============================================================
        $demandesEnAttente = DemandeConge::query()
            ->whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)
            ->count();

        // ============================================================
        // Filtre statut
        // ============================================================
        if ($request->filled('statut')) {
            $statut = $request->input('statut');

            if ($statut === 'conge') {
                $membres = $membres->filter(fn($m) => $m->en_conge_actuel)->values();
            } elseif ($statut === 'present') {
                $membres = $membres->filter(fn($m) => !$m->en_conge_actuel)->values();
            } elseif ($statut === 'n1') {
                $membres = $membres->filter(fn($m) => $m->est_n1_direct)->values();
            } elseif ($statut === 'agents') {
                $membres = $membres->filter(fn($m) => !$m->est_n1_direct)->values();
            }
        }

        return view('conges.mon-equipe', [
            'membres'           => $membres,
            'congeEnCours'      => $congeEnCours,
            'demandesEnAttente' => $demandesEnAttente,
            'filters'           => $request->only(['q', 'statut']),
            'nbN1'              => $mesN1->count(),
            'nbTotal'           => $tousIds->count(),
        ]);
    }



    public function monEquipes(Request $request): View
    {
        $user  = Auth::user();
        $agent = $user?->agent;

        abort_if(! $agent, 403, "Aucun agent associé à ce compte.");

        // ============================================================
        // 1. Agents sous ma responsabilité DIRECTE
        // ============================================================
        $agentsDirects = Agent::query()
            ->whereNotIn('statut', ['inactif', 'Inactif', 'sorti', 'Sorti'])
            ->whereHas('affectationActuelle', function ($q) use ($agent) {
                $q->where('superieur_id', $agent->id)
                    ->where('statut', 'actif');
            })
            ->withCount(['subordonnes'])  // ← évite N+1 requêtes
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.poste',
                'affectationActuelle.superieur',
                'contacts',
            ])
            ->get();

        // ============================================================
        // 2. Séparer : N+1 (ont des subordonnés) vs agents directs
        // ============================================================
        $mesN1 = $agentsDirects
            ->filter(fn($a) => $a->subordonnes_count > 0)
            ->values();

        $mesAgentsDirects = $agentsDirects
            ->filter(fn($a) => $a->subordonnes_count === 0)
            ->values();

        // ============================================================
        // 3. Agents des N+1 (niveau 2)
        // ============================================================
        $idsN1 = $mesN1->pluck('id')->toArray();

        $agentsDesN1 = Agent::query()
            ->whereHas('affectationActuelle', function ($q) use ($idsN1) {
                $q->whereIn('superieur_id', $idsN1)
                    ->where('statut', 'actif');
            })
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.poste',
                'affectationActuelle.superieur',
                'contacts',
            ])
            ->get();

        // ============================================================
        // 4. TOUS LES IDS
        // ============================================================
        $tousIds = $mesN1->pluck('id')
            ->merge($agentsDesN1->pluck('id'))
            ->merge($mesAgentsDirects->pluck('id'))
            ->unique()
            ->values();

        // ============================================================
        // 5. Requête finale (recherche)
        // ============================================================
        $query = Agent::query()
            ->whereIn('id', $tousIds)
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.poste',
                'affectationActuelle.superieur',
                'contacts',
            ]);

        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('nom', 'like', "%{$q}%")
                    ->orWhere('prenom', 'like', "%{$q}%")
                    ->orWhere('matricule', 'like', "%{$q}%");
            });
        }

        $membres = $query->orderBy('nom')->orderBy('prenom')->get();

        // ============================================================
        // 6. MARQUEURS
        // ============================================================
        $membres->each(function ($m) use ($mesN1, $mesAgentsDirects) {
            $m->est_n1_direct    = $mesN1->contains('id', $m->id);
            $m->est_agent_direct = $mesAgentsDirects->contains('id', $m->id);
            $m->est_agent_de_n1  = !$m->est_n1_direct && !$m->est_agent_direct;
        });

        // ============================================================
        // 7. CONGÉS EN COURS
        // ============================================================
        $agentIds = $membres->pluck('id');

        $congeEnCours = DemandeConge::query()
            ->whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::VALIDEE_RH->value)
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())
            ->orderByDesc('date_debut')
            ->get()
            ->keyBy('agent_id');

        $membres->each(function ($m) use ($congeEnCours) {
            $m->en_conge_actuel = $congeEnCours->has($m->id);
        });

        // ============================================================
        // 8. DEMANDES EN ATTENTE
        // ============================================================
        $demandesEnAttente = DemandeConge::query()
            ->whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)
            ->count();

        // ============================================================
        // 9. FILTRE STATUT
        // ============================================================
        if ($request->filled('statut')) {
            $statut = $request->input('statut');

            $membres = match ($statut) {
                'conge'   => $membres->filter(fn($m) => $m->en_conge_actuel)->values(),
                'present' => $membres->filter(fn($m) => !$m->en_conge_actuel)->values(),
                'n1'      => $membres->filter(fn($m) => $m->est_n1_direct)->values(),
                'agents'  => $membres->filter(fn($m) => !$m->est_n1_direct)->values(),
                default   => $membres,
            };
        }

        // ============================================================
        // 10. GROUPEMENT PAR N+1
        // ============================================================
        $equipesParN1 = $mesN1->map(function ($n1) use ($membres) {
            return [
                'n1'     => $n1,
                'agents' => $membres
                    ->filter(fn($m) => (string) $m->affectationActuelle?->superieur_id === (string) $n1->id)
                    ->values(),
            ];
        });

        // Agents directs sans N+1
        $agentsDirectsFiltres = $membres
            ->filter(fn($m) => $m->est_agent_direct)
            ->values();

        return view('conges.mon-equipe', [
            'membres'              => $membres,
            'equipesParN1'         => $equipesParN1,
            'agentsDirectsFiltres' => $agentsDirectsFiltres,
            'congeEnCours'         => $congeEnCours,
            'demandesEnAttente'    => $demandesEnAttente,
            'filters'              => $request->only(['q', 'statut']),
            'nbN1'                 => $mesN1->count(),
            'nbAgents'             => $agentsDesN1->count() + $mesAgentsDirects->count(),
            'nbTotal'              => $tousIds->count(),
            'moi'                  => $agent,
            'monSuperieur'         => $agent->mon_superieur, // 👈 ton supérieur
        ]);
        //    return response()->json(
        //         [
        //             'membres'              => $membres,
        //             'equipesParN1'         => $equipesParN1,
        //             'agentsDirectsFiltres' => $agentsDirectsFiltres,
        //             'congeEnCours'         => $congeEnCours,
        //             'demandesEnAttente'    => $demandesEnAttente,
        //             'filters'              => $request->only(['q', 'statut']),
        //             'nbN1'                 => $mesN1->count(),
        //             'nbAgents'             => $agentsDesN1->count() + $mesAgentsDirects->count(),
        //             'nbTotal'              => $tousIds->count(),
        //             'moi'                  => $agent,
        //             'monSuperieur'         => $agent->mon_superieur, // 👈 ton supérieur
        //         ]

        //     );
    }


    public function organigramme_27102026(Request $request): View
    {
        $user  = Auth::user();
        $agent = $user?->agent;

        abort_if(! $agent, 403, "Aucun agent associé à ce compte.");

        // ============================================================
        // 1. Agents sous ma responsabilité DIRECTE
        // ============================================================
        $agentsDirects = Agent::query()
            ->whereHas('affectationActuelle', function ($q) use ($agent) {
                $q->where('superieur_id', $agent->id)
                    ->where('statut', 'actif');
            })
            ->withCount(['subordonnes'])
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.poste',
                'affectationActuelle.superieur',
                'contacts',
            ])
            ->orderBy('nom')
            ->get();

        // Séparer : N+1 vs agents directs
        $mesN1 = $agentsDirects
            ->filter(fn($a) => $a->subordonnes_count > 0)
            ->values();

        $mesAgentsDirects = $agentsDirects
            ->filter(fn($a) => $a->subordonnes_count === 0)
            ->values();

        // ============================================================
        // 2. Charger les agents de chaque N+1 (niveau 2)
        // ============================================================
        $idsN1 = $mesN1->pluck('id')->toArray();

        $agentsDesN1 = Agent::query()
            ->whereHas('affectationActuelle', function ($q) use ($idsN1) {
                $q->whereIn('superieur_id', $idsN1)
                    ->where('statut', 'actif');
            })
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.poste',
                'affectationActuelle.superieur',
                'contacts',
            ])
            ->orderBy('nom')
            ->get();

        // Grouper par N+1
        $agentsParN1 = $agentsDesN1->groupBy(function ($a) {
            return (string) $a->affectationActuelle?->superieur_id;
        });

        // Construire la structure arborescente
        $arbre = $mesN1->map(function ($n1) use ($agentsParN1) {
            return [
                'n1'     => $n1,
                'agents' => $agentsParN1->get((string) $n1->id, collect()),
            ];
        });

        // ============================================================
        // 3. KPI
        // ============================================================
        $tousIds = $mesN1->pluck('id')
            ->merge($agentsDesN1->pluck('id'))
            ->merge($mesAgentsDirects->pluck('id'))
            ->unique()
            ->values();

        $agentIds = $tousIds;

        $congeEnCours = DemandeConge::query()
            ->whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::VALIDEE_RH->value)
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())
            ->orderByDesc('date_debut')
            ->get()
            ->keyBy('agent_id');

        // ============================================================
        // Marquer les congés en cours (objets modifiés par référence)
        // ============================================================
        foreach ($arbre as $bloc) {
            $bloc['n1']->en_conge_actuel = $congeEnCours->has($bloc['n1']->id);

            foreach ($bloc['agents'] as $a) {
                $a->en_conge_actuel = $congeEnCours->has($a->id);
            }
        }

        $mesAgentsDirects->each(function ($m) use ($congeEnCours) {
            $m->en_conge_actuel = $congeEnCours->has($m->id);
        });


        return view('conges.organigramme', [
            'moi'                  => $agent,
            'monSuperieur'         => $agent->mon_superieur,
            'arbre'                => $arbre,
            'agentsDirects'        => $mesAgentsDirects,
            'nbN1'                 => $mesN1->count(),
            'nbAgentsDesN1'        => $agentsDesN1->count(),
            'nbAgentsDirects'      => $mesAgentsDirects->count(),
            'nbTotal'              => $tousIds->count(),
            'demandesEnAttente'    => 0, // optionnel : compter les congés N1
        ]);
    }

    // ============================================================
    // ORGANIGRAMME RÉCURSIF (N+1 à N+4)
    // ============================================================

    public function organigramme(Request $request): View
    {
        $user  = Auth::user();
        $agent = $user?->agent;

        abort_if(! $agent, 403, "Aucun agent associé à ce compte.");

        // 1. Construction de l'arbre récursif
        $arbre = $this->construireArbreRecursif($agent, profondeurMax: 10);

        // 2. Tous les IDs présents dans l'arbre
        $tousLesIds = $this->collecterIdsArbre($arbre);

        // 3. Congés en cours
        $congeEnCours = DemandeConge::query()
            ->whereIn('agent_id', $tousLesIds)
            ->where('statut', StatutDemandeConge::VALIDEE_RH->value)
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())
            ->orderByDesc('date_debut')
            ->get()
            ->keyBy('agent_id');

        // 4. Marquage récursif des congés
        $this->marquerCongesRecursif($arbre, $congeEnCours);

        // 5. KPIs
        $nbTotal     = count($tousLesIds);
        $nbParNiveau = $this->compterParNiveau($arbre);

        return view('conges.organigramme', [
            'moi'               => $agent,
            'monSuperieur'      => $agent->mon_superieur,
            'arbre'             => $arbre,
            'nbTotal'           => $nbTotal,
            'nbParNiveau'       => $nbParNiveau,
            'demandesEnAttente' => DemandeConge::query()
                ->whereIn('agent_id', $tousLesIds)
                ->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)
                ->count(),
        ]);
    }

    private function construireArbreRecursif(Agent $racine, int $profondeurMax = 10): array
    {
        return $this->chargerEnfants($racine, niveau: 1, profondeurMax: $profondeurMax);
    }


    private function chargerEnfants(Agent $parent, int $niveau, int $profondeurMax): array
    {
        if ($niveau > $profondeurMax) {
            return [];
        }

        $enfants = Agent::query()
            // ->whereNotIn('statut', ['inactif', 'Inactif', 'sorti', 'Sorti'])
            ->whereHas('affectationActuelle', function ($q) use ($parent) {
                $q->where('superieur_id', $parent->id)
                    ->where('statut', 'actif');
            })
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',   // ← déjà chargé
                'affectationActuelle.service',       // ← déjà chargé
                'affectationActuelle.poste',
                'affectationActuelle.superviseur',
                'contacts',
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return $enfants->map(function ($enfant) use ($niveau, $profondeurMax) {
            $aff = $enfant->affectationActuelle;

            // Détermination du rôle selon le niveau
            $roleLabel = match (true) {
                $niveau === 1 => 'Chef de Département',
                $niveau === 2, $niveau === 3 => 'Chef de Service',
                default => 'Agent',
            };

            // Icône associée
            $roleIcon = match (true) {
                $niveau === 1 => 'bx-building-house',
                $niveau === 2, $niveau === 3 => 'bx-buildings',
                default => 'bx-user',
            };

$subordonnes = $this->chargerEnfants(
    $enfant,
    $niveau + 1,
    $profondeurMax
);

$roleLabel = !empty($subordonnes) ? 'Responsable' : 'Agent';

$roleIcon = !empty($subordonnes) ? 'bx-buildings' : 'bx-user';

            return [
                'agent'       => $enfant,
                'niveau'      => $niveau,

                // ✅ Contexte organisationnel
                'role_label'  => $roleLabel,
                'role_icon'   => $roleIcon,
                'departement' => $aff?->departement?->libelle,
                'service'     => $aff?->service?->libelle,
                'direction'   => $aff?->direction?->libelle,

                'subordonnes' => $subordonnes,
            ];
        })->all();
    }

    // ============================================================
    // ORGANIGRAMME RÉCURSIF (N+1 à N+10)
    // ============================================================

    public function organigramme2(Request $request): View
    {
        $user  = Auth::user();
        $agent = $user?->agent;

        abort_if(! $agent, 403, "Aucun agent associé à ce compte.");

        // 1. Construction de l'arbre récursif
        $arbre = $this->construireArbreRecursif($agent, profondeurMax: 10);

        // 2. Tous les IDs présents dans l'arbre
        $tousLesIds = $this->collecterIdsArbre($arbre);

        // 3. Congés en cours
        $congeEnCours = DemandeConge::query()
            ->whereIn('agent_id', $tousLesIds)
            ->where('statut', StatutDemandeConge::VALIDEE_RH->value)
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())
            ->orderByDesc('date_debut')
            ->get()
            ->keyBy('agent_id');

        // 4. Marquage récursif des congés
        $this->marquerCongesRecursif($arbre, $congeEnCours);

        // 5. KPIs
        $nbTotal     = count($tousLesIds);
        $nbParNiveau = $this->compterParNiveau($arbre);

        return view('conges.organigramme', [
            'moi'               => $agent,
            'monSuperieur'      => $agent->mon_superieur,
            'arbre'             => $arbre,
            'nbTotal'           => $nbTotal,
            'nbParNiveau'       => $nbParNiveau,
            'demandesEnAttente' => DemandeConge::query()
                ->whereIn('agent_id', $tousLesIds)
                ->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)
                ->count(),
        ]);
    }



    private function chargerEnfants3(Agent $parent, int $niveau, int $profondeurMax): array
    {
        if ($niveau > $profondeurMax) {
            return [];
        }

        $enfants = Agent::query()
            // ->whereNotIn('statut', ['inactif', 'Inactif', 'sorti', 'Sorti'])
            ->whereHas('affectationActuelle', function ($q) use ($parent) {
                $q->where('superieur_id', $parent->id)
                    ->where('statut', 'actif');
            })
            ->with([
                'roles',                              // ← pour hasRole() dans determinerRole()
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.service',
                'affectationActuelle.poste',
                'affectationActuelle.superviseur',
                'contacts',
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return $enfants->map(function ($enfant) use ($niveau, $profondeurMax) {
            $aff  = $enfant->affectationActuelle;
            $role = $this->determinerRole($enfant, $niveau);

            return [
                'agent'       => $enfant,
                'niveau'      => $niveau,

                'role_label'  => $role['label'],
                'role_icon'   => $role['icon'],
                'role_class'  => $role['class'],

                'departement' => $aff?->departement?->libelle,
                'service'     => $aff?->service?->libelle,
                'direction'   => $aff?->direction?->libelle,

                'subordonnes' => $this->chargerEnfants($enfant, $niveau + 1, $profondeurMax),
            ];
        })->all();
    }

    /**
     * Détermine le rôle métier d'un agent, indépendamment de son niveau N+x.
     * Le niveau ne sert QUE de fallback si le poste / rôle ne permet pas de trancher.
     *
     * Règles métier :
     *  - Directeur Adjoint (priorité 1 — testé avant Directeur, sinon conflit str_contains)
     *  - Directeur
     *  - Chef de Département
     *  - Responsable / Chef de Service
     *  - Agent (défaut)
     */
    private function determinerRole2(Agent $agent, int $niveau): array
    {
        $poste = strtolower($agent->affectationActuelle?->poste?->libelle ?? '');

        // --- 1. Directeur Adjoint (AVANT Directeur !) ---
        if (
            str_contains($poste, 'directeur adjoint')
            || str_contains($poste, 'directeur-adjoint')
            || str_contains($poste, 'directrice adjointe')
            || $agent->hasRole('directeur_adjoint')
        ) {
            return ['label' => 'Directeur Adjoint', 'icon' => 'bx-user-voice', 'class' => 'og-role-dir-adj'];
        }

        // --- 2. Directeur ---
        if (
            str_contains($poste, 'directeur')
            || str_contains($poste, 'directrice')
            || $agent->hasRole('directeur')
        ) {
            return ['label' => 'Directeur', 'icon' => 'bx-crown', 'class' => 'og-role-dir'];
        }

        // --- 3. Chef de Département ---
        if (
            str_contains($poste, 'chef de département')
            || str_contains($poste, 'chef département')
            || str_contains($poste, 'chef de departement')
            || $agent->hasRole('chef_departement')
        ) {
            return ['label' => 'Chef de Département', 'icon' => 'bx-building-house', 'class' => 'og-role-dept'];
        }

        // --- 4. Responsable / Chef de Service ---
        if (
            str_contains($poste, 'responsable')
            || str_contains($poste, 'chef de service')
            || str_contains($poste, 'chef service')
            || $agent->hasRole('responsable')
            || $agent->hasRole('chef_service')
        ) {
            return ['label' => 'Responsable', 'icon' => 'bx-buildings', 'class' => 'og-role-service'];
        }

        // --- 5. Fallback : rôle déduit du niveau ---
        return match (true) {
            $niveau === 1 => ['label' => 'Chef de Département', 'icon' => 'bx-building-house', 'class' => 'og-role-dept'],
            $niveau === 2 => ['label' => 'Responsable',         'icon' => 'bx-buildings',      'class' => 'og-role-service'],
            default       => ['label' => 'Agent',               'icon' => 'bx-user',           'class' => 'og-role-agent'],
        };
    }

    private function determinerRole(Agent $agent): array
    {
        // ✅ Accès via propriété (?->) — pas de ()
        $poste = strtolower($agent->affectationActuelle?->poste?->libelle ?? '');

        // --- 1. Directeur Adjoint (AVANT Directeur) ---
        if (
            str_contains($poste, 'directeur adjoint')
            || str_contains($poste, 'directeur-adjoint')
            || str_contains($poste, 'directrice adjointe')
            || $agent->hasRole('directeur_adjoint')
        ) {
            return ['label' => 'Directeur Adjoint', 'icon' => 'bx-user-voice', 'class' => 'og-role-dir-adj'];
        }

        // --- 2. Directeur ---
        if (
            str_contains($poste, 'directeur')
            || str_contains($poste, 'directrice')
            || $agent->hasRole('directeur')
        ) {
            return ['label' => 'Directeur', 'icon' => 'bx-crown', 'class' => 'og-role-dir'];
        }

        // --- 3. Chef de Département ---
        if (
            str_contains($poste, 'chef de département')
            || str_contains($poste, 'chef département')
            || str_contains($poste, 'chef de departement')
            || $agent->hasRole('chef_departement')
        ) {
            return ['label' => 'Chef de Département', 'icon' => 'bx-building-house', 'class' => 'og-role-dept'];
        }

        // --- 4. Responsable / Chef de Service ---
        if (
            str_contains($poste, 'responsable')
            || str_contains($poste, 'chef de service')
            || str_contains($poste, 'chef service')
            || $agent->hasRole('responsable')
            || $agent->hasRole('chef_service')
        ) {
            return ['label' => 'Responsable', 'icon' => 'bx-buildings', 'class' => 'og-role-service'];
        }

        // --- 5. Défaut : Agent (même si N+1) ---
        return ['label' => 'Agent', 'icon' => 'bx-user', 'class' => 'og-role-agent'];
    }







    private function collecterIdsArbre(array $arbre): array
    {
        $ids = [];
        foreach ($arbre as $noeud) {
            $ids[] = $noeud['agent']->id;
            if (!empty($noeud['subordonnes'])) {
                $ids = array_merge($ids, $this->collecterIdsArbre($noeud['subordonnes']));
            }
        }
        return $ids;
    }



    private function marquerCongesRecursif(array &$arbre, $congeEnCours): void
    {
        foreach ($arbre as &$noeud) {
            $noeud['agent']->en_conge_actuel = $congeEnCours->has($noeud['agent']->id);
            if (!empty($noeud['subordonnes'])) {
                $this->marquerCongesRecursif($noeud['subordonnes'], $congeEnCours);
            }
        }
        unset($noeud);
    }


    private function compterParNiveau(array $arbre): array
    {
        $counts = [];
        $this->compterRecursif($arbre, $counts);
        return $counts;
    }


    private function compterRecursif(array $arbre, array &$counts): void
    {
        foreach ($arbre as $noeud) {
            $n = $noeud['niveau'];
            $counts[$n] = ($counts[$n] ?? 0) + 1;
            if (!empty($noeud['subordonnes'])) {
                $this->compterRecursif($noeud['subordonnes'], $counts);
            }
        }
    }



    /* ============================================================
   EXPORT CSV — Liste de l'équipe
============================================================ */
    public function exportCsv()
    {
        $agent = Auth::user()?->agent;
        abort_if(! $agent, 403);

        // Récupération de tous les membres
        $mesN1Ids = Agent::query()
            ->whereHas('affectationActuelle', fn($q) => $q
                ->where('superieur_id', $agent->id)
                ->where('statut', 'actif'))
            ->pluck('id');

        $mesN2Ids = Agent::query()
            ->whereHas('affectationActuelle', fn($q) => $q
                ->whereIn('superieur_id', $mesN1Ids)
                ->where('statut', 'actif'))
            ->pluck('id');

        $tousIds = $mesN1Ids->merge($mesN2Ids)->unique()->values();

        $membres = Agent::query()
            ->whereIn('id', $tousIds)
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.service',
                'affectationActuelle.poste',
                'affectationActuelle.superieur',
                'contacts',
                'contrats',
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        // Marquer le niveau
        $membres->each(function ($m) use ($mesN1Ids, $agent) {
            if ($mesN1Ids->contains($m->id)) {
                $m->niveau = 'N+1 direct';
            } elseif ((string) $m->affectationActuelle?->superieur_id === (string) $agent->id) {
                $m->niveau = 'Agent direct';
            } else {
                $m->niveau = 'Agent de N+1';
            }
        });

        $nomFichier = 'equipe_' . Str::slug($agent->nom . '_' . $agent->prenom) . '_' . now()->format('Y-m-d_H-i') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$nomFichier}\"",
        ];

        $callback = function () use ($membres) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 pour Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // En-têtes
            fputcsv($handle, [
                'Niveau',
                'Nom',
                'Prénom',
                'Matricule',
                'Poste',
                'Direction',
                'Département',
                'Service',
                'N+1',
                'Email pro',
                'Téléphone pro',
                'Date embauche',
                'Statut',
            ], ';');

            foreach ($membres as $m) {
                $n1 = $m->affectationActuelle?->superieur;
                $contrat = $m->contrats?->sortBy('date_debut')->first();

                fputcsv($handle, [
                    $m->niveau,
                    $m->nom,
                    $m->prenom,
                    $m->matricule,
                    $m->affectationActuelle?->poste?->libelle ?? '',
                    $m->affectationActuelle?->direction?->libelle ?? '',
                    $m->affectationActuelle?->departement?->libelle ?? '',
                    $m->affectationActuelle?->service?->libelle ?? '',
                    $n1 ? trim($n1->nom . ' ' . $n1->prenom) : '',
                    $m->contacts?->email_pro ?? '',
                    $m->contacts?->telephone_pro ?? '',
                    $contrat?->date_debut?->format('d/m/Y') ?? '',
                    $m->statut ?? '',
                ], ';');
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /* ============================================================
   EXPORT PDF — Liste de l'équipe
============================================================ */
    public function exportPdf()
    {
        $agent = Auth::user()?->agent;
        abort_if(! $agent, 403);

        // Récupération
        $mesN1Ids = Agent::query()
            ->whereHas('affectationActuelle', fn($q) => $q
                ->where('superieur_id', $agent->id)
                ->where('statut', 'actif'))
            ->pluck('id');

        $mesN2Ids = Agent::query()
            ->whereHas('affectationActuelle', fn($q) => $q
                ->whereIn('superieur_id', $mesN1Ids)
                ->where('statut', 'actif'))
            ->pluck('id');

        $tousIds = $mesN1Ids->merge($mesN2Ids)->unique()->values();

        $membres = Agent::query()
            ->whereIn('id', $tousIds)
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.service',
                'affectationActuelle.poste',
                'affectationActuelle.superieur',
                'contacts',
                'contrats',
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        // Marquer le niveau
        $membres->each(function ($m) use ($mesN1Ids, $agent) {
            if ($mesN1Ids->contains($m->id)) {
                $m->niveau = 'N+1';
            } elseif ((string) $m->affectationActuelle?->superieur_id === (string) $agent->id) {
                $m->niveau = 'Agent direct';
            } else {
                $m->niveau = 'Agent';
            }
        });

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('conges.pdf.equipe', [
            'moi'     => $agent,
            'membres' => $membres,
            'date'    => now(),
        ])->setPaper('a4', 'portrait');

        $nomFichier = 'equipe_' . Str::slug($agent->nom . '_' . $agent->prenom) . '_' . now()->format('Y-m-d_H-i') . '.pdf';

        return $pdf->download($nomFichier);
    }
}
