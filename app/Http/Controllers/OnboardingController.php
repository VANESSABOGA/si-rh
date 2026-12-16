<?php

namespace App\Http\Controllers;

use App\Mail\BienvenueAgentMail;
use App\Mail\CodeSignatureDeontologie;
use App\Mail\DocumentSigneAgent;
use App\Notifications\OnboardingTermine;
use App\Services\NotificationService;
use App\Models\Document;
use App\Services\SignaturePdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use setasign\Fpdi\Tcpdf\Fpdi;

class OnboardingController extends Controller
{

    private const CODE_DUREE_MINUTES = 10;
    private const MAX_TENTATIVES     = 5;
    /**
     * Etape 1 : compléter le profil (coordonnées + contact d'urgence).
     */
    public function showProfil(): View|RedirectResponse
    {
        $agent = Auth::user()->agent;
        $agent->load(['contacts', 'urgences']);

        $documents = Document::where('agent_id', $agent->id)->get();

        if ($agent->profilComplet()) {
            return redirect()->route('onboarding.deontologie', compact('agent', 'documents'));
        }

        return view('onboarding.profil', compact('agent', 'documents'));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $agent = Auth::user()->agent;

        $data = $request->validate([
            'email'            => ['required', 'email', 'max:255'],
            'telephone_pro'    => ['required', 'string', 'max:30'],
            'telephone_perso'  => ['nullable', 'string', 'max:30'],
            'whatsapp'         => ['nullable', 'string', 'max:30'],
            'adresse'          => ['required', 'string', 'max:1000'],
            'ville'            => ['required', 'string', 'max:100'],
            'commune'          => ['nullable', 'string', 'max:100'],
            'urgence_nom'          => ['required', 'string', 'max:255'],
            'urgence_telephone'    => ['required', 'string', 'max:30'],
            'urgence_lien_parente' => ['nullable', 'string', 'max:100'],
            'photo'            => ['nullable', 'image', 'max:2048'],
            'about_me'         => ['nullable', 'string', 'max:1000'],
        ]);

        // 1) Coordonnées de base de l'agent
        $agent->email = $data['email'];

        if ($request->hasFile('photo')) {
            // $agent->photo = $request->file('photo')->store('agents/photos', 'public');

            $agent->photo = $request->file('photo')->move(public_path('assets/images/agents'), "IMG_{$agent->matricule}.JPG");
        }





        $agent->save();

        // 2) Contact (téléphone, adresse...)
        $agent->contacts()->updateOrCreate(
            ['agent_id' => $agent->id],
            [
                'telephone_pro'   => $data['telephone_pro'],
                'telephone_perso' => $data['telephone_perso'] ?? null,
                'whatsapp'        => $data['whatsapp'] ?? null,
                'email_pro'       => $data['email'],
                'adresse'         => $data['adresse'],
                'ville'           => $data['ville'],
                'commune'         => $data['commune'] ?? null,
                'about_me'        => $data['about_me'] ?? null,
            ]
        );

        // 3) Contact d'urgence (obligatoire pour tout collaborateur)
        $agent->urgences()->updateOrCreate(
            ['agent_id' => $agent->id],
            [
                'nom'          => $data['urgence_nom'],
                'telephone'    => $data['urgence_telephone'],
                'lien_parente' => $data['urgence_lien_parente'] ?? null,
            ]
        );

        // $agent->load(['contacts', 'urgences']);

        $documents = Document::where('agent_id', $agent->id)->get();

        // dd($documents);


        return redirect()->route('onboarding.deontologie')
            ->with('success', 'Profil mis à jour. Dernière étape : la signature du Code de Déontologie.');
    }

    /**
     * Etape 2 : lecture + signature électronique du Code de Déontologie.
     */
    public function showDeontologie(): View|RedirectResponse
    {
        $agent = Auth::user()->agent;
        // dd(__FUNCTION__, $agent);

        if (!$agent->profilComplet()) {
            return redirect()->route('onboarding.profil');
        }


        $dejaSigne = Document::where('agent_id', $agent->id)
            ->where('type_document', 'deontologie')
            // ->where('statut', 'valide')
            ->exists();



        if ($dejaSigne) {
            if (!$agent->verifier) {
                $agent->verifier = true;
                $agent->save();
                return redirect()->route('onboarding.bienvenue');
            } else {
                return redirect()->route('dashboard');
            }
        } else {

            // dd(__FUNCTION__, $agent, $dejaSigne);
            return view('onboarding.deontologie', compact('agent', 'dejaSigne'));
        }
    }

    public function signDeontologie11(Request $request): RedirectResponse
    {
        $request->validate([
            'consentement' => ['accepted'],
        ], [
            'consentement.accepted' => 'Vous devez cocher la case pour certifier avoir lu et accepté le Code de Déontologie.',
        ]);

        $agent = Auth::user()->agent;

        if (!$agent->profilComplet()) {
            return redirect()->route('onboarding.profil');
        }

        $dejaSigne = $agent->documents()
            ->where('type_document', 'deontologie')
            ->where('statut', 'signe')
            ->exists();

        if (!$dejaSigne) {
            $agent->documents()->create([
                'type_document' => 'deontologie',
                'titre'         => 'Code de Déontologie - Yako Africa Assurances Vie',
                'fichier'       => 'documents/code_deontologie_yakoafrica.pdf',
                'statut'        => 'signe',
            ]);
        }

        // L'agent a rempli les deux conditions : profil + signature -> on lève le blocage.
        $agent->verifier = true;

        if (is_null($agent->first_connexion)) {
            $agent->first_connexion = now();
        }
        $agent->last_connexion = now();

        $agent->save();

        return redirect()->route('dashboard')
            ->with('success', 'Bienvenue ! Votre inscription est finalisée.');
    }

    /**
     * Consultation libre du Code de Déontologie, accessible à tout moment
     * depuis le menu (une fois l'onboarding terminé) - Mod. E "GED / Base Doc.".
     */
    public function consulterDeontologie(): View
    {
        $agent = Auth::user()->agent;

        $signature = $agent
            ? $agent->documents()
            ->where('type_document', 'deontologie')
            ->where('statut', 'signe')
            ->latest()
            ->first()
            : null;

        return view('documents.code-deontologie', compact('signature'));
    }

    public function bienvenue()
    {
        return view('onboarding.bienvenue');
    }

    /**
     * Traite la signature du code de déontologie (méthode existante,
     * seule la redirection change : vers la page de bienvenue au lieu du dashboard).
     */
    public function signDeontologie22(Request $request)
    {
        $request->validate([
            'consentement' => ['required', 'accepted'],
        ]);

        // ... logique existante d'enregistrement du document signé ...

        return redirect()
            ->route('onboarding.bienvenue')
            ->with('success', 'Votre signature a bien été enregistrée.');
    }

    // ============================================================
    // ÉTAPE 1 : Demande de signature → envoi du code
    // ============================================================
    public function sign(Request $request): RedirectResponse
    {
        $request->validate([
            'consentement' => ['accepted'],
        ], [
            'consentement.accepted' => 'Vous devez accepter le Code de Déontologie.',
        ]);

        $agent = Auth::user()->agent;

        if (!$agent) {
            return back()->withErrors(['error' => 'Agent introuvable.']);
        }

        // Vérifier que le document n'est pas déjà signé
        $existe = $agent->documents()
            ->where('type_document', 'deontologie')
            ->where('statut', 'valide')
            ->exists();

        if ($existe) {
            return redirect()->route('onboarding.bienvenue');
        }

        // Envoi du code
        if (!$this->genererEtEnvoyerCode($agent->id)) {
            return back()->withErrors([
                'error' => 'Impossible d\'envoyer le code de vérification. Veuillez réessayer.',
            ]);
        }

        return redirect()
            ->route('onboarding.deontologie.verify.show')
            ->with('status', 'Un code de vérification vous a été envoyé par e-mail.');
    }


    public function signDeontologie(Request $request)
    {
        $request->validate([
            'consentement' => ['required', 'accepted'],
        ]);

        $agent = Auth::user()->agent;
        $dateSignature = now();
        $nomComplet = trim($agent->prenom . ' ' . $agent->nom);

        // $cheminRelatif = $this->genererPdfSigne($nomComplet, $dateSignature);
        $cheminRelatif = "documents/code_deontologie_YAKOAFRICA.pdf";

        $agent->documents()->create([
            'type_document' => 'deontologie',
            'titre' => 'Code de Déontologie - Yako Africa Assurances Vie - Signature de ' . $nomComplet,
            'fichier' => $cheminRelatif,
            'statut' => 'valide',
            'chemin' => $cheminRelatif,
        ]);


        $agent->verifier = true;

        if (is_null($agent->first_connexion)) {
            $agent->first_connexion = now();
        }
        $agent->last_connexion = now();

        $agent->save();

        //notification
        //Envoi de l'email
        // $this->finalizeOnboarding($request);


        return redirect()
            ->route('onboarding.bienvenue')
            ->with('success', 'Votre signature a bien été enregistrée.');
    }

    public function finalizeOnboarding(Request $request)
    {
        $agent = Auth::user()->agent;
        $documentsPaths = $agent->documents()->where('statut', 'valide')->pluck('fichier')->toArray();

        // Copies (Cc/Bcc) : configurées dans le .env (voir config/sirh.php).
        try {
            Mail::to(app(NotificationService::class)->emailAgent($agent) ?? $agent->email)
                ->send(new BienvenueAgentMail($agent, $documentsPaths));
        } catch (\Throwable $e) {
            Log::error('Échec envoi email de bienvenue', ['agent_id' => $agent->id, 'erreur' => $e->getMessage()]);
        }

        return redirect()->route('onboarding.bienvenue');
    }

    /**
     * Importe le PDF source page par page et ajoute un tampon de signature
     * (nom, prénom, date, heure) en bas de la dernière page.
     * Retourne le chemin relatif du fichier généré dans storage/app/public.
     */
    private function genererPdfSigne(string $nomComplet, \Carbon\Carbon $dateSignature): string
    {
        // $cheminSource = $this->normaliserPdfPourFpdi(
        //     public_path('documents/code_deontologie_YAKOAFRICA.pdf')
        // );

        // $pdf = new Fpdi();
        // $pdf->setPrintHeader(false);
        // $pdf->setPrintFooter(false);

        // $nbPages = $pdf->setSourceFile($cheminSource);

        // for ($i = 1; $i <= $nbPages; $i++) {
        //     $tplId = $pdf->importPage($i);
        //     $taille = $pdf->getTemplateSize($tplId);

        //     $pdf->AddPage($taille['orientation'], [$taille['width'], $taille['height']]);
        //     $pdf->useTemplate($tplId);

        //     // Tampon de signature uniquement sur la dernière page
        //     if ($i === $nbPages) {
        //         $this->ajouterTamponSignature($pdf, $taille, $nomComplet, $dateSignature);
        //     }
        // }

        // $nomFichier = 'deontologie_signe_' . Str::slug($nomComplet) . '_' . $dateSignature->format('YmdHis') . '.pdf';
        // $cheminRelatif = 'documents_signes/' . $nomFichier;
        // $cheminComplet = storage_path('app/public/' . $cheminRelatif);

        // if (!is_dir(dirname($cheminComplet))) {
        //     mkdir(dirname($cheminComplet), 0755, true);
        // }

        // $pdf->Output($cheminComplet, 'F');

        // return $cheminRelatif;
        return 'code_deontologie_YAKOAFRICA.pdf';
    }


    // ============================================================
    // ÉTAPE 2 : Affichage de la page de saisie du code
    // ============================================================
    public function showVerify(): View|RedirectResponse
    {
        $agent = Auth::user()->agent;

        if (!$agent) {
            return redirect()->route('onboarding.profil');
        }


        // dd(__FUNCTION__, $agent);
        // Vérifier qu'un code a bien été envoyé
        if (!Cache::has($this->cleCache($agent->id))) {
            return redirect()
                ->route('onboarding.deontologie')
                ->withErrors(['error' => 'Aucun code en cours. Veuillez recommencer.']);
        }

        $emailMasque = $this->masquerEmail(Auth::user()->email);

        return view('onboarding.deontologie-verify', compact('emailMasque'));
    }

    // ============================================================
    // ÉTAPE 3 : Vérification du code + enregistrement signature
    // ============================================================
    public function verify2(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Le code est obligatoire.',
            'code.digits'   => 'Le code doit contenir exactement 6 chiffres.',
        ]);

        $agent = Auth::user()->agent;

        if (!$agent) {
            return redirect()->route('onboarding.profil');
        }

        $cle = $this->cleCache($agent->id);
        $data = Cache::get($cle);

        if (!$data) {
            return redirect()
                ->route('onboarding.deontologie')
                ->withErrors(['error' => 'Code expiré. Veuillez recommencer.']);
        }

        // Anti-brute-force
        if ($data['tentatives'] >= self::MAX_TENTATIVES) {
            Cache::forget($cle);
            return redirect()
                ->route('onboarding.deontologie')
                ->withErrors(['error' => 'Trop de tentatives. Veuillez recommencer.']);
        }

        // Vérification
        if (!Hash::check($request->code, $data['hash'])) {
            $data['tentatives']++;
            Cache::put($cle, $data, now()->addMinutes(self::CODE_DUREE_MINUTES));

            $restantes = self::MAX_TENTATIVES - $data['tentatives'];

            return back()->withErrors([
                'code' => "Code incorrect. Tentatives restantes : {$restantes}.",
            ]);
        }

        // Code correct → Enregistrement de la signature
        $agent->documents()->create([
            'uuid'          => (string) \Illuminate\Support\Str::uuid(),
            'type_document'          => 'deontologie',
            'nom_original'  => 'Code_de_déontologie_YAKOAFRICA.pdf',
            'chemin'        => 'documents/code_deontologie_YAKOAFRICA.pdf',
            'statut'        => 'valide',
            'signe_le'      => now(),
            'signe_par'     => $agent->id,
            'ip_signature'  => $request->ip(),
        ]);

        // Nettoyage
        Cache::forget($cle);

        // Log
        Log::info('Code de déontologie signé', [
            'agent_id' => $agent->id,
            'email'    => Auth::user()->email,
            'ip'       => $request->ip(),
        ]);

        return redirect()
            ->route('onboarding.bienvenue')
            ->with('success', 'Votre signature a été enregistrée avec succès.');
    }

    public function verify(Request $request, SignaturePdfService $pdfService): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Le code est obligatoire.',
            'code.digits'   => 'Le code doit contenir exactement 6 chiffres.',
        ]);

        $agent = Auth::user()->agent;

        if (!$agent) {
            return redirect()->route('onboarding.profil');
        }

        // dd(__FUNCTION__, $agent);

        $cle = $this->cleCache($agent->id);
        $data = Cache::get($cle);

        if (!$data) {
            return redirect()
                ->route('onboarding.deontologie')
                ->withErrors(['error' => 'Code expiré. Veuillez recommencer.']);
        }

        // Anti-brute-force
        if ($data['tentatives'] >= self::MAX_TENTATIVES) {
            Cache::forget($cle);
            return redirect()
                ->route('onboarding.deontologie')
                ->withErrors(['error' => 'Trop de tentatives. Veuillez recommencer.']);
        }

        // Vérification
        if (!Hash::check($request->code, $data['hash'])) {
            $data['tentatives']++;
            Cache::put($cle, $data, now()->addMinutes(self::CODE_DUREE_MINUTES));

            $restantes = self::MAX_TENTATIVES - $data['tentatives'];

            return back()->withErrors([
                'code' => "Code incorrect. Tentatives restantes : {$restantes}.",
            ]);
        }

        $dateHeureSignature = now();

        $empreinte = hash('sha256', implode('|', [
            $agent->id,
            $agent->matricule,
            $agent->nom,
            $agent->prenom,
            $dateHeureSignature->toIso8601String(),
            $request->ip(),
            $request->code,
        ]));

        // 1. Création du document
        $document = $agent->documents()->create([
            'uuid'                  => (string) \Illuminate\Support\Str::uuid(),
            'type'                  => 'deontologie',
            'nom_original'          => 'Code_de_déontologie_YAKOAFRICA.pdf',
            'chemin'                => 'documents/code_deontologie_YAKOAFRICA.pdf',
            'statut'                => 'valide',
            'type_document'          => 'deontologie',
            'titre'                 => 'Code de Déontologie - Yako Africa Assurances Vie - Signature de ' . $agent->prenom . ' ' . $agent->nom,
            'fichier'               => 'documents/code_deontologie_YAKOAFRICA.pdf',

            'mention_signature'     => 'Lu et approuvé',
            'signe_le'              => $dateHeureSignature,
            'signe_par'             => $agent->id,
            'nom_signataire'        => $agent->nom,
            'prenom_signataire'     => $agent->prenom,
            'matricule_signataire'  => $agent->matricule,
            'email_signataire'      => Auth::user()->email,
            'ip_signature'          => $request->ip(),
            'user_agent_signature'  => $request->userAgent(),
            'empreinte_signature'   => $empreinte,
            'code_verification'     => $request->code,
            'version_document'      => '1.0',
        ]);

        $cheminPdfSigne = null;
        // 2. Génération du PDF signé (original + page de signature)
        try {
            $cheminPdfSigne = $pdfService->genererPdfSigne($document);
            $document->update(['chemin_signe' => $cheminPdfSigne]);
        } catch (\Throwable $e) {
            Log::error('Erreur génération PDF signé', [
                'document_id' => $document->id,
                'erreur'      => $e->getMessage(),
            ]);
            // On ne bloque pas la signature si la génération échoue
        }



        // 4. Envoi du PDF signé à l'agent par e-mail
        if (!empty($cheminPdfSigne)) {
            try {
                Mail::to(Auth::user()->email)
                    ->send(new DocumentSigneAgent($document, $cheminPdfSigne));

                Log::info('PDF signé envoyé à l\'agent', [
                    'document_id' => $document->id,
                    'email'       => Auth::user()->email,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Échec envoi PDF signé à l\'agent', [
                    'document_id' => $document->id,
                    'email'       => Auth::user()->email,
                    'erreur'      => $e->getMessage(),
                ]);
            }
        }

        Cache::forget($cle);

        // 5. Information de l'équipe RH (notification applicative)
        app(NotificationService::class)->envoyer(
            app(NotificationService::class)->equipeRh(),
            new OnboardingTermine($agent),
            exclureUserIds: [Auth::id()]
        );

        return redirect()
            ->route('onboarding.bienvenue')
            ->with('success', 'Votre signature a été enregistrée avec succès.');
    }

    // ============================================================
    // Renvoi du code
    // ============================================================
    public function resend(): RedirectResponse
    {
        $agent = Auth::user()->agent;

        if (!$agent) {
            return redirect()->route('onboarding.profil');
        }

        if (!$this->genererEtEnvoyerCode($agent->id)) {
            return back()->withErrors([
                'error' => 'Impossible d\'envoyer le code. Veuillez réessayer.',
            ]);
        }

        return back()->with('status', 'Un nouveau code vous a été envoyé.');
    }

    // ============================================================
    // HELPERS
    // ============================================================


    /**
     * Réécrit le PDF source sans object streams compressés (qpdf) pour le rendre
     * lisible par le parser gratuit de FPDI, qui ne supporte pas cette compression.
     * Le résultat est mis en cache dans storage/app/pdf-cache pour ne pas relancer
     * qpdf à chaque signature tant que le fichier source ne change pas.
     */
    private function normaliserPdfPourFpdi(string $cheminSource): string
    {
        if (!file_exists($cheminSource)) {
            throw new \RuntimeException(
                "Le PDF source est introuvable sur le serveur : {$cheminSource}. "
                    . "Vérifie qu'il a bien été déposé dans public/documents/."
            );
        }

        if (!function_exists('exec') || shell_exec('which qpdf') === null) {
            throw new \RuntimeException(
                "La commande qpdf n'est pas disponible sur ce serveur (exec() désactivé, "
                    . "ou qpdf non installé). Installe-le avec 'apt install qpdf', ou dépose "
                    . "directement une version déjà normalisée du PDF dans public/documents/."
            );
        }

        $dossierCache = storage_path('app/pdf-cache');
        if (!is_dir($dossierCache)) {
            mkdir($dossierCache, 0755, true);
        }

        $cheminNormalise = $dossierCache . '/' . md5($cheminSource . filemtime($cheminSource)) . '.pdf';

        if (!file_exists($cheminNormalise)) {
            $commande = sprintf(
                'qpdf --object-streams=disable %s %s 2>&1',
                escapeshellarg($cheminSource),
                escapeshellarg($cheminNormalise)
            );
            exec($commande, $sortie, $code);

            \Illuminate\Support\Facades\Log::info('Normalisation PDF (qpdf)', [
                'commande' => $commande,
                'code' => $code,
                'sortie' => $sortie,
            ]);

            if ($code !== 0) {
                throw new \RuntimeException(
                    'Échec de la normalisation du PDF (code ' . $code . ') : '
                        . (implode("\n", $sortie) ?: 'aucune sortie — voir storage/logs/laravel.log')
                );
            }
        }

        return $cheminNormalise;
    }

    /**
     * Dessine l'encart "signé par / le" en bas de la page fournie.
     */
    private function ajouterTamponSignature(Fpdi $pdf, array $taille, string $nomComplet, \Carbon\Carbon $dateSignature): void
    {
        $largeur = $taille['width'];
        $hauteurEncart = 20;
        $margeBas = $taille['height'] - $hauteurEncart - 8;

        $pdf->SetDrawColor(3, 63, 31);
        $pdf->SetFillColor(244, 247, 245);
        $pdf->RoundedRect(15, $margeBas, $largeur - 30, $hauteurEncart, 2, '1111', 'DF');

        $pdf->SetTextColor(3, 63, 31);
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetXY(20, $margeBas + 3);
        $pdf->Cell(0, 5, 'Document signé électroniquement par : ' . $nomComplet, 0, 2);

        $pdf->SetFont('helvetica', '', 9);
        $pdf->SetX(20);
        $pdf->Cell(0, 5, 'Date et heure de signature : ' . $dateSignature->format('d/m/Y à H:i:s'), 0, 1);
    }

    private function genererEtEnvoyerCode(int $agentId): bool
    {
        $code     = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expireAt = now()->addMinutes(self::CODE_DUREE_MINUTES);
        $cle      = $this->cleCache($agentId);

        Cache::put($cle, [
            'hash'       => Hash::make($code),
            'tentatives' => 0,
            'expire_at'  => $expireAt,
        ], $expireAt);


        // dd(Auth::user()->email);
        try {
            Mail::to(Auth::user()->email)
                ->send(new CodeSignatureDeontologie($code, self::CODE_DUREE_MINUTES, Auth::user()->agent));
        } catch (\Throwable $e) {
            Cache::forget($cle);
            Log::error('Échec envoi code signature déontologie', [
                'agent_id' => $agentId,
                'erreur'   => $e->getMessage(),
            ]);
            return false;
        }

        return true;
    }

    private function cleCache(int $agentId): string
    {
        return "deontologie_sign_code_{$agentId}";
    }

    private function masquerEmail(string $email): string
    {
        [$user, $domain] = explode('@', $email);

        $userMasque = substr($user, 0, 2) . str_repeat('*', max(strlen($user) - 2, 2));

        return "{$userMasque}@{$domain}";
    }

    public function quiSommesNous(): View
    {
        return view('qui-sommes-nous');
    }
}
