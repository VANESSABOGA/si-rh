<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\CodeVerificationInscription;
use App\Models\Agent;
use App\Models\AgentAffectation;
use App\Models\AgentContact;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredAgentController extends Controller
{
    private const REGEX_EMAIL = '/^[^@\s]+@(yakoafricassur\.com|assurfinance\.com)$/i';
    private const CODE_DUREE_MINUTES = 10;
    private const MAX_TENTATIVES = 5;

    /* ------------------------------------------------------------------
     | Étape 1 : saisie + confirmation de l'email
     * ----------------------------------------------------------------*/
    public function create(): View
    {
        return view('auth.register');
    }


    /* ------------------------------------------------------------------
     | Étape 2 : vérification du code
     * ----------------------------------------------------------------*/
    public function afficherVerification(): View|RedirectResponse
    {
        if (! session('inscription.email')) {
            return redirect()->route('register');
        }

        return view('auth.register-verify', [
            'emailMasque' => $this->masquerEmail(session('inscription.email')),
        ]);
    }

    public function verifierCode(Request $request): RedirectResponse
    {
        $email = session('inscription.email');

        if (! $email) {
            return redirect()->route('register');
        }

        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Le code est obligatoire.',
            'code.digits'   => 'Le code doit contenir 6 chiffres.',
        ]);

        $cle = $this->cleCache($email);
        $donnees = Cache::get($cle);

        if (! $donnees) {
            return back()->withErrors(['code' => 'Le code a expiré. Veuillez en demander un nouveau.']);
        }

        if ($donnees['tentatives'] >= self::MAX_TENTATIVES) {
            Cache::forget($cle);
            return back()->withErrors(['code' => 'Trop de tentatives. Veuillez demander un nouveau code.']);
        }

        if (! Hash::check($request->input('code'), $donnees['hash'])) {
            $donnees['tentatives']++;
            Cache::put($cle, $donnees, $donnees['expire_at']);

            $restantes = self::MAX_TENTATIVES - $donnees['tentatives'];
            return back()->withErrors(['code' => "Code incorrect. Tentatives restantes : {$restantes}."]);
        }

        Cache::forget($cle);
        session(['inscription.verifie' => true]);
        $request->session()->regenerate();

        return redirect()->route('register.account')
            ->with('status', 'Email vérifié. Vous pouvez créer votre compte.');
    }



    /* ------------------------------------------------------------------
     | Étape 3 : création du compte (accessible uniquement si email vérifié)
     * ----------------------------------------------------------------*/
    public function afficherCompte(): View|RedirectResponse
    {
        if (! $this->emailVerifie()) {
            return redirect()->route('register');
        }

        return view('auth.register-account', [
            'email' => session('inscription.email'),
        ]);
    }

    /**
     * Génère un matricule unique pour l'agent.
     * Format : MAT-2026-000123
     */
    private function genererMatricule(): string
    {
        $year = now()->year;

        $dernierAgent = Agent::query()
            ->whereYear('created_at', $year)
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first();

        $numero = 1;
        if ($dernierAgent && preg_match('/MAT-\d{4}-(\d{6})/', $dernierAgent->matricule, $matches)) {
            $numero = ((int) $matches[1]) + 1;
        }

        return sprintf('MAT-%d-%06d', $year, $numero);
    }

    // public function store(Request $request): RedirectResponse
    // {


    //     if (! $this->emailVerifie()) {
    //         return redirect()->route('register');
    //     }

    //     $email = session('inscription.email');

    //     dd("test", $email, $request->all());

    //     // array:17 [▼ // app\Http\Controllers\Auth\RegisteredAgentController.php:117
    //     //   "_token" => "jwrCVelEuuDjRmT0xNWsoJ8V69IsKen9uITlfRQw"
    //     //   "nom" => "BOGA"
    //     //   "prenoms" => "VANESSA"
    //     //   "sexe" => "F"
    //     //   "date_naissance" => "1988-05-02"
    //     //   "lieu_naissance" => "Daloa"
    //     //   "nationalite" => "Ivoirienne"
    //     //   "situation_familiale" => "Célibataire"
    //     //   "telephone" => "011111111"
    //     //   "adresse" => null
    //     //   "piece_identite_type" => "CNI"
    //     //   "piece_identite_numero" => "12345678999999999"
    //     //   "password" => "12345678"
    //     //   "password_confirmation" => "1234567"
    //     //   "accepte_cgu" => "1"
    //     //   "accepte_notice" => "1"
    //     //   "signature_deontologie" => "1"
    //     // ]



    //     $request->validate([
    //         'nom'     => ['required', 'string', 'max:255'],
    //         'prenom'     => ['required', 'string', 'max:255'],

    //         'password' => ['required', 'confirmed', Rules\Password::defaults()],

    //     ], [
    //         'nom.required'      => 'Le nom est obligatoire.',
    //         'prenom.required'      => 'Le prénom est obligatoire.',
    //         'password.required'  => 'Le mot de passe est obligatoire.',
    //         'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
    //     ]);

    //     // Sécurité : l'email vient de la session, jamais du formulaire
    //     if (User::where('email', $email)->exists()) {
    //         session()->forget(['inscription.email', 'inscription.verifie']);
    //         return redirect()->route('login')
    //             ->withErrors(['email' => 'Un compte existe déjà avec cette adresse email.']);
    //     }

    //     $user = User::create([
    //         'name'     => $request->input('name'),
    //         'email'    => $email,
    //         'password' => Hash::make($request->input('password')),
    //     ]);

    //     // L'email est vérifié par le code : on le marque comme tel (si MustVerifyEmail)
    //     $user->forceFill(['email_verified_at' => now()])->save();

    //     event(new Registered($user));

    //     session()->forget(['inscription.email', 'inscription.verifie']);
    //     Auth::login($user);

    //     return redirect(route('dashboard', absolute: false));
    // }



    public function store(Request $request): RedirectResponse
    {
        // 1. Vérifier que l'email a bien été validé par code
        if (! $this->emailVerifie()) {
            return redirect()->route('register');
        }

        // 2. Récupérer l'email depuis la session (jamais du formulaire)
        $email = session('inscription.email');

        if (! $email) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Session expirée. Veuillez recommencer.']);
        }

        // 3. Validation complète
        $validated = $request->validate([
            // Identification
            'nom'                     => ['required', 'string', 'max:100'],
            'prenoms'                 => ['required', 'string', 'max:150'],
            'sexe'                    => ['required', 'in:M,F'],

            // État civil & contact
            'date_naissance'          => ['required', 'date', 'before:today', 'after:1900-01-01'],
            'lieu_naissance'          => ['required', 'string', 'max:100'],
            'nationalite'             => ['required', 'string', 'max:50'],
            'situation_familiale'     => ['nullable', 'string', 'max:30'],
            'telephone'               => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-\(\)]{8,20}$/'],
            'adresse'                 => ['required', 'string', 'max:255'],

            // Pièce d'identité
            'piece_identite_type'     => ['required', 'in:CNI,Passeport,Carte consulaire,Carte de séjour'],
            'piece_identite_numero'   => ['required', 'string', 'max:50'],

            // Sécurité
            'password'                => ['required', 'confirmed', Rules\Password::defaults()],

            // Consentements
            'accepte_cgu'             => ['accepted'],
            'accepte_notice'          => ['accepted'],
            'signature_deontologie'   => ['accepted'],
        ], [
            // Messages personnalisés
            'nom.required'                   => 'Le nom est obligatoire.',
            'prenoms.required'               => 'Les prénoms sont obligatoires.',
            'sexe.required'                  => 'Le sexe est obligatoire.',
            'sexe.in'                        => 'Le sexe sélectionné est invalide.',

            'date_naissance.required'        => 'La date de naissance est obligatoire.',
            'date_naissance.before'          => 'La date de naissance doit être dans le passé.',
            'lieu_naissance.required'        => 'Le lieu de naissance est obligatoire.',
            'nationalite.required'           => 'La nationalité est obligatoire.',
            'telephone.required'             => 'Le téléphone est obligatoire.',
            'telephone.regex'                => 'Le numéro de téléphone est invalide.',
            'adresse.required'               => 'L\'adresse est obligatoire.',

            'piece_identite_type.required'   => 'Le type de pièce d\'identité est obligatoire.',
            'piece_identite_numero.required' => 'Le numéro de la pièce d\'identité est obligatoire.',

            'password.required'              => 'Le mot de passe est obligatoire.',
            'password.confirmed'             => 'La confirmation du mot de passe ne correspond pas.',

            'accepte_cgu.accepted'           => 'Vous devez accepter les Conditions Générales d\'Utilisation.',
            'accepte_notice.accepted'        => 'Vous devez accepter la Notice de confidentialité.',
            'signature_deontologie.accepted' => 'Vous devez signer l\'engagement déontologique.',
        ]);

        // 4. Vérifier que l'email n'est pas déjà utilisé
        if (User::where('email', $email)->exists()) {
            session()->forget(['inscription.email', 'inscription.verifie']);
            return redirect()->route('login')
                ->withErrors(['email' => 'Un compte existe déjà avec cette adresse email.']);
        }

        // 5. Création du User + Agent dans une transaction
        $user = DB::transaction(function () use ($validated, $email) {

            // 5.1 Création du User
            $user = User::create([
                'name'     => trim($validated['nom'] . ' ' . $validated['prenoms']),
                'email'    => $email,
                'password' => Hash::make($validated['password']),
            ]);
            $user->assignRole('agent');

            // 5.2 Marquage de l'email comme vérifié
            $user->forceFill(['email_verified_at' => now()])->save();

            $user_id = $user->id;

            // 5.3 Création de l'Agent
            $agent = Agent::create([
                'user_id'                  => $user->id,
                'uuid'                     => $user_id,
                'identifiant_agent'        => 'AG-' . strtoupper(Str::random(8)),
                'matricule'                => $this->genererMatricule(),
                'email'                    => $email,

                // Identification
                'nom'                      => $validated['nom'],
                'prenom'                   => $validated['prenoms'],
                'sexe'                     => $validated['sexe'],
                'date_naissance'           => $validated['date_naissance'],
                'lieu_naissance'           => $validated['lieu_naissance'],
                'nationalite'              => $validated['nationalite'],
                'situation_familiale'      => $validated['situation_familiale'] ?? null,

                // Pièce d'identité
                'piece_identite_type'      => $validated['piece_identite_type'],
                'piece_identite_numero'    => $validated['piece_identite_numero'],

                // Consentements
                'accepte_cgu'              => true,
                'accepte_notice'           => true,
                'signature_deontologie'    => true,
                'date_acceptation_cgu'     => now(),
                'date_acceptation_notice'  => now(),
                'date_signature_deontologie' => now(),
                'statut'                   => 'actif',
            ]);


            // 5. Contact professionnel
            AgentContact::create([
                'agent_id'       => $agent->id,
                'email_pro'      => $email,
                'telephone_pro'  => $validated['telephone'],
                'adresse'    => $validated['adresse'],
            ]);


            return $user;
        });

        // 6. Événement Laravel
        event(new Registered($user));

        //ajouterlerole


        // 7. Nettoyage de la session
        session()->forget(['inscription.email', 'inscription.verifie']);

        // 8. Connexion automatique
        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }


    /* ------------------------------------------------------------------
     | Méthodes privées
     * ----------------------------------------------------------------*/

    private function emailVerifie(): bool
    {
        return session('inscription.verifie') === true && ! empty(session('inscription.email'));
    }

    private function cleCache(string $email): string
    {
        return 'inscription_code:' . sha1($email);
    }

    private function normaliserEmail(?string $email): string
    {
        return mb_strtolower(trim((string) $email));
    }

    private function masquerEmail(string $email): string
    {
        [$local, $domaine] = explode('@', $email, 2);

        return mb_substr($local, 0, 2) . str_repeat('*', max(mb_strlen($local) - 2, 2)) . '@' . $domaine;
    }

    public function envoyerCode(Request $request): RedirectResponse
    {
        $request->merge([
            'email'              => $this->normaliserEmail($request->input('email')),
            'email_confirmation' => $this->normaliserEmail($request->input('email_confirmation')),
        ]);

        $validated = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'confirmed',
                'regex:' . self::REGEX_EMAIL,
                'unique:' . User::class . ',email',
            ],
        ], [
            'email.required'  => 'L\'adresse email est obligatoire.',
            'email.email'     => 'Veuillez saisir une adresse email valide.',
            'email.confirmed' => 'La confirmation de l\'email ne correspond pas.',
            'email.regex'     => 'L\'email doit se terminer par @yakoafricassur.com ou @assurfinance.com.',
            'email.unique'    => 'Un compte existe déjà avec cette adresse email.',
        ]);

        if (! $this->genererEtEnvoyerCode($validated['email'])) {
            return back()->withInput()->withErrors([
                'email' => 'Impossible d\'envoyer le code pour le moment. Veuillez réessayer plus tard ou contacter le support.',
            ]);
        }

        session([
            'inscription.email'   => $validated['email'],
            'inscription.verifie' => false,
        ]);

        return redirect()->route('register.verify')
            ->with('status', 'Un code de vérification a été envoyé à ' . $validated['email'] . '.');
    }

    public function renvoyerCode(): RedirectResponse
    {
        $email = session('inscription.email');

        if (! $email) {
            return redirect()->route('register');
        }

        if (! $this->genererEtEnvoyerCode($email)) {
            return back()->withErrors(['code' => 'Impossible d\'envoyer le code pour le moment. Veuillez réessayer plus tard.']);
        }

        return back()->with('status', 'Un nouveau code a été envoyé.');
    }

    private function genererEtEnvoyerCode(string $email): bool
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expireAt = now()->addMinutes(self::CODE_DUREE_MINUTES);
        $cle = $this->cleCache($email);

        Cache::put($cle, [
            'hash'       => Hash::make($code),
            'tentatives' => 0,
            'expire_at'  => $expireAt,
        ], $expireAt);

        try {
            Mail::to($email)->send(new CodeVerificationInscription($code, self::CODE_DUREE_MINUTES));
        } catch (\Throwable $e) {
            Cache::forget($cle);
            Log::error('Échec envoi code inscription SI-RH', [
                'email' => $email,
                'erreur' => $e->getMessage(),
            ]);

            return false;
        }

        return true;
    }
}
