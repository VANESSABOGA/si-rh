<?php

namespace App\Http\Controllers;

use App\Enums\PrioriteDemandeRh;
use App\Enums\StatutDemandeRh;
use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\DemandeRh;
use App\Models\DemandeRhHistorique;
use App\Models\DemandeRhPieceJointe;
use App\Models\TypeDemandeRh;
use App\Notifications\AgentCreatedNotification;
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
use Yajra\DataTables\Facades\DataTables;

class DemandeRhController222 extends Controller
{


    /**
     * Liste des demandes RH du collaborateur connecté.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();

        /*
         * ADAPTER CETTE LIGNE à ton système d'authentification.
         *
         * Si ton User possède bien agent_id :
         */
        $agentId = $user->agent->id;

        $query = DemandeRh::query()
            ->with([
                'typeDemande',
            ])
            ->where('agent_id', $agentId);

        /*
         * Recherche
         */
        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('objet', 'like', "%{$search}%");
            });
        }

        /*
         * Filtre par type
         */
        if ($request->filled('type')) {

            $query->where(
                'type_demande_id',
                $request->type
            );
        }

        /*
         * Filtre par statut
         */
        if ($request->filled('statut')) {

            $query->where(
                'statut',
                $request->statut
            );
        }

        /*
         * Pagination
         */
        $demandes = $query
            ->latest()
            ->paginate(10);

        /*
         * Types disponibles dans le formulaire.
         */
        $types = TypeDemandeRh::query()
            ->actifs()
            ->orderBy('libelle')
            ->get();

        /*
         * Statistiques du collaborateur.
         */
        $statistiques = [
            'total' => DemandeRh::where('agent_id', $agentId)->count(),

            'a_traiter' => DemandeRh::where('agent_id', $agentId)
                ->whereIn('statut', [
                    'soumise',
                    'a_traiter',
                ])
                ->count(),

            'en_cours' => DemandeRh::where('agent_id', $agentId)
                ->whereIn('statut', [
                    'en_cours',
                    'infos_demandees',
                ])
                ->count(),

            'terminees' => DemandeRh::where('agent_id', $agentId)
                ->whereIn('statut', [
                    'validee',
                    'cloturee',
                ])
                ->count(),
        ];

        return view(
            'demandesRh.index',
            compact(
                'demandes',
                'types',
                'statistiques'
            )
        );
    }


    /**
     * Affiche le formulaire de création.
     */
    public function create(): View
    {
        $types = TypeDemandeRh::query()
            ->actifs()
            ->orderBy('libelle')
            ->get();

        return view(
            'demandesRh.create',
            compact('types')
        );
    }


    /**
     * Enregistre une nouvelle demande RH.
     */
    public function store(Request $request): RedirectResponse
    {
        //$user = auth()->user();
        $user = Auth::user();
        $agent = $user->agent;

        $agentId = $agent->id;

        $validated = $request->validate([

            'type_demande_id' => ['required', 'integer', 'exists:types_demandes_rh,id',],
            'objet' => ['required', 'string', 'max:255',],
            'description' => ['required', 'string', 'max:5000',],
            'usage_attestation' => ['nullable', 'string', 'max:255',],
            'mois' => ['nullable', 'integer', 'between:1,12',],
            'annee' => ['nullable', 'integer', 'min:2000', 'max:' . now()->year,],
            'destinataire' => ['nullable', 'string', 'max:255',],
            'pieces_jointes' => ['nullable', 'array', 'max:5',],
            'pieces_jointes.*' => ['file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',],

        ]);

        $objet = $validated['objet'];
        $type = TypeDemandeRh::query()->where('id', $validated['type_demande_id'])->where('actif', true)->firstOrFail();

        // dd($request->all(), $type);
        if (!empty($validated['mois']) && !empty($validated['annee'])) {

            $objet = $type->libelle . ' (' . $validated['mois'] . '/' . $validated['annee'] . ')';
        }
        if (!empty($validated['usage_attestation'])) {

            $objet = $type->libelle . ' (' . $validated['usage_attestation'] . ')';
        }
        if (!empty($validated['destinataire'])) {

            $objet = $type->libelle . ' (' . $validated['destinataire'] . ')';
        }


        $demande = DB::transaction(function () use ($request, $validated, $agentId, $type, $objet) {

            $reference = $this->generateReference();
            $demande = DemandeRh::create([

                'uuid' => (string) Str::uuid(),
                'reference' => $reference,
                'agent_id' => $agentId,
                'type_demande_id' => $type->id,
                'objet' => $objet,
                'description' => $validated['description'],
                'statut' => StatutDemandeRh::Soumise,
                'priorite' => PrioriteDemandeRh::Normale,
                'date_demande' => now(),
            ]);

            /*
             * Historique initial.
             */
            DemandeRhHistorique::create([
                'demande_rh_id' => $demande->id,
                'ancien_statut' => null,
                'nouveau_statut' => StatutDemandeRh::Soumise,
                'action' => 'Demande créée',
                'commentaire' => 'La demande a été soumise par le collaborateur.',
                'user_id' => auth()->id(),
            ]);

            /*
             * Gestion des pièces jointes.
             */
            if ($request->hasFile('pieces_jointes')) {

                foreach ($request->file('pieces_jointes') as $file) {

                    /*
                     * Stockage privé.
                     *
                     * Exemple :
                     * storage/app/private/demandes-rh/DRH-2026-000001/
                     */
                    $path = $file->store('demandes-rh/' . $demande->uuid, 'demandes_rh');

                    DemandeRhPieceJointe::create([

                        'uuid' => (string) Str::uuid(),
                        'demande_rh_id' => $demande->id,
                        'nom_original' => $file->getClientOriginalName(),
                        'nom_stockage' => basename($path),
                        'mime_type' => $file->getMimeType(),
                        'taille' => $file->getSize(),
                        'chemin' => $path,
                        'uploaded_by' => auth()->id(),
                    ]);

                    //
                }
            }


            /*
         * Envoi de l'email de notification.
         */


            return $demande;
        });

        $email = $agent->user->email;
        $this->envoyerEmailCreationDemande($agent, $demande, $email);

        /*
         * Redirection vers le détail.
         */
        return redirect()
            //mes-demandes-rh.detail-demande.show
            ->route('mes-demandes-rh.detail-demande.show', $demande->uuid)->with(
                'success',
                'Votre demande a été soumise avec succès.'
            );
    }


    /**
     * Affiche le détail d'une demande.
     */
    public function show(string $uuid): View
    {
        $user = auth()->user();

        $agent = $user->agent;
        // dd($agent);
        $agentId = $agent->id;

        /*
         * IMPORTANT :
         * on filtre également par agent_id.
         *
         * Ainsi, même si un collaborateur connaît
         * l'UUID d'une autre demande, il ne pourra
         * pas la consulter.
         */
        $demande = DemandeRh::query()
            ->with([
                'typeDemande.service',
                'historiques.user',
                'piecesJointes',
            ])
            ->where('uuid', $uuid)
            ->where('agent_id', $agentId)
            ->firstOrFail();

        return view(
            'demandesRh.show',
            compact('demande')
        );
    }

    public function detailDemande22(string $uuid): View
    {
        // $user = auth()->user();

        // $agent = $user->agent;
        // // dd($agent);
        // $agentId = $agent->id;


        $demande = DemandeRh::query()
            ->with([
                'typeDemande.service',
                'historiques.user',
                'piecesJointes',
            ])
            ->where('uuid', $uuid)->firstOrFail();

        return view(
            'demandesRh.show2',
            compact('demande')
        );
    }

    public function detailDemande(string $uuid): View
    {
        $demande = DemandeRh::query()
            ->with([
                'agent.affectationActuelle.direction',
                'agent.affectationActuelle.departement',
                'agent.affectationActuelle.service',
                'agent.affectationActuelle.poste',
                'agent.affectationActuelle.superieur',

                'agent.contacts',

                'typeDemande.service',
                'historiques.user',
                'piecesJointes',
            ])
            ->where('uuid', $uuid)
            ->firstOrFail();

        // dd(
        //     $demande->agent->affectationActuelle->direction,
        //     $demande->agent->affectationActuelle->departement,
        //     $demande->agent->affectationActuelle->service,
        //     $demande->agent->affectationActuelle->poste,
        //     $demande->agent->affectationActuelle->superieur
        // );
        // dd($demande->agent);

        return view(
            'demandesRh.show2',
            compact('demande')
        );
    }

    public function detailDemande111(string $uuid): View
    {
        $demande = DemandeRh::query()
            ->with([
                'typeDemande.service',
                'historiques.user',
                'piecesJointes',
                'agent.direction',
                'agent.departement',
                'agent.service',
                'agent.poste',
                'agent.superieur',
                'traitePar',
            ])
            ->where('uuid', $uuid)
            ->firstOrFail();

        $gestionnaires = \App\Models\User::role(['rh', 'admin'])->orderBy('nom')->get();

        return view('demandesRh.show2', compact('demande', 'gestionnaires'));
    }


    /**
     * Télécharger une pièce jointe.
     */
    public function downloadPieceJointe222(string $uuid)
    {
        $user = auth()->user();

        $agentId = $user->agent_id;

        /*
         * On vérifie simultanément :
         *
         * 1. que la pièce existe ;
         * 2. qu'elle appartient à une demande ;
         * 3. que cette demande appartient au collaborateur.
         */
        $piece = DemandeRhPieceJointe::query()
            ->where('uuid', $uuid)
            ->whereHas('demande', function ($query) use ($agentId) {

                $query->where(
                    'agent_id',
                    $agentId
                );
            })
            ->firstOrFail();

        /*
         * Vérification du fichier privé.
         */
        abort_unless(
            Storage::disk('private')->exists($piece->chemin),
            404,
            'Fichier introuvable.'
        );

        return Storage::disk('private')->download(
            $piece->chemin,
            $piece->nom_original
        );
    }

    public function downloadPieceJointe(string $uuid)
    {
        $user = auth()->user();

        $agentId = $user->agent_id;


        /*
     * Vérification :
     * - la pièce jointe existe ;
     * - elle appartient à une demande ;
     * - la demande appartient bien au collaborateur connecté.
     */
        // $piece = DemandeRhPieceJointe::query()
        //     ->where('uuid', $uuid)
        //     ->whereHas('demande', function ($query) use ($agentId) {
        //         $query->where('agent_id', $agentId);
        //     })
        //     ->firstOrFail();

        $piece = DemandeRhPieceJointe::query()
            ->where('uuid', $uuid)
            ->whereHas('demande', function ($query) use ($user) {

                if ($user->hasAnyRole([
                    'rh',
                    'responsable_rh',
                    'super_admin',
                ])) {
                    return;
                }

                $query->where('agent_id', $user->agent_id);
            })
            ->firstOrFail();

        //  dd($piece);

        /*
     * Vérification de l'existence du fichier
     * sur le même disque que celui utilisé lors du dépôt.
     */
        abort_unless(
            Storage::disk('demandes_rh')->exists($piece->chemin),
            404,
            'Fichier introuvable.'
        );

        /*
     * Téléchargement sécurisé.
     */
        return Storage::disk('demandes_rh')->download(
            $piece->chemin,
            $piece->nom_original
        );
    }

    /**
     * Génère une référence unique :
     *
     * DRH-2026-000001
     */
    private function generateReference(): string
    {
        $year = now()->year;

        // $lastDemande = DemandeRh::query()
        //     ->whereYear('created_at', $year)
        //     ->orderByDesc('id')
        //     ->first();

        // $numero = $lastDemande
        //     ? ((int) substr($lastDemande->reference, -6)) + 1
        //     : 1;
        $numero = 1;

        return sprintf(
            'DRH-%d-%06d',
            $year,
            $numero
        );
    }

    /**
     * Liste de toutes les demandes RH (vue administrateur/RH).
     */

    public function liste_demandes_Rh2(Request $request)
    {
        $query = DemandeRh::query()
            ->with([
                'agent',
                'typeDemande',
            ]);

        $this->appliquerRecherche($query, $request);
        $this->appliquerFiltreAgent($query, $request);
        $this->appliquerFiltreType($query, $request);
        $this->appliquerFiltreStatut($query, $request);
        $this->appliquerFiltreStatutGroupe($query, $request);
        $this->appliquerFiltrePeriode($query, $request);

        /*
     * Pagination
     */
        $demandes = $query
            ->latest()
            ->paginate(10);

        /*
     * Calcul du SLA / Deadline
     */
        $aujourdHui = Carbon::today();

        foreach ($demandes as $demande) {

            // Date de départ :
            // priorité à date_demande, sinon created_at
            $dateReference = $demande->date_demande
                ? Carbon::parse($demande->date_demande)
                : Carbon::parse($demande->created_at);

            // SLA provenant de types_demandes_rh
            $delaiTraitement = (int) ($demande->typeDemande->delai_traitement ?? 0);

            // Calcul du deadline
            $deadline = $dateReference->copy()
                ->addDays($delaiTraitement);

            /*
         * Données ajoutées à la demande
         */
            $demande->date_reference_sla = $dateReference;
            $demande->sla = $delaiTraitement;
            $demande->deadline = $deadline;

            /*
         * Nombre de jours restants
         */
            $demande->jours_restants = $aujourdHui->diffInDays(
                $deadline,
                false
            );

            /*
         * État du SLA
         */
            if ($aujourdHui->gt($deadline)) {
                $demande->sla_statut = 'en_retard';
            } elseif ($aujourdHui->eq($deadline)) {
                $demande->sla_statut = 'aujourd_hui';
            } else {
                $demande->sla_statut = 'dans_les_delais';
            }
        }

        /*
     * Types disponibles dans le filtre
     */
        $types = TypeDemandeRh::query()
            ->actifs()
            ->orderBy('libelle')
            ->get();

        /*
     * Agents disponibles dans le filtre
     */
        $agents = Agent::query()
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        /*
     * Statistiques globales
     */
        $statistiques = $this->calculerStatistiques();

        dd($statistiques);
        // return view(
        //     'demandesRh.liste',
        //     compact(
        //         'demandes',
        //         'types',
        //         'agents',
        //         'statistiques'
        //     )
        // );
    }

    public function liste_demandes_Rh(Request $request)
    {
        // dd($request->all());
        $query = DemandeRh::query()
            ->with([
                'agent',
                'typeDemande',
            ]);

        /*
     * Filtres
     */
        $this->appliquerRecherche($query, $request);
        $this->appliquerFiltreAgent($query, $request);
        $this->appliquerFiltreType($query, $request);
        $this->appliquerFiltreStatut($query, $request);
        $this->appliquerFiltreStatutGroupe($query, $request);
        $this->appliquerFiltrePeriode($query, $request);

        /*
     * Pagination
     */
        $demandes = $query
            ->latest()
            ->paginate(10);

        /*
     * Calcul SLA / Deadline
     */
        $aujourdHui = Carbon::today();

        foreach ($demandes as $demande) {

            /*
         * Date de référence SLA
         */
            $dateReference = $demande->date_demande
                ? Carbon::parse($demande->date_demande)
                : Carbon::parse($demande->created_at);

            /*
         * SLA
         */
            $delaiTraitement = (int) (
                $demande->typeDemande->delai_traitement ?? 0
            );

            /*
         * Deadline
         */
            $deadline = $dateReference
                ->copy()
                ->addDays($delaiTraitement);

            /*
         * Ajouter les informations à l'objet demande
         */
            $demande->date_reference_sla = $dateReference;
            $demande->sla = $delaiTraitement;
            $demande->deadline = $deadline;

            /*
         * Jours restants
         */
            $demande->jours_restants = $aujourdHui->diffInDays(
                $deadline,
                false
            );

            /*
         * Statut SLA
         */
            if ($aujourdHui->gt($deadline)) {

                $demande->sla_statut = 'en_retard';
            } elseif ($aujourdHui->eq($deadline)) {

                $demande->sla_statut = 'aujourd_hui';
            } else {

                $demande->sla_statut = 'dans_les_delais';
            }
        }

        /*
     * Types disponibles
     */
        $types = TypeDemandeRh::query()
            ->actifs()
            ->orderBy('libelle')
            ->get();

        /*
     * Agents disponibles
     */
        $agents = Agent::query()
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        /*
     * Statistiques / KPI
     */
        $statistiques = $this->calculerStatistiques();

        dd($demandes);
        return view(
            'demandesRh.liste',
            compact(
                'demandes',
                'types',
                'agents',
                'statistiques'
            )
        );
    }

    /**
     * Recherche texte libre (référence, objet).
     */
    // private function appliquerRecherche($query, Request $request): void
    // {
    //     if ($request->filled('search')) {

    //         $search = trim($request->search);

    //         $query->where(function ($q) use ($search) {

    //             $q->where('reference', 'like', "%{$search}%")
    //                 ->orWhere('objet', 'like', "%{$search}%");
    //         });
    //     }
    // }

    private function appliquerRecherche($query, Request $request): void
    {
        $search = $request->input('search');

        if (is_array($search)) {
            $search = $search['value'] ?? null;
        }

        $search = is_string($search) ? trim($search) : null;

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('objet', 'like', "%{$search}%");
            });
        }
    }

    /**
     * Filtre par collaborateur.
     */
    private function appliquerFiltreAgent($query, Request $request): void
    {
        if ($request->filled('agent')) {

            $query->where('agent_id', $request->agent);
        }
    }

    /**
     * Filtre par type de demande.
     */
    private function appliquerFiltreType($query, Request $request): void
    {
        if ($request->filled('type')) {

            $query->where('type_demande_id', $request->type);
        }
    }

    /**
     * Filtre par statut précis.
     */
    private function appliquerFiltreStatut($query, Request $request): void
    {
        if ($request->filled('statut')) {

            $query->where('statut', $request->statut);
        }
    }

    /**
     * Filtre par groupe de statuts, utilisé par les KPI cliquables.
     */
    private function appliquerFiltreStatutGroupe($query, Request $request): void
    {
        if (! $request->filled('statut_groupe')) {
            return;
        }

        $groupes = [
            'a_traiter' => ['soumise', 'a_traiter'],
            'en_cours'  => ['en_cours', 'infos_demandees'],
            'terminees' => ['validee', 'cloturee'],
        ];

        $statuts = $groupes[$request->statut_groupe] ?? null;

        if ($statuts) {
            $query->whereIn('statut', $statuts);
        }
    }

    /**
     * Filtre par période de création (date_debut / date_fin).
     */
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
     * Statistiques globales toutes demandes confondues (pour les KPI).
     */
    /**
     * Statistiques globales toutes demandes confondues.
     */
    private function calculerStatistiques(): array
    {
        $aujourdHui = Carbon::today();

        $demandes = DemandeRh::with('typeDemande')->get();

        $total = $demandes->count();

        /*
     * Demandes à traiter
     */
        $aTraiter = $demandes
            ->whereIn('statut', [
                'soumise',
                'a_traiter',
            ])
            ->count();

        /*
     * Demandes en cours
     */
        $enCours = $demandes
            ->whereIn('statut', [
                'en_cours',
                'infos_demandees',
            ])
            ->count();

        /*
     * Demandes terminées
     */
        $terminees = $demandes
            ->whereIn('statut', [
                'validee',
                'cloturee',
                'traitee',
                'approuvee',
                'rejetee',
            ])
            ->count();

        /*
     * Demandes non traitées hors délai
     */
        $nonTraiteesHorsDelai = 0;

        foreach ($demandes as $demande) {

            /*
         * Une demande est considérée comme traitée
         * si elle possède l'un des statuts suivants.
         */
            // $estTraitee = in_array(
            //     strtolower(trim($demande->statut)),
            //     [
            //         'validee',
            //         'validée',
            //         'cloturee',
            //         'clôturée',
            //         'traitee',
            //         'traitée',
            //         'approuvee',
            //         'approuvée',
            //         'rejetee',
            //         'rejetée',
            //     ],
            //     true
            // );

            $statut = $demande->statut instanceof \App\Enums\StatutDemandeRh
                ? $demande->statut->value
                : (string) $demande->statut;

            $estTraitee = in_array(
                strtolower(trim($statut)),
                [
                    'validee',
                    'validée',
                    'cloturee',
                    'clôturée',
                    'traitee',
                    'traitée',
                    'approuvee',
                    'approuvée',
                    'rejetee',
                    'rejetée',
                ],
                true
            );

            /*
         * Si la demande est déjà traitée,
         * elle ne peut pas être "non traitée hors délai".
         */
            if ($estTraitee) {
                continue;
            }

            /*
         * Date de référence :
         *
         * priorité à date_demande
         * sinon created_at
         */
            $dateReference = $demande->date_demande
                ? Carbon::parse($demande->date_demande)
                : Carbon::parse($demande->created_at);

            /*
         * SLA provenant de types_demandes_rh.delai_traitement
         */
            $delai = (int) (
                $demande->typeDemande->delai_traitement ?? 0
            );

            /*
         * Calcul du deadline.
         */
            $deadline = $dateReference
                ->copy()
                ->addDays($delai);

            /*
         * Demande non traitée ET deadline dépassé.
         */
            if ($aujourdHui->gt($deadline)) {
                $nonTraiteesHorsDelai++;
            }
        }

        return [
            'total' => $total,
            'soumises' => $total - $aTraiter - $enCours - $terminees,

            'a_traiter' => $aTraiter,

            'en_cours' => $enCours,

            'terminees' => $terminees,

            'non_traitees_hors_delai' => $nonTraiteesHorsDelai,
        ];
    }

    /**
     * Prend en charge une demande soumise.
     */
    public function priseEnCharge(DemandeRh $demande): RedirectResponse
    {
        if ($demande->statut !== StatutDemandeRh::Soumise) {
            return redirect()->back()->with(
                'error',
                "Cette demande ne peut pas être prise en charge dans son statut actuel."
            );
        }

        DB::transaction(function () use ($demande) {

            $ancienStatut = $demande->statut;

            $demande->update([
                'statut' => StatutDemandeRh::ATraiter,
                'date_prise_en_charge' => now(),
                'traite_par' => auth()->id(),
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id' => $demande->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => StatutDemandeRh::ATraiter,
                'action' => 'Demande prise en charge',
                'commentaire' => null,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->back()->with(
            'success',
            'La demande a été prise en charge.'
        );
    }


    /**
     * Démarre le traitement effectif de la demande.
     */
    public function mettreEnCours(DemandeRh $demande): RedirectResponse
    {
        if ($demande->statut !== StatutDemandeRh::ATraiter) {
            return redirect()->back()->with(
                'error',
                "Cette demande doit d'abord être prise en charge."
            );
        }

        DB::transaction(function () use ($demande) {

            $ancienStatut = $demande->statut;

            $demande->update([
                'statut' => StatutDemandeRh::EnCours,
                'date_traitement' => now(),
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id' => $demande->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => StatutDemandeRh::EnCours,
                'action' => 'Traitement démarré',
                'commentaire' => null,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->back()->with(
            'success',
            'Le traitement de la demande a été démarré.'
        );
    }


    /**
     * Demande des informations complémentaires au collaborateur.
     */
    public function demanderInformations(DemandeRh $demande, Request $request): RedirectResponse
    {
        if ($demande->statut !== StatutDemandeRh::EnCours) {
            return redirect()->back()->with(
                'error',
                "Cette action n'est possible que pour une demande en cours de traitement."
            );
        }

        $validated = $request->validate([
            'commentaire' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($demande, $validated) {

            $ancienStatut = $demande->statut;

            $demande->update([
                'statut' => StatutDemandeRh::InfosDemandees,
                'commentaire_rh' => $validated['commentaire'],
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id' => $demande->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => StatutDemandeRh::InfosDemandees,
                'action' => 'Informations complémentaires demandées',
                'commentaire' => $validated['commentaire'],
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->back()->with(
            'success',
            'La demande d\'informations complémentaires a été envoyée au collaborateur.'
        );
    }


    /**
     * Valide la demande.
     */
    public function valider2026(DemandeRh $demande, Request $request): RedirectResponse
    {

        // dd($request->all(), $demande);



        if ($demande->statut !== StatutDemandeRh::EnCours) {
            return redirect()->back()->with(
                'error',
                "Cette action n'est possible que pour une demande en cours de traitement."
            );
        }

        $validated = $request->validate([
            'commentaire' => ['nullable', 'string', 'max:2000'],
            'pieces_jointes' => ['nullable', 'file', 'max:2048'],
        ]);


        DB::transaction(function () use ($demande, $validated) {

            $ancienStatut = $demande->statut;

            $demande->update([
                'statut' => StatutDemandeRh::Validee,
                'valide_par' => auth()->id(),
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id' => $demande->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => StatutDemandeRh::Validee,
                'action' => 'Demande validée',
                'commentaire' => $validated['commentaire'] ?? null,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->back()->with(
            'success',
            'La demande a été validée.'
        );
    }

    public function valider(DemandeRh $demande, Request $request): RedirectResponse
    {

        if ($demande->statut !== StatutDemandeRh::EnCours) {
            return redirect()->back()->with(
                'error',
                "Cette action n'est possible que pour une demande en cours de traitement."
            );
        }

        $validated = $request->validate([
            'commentaire' => ['nullable', 'string', 'max:2000'],
            'pieces_jointes' => ['nullable', 'array', 'max:5'],
            'pieces_jointes.*' => [
                'file',
                'max:5120',
                'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
            ],
        ]);

        DB::transaction(function () use ($demande, $request, $validated) {

            $ancienStatut = $demande->statut;
            $demande->update([
                'statut' => StatutDemandeRh::Validee,
                'valide_par' => auth()->id(),
            ]);

            if ($request->hasFile('pieces_jointes')) {

                foreach ($request->file('pieces_jointes') as $file) {

                    $path = $file->store('demandes-rh/' . $demande->uuid, 'demandes_rh');

                    DemandeRhPieceJointe::create([
                        'uuid' => (string) Str::uuid(),
                        'demande_rh_id' => $demande->id,
                        'nom_original' => $file->getClientOriginalName(),
                        'nom_stockage' => basename($path),
                        'mime_type' => $file->getMimeType(),
                        'taille' => $file->getSize(),
                        'chemin' => $path,
                        'uploaded_by' => auth()->id(),
                        'depose_par_collaborateur' => false,
                    ]);
                }
            }

            DemandeRhHistorique::create([
                'demande_rh_id' => $demande->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => StatutDemandeRh::Validee,
                'action' => 'Demande validée',
                'commentaire' => $validated['commentaire'] ?? null,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->back()->with(
            'success',
            'La demande a été validée avec succès.'
        );
    }


    /**
     * Rejette la demande avec un motif obligatoire.
     */
    public function rejeter(DemandeRh $demande, Request $request): RedirectResponse
    {
        if ($demande->statut !== StatutDemandeRh::EnCours) {
            return redirect()->back()->with(
                'error',
                "Cette action n'est possible que pour une demande en cours de traitement."
            );
        }

        $validated = $request->validate([
            'motif_rejet' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($demande, $validated) {

            $ancienStatut = $demande->statut;

            $demande->update([
                'statut' => StatutDemandeRh::Rejetee,
                'valide_par' => auth()->id(),
                'motif_rejet' => $validated['motif_rejet'],
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id' => $demande->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => StatutDemandeRh::Rejetee,
                'action' => 'Demande rejetée',
                'commentaire' => $validated['motif_rejet'],
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->back()->with(
            'success',
            'La demande a été rejetée.'
        );
    }


    /**
     * Clôture définitivement une demande validée ou rejetée.
     */
    public function cloturer(DemandeRh $demande): RedirectResponse
    {
        if (! in_array($demande->statut, [StatutDemandeRh::Validee, StatutDemandeRh::Rejetee], true)) {
            return redirect()->back()->with(
                'error',
                "Seule une demande validée ou rejetée peut être clôturée."
            );
        }

        DB::transaction(function () use ($demande) {

            $ancienStatut = $demande->statut;

            $demande->update([
                'statut' => StatutDemandeRh::Cloturee,
                'date_cloture' => now(),
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id' => $demande->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => StatutDemandeRh::Cloturee,
                'action' => 'Demande clôturée',
                'commentaire' => null,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->back()->with(
            'success',
            'La demande a été clôturée.'
        );
    }


    /**
     * Affecte (ou réaffecte) la demande à un gestionnaire RH.
     * N'entraîne pas de changement de statut.
     */
    public function affecter(DemandeRh $demande, Request $request): RedirectResponse
    {
        if ($demande->statut === StatutDemandeRh::Cloturee) {
            return redirect()->back()->with(
                'error',
                "Une demande clôturée ne peut plus être réaffectée."
            );
        }

        $validated = $request->validate([
            'gestionnaire_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        DB::transaction(function () use ($demande, $validated) {

            $demande->update([
                'traite_par' => $validated['gestionnaire_id'],
            ]);

            DemandeRhHistorique::create([
                'demande_rh_id' => $demande->id,
                'ancien_statut' => $demande->statut,
                'nouveau_statut' => $demande->statut,
                'action' => 'Demande affectée à un gestionnaire',
                'commentaire' => null,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->back()->with(
            'success',
            'La demande a été affectée avec succès.'
        );
    }


    /**
     * Ajoute un commentaire RH libre, sans changement de statut.
     */
    public function commentaire(DemandeRh $demande, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'commentaire' => ['required', 'string', 'max:2000'],
        ]);

        DemandeRhHistorique::create([
            'demande_rh_id' => $demande->id,
            'ancien_statut' => $demande->statut,
            'nouveau_statut' => $demande->statut,
            'action' => 'Commentaire ajouté',
            'commentaire' => $validated['commentaire'],
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with(
            'success',
            'Le commentaire a été ajouté.'
        );
    }

    /**
     * Ajoute une ou plusieurs pièces jointes déposées par le RH,
     * à destination du collaborateur (ex : attestation générée).
     */
    public function ajouterPieceJointe(DemandeRh $demande, Request $request): RedirectResponse
    {
        if ($demande->statut === StatutDemandeRh::Cloturee) {
            return redirect()->back()->with(
                'error',
                "Impossible d'ajouter un document à une demande clôturée."
            );
        }

        $validated = $request->validate([
            'pieces_jointes' => ['required', 'array', 'max:5'],
            'pieces_jointes.*' => [
                'file',
                'max:5120',
                'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
            ],
        ]);

        DB::transaction(function () use ($demande, $request) {

            foreach ($request->file('pieces_jointes') as $file) {

                $path = $file->store(
                    'demandes-rh/' . $demande->uuid,
                    'demandes_rh'
                );

                DemandeRhPieceJointe::create([
                    'uuid' => (string) Str::uuid(),
                    'demande_rh_id' => $demande->id,
                    'nom_original' => $file->getClientOriginalName(),
                    'nom_stockage' => basename($path),
                    'mime_type' => $file->getMimeType(),
                    'taille' => $file->getSize(),
                    'chemin' => $path,
                    'uploaded_by' => auth()->id(),
                    'depose_par_collaborateur' => false,
                ]);
            }

            DemandeRhHistorique::create([
                'demande_rh_id' => $demande->id,
                'ancien_statut' => $demande->statut,
                'nouveau_statut' => $demande->statut,
                'action' => 'Document transmis au collaborateur',
                'commentaire' => null,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->back()->with(
            'success',
            'Le document a été transmis au collaborateur.'
        );
    }



    public function envoyerEmailCreationDemande(Agent $agent, DemandeRh $demande, $email = null)
    {

        $email = "vanessa.boga@yakoafricassur.com";
        // Récupérer le compte utilisateur lié à l'agent
        $user = $agent->user;

        if (!$user) {
            Log::warning('envoyerEmailCreationDemande - aucun utilisateur lié à l\'agent', [
                'agent_id' => $agent->id,
            ]);

            return;
        }

        if (empty($user->email)) {
            Log::warning('envoyerEmailCreationDemande - aucun email fourni', [
                'agent_id' => $agent->id,
                'user_id'  => $user->id,
            ]);

            return;
        }

        //$email = $user->email;
        $emailSubject = "Bienvenue dans le SI-RH YAKO AFRICA ASSURANCES VIE 🎉";
        $titreMail = "Bienvenue dans votre espace agent ✅";

        $this->sendMailNotifyDemandeRh($agent, $demande, $email, $emailSubject, $titreMail);
    }

    public function coffreAgent(): View
    {
        $agent = auth()->user()?->agent;

        if (! $agent) {
            abort(403, "Aucun agent rattaché à ce compte.");
        }

        // ============================================================
        // 1. Charger TOUS les documents de l'agent
        // ============================================================
        $documents = $agent->documents()
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($d) {
                return [
                    'id'            => $d->id,
                    'libelle'       => $d->libelle ?? $d->nom ?? $d->type_document ?? 'Document',
                    'type_document' => $d->type_document ?? 'autre',
                    'categorie'     => $this->categoriserDocument($d->type_document ?? 'autre'),
                    'statut'        => $d->statut ?? 'disponible',
                    'date_ajout'    => $d->created_at?->format('d/m/Y'),
                    'date_ajout_iso' => $d->created_at?->toIso8601String(),
                    'taille'        => $d->fichier && Storage::exists($d->fichier)
                        ? $this->formatTaille(Storage::size($d->fichier))
                        : null,
                    'extension'     => $d->fichier
                        ? strtolower(pathinfo($d->fichier, PATHINFO_EXTENSION))
                        : null,
                    'url'           => $d->fichier ? Storage::url($d->fichier) : null,
                    'url_download'  => $d->fichier
                        ? route('documents.coffre.download', $d->id)
                        : null,
                ];
            });

        // ============================================================
        // 2. Grouper par catégorie
        // ============================================================
        $documentsParCategorie = $documents->groupBy('categorie');

        // ============================================================
        // 3. Statistiques
        // ============================================================
        $stats = [
            'total'     => $documents->count(),
            'categories' => $documentsParCategorie->count(),
            'signes'    => $documents->where('statut', 'signe')->count(),
            'recent'    => $documents->where('date_ajout_iso', '>=', now()->subDays(30)->toIso8601String())->count(),
        ];

        // ============================================================
        // 4. Labels des catégories
        // ============================================================
        $categories = [
            'contrat'      => ['label' => 'Contrats',           'icon' => 'bx-file-blank',    'color' => '#0d6efd'],
            'identite'     => ['label' => 'Pièces d\'identité', 'icon' => 'bx-id-card',       'color' => '#198754'],
            'diplome'      => ['label' => 'Diplômes',           'icon' => 'bx-award',         'color' => '#f59e0b'],
            'paie'         => ['label' => 'Fiches de paie',     'icon' => 'bx-money',         'color' => '#dc3545'],
            'deontologie'  => ['label' => 'Code de déontologie', 'icon' => 'bx-check-shield',  'color' => '#033f1f'],
            'attestation'  => ['label' => 'Attestations',       'icon' => 'bx-file',          'color' => '#6f42c1'],
            'administratif' => ['label' => 'Administratif',      'icon' => 'bx-folder',        'color' => '#64748b'],
            'autre'        => ['label' => 'Autres',             'icon' => 'bx-file-blank',    'color' => '#94a3b8'],
        ];

        return view('pages.admins.coffre-agent', compact(
            'agent',
            'documents',
            'documentsParCategorie',
            'stats',
            'categories'
        ));
    }

    /**
     * Détermine la catégorie d'un document selon son type.
     */
    private function categoriserDocument(string $type): string
    {
        $type = strtolower($type);

        return match (true) {
            str_contains($type, 'contrat')       => 'contrat',
            str_contains($type, 'identite')      => 'identite',
            str_contains($type, 'cni'),
            str_contains($type, 'passeport')     => 'identite',
            str_contains($type, 'diplome'),
            str_contains($type, 'certificat')    => 'diplome',
            str_contains($type, 'paie'),
            str_contains($type, 'salaire')       => 'paie',
            str_contains($type, 'deontologie')   => 'deontologie',
            str_contains($type, 'attestation')   => 'attestation',
            default                              => 'autre',
        };
    }

    /**
     * Formate une taille en octets → "1,2 Mo".
     */
    private function formatTaille(int $bytes): string
    {
        if ($bytes < 1024) return $bytes . ' o';
        if ($bytes < 1024 * 1024) return round($bytes / 1024, 1) . ' Ko';
        return round($bytes / (1024 * 1024), 1) . ' Mo';
    }


    public function sendMailNotifyDemandeRh(
        Agent $agent,
        DemandeRh $demande,
        $email,
        $emailSubject,
        $titreMail
    ) {
        $agent = $demande->agent;

        $mailData = [
            'title'   => $titreMail,
            'btnLink' => route('login'),
            'btnText' => 'Consulter ma demande',

            'body' => "
        <div style=\"font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto;\">

            <!-- HEADER -->
            <div style=\"background: linear-gradient(135deg, #076835 0%, #f7a400 100%);
                        padding: 25px;
                        border-radius: 10px 10px 0 0;
                        text-align: center;\">

                <h2 style=\"color: white; margin: 0; font-size: 24px;\">
                    📋 Demande RH
                </h2>

                <p style=\"color: #e8f0fe; margin: 10px 0 0 0; font-size: 15px;\">
                    Une nouvelle information concerne votre demande RH.
                </p>
            </div>

            <!-- BODY -->
            <div style=\"background: white;
                        padding: 30px;
                        border: 1px solid #e0e0e0;
                        border-top: none;\">

                <p style=\"margin: 0 0 20px 0; font-size: 16px;\">
                    Bonjour <strong>"
                . e($agent->nom ?? '') . " "
                . e($agent->prenom ?? '')
                . "</strong>,
                </p>

                <p style=\"margin: 0 0 20px 0; font-size: 16px;\">
                    Votre demande RH a fait l'objet d'une mise à jour.
                </p>

                <!-- INFORMATIONS DEMANDE -->
                <div style=\"background: #f8f9fa;
                            border-left: 4px solid #076835;
                            padding: 20px;
                            margin: 25px 0;
                            border-radius: 0 8px 8px 0;\">

                    <h3 style=\"margin: 0 0 15px 0; color: #076835; font-size: 18px;\">
                        📌 Informations de la demande
                    </h3>

                    <p style=\"margin: 5px 0; font-size: 15px;\">
                        <strong>Référence :</strong>
                        " . e($demande->reference ?? '-') . "
                    </p>

                    <p style=\"margin: 5px 0; font-size: 15px;\">
                        <strong>Type :</strong>
                        " . e($demande->typeDemandeRh->libelle ?? '-') . "
                    </p>

                    <p style=\"margin: 5px 0; font-size: 15px;\">
                        <strong>Statut :</strong>
                        " . e(
                    $demande->statut instanceof \App\Enums\StatutDemandeRh
                        ? $demande->statut->libelle()
                        : ($demande->statut ?? '-')
                ) . "
                    </p>

                </div>

                <p style=\"margin: 0 0 15px 0; font-size: 15px;\">
                    Nous vous invitons à vous connecter à votre espace collaborateur
                    afin de consulter les détails de votre demande et, le cas échéant,
                    effectuer les actions nécessaires.
                </p>

                <!-- BOUTON -->
                <div style=\"text-align: center; margin: 35px 0;\">

                    <a href=\"" . route('login') . "\" style=\"
                        background: #076835;
                        color: #ffffff;
                        padding: 16px 32px;
                        text-decoration: none;
                        border-radius: 8px;
                        font-weight: bold;
                        font-size: 16px;
                        display: inline-block;
                        box-shadow: 0 4px 10px rgba(7, 104, 53, 0.2);
                    \">
                        🔑 Consulter ma demande
                    </a>

                </div>

                <!-- REMARQUE -->
                <div style=\"background: #fff8e1;
                            border: 1px solid #f7a400;
                            padding: 15px;
                            border-radius: 8px;
                            margin: 20px 0;\">

                    <p style=\"margin: 0; color: #8a6d3b; font-size: 14px;\">
                        <strong>📌 Remarque :</strong>
                        Ceci est une notification automatique.
                        Pour toute question concernant votre demande,
                        veuillez vous rapprocher du service des Ressources Humaines.
                    </p>

                </div>

                <hr style=\"border: none;
                           border-top: 1px solid #e0e0e0;
                           margin: 30px 0;\">

                <p style=\"margin: 0; font-size: 16px;\">
                    Bien cordialement,<br>
                    <strong style=\"color: #076835;\">
                        La Direction des Ressources Humaines
                    </strong><br>
                    <span style=\"color: #666; font-size: 14px;\">
                        YAKO AFRICA ASSURANCES VIE
                    </span> 🌍
                </p>

            </div>

            <!-- FOOTER -->
            <div style=\"background: #f8f9fa;
                        padding: 15px;
                        border-radius: 0 0 10px 10px;
                        text-align: center;
                        border: 1px solid #e0e0e0;
                        border-top: none;\">

                <p style=\"margin: 0; font-size: 12px; color: #666;\">
                    © 2026 YAKO AFRICA ASSURANCES VIE - Tous droits réservés.<br>

                    <span style=\"color: #999;\">
                        Ceci est un message automatique, merci de ne pas y répondre directement.
                    </span>
                </p>

            </div>

        </div>
        "
        ];

        try {

            Mail::send([], [], function ($message) use (
                $email,
                $emailSubject,
                $mailData
            ) {
                $message->to($email)
                    ->subject($emailSubject)
                    ->html($mailData['body']);
            });

            Log::info('sendMailNotifyDemandeRh - mail envoyé', [
                'demande_id' => $demande->id,
                'email'      => $email,
                'subject'    => $emailSubject,
            ]);
        } catch (\Throwable $e) {

            Log::warning('sendMailNotifyDemandeRh - échec de l\'envoi', [
                'demande_id' => $demande->id ?? null,
                'email'      => $email,
                'error'      => $e->getMessage(),
            ]);

            return false;
        }

        return true;
    }


    private function calculerStatistiquesV2(): array
    {
        $aujourdHui = Carbon::today();
        $total = DemandeRh::count();

        $aTraiter = DemandeRh::query()->where('statut', StatutDemandeRh::ATraiter->value)->count();
        $enCours = DemandeRh::query()->whereIn('statut', [
            StatutDemandeRh::EnCours->value,
            StatutDemandeRh::InfosDemandees->value,
        ])->count();

        $terminees = DemandeRh::query()->whereIn('statut', [
            StatutDemandeRh::Validee->value,
            StatutDemandeRh::Cloturee->value,
            StatutDemandeRh::Rejetee->value,
        ])
            ->count();

        $nonTraiteesHorsDelai = 0;
        $statutsTermines = [
            StatutDemandeRh::Validee->value,
            StatutDemandeRh::Cloturee->value,
            StatutDemandeRh::Rejetee->value,
        ];


        $demandesNonTerminees = DemandeRh::query()->with('typeDemande')
            ->whereNotIn('statut', $statutsTermines)->get();

        foreach ($demandesNonTerminees as $demande) {

            $dateReference = $demande->date_demande ?
                Carbon::parse($demande->date_demande)
                : Carbon::parse($demande->created_at);

            $delai = (int) (
                $demande->typeDemande->delai_traitement ?? 0
            );


            $deadline = $dateReference->copy()->addDays($delai);

            if ($aujourdHui->gt($deadline)) {
                $nonTraiteesHorsDelai++;
            }
        }

        return [
            'total' => $total,
            'soumises' => $total - $aTraiter - $enCours - $terminees,
            'a_traiter' => $aTraiter,
            'en_cours' => $enCours,
            'terminees' => $terminees,
            'non_traitees_hors_delai' => $nonTraiteesHorsDelai,
        ];
    }

    public function liste_demandes_RhV2(Request $request)
    {
        $query = DemandeRh::query()
            ->with([
                'agent',
                'typeDemande',
            ]);

        /*
        * ================================
        * FILTRES
        * ================================
        */

        $this->appliquerRecherche($query, $request);
        $this->appliquerFiltreAgent($query, $request);
        $this->appliquerFiltreType($query, $request);
        $this->appliquerFiltreStatut($query, $request);
        $this->appliquerFiltreStatutGroupe($query, $request);
        $this->appliquerFiltrePeriode($query, $request);

        /*
        * ================================
        * PAGINATION
        * ================================
        */
        $demandes = $query->latest('created_at')->paginate(10)->withQueryString();

        /*
        * ================================
        * CALCUL SLA / DEADLINE
        * ================================
        */
        $this->calculerSlaDemandes($demandes);

        /*
        * ================================
        * TYPES
        * ================================
        */
        $types = TypeDemandeRh::query()
            ->actifs()
            ->orderBy('libelle')
            ->get();

        /*
        * ================================
        * AGENTS
        * ================================
        */
        $agents = Agent::query()
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        /*
     * ================================
     * KPI
     * ================================
     */
        $statistiques = $this->calculerStatistiquesV2();

        /*

     * ================================
     * STATISTIQUES POUR GRAPHIQUES
     * ================================
     */
        $statistiquesStatuts = $this->statistiquesParStatut();

        $statistiquesTypes = $this->statistiquesParType();

        dd($demandes);

        //liste des demandes RH , admin
        return view(
            'demandesRh.liste-2',
            compact(
                'demandes',
                'types',
                'agents',
                'statistiques',
                'statistiquesStatuts',
                'statistiquesTypes'
            )
        );
    }



    private function calculerSlaDemandes($demandes): void
    {
        $aujourdHui = Carbon::today();

        foreach ($demandes as $demande) {

            /*
         * Date de référence
         */
            $dateReference = $demande->date_demande
                ? Carbon::parse($demande->date_demande)
                : Carbon::parse($demande->created_at);

            /*
         * SLA
         */
            $delaiTraitement = (int) (
                $demande->typeDemande->delai_traitement ?? 0
            );

            /*
         * Deadline
         */
            $deadline = $dateReference
                ->copy()
                ->addDays($delaiTraitement);

            /*
         * Nombre de jours restants
         */
            $joursRestants = $aujourdHui->diffInDays(
                $deadline,
                false
            );

            /*
         * Statut SLA
         */
            if ($aujourdHui->gt($deadline)) {

                $slaStatut = 'en_retard';
            } elseif ($aujourdHui->eq($deadline)) {

                $slaStatut = 'aujourd_hui';
            } else {

                $slaStatut = 'dans_les_delais';
            }

            /*
         * Ajout des données temporaires
         */
            $demande->date_reference_sla = $dateReference;
            $demande->sla = $delaiTraitement;
            $demande->deadline = $deadline;
            $demande->jours_restants = $joursRestants;
            $demande->sla_statut = $slaStatut;
        }
    }

    private function statistiquesParStatut(): array
    {
        return [
            'soumise' => DemandeRh::where(
                'statut',
                StatutDemandeRh::Soumise->value
            )->count(),

            'a_traiter' => DemandeRh::where(
                'statut',
                StatutDemandeRh::ATraiter->value
            )->count(),

            'en_cours' => DemandeRh::where(
                'statut',
                StatutDemandeRh::EnCours->value
            )->count(),

            'infos_demandees' => DemandeRh::where(
                'statut',
                StatutDemandeRh::InfosDemandees->value
            )->count(),

            'validee' => DemandeRh::where(
                'statut',
                StatutDemandeRh::Validee->value
            )->count(),

            'rejetee' => DemandeRh::where(
                'statut',
                StatutDemandeRh::Rejetee->value
            )->count(),

            'cloturee' => DemandeRh::where(
                'statut',
                StatutDemandeRh::Cloturee->value
            )->count(),
        ];
    }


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

    public function dataTableDemandesRh111(Request $request)
    {

        // return 'hello';
        dd($request->all());
    }

    public function dataTableDemandesRh(Request $request)
    {


        $query = DemandeRh::query()
            ->with([
                'agent',
                'typeDemande',
            ]);

        $this->appliquerRecherche($query, $request);
        $this->appliquerFiltreAgent($query, $request);
        $this->appliquerFiltreType($query, $request);
        $this->appliquerFiltreStatut($query, $request);
        $this->appliquerFiltreStatutGroupe($query, $request);
        $this->appliquerFiltrePeriode($query, $request);

        return DataTables::eloquent($query)
            ->addColumn('reference', function ($demande) {
                return $demande->reference;
            })
            ->addColumn('agent', function ($demande) {
                if (!$demande->agent) {
                    return '-';
                }

                return trim(
                    $demande->agent->nom . ' ' .
                        ($demande->agent->prenom ?? '')
                );
            })
            ->addColumn('type', function ($demande) {
                return $demande->typeDemande?->libelle ?? '-';
            })
            ->addColumn('objet', function ($demande) {
                return \Illuminate\Support\Str::limit(
                    $demande->objet,
                    45
                );
            })
            ->addColumn('date_demande', function ($demande) {
                $date = $demande->date_demande
                    ?? $demande->created_at;

                return $date
                    ? Carbon::parse($date)->format('d/m/Y H:i')
                    : '-';
            })
            ->addColumn('statut', function ($demande) {

                $statut = $demande->statut instanceof StatutDemandeRh
                    ? $demande->statut->value
                    : (string) $demande->statut;

                return match ($statut) {

                    'soumise' => '<span class="badge-custom badge-soumise">Soumise</span>',

                    'a_traiter' => '<span class="badge-custom badge-soumise">À traiter</span>',

                    'en_cours' => '<span class="badge-custom badge-cours">En cours</span>',

                    'infos_demandees' => '<span class="badge-custom badge-cours">Infos demandées</span>',

                    'validee' => '<span class="badge-custom badge-terminee">Validée</span>',

                    'cloturee' => '<span class="badge-custom badge-terminee">Clôturée</span>',

                    'rejetee' => '<span class="badge-custom badge-rejetee">Rejetée</span>',

                    default => '<span class="badge-custom bg-light text-dark">'
                        . ucfirst(str_replace('_', ' ', $statut))
                        . '</span>',
                };
            })
            ->addColumn('action', function ($demande) {

                return '<a href="' .
                    route(
                        'admin.demandes-rh.show',
                        $demande->uuid
                    ) .
                    '" class="btn-action" title="Voir la demande">
                    <i class="bi bi-eye"></i>
                </a>';
            })
            ->rawColumns([
                'statut',
                'action',
            ])
            ->make(true);
    }
}
