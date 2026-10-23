<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAutoDeclarationRequest;
use App\Http\Requests\StoreConflitInteretRequest;
use App\Http\Requests\StoreDenonciationRequest;
use App\Mail\DeclarationConflitSoumise;
use App\Models\Agent;
use App\Models\Consentement;
use App\Models\Declaration;
use App\Models\DeclarationConflit;
use App\Models\DeclarationHistorique;
use App\Models\DeclarationHonneur;
use App\Services\DeclarationReferenceGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ConflitInteretController20102026 extends Controller
{

    public function __construct(
        protected DeclarationReferenceGenerator $referenceGenerator
    ) {}

    // ============================================================
    // HELPERS
    // ============================================================

    private function agentConnecte(): Agent
    {
        $agent = Auth::user()?->agent;

        if (!$agent) {
            abort(403, "Aucun agent associé à ce compte.");
        }

        return $agent;
    }

    /**
     * Vérifie que la déclaration appartient bien à l'agent connecté.
     */
    private function verifierProprietaire(Declaration $declaration, Agent $agent): void
    {
        if ((int) $declaration->id_collaborateur !== (int) $agent->id) {
            abort(403, "Vous n'êtes pas autorisé à accéder à cette déclaration.");
        }
    }

    // ============================================================
    // INDEX — liste toutes les déclarations de l'agent
    // ============================================================

    public function index2(): View
    {
        $agent = $this->agentConnecte();

        $declarations = Declaration::query()
            ->with(['conflit', 'declarationHonneur'])
            ->where('id_collaborateur', $agent->id)
            ->orderByDesc('date_soumission')
            ->paginate(15);

        return view('conformites.conflits-interets.index', compact('agent', 'declarations'));
    }

    public function index(): View
    {
        $agent = $this->agentConnecte();

        $declarations = Declaration::query()
            ->with(['conflit', 'declarationHonneur'])
            ->where('id_collaborateur', $agent->id)
            ->orderByDesc('date_soumission')
            ->paginate(15);

        // KPIs globaux
        $base = Declaration::query()->where('id_collaborateur', $agent->id);

        $kpis = [
            'total'     => (clone $base)->count(),
            'attente'   => (clone $base)->whereIn('statut', ['SOUMISE', 'MODIFIEE'])->count(),
            'validees'  => (clone $base)->where('statut', 'VALIDEE')->count(),
            'rejetees'  => (clone $base)->where('statut', 'REJETEE')->count(),
        ];

        // return view('conformites.conflits-interets.index', compact('agent', 'declarations', 'kpis'));
        return view('conformites.conflits-interets.index', compact('agent', 'declarations', 'kpis'));
    }



    public function accueilForm(): View
    {
        $agent = $this->agentConnecte();

        $declarations = Declaration::query()
            ->with(['conflit', 'declarationHonneur'])
            ->where('id_collaborateur', $agent->id)
            ->orderByDesc('date_soumission')
            ->paginate(15);

        // KPIs globaux
        $base = Declaration::query()->where('id_collaborateur', $agent->id);

        $kpis = [
            'total'     => (clone $base)->count(),
            'attente'   => (clone $base)->whereIn('statut', ['SOUMISE', 'MODIFIEE'])->count(),
            'validees'  => (clone $base)->where('statut', 'VALIDEE')->count(),
            'rejetees'  => (clone $base)->where('statut', 'REJETEE')->count(),
        ];

        // return view('conformites.conflits-interets.index', compact('agent', 'declarations', 'kpis'));
        return view('conformites.conflits-interets.index2', compact('agent', 'declarations', 'kpis'));
    }


    // ============================================================
    // CREATE — formulaire nouvelle déclaration
    // ============================================================

    public function create(): View
    {
        $agent = $this->agentConnecte();

        return view('conformites.conflits-interets.formulaire', compact('agent'));
    }

    // ============================================================
    // STORE — enregistrement nouvelle déclaration
    // ============================================================

    public function store(Request $request): RedirectResponse
    {
        // dd($request->all());

        $agent     = $this->agentConnecte();
        $validated = $request->all();

        $declaration = DB::transaction(function () use ($validated, $agent, $request) {

            $declaration = Declaration::create([
                'id_campagne'      => null,   // plus de campagne obligatoire
                'id_collaborateur' => $agent->id,
                'matricule'        => $agent->matricule,
                'nom_prenoms'      => trim($agent->nom . ' ' . $agent->prenom),
                'direction'        => $agent->affectationActuelle?->direction?->libelle,
                'departement'      => $agent->affectationActuelle?->departement?->libelle,
                'fonction'         => $agent->affectationActuelle?->poste?->libelle,
                'email_pro'        => $agent->contacts?->email_pro,
                'nom_n1'           => $this->nomN1($agent),
                'reponse_q1'       => $validated['reponse_q1'],
                'statut'           => 'SOUMISE',
                'date_soumission'  => now(),
                'ip_soumission'    => $request->ip(),
                'user_agent'       => substr((string) $request->userAgent(), 0, 255),
            ]);

            $this->persisterBlocs($declaration, $validated);
            $this->persisterConsentement($declaration);

            DeclarationHistorique::create([
                'id_declaration' => $declaration->id,
                'user_id'        => auth()->id(),
                'action'         => 'SOUMISSION',
                'nouveau_statut' => 'SOUMISE',
                'commentaire'    => 'Déclaration soumise par le collaborateur.',
            ]);


            return $declaration;
        });

        try {
            $this->envoyerNotification($declaration);
        } catch (\Throwable $e) {
            Log::warning('Échec notification déclaration conflit', [
                'declaration_id' => $declaration->id,
                'erreur'         => $e->getMessage(),
            ]);
        }

        // $destinataires = [
        //     'rh'          => config('mail.rh_email'),
        //     'conformite'  => config('mail.conformite_email'),
        //     'admin'       => config('mail.admin_email'),
        // ];

        $email = $agent->contacts->email_pro;

        if (!empty($email)) {
            try {
                Mail::to($email)->send(
                    new DeclarationConflitSoumise(
                        $declaration,

                    )
                );
            } catch (\Throwable $e) {
                Log::error(
                    'Erreur lors de l’envoi de l’e-mail de déclaration de conflit.',
                    [
                        'declaration_id' => $declaration->id,
                        'email' => $email,

                        'message' => $e->getMessage(),
                    ]
                );
            }
        }

        return redirect()
            ->route('conflits.show', $declaration)
            ->with('success', 'Votre déclaration a été soumise avec succès.');
    }

    // ============================================================
    // SHOW — détail d'une déclaration
    // ============================================================

    public function show(Declaration $declaration): View
    {
        $agent = $this->agentConnecte();
        $this->verifierProprietaire($declaration, $agent);

        $declaration->load([
            'collaborateur',
            'conflit.relationAgent',
            'conflit.cadeauAgent',
            'declarationHonneur',
            'consentement',
            'campagne',
        ]);

        return view('conformites.conflits-interets.show', compact('declaration'));
    }

    // ============================================================
    // EDIT — formulaire de modification
    // ============================================================

    public function editOLD(Declaration $declaration): View
    {
        $agent = $this->agentConnecte();
        $this->verifierProprietaire($declaration, $agent);

        $declaration->load(['conflit', 'declarationHonneur', 'consentement']);

        // return view('conformites.conflits-interets.formulaire', compact('agent', 'declaration'));
        return view('conformites.conflits-interets.edit', compact('agent', 'declaration'));
    }

    public function edit(Declaration $declaration)
    {
        $this->authorizeAccess($declaration);

        if (! in_array($declaration->statut, ['SOUMISE', 'MODIFIEE'])) {
            return redirect()
                ->route('conflits.show', $declaration)
                ->with('error', 'Cette déclaration ne peut plus être modifiée.');
        }

        // Refuser l'édition d'une dénonciation
        if (($declaration->type ?? 'AUTO') === 'DENONCIATION') {
            return redirect()
                ->route('conflits.show', $declaration)
                ->with('error', "Une dénonciation ne peut pas être modifiée.");
        }

        $agent  = auth()->user()->agent;
        $agents = Agent::where('statut', 'actif')
            ->where('id', '!=', $agent?->id)
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $declaration->load(['conflit', 'declarationHonneur']);

        return view('conformites.conflits-interets.edit', compact('declaration', 'agent', 'agents'));
    }

    // ============================================================
    // UPDATE — enregistrement modification
    // ============================================================

    public function update(Request $request, Declaration $declaration): RedirectResponse
    {
        $agent = $this->agentConnecte();
        $this->verifierProprietaire($declaration, $agent);

        $validated = $request->all();

        DB::transaction(function () use ($declaration, $validated, $request) {

            $ancienStatut = $declaration->statut;

            $declaration->update([
                'reponse_q1'          => $validated['reponse_q1'],
                'statut'              => 'MODIFIEE',
                'date_derniere_modif' => now(),
                'ip_soumission'       => $request->ip(),
                'user_agent'          => substr((string) $request->userAgent(), 0, 255),
            ]);

            // Purge des blocs précédents
            $declaration->conflit?->delete();
            $declaration->declarationHonneur?->delete();

            $this->persisterBlocs($declaration, $validated);
            $this->persisterConsentement($declaration);

            DeclarationHistorique::create([
                'id_declaration' => $declaration->id,
                'user_id'        => auth()->id(),
                'action'         => 'MODIFICATION',
                'ancien_statut'  => $ancienStatut,
                'nouveau_statut' => 'MODIFIEE',
                'commentaire'    => 'Déclaration modifiée par le collaborateur.',
            ]);
        });

        return redirect()
            ->route('conflits.show', $declaration)
            ->with('success', 'Votre déclaration a été mise à jour avec succès.');
    }

    // ============================================================
    // PERSISTANCE DES BLOCS
    // ============================================================

    private function persisterBlocs(Declaration $declaration, array $data): void
    {
        if ($data['reponse_q1'] === 'NON') {
            DeclarationHonneur::create([
                'id_declaration'         => $declaration->id,
                'certification_honneur'  => true,
                'engagement_signalement' => true,
                'date_certification'     => now(),
            ]);

            return;
        }

        DeclarationConflit::create([
            'id_declaration'                => $declaration->id,
            'nature_conflit'                => $data['nature_conflit'],   // JSON array
            'description_detaillee'         => $data['description_detaillee'],
            'personne_societe_concernee'    => $data['personne_societe_concernee'] ?? null,
            'client_fournisseur_partenaire' => $data['client_fournisseur_partenaire'] ?? null,
            'relation_type'                 => $data['relation_type'] ?? null,
            'relation_agent_id'             => $data['relation_agent_id'] ?? null,
            'relation_nom_externe'          => $data['relation_nom_externe'] ?? null,
            'cadeau_type'                   => $data['cadeau_type'] ?? null,
            'cadeau_agent_id'               => $data['cadeau_agent_id'] ?? null,
            'cadeau_nom_externe'            => $data['cadeau_nom_externe'] ?? null,
            'date_debut_situation'          => $data['date_debut_situation'] ?? null,
            'influence_decisions'           => $data['influence_decisions'],
            'mesures_prises'                => $data['mesures_prises'] ?? null,
        ]);
    }

    private function persisterConsentement(Declaration $declaration): void
    {
        Consentement::updateOrCreate(
            ['id_declaration' => $declaration->id],
            [
                'lecture_notice'          => true,
                'autorisation_traitement' => true,
                'engagement_declarant'    => true,
                'date_consentement'       => now(),
                'version_notice'          => '1.0',
            ]
        );
    }

    private function nomN1(Agent $agent): ?string
    {
        $sup = $agent->affectationActuelle?->superieur;
        return $sup ? trim($sup->nom . ' ' . $sup->prenom) : null;
    }

    // ============================================================
    // ACCUSÉ PDF
    // ============================================================

    /**
     * Génère le PDF (méthode privée réutilisable).
     */
    private function genererAccusePdf(Declaration $declaration): \Barryvdh\DomPDF\PDF
    {
        $declaration->load([
            'collaborateur',
            'conflit.relationAgent',
            'conflit.cadeauAgent',
            'declarationHonneur',
            'consentement',
            'valideePar',
        ]);

        return Pdf::loadView('conformites.conflits-interets.pdf.accuse-reception', [
            'declaration' => $declaration,
        ])->setPaper('A4', 'portrait');
    }

    /**
     * Prévisualisation (inline dans le navigateur).
     */
    public function accusePreview(Declaration $declaration)
    {
        $agent = $this->agentConnecte();
        $this->verifierProprietaire($declaration, $agent);

        $pdf = $this->genererAccusePdf($declaration);

        return $pdf->stream('Accuse_Reception_CI_' . $declaration->matricule . '.pdf');
        // ↑ stream() = inline, download() = force le téléchargement
    }

    /**
     * Téléchargement forcé.
     */
    public function accusePdf(Declaration $declaration)
    {
        $agent = $this->agentConnecte();
        $this->verifierProprietaire($declaration, $agent);

        $pdf = $this->genererAccusePdf($declaration);

        return $pdf->download('Accuse_Reception_CI_' . $declaration->matricule . '.pdf');
    }

    public function accusePdf2(Declaration $declaration)
    {
        $agent = $this->agentConnecte();
        $this->verifierProprietaire($declaration, $agent);

        $declaration->load(['collaborateur', 'conflit.relationAgent', 'conflit.cadeauAgent', 'declarationHonneur', 'consentement', 'campagne']);

        $pdf = Pdf::loadView('conformites.conflits-interets.pdf.accuse-reception', [
            'declaration' => $declaration,
        ])->setPaper('A4', 'portrait');

        $nomFichier = 'Accuse_Reception_CI_' . $declaration->matricule . '.pdf';

        return $pdf->download($nomFichier);
    }

    // ============================================================
    // ACCÈS PAR UUID (lien unique)
    // ============================================================

    public function accesLienUnique(string $uuid): View
    {
        $declaration = Declaration::query()
            ->with(['collaborateur', 'conflit.relationAgent', 'conflit.cadeauAgent', 'declarationHonneur', 'consentement', 'campagne'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('conformites.conflits-interets.show', compact('declaration'));
    }

    // ============================================================
    // NOTIFICATION
    // ============================================================

    private function envoyerNotification(Declaration $declaration): void
    {
        $destinataires = [
            'conformite' => config('conflits.email_conformite', 'perol.kouletio@yakoafricassur.com'),
            'rh'         => config('conflits.email_rh', 'vanessa.boga@yakoafricassur.com'),
        ];

        foreach ($destinataires as $role => $email) {
            if (empty($email)) continue;

            Mail::to($email)->send(new DeclarationConflitSoumise($declaration, $role));
        }
    }



    public function storeAuto(StoreAutoDeclarationRequest $request)
    {
        $agent  = auth()->user()->agent;
        $data   = $request->validated();
        $isOui  = $data['reponse_q1'] === 'OUI';

        dd($request->all());
        try {
            DB::beginTransaction();

            /* -------- 1. Déclaration principale -------- */
            $declaration = Declaration::create([
                'uuid'                  => (string) Str::uuid(),
                'reference'             => $this->referenceGenerator->generate('DECL'),
                'id_campagne'           => null,
                'id_collaborateur'      => $agent?->id,
                'matricule'             => $agent?->matricule ?? '—',
                'nom_prenoms'           => trim(($agent?->nom ?? '') . ' ' . ($agent?->prenom ?? '')),
                'direction'             => $agent?->affectationActuelle?->direction?->libelle,
                'departement'           => $agent?->affectationActuelle?->departement?->libelle,
                'fonction'              => $agent?->affectationActuelle?->poste?->libelle,
                'email_pro'             => $agent?->contacts?->email_pro,
                'nom_n1'                => $agent?->affectationActuelle?->superviseur
                    ? trim($agent->affectationActuelle->superviseur->nom . ' ' .
                        $agent->affectationActuelle->superviseur->prenom)
                    : null,
                'reponse_q1'            => $data['reponse_q1'],
                'statut'                => 'SOUMISE',
                'date_soumission'       => now(),
                'ip_soumission'         => $request->ip(),
                'user_agent'            => Str::limit($request->userAgent() ?? '', 500),
            ]);

            /* -------- 2. Détail du conflit (si OUI) -------- */
            if ($isOui) {
                DeclarationConflit::create([
                    'id_declaration'                => $declaration->id,
                    'nature_conflit'                => $data['nature_conflit'],
                    'description_detaillee'         => $data['description_detaillee'],
                    'personne_societe_concernee'    => $data['personne_societe_concernee'] ?? null,
                    'client_fournisseur_partenaire' => $data['client_fournisseur_partenaire'] ?? null,
                    'date_debut_situation'          => $data['date_debut_situation'] ?? null,
                    'influence_decisions'           => $data['influence_decisions'],
                    'mesures_prises'                => $data['mesures_prises'] ?? null,
                    'relation_type'                 => $data['relation_type'] ?? null,
                    'relation_agent_id'             => $data['relation_agent_id'] ?? null,
                    'relation_nom_externe'          => $data['relation_nom_externe'] ?? null,
                    'cadeau_type'                   => $data['cadeau_type'] ?? null,
                    'cadeau_agent_id'               => $data['cadeau_agent_id'] ?? null,
                    'cadeau_nom_externe'            => $data['cadeau_nom_externe'] ?? null,
                ]);
            }

            /* -------- 3. Déclaration sur l'honneur (si NON) -------- */
            if (! $isOui) {
                DeclarationHonneur::create([
                    'id_declaration'          => $declaration->id,
                    'certification_honneur'   => true,
                    'engagement_signalement'  => true,
                    'date_certification'      => now(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('conflits.show', $declaration)
                ->with('success', "Votre déclaration a été enregistrée. Référence : {$declaration->reference}");
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()
                ->withInput()
                ->with('error', "Une erreur est survenue lors de l'enregistrement : {$e->getMessage()}");
        }
    }


    public function storeDenonciation(StoreDenonciationRequest $request)
    {
        $data  = $request->validated();

        $agent = $this->agentConnecte();
        // $this->verifierProprietaire($declaration, $agent);

        $declarations = Declaration::query()
            ->with(['conflit', 'declarationHonneur'])
            ->where('id_collaborateur', $agent->id)
            ->get();




        // array:13 [▼ // app\Http\Controllers\ConflitInteretController.php:523
        //   "_token" => "HVed4KmjPnhtR7MTK9NxogTHzJ8xXyfppw9nnrZc"
        //   "souhaite_anonyme" => "1"
        //   "agent_denonce_id" => "51"
        //   "nature_conflit" => array:1 [▼
        //     0 => "CADEAUX_AVANTAGES"
        //   ]
        //   "faits_constates" => "ggggggggggggggg hhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhh"
        //   "date_faits" => null
        //   "lieu_faits" => null
        //   "niveau_urgence" => "FAIBLE"
        //   "impact_estime" => null
        //   "lecture_notice" => "1"
        //   "autorisation_traitement" => "1"
        //   "protection_denonciateur" => "1"
        //   "engagement_declarant" => "1"
        // ]
        // agent_externe

        try {
            DB::beginTransaction();

            $referenceDeclaration = $this->referenceGenerator->generate('DEN');
            /* -------- 1. Déclaration principale (type DEN) -------- */
            $declaration = Declaration::create([
                'uuid'              => (string) Str::uuid(),
                'reference'         => $referenceDeclaration,
                'id_campagne'       => null,
                'id_collaborateur'  => $agent?->id,
                'matricule'         => $agent?->matricule ?? '—',
                'nom_prenoms'       => trim(($agent?->nom ?? '') . ' ' . ($agent?->prenom ?? '')),
                'direction'         => $agent?->affectationActuelle?->direction?->libelle,
                'departement'       => $agent?->affectationActuelle?->departement?->libelle,
                'fonction'          => $agent?->affectationActuelle?->poste?->libelle,
                'email_pro'         => $agent?->contacts?->email_pro,
                'nom_n1'            => $agent?->affectationActuelle?->superviseur
                    ? trim($agent->affectationActuelle->superviseur->nom . ' ' .
                        $agent->affectationActuelle->superviseur->prenom)
                    : null,
                'reponse_q1'        => 'OUI',       // une dénonciation implique un conflit
                'statut'            => 'SOUMISE',
                'date_soumission'   => now(),
                'ip_soumission'     => $request->ip(),
                'user_agent'        => Str::limit($request->userAgent() ?? '', 500),
            ]);

            /* -------- 2. Détail du conflit observé -------- */
            $description = $data['faits_constates'];
            $description = "Denonciation:" . "\n" . $description;
            $personne_societe_concernee = "externe";
            // dd($request->all(), $referenceDeclaration);

            if (isset($data['agent_denonce_nom']) && !empty($data['agent_denonce_nom'])) {
                $cible = "Personne concernée (hors liste) : {$data['agent_denonce_nom']}";
                if (! empty($data['agent_denonce_fonction'])) {
                    $cible .= " ({$data['agent_denonce_fonction']})";
                }


                // dd($request->all(), $referenceDeclaration,  $cible);
            } else {
                if (isset($data['agent_denonce_id']) && !empty($data['agent_denonce_id'])) {

                    $agent_denoncer = Agent::query()
                        ->where('id', trim($data['agent_denonce_id']))
                        ->first();
                    $cible = "Personne concernée (Interne) : " . $agent_denoncer->nom . " " . $agent_denoncer->prenom . "(" . $agent_denoncer->matricule . ")";
                    $personne_societe_concernee = "interne";
                    // dd($request->all(), $referenceDeclaration, $agent_denoncer, $cible);
                } else {
                    $cible = "";
                }
            }

            $description = $cible . "\n\n" . $description;

            // // Ajout des infos spécifiques dénonciation dans la description (ou ailleurs)

            if (isset($data['date_faits']) && ! empty($data['date_faits'])) {
                $description = "Date des faits : {$data['date_faits']}\n" . $description;
            }
            if (isset($data['lieu_faits']) && ! empty($data['lieu_faits'])) {
                $description = "Lieu des faits : {$data['lieu_faits']}\n" . $description;
            }
            if (isset($data['impact_estime']) && ! empty($data['impact_estime'])) {
                $description .= "\n\nImpact estimé : {$data['impact_estime']}";
            }
            if (isset($data['niveau_urgence']) &&  ! empty($data['niveau_urgence'])) {
                $description .= "\nNiveau d'urgence : {$data['niveau_urgence']}";
            }

            if (isset($data['temoins']) && ! empty($data['temoins'])) {
                $description .= "\nTémoins : " . implode(', ', $data['temoins']);
            }
            if (isset($data['deja_signale']) && ! empty($data['deja_signale'])) {
                $description .= "\nDéjà signalé à : " . ($data['signale_a'] ?? '—');
            }

            DeclarationConflit::create([
                'id_declaration'        => $declaration->id,
                'nature_conflit'        => $data['nature_conflit'],
                'description_detaillee' => $description,
                'influence_decisions'   => 'OUI',
                'personne_societe_concernee' => $personne_societe_concernee,
            ]);

            // /* -------- 3. Gestion des fichiers joints -------- */
            if ($request->hasFile('fichiers')) {
                foreach ($request->file('fichiers') as $file) {
                    $original = $file->getClientOriginalName();
                    $safeName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $path     = $file->storeAs(
                        "declarations/{$declaration->id}",
                        $safeName,
                        'local'
                    );

                    // Enregistrement dans une table dédiée si tu en as une,
                    // sinon on peut les stocker en JSON dans un champ
                    // (ici je les stocke en clair dans un dossier et je les log)
                    Log::info("Fichier joint pour déclaration #{$declaration->id}", [
                        'original' => $original,
                        'path'     => $path,
                        'size'     => $file->getSize(),
                    ]);
                }
            }
            // dd($request->all(), $referenceDeclaration, $description, $cible);
            DB::commit();

            return redirect()
                ->route('conflits.show', $declaration)
                ->with('success', "Votre dénonciation a été transmise. Référence : {$declaration->reference}");
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()
                ->withInput()
                ->with('error', "Une erreur est survenue lors de l'envoi : {$e->getMessage()}");
        }
    }

/**
 * Vérifie que l'utilisateur connecté a le droit d'accéder à cette déclaration.
 *
 * Règles :
 *  - Le propriétaire (auteur de la déclaration) peut toujours y accéder.
 *  - Les rôles "admin", "conformite", "compliance", "rh", "audit" peuvent tout voir.
 *  - Le N+1 peut voir les déclarations de ses subordonnés (optionnel, configurable).
 *  - Un agent ne peut jamais voir une dénonciation qui le concerne.
 *
 * @throws \Symfony\Component\HttpKernel\Exception\HttpException
 */
protected function authorizeAccess(Declaration $declaration): void
{
    $user  = auth()->user();
    $agent = $user?->agent;

    abort_unless($user, 403, 'Utilisateur non authentifié.');

    /* ---------------------------------------------------------------
     | 1. Propriétaire de la déclaration → accès autorisé
     --------------------------------------------------------------- */
    $isOwner = $agent && (int) $declaration->id_collaborateur === (int) $agent->id;
    if ($isOwner) {
        return;
    }

    /* ---------------------------------------------------------------
     | 2. Rôles administratifs → accès total autorisé
     --------------------------------------------------------------- */
    $rolesAdmin = ['admin', 'conformite', 'compliance', 'rh', 'audit'];
    if (method_exists($user, 'hasAnyRole') && $user->hasAnyRole($rolesAdmin)) {
        return;
    }

    /* ---------------------------------------------------------------
     | 3. N+1 du déclarant → accès autorisé (optionnel)
     --------------------------------------------------------------- */
    if ($agent && $this->isN1Of($agent, $declaration)) {
        return;
    }

    /* ---------------------------------------------------------------
     | 4. Protection : un agent ne doit jamais voir
     |    une dénonciation qui le concerne directement
     --------------------------------------------------------------- */
    if (($declaration->type ?? 'AUTO') === 'DENONCIATION') {
        $isTargeted = $agent
            && (int) $declaration->agent_denonce_id === (int) $agent->id;

        if ($isTargeted) {
            abort(403, 'Accès non autorisé : vous ne pouvez pas consulter cette déclaration.');
        }
    }

    /* ---------------------------------------------------------------
     | 5. Par défaut → accès refusé
     --------------------------------------------------------------- */
    abort(403, 'Accès non autorisé à cette déclaration.');
}

/**
 * Détermine si $agent est le N+1 (supérieur hiérarchique direct) du déclarant.
 */
protected function isN1Of(Agent $agent, Declaration $declaration): bool
{
    $declarant = Agent::find($declaration->id_collaborateur);

    if (! $declarant) {
        return false;
    }

    $affectation = $declarant->affectations()
        ->where('statut', 'active')
        ->first();

    if (! $affectation?->superviseur_id) {
        return false;
    }

    return (int) $affectation->superviseur_id === (int) $agent->id;
}

}
