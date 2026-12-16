<?php

namespace App\Http\Controllers;

use App\Models\Actualites;
use App\Notifications\ActualitePubliee;
use App\Services\NotificationService;
use App\Models\Commentaires;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ActualiteController extends Controller
{
    /**
     * Fil des actualités publiées.
     */
    public function index(): View
    {
        // $actualites = Actualites::query()
        //     ->publiees()
        //     ->with(['auteur', 'likes'])
        //     ->withCount(['commentaires', 'likes'])
        //     ->latest('date_publication')
        //     ->paginate(10);

        $actualites = Actualites::all();

        return view('actualites.index', compact('actualites'));
    }

    //  public function AccueilYako()
    // {

    //     $mesactualites = Actualite::all();
    //     $mesAGENTS = Agent::all();
    //     return view('admins.pages.accueilYako', compact('mesactualites'), compact('mesAGENTS'));
    // }

    /**
     * Formulaire de création (RH / Admin / Direction).
     */
    public function create(): View
    {
        return view('actualites.create');
    }

    /**
     * Publie une nouvelle actualité.
     */

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'contenu' => ['required', 'string', 'max:10000'],
            'visibilite' => ['required', 'string', 'in:tous,direction,rh'],
            'image' => ['nullable', 'image', 'max:4096'],
            'fichier_joint' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx'],
        ]);

        $slug = Str::slug($validated['titre']);

        $dossierImages = public_path('assets/images/actualites');
        if (!file_exists($dossierImages)) {
            mkdir($dossierImages, 0755, true);
        }

        $dossierDocs = public_path('assets/documents/actualites');
        if (!file_exists($dossierDocs)) {
            mkdir($dossierDocs, 0755, true);
        }


        // --- IMAGE ---
        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = 'ACTU_' . time() . '_' . Str::random(6) . '.' . $request->file('image')->getClientOriginalExtension();

            $request->file('image')->move(
                public_path('assets/images/actualites'),
                $imageName
            );
        }

        // --- FICHIER JOINT ---
        $fichierName = null;
        if ($request->hasFile('fichier_joint')) {
            $fichierName = 'DOC_' . time() . '_' . Str::random(6) . '.' . $request->file('fichier_joint')->getClientOriginalExtension();

            $request->file('fichier_joint')->move(
                public_path('assets/documents/actualites'),
                $fichierName
            );
        }

        $actualite = Actualites::create([
            'titre' => $validated['titre'],
            'contenu' => $validated['contenu'],
            'visibilite' => $validated['visibilite'],
            'image' => $imageName,
            'fichier_joint' => $fichierName,
            'statut' => 'publiee',
            'auteur_id' => Auth::id(),
            'date_publication' => now(),
            'slug' => $slug,
        ]);

        // Cloche + notification push aux personnes concernées, envoyées après
        // l'affichage de la page pour ne pas ralentir la publication.
        $this->notifierPublication($actualite, (int) Auth::id());

        return redirect()
            ->route('actualites.show', $actualite->id)
            ->with('success', 'L\'actualité a été publiée.');
    }

    /**
     * Destinataires selon la visibilité : tout le personnel, la direction ou l'équipe RH.
     * L'auteur n'est pas notifié de sa propre publication.
     */
    private function notifierPublication(Actualites $actualite, int $auteurId): void
    {
        dispatch(function () use ($actualite, $auteurId) {
            $service = app(NotificationService::class);

            $destinataires = match ($actualite->visibilite) {
                'rh'        => $service->equipeRh(),
                'direction' => $service->utilisateursDesRoles(['direction', 'admin']),
                default     => $service->utilisateursActifs(),
            };

            $service->envoyer($destinataires, new ActualitePubliee($actualite), [$auteurId]);
        })->afterResponse();
    }

    public function store22(Request $request): RedirectResponse
    {

        // dd([
        //     'has_image'   => $request->hasFile('image'),
        //     'has_fichier' => $request->hasFile('fichier_joint'),
        //     'allFiles'    => array_keys($request->allFiles()),
        //     'is_valid_img' => $request->hasFile('image') ? $request->file('image')->isValid() : null,
        //     'upload_err'   => $request->hasFile('image') ? $request->file('image')->getError() : null,
        //     'php_upload_max' => ini_get('upload_max_filesize'),
        //     'php_post_max'   => ini_get('post_max_size'),
        // ]);
        dd($request->all());

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'contenu' => ['required', 'string', 'max:10000'],
            'visibilite' => ['required', 'string', 'in:tous,direction,rh'],
            'image' => ['nullable', 'image', 'max:4096'],
            'fichier_joint' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('actualites/images', 'public');
        }

        $fichierPath = null;
        if ($request->hasFile('fichier_joint')) {
            $fichierPath = $request->file('fichier_joint')->store('actualites/documents', 'public');
        }

        $slug = Str::slug($validated['titre']);

        $actualite = Actualites::create([
            'titre' => $validated['titre'],
            'contenu' => $validated['contenu'],
            'visibilite' => $validated['visibilite'],
            'image' => $imagePath,
            'fichier_joint' => $fichierPath,
            'statut' => 'publiee',
            'auteur_id' => Auth::id(),
            'date_publication' => now(),
            'slug' => $slug,
        ]);

        return redirect()
            ->route('actualites.show', $actualite->id)
            ->with('success', 'L\'actualité a été publiée.');
    }

    /**
     * Détail d'une actualité avec commentaires et likes.
     */
    public function show(Actualites $actualite): View
    {
        // $actualite->load([
        //     'auteur',
        //     'likes',
        //     'commentaires.auteur',
        // ]);

        $actualite->load(['commentaires', 'likes']);

        return view('actualites.show', compact('actualite'));
    }

    /**
     * Ajoute ou retire le like de l'utilisateur connecté.
     */
    public function toggleLike(Actualites $actualite)
    {
        $like = $actualite->likes()
            ->where('user_id', Auth::id())
            ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            $actualite->likes()->create(['user_id' => Auth::id()]);
            $liked = true;
        }

        $likesCount = $actualite->likes()->count();

        if (request()->expectsJson()) {
            return response()->json([
                'liked'       => $liked,
                'likes_count' => $likesCount,
            ]);
        }

        return redirect()->back();
    }


    /**
     * Ajoute un commentaire sur une actualité.
     */



    public function storeCommentaire(Actualites $actualite, Request $request)
    {
        $validated = $request->validate([
            'contenu' => ['required', 'string', 'max:2000'],
        ]);

        $commentaire = $actualite->commentaires()->create([
            'user_id' => Auth::id(),
            'contenu' => $validated['contenu'],
        ]);

        if ($request->expectsJson()) {
            $commentaire->load('user.agent');
            $user = $commentaire->user;

            $nom = trim(
                ($user->agent->nom ?? $user->name ?? '') . ' ' .
                    ($user->agent->prenom ?? '')
            );
            if ($nom === '') $nom = 'Utilisateur';

            $initiales = strtoupper(substr(
                $user->agent->nom ?? $user->name ?? 'U',
                0,
                1
            ));

            return response()->json([
                'success'            => true,
                'commentaires_count' => $actualite->commentaires()->count(),
                'commentaire'        => [
                    'id'         => $commentaire->id,
                    'contenu'    => $commentaire->contenu,
                    'user_id'    => $commentaire->user_id,
                    'nom'        => $nom,
                    'initiales'  => $initiales,
                    'created_at' => $commentaire->created_at->locale('fr')->diffForHumans(),
                ],
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Commentaire ajouté.')
            ->withFragment('commentaires');
    }
    /**
     * Supprime un commentaire (auteur du commentaire ou RH/admin).
     */
    public function destroyCommentaire(Commentaires $commentaire): RedirectResponse
    {
        $user = Auth::user();

        $estAuteur = $commentaire->user_id === $user->id;
        $estModerateur = $user->hasRole(['rh', 'admin']);

        abort_unless($estAuteur || $estModerateur, 403);

        $commentaire->delete();

        return redirect()->back()->with('success', 'Commentaire supprimé.');
    }

    /**
     * Télécharge le document joint à une actualité.
     */
    public function downloadDocument(Actualites $actualite)
    {
        abort_unless($actualite->fichier_joint, 404);

        return Storage::disk('public')->download(
            $actualite->fichier_joint,
            $actualite->titre . '.' . pathinfo($actualite->fichier_joint, PATHINFO_EXTENSION)
        );
    }
}
