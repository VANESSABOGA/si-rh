<?php

use App\Http\Controllers\ActualiteController;
use App\Http\Controllers\Admin\BarometreAdminController;
use App\Http\Controllers\Admin\CongeAdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\Auth\RegisteredAgentController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BarometreController;
use App\Http\Controllers\ConflitInteretAdminController2;
use App\Http\Controllers\ConflitInteretController;
use App\Http\Controllers\ConflitsCampagneController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandeCongeController;
use App\Http\Controllers\DemandeRhController;
use App\Http\Controllers\DocumentRHController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\OrganigrammeController;
use App\Http\Controllers\ParametrageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ValidationN1Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

/*
|==========================================================================
| ROUTES WEB — YAKO AFRICA
|==========================================================================
|
| Organisation par PRIORITÉ et ESPACE MÉTIER :
|
|   A. Authentification (Breeze/Fortify)
|   B. Routes publiques (guest)
|   C. Onboarding obligatoire (auth, sans agent.onboarded)
|   D. Dashboards par rôle (auth + verified + onboarded)
|   E. Espace collaborateur (auth)
|   F. Espace RH / Admin (auth + role)
|   G. Modules métier (Congés, Conflits, Baromètre, etc.)
|   H. Paramétrage
|
*/

require __DIR__ . '/auth.php';


/*
|==========================================================================
| A. ROUTES PUBLIQUES
|==========================================================================
*/

Route::get('/', fn() => view('welcome'))->name('accueil');

Route::get('/qui-sommes-nous', [OnboardingController::class, 'quiSommesNous'])->name('qui-sommes-nous');
Route::get('/presentation-directions', [ParametrageController::class, 'presentationDirections'])->name('presentation-directions');
Route::get('/directions/{code}', [ParametrageController::class, 'getAllDirectionPrametrer'])->name('getAllDirectionPrametrer.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Bibliothèque documentaire (accessible à tous)
Route::get('/bibliotheque', [DocumentRHController::class, 'index'])->name('bibliotheque.index');
Route::get('/NouvelArrivant', [DocumentRHController::class, 'nouvelleArrivant'])->name('NouvelArrivant');
Route::get('/documents/test', [DocumentRHController::class, 'index'])->name('documents.index');
Route::get('/documents/consulter/{slug}', [DocumentRHController::class, 'show'])->name('documents.show');
Route::get('/documents/consulter/{slug}/fichier', [DocumentRHController::class, 'fichier'])->name('documents.fichier');
Route::get('/documents/consulter/{slug}/telecharger', [DocumentRHController::class, 'telecharger'])->name('documents.telecharger');


/*
|==========================================================================
| B. INSCRIPTION AGENT (GUEST)
|--------------------------------------------------------------------------
| ⚠️ Ordre critique : routes statiques AVANT routes dynamiques
|==========================================================================
*/

Route::middleware('guest')->group(function () {
    // Étape 1 : email + confirmation
    Route::get('register', [RegisteredAgentController::class, 'create'])->name('register');
    Route::post('register/code', [RegisteredAgentController::class, 'envoyerCode'])->name('register.send');

    // Étape 2 : vérification du code
    Route::get('register/verification', [RegisteredAgentController::class, 'afficherVerification'])
        ->name('register.verify');
    Route::post('register/verification', [RegisteredAgentController::class, 'verifierCode'])
        ->middleware('throttle:10,1')
        ->name('register.verify.submit');
    Route::post('register/renvoyer', [RegisteredAgentController::class, 'renvoyerCode'])
        ->middleware('throttle:3,1')
        ->name('register.resend');

    // Étape 3 : création du compte
    Route::get('register/compte', [RegisteredAgentController::class, 'afficherCompte'])
        ->name('register.account');
    Route::post('register/compte', [RegisteredAgentController::class, 'store'])
        ->name('register.account.store');
});


/*
|==========================================================================
| C. ONBOARDING OBLIGATOIRE
|--------------------------------------------------------------------------
| Accessible à tout utilisateur authentifié, même non "onboarded"
| (sinon boucle infinie de redirection).
|==========================================================================
*/

Route::middleware('auth')
    ->prefix('onboarding')
    ->name('onboarding.')
    ->group(function () {
        Route::get('/profil', [OnboardingController::class, 'showProfil'])->name('profil');
        Route::post('/profil', [OnboardingController::class, 'updateProfil'])->name('profil.update');

        Route::get('/deontologie', [OnboardingController::class, 'showDeontologie'])->name('deontologie');
        Route::post('/deontologie', [OnboardingController::class, 'sign'])->name('deontologie.sign');

        Route::get('/deontologie/verify', [OnboardingController::class, 'showVerify'])->name('deontologie.verify.show');
        Route::post('/deontologie/verify', [OnboardingController::class, 'verify'])->name('deontologie.verify.submit');
        Route::post('/deontologie/resend', [OnboardingController::class, 'resend'])->name('deontologie.resend');

        Route::get('/bienvenue', [OnboardingController::class, 'bienvenue'])->name('bienvenue');
    });


/*
|==========================================================================
| D. DASHBOARDS PAR RÔLE (AUTH + VERIFIED + ONBOARDED)
|==========================================================================
*/

Route::middleware(['auth', 'verified', 'agent.onboarded'])->group(function () {

    // Dashboard générique (dispatch selon rôle)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dashboards spécialisés
    // Route::get('/admin/dashboard',       [DashboardController::class, 'admin'])->name('dashboard.admin')->middleware('role:admin');
    // Route::get('/rh/dashboard',          [DashboardController::class, 'rh'])->name('dashboard.rh')->middleware('role:rh');
    // Route::get('/superviseur/dashboard', [DashboardController::class, 'superviseur'])->name('dashboard.superviseur')->middleware('role:superviseur');
    // Route::get('/n1/dashboard',          [DashboardController::class, 'n1'])->name('dashboard.n1')->middleware('role:n1');
    // Route::get('/agent/dashboard',       [DashboardController::class, 'agent'])->name('dashboard.agent')->middleware('role:agent');

    // Consultation du Code de Déontologie
    Route::get('/documents/code-deontologie', [OnboardingController::class, 'consulterDeontologie'])->name('codeDeontologie');

    // Accueil général
    Route::get('/home', [HomeController::class, 'index'])->name('home');
});


/*
|==========================================================================
| E. ESPACE COLLABORATEUR (AUTH)
|==========================================================================
*/

Route::middleware('auth')->group(function () {

    /*
    |----------------------------------------------------------------------
    | E.1 — Profil utilisateur
    |----------------------------------------------------------------------
    */
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |----------------------------------------------------------------------
    | E.2 — Agents (espace agent connecté)
    |----------------------------------------------------------------------
    */
    Route::get('/nouvel-agent',    [AgentController::class, 'create'])->name('nouvel_agent');
    Route::get('/agents',          [AgentController::class, 'listeAgents'])->name('list_agents');
    Route::get('/ma-fiche-agent',  [AgentController::class, 'afficheFicheAgent'])->name('ficheAgent');
    Route::put('/agents/{agent}/update-photo', [AgentController::class, 'updatePhoto'])->name('agents.update_photo');
    Route::put('/agents/{agent}', [AgentController::class, 'update'])->name('agents.update');

    Route::get('/envoi-mail-test', [AgentController::class, 'testEnvoiMail'])->name('testEnvoiMail');

    /*
    |----------------------------------------------------------------------
    | E.3 — Annuaire & fiches publiques
    |----------------------------------------------------------------------
    */
    Route::get('/annuaire',                 [DashboardController::class, 'annuaire'])->name('agents.annuaire');
    Route::get('/agents/{agent}/fiche',     [DashboardController::class, 'fichePublique'])->name('agents.fiche');

    /*
    |----------------------------------------------------------------------
    | E.4 — Mes demandes RH
    |----------------------------------------------------------------------
    | ⚠️ Route "pieces/{uuid}/download" AVANT "/{uuid}"
    */
    Route::prefix('mes-demandes-rh')->name('mes-demandes-rh.')->group(function () {
        Route::get('/',           [DemandeRhController::class, 'index'])->name('index');
        Route::get('/liste-demandes', [DemandeRhController::class, 'liste_demandes_RhV2'])->name('liste-demandes');
        Route::get('/create',     [DemandeRhController::class, 'create'])->name('create');
        Route::post('/',          [DemandeRhController::class, 'store'])->name('store');
        Route::get('/pieces/{uuid}/download', [DemandeRhController::class, 'downloadPieceJointe'])->name('pieces.download');
        Route::get('/details/{uuid}', [DemandeRhController::class, 'detailsDemande'])->name('details');
        Route::get('/{uuid}',     [DemandeRhController::class, 'show'])->name('show');
    });


    /*
    |----------------------------------------------------------------------
    | E.7 — Validation N+1 (manager)
    |----------------------------------------------------------------------
    */
    Route::prefix('conges/validation-n1')
        ->name('conges.validation-n1.')
        ->controller(ValidationN1Controller::class)
        ->group(function () {
            Route::get('/',                    'index')->name('index');
            Route::get('/{demande}',           'show')->name('show');
            Route::patch('/{demande}/valider', 'valider')->name('valider');
            Route::patch('/{demande}/rejeter', 'rejeter')->name('rejeter');
        });

    /*


    /*
    |----------------------------------------------------------------------
    | E.5 — Mes congés
    |----------------------------------------------------------------------
    */
    Route::prefix('conges')->name('conges.')->controller(DemandeCongeController::class)->group(function () {
        Route::get('/',                    'index')->name('index');
        Route::get('/nouvelle',            'create')->name('create');
        Route::post('/',                   'store')->name('store');
        Route::get('/{demande}/modifier',  'edit')->name('edit');
        Route::put('/{demande}',           'update')->name('update');
        Route::patch('/{demande}/annuler', 'annuler')->name('annuler');
        Route::get('/{demande}',           'show')->name('show');
    });

    /*
    |----------------------------------------------------------------------
    | E.6 — Conflits d'intérêts (agent)
    |----------------------------------------------------------------------
    | ⚠️ Routes spécifiques AVANT la route dynamique
    */


    Route::middleware(['auth'])->prefix('conflits')->name('conflits.')->group(function () {
        // Liste + choix
        Route::get('/',                     [ConflitInteretController::class, 'index'])->name('index');
        Route::get('/nouvelle',             [ConflitInteretController::class, 'create'])->name('create');

        // AUTO
        Route::get('/auto/create',          [ConflitInteretController::class, 'createAuto'])->name('auto.create');
        Route::post('/auto/store',          [ConflitInteretController::class, 'storeAuto'])->name('storeAuto');

        // DEN
        Route::get('/denonciation/create',  [ConflitInteretController::class, 'createDenonciation'])->name('denonciation.create');
        Route::post('/denonciation/store',  [ConflitInteretController::class, 'storeDenonciation'])->name('storeDenonciation');

        // Détail / Édition / Mise à jour
        Route::get('/{declaration}',        [ConflitInteretController::class, 'show'])->name('show');
        Route::get('/{declaration}/edit',   [ConflitInteretController::class, 'edit'])->name('edit');
        Route::put('/{declaration}',        [ConflitInteretController::class, 'update'])->name('update');

        // PDF
        Route::get('/{declaration}/pdf',    [ConflitInteretController::class, 'accusePdf'])->name('accuse.pdf');
        Route::get('/{declaration}/declaration-pdf', [ConflitInteretController::class, 'declarationPdf'])->name('accuse.declarationPdf');
    });


    Route::get('/test-mail', function () {
        Mail::raw('Test', function ($m) {
            $m->to('vanessa.boga@yakoafricassur.com')->subject('Test');
        });
        return 'OK';
    });

    // Route::prefix('conflits-interets')
    //     ->name('conflits.')
    //     ->controller(ConflitInteretController::class)
    //     ->group(function () {
    //         Route::get('/',         'index')->name('index');
    //         Route::get('/accueil', 'accueilForm')->name('accueilForm');
    //         Route::get('/declarer', 'create')->name('create');
    //         Route::post('/declarer', 'store')->name('store');

    //         Route::get('/{declaration}/modifier', 'edit')->name('edit');
    //         Route::put('/{declaration}',                             'update')->name('update');
    //         Route::get('/{declaration}/accuse-reception',            'accusePreview')->name('accuse.preview');
    //         Route::get('/{declaration}/accuse-reception/download',   'accusePdf')->name('accuse.pdf');
    //         Route::get('/{declaration}', 'show')->name('show');

    //         // Soumissions

    //         Route::post('/auto/store',  'storeAuto')->name('storeAuto');
    //         Route::post('/denonciation/store',  'storeDenonciation')->name('storeDenonciation');
    //     });

    /*
    |----------------------------------------------------------------------
    | E.8 — Mon équipe (vue manager)
    |----------------------------------------------------------------------
    */
    Route::prefix('mon-equipe')
        ->name('conges.mon-equipe.')
        ->controller(CongeAdminController::class)
        ->group(function () {
            Route::get('/liste', 'indexEquipes')->name('liste');
            Route::get('/indexEquipes', 'monEquipes')->name('index');
            Route::get('/mon-equipe/organigramme', 'organigramme')->name('organigramme');

            Route::get('/mon-equipe/export/csv', 'exportCsv')->name('export.csv');
            Route::get('/mon-equipe/export/pdf', 'exportPdf')->name('export.pdf');
        });


    Route::middleware('auth')->prefix('organigramme')->name('organigramme.')->group(function () {
        Route::get('/',           [OrganigrammeController::class, 'monEquipe'])->name('moi');
        Route::get('/service',    [OrganigrammeController::class, 'monService'])->name('service');
        Route::get('/direction',  [OrganigrammeController::class, 'maDirection'])->name('direction');
    });

    /*
    |----------------------------------------------------------------------
    | E.9 — Actualités (consultation + actions)
    |----------------------------------------------------------------------
    */
    // Route::prefix('actualites')->name('actualites.')->group(function () {
    //     Route::get('/',                     [ActualiteController::class, 'index'])->name('index');
    //     Route::get('/{actualite}',          [ActualiteController::class, 'show'])->name('show');
    //     Route::get('/{actualite}/document', [ActualiteController::class, 'downloadDocument'])->name('document');
    //     Route::post('/{actualite}/like',    [ActualiteController::class, 'toggleLike'])->name('like');

    //     Route::post('/{actualite}/commentaires',         [ActualiteController::class, 'storeCommentaire'])->name('commentaires.store');
    //     Route::delete('/commentaires/{commentaire}',     [ActualiteController::class, 'destroyCommentaire'])->name('commentaires.destroy');

    //     // Création réservée RH / Admin / Direction
    //     Route::middleware('role:rh|admin|direction')->group(function () {
    //         Route::get('/create/nouvelle', [ActualiteController::class, 'create'])->name('create');
    //         Route::post('/',               [ActualiteController::class, 'store'])->name('store');
    //     });
    // });

    Route::prefix('actualites')->name('actualites.')->group(function () {


        Route::get('/',                     [ActualiteController::class, 'index'])->name('index');
        Route::get('/{actualite}',          [ActualiteController::class, 'show'])->name('show');
        Route::get('/{actualite}/document', [ActualiteController::class, 'downloadDocument'])->name('document');

        Route::middleware('role:rh|admin|direction')->group(function () {
            Route::get('/create/nouvelle', [ActualiteController::class, 'create'])->name('create');
            Route::post('/',               [ActualiteController::class, 'store'])->name('store');
        });

        // 🔒 Actions nécessitant une connexion
        Route::middleware('auth')->group(function () {
            Route::post('/{actualite}/like',             [ActualiteController::class, 'toggleLike'])->name('like');
            Route::post('/{actualite}/commentaires',     [ActualiteController::class, 'storeCommentaire'])->name('commentaires.store');
            Route::delete('/commentaires/{commentaire}', [ActualiteController::class, 'destroyCommentaire'])->name('commentaires.destroy');
        });
    });

    /*
    |----------------------------------------------------------------------
    | E.10 — Demandes de congés (page statique)
    |----------------------------------------------------------------------
    */
    Route::get('/demande-conges', fn() => view('pages.demande-conges'))->name('demande-conges');
});



/*
        |------------------------------------------------------------------
        | F.2 — Actions sur les demandes RH
        |------------------------------------------------------------------
        */
Route::prefix('demandes-rh')->name('demandes-rh.')->controller(DemandeRhController::class)->group(function () {
    Route::patch('/{demande}/prise-en-charge',     'priseEnCharge')->name('prise-en-charge');
    Route::patch('/{demande}/mettre-en-cours',     'mettreEnCours')->name('mettre-en-cours');
    Route::patch('/{demande}/demander-informations', 'demanderInformations')->name('demander-informations');
    Route::patch('/{demande}/valider',             'valider')->name('valider');
    Route::patch('/{demande}/rejeter',             'rejeter')->name('rejeter');
    Route::patch('/{demande}/cloturer',            'cloturer')->name('cloturer');
    Route::patch('/{demande}/affecter',            'affecter')->name('affecter');
    Route::post('/{demande}/commentaire',          'commentaire')->name('commentaire');
    Route::post('/{demande}/pieces',               'ajouterPieceJointe')->name('pieces.store');
});


/*
|==========================================================================
| F. ESPACE RH / ADMIN
|==========================================================================
*/

Route::middleware(['auth', 'role:rh|admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |------------------------------------------------------------------
        | F.1 — Demandes RH (back-office)
        |------------------------------------------------------------------
        | ⚠️ Route "/data" AVANT "/{demande}"
        */
        Route::prefix('demandes-rh')->name('demandes-rh.')->controller(DemandeRhController::class)->group(function () {
            Route::get('/',                   'index')->name('liste');
            Route::get('/data',               'dataTableDemandesRh')->name('data');
            Route::get('/pieces/{uuid}/downloadAdmin', 'downloadPieceJointeAdmin')->name('pieces.downloadAdmin');
            Route::get('/{demande}',          'detailDemande')->name('show');
        });



        /*
        |------------------------------------------------------------------
        | F.3 — Congés (administration)
        |------------------------------------------------------------------
        */
        Route::prefix('conges')->name('conges.')->controller(CongeAdminController::class)->group(function () {
            Route::get('/',                 'index')->name('index');
            Route::get('/soldes',           'soldes')->name('soldes');
            Route::patch('/soldes/{solde}', 'updateSolde')->name('soldes.update');
            Route::get('/{demande}',        'show')->name('show');
            Route::patch('/{demande}/valider', 'valider')->name('valider');
            Route::patch('/{demande}/rejeter', 'rejeter')->name('rejeter');
        });

        /*
        |------------------------------------------------------------------
        | F.4 — Conflits d'intérêts (admin)
        |------------------------------------------------------------------
        */
        // Route::prefix('conflits-interets')->name('conflits.')->controller(ConflitInteretAdminController2::class)->group(function () {
        //     Route::get('/',                       'index')->name('index');
        //     Route::get('/{declaration}',          'show')->name('show');
        //     Route::patch('/{declaration}/valider', 'valider')->name('valider');
        //     Route::patch('/{declaration}/rejeter', 'rejeter')->name('rejeter');
        // });

        // Route::middleware(['auth'])->prefix('admin/conflits')->name('admin.conflits.')->group(function () {
        //     Route::get('/',                    [ConflitInteretAdminController2::class, 'index'])->name('index');
        //     Route::get('/{declaration}',       [ConflitInteretAdminController2::class, 'show'])->name('show');

        //     // Actions
        //     Route::patch('/{declaration}/valider',  [ConflitInteretAdminController2::class, 'valider'])->name('valider');
        //     Route::patch('/{declaration}/rejeter',  [ConflitInteretAdminController2::class, 'rejeter'])->name('rejeter');

        //     // PDF
        //     Route::get('/{declaration}/accuse',      [ConflitInteretAdminController2::class, 'accusePdf'])->name('accuse.pdf');
        //     Route::get('/{declaration}/declaration', [ConflitInteretAdminController2::class, 'declarationPdf'])->name('declaration.pdf');
        // });


        // /*
        // |------------------------------------------------------------------
        // | F.5 — Campagnes de conflits d'intérêts
        // |------------------------------------------------------------------
        // */
        // Route::prefix('conflits-interets/campagnes')
        //     ->name('conflits.campagnes.')
        //     ->controller(ConflitsCampagneController::class)
        //     ->group(function () {
        //         Route::get('/',                     'index')->name('index');
        //         Route::get('/creer',                'create')->name('create');
        //         Route::post('/',                    'store')->name('store');
        //         Route::patch('/{campagne}/ouvrir',  'ouvrir')->name('ouvrir');
        //         Route::patch('/{campagne}/cloturer', 'cloturer')->name('cloturer');
        //         Route::get('/{campagne}',           'show')->name('show');
        //     });

        /*
|------------------------------------------------------------------
| F.4 — Conflits d'intérêts (Agent)
|------------------------------------------------------------------
*/
        Route::middleware(['auth'])->prefix('conflits-interets')->name('conflits.')
            ->controller(ConflitInteretController::class)->group(function () {
                Route::get('/',                       'index')->name('index');
                Route::get('/nouvelle',               'create')->name('create');
                Route::get('/auto/creer',             'createAuto')->name('auto.create');
                Route::post('/auto/store',            'storeAuto')->name('storeAuto');
                Route::get('/denonciation/creer',     'createDenonciation')->name('denonciation.create');
                Route::post('/denonciation/store',    'storeDenonciation')->name('storeDenonciation');
                Route::get('/{declaration}',          'show')->name('show');
                Route::get('/{declaration}/edit',     'edit')->name('edit');
                Route::put('/{declaration}',          'update')->name('update');
                Route::put('/auto/{declaration}/complete-honneur', 'completeHonneur')->name('auto.complete.honneur');
                Route::get('/{declaration}/accuse',   'accusePdf')->name('accuse.pdf');
                Route::get('/{declaration}/declaration', 'declarationPdf')->name('declaration.pdf');
            });

        /*
|------------------------------------------------------------------
| F.5 — Conflits d'intérêts (Admin / Conformité)
|------------------------------------------------------------------
*/
        Route::middleware(['auth'])->prefix('admin/conflits-interets')->name('admin.conflits.')
            ->controller(ConflitInteretAdminController2::class)->group(function () {

                // Liste + détail
                Route::get('/',                     'index')->name('index');
                Route::get('/{declaration}',        'show')->whereNumber('declaration')->name('show');

                // Actions sur une déclaration
                Route::patch('/{declaration}/valider', 'valider')->whereNumber('declaration')->name('valider');
                Route::patch('/{declaration}/rejeter', 'rejeter')->whereNumber('declaration')->name('rejeter');

                // PDF
                Route::get('/{declaration}/accuse',      'accusePdf')->whereNumber('declaration')->name('accuse.pdf');
                Route::get('/{declaration}/declaration', 'declarationPdf')->whereNumber('declaration')->name('declaration.pdf');
            });

        /*
|------------------------------------------------------------------
| F.6 — Campagnes de conflits d'intérêts
|------------------------------------------------------------------
*/
        Route::middleware(['auth'])->prefix('conflits-interets/campagnes')
            ->name('conflits.campagnes.')
            ->controller(ConflitsCampagneController::class)->group(function () {
                Route::get('/',                       'index')->name('index');
                Route::get('/creer',                  'create')->name('create');
                Route::post('/',                      'store')->name('store');
                Route::patch('/{campagne}/ouvrir',    'ouvrir')->name('ouvrir');
                Route::patch('/{campagne}/cloturer',  'cloturer')->name('cloturer');
                Route::get('/{campagne}',             'show')->name('show');
            });
    });


/*
|==========================================================================
| G. GESTION DES AGENTS (ADMIN)
|--------------------------------------------------------------------------
| ⚠️ Le Route::resource génère les noms automatiquement — NE PAS redéfinir
|    "agents.show" ailleurs dans ce groupe.
|==========================================================================
*/

Route::middleware('auth')
    ->prefix('admins')
    ->name('admins.')
    ->group(function () {

        // CRUD agents (sauf show, géré manuellement après)
        Route::resource('agents', AgentController::class)
            ->except(['show'])
            ->names('agents');

        // Routes spécifiques AVANT /{agent} implicite
        Route::get('/agents/{agent}',                [AgentController::class, 'show'])->name('agents.show');
        Route::get('/agents/{id}/resume',            [AgentController::class, 'resumetest'])->name('agents.resumetest');
        Route::put('/agents/{agent}/update-photo',   [AgentController::class, 'updatePhotoAdmin'])->name('agents.update_photo');
        Route::post('/agents/{agent}/habiliter',     [AgentController::class, 'habiliter'])->name('agents.habiliter');

        // Carrières
        Route::get('/carrieres',                     [ParametrageController::class, 'carrieres'])->name('carrieres');
        Route::post('/carrieres',                    [ParametrageController::class, 'updateCarriere'])->name('carrieres.update');
        Route::get('/carrieres/agent/{agentId}/info', [AgentController::class, 'infoParAgent'])->name('carrieres.agent.info');
    });


/*
|==========================================================================
| H. PARAMÉTRAGE (AUTH)
|--------------------------------------------------------------------------
| ⚠️ Routes statiques AVANT routes dynamiques ({key})
|==========================================================================
*/

Route::middleware('auth')
    ->prefix('parametres')
    ->name('parametres.')
    ->controller(ParametrageController::class)
    ->group(function () {

        // Page d'accueil paramétrage
        Route::get('/',      'index')->name('index');
        Route::get('/liste', 'index')->name('index.alt');

        /*
        |------------------------------------------------------------------
        | Directions
        |------------------------------------------------------------------
        */
        Route::prefix('directions')->group(function () {
            Route::get('/',       'getRetourneDirections')->name('directions');
            Route::post('/',      'storeDirection')->name('directions.store');
            Route::put('/{key}',  'modifierDirection')->name('modifierDirection');
            Route::delete('/{key}', 'supprimerDirection')->name('supprimerDirection');

            // Cascade : Direction → Départements
            Route::get('/{key}/departements', 'showDepartementsDirections')->name('direction.departements');
        });

        /*
        |------------------------------------------------------------------
        | Départements
        |------------------------------------------------------------------
        */
        Route::prefix('departements')->group(function () {
            Route::get('/',       'getRetourneDepartements')->name('departements');
            Route::post('/',      'storeDepartement')->name('departements.store');
            Route::put('/{key}',  'modifierDepartement')->name('modifierDepartement');

            // Cascade : Département → Services
            Route::get('/{key}/services', 'showServicesDepartements')->name('departement.services');
        });

        /*
        |------------------------------------------------------------------
        | Services
        |------------------------------------------------------------------
        */
        Route::prefix('services')->group(function () {
            Route::get('/',       'getRetourneServices')->name('services');
            Route::post('/',      'storeService')->name('services.store');
            Route::put('/{key}',  'modifierService')->name('modifierService');

            // Cascade : Service → Agents
            Route::get('/{key}/agents', 'showAgentsServices')->name('service.agents');
        });

        /*
        |------------------------------------------------------------------
        | Postes
        |------------------------------------------------------------------
        */
        Route::prefix('postes')->group(function () {
            Route::get('/',       'getRetournePostes')->name('postes');
            Route::post('/',      'storePoste')->name('postes.store');
            Route::put('/{key}',  'modifierPoste')->name('modifierPoste');

            // Cascade : Poste → Départements
            Route::get('/{key}/departements', 'showPostesDepartements')->name('poste.agents');
        });

        /*
        |------------------------------------------------------------------
        | Habilitations
        |------------------------------------------------------------------
        */
        Route::post('/habilitations', 'storeHabilitation')->name('habilitations.store');

        /*
        |------------------------------------------------------------------
        | Modules
        |------------------------------------------------------------------
        */
        Route::prefix('modules')->name('modules.')->controller(ModuleController::class)->group(function () {
            Route::get('/',        'index')->name('index');
            Route::post('/',       'store')->name('store');
            Route::put('/{id}',    'update')->name('update');
        });
    });


/*
|==========================================================================
| I. BAROMÈTRE SOCIAL
|==========================================================================
*/

Route::prefix('barometre')->name('barometre.')->group(function () {

    // Espace public / agent
    Route::get('/',             [BarometreController::class, 'index'])->name('index');
    Route::get('/questionnaire', [BarometreController::class, 'questionnaire'])->name('questionnaire');
    Route::post('/submit',      [BarometreController::class, 'store'])->name('submit');

    // Espace admin baromètre (auth spécifique via middleware)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/login',   [BarometreAdminController::class, 'showLogin'])->name('login');
        Route::post('/login',  [BarometreAdminController::class, 'login'])->name('login.attempt');
        Route::post('/logout', [BarometreAdminController::class, 'logout'])->name('logout');

        Route::middleware('barometre.admin')->group(function () {
            Route::get('/dashboard',            [BarometreAdminController::class, 'dashboard'])->name('dashboard');
            Route::get('/api/responses',        [BarometreAdminController::class, 'apiResponses'])->name('api.responses');
            Route::get('/export/json',          [BarometreAdminController::class, 'exportJson'])->name('export.json');
        });
    });
});


/*
|==========================================================================
| J. ROUTES TECHNIQUES / DEBUG
|--------------------------------------------------------------------------
| ⚠️ À SUPPRIMER EN PRODUCTION
|==========================================================================
*/

Route::middleware('auth')->group(function () {
    Route::get('/statistiques/demandes/agent', [DemandeRhController::class, 'statistiquesAgentParId2'])->name('agent.statistiques');
    Route::get('/demo-jm',                     [DemandeRhController::class, 'dataTableDemandesRh']);
    Route::get('test/donne_role',              [AgentController::class, 'donne_role'])->name('donne_role');
});
