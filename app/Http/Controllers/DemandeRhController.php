<?php

namespace App\Http\Controllers;

use App\Enums\PrioriteDemandeRh;
use App\Enums\StatutDemandeRh;
use App\Models\Agent;
use App\Models\DemandeRh;
use App\Models\DemandeRhHistorique;
use App\Models\DemandeRhPieceJointe;
use App\Models\TypeDemandeRh;
use App\Models\User;
use App\Notifications\DemandeRhNotification;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Yajra\DataTables\Facades\DataTables;

class DemandeRhController extends Controller
{
    // ============================================================
    // CONSTANTES — RÔLES ET STATUTS
    // ============================================================

    /**
     * Rôles considérés comme "RH / Admin" (accès étendu).
     */
    private const ROLES_RH_ADMIN = ['rh', 'admin', 'super_admin', 'responsable_rh'];

    /**
     * Statuts considérés comme "actifs" (SLA encore courant).
     */
    private const STATUTS_ACTIFS = [
        'soumise',
        'a_traiter',
        'en_cours',
        'infos_demandees',
    ];

    // ============================================================
    // HELPERS PRIVÉS
    // ============================================================

    /**
     * Récupère l'agent connecté ou abandonne.
     */
    private function agentConnecte(): Agent
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, "Utilisateur non authentifié.");
        }

        $agent = $user->agent ?? null;

        if (!$agent) {
            abort(403, "Aucun agent associé à ce compte.");
        }

        return $agent;
    }

    /**
     * Indique si l'utilisateur connecté a un rôle RH / Admin.
     */
    private function estRhOuAdmin222(?User $user = null): bool
    {
        // $user ??= Auth::user();

        // //    dd($user->roles);

        // //recupererrole
        // return $user && $user->hasAnyRole(self::ROLES_RH_ADMIN);
    }

    private function estRhOuAdmin(?User $user = null): bool
    {
        Log::info("userrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrr");
        $user ??= Auth::user();
        Log::info($user);
        if (!$user) return false;
        Log::info("urrrrrrrrrrrrrrrrrrrrrrrrrrr");
        $rolesUtilisateur = $user->roles->pluck('name')->toArray();


        Log::info($rolesUtilisateur);
        return !empty(array_intersect($rolesUtilisateur, self::ROLES_RH_ADMIN));
    }


    /**
     * Applique les filtres de recherche communs.
     */
    private function appliquerRecherche($query, Request $request): void
    {
        $search = $request->input('search');

        if (is_array($search)) {
            $search = $search['value'] ?? null;
        }

        $search = is_string($search) ? trim($search) : null;

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('objet', 'like', "%{$search}%");
            });
        }
    }

    private function appliquerFiltreAgent($query, Request $request): void
    {
        if ($request->filled('agent') || $request->filled('agent_id')) {
            $query->where('agent_id', $request->input('agent') ?? $request->input('agent_id'));
        }
    }

    private function appliquerFiltreType($query, Request $request): void
    {
        if ($request->filled('type') || $request->filled('type_demande_id')) {
            $query->where('type_demande_id', $request->input('type') ?? $request->input('type_demande_id'));
        }
    }

    private function appliquerFiltreStatut($query, Request $request): void
    {
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
    }

    private function appliquerFiltreStatutGroupe($query, Request $request): void
    {
        if (!$request->filled('statut_groupe')) {
            return;
        }

        $groupes = [
            'soumises'  => ['soumise'],
            'a_traiter' => ['soumise', 'a_traiter'],
            'en_cours'  => ['en_cours', 'infos_demandees'],
            'terminees' => ['validee', 'cloturee', 'rejetee'],
        ];

        $statuts = $groupes[$request->statut_groupe] ?? null;

        if ($statuts) {
            $query->whereIn('statut', $statuts);
        }
    }

    private function appliquerFiltrePeriode($query, Request $request): void
    {
        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }
    }

    /**
     * Récupère la valeur brute du statut.
     */
    private function valeurStatut($demande): string
    {
        $statut = $demande->statut;

        if ($statut instanceof StatutDemandeRh) {
            return $statut->value;
        }

        return (string) $statut;
    }

    /**
     * Récupère une demande en vérifiant les droits d'accès.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    private function trouverDemandeAutorisee08102026(string $uuid, bool $withSla = false): DemandeRh
    {
        $user = Auth::user();



        $query = DemandeRh::query()
            ->with([
                'agent.affectationActuelle' => function ($q) {
                    $q->with(['direction', 'departement', 'service', 'poste', 'superieur']);
                },
                'agent.contacts',
                'typeDemande.service',
                'historiques.user',
                'piecesJointes',
                'traitePar',
            ])
            ->where('uuid', $uuid);



        // Restriction : agent propriétaire OU RH/Admin
        // if (!$this->estRhOuAdmin($user)) {
        //     $query->where('agent_id', $user->agent_id);
        // }

        $demande = $query->firstOrFail();

        //   dd($uuid, $user, $query,$demande);


        if ($withSla) {
            $this->calculerSlaDemande($demande);
        }

        return $demande;
    }

    private function trouverDemandeAutorisee(string $uuid, bool $withSla = false): DemandeRh
    {
        $user = Auth::user();

        $query = DemandeRh::query()
            ->with([
                'agent.affectationActuelle' => function ($q) {

                    $q->with(['direction', 'departement', 'service', 'poste', 'superieur']);
                },
                'agent.contacts',
                'typeDemande.service',
                'historiques.user',
                'piecesJointes' => function ($q) {
                    $q->with('deposant');
                },
                'traitePar',
            ])
            ->where('uuid', $uuid);

        $demande = $query->firstOrFail();

        if ($withSla) {
            $this->calculerSlaDemande($demande);
        }

        // dd($demande);

        return $demande;
    }

    private function trouverDemandeAutorisee22(string $uuid, bool $withSla = false): DemandeRh
    {
        $user = Auth::user();

        $agent_id = $user->agent->id;
        $userRole = $user->roles->pluck('name')->toArray()[0];

        $query = DemandeRh::query()
            ->with([
                'agent.affectationActuelle' => function ($q) {
                    $q->with([
                        'direction',
                        'departement',
                        'service',
                        'poste',
                        'superieur'
                    ]);
                },
                'agent.contacts',
                'typeDemande.service',
                'historiques.user',
                'piecesJointes',
                'traitePar',
            ])
            ->where('uuid', $uuid);

        $demande = $query->firstOrFail();

        // Même logique que downloadPieceJointe()
        $userCreate = $demande->agent_id;

        if ($userRole !== 'admin' && $userCreate != $agent_id) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette demande.');
        }

        if ($withSla) {
            $this->calculerSlaDemande($demande);
        }

        return $demande;
    }

    // ============================================================
    // SLA — SOURCE UNIQUE DE VÉRITÉ
    // ============================================================

    /**
     * Calcule les données SLA (source unique de vérité).
     *
     * @return array{
     *     date_ref: Carbon,
     *     sla: int,
     *     deadline: Carbon,
     *     date_comparaison: Carbon,
     *     jours_restants: int,
     *     sla_statut: string
     * }
     */
    private function calculerSlaData(DemandeRh $demande): array
    {
        // 1. Date de référence
        $dateRef = $demande->date_demande
            ? Carbon::parse($demande->date_demande)
            : Carbon::parse($demande->created_at);

        // 2. Délai et deadline
        $sla      = (int) ($demande->typeDemande->delai_traitement ?? 0);
        $deadline = $dateRef->copy()->addDays($sla);

        // 3. Statut normalisé
        $statut = $this->valeurStatut($demande);

        // 4. Date de comparaison
        if (in_array($statut, self::STATUTS_ACTIFS, true)) {
            $dateComparaison = Carbon::now();
        } else {
            $dateComparaison = $demande->date_traitement
                ? Carbon::parse($demande->date_traitement)
                : Carbon::parse($demande->updated_at);
        }

        // 5. Jours restants (positif = dans les délais, négatif = en retard)
        $joursRestants = $dateComparaison->diffInDays($deadline, false);

        // 6. Statut SLA
        $slaStatut = match (true) {
            $dateComparaison->greaterThan($deadline) => 'en_retard',
            $dateComparaison->equalTo($deadline)     => 'aujourd_hui',
            default                                  => 'dans_les_delais',
        };

        return [
            'date_ref'         => $dateRef,
            'sla'              => $sla,
            'deadline'         => $deadline,
            'date_comparaison' => $dateComparaison,
            'jours_restants'   => $joursRestants,
            'sla_statut'       => $slaStatut,
        ];
    }

    /**
     * Hydrate l'objet DemandeRh avec les données SLA (pour Blade).
     */
    private function calculerSlaDemande(DemandeRh $demande): void
    {
        $data = $this->calculerSlaData($demande);

        $demande->date_reference_sla = $data['date_ref'];
        $demande->sla                = $data['sla'];
        $demande->deadline           = $data['deadline'];
        $demande->jours_restants     = $data['jours_restants'];
        $demande->sla_statut         = $data['sla_statut'];
    }

    // ============================================================
    // RÉFÉRENCE — GÉNÉRATION ATOMIQUE
    // ============================================================

    /**
     * Génère une référence unique : DRH-2026-000001
     *
     * Utilise la table `sequences` pour garantir l'unicité en cas de concurrence.
     */
    private function generateReference2(): string
    {
        $year = now()->year;
        $nom  = 'demande_rh_' . $year;

        // On suppose une table `sequences` (id, nom, valeur, timestamps)
        $sequence = DB::table('sequences')
            ->where('nom', $nom)
            ->lockForUpdate()
            ->first();

        if (!$sequence) {
            DB::table('sequences')->insert([
                'nom'        => $nom,
                'valeur'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $numero = 1;
        } else {
            $numero = ((int) $sequence->valeur) + 1;
            DB::table('sequences')
                ->where('id', $sequence->id)
                ->update(['valeur' => $numero, 'updated_at' => now()]);
        }

        return sprintf('DRH-%d-%06d', $year, $numero);
    }

    private function generateReference(): string
    {
        $year = now()->year;
        $prefix = sprintf('DRH-%d-', $year);

        return DB::transaction(function () use ($prefix) {
            // On récupère la dernière référence de l'année en cours
            $derniere = DemandeRh::where('reference', 'like', $prefix . '%')
                ->lockForUpdate()
                ->orderByDesc('reference')
                ->value('reference');

            $numero = $derniere
                ? ((int) substr($derniere, -6)) + 1
                : 1;

            return $prefix . str_pad($numero, 6, '0', STR_PAD_LEFT);
        });
    }


    // ============================================================
    // CONSTRUCTION DE L'OBJET
    // ============================================================

    /**
     * Construit l'objet de la demande à partir du type et des données validées.
     */
    private function construireObjet(TypeDemandeRh $type, array $data): string
    {
        $suffixe = match (true) {
            !empty($data['mois']) && !empty($data['annee'])
            => $data['mois'] . '/' . $data['annee'],
            !empty($data['usage_attestation'])
            => $data['usage_attestation'],
            !empty($data['destinataire'])
            => $data['destinataire'],
            default => null,
        };

        if ($suffixe) {
            return "{$type->libelle} ({$suffixe})";
        }

        return $data['objet'] ?? $type->libelle;
    }

    // ============================================================
    // ESPACE COLLABORATEUR
    // ============================================================

    /**
     * Liste des demandes RH du collaborateur connecté.
     */
    public function index(Request $request): View
    {
        $agent = $this->agentConnecte();

        $query = DemandeRh::query()
            ->with(['typeDemande'])
            ->where('agent_id', $agent->id);

        $this->appliquerRecherche($query, $request);

        if ($request->filled('type')) {
            $query->where('type_demande_id', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $demandes = $query->latest('created_at')->paginate(10);

        // $demandes->withQueryString();

        foreach ($demandes as $demande) {
            $this->calculerSlaDemande($demande);
        }

        $types = TypeDemandeRh::query()
            ->actifs()
            ->orderBy('libelle')
            ->get();

        // Statistiques optimisées (1 seule requête)
        $counts = DemandeRh::where('agent_id', $agent->id)
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN statut IN ('soumise','a_traiter') THEN 1 ELSE 0 END) as a_traiter,
                SUM(CASE WHEN statut IN ('en_cours','infos_demandees') THEN 1 ELSE 0 END) as en_cours,
                SUM(CASE WHEN statut IN ('validee','cloturee','rejetee') THEN 1 ELSE 0 END) as terminees
            ")
            ->first();

        $statistiques = [
            'total'     => (int) ($counts->total ?? 0),
            'a_traiter' => (int) ($counts->a_traiter ?? 0),
            'en_cours'  => (int) ($counts->en_cours ?? 0),
            'terminees' => (int) ($counts->terminees ?? 0),
        ];

        return view('demandesRh.index', compact('demandes', 'types', 'statistiques'));
    }

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        $types = TypeDemandeRh::query()
            ->actifs()
            ->orderBy('libelle')
            ->get();

        return view('demandesRh.create', compact('types'));
    }

    /**
     * Enregistre une nouvelle demande RH.
     */
    public function store(Request $request): RedirectResponse
    {


        $agent = $this->agentConnecte();



        // $validated = $request->validate([
        //     'type_demande_id'   => ['required', 'integer', 'exists:types_demandes_rh,id'],
        //     'objet'             => ['nullable', 'string', 'max:255'],
        //     'description'       => ['required', 'string', 'max:5000'],
        //     'usage_attestation' => ['nullable', 'string', 'max:255'],
        //     'mois'              => ['nullable', 'integer', 'between:1,12'],
        //     'annee'             => ['nullable', 'integer', 'min:2000', 'max:' . now()->year],
        //     'destinataire'      => ['nullable', 'string', 'max:255'],
        //     'pieces_jointes'    => ['nullable', 'array', 'max:5'],
        //     'pieces_jointes.*'  => [
        //         'file',
        //         'max:5120',
        //         'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
        //         'extensions:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
        //     ],
        // ]);

        $validated = $request->all();



        $type = TypeDemandeRh::query()
            ->where('id', $validated['type_demande_id'])
            ->where('actif', true)
            ->firstOrFail();



        $objet = $this->construireObjet($type, $validated);



        $demande = DB::transaction(function () use ($request, $validated, $agent, $type, $objet) {

            $reference = $this->generateReference();

            $demande = DemandeRh::create([
                'uuid'            => (string) Str::uuid(),
                'reference'       => $reference,
                'agent_id'        => $agent->id,
                'type_demande_id' => $type->id,
                'objet'           => $objet,
                'description'     => $validated['description'],
                'statut'          => StatutDemandeRh::Soumise,
                'priorite'        => PrioriteDemandeRh::Normale,
                'date_demande'    => now(),
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id'  => $demande->id,
                'ancien_statut'  => null,
                'nouveau_statut' => StatutDemandeRh::Soumise,
                'action'         => 'Demande créée',
                'commentaire'    => 'La demande a été soumise par le collaborateur.',
                'user_id'        => Auth::id(),
            ]);

            if ($request->hasFile('pieces_jointes')) {
                foreach ($request->file('pieces_jointes') as $file) {
                    $path = $file->store('demandes-rh/' . $demande->uuid, 'demandes_rh');

                    DemandeRhPieceJointe::create([
                        'uuid'                     => (string) Str::uuid(),
                        'demande_rh_id'            => $demande->id,
                        'nom_original'             => $file->getClientOriginalName(),
                        'nom_stockage'             => basename($path),
                        'mime_type'                => $file->getMimeType(),
                        'taille'                   => $file->getSize(),
                        'chemin'                   => $path,
                        'uploaded_by'              => Auth::id(),
                        'depose_par_collaborateur' => true,
                    ]);
                }
            }

            return $demande;
        });

        // dd($request->all(), $validated, $type, $objet, $demande);

        try {
            $this->envoyerEmailCreationDemande($agent, $demande);
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('mes-demandes-rh.show', $demande->uuid)
            ->with('success', 'Votre demande a été soumise avec succès.');
    }

    /**
     * Affiche le détail d'une demande (agent propriétaire OU RH/Admin).
     */
    public function show(string $uuid): View
    {


        $demande = $this->trouverDemandeAutorisee($uuid, withSla: true);
        //  dd($demande);
        return view('demandesRh.show', compact('demande'));
    }

    /**
     * Alias de show() — conservé pour compatibilité.
     */
    public function detailsDemande(string $uuid): View
    {
        return $this->show($uuid);
    }

    /**
     * Alias de show() — conservé pour compatibilité.
     */
    public function detailDemande(string $uuid): View
    {
        $demande = $this->trouverDemandeAutorisee($uuid, withSla: true);
        // return view('demandesRh.showAdmin', compact('demande'));
        return view('demandesRh.show2', compact('demande'));
    }


    public function downloadPieceJointe(string $uuid)
    {
        $user = Auth::user();
        $agent_id = $user->agent->id;
        $userRole = $user->roles->pluck('name')->toArray()[0];

        $piece = DemandeRhPieceJointe::query()
            ->where('uuid', $uuid)->with("demande")->first();


        $userCreate = $piece->demande->agent_id;

        if ($userRole !== 'admin' && $userCreate != $agent_id) {
            return response()->json([
                'success' => true,
                'message' => 'Vous n\'êtes pas autorisé à accéder à cette demande'
            ]);
        }



        // return Storage::disk('demandes_rh')->download(
        //     $piece->chemin,
        //     $piece->nom_original
        // );

        return response()->file(
            Storage::disk('demandes_rh')->path($piece->chemin),
            [
                'Content-Type' => Storage::disk('demandes_rh')->mimeType($piece->chemin),
                'Content-Disposition' => 'inline; filename="' . $piece->nom_original . '"',
            ]
        );
    }


    public function downloadPieceJointeAdmin(string $uuid)
    {
        $user = Auth::user();
        // $agent_id = $user->agent->id;
        // $userRole = $user->roles->pluck('name')->toArray()[0];

        $piece = DemandeRhPieceJointe::query()
            ->where('uuid', $uuid)->with("demande")->first();


        // $userCreate = $piece->demande->agent_id;

        // if ($userRole !== 'admin' && $userCreate != $agent_id) {
        //     return response()->json([
        //         'success' => true,
        //         'message' => 'Vous n\'êtes pas autorisé à accéder à cette demande'
        //     ]);
        // }



        // return Storage::disk('demandes_rh')->download(
        //     $piece->chemin,
        //     $piece->nom_original
        // );

        return response()->file(
            Storage::disk('demandes_rh')->path($piece->chemin),
            [
                'Content-Type' => Storage::disk('demandes_rh')->mimeType($piece->chemin),
                'Content-Disposition' => 'inline; filename="' . $piece->nom_original . '"',
            ]
        );
    }


    // ============================================================
    // ESPACE ADMIN / RH
    // ============================================================

    /**
     * Liste administrateur des demandes RH.
     */
    public function liste_demandes_RhV2(Request $request): View
    {
        $query = DemandeRh::query()->with(['agent', 'typeDemande']);

        $this->appliquerRecherche($query, $request);
        $this->appliquerFiltreAgent($query, $request);
        $this->appliquerFiltreType($query, $request);
        $this->appliquerFiltreStatut($query, $request);
        $this->appliquerFiltreStatutGroupe($query, $request);
        $this->appliquerFiltrePeriode($query, $request);

        // $demandes = $query->latest('created_at')->paginate(10)->withQueryString();
        $demandes = $query->latest('created_at')->paginate(10);
        $demandes->appends($request->query());

        foreach ($demandes as $demande) {
            $this->calculerSlaDemande($demande);
        }

        $types = TypeDemandeRh::query()->actifs()->orderBy('libelle')->get();

        $agents = Agent::query()->orderBy('nom')->orderBy('prenom')->get();

        $statistiques         = $this->calculerStatistiquesV2();
        $statistiquesStatuts  = $this->statistiquesParStatut();
        $statistiquesTypes    = $this->statistiquesParType();

        return view('demandesRh.liste-2', compact(
            'demandes',
            'types',
            'agents',
            'statistiques',
            'statistiquesStatuts',
            'statistiquesTypes'
        ));
    }

    /**
     * Alias de liste_demandes_RhV2.
     */
    public function liste_demandes_Rh(Request $request): View
    {
        return $this->liste_demandes_RhV2($request);
    }

    /**
     * Statistiques globales optimisées.
     */
    private function calculerStatistiquesV2(): array
    {
        // Compteurs directs en 1 requête
        $counts = DemandeRh::query()
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN statut = 'soumise' THEN 1 ELSE 0 END) as soumises,
                SUM(CASE WHEN statut = 'a_traiter' THEN 1 ELSE 0 END) as a_traiter,
                SUM(CASE WHEN statut IN ('en_cours','infos_demandees') THEN 1 ELSE 0 END) as en_cours,
                SUM(CASE WHEN statut IN ('validee','cloturee','rejetee') THEN 1 ELSE 0 END) as terminees
            ")
            ->first();

        // Demandes actives hors délai — calcul SQL
        $nonTraiteesHorsDelai = DemandeRh::query()
            ->join('types_demandes_rh', 'demandes_rh.type_demande_id', '=', 'types_demandes_rh.id')
            ->whereIn('demandes_rh.statut', self::STATUTS_ACTIFS)
            ->whereRaw('DATE_ADD(COALESCE(demandes_rh.date_demande, demandes_rh.created_at), INTERVAL types_demandes_rh.delai_traitement DAY) < NOW()')
            ->count();

        return [
            'total'                   => (int) ($counts->total ?? 0),
            'soumises'                => (int) ($counts->soumises ?? 0),
            'a_traiter'               => (int) ($counts->a_traiter ?? 0),
            'en_cours'                => (int) ($counts->en_cours ?? 0),
            'terminees'               => (int) ($counts->terminees ?? 0),
            'non_traitees_hors_delai' => $nonTraiteesHorsDelai,
        ];
    }

    /**
     * Statistiques par statut — 1 seule requête.
     */
    private function statistiquesParStatut(): array
    {
        $counts = DemandeRh::query()
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut')
            ->toArray();

        return [
            'soumise'         => (int) ($counts['soumise'] ?? 0),
            'a_traiter'       => (int) ($counts['a_traiter'] ?? 0),
            'en_cours'        => (int) ($counts['en_cours'] ?? 0),
            'infos_demandees' => (int) ($counts['infos_demandees'] ?? 0),
            'validee'         => (int) ($counts['validee'] ?? 0),
            'rejetee'         => (int) ($counts['rejetee'] ?? 0),
            'cloturee'        => (int) ($counts['cloturee'] ?? 0),
        ];
    }

    /**
     * Statistiques par type pour le graphique.
     */
    private function statistiquesParType(): array
    {
        $donnees = TypeDemandeRh::query()
            ->withCount('demandes')
            ->orderByDesc('demandes_count')
            ->get();

        return [
            'labels' => $donnees->pluck('libelle')->toArray(),
            'values' => $donnees->pluck('demandes_count')->toArray(),
        ];
    }

    // ============================================================
    // DATATABLE
    // ============================================================

    public function dataTableDemandesRh(Request $request)
    {
        $query = DemandeRh::query()->with(['agent', 'typeDemande']);


        // dd($query);
        $this->appliquerRecherche($query, $request);
        $this->appliquerFiltreAgent($query, $request);
        $this->appliquerFiltreType($query, $request);
        $this->appliquerFiltreStatut($query, $request);
        $this->appliquerFiltreStatutGroupe($query, $request);
        $this->appliquerFiltrePeriode($query, $request);


        // dd($query);
        // return DataTables::eloquent($query)
        //     ->addColumn('uuid', fn($d) => $d->uuid)

        //     ->addColumn('reference', fn($d) => $d->reference)

        //     ->addColumn('agent', function ($d) {
        //         if (!$d->agent) return '-';
        //         return trim($d->agent->nom . ' ' . ($d->agent->prenom ?? ''));
        //     })

        //     ->addColumn('type_demande', function ($d) {
        //         return [
        //             'id'      => $d->typeDemande?->id,
        //             'libelle' => $d->typeDemande?->libelle ?? '-',
        //         ];
        //     })

        //     ->addColumn('objet', fn($d) => Str::limit($d->objet, 45))

        //     ->addColumn('date_demande', function ($d) {
        //         $date = $d->date_demande ?? $d->created_at;
        //         return $date ? Carbon::parse($date)->format('d/m/Y H:i') : '-';
        //     })

        //     ->addColumn('statut', function ($d) {
        //         $statut = $this->valeurStatut($d);

        //         return match ($statut) {
        //             'soumise'         => '<span class="status-badge status-soumise">Soumise</span>',
        //             'a_traiter'       => '<span class="status-badge status-traiter">À traiter</span>',
        //             'en_cours'        => '<span class="status-badge status-cours">En cours</span>',
        //             'infos_demandees' => '<span class="status-badge status-infos">Infos demandées</span>',
        //             'validee'         => '<span class="status-badge status-validee">Validée</span>',
        //             'cloturee'        => '<span class="status-badge status-cloturee">Clôturée</span>',
        //             'rejetee'         => '<span class="status-badge status-rejetee">Rejetée</span>',
        //             default           => '<span class="status-badge bg-light text-dark">'
        //                 . ucfirst(str_replace('_', ' ', $statut))
        //                 . '</span>',
        //         };
        //     })

        //     // ⭐ UN SEUL calcul SLA par ligne, mémoïsé
        //     ->addColumn('sla_data', function ($d) {
        //         return $this->calculerSlaData($d);
        //     })

        //     ->addColumn('sla', fn($d) => $d->sla_data['sla'])

        //     ->addColumn('deadline', fn($d) => $d->sla_data['deadline']->format('d/m/Y'))

        //     ->addColumn('sla_statut', fn($d) => $d->sla_data['sla_statut'])

        //     ->addColumn('jours_restants', fn($d) => $d->sla_data['jours_restants'])

        //     ->addColumn('action', function ($d) {
        //         $url = route('admin.demandes-rh.show', $d->uuid);
        //         return '<a href="' . $url . '" class="action-btn" title="Voir la demande">
        //                 <i class="bi bi-eye"></i>
        //             </a>';
        //     })

        //     ->rawColumns(['statut', 'action'])
        //     ->make(true);

        return DataTables::eloquent($query)
            ->addColumn('uuid', fn($d) => $d->uuid)
            ->addColumn('reference', fn($d) => $d->reference)

            ->addColumn('agent', function ($d) {
                if (!$d->agent) return '-';
                return trim($d->agent->nom . ' ' . ($d->agent->prenom ?? ''));
            })

            ->addColumn('type_demande', function ($d) {
                return [
                    'id'      => $d->typeDemande?->id,
                    'libelle' => $d->typeDemande?->libelle ?? '-',
                ];
            })

            ->addColumn('objet', fn($d) => Str::limit($d->objet, 45))

            ->addColumn('date_demande', function ($d) {
                $date = $d->date_demande ?? $d->created_at;
                return $date ? Carbon::parse($date)->format('d/m/Y H:i') : '-';
            })

            ->addColumn('statut', function ($d) {
                $statut = $this->valeurStatut($d);

                return match ($statut) {
                    'soumise'         => '<span class="status-badge status-soumise">Soumise</span>',
                    'a_traiter'       => '<span class="status-badge status-traiter">À traiter</span>',
                    'en_cours'        => '<span class="status-badge status-cours">En cours</span>',
                    'infos_demandees' => '<span class="status-badge status-infos">Infos demandées</span>',
                    'validee'         => '<span class="status-badge status-validee">Validée</span>',
                    'cloturee'        => '<span class="status-badge status-cloturee">Clôturée</span>',
                    'rejetee'         => '<span class="status-badge status-rejetee">Rejetée</span>',
                    default           => '<span class="status-badge bg-light text-dark">'
                        . ucfirst(str_replace('_', ' ', $statut))
                        . '</span>',
                };
            })

            // ⭐ Calcul UNIQUE du SLA — stocké sur le modèle pour être réutilisé
            ->addColumn('sla_data', function ($d) {
                $sla = $this->calculerSlaData($d);
                // On mémorise sur le modèle pour les colonnes suivantes
                $d->sla_data_cache = $sla;
                return $sla;
            })

            ->addColumn('sla',            fn($d) => $d->sla_data_cache['sla'] ?? '-')
            ->addColumn('deadline',       fn($d) => isset($d->sla_data_cache['deadline'])
                ? $d->sla_data_cache['deadline']->format('d/m/Y')
                : '-')
            ->addColumn('sla_statut',     fn($d) => $d->sla_data_cache['sla_statut'] ?? '-')
            ->addColumn('jours_restants', fn($d) => $d->sla_data_cache['jours_restants'] ?? '-')

            ->addColumn('action', function ($d) {
                $url = route('admin.demandes-rh.show', $d->uuid);
                return '<a href="' . $url . '" class="action-btn" title="Voir la demande">
                    <i class="bi bi-eye"></i>
                </a>';
            })

            ->rawColumns(['statut', 'action'])
            ->make(true);
    }

    // ============================================================
    // ACTIONS WORKFLOW
    // ============================================================

    public function priseEnCharge(DemandeRh $demande): RedirectResponse
    {
        if ($this->valeurStatut($demande) !== StatutDemandeRh::Soumise->value) {
            return back()->with('error', "Cette demande ne peut pas être prise en charge dans son statut actuel.");
        }

        DB::transaction(function () use ($demande) {
            $ancien = $demande->statut;
            $demande->update([
                'statut'               => StatutDemandeRh::ATraiter,
                'date_prise_en_charge' => now(),
                'traite_par'           => Auth::id(),
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id'  => $demande->id,
                'ancien_statut'  => $ancien,
                'nouveau_statut' => StatutDemandeRh::ATraiter,
                'action'         => 'Demande prise en charge',
                'user_id'        => Auth::id(),
            ]);
        });

        $this->notifierCollaborateur($demande, 'prise_en_charge');

        return back()->with('success', 'La demande a été prise en charge.');
    }

    public function mettreEnCours(DemandeRh $demande): RedirectResponse
    {
        if ($this->valeurStatut($demande) !== StatutDemandeRh::ATraiter->value) {
            return back()->with('error', "Cette demande doit d'abord être prise en charge.");
        }

        DB::transaction(function () use ($demande) {
            $ancien = $demande->statut;
            $demande->update([
                'statut'          => StatutDemandeRh::EnCours,
                'date_traitement' => now(),
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id'  => $demande->id,
                'ancien_statut'  => $ancien,
                'nouveau_statut' => StatutDemandeRh::EnCours,
                'action'         => 'Traitement démarré',
                'user_id'        => Auth::id(),
            ]);
        });

        $this->notifierCollaborateur($demande, 'en_cours');

        return back()->with('success', 'Le traitement de la demande a été démarré.');
    }

    public function demanderInformations(DemandeRh $demande, Request $request): RedirectResponse
    {
        if ($this->valeurStatut($demande) !== StatutDemandeRh::EnCours->value) {
            return back()->with('error', "Cette action n'est possible que pour une demande en cours.");
        }

        $validated = $request->validate([
            'commentaire' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($demande, $validated) {
            $ancien = $demande->statut;
            $demande->update([
                'statut'         => StatutDemandeRh::InfosDemandees,
                'commentaire_rh' => $validated['commentaire'],
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id'  => $demande->id,
                'ancien_statut'  => $ancien,
                'nouveau_statut' => StatutDemandeRh::InfosDemandees,
                'action'         => 'Informations complémentaires demandées',
                'commentaire'    => $validated['commentaire'],
                'user_id'        => Auth::id(),
            ]);
        });

        $this->notifierCollaborateur($demande, 'infos_demandees', $validated['commentaire']);

        return back()->with('success', 'La demande d\'informations a été envoyée.');
    }

    public function valider(DemandeRh $demande, Request $request): RedirectResponse
    {
        if ($this->valeurStatut($demande) !== StatutDemandeRh::EnCours->value) {
            return back()->with('error', "Cette action n'est possible que pour une demande en cours.");
        }

        $validated = $request->validate([
            'commentaire'      => ['nullable', 'string', 'max:2000'],
            'pieces_jointes'   => ['nullable', 'array', 'max:5'],
            'pieces_jointes.*' => [
                'file',
                'max:5120',
                'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
                'extensions:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
            ],
        ]);

        $statut = StatutDemandeRh::Cloturee;

        DB::transaction(function () use ($demande, $request, $validated, $statut) {
            $ancien = $demande->statut;
            $demande->update([
                'statut'     => $statut,
                'valide_par' => Auth::id(),
            ]);

            if ($request->hasFile('pieces_jointes')) {
                foreach ($request->file('pieces_jointes') as $file) {
                    $path = $file->store('demandes-rh/' . $demande->uuid, 'demandes_rh');

                    DemandeRhPieceJointe::create([
                        'uuid'                     => (string) Str::uuid(),
                        'demande_rh_id'            => $demande->id,
                        'nom_original'             => $file->getClientOriginalName(),
                        'nom_stockage'             => basename($path),
                        'mime_type'                => $file->getMimeType(),
                        'taille'                   => $file->getSize(),
                        'chemin'                   => $path,
                        'uploaded_by'              => Auth::id(),
                        'depose_par_collaborateur' => false,
                    ]);
                }
            }

            DemandeRhHistorique::create([
                'demande_rh_id'  => $demande->id,
                'ancien_statut'  => $ancien,
                'nouveau_statut' => $statut,
                'action'         => 'Demande validée et clôturée',
                'commentaire'    => $validated['commentaire'] ?? null,
                'user_id'        => Auth::id(),
            ]);
        });

        $this->notifierCollaborateur($demande, 'validee', $validated['commentaire'] ?? null);

        return back()->with('success', 'La demande a été validée avec succès.');
    }

    public function rejeter(DemandeRh $demande, Request $request): RedirectResponse
    {
        if ($this->valeurStatut($demande) !== StatutDemandeRh::EnCours->value) {
            return back()->with('error', "Cette action n'est possible que pour une demande en cours.");
        }

        $validated = $request->validate([
            'motif_rejet' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($demande, $validated) {
            $ancien = $demande->statut;
            $demande->update([
                'statut'      => StatutDemandeRh::Rejetee,
                'valide_par'  => Auth::id(),
                'motif_rejet' => $validated['motif_rejet'],
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id'  => $demande->id,
                'ancien_statut'  => $ancien,
                'nouveau_statut' => StatutDemandeRh::Rejetee,
                'action'         => 'Demande rejetée',
                'commentaire'    => $validated['motif_rejet'],
                'user_id'        => Auth::id(),
            ]);
        });

        $this->notifierCollaborateur($demande, 'rejetee', $validated['motif_rejet']);

        return back()->with('success', 'La demande a été rejetée.');
    }

    public function cloturer(DemandeRh $demande): RedirectResponse
    {
        $statut = $this->valeurStatut($demande);

        if (!in_array($statut, [StatutDemandeRh::Validee->value, StatutDemandeRh::Rejetee->value], true)) {
            return back()->with('error', "Seule une demande validée ou rejetée peut être clôturée.");
        }

        DB::transaction(function () use ($demande) {
            $ancien = $demande->statut;
            $demande->update([
                'statut'       => StatutDemandeRh::Cloturee,
                'date_cloture' => now(),
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id'  => $demande->id,
                'ancien_statut'  => $ancien,
                'nouveau_statut' => StatutDemandeRh::Cloturee,
                'action'         => 'Demande clôturée',
                'user_id'        => Auth::id(),
            ]);
        });

        $this->notifierCollaborateur($demande, 'cloturee');

        return back()->with('success', 'La demande a été clôturée.');
    }

    public function affecter(DemandeRh $demande, Request $request): RedirectResponse
    {
        if ($this->valeurStatut($demande) === StatutDemandeRh::Cloturee->value) {
            return back()->with('error', "Une demande clôturée ne peut plus être réaffectée.");
        }

        $validated = $request->validate([
            'gestionnaire_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        DB::transaction(function () use ($demande, $validated) {
            $demande->update(['traite_par' => $validated['gestionnaire_id']]);

            DemandeRhHistorique::create([
                'demande_rh_id'  => $demande->id,
                'ancien_statut'  => $demande->statut,
                'nouveau_statut' => $demande->statut,
                'action'         => 'Demande affectée à un gestionnaire',
                'user_id'        => Auth::id(),
            ]);
        });

        $this->notifierGestionnaire($demande, 'affectee');

        return back()->with('success', 'La demande a été affectée avec succès.');
    }

    public function commentaire(DemandeRh $demande, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'commentaire' => ['required', 'string', 'max:2000'],
        ]);

        DemandeRhHistorique::create([
            'demande_rh_id'  => $demande->id,
            'ancien_statut'  => $demande->statut,
            'nouveau_statut' => $demande->statut,
            'action'         => 'Commentaire ajouté',
            'commentaire'    => $validated['commentaire'],
            'user_id'        => Auth::id(),
        ]);

        $auteurEstCollaborateur = (int) ($demande->agent?->uuid ?? 0) === (int) Auth::id();

        if ($auteurEstCollaborateur) {
            $this->notifierGestionnaire($demande, 'commentaire_agent', $validated['commentaire']);
        } else {
            $this->notifierCollaborateur($demande, 'commentaire_rh', $validated['commentaire']);
        }

        return back()->with('success', 'Le commentaire a été ajouté.');
    }

    public function ajouterPieceJointe(DemandeRh $demande, Request $request): RedirectResponse
    {
        if ($this->valeurStatut($demande) === StatutDemandeRh::Cloturee->value) {
            return back()->with('error', "Impossible d'ajouter un document à une demande clôturée.");
        }

        $request->validate([
            'pieces_jointes'   => ['required', 'array', 'max:5'],
            'pieces_jointes.*' => [
                'file',
                'max:5120',
                'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
                'extensions:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
            ],
        ]);

        DB::transaction(function () use ($demande, $request) {
            foreach ($request->file('pieces_jointes') as $file) {
                $path = $file->store('demandes-rh/' . $demande->uuid, 'demandes_rh');

                DemandeRhPieceJointe::create([
                    'uuid'                     => (string) Str::uuid(),
                    'demande_rh_id'            => $demande->id,
                    'nom_original'             => $file->getClientOriginalName(),
                    'nom_stockage'             => basename($path),
                    'mime_type'                => $file->getMimeType(),
                    'taille'                   => $file->getSize(),
                    'chemin'                   => $path,
                    'uploaded_by'              => Auth::id(),
                    'depose_par_collaborateur' => false,
                ]);
            }

            DemandeRhHistorique::create([
                'demande_rh_id'  => $demande->id,
                'ancien_statut'  => $demande->statut,
                'nouveau_statut' => $demande->statut,
                'action'         => 'Document transmis au collaborateur',
                'user_id'        => Auth::id(),
            ]);
        });

        $this->notifierCollaborateur($demande, 'document_ajoute');

        return back()->with('success', 'Le document a été transmis au collaborateur.');
    }

    // ============================================================
    // NOTIFICATIONS (applicatives + email)
    // ============================================================

    /**
     * Création : accusé de réception au collaborateur + alerte à l'équipe RH.
     */
    public function envoyerEmailCreationDemande(Agent $agent, DemandeRh $demande): void
    {
        $demande->loadMissing(['agent.user', 'typeDemande']);
        $service = app(NotificationService::class);

        $service->envoyer($agent, new DemandeRhNotification($demande, 'creee_agent'));

        $service->envoyer(
            $service->destinatairesRh(),
            new DemandeRhNotification($demande, 'creee_rh'),
            exclureUserIds: array_filter([$agent->user?->id])
        );
    }

    /**
     * Notifie le collaborateur propriétaire de la demande d'un changement.
     */
    private function notifierCollaborateur(DemandeRh $demande, string $evenement, ?string $commentaire = null): void
    {
        $demande->refresh()->loadMissing(['agent.user', 'typeDemande']);

        app(NotificationService::class)->envoyer(
            $demande->agent,
            new DemandeRhNotification($demande, $evenement, $commentaire),
            exclureUserIds: array_filter([Auth::id()])
        );
    }

    /**
     * Notifie le gestionnaire affecté, ou à défaut toute l'équipe RH.
     */
    private function notifierGestionnaire(DemandeRh $demande, string $evenement, ?string $commentaire = null): void
    {
        $demande->refresh()->loadMissing(['agent.user', 'typeDemande', 'traitePar']);
        $service = app(NotificationService::class);

        $destinataires = $demande->traitePar ?: $service->destinatairesRh();

        $service->envoyer(
            $destinataires,
            new DemandeRhNotification($demande, $evenement, $commentaire),
            exclureUserIds: array_filter([Auth::id()])
        );
    }

    // ============================================================
    // STATISTIQUES ET KPI POUR UN AGENT
    // ============================================================

    /**
     * Récupère l'ensemble des statistiques et KPI pour un agent.
     *
     * @param  Agent|null  $agent  L'agent concerné (par défaut : agent connecté)
     * @return array
     */
    public function statistiquesAgent(?Agent $agent = null): array
    {
        $agent ??= $this->agentConnecte();

        return [
            'total'              => $this->kpiTotalAgent($agent),
            'par_statut'         => $this->kpiParStatutAgent($agent),
            'par_groupe'         => $this->kpiParGroupeAgent($agent),
            'sla'                => $this->kpiSlaAgent($agent),
            'hors_delai'         => $this->kpiHorsDelaiAgent($agent),
            'delais'             => $this->kpiDelaisAgent($agent),
            'par_type'           => $this->kpiParTypeAgent($agent),
            'evolution_mensuelle' => $this->kpiEvolutionMensuelleAgent($agent),
            'derniere_activite'  => $this->kpiDerniereActiviteAgent($agent),
        ];
    }

    /**
     * Total des demandes de l'agent.
     */
    private function kpiTotalAgent(Agent $agent): int
    {
        return DemandeRh::where('agent_id', $agent->id)->count();
    }
    /**
     * Répartition des demandes par statut.
     *
     * @return array<string, int>
     */
    private function kpiParStatutAgent(Agent $agent): array
    {
        $counts = DemandeRh::query()
            ->where('agent_id', $agent->id)
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut')
            ->toArray();

        // Tous les statuts possibles (avec 0 par défaut)
        $tousLesStatuts = [
            'soumise',
            'a_traiter',
            'en_cours',
            'infos_demandees',
            'validee',
            'cloturee',
            'rejetee',
        ];

        $result = [];
        foreach ($tousLesStatuts as $statut) {
            $result[$statut] = (int) ($counts[$statut] ?? 0);
        }

        return $result;
    }

    /**
     * Répartition des demandes par groupe logique.
     *
     * @return array{
     *     a_traiter: int,
     *     en_cours: int,
     *     terminees: int,
     *     total_actives: int,
     *     total_terminees: int
     * }
     */
    private function kpiParGroupeAgent(Agent $agent): array
    {
        $counts = DemandeRh::query()
            ->where('agent_id', $agent->id)
            ->selectRaw("
            SUM(CASE WHEN statut IN ('soumise','a_traiter') THEN 1 ELSE 0 END) as a_traiter,
            SUM(CASE WHEN statut IN ('en_cours','infos_demandees') THEN 1 ELSE 0 END) as en_cours,
            SUM(CASE WHEN statut IN ('validee','cloturee','rejetee') THEN 1 ELSE 0 END) as terminees
        ")
            ->first();

        $aTraiter  = (int) ($counts->a_traiter ?? 0);
        $enCours   = (int) ($counts->en_cours ?? 0);
        $terminees = (int) ($counts->terminees ?? 0);

        return [
            'a_traiter'        => $aTraiter,
            'en_cours'         => $enCours,
            'terminees'        => $terminees,
            'total_actives'    => $aTraiter + $enCours,
            'total_terminees'  => $terminees,
        ];
    }

    /**
     * Répartition SLA des demandes actives de l'agent.
     *
     * @return array{
     *     dans_les_delais: int,
     *     aujourd_hui: int,
     *     en_retard: int,
     *     total_actives: int,
     *     taux_respect_sla: float
     * }
     */
    private function kpiSlaAgent(Agent $agent): array
    {
        // Récupère uniquement les demandes actives (statuts non terminés)
        $demandes = DemandeRh::query()
            ->where('agent_id', $agent->id)
            ->whereIn('statut', self::STATUTS_ACTIFS)
            ->with('typeDemande:id,delai_traitement')
            ->get(['id', 'date_demande', 'created_at', 'statut', 'type_demande_id']);

        $dansLesDelais = 0;
        $aujourdHui    = 0;
        $enRetard      = 0;

        $now = Carbon::now();

        foreach ($demandes as $demande) {
            $dateRef = $demande->date_demande
                ? Carbon::parse($demande->date_demande)
                : Carbon::parse($demande->created_at);

            $sla      = (int) ($demande->typeDemande->delai_traitement ?? 0);
            $deadline = $dateRef->copy()->addDays($sla);

            if ($now->greaterThan($deadline)) {
                $enRetard++;
            } elseif ($now->equalTo($deadline)) {
                $aujourdHui++;
            } else {
                $dansLesDelais++;
            }
        }

        $totalActives = $demandes->count();

        $tauxRespectSla = $totalActives > 0
            ? round((($dansLesDelais + $aujourdHui) / $totalActives) * 100, 2)
            : 100.0;

        return [
            'dans_les_delais'  => $dansLesDelais,
            'aujourd_hui'      => $aujourdHui,
            'en_retard'        => $enRetard,
            'total_actives'    => $totalActives,
            'taux_respect_sla' => $tauxRespectSla,
        ];
    }
    /**
     * Nombre de demandes actives hors délai (SLA dépassé).
     */
    private function kpiHorsDelaiAgent(Agent $agent): int
    {
        return DemandeRh::query()
            ->join('types_demandes_rh', 'demandes_rh.type_demande_id', '=', 'types_demandes_rh.id')
            ->where('demandes_rh.agent_id', $agent->id)
            ->whereIn('demandes_rh.statut', self::STATUTS_ACTIFS)
            ->whereRaw('
            DATE_ADD(
                COALESCE(demandes_rh.date_demande, demandes_rh.created_at),
                INTERVAL types_demandes_rh.delai_traitement DAY
            ) < NOW()
        ')
            ->count();
    }
    /**
     * Délais moyens de traitement (en jours).
     *
     * @return array{
     *     moyen_global: float,
     *     moyen_par_type: array<string, float>,
     *     plus_rapide: float,
     *     plus_lent: float
     * }
     */
    private function kpiDelaisAgent(Agent $agent): array
    {
        $demandes = DemandeRh::query()
            ->where('agent_id', $agent->id)
            ->whereNotNull('date_traitement')
            ->whereNotNull('date_demande')
            ->with('typeDemande:id,libelle')
            ->get(['id', 'date_demande', 'date_traitement', 'type_demande_id']);

        if ($demandes->isEmpty()) {
            return [
                'moyen_global'   => 0.0,
                'moyen_par_type' => [],
                'plus_rapide'    => 0.0,
                'plus_lent'      => 0.0,
            ];
        }

        $delais = $demandes->map(function ($d) {
            return Carbon::parse($d->date_demande)
                ->diffInDays(Carbon::parse($d->date_traitement));
        });

        // Moyenne par type
        $parType = $demandes
            ->groupBy('type_demande_id')
            ->map(function ($groupe) {
                $total = $groupe->sum(function ($d) {
                    return Carbon::parse($d->date_demande)
                        ->diffInDays(Carbon::parse($d->date_traitement));
                });
                return round($total / $groupe->count(), 2);
            })
            ->toArray();

        // Remplace les IDs par les libellés
        $moyenParType = [];
        foreach ($demandes as $d) {
            if (isset($parType[$d->type_demande_id])) {
                $libelle = $d->typeDemande->libelle ?? "Type #{$d->type_demande_id}";
                $moyenParType[$libelle] = $parType[$d->type_demande_id];
            }
        }

        return [
            'moyen_global'   => round($delais->avg(), 2),
            'moyen_par_type' => $moyenParType,
            'plus_rapide'    => round($delais->min(), 2),
            'plus_lent'      => round($delais->max(), 2),
        ];
    }

    /**
     * Top des types de demandes de l'agent.
     *
     * @return array<int, array{libelle: string, total: int, pourcentage: float}>
     */
    private function kpiParTypeAgent(Agent $agent): array
    {
        $total = DemandeRh::where('agent_id', $agent->id)->count();

        if ($total === 0) {
            return [];
        }

        $donnees = DemandeRh::query()
            ->where('demandes_rh.agent_id', $agent->id)
            ->join('types_demandes_rh', 'demandes_rh.type_demande_id', '=', 'types_demandes_rh.id')
            ->selectRaw('types_demandes_rh.libelle as libelle, COUNT(*) as total')
            ->groupBy('types_demandes_rh.id', 'types_demandes_rh.libelle')
            ->orderByDesc('total')
            ->get();

        return $donnees->map(function ($d) use ($total) {
            return [
                'libelle'     => $d->libelle,
                'total'       => (int) $d->total,
                'pourcentage' => round(((int) $d->total / $total) * 100, 2),
            ];
        })->toArray();
    }

    /**
     * Évolution mensuelle des demandes (12 derniers mois).
     *
     * @return array{labels: array<string>, valeurs: array<int>}
     */
    private function kpiEvolutionMensuelleAgent(Agent $agent): array
    {
        $debut = Carbon::now()->subMonths(11)->startOfMonth();

        $donnees = DemandeRh::query()
            ->where('agent_id', $agent->id)
            ->where('created_at', '>=', $debut)
            ->selectRaw("
            DATE_FORMAT(created_at, '%Y-%m') as mois,
            COUNT(*) as total
        ")
            ->groupBy('mois')
            ->orderBy('mois')
            ->pluck('total', 'mois')
            ->toArray();

        $labels = [];
        $valeurs = [];

        for ($i = 11; $i >= 0; $i--) {
            $mois = Carbon::now()->subMonths($i)->format('Y-m');
            $labels[] = Carbon::now()->subMonths($i)->translatedFormat('M Y');
            $valeurs[] = (int) ($donnees[$mois] ?? 0);
        }

        return [
            'labels'  => $labels,
            'valeurs' => $valeurs,
        ];
    }

    /**
     * Date de la dernière demande de l'agent.
     */
    private function kpiDerniereActiviteAgent(Agent $agent): ?array
    {
        $derniere = DemandeRh::query()
            ->where('agent_id', $agent->id)
            ->latest('created_at')
            ->first(['id', 'reference', 'objet', 'statut', 'created_at']);

        if (!$derniere) {
            return null;
        }

        return [
            'reference'  => $derniere->reference,
            'objet'      => $derniere->objet,
            'statut'     => $this->valeurStatut($derniere),
            'date'       => $derniere->created_at->format('d/m/Y H:i'),
        ];
    }

// ============================================================
// API — STATISTIQUES
// ============================================================

    /**
     * Retourne les statistiques de l'agent connecté (JSON).
     */
    public function statistiquesAgentConnecte(): \Illuminate\Http\JsonResponse
    {
        $agent = $this->agentConnecte();

        return response()->json([
            'success' => true,
            'data'    => $this->statistiquesAgent($agent),
        ]);
    }

    /**
     * Retourne les statistiques d'un agent spécifique (JSON).
     * Réservé aux RH/Admin.
     */
    public function statistiquesAgentParId(Agent $agent)
    {
        return response()->json([
            'success' => true,
            'agent'   => [
                'id'        => $agent->id,
                'matricule' => $agent->matricule,
                'nom'       => $agent->nom,
                'prenom'    => $agent->prenom,
            ],
            'data' => $this->statistiquesAgent($agent),
        ]);
    }

    public function statistiquesAgentParId2(Request $request)
    {

        if (!$request->filled('agent_id')  && !$request->filled('matricule')) {
            return response()->json([
                'success' => false,
                'message' => "Veuillez renseigner 'agent_id' ou 'matricule'.",
            ], 422);
        }

        if ($request->filled('agent_id')   && !is_numeric($request->input('agent_id'))) {
            return response()->json([
                'success' => false,
                'message' => "Le champ 'agent_id' doit être un entier.",
            ], 422);
        }

        if ($request->filled('matricule') && !is_string($request->input('matricule'))) {
            return response()->json([
                'success' => false,
                'message' => "Le champ 'matricule' doit être une chaîne de caractères.",
            ], 422);
        }


        $agentId = $request->input('agent_id');
        $matricule = $request->input('matricule');

        $agent = null;


        if (!empty($agentId)) {

            $agent = Agent::find((int) $agentId);
        }


        if (!$agent && !empty($matricule)) {

            $agent = Agent::where('matricule', $matricule)->first();
        }


        if (!$agent) {
            return response()->json([
                'success' => false,
                'message' => 'Agent non trouvé.',
            ], 404);
        }


        if (
            !empty($agentId) && !empty($matricule) && ((int) $agent->id !== (int) $agentId || (string) $agent->matricule !== (string) $matricule)
        ) {
            return response()->json([
                'success' => false,
                'message' => "L'agent_id et le matricule ne correspondent pas au même agent.",
            ], 422);
        }



        return response()->json([
            'success' => true,

            'agent' => [
                'id' => $agent->id,
                'matricule' => $agent->matricule,
                'nom' => $agent->nom,
                'prenom' => $agent->prenom,
                'nom_complet' => trim(
                    $agent->prenom . ' ' . $agent->nom
                ),
            ],

            'data' => $this->statistiquesAgent($agent),
        ]);
    }

    public function index2(Request $request): View
    {
        $agent = $this->agentConnecte();

        $query = DemandeRh::query()
            ->with(['typeDemande'])
            ->where('agent_id', $agent->id);

        $this->appliquerRecherche($query, $request);

        if ($request->filled('type')) {
            $query->where('type_demande_id', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $demandes = $query
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        foreach ($demandes as $demande) {
            $this->calculerSlaDemande($demande);
        }

        $types = TypeDemandeRh::query()
            ->actifs()
            ->orderBy('libelle')
            ->get();

        // ⭐ Statistiques complètes
        $statistiques = $this->statistiquesAgent($agent);

        return view('demandesRh.index', compact('demandes', 'types', 'statistiques'));
    }



}
