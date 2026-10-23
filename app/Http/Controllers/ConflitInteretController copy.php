<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConflitInteretRequest;
use App\Enums\StatutCampagne;
use App\Mail\DeclarationConflitSoumise;
use App\Models\Agent;
use App\Models\Campagne;
use App\Models\Consentement;
use App\Models\Declaration;
use App\Models\DeclarationConflit;
use App\Models\DeclarationHistorique;
use App\Models\DeclarationHonneur;
use App\Models\StatutParticipation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ConflitInteretController2 extends Controller
{
    // ============================================================
    // HELPERS PRIVÉS
    // ============================================================

    /**
     * Récupère l'agent connecté ou abandonne.
     */
    private function agentConnecte(): Agent
    {
        $user  = Auth::user();
        $agent = $user?->agent;

        if (!$agent) {
            abort(403, "Aucun agent associé à ce compte.");
        }

        return $agent;
    }

    /**
     * Récupère la campagne active.
     */
    private function campagneActive(): ?Campagne
    {
        return Campagne::query()
            ->where('statut', 'OUVERTE')
            ->where('date_ouverture', '<=', now())
            ->where('date_cloture', '>=', now())
            ->first();
    }

    /**
     * Vérifie que la campagne est ouverte pour modification.
     */
    private function verifierCampagneOuverte(): void
    {
        $campagne = $this->campagneActive();

        if (!$campagne) {
            abort(403, "Aucune campagne de déclaration active pour le moment.");
        }
    }

    // ============================================================
    // LISTE / REDIRECTION
    // ============================================================

    /**
     * Redirige vers la déclaration existante ou vers la création.
     */
    public function index(): RedirectResponse
    {
        $agent = $this->agentConnecte();
        $campagne = $this->campagneActive();

        // dd($campagne);
        if (!$campagne) {
            return redirect()->route('dashboard')
                ->with('error', 'Aucune campagne de déclaration active.');
        }

        $declaration = Declaration::query()
            // ->where('id_campagne', $campagne->id)
            ->where('id_collaborateur', $agent->id)
            ->first();

        // dd($declaration);
        if ($declaration) {
            return redirect()->route('conflits.show');
        }

        return redirect()->route('conflits.create');
    }

    // ============================================================
    // FORMULAIRE DE CRÉATION
    // ============================================================

    /**
     * Affiche le formulaire de déclaration.
     */
    public function create(): View|RedirectResponse
    {
        $agent    = $this->agentConnecte();
        $campagne = $this->campagneActive();

        // if (!$campagne) {
        //     return redirect()->route('dashboard')
        //         ->with('error', 'Aucune campagne de déclaration active.');
        // }

        // // Vérifier si une déclaration existe déjà
        // $existante = Declaration::query()
        //     ->where('id_campagne', $campagne->id)
        //     ->where('id_collaborateur', $agent->id)
        //     ->first();

        // if ($existante) {
        //     return redirect()->route('conflits.show')
        //         ->with('status', 'Vous avez déjà soumis une déclaration.');
        // }

        return view('conformites.conflits-interets.formulaire', compact('agent', 'campagne'));
    }

    // ============================================================
    // ENREGISTREMENT
    // ============================================================

    /**
     * Enregistre la déclaration du collaborateur.
     */
    public function store2(Request $request): RedirectResponse
    {


        $agent    = $this->agentConnecte();
        $campagne = $this->campagneActive();




        if (!$campagne) {
            return redirect()->route('dashboard')
                ->with('error', 'Aucune campagne de déclaration active.');
        }

        //
        // Validation
        // $validated = $request->validate([
        //     'reponse_q1'              => ['required', 'in:OUI,NON'],
        //     'certification_honneur'   => ['required_if:reponse_q1,NON', 'accepted'],
        //     'nature_conflit'          => ['required_if:reponse_q1,OUI', 'array', 'min:1'],
        //     'nature_conflit.*'        => ['in:PARTICIPATION_FINANCIERE,LIEN_FAMILIAL,ACTIVITE_EXTERNE,FONCTION_ADMINISTRATEUR,RELATION_PERSONNELLE,CADEAUX_AVANTAGES,AUTRE'],
        //     'description_detaillee'   => ['required_if:reponse_q1,OUI', 'string', 'min:10', 'max:2000'],
        //     'personne_societe_concernee' => ['nullable', 'string', 'max:255'],
        //     'date_debut_situation'    => ['nullable', 'date', 'before_or_equal:today'],
        //     'influence_decisions'     => ['required_if:reponse_q1,OUI', 'in:OUI,NON'],
        //     'mesures_prises'          => ['nullable', 'string', 'max:1000'],
        //     'lecture_notice'          => ['accepted'],
        //     'autorisation_traitement' => ['accepted'],
        //     'engagement_declarant'    => ['accepted'],
        // ], [
        //     'reponse_q1.required'         => 'Veuillez répondre à la question 1.',
        //     'certification_honneur.accepted' => 'Vous devez certifier votre déclaration sur l\'honneur.',
        //     'nature_conflit.required'     => 'Veuillez sélectionner au moins une nature de conflit.',
        //     'description_detaillee.required' => 'La description détaillée est obligatoire.',
        //     'influence_decisions.required' => 'Veuillez préciser si la situation influence vos décisions.',
        //     'lecture_notice.accepted'          => 'Vous devez accepter la notice de confidentialité.',
        //     'autorisation_traitement.accepted' => 'Vous devez autoriser le traitement de vos données.',
        //     'engagement_declarant.accepted'    => 'Vous devez vous engager à fournir des informations exactes.',
        // ]);

        if ($request->reponse_q1 === 'OUI') {
            $validated = $request->validate([
                'reponse_q1'              => ['required', 'in:OUI,NON'],
                'nature_conflit'          => ['required', 'array', 'min:1'],
                'nature_conflit.*'        => ['in:PARTICIPATION_FINANCIERE,LIEN_FAMILIAL,ACTIVITE_EXTERNE,FONCTION_ADMINISTRATEUR,RELATION_PERSONNELLE,CADEAUX_AVANTAGES,AUTRE'],
                'description_detaillee'   => ['required', 'string', 'min:10', 'max:2000'],
                'personne_societe_concernee' => ['nullable', 'string', 'max:255'],
                'date_debut_situation'    => ['nullable', 'date', 'before_or_equal:today'],
                'influence_decisions'     => ['required', 'in:OUI,NON'],
                'mesures_prises'          => ['nullable', 'string', 'max:1000'],
                'lecture_notice'          => ['accepted'],
                'autorisation_traitement' => ['accepted'],
                'engagement_declarant'    => ['accepted'],
            ]);
        } else {
            $validated = $request->validate([
                'reponse_q1'              => ['required', 'in:OUI,NON'],
                'certification_honneur'   => ['required', 'accepted'],
                'lecture_notice'          => ['accepted'],
                'autorisation_traitement' => ['accepted'],
                'engagement_declarant'    => ['accepted'],
            ]);
        }



        // Vérifier qu'une déclaration n'existe pas déjà
        $existante = Declaration::query()
            ->where('id_campagne', $campagne->id)
            ->where('id_collaborateur', $agent->id)
            ->exists();

        if ($existante) {
            return redirect()->route('conflits.show')
                ->with('error', 'Vous avez déjà soumis une déclaration.');
        }

        // Enregistrement en transaction
        $declaration = DB::transaction(function () use ($validated, $agent, $campagne) {

            // 1. Déclaration principale
            $declaration = Declaration::create([
                'id_campagne'      => $campagne->id,
                'id_collaborateur' => $agent->id,
                'matricule'        => $agent->matricule,
                'nom_prenoms'      => trim($agent->nom . ' ' . $agent->prenom),
                'direction'        => $agent->affectationActuelle?->direction?->libelle,
                'departement'      => $agent->affectationActuelle?->departement?->libelle,
                'fonction'         => $agent->affectationActuelle?->poste?->libelle,
                'email_pro'        => $agent->contacts?->email_pro,
                'nom_n1'           => $agent->affectationActuelle?->superieur
                    ? trim($agent->affectationActuelle->superieur->nom . ' ' . $agent->affectationActuelle->superieur->prenom)
                    : null,
                'reponse_q1'       => $validated['reponse_q1'],
                'statut'           => 'SOUMISE',
                'date_soumission'  => now(),
                'ip_soumission'    => request()->ip(),
                'user_agent'       => request()->userAgent(),
            ]);

            // 2. Bloc NON — Déclaration sur l'honneur
            if ($validated['reponse_q1'] === 'NON') {
                DeclarationHonneur::create([
                    'id_declaration'         => $declaration->id,
                    'certification_honneur'  => true,
                    'engagement_signalement' => true,
                    'date_certification'     => now(),
                ]);
            }

            // 3. Bloc OUI — Nature + détails
            if ($validated['reponse_q1'] === 'OUI') {
                DeclarationConflit::create([
                    'id_declaration'             => $declaration->id,
                    'nature_conflit'             => $validated['nature_conflit'],
                    'description_detaillee'      => $validated['description_detaillee'],
                    'personne_societe_concernee' => $validated['personne_societe_concernee'] ?? null,
                    'date_debut_situation'       => $validated['date_debut_situation'] ?? null,
                    'influence_decisions'        => $validated['influence_decisions'],
                    'mesures_prises'             => $validated['mesures_prises'] ?? null,
                ]);
            }

            // 4. Consentement
            Consentement::create([
                'id_declaration'          => $declaration->id,
                'lecture_notice'          => true,
                'autorisation_traitement' => true,
                'engagement_declarant'    => true,
                'date_consentement'       => now(),
                'version_notice'          => '1.0',
            ]);

            // 5. Statut de participation
            StatutParticipation::updateOrCreate(
                [
                    'id_campagne'      => $campagne->id,
                    'id_collaborateur' => $agent->id,
                ],
                [
                    'a_declare'        => true,
                    'date_declaration' => now(),
                    'reponse'          => $validated['reponse_q1'],
                ]
            );
            //6.Historique
            DeclarationHistorique::create([
                'id_declaration' => $declaration->id,
                'user_id'        => $agent->id,
                'action'         => 'SOUMISE',
                'nouveau_statut' => 'SOUMISE',
                'commentaire'    => 'Déclaration soumise par le collaborateur.',
            ]);

            return $declaration;
        });

        // 6. Notification Conformité + copie RH
        try {
            $this->envoyerNotification($declaration);
        } catch (\Throwable $e) {
            Log::warning('Échec notification déclaration conflit', [
                'declaration_id' => $declaration->id,
                'erreur'         => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('conflits.show')
            ->with('success', 'Votre déclaration a été soumise avec succès. Un accusé de réception vous a été envoyé.');
    }

    // ============================================================
    // CONSULTATION
    // ============================================================

    /**
     * Affiche la déclaration du collaborateur.
     */
    public function show(): View|RedirectResponse
    {
        $agent    = $this->agentConnecte();
        $campagne = $this->campagneActive();

        if (!$campagne) {
            return redirect()->route('dashboard')
                ->with('error', 'Aucune campagne active.');
        }

        $declaration = Declaration::query()
            ->with([
                'collaborateur',
                'conflit',
                'declarationHonneur',
                'consentement',
                'campagne',
            ])
            ->where('id_campagne', $campagne->id)
            ->where('id_collaborateur', $agent->id)
            ->firstOrFail();

        $campagneOuverte = $campagne->statut === 'OUVERTE'
            && $campagne->date_cloture >= now();

        return view('conformites.conflits-interets.show', compact('declaration', 'campagneOuverte'));
    }

    // ============================================================
    // MODIFICATION
    // ============================================================

    /**
     * Formulaire de modification.
     */
    public function edit(): View|RedirectResponse
    {

        $agent    = $this->agentConnecte();
        $campagne = $this->campagneActive();

        if (!$campagne) {
            return redirect()->route('dashboard')
                ->with('error', 'Aucune campagne active.');
        }

        if ($campagne->statut !== 'OUVERTE') {
            return redirect()->route('conflits.show')
                ->with('error', 'La campagne est clôturée. Modification impossible.');
        }

        $declaration = Declaration::query()
            ->with(['conflit', 'declarationHonneur', 'consentement'])
            ->where('id_campagne', $campagne->id)
            ->where('id_collaborateur', $agent->id)
            ->firstOrFail();

        return view('conformites.conflits-interets.formulaire', compact('agent', 'campagne', 'declaration'));
    }

    /**
     * Met à jour la déclaration.
     */


    public function update(Request $request, Declaration $declaration): RedirectResponse
    {
        $agent    = $this->agentConnecte();
        $campagne = $this->campagneActive();

        $declaration = Declaration::query()
            ->with(['conflit', 'declarationHonneur', 'consentement'])
            // ->where('id_campagne', $campagne->id)
            ->where('id_collaborateur', $agent->id)
            ->firstOrFail();

        // dd($declaration, $agent, $campagne);
        // ✅ 1. Vérifier que la déclaration appartient bien à l'agent connecté
        if ((int) $declaration->id_collaborateur !== (int) $agent->id) {
            abort(403, "Vous n'êtes pas autorisé à modifier cette déclaration.");
        }

        // ✅ 2. Campagne ouverte obligatoire
        if (!$campagne || $campagne->statut !== 'OUVERTE') {
            return redirect()->route('conflits.show')
                ->with('error', 'La campagne est clôturée. Modification impossible.');
        }

        // ✅ 3. Validation conditionnelle selon OUI/NON
        if ($request->input('reponse_q1') === 'OUI') {

            $validated = $request->validate([
                'reponse_q1'                   => ['required', 'in:OUI,NON'],

                'nature_conflit'               => ['required', 'array', 'min:1'],
                'nature_conflit.*'             => ['in:PARTICIPATION_FINANCIERE,LIEN_FAMILIAL,ACTIVITE_EXTERNE,FONCTION_ADMINISTRATEUR,RELATION_PERSONNELLE,CADEAUX_AVANTAGES,AUTRE'],

                'personne_societe_concernee'   => ['nullable', 'string', 'max:255'],
                'client_fournisseur_partenaire' => ['nullable', 'string', 'max:255'],

                // Relation personnelle
                'relation_type'                => ['nullable', 'in:INTERNE,EXTERNE'],
                'relation_agent_id'            => ['nullable', 'integer', 'exists:agents,id'],
                'relation_nom_externe'         => ['nullable', 'string', 'max:255'],

                // Cadeaux
                'cadeau_type'                  => ['nullable', 'in:INTERNE,EXTERNE'],
                'cadeau_agent_id'              => ['nullable', 'integer', 'exists:agents,id'],
                'cadeau_nom_externe'           => ['nullable', 'string', 'max:255'],

                'description_detaillee'        => ['required', 'string', 'min:10', 'max:2000'],
                'date_debut_situation'         => ['nullable', 'date', 'before_or_equal:today'],
                'influence_decisions'          => ['required', 'in:OUI,NON'],
                'mesures_prises'               => ['nullable', 'string', 'max:1000'],

                'lecture_notice'               => ['accepted'],
                'autorisation_traitement'      => ['accepted'],
                'engagement_declarant'         => ['accepted'],
            ]);
        } else {

            $validated = $request->validate([
                'reponse_q1'              => ['required', 'in:OUI,NON'],
                'certification_honneur'   => ['required', 'accepted'],
                'lecture_notice'          => ['accepted'],
                'autorisation_traitement' => ['accepted'],
                'engagement_declarant'    => ['accepted'],
            ]);
        }


        DB::transaction(function () use ($declaration, $validated, $request, $agent) {

            $ancienStatut = $declaration->statut;





            // ✅ 4. Mise à jour de la déclaration principale
            $declaration->update([
                'reponse_q1'          => $validated['reponse_q1'],
                'statut'              => 'MODIFIEE',
                'date_derniere_modif' => now(),
                'ip_soumission'       => $request->ip(),
                'user_agent'          => substr((string) $request->userAgent(), 0, 255),
            ]);

            // ✅ 5. Purge des anciens blocs
            // $declaration->conflit?->delete();
            // $declaration->declarationHonneur?->delete();
            // $declaration->consentement?->delete();
            // //je veux mise à jour de l'historique
            // $declaration->historique()->create([
            //     'user_id'        => $agent->id,
            //     'action'         => 'MODIFICATION',
            //     'ancien_statut'  => $ancienStatut,
            //     'nouveau_statut' => 'MODIFIEE',
            //     'commentaire'    => 'Déclaration modifiée par le collaborateur.',
            // ]);

            // ✅ 6. Recréation du bloc adapté
            if ($validated['reponse_q1'] === 'NON') {

                DeclarationHonneur::create([
                    'id_declaration'         => $declaration->id,
                    'certification_honneur'  => true,
                    'engagement_signalement' => true,
                    'date_certification'     => now(),
                ]);
            } else {


                $natures = $validated['nature_conflit'];

                foreach ($natures as $nature) {
                    if (!in_array($nature, ['PARTICIPATION_FINANCIERE', 'LIEN_FAMILIAL', 'ACTIVITE_EXTERNE', 'FONCTION_ADMINISTRATEUR', 'RELATION_PERSONNELLE', 'CADEAUX_AVANTAGES', 'AUTRE'], true)) {
                        abort(400, "Nature de conflit invalide : $nature");
                    }

                    $conflits = DeclarationConflit::where('id_declaration', $declaration->id)
                        ->where('nature_conflit', $nature)
                        ->get();
                    if ($conflits->isEmpty()) {
                        //creer le conflit
                        $action = "creer le conflit";
                    } else {
                        //mettre à jour le conflit
                        $action = "mettre à jour le conflit";
                    }

                    $personne = $this->resoudrePersonneConcerneeByNature($nature, $validated);
                    dd($declaration, $agent, $validated, $request->all(), $action, $nature, $personne);
                }


                // ---- Résolution "personne / société concernée" ----
                $personneSociete = $validated['personne_societe_concernee'] ?? null;

                // Si LIEN_FAMILIAL → reprendre client_fournisseur_partenaire
                if (in_array('LIEN_FAMILIAL', $natures, true) && !empty($validated['client_fournisseur_partenaire'])) {
                    $personneSociete = $validated['client_fournisseur_partenaire'];
                }

                // Si RELATION_PERSONNELLE → résoudre agent interne ou nom externe
                if (in_array('RELATION_PERSONNELLE', $natures, true)) {
                    if (($validated['relation_type'] ?? null) === 'INTERNE' && !empty($validated['relation_agent_id'])) {
                        $a = Agent::find($validated['relation_agent_id']);
                        if ($a) {
                            $personneSociete = trim($a->nom . ' ' . $a->prenom)
                                . ($a->matricule ? ' (' . $a->matricule . ')' : '');
                        }
                    } elseif (($validated['relation_type'] ?? null) === 'EXTERNE' && !empty($validated['relation_nom_externe'])) {
                        $personneSociete = $validated['relation_nom_externe'];
                    }
                }

                // Si CADEAUX_AVANTAGES → résoudre agent interne ou nom externe
                if (in_array('CADEAUX_AVANTAGES', $natures, true)) {
                    if (($validated['cadeau_type'] ?? null) === 'INTERNE' && !empty($validated['cadeau_agent_id'])) {
                        $a = Agent::find($validated['cadeau_agent_id']);
                        if ($a) {
                            $personneSociete = trim($a->nom . ' ' . $a->prenom)
                                . ($a->matricule ? ' (' . $a->matricule . ')' : '');
                        }
                    } elseif (($validated['cadeau_type'] ?? null) === 'EXTERNE' && !empty($validated['cadeau_nom_externe'])) {
                        $personneSociete = $validated['cadeau_nom_externe'];
                    }
                }

                DeclarationConflit::create([
                    'id_declaration'             => $declaration->id,
                    'nature_conflit'             => $natures,
                    'description_detaillee'      => $validated['description_detaillee'],
                    'personne_societe_concernee' => $personneSociete,
                    'date_debut_situation'       => $validated['date_debut_situation'] ?? null,
                    'influence_decisions'        => $validated['influence_decisions'],
                    'mesures_prises'             => $validated['mesures_prises'] ?? null,

                    // Champs spécifiques (si présents dans la table declaration_conflits)
                    'relation_type'              => $validated['relation_type'] ?? null,
                    'relation_agent_id'          => $validated['relation_agent_id'] ?? null,
                    'relation_nom_externe'       => $validated['relation_nom_externe'] ?? null,
                    'cadeau_type'                => $validated['cadeau_type'] ?? null,
                    'cadeau_agent_id'            => $validated['cadeau_agent_id'] ?? null,
                    'cadeau_nom_externe'         => $validated['cadeau_nom_externe'] ?? null,
                    'client_fournisseur_partenaire' => $validated['client_fournisseur_partenaire'] ?? null,
                ]);
            }

            // ✅ 7. Consentement : mise à jour complète
            $declaration->consentement()->updateOrCreate(
                ['id_declaration' => $declaration->id],
                [
                    'lecture_notice'          => true,
                    'autorisation_traitement' => true,
                    'engagement_declarant'    => true,
                    'date_consentement'       => now(),
                ]
            );

            // ✅ 8. Historique
            DeclarationHistorique::create([
                'id_declaration' => $declaration->id,
                'user_id'        => auth()->id(),          // le user qui agit
                'action'         => 'MODIFICATION',
                'ancien_statut'  => $ancienStatut,
                'nouveau_statut' => 'MODIFIEE',
                'commentaire'    => 'Déclaration modifiée par le collaborateur.',
            ]);
        });

        return redirect()
            ->route('conflits.show')
            ->with('success', 'Votre déclaration a été mise à jour avec succès.');
    }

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

        $natures  = $data['nature_conflit'];
        $personne = $this->resoudrePersonneConcernee($natures, $data);

        DeclarationConflit::create([
            'id_declaration'                => $declaration->id,
            'nature_conflit'                => $natures,
            'description_detaillee'         => $data['description_detaillee'],
            'personne_societe_concernee'    => $personne,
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

    /**
     * Détermine "personne / société concernée" à partir des natures cochées.
     */
    private function resoudrePersonneConcerneeByNature($nature, array $data): ?string
    {

        $natures = trim(strtoupper($nature));
        // Cadeaux : agent interne OU nom externe
        if ($natures == 'CADEAUX_AVANTAGES') {
            $r = $this->resoudreAgentOuExterne(
                $data['cadeau_type'] ?? null,
                $data['cadeau_agent_id'] ?? null,
                $data['cadeau_nom_externe'] ?? null
            );
            if ($r) return $r;
        }

        // Relation personnelle : agent interne OU nom externe
        if ($natures == 'RELATION_PERSONNELLE') {
            $r = $this->resoudreAgentOuExterne(
                $data['relation_type'] ?? null,
                $data['relation_agent_id'] ?? null,
                $data['relation_nom_externe'] ?? null
            );
            if ($r) return $r;
        }

        // Lien familial : client / fournisseur / partenaire
        if (
            $natures == 'LIEN_FAMILIAL'
            && !empty($data['client_fournisseur_partenaire'])
        ) {
            return $data['client_fournisseur_partenaire'];
        }

        // Sinon : société concernée (participation, activité, administrateur)
        return $data['personne_societe_concernee'] ?? null;
    }


    private function resoudrePersonneConcernee(array $natures, array $data): ?string
    {
        // Cadeaux : agent interne OU nom externe
        if (in_array('CADEAUX_AVANTAGES', $natures, true)) {
            $r = $this->resoudreAgentOuExterne(
                $data['cadeau_type'] ?? null,
                $data['cadeau_agent_id'] ?? null,
                $data['cadeau_nom_externe'] ?? null
            );
            if ($r) return $r;
        }

        // Relation personnelle : agent interne OU nom externe
        if (in_array('RELATION_PERSONNELLE', $natures, true)) {
            $r = $this->resoudreAgentOuExterne(
                $data['relation_type'] ?? null,
                $data['relation_agent_id'] ?? null,
                $data['relation_nom_externe'] ?? null
            );
            if ($r) return $r;
        }

        // Lien familial : client / fournisseur / partenaire
        if (
            in_array('LIEN_FAMILIAL', $natures, true)
            && !empty($data['client_fournisseur_partenaire'])
        ) {
            return $data['client_fournisseur_partenaire'];
        }

        // Sinon : société concernée (participation, activité, administrateur)
        return $data['personne_societe_concernee'] ?? null;
    }
    private function resoudreAgentOuExterne(?string $type, ?int $agentId, ?string $nomExterne): ?string
    {
        if ($type === 'INTERNE' && $agentId) {
            $a = Agent::find($agentId);
            if ($a) {
                return trim($a->nom . ' ' . $a->prenom)
                    . ($a->matricule ? ' (' . $a->matricule . ')' : '');
            }
        }

        if ($type === 'EXTERNE' && $nomExterne) {
            return $nomExterne;
        }

        return null;
    }

    /**
     * Consentement : création ou mise à jour.
     */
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

    /**
     * Nom N+1 formaté.
     */
    private function nomN1(Agent $agent): ?string
    {
        $sup = $agent->affectationActuelle?->superieur;
        return $sup ? trim($sup->nom . ' ' . $sup->prenom) : null;
    }

    // ============================================================
    // STORE
    // ============================================================

    public function store(StoreConflitInteretRequest $request): RedirectResponse
    {
        $agent    = $this->agentConnecte();
        $campagne = $this->campagneActive();

        if (!$campagne) {
            return redirect()->route('dashboard')
                ->with('error', 'Aucune campagne de déclaration active.');
        }

        // Déjà déclaré ?
        $existante = Declaration::query()
            ->where('id_campagne', $campagne->id)
            ->where('id_collaborateur', $agent->id)
            ->exists();

        if ($existante) {
            return redirect()->route('conflits.show')
                ->with('error', 'Vous avez déjà soumis une déclaration.');
        }

        $validated = $request->validated();

        $declaration = DB::transaction(function () use ($validated, $agent, $campagne) {

            // 1. Déclaration principale
            $declaration = Declaration::create([
                'id_campagne'      => $campagne->id,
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

            // 2. Blocs conditionnels
            $this->persisterBlocs($declaration, $validated);

            // 3. Consentement
            $this->persisterConsentement($declaration);

            // 4. Statut participation
            StatutParticipation::updateOrCreate(
                [
                    'id_campagne'      => $campagne->id,
                    'id_collaborateur' => $agent->id,
                ],
                [
                    'a_declare'        => true,
                    'date_declaration' => now(),
                    'reponse'          => $validated['reponse_q1'],
                ]
            );

            // 5. Historique
            DeclarationHistorique::create([
                'id_declaration' => $declaration->id,
                'user_id'        => auth()->id(),
                'action'         => 'SOUMISSION',
                'nouveau_statut' => 'SOUMISE',
                'commentaire'    => 'Déclaration soumise par le collaborateur.',
            ]);

            return $declaration;
        });

        // 6. Notification Conformité + RH
        try {
            $this->envoyerNotification($declaration);
        } catch (\Throwable $e) {
            Log::warning('Échec notification déclaration conflit', [
                'declaration_id' => $declaration->id,
                'erreur'         => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('conflits.show')
            ->with('success', 'Votre déclaration a été soumise avec succès. Un accusé de réception vous a été envoyé.');
    }

    // ============================================================
    // UPDATE
    // ============================================================

    public function update2(StoreConflitInteretRequest $request, Declaration $declaration): RedirectResponse
    {
        $agent    = $this->agentConnecte();
        $campagne = $this->campagneActive();

        $declaration = Declaration::query()
            ->with(['conflit', 'declarationHonneur', 'consentement'])
            // ->where('id_campagne', $campagne->id)
            ->where('id_collaborateur', $agent->id)
            ->firstOrFail();

        // 1. Droits
        if ((int) $declaration->id_collaborateur !== (int) $agent->id) {
            abort(403, "Vous n'êtes pas autorisé à modifier cette déclaration.");
        }

        // 2. Campagne ouverte
        if (!$campagne || $campagne->statut !== 'OUVERTE') {
            return redirect()->route('conflits.show')
                ->with('error', 'La campagne est clôturée. Modification impossible.');
        }

        $validated = $request->validated();

        DB::transaction(function () use ($declaration, $validated, $request) {

            $ancienStatut = $declaration->statut;

            // 1. Déclaration principale
            $declaration->update([
                'reponse_q1'          => $validated['reponse_q1'],
                'statut'              => 'MODIFIEE',
                'date_derniere_modif' => now(),
                'ip_soumission'       => $request->ip(),
                'user_agent'          => substr((string) $request->userAgent(), 0, 255),
            ]);

            // 2. Purge des anciens blocs
            $declaration->conflit?->delete();
            $declaration->declarationHonneur?->delete();

            // 3. Recréation des blocs
            $this->persisterBlocs($declaration, $validated);

            // 4. Consentement
            $this->persisterConsentement($declaration);

            // 5. Historique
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
            ->route('conflits.show')
            ->with('success', 'Votre déclaration a été mise à jour avec succès.');
    }

    // ============================================================
    // ACCUSÉ DE RÉCEPTION PDF
    // ============================================================

    /**
     * Génère l'accusé de réception PDF.
     */
    public function accusePdf22()
    {
        $agent    = $this->agentConnecte();
        $campagne = $this->campagneActive();

        $declaration = Declaration::query()
            ->with(['collaborateur', 'conflit', 'declarationHonneur', 'consentement', 'campagne'])
            ->where('id_campagne', $campagne->id)
            ->where('id_collaborateur', $agent->id)
            ->firstOrFail();

        $pdf = Pdf::loadView('conformites.conflits-interets.pdf.accuse-reception', [
            'declaration' => $declaration,
        ])->setPaper('A4', 'portrait');

        $nomFichier = 'Accuse_Reception_CI_' . $declaration->matricule . '.pdf';

        return $pdf->download($nomFichier);
    }

    public function accusePdf()
    {
        $agent    = $this->agentConnecte();
        $campagne = $this->campagneActive();

        $declaration = Declaration::query()
            ->with(['collaborateur', 'conflit', 'declarationHonneur', 'consentement', 'campagne'])
            ->where('id_campagne', $campagne->id)
            ->where('id_collaborateur', $agent->id)
            ->firstOrFail();

        // ⭐ Chemin simplifié
        $pdf = Pdf::loadView('conformites.conflits-interets.pdf.accuse-reception', [
            'declaration' => $declaration,
        ])->setPaper('A4', 'portrait');

        $nomFichier = 'Accuse_Reception_CI_' . $declaration->matricule . '.pdf';

        return $pdf->download($nomFichier);
    }

    // ============================================================
    // ACCÈS VIA LIEN SIGNÉ
    // ============================================================

    /**
     * Accès via lien signé (envoyé par e-mail).
     */
    public function accesLienUnique(string $uuid): View
    {
        $declaration = Declaration::query()
            ->with(['collaborateur', 'conflit', 'declarationHonneur', 'consentement', 'campagne'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        $campagneOuverte = $declaration->campagne->statut === 'OUVERTE'
            && $declaration->campagne->date_cloture >= now();

        return view('conformites.conflits-interets.show', compact('declaration', 'campagneOuverte'));
    }

    // ============================================================
    // NOTIFICATION
    // ============================================================






    /**
     * Envoie la notification à la Conformité et copie RH.
     */
    private function envoyerNotification(Declaration $declaration): void
    {
        $destinataires = [
            'conformite' => config('conflits.email_conformite', 'perol.kouletio@yakoafricassur.com'),
            'rh'         => config('conflits.email_rh', 'emmanuel.kone@yakoafricassur.com'),
        ];

        foreach ($destinataires as $role => $email) {
            if (empty($email)) continue;

            Mail::to($email)->send(
                new DeclarationConflitSoumise($declaration, $role)
            );
        }
    }
}
