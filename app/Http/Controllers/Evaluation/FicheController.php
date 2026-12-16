<?php

namespace App\Http\Controllers\Evaluation;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Evaluation\Campagne;
use App\Models\Evaluation\Fiche;
use App\Models\Evaluation\Objectif;
use App\Services\Evaluation\FicheAcces;
use App\Services\Evaluation\EvaluationService;
use App\Services\Evaluation\FicheService;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Fixation des objectifs côté collaborateur et N+1 (lot 2). */
class FicheController extends Controller
{
    public function __construct(private FicheService $service, private FicheAcces $acces, private EvaluationService $evaluations)
    {
    }

    /** Ma fiche de la campagne ouverte (ou la plus récente). */
    public function mesObjectifs(Request $request): View|RedirectResponse
    {
        $agent = $request->user()->agent;
        $fiche = $agent ? Fiche::where('agent_id', $agent->id)
            ->whereHas('campagne', fn ($q) => $q->where('statut', '!=', Campagne::PREPARATION))
            ->orderByDesc('campagne_id')->first() : null;

        if ($fiche) {
            return redirect()->route('evaluations.fiches.show', $fiche);
        }

        return view('evaluations.mes-objectifs', [
            'campagne' => Campagne::where('statut', Campagne::OUVERTE)->latest('exercice')->first(),
        ]);
    }

    /** Fiches dont je suis l'évaluateur, campagne ouverte. */
    public function equipe(Request $request): View
    {
        $agent = $request->user()->agent;
        $campagne = Campagne::where('statut', Campagne::OUVERTE)->latest('exercice')->first();

        $fiches = $agent && $campagne
            ? $campagne->fiches()->where('evaluateur_id', $agent->id)->withCount('objectifs')->orderBy('nom_complet')->get()
            : collect();

        return view('evaluations.equipe', compact('campagne', 'fiches'));
    }

    public function show(Request $request, Fiche $fiche): View
    {
        $user = $request->user();
        abort_unless($this->acces->peutVoir($user, $fiche), 403);

        $fiche->load(['campagne', 'objectifs.evaluation', 'evaluateur', 'agent', 'historique.user', 'valideePar', 'evalN1Par']);

        // Le journal ne doit pas révéler ce que l'utilisateur n'a pas le droit de lire.
        $masques = array_merge(
            $this->acces->voitAutoevaluation($user, $fiche) ? [] : ['note_auto', 'commentaire_auto'],
            $this->acces->voitEvaluationN1($user, $fiche) ? [] : ['note_n1', 'commentaire_n1', 'piece_jointe', 'plan_developpement'],
        );
        $fiche->setRelation('historique', $fiche->historique->reject(fn ($h) => in_array($h->champ, $masques, true))->values());

        return view('evaluations.fiches.show', [
            'fiche'      => $fiche,
            'controle'   => $this->service->controle($fiche),
            'objectifs'  => $fiche->objectifs->groupBy('sous_dimension_code'),
            'axes'       => $fiche->axes(),
            'droits'     => [
                'modifier'     => $this->acces->peutModifierObjectifs($user, $fiche),
                'soumettre'    => $this->acces->peutSoumettre($user, $fiche),
                'valider'      => $this->acces->peutValider($user, $fiche),
                'gerer'        => $this->acces->peutGerer($user, $fiche),
                'collaborateur'=> $this->acces->estCollaborateur($user, $fiche),
                'evaluateur'   => $this->acces->estEvaluateur($user, $fiche),
                'rh'           => $this->acces->estRh($user),
                'autoevaluer'  => $this->acces->peutAutoEvaluer($user, $fiche),
                'evaluer'      => $this->acces->peutEvaluerN1($user, $fiche),
                'voirAuto'     => $this->acces->voitAutoevaluation($user, $fiche),
                'voirN1'       => $this->acces->voitEvaluationN1($user, $fiche),
            ],
            'bareme'     => $fiche->bareme(),
            'evaluateurs' => $this->acces->peutGerer($user, $fiche)
                ? Agent::where('statut', 'actif')->where('id', '!=', $fiche->agent_id)->orderBy('nom')->get(['id', 'nom', 'prenom', 'matricule'])
                : collect(),
        ]);
    }

    public function storeObjectif(Request $request, Fiche $fiche): RedirectResponse
    {
        abort_unless($this->acces->peutModifierObjectifs($request->user(), $fiche), 403);
        $objectif = $this->service->enregistrerObjectif($fiche, $this->donnees($request), $request->user());

        return $this->retour($fiche, "Objectif {$objectif->code} ajouté.");
    }

    public function updateObjectif(Request $request, Fiche $fiche, Objectif $objectif): RedirectResponse
    {
        abort_unless((int) $objectif->fiche_id === (int) $fiche->id, 404);
        abort_unless($this->acces->peutModifierObjectifs($request->user(), $fiche), 403);
        $this->service->enregistrerObjectif($fiche, $this->donnees($request), $request->user(), $objectif);

        return $this->retour($fiche, "Objectif {$objectif->code} modifié.");
    }

    public function destroyObjectif(Request $request, Fiche $fiche, Objectif $objectif): RedirectResponse
    {
        abort_unless((int) $objectif->fiche_id === (int) $fiche->id, 404);
        abort_unless($this->acces->peutModifierObjectifs($request->user(), $fiche), 403);
        $this->service->supprimerObjectif($fiche, $objectif, $request->user());

        return $this->retour($fiche, "Objectif {$objectif->code} supprimé.");
    }

    public function soumettre(Request $request, Fiche $fiche): RedirectResponse
    {
        abort_unless($this->acces->peutSoumettre($request->user(), $fiche), 403);
        $this->service->soumettre($fiche, $request->user());

        return $this->retour($fiche, 'Vos objectifs ont été soumis à votre N+1.');
    }

    public function valider(Request $request, Fiche $fiche): RedirectResponse
    {
        abort_unless($this->acces->peutValider($request->user(), $fiche), 403);
        $this->service->valider($fiche, $request->user());

        return $this->retour($fiche, "Les objectifs de {$fiche->nom_complet} sont validés et verrouillés.");
    }

    public function renvoyer(Request $request, Fiche $fiche): RedirectResponse
    {
        abort_unless($this->acces->peutValider($request->user(), $fiche), 403);
        $data = $request->validate(['commentaire' => ['required', 'string', 'min:5', 'max:2000']], [], ['commentaire' => 'commentaire']);
        $this->service->renvoyer($fiche, $request->user(), $data['commentaire']);

        return $this->retour($fiche, "Les objectifs ont été renvoyés à {$fiche->nom_complet}.");
    }

    /** Autoévaluation : enregistrer le brouillon ou soumettre au N+1. */
    public function autoevaluation(Request $request, Fiche $fiche): RedirectResponse
    {
        abort_unless($this->acces->peutAutoEvaluer($request->user(), $fiche), 403);
        $soumettre = $request->input('action') === 'soumettre';
        $this->evaluations->enregistrerAutoevaluation($fiche, (array) $request->input('evaluations', []), $request->user(), $soumettre);

        return $this->retour($fiche, $soumettre ? 'Votre autoévaluation a été soumise à votre N+1.' : 'Autoévaluation enregistrée. Vous pouvez la compléter et la soumettre plus tard.');
    }

    /** Évaluation N+1 : notes, commentaires, plan de développement, reporting DAICIC. */
    public function evaluationN1(Request $request, Fiche $fiche): RedirectResponse
    {
        abort_unless($this->acces->peutEvaluerN1($request->user(), $fiche), 403);
        $request->validate(['plan_developpement' => ['nullable', 'string', 'max:5000']], [], ['plan_developpement' => 'plan de développement']);
        $soumettre = $request->input('action') === 'soumettre';
        $this->evaluations->enregistrerEvaluationN1(
            $fiche,
            (array) $request->input('evaluations', []),
            $request->input('plan_developpement'),
            (array) $request->file('pieces', []),
            $request->user(),
            $soumettre
        );

        return $this->retour($fiche, $soumettre ? "L'évaluation de {$fiche->nom_complet} a été soumise aux RH." : 'Évaluation enregistrée. Vous pouvez la compléter et la soumettre plus tard.');
    }

    public function piece(Request $request, Fiche $fiche, Objectif $objectif): StreamedResponse
    {
        abort_unless((int) $objectif->fiche_id === (int) $fiche->id, 404);
        abort_unless($this->acces->peutTelechargerPiece($request->user(), $fiche), 403);
        $chemin = $objectif->evaluation ? $this->evaluations->cheminPiece($objectif->evaluation) : null;
        abort_unless($chemin, 404);

        return Storage::disk(EvaluationService::DISQUE)->download($chemin, $objectif->evaluation->piece_jointe_nom);
    }

    private function donnees(Request $request): array
    {
        return $request->only(['sous_dimension_code', 'axe_strategique_code', 'libelle', 'indicateur', 'cible', 'echeance']);
    }

    private function retour(Fiche $fiche, string $message): RedirectResponse
    {
        return redirect()->route('evaluations.fiches.show', $fiche)->with('success', $message);
    }
}
