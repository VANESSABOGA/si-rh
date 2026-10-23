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

class DemandeRhControllerCopie extends Controller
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
    private function estRhOuAdmin(?User $user = null): bool
    {
        $user ??= Auth::user();

        return $user && $user->hasAnyRole(self::ROLES_RH_ADMIN);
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
                'piecesJointes',
                'traitePar',
            ])
            ->where('uuid', $uuid);

        // Restriction : agent propriétaire OU RH/Admin
        if (!$this->estRhOuAdmin($user)) {
            $query->where('agent_id', $user->agent_id);
        }

        $demande = $query->firstOrFail();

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
    private function generateReference(): string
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

        $validated = $request->validate([
            'type_demande_id'   => ['required', 'integer', 'exists:types_demandes_rh,id'],
            'objet'             => ['nullable', 'string', 'max:255'],
            'description'       => ['required', 'string', 'max:5000'],
            'usage_attestation' => ['nullable', 'string', 'max:255'],
            'mois'              => ['nullable', 'integer', 'between:1,12'],
            'annee'             => ['nullable', 'integer', 'min:2000', 'max:' . now()->year],
            'destinataire'      => ['nullable', 'string', 'max:255'],
            'pieces_jointes'    => ['nullable', 'array', 'max:5'],
            'pieces_jointes.*'  => [
                'file',
                'max:5120',
                'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
                'extensions:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
            ],
        ]);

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
        return $this->show($uuid);
    }

    /**
     * Télécharge une pièce jointe.
     */
    public function downloadPieceJointe(string $uuid)
    {
        $user = Auth::user();

        $piece = DemandeRhPieceJointe::query()
            ->where('uuid', $uuid)
            ->whereHas('demande', function ($query) use ($user) {
                if (!$this->estRhOuAdmin($user)) {
                    $query->where('agent_id', $user->agent_id);
                }
            })
            ->firstOrFail();

        abort_unless(
            Storage::disk('demandes_rh')->exists($piece->chemin),
            404,
            'Fichier introuvable.'
        );

        return Storage::disk('demandes_rh')->download(
            $piece->chemin,
            $piece->nom_original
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

        $demandes = $query->latest('created_at')->paginate(10)->withQueryString();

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

        $this->appliquerRecherche($query, $request);
        $this->appliquerFiltreAgent($query, $request);
        $this->appliquerFiltreType($query, $request);
        $this->appliquerFiltreStatut($query, $request);
        $this->appliquerFiltreStatutGroupe($query, $request);
        $this->appliquerFiltrePeriode($query, $request);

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

            // ⭐ UN SEUL calcul SLA par ligne, mémoïsé
            ->addColumn('sla_data', function ($d) {
                return $this->calculerSlaData($d);
            })

            ->addColumn('sla', fn($d) => $d->sla_data['sla'])

            ->addColumn('deadline', fn($d) => $d->sla_data['deadline']->format('d/m/Y'))

            ->addColumn('sla_statut', fn($d) => $d->sla_data['sla_statut'])

            ->addColumn('jours_restants', fn($d) => $d->sla_data['jours_restants'])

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

        return back()->with('success', 'Le document a été transmis au collaborateur.');
    }

    // ============================================================
    // NOTIFICATIONS
    // ============================================================

    public function envoyerEmailCreationDemande(Agent $agent, DemandeRh $demande): void
    {
        // Notifier l'agent
        $userAgent = $agent->user;

        if ($userAgent && !empty($userAgent->email)) {
            $this->sendMailNotifyDemandeRh(
                $agent,
                $demande,
                $userAgent->email,
                "Votre demande RH a été enregistrée — " . e($demande->reference),
                "Demande RH enregistrée ✅"
            );
        }

        // Notifier tous les RH / Admin
        $usersRh = User::role(self::ROLES_RH_ADMIN)->get();

        foreach ($usersRh as $rh) {
            if (empty($rh->email)) continue;
            if ($userAgent && $rh->id === $userAgent->id) continue;

            $this->sendMailNotifyDemandeRh(
                $agent,
                $demande,
                $rh->email,
                "Nouvelle demande RH — " . e($demande->reference),
                "Nouvelle demande à traiter 📋"
            );
        }
    }

    public function sendMailNotifyDemandeRh(
        Agent $agent,
        DemandeRh $demande,
        $email,
        $emailSubject,
        $titreMail
    ) {
        $agent = $demande->agent;

        $statutLibelle = $demande->statut instanceof StatutDemandeRh
            ? $demande->statut->libelle()
            : ($demande->statut ?? '-');

        $mailData = [
            'title'   => $titreMail,
            'btnLink' => route('login'),
            'btnText' => 'Consulter ma demande',
            'body'    => "
                <div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:600px;margin:0 auto;\">
                    <div style=\"background:linear-gradient(135deg,#076835 0%,#f7a400 100%);padding:25px;border-radius:10px 10px 0 0;text-align:center;\">
                        <h2 style=\"color:#fff;margin:0;font-size:24px;\">📋 Demande RH</h2>
                        <p style=\"color:#e8f0fe;margin:10px 0 0;font-size:15px;\">
                            Une nouvelle information concerne votre demande RH.
                        </p>
                    </div>
                    <div style=\"background:#fff;padding:30px;border:1px solid #e0e0e0;border-top:none;\">
                        <p>Bonjour <strong>" . e($agent->nom ?? '') . " " . e($agent->prenom ?? '') . "</strong>,</p>
                        <p>Votre demande RH a fait l'objet d'une mise à jour.</p>
                        <div style=\"background:#f8f9fa;border-left:4px solid #076835;padding:20px;margin:25px 0;border-radius:0 8px 8px 0;\">
                            <h3 style=\"margin:0 0 15px;color:#076835;font-size:18px;\">📌 Informations de la demande</h3>
                            <p style=\"margin:5px 0;\"><strong>Référence :</strong> " . e($demande->reference ?? '-') . "</p>
                            <p style=\"margin:5px 0;\"><strong>Type :</strong> " . e($demande->typeDemande->libelle ?? '-') . "</p>
                            <p style=\"margin:5px 0;\"><strong>Statut :</strong> " . e($statutLibelle) . "</p>
                        </div>
                        <div style=\"text-align:center;margin:35px 0;\">
                            <a href=\"" . route('login') . "\" style=\"background:#076835;color:#fff;padding:16px 32px;text-decoration:none;border-radius:8px;font-weight:bold;font-size:16px;display:inline-block;\">
                                🔑 Consulter ma demande
                            </a>
                        </div>
                        <hr style=\"border:none;border-top:1px solid #e0e0e0;margin:30px 0;\">
                        <p>Bien cordialement,<br>
                            <strong style=\"color:#076835;\">La Direction des Ressources Humaines</strong><br>
                            <span style=\"color:#666;font-size:14px;\">YAKO AFRICA ASSURANCES VIE</span> 🌍
                        </p>
                    </div>
                    <div style=\"background:#f8f9fa;padding:15px;border-radius:0 0 10px 10px;text-align:center;border:1px solid #e0e0e0;border-top:none;\">
                        <p style=\"margin:0;font-size:12px;color:#666;\">
                            © " . date('Y') . " YAKO AFRICA ASSURANCES VIE - Tous droits réservés.
                        </p>
                    </div>
                </div>
            ",
        ];

        try {
            Mail::send([], [], function ($message) use ($email, $emailSubject, $mailData) {
                $message->to($email)->subject($emailSubject)->html($mailData['body']);
            });

            Log::info('sendMailNotifyDemandeRh - mail envoyé', [
                'demande_id' => $demande->id,
                'email'      => $email,
            ]);
        } catch (\Throwable $e) {
            Log::warning('sendMailNotifyDemandeRh - échec', [
                'demande_id' => $demande->id ?? null,
                'email'      => $email,
                'error'      => $e->getMessage(),
            ]);
        }
    }
}
