<?php

namespace App\Http\Controllers;

use App\Enums\StatutDemandeConge;

use App\Http\Controllers\AgentController;
use App\Models\Absence;
use App\Models\Actualite;
use App\Models\Actualites;
use App\Models\Agent;
use App\Models\AgentAffectation;
use App\Models\Contrat;
use App\Models\DemandeConge;
use App\Models\User;
use Illuminate\Http\Request;              // CLASSE HTTP
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;


class DashboardController extends Controller
{

    public function index(): View|RedirectResponse
    {
        $user = auth()->user();

        // RH et administrateurs : tableau de bord RH (l'ancien tableau "admin"
        // reposait sur un composant Breeze qui cassait la mise en page).
        if ($user->hasAnyRole(['admin', 'rh'])) {
            return $this->rh();
        }

        if ($user->hasRole('superviseur')) {
            return $this->superviseur();
        }

        // Sinon : dashboard agent
        $agent = $user->agent;

        if (! $agent) {
            abort(404, "Aucun agent rattaché à ce compte.");
        }

        $agentController = app(AgentController::class);
        $agent->load($agentController->relationsCompletesAgent());

        $infosAgent = $agentController->construireInfosAgent($agent);

        $notifications = $user->unreadNotifications()->latest()->limit(5)->get();
        $actualites    = \App\Models\Actualites::orderByDesc('date_publication')->limit(3)->get();

        return view('dashboards.agent', compact('infosAgent', 'notifications', 'actualites'));
    }

    public function index2(): string
    {

        $user = Auth::user();
        // // Ordre = priorité si l'utilisateur cumule plusieurs rôles
        // $routes = [
        //     'admin'       => 'dashboard.admin',
        //     'rh'          => 'dashboard.rh',
        //     'superviseur' => 'dashboard.superviseur',
        //     'n1'          => 'dashboard.n1',
        //     'agent'       => 'dashboard.agent',
        // ];

        // dd($user);

        // foreach ($routes as $role => $route) {
        //     if ($user->hasRole($role)) {
        //         return $route;
        //     }
        // }

        // return 'dashboard.agent';



        if ($user->hasRole('admin')) {
            return $this->admin();
        }

        if ($user->hasRole('rh')) {
            return $this->rh();
        }

        if ($user->hasRole('superviseur')) {
            return $this->superviseur();
        }

        // if ($user->hasRole('n+1')) {
        //     return $this->n1();
        // }

        return $this->agent();
    }

    public function admin(): View
    {
        return view('dashboards.admin', [
            'nbAgentsActifs'      => $this->nbAgentsActifs(),
            'nbUtilisateurs'      => User::count(),
            'nbAbsencesEnAttente' => $this->nbAbsencesEnAttente(),
            'nbContratsActifs'    => $this->nbContratsActifs(),
            'nbContratsExpirant'  => $this->nbContratsExpirantSous30Jours(),
            'nbActualitesAValider' => $this->nbActualitesAValider(),
        ]);
    }

    public function n1(): View
    {
        $agentIds = $this->idsEquipe();

        return view('dashboards.n1', [
            // Équipe
            'nbAgentsEquipe'         => count($agentIds),
            'nbAgentsActifsEquipe'   => $this->nbAgentsActifsEquipe($agentIds),

            // Absences / congés
            'nbCongesEnAttente'      => $this->nbCongesEnAttente($agentIds),
            'nbCongesValidesMois'    => $this->nbCongesValidesMois($agentIds),
            'nbCongesRefusesMois'    => $this->nbCongesRefusesMois($agentIds),

            // Contrats
            'nbContratsExpirantEquipe' => $this->nbContratsExpirantEquipe($agentIds),

            // Présence du jour
            'nbAbsentsAujourdhui'    => $this->nbAbsentsAujourdhui($agentIds),
            'nbEnCongeAujourdhui'    => $this->nbEnCongeAujourdhui($agentIds),

            // Listes
            'congesEnAttente'        => $this->listeCongesEnAttente($agentIds),
            'equipe'                 => $this->equipe($agentIds),

            // Graphiques
            'congesParType'          => $this->congesParType($agentIds),
            'congesParMois'          => $this->congesParMois($agentIds),
            'absencesParAgent'       => $this->absencesParAgent($agentIds),
        ]);
    }


    /* ============================================================
   ÉQUIPE
============================================================ */

    private function equipe(array $agentIds)
    {
        if (empty($agentIds)) {
            return collect();
        }

        return Agent::with([
            'affectationActuelle.poste',
            'affectationActuelle.service',
        ])
            ->whereIn('id', $agentIds)
            ->orderBy('nom')
            ->get();
    }

    private function nbAgentsActifsEquipe(array $agentIds): int
    {
        if (empty($agentIds)) return 0;

        return Agent::whereIn('id', $agentIds)
            ->where('statut', 'actif')
            ->count();
    }

    /* ============================================================
   CONGÉS
============================================================ */

    private function nbCongesEnAttente(array $agentIds): int
    {
        if (empty($agentIds)) return 0;

        return DemandeConge::whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)
            ->count();
    }

    private function nbCongesValidesMois(array $agentIds): int
    {
        if (empty($agentIds)) return 0;

        return DemandeConge::whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::VALIDEE_RH->value)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
    }

    private function nbCongesRefusesMois(array $agentIds): int
    {
        if (empty($agentIds)) return 0;

        return DemandeConge::whereIn('agent_id', $agentIds)
            ->whereIn('statut', [StatutDemandeConge::REJETEE_N1->value, StatutDemandeConge::REJETEE_RH->value])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
    }

    private function listeCongesEnAttente(array $agentIds)
    {
        if (empty($agentIds)) {
            return collect();
        }

        return DemandeConge::with(['agent.affectationActuelle.poste'])
            ->whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();
    }

    /* ============================================================
   PRÉSENCE
============================================================ */

    private function nbEnCongeAujourdhui(array $agentIds): int
    {
        if (empty($agentIds)) return 0;

        $today = now()->toDateString();

        return DemandeConge::whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::VALIDEE_RH->value)
            ->whereDate('date_debut', '<=', $today)
            ->whereDate('date_fin', '>=', $today)
            ->distinct('agent_id')
            ->count('agent_id');
    }

    private function nbAbsentsAujourdhui(array $agentIds): int
    {
        if (empty($agentIds)) return 0;

        $today = now()->toDateString();

        return Absence::whereIn('agent_id', $agentIds)
            ->whereDate('date', $today)
            ->distinct('agent_id')
            ->count('agent_id');
    }

    /* ============================================================
   CONTRATS
============================================================ */

    private function nbContratsExpirantEquipe(array $agentIds): int
    {
        if (empty($agentIds)) return 0;

        return Contrat::whereIn('agent_id', $agentIds)
            ->whereNotNull('date_fin')
            ->whereBetween('date_fin', [now(), now()->addDays(30)])
            ->count();
    }

    /* ============================================================
   GRAPHIQUES
============================================================ */

    private function congesParType(array $agentIds)
    {
        if (empty($agentIds)) {
            return collect();
        }

        return DemandeConge::whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)
            ->select('type_conge_id', DB::raw('COUNT(*) as total'))
            ->groupBy('type_conge_id')
            ->with('typeConge') // si ta relation existe
            ->get()
            ->pluck('total', 'typeConge.libelle');
    }

    private function congesParMois(array $agentIds)
    {
        if (empty($agentIds)) {
            return collect();
        }

        return DemandeConge::whereIn('agent_id', $agentIds)
            ->where('created_at', '>=', now()->subMonths(6))
            ->get()
            ->groupBy(fn($c) => \Carbon\Carbon::parse($c->created_at)
                ->locale('fr')
                ->translatedFormat('M Y'))
            ->map(fn($items) => $items->count());
    }

    private function absencesParAgent(array $agentIds)
    {
        if (empty($agentIds)) {
            return collect();
        }

        return DemandeConge::whereIn('agent_id', $agentIds)
            ->where('statut', StatutDemandeConge::EN_ATTENTE_N1->value)
            ->select('agent_id', DB::raw('COUNT(*) as total'))
            ->groupBy('agent_id')
            ->with('agent')
            ->get()
            ->mapWithKeys(fn($row) => [
                trim(($row->agent->nom ?? '') . ' ' . ($row->agent->prenom ?? '')) => $row->total
            ]);
    }

    private function n1AgentId(): ?int
    {
        return Auth::user()->agent->id ?? null;
    }

    private function idsEquipe(): array
    {
        $n1Id = $this->n1AgentId();

        if (!$n1Id) {
            return [];
        }

        // Cas A : superviseur_id directement sur agents
        return AgentAffectation::where('superieur_id', $n1Id)
            ->where('agent_id', '!=', $n1Id)
            ->where('statut', 'actif')
            ->pluck('agent_id')
            ->unique()
            ->values()
            ->toArray();
    }

    public function rh(): View
    {
        return view('dashboards.rh', app(\App\Services\TableauBordRhService::class)->donnees());
    }

    public function superviseur(): View
    {
        return view('dashboards.superviseur', [
            'nbAgentsActifs'      => $this->nbAgentsActifs(),
            'nbAbsencesEnAttente' => $this->nbAbsencesEnAttente(),
            'nbContratsActifs'    => $this->nbContratsActifs(),
        ]);
    }

    // public function n1(): View
    // {
    //     return view('dashboards.n1', [
    //         'nbAbsencesEnAttente' => $this->nbAbsencesEnAttente(),
    //     ]);
    // }

    public function agent(): View
    {
        $agent = Auth::user()->agent;

        if (! $agent) {
            abort(404, "Aucun agent rattaché à ce compte.");
        }

        $agentController = app(AgentController::class);
        $agent->load($agentController->relationsCompletesAgent());

        $infosAgent = $agentController->construireInfosAgent($agent);

        // Notifications non lues
        $notifications = Auth::user()
            ->unreadNotifications()
            ->latest()
            ->limit(5)
            ->get();

        // Actualités RH récentes
        $actualites = Actualites::orderByDesc('date_publication')
            ->limit(3)
            ->get();

        return view('dashboards.agent', compact('infosAgent', 'notifications', 'actualites'));
    }


    private function nbAgentsActifs(): int
    {
        return Agent::where('statut', 'actif')->count();
    }

    private function nbAbsencesEnAttente(): int
    {
        // Demandes validées par le N+1, en attente de la validation finale RH
        return DemandeConge::where('statut', StatutDemandeConge::VALIDEE_N1->value)->count();
    }

    private function nbContratsActifs(): int
    {
        return Contrat::where('statut', 'actif')->count();
    }

    private function nbContratsExpirantSous30Jours(): int
    {
        return Contrat::whereNotNull('date_fin')
            ->whereBetween('date_fin', [Carbon::now(), Carbon::now()->addDays(30)])
            ->count();
    }

    private function nbActualitesAValider(): int
    {
        return Actualites::where('statut', 'pending')->count();
    }

    public function fichePublique(Agent $agent): View
    {
        $agent->load([
            'affectationActuelle.direction',
            'affectationActuelle.departement',
            'affectationActuelle.service',
            'affectationActuelle.poste',
            'affectationActuelle.superviseur',
            'contacts',
            'contrats' => fn($q) => $q->orderBy('date_debut', 'asc'),
        ]);

        return view('fiche-publique', compact('agent'));
    }


    public function organisation(Request $request): View
    {
        $query = Agent::query()
            ->where('statut', 'actif')
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.service',
                'affectationActuelle.poste',
                'contacts',
            ]);

        // Recherche libre
        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('nom', 'like', "%{$q}%")
                    ->orWhere('prenom', 'like', "%{$q}%")
                    ->orWhere('matricule', 'like', "%{$q}%")
                    ->orWhereHas('affectationActuelle.poste', function ($p) use ($q) {
                        $p->where('libelle', 'like', "%{$q}%");
                    });
            });
        }

        // Filtre direction
        if ($request->filled('direction')) {
            $dir = $request->input('direction');
            $query->whereHas('affectationActuelle.direction', function ($d) use ($dir) {
                $d->where('libelle', $dir);
            });
        }

        // Récupération + groupement par direction
        $agents = $query->orderBy('nom')->orderBy('prenom')->get();


        // dd($agents);
        $agentsParDirection = $agents
            ->groupBy(function ($agent) {
                return $agent->affectationActuelle?->direction?->libelle ?? 'Sans direction';
            })
            ->sortKeys();

        // dd($agentsParDirection);

        return view('annuaire', compact('agentsParDirection'));
    }


    public function annuaire(Request $request): View
    {
        $query = Agent::query()
            ->where('statut', 'actif')
            ->with([
                'affectationActuelle.direction',
                'affectationActuelle.departement',
                'affectationActuelle.service',
                'affectationActuelle.poste',
                'contacts',
            ]);

        // Recherche libre
        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('nom', 'like', "%{$q}%")
                    ->orWhere('prenom', 'like', "%{$q}%")
                    ->orWhere('matricule', 'like', "%{$q}%")
                    ->orWhereHas('affectationActuelle.poste', function ($p) use ($q) {
                        $p->where('libelle', 'like', "%{$q}%");
                    });
            });
        }

        // Nouveau : filtre par direction, mais sans regroupement
        if ($request->filled('direction')) {
            $dir = $request->input('direction');
            $query->whereHas('affectationActuelle.direction', function ($d) use ($dir) {
                $d->where('libelle', $dir);
            });
        }

        // Tri alphabétique global
        $agents = $query
            ->orderBy('nom', 'asc')
            ->orderBy('prenom', 'asc')
            ->get();

        // Liste des directions pour le select (facultatif)
        $directions = \App\Models\Direction::orderBy('libelle')->pluck('libelle');

        return view('annuaire', compact('agents', 'directions'));
    }
}
