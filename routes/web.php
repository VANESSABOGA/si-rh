<?php

use App\Http\Controllers\ActualiteController;
use App\Http\Controllers\Admin\BarometreAdminController;
use App\Http\Controllers\Admin\CongeAdminController;
use App\Http\Controllers\Admin\CongeCalendrierController;
use App\Http\Controllers\Admin\Evaluation\CampagneController as EvalCampagneController;
use App\Http\Controllers\Admin\Evaluation\FicheAdminController as EvalFicheAdminController;
use App\Http\Controllers\Evaluation\FicheController as EvalFicheController;
use App\Http\Controllers\Admin\Evaluation\ParametreController as EvalParametreController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisteredAgentController;
use App\Http\Controllers\BarometreController;
use App\Http\Controllers\ConflitInteretAdminController2;
use App\Http\Controllers\ConflitInteretController;
use App\Http\Controllers\ConflitsCampagneController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandeCongeController;
use App\Http\Controllers\DemandeCongePdfController;
use App\Http\Controllers\DemandeRhController;
use App\Http\Controllers\DocumentRHController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PushAbonnementController;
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
| RÈGLES D'OR :
|   1. Auth d'abord (auth.php)
|   2. Public
|   3. Guest (register)
|   4. Auth + onboarding
|   5. Dashboards
|   6. Espace collaborateur (auth)
|   7. Espace admin (auth + role)
|   8. Techniques
|
| DANS CHAQUE GROUPE :
|   → Routes statiques AVANT routes dynamiques
|   → Le plus spécifique AVANT le plus générique
|
*/

require __DIR__ . '/auth.php';


/*
|==========================================================================
| A. PUBLIC
|==========================================================================
*/

Route::get('/', fn() => view('welcome'))->name('accueil');
// Route::get('/', fn() => view('404'))->name('accueil');
Route::get('/404', fn() => view('404'))->name('404');

Route::get('/qui-sommes-nous',         [OnboardingController::class, 'quiSommesNous'])->name('qui-sommes-nous');
Route::get('/presentation-directions', [ParametrageController::class, 'presentationDirections'])->name('presentation-directions');
Route::get('/directions/{code}',       [ParametrageController::class, 'getAllDirectionPrametrer'])->name('getAllDirectionPrametrer.show');

Route::get('/contact',  [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Bibliothèque documentaire
Route::prefix('bibliotheque')->name('bibliotheque.')->group(function () {
    Route::get('/', [DocumentRHController::class, 'index'])->name('index');
});

Route::prefix('documents')->name('documents.')->group(function () {
    Route::get('/test',                        [DocumentRHController::class, 'index'])->name('index');
    Route::get('/consulter/{slug}',            [DocumentRHController::class, 'show'])->name('show');
    Route::get('/consulter/{slug}/fichier',    [DocumentRHController::class, 'fichier'])->name('fichier');
    Route::get('/consulter/{slug}/telecharger', [DocumentRHController::class, 'telecharger'])->name('telecharger');
});

Route::get('/NouvelArrivant', [DocumentRHController::class, 'nouvelleArrivant'])->name('NouvelArrivant');


// Coffre-fort personnel de l'agent (documents RH)
Route::middleware('auth')->prefix('coffreAgent')->name('coffre.agent.')->group(function () {
    Route::get('/coffre',                     [DocumentRHController::class, 'coffreAgent'])->name('coffre');
    Route::get('/coffre/{document}',          [DocumentRHController::class, 'showDocument'])->name('coffre.show')->whereNumber('document');
    Route::get('/coffre/{document}/download', [DocumentRHController::class, 'downloadDocument'])->name('coffre.download')->whereNumber('document');
});


/*
|==========================================================================
| B. INSCRIPTION AGENT (GUEST)
|==========================================================================
*/

Route::middleware('guest')->prefix('register')->name('register.')->group(function () {
    Route::get('/',              [RegisteredAgentController::class, 'create'])->name('create');
    Route::post('/code',         [RegisteredAgentController::class, 'envoyerCode'])->name('send');

    Route::get('/verification',  [RegisteredAgentController::class, 'afficherVerification'])->name('verify');
    Route::post('/verification', [RegisteredAgentController::class, 'verifierCode'])
        ->middleware('throttle:10,1')->name('verify.submit');
    Route::post('/renvoyer',     [RegisteredAgentController::class, 'renvoyerCode'])
        ->middleware('throttle:3,1')->name('resend');

    Route::get('/compte',  [RegisteredAgentController::class, 'afficherCompte'])->name('account');
    Route::post('/compte', [RegisteredAgentController::class, 'store'])->name('account.store');
});

// URL courte "/register" (l'inscription Breeze est désactivée dans auth.php)
Route::middleware('guest')->get('register', [RegisteredAgentController::class, 'create'])->name('register');

Route::get('/mot-de-passe-oublie', [PasswordController::class, 'showForgotForm'])->name('password.request');
/*
|==========================================================================
| C. ONBOARDING (AUTH)
|==========================================================================
*/

Route::middleware('auth')
    ->prefix('onboarding')
    ->name('onboarding.')
    ->group(function () {

        Route::get('/profil',  [OnboardingController::class, 'showProfil'])->name('profil');
        Route::post('/profil', [OnboardingController::class, 'updateProfil'])->name('profil.update');

        // Statiques AVANT dynamiques
        Route::get('/deontologie/verify',  [OnboardingController::class, 'showVerify'])->name('deontologie.verify.show');
        Route::post('/deontologie/verify', [OnboardingController::class, 'verify'])->name('deontologie.verify.submit');
        Route::post('/deontologie/resend', [OnboardingController::class, 'resend'])->name('deontologie.resend');

        Route::get('/deontologie',  [OnboardingController::class, 'showDeontologie'])->name('deontologie');
        Route::post('/deontologie', [OnboardingController::class, 'sign'])->name('deontologie.sign');

        Route::get('/bienvenue', [OnboardingController::class, 'bienvenue'])->name('bienvenue');
    });


/*
|==========================================================================
| D. DASHBOARDS (AUTH + VERIFIED + ONBOARDED)
|==========================================================================
*/

Route::middleware(['auth', 'verified', 'agent.onboarded'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home',      [HomeController::class, 'index'])->name('home');
    Route::get('/documents/code-deontologie', [OnboardingController::class, 'consulterDeontologie'])->name('codeDeontologie');
});


/*
|==========================================================================
| E. ESPACE COLLABORATEUR (AUTH)
|==========================================================================
*/

Route::middleware('auth')->group(function () {

    /*
    |----------------------------------------------------------------------
    | E.1 — Profil
    |----------------------------------------------------------------------
    */
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/',    [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/',  [ProfileController::class, 'update'])->name('update');
    });

    /*
    |----------------------------------------------------------------------
    | E.2 — Agents (espace agent connecté)
    |----------------------------------------------------------------------
    */
    // Ma fiche (self-service)
    Route::get('/ma-fiche-agent', [AgentController::class, 'afficheFicheAgent'])->name('ficheAgent');

    // Mise à jour de sa propre fiche / photo (contrôle propriétaire ou RH dans le contrôleur)
    Route::put('/agents/{agent}/update-photo', [AgentController::class, 'updatePhoto'])->name('agents.update_photo')->whereNumber('agent');
    Route::put('/agents/{agent}',              [AgentController::class, 'update'])->name('agents.update')->whereNumber('agent');

    // Gestion des agents : RH / administrateur uniquement
    Route::middleware('role:rh|admin')->group(function () {
        Route::get('/nouvel-agent',    [AgentController::class, 'create'])->name('nouvel_agent');
        Route::get('/nouvel-agent/hierarchie', [AgentController::class, 'hierarchieProposee'])->name('nouvel_agent.hierarchie');
        Route::get('/agents',          [AgentController::class, 'listeAgents'])->name('list_agents');
        Route::get('/envoi-mail-test', [AgentController::class, 'testEnvoiMail'])->name('testEnvoiMail');
    });

    // Fiche d'un agent : RH, son N+1 ou lui-même (contrôlé dans AgentController::show)
    Route::get('/agents/{agent}', [AgentController::class, 'show'])->name('admins.agents.show')->whereNumber('agent');

    /*
    |----------------------------------------------------------------------
    | E.3 — Annuaire
    |----------------------------------------------------------------------
    */
    Route::get('/annuaire',             [DashboardController::class, 'annuaire'])->name('agents.annuaire');
    Route::get('/agents/{agent}/fiche', [DashboardController::class, 'fichePublique'])->name('agents.fiche')->whereNumber('agent');

    /*
    |----------------------------------------------------------------------
    | E.4 — Mes demandes RH
    | "pieces/{uuid}/download" et "details/{uuid}" AVANT "/{uuid}"
    |----------------------------------------------------------------------
    */
    Route::prefix('mes-demandes-rh')->name('mes-demandes-rh.')->controller(DemandeRhController::class)->group(function () {
        Route::get('/',                         'index')->name('index');
        Route::get('/liste-demandes',           'liste_demandes_RhV2')->name('liste-demandes')->middleware('role:rh|admin');
        Route::get('/create',                   'create')->name('create');
        Route::post('/',                        'store')->name('store');
        Route::get('/pieces/{uuid}/download',   'downloadPieceJointe')->name('pieces.download');
        Route::get('/details/{uuid}',           'detailsDemande')->name('details');
        Route::get('/{uuid}',                   'show')->name('show');
    });

    /*
    |----------------------------------------------------------------------
    | E.5 — Validation N+1 (manager)
    | Déclarée AVANT "conges/{demande}", sinon "validation-n1" est pris
    | pour un identifiant de demande (erreur 404).
    | Le contrôle "suis-je le N+1 du demandeur ?" est fait par DemandeCongePolicy.
    |----------------------------------------------------------------------
    */
    Route::prefix('conges/validation-n1')
        ->name('conges.validation-n1.')
        ->controller(ValidationN1Controller::class)
        ->group(function () {
            Route::get('/',                    'index')->name('index');
            Route::get('/{demande}',           'show')->name('show')->whereNumber('demande');
            Route::patch('/{demande}/valider', 'valider')->name('valider')->whereNumber('demande');
            Route::patch('/{demande}/rejeter', 'rejeter')->name('rejeter')->whereNumber('demande');
        });

    /*
    |----------------------------------------------------------------------
    | E.6 — Mes congés
    |----------------------------------------------------------------------
    */
    // Fiche PDF d'une demande validée (N+1 + RH) : demandeur, N+1, RH (contrôle dans DemandeCongePolicy::telechargerPdf)
    Route::get('/conges/{demande}/pdf', DemandeCongePdfController::class)->name('conges.pdf')->whereNumber('demande');

    Route::prefix('conges')->name('conges.')->controller(DemandeCongeController::class)->group(function () {
        Route::get('/',                    'index')->name('index');
        Route::get('/nouvelle',            'create')->name('create');
        Route::post('/',                   'store')->name('store');
        Route::get('/{demande}/modifier',  'edit')->name('edit')->whereNumber('demande');
        Route::put('/{demande}',           'update')->name('update')->whereNumber('demande');
        Route::patch('/{demande}/annuler', 'annuler')->name('annuler')->whereNumber('demande');
        Route::get('/{demande}',           'show')->name('show')->whereNumber('demande');
    });

    /*
    |----------------------------------------------------------------------
    | E.6 bis — Objectifs & évaluation (collaborateur, N+1, lecture RH)
    | Les droits fins sont contrôlés par App\Services\Evaluation\FicheAcces.
    |----------------------------------------------------------------------
    */
    Route::prefix('evaluations')->name('evaluations.')->controller(EvalFicheController::class)->group(function () {
        Route::get('/mes-objectifs',                               'mesObjectifs')->name('mes-objectifs');
        Route::get('/equipe',                                      'equipe')->name('equipe');
        Route::get('/fiches/{fiche}',                              'show')->name('fiches.show')->whereNumber('fiche');
        Route::post('/fiches/{fiche}/objectifs',                   'storeObjectif')->name('fiches.objectifs.store')->whereNumber('fiche');
        Route::put('/fiches/{fiche}/objectifs/{objectif}',         'updateObjectif')->name('fiches.objectifs.update')->whereNumber(['fiche', 'objectif']);
        Route::delete('/fiches/{fiche}/objectifs/{objectif}',      'destroyObjectif')->name('fiches.objectifs.destroy')->whereNumber(['fiche', 'objectif']);
        Route::post('/fiches/{fiche}/soumettre',                   'soumettre')->name('fiches.soumettre')->whereNumber('fiche');
        Route::post('/fiches/{fiche}/valider',                     'valider')->name('fiches.valider')->whereNumber('fiche');
        Route::post('/fiches/{fiche}/renvoyer',                    'renvoyer')->name('fiches.renvoyer')->whereNumber('fiche');
        Route::put('/fiches/{fiche}/autoevaluation',               'autoevaluation')->name('fiches.autoevaluation')->whereNumber('fiche');
        Route::put('/fiches/{fiche}/evaluation-n1',                'evaluationN1')->name('fiches.evaluation-n1')->whereNumber('fiche');
        Route::get('/fiches/{fiche}/objectifs/{objectif}/piece',   'piece')->name('fiches.piece')->whereNumber(['fiche', 'objectif']);
    });

    /*
    |----------------------------------------------------------------------
    | E.7 — Mon équipe
    |----------------------------------------------------------------------
    */
    Route::prefix('mon-equipe')
        ->name('conges.mon-equipe.')
        ->controller(CongeAdminController::class)
        ->group(function () {
            Route::get('/liste',                  'monEquipes')->name('liste');
            Route::get('/indexEquipes',           'monEquipes')->name('index');
            Route::get('/mon-equipe/organigramme', 'organigramme')->name('organigramme');
            Route::get('/mon-equipe/export/csv',  'exportCsv')->name('export.csv');
            Route::get('/mon-equipe/export/pdf',  'exportPdf')->name('export.pdf');
        });

    /*
    |----------------------------------------------------------------------
    | E.8 — Organigramme
    |----------------------------------------------------------------------
    */
    Route::prefix('organigramme')->name('organigramme.')->controller(OrganigrammeController::class)->group(function () {
        Route::get('/',          'monEquipe')->name('moi');
        Route::get('/service',   'monService')->name('service');
        Route::get('/direction', 'maDirection')->name('direction');
    });

    /*
    |----------------------------------------------------------------------
    | E.9 — Conflits d'intérêts (agent)
    | Statiques AVANT /{declaration}
    |----------------------------------------------------------------------
    */

    Route::prefix('conflits')->name('conflits.')->controller(ConflitInteretController::class)->group(function () {
        Route::get('/',        'index')->name('index');
        Route::get('/nouvelle', 'create')->name('create');

        // Auto
        Route::get('/auto/create',  'createAuto')->name('auto.create');
        Route::post('/store',       'storeAuto')->name('store');      // ancien nom, encore utilisé par certaines vues
        Route::post('/auto/store',  'storeAuto')->name('storeAuto');
        Route::put('/auto/{declaration}/complete-honneur', 'completeHonneur')->name('auto.complete.honneur');

        // Dénonciation
        Route::get('/denonciation/create',  'createDenonciation')->name('denonciation.create');
        Route::post('/denonciation/store',  'storeDenonciation')->name('storeDenonciation');

        // PDF (avant /{declaration})
        Route::get('/{declaration}/pdf',             'accusePdf')->name('accuse.pdf');
        Route::get('/{declaration}/declaration-pdf', 'declarationPdf')->name('accuse.declarationPdf');

        // Détail / édition / mise à jour
        Route::get('/{declaration}/edit', 'edit')->name('edit');
        Route::put('/{declaration}',      'update')->name('update');
        Route::get('/{declaration}',      'show')->name('show');
    });

    /*
    |----------------------------------------------------------------------
    | E.10 — Actualités
    | Routes statiques ("create") AVANT /{actualite}
    |----------------------------------------------------------------------
    */
    Route::prefix('actualites')->name('actualites.')->controller(ActualiteController::class)->group(function () {

        // Statiques (avec rôle)
        Route::middleware('role:rh|admin|direction')->group(function () {
            Route::get('/create/nouvelle', 'create')->name('create');
            Route::post('/',               'store')->name('store');
        });

        // Détail statique d'un sous-chemin
        Route::delete('/commentaires/{commentaire}', 'destroyCommentaire')->name('commentaires.destroy');

        // Actions sur une actualité (statiques)
        Route::post('/{actualite}/like',         'toggleLike')->name('like');
        Route::post('/{actualite}/commentaires', 'storeCommentaire')->name('commentaires.store');

        // Listes et détails
        Route::get('/',                     'index')->name('index');
        Route::get('/{actualite}',          'show')->name('show');
        Route::get('/{actualite}/document', 'downloadDocument')->name('document');
    });

    /*
    |----------------------------------------------------------------------
    | E.11 — Actions sur les demandes RH
    |----------------------------------------------------------------------
    */
    Route::prefix('demandes-rh')->name('demandes-rh.')->controller(DemandeRhController::class)->group(function () {
        // Le collaborateur peut commenter sa propre demande (contrôle dans le contrôleur)
        Route::post('/{demande}/commentaire', 'commentaire')->name('commentaire');

        // Traitement : RH / administrateur uniquement
        Route::middleware('role:rh|admin')->group(function () {
            Route::patch('/{demande}/prise-en-charge',       'priseEnCharge')->name('prise-en-charge');
            Route::patch('/{demande}/mettre-en-cours',       'mettreEnCours')->name('mettre-en-cours');
            Route::patch('/{demande}/demander-informations', 'demanderInformations')->name('demander-informations');
            Route::patch('/{demande}/valider',               'valider')->name('valider');
            Route::patch('/{demande}/rejeter',               'rejeter')->name('rejeter');
            Route::patch('/{demande}/cloturer',              'cloturer')->name('cloturer');
            Route::patch('/{demande}/affecter',              'affecter')->name('affecter');
            Route::post('/{demande}/pieces',                 'ajouterPieceJointe')->name('pieces.store');
        });
    });
});


/*
|==========================================================================
| F. ESPACE RH / ADMIN (AUTH + ROLE)
|==========================================================================
*/

Route::middleware(['auth', 'role:rh|admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |------------------------------------------------------------------
        | F.1 — Demandes RH (back-office)
        | "/data" et "/pieces/..." AVANT "/{demande}"
        |------------------------------------------------------------------
        */
        Route::prefix('demandes-rh')->name('demandes-rh.')->controller(DemandeRhController::class)->group(function () {
            Route::get('/',  'liste_demandes_RhV2')->name('liste');
            Route::get('/data', 'dataTableDemandesRh')->name('data');
            Route::get('/pieces/{uuid}/downloadAdmin', 'downloadPieceJointeAdmin')->name('pieces.downloadAdmin');
            Route::get('/{demande}', 'detailDemande')->name('show');
        });

        /*
        |------------------------------------------------------------------
        | F.2 — Congés (administration)
        | "/calendrier" et "/soldes" AVANT "/{demande}"
        |------------------------------------------------------------------
        */
        Route::prefix('conges')->name('conges.')->controller(CongeAdminController::class)->group(function () {
            Route::get('/',                    'index')->name('index');
            Route::get('/calendrier',          [CongeCalendrierController::class, 'index'])->name('calendrier');
            Route::get('/calendrier/evenements', [CongeCalendrierController::class, 'evenements'])->name('calendrier.evenements');
            Route::get('/soldes',              'soldes')->name('soldes');
            Route::patch('/soldes/{solde}',    'updateSolde')->name('soldes.update');
            Route::get('/{demande}',           'show')->name('show');
            Route::patch('/{demande}/valider', 'valider')->name('valider');
            Route::patch('/{demande}/rejeter', 'rejeter')->name('rejeter');
        });

        /*
        |------------------------------------------------------------------
        | F.2 bis — Objectifs & Évaluation : paramètres et campagnes (lot 1)
        |------------------------------------------------------------------
        */
        Route::prefix('evaluations')->name('evaluations.')->group(function () {
            Route::controller(EvalParametreController::class)->prefix('parametres')->name('parametres.')->group(function () {
                Route::get('/',                         'index')->name('index');
                Route::put('/generaux',                 'updateParametres')->name('generaux');
                Route::put('/dimensions',               'updateDimensions')->name('dimensions');
                Route::put('/sous-dimensions',          'updateSousDimensions')->name('sous-dimensions');
                Route::post('/sous-dimensions',         'storeSousDimension')->name('sous-dimensions.store');
                Route::put('/bareme',                   'updateBareme')->name('bareme');
                Route::put('/tranches',                 'updateTranches')->name('tranches');
                Route::post('/axes',                    'storeAxe')->name('axes.store');
                Route::put('/axes/{axe}',               'updateAxe')->name('axes.update');
                Route::delete('/axes/{axe}',            'destroyAxe')->name('axes.destroy');
                Route::put('/objectifs-imposes/{objectif}', 'updateObjectifImpose')->name('imposes.update');
            });

            Route::post('/campagnes/{campagne}/ouvrir',   [EvalCampagneController::class, 'ouvrir'])->name('campagnes.ouvrir');
            Route::post('/campagnes/{campagne}/cloturer', [EvalCampagneController::class, 'cloturer'])->name('campagnes.cloturer');
            Route::resource('campagnes', EvalCampagneController::class)->except([]);

            // Suivi des fiches d'objectifs (lot 2)
            Route::get('/campagnes/{campagne}/fiches',          [EvalFicheAdminController::class, 'index'])->name('fiches.index');
            Route::post('/campagnes/{campagne}/fiches/generer', [EvalFicheAdminController::class, 'generer'])->name('fiches.generer');
            Route::post('/campagnes/{campagne}/ouvrir-evaluation', [EvalFicheAdminController::class, 'ouvrirEvaluation'])->name('campagnes.ouvrir-evaluation');
            Route::put('/fiches/{fiche}/evaluateur',            [EvalFicheAdminController::class, 'evaluateur'])->name('fiches.evaluateur');
            Route::post('/fiches/{fiche}/rouvrir',              [EvalFicheAdminController::class, 'rouvrir'])->name('fiches.rouvrir');
        });

    });


/*
|==========================================================================
| F bis. CONFORMITÉ — back-office (RH, admin, conformité)
|==========================================================================
*/

Route::middleware(['auth', 'role:rh|admin|conformite'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        /*
        |------------------------------------------------------------------
        | F.3 — Campagnes de conflits (AVANT F.4 !)
        |------------------------------------------------------------------
        */
        Route::prefix('conflits-interets/campagnes')
            ->name('conflits.campagnes.')
            ->controller(ConflitsCampagneController::class)
            ->group(function () {
                Route::get('/',  'index')->name('index');
                Route::get('/creer',                  'create')->name('create');
                Route::post('/',                      'store')->name('store');
                Route::patch('/{campagne}/ouvrir',    'ouvrir')->name('ouvrir');
                Route::patch('/{campagne}/cloturer',  'cloturer')->name('cloturer');
                Route::get('/{campagne}',             'show')->name('show');
            });

        /*
        |------------------------------------------------------------------
        | F.4 — Conflits d'intérêts (admin)
        | Routes spécifiques AVANT "/{declaration}"
        |------------------------------------------------------------------
        */
        Route::prefix('conflits-interets')->name('conflits.')->controller(ConflitInteretAdminController2::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/export-pdf', 'exportPdf')->name('export.pdf');

            // PDF : mêmes documents que côté déclarant (accès RH/admin contrôlé par authorizeAccess)
            Route::get('/{declaration}/accuse',      [ConflitInteretController::class, 'accusePdf'])->name('accuse.pdf');
            Route::get('/{declaration}/declaration', [ConflitInteretController::class, 'declarationPdf'])->name('declaration.pdf');

            // Actions
            Route::patch('/{declaration}/valider', 'valider')->name('valider');
            Route::patch('/{declaration}/rejeter', 'rejeter')->name('rejeter');

            // Détail
            Route::get('/{declaration}', 'show')->name('show');
        });
    });


/*
|==========================================================================
| G. GESTION DES AGENTS (RH / ADMIN)
|==========================================================================
*/

Route::middleware(['auth', 'role:rh|admin'])->prefix('admins')->name('admins.')->group(function () {

        Route::get('/agents/{id}/resume', [AgentController::class, 'resumetest'])->name('agents.resumetest')->whereNumber('id');

        // CRUD (la modification passe par la fenêtre "Modifier" de la fiche : pas de page "edit")
        Route::resource('agents', AgentController::class)->except(['show', 'edit'])->names('agents');

        Route::get('/agents/{agent}', [AgentController::class, 'show'])->name('agents.show')->whereNumber('agent');

        // Autres actions sur agent
        Route::put('/agents/{agent}/update-photo', [AgentController::class, 'updatePhotoAdmin'])->name('agents.update_photo');
        Route::post('/agents/{agent}/habiliter',   [AgentController::class, 'habiliter'])->name('agents.habiliter');
        Route::post('/agents/roles',               [AgentController::class, 'donne_role'])->name('donne_role');

        // Carrières
        Route::get('/carrieres', [ParametrageController::class, 'carrieres'])->name('carrieres');
        Route::post('/carrieres', [ParametrageController::class, 'updateCarriere'])->name('carrieres.update');
        Route::get('/carrieres/agent/{agentId}/info', [AgentController::class, 'infoParAgent'])->name('carrieres.agent.info');
    });


/*
|==========================================================================
| H. PARAMÉTRAGE (RH / ADMIN)
|==========================================================================
*/

Route::middleware(['auth', 'role:rh|admin'])
    ->prefix('parametres')
    ->name('parametres.')
    ->controller(ParametrageController::class)
    ->group(function () {

        Route::get('/',      'index')->name('index');
        Route::get('/liste', 'index')->name('index.alt');

        // Directions
        Route::prefix('directions')->group(function () {
            Route::get('/',      'getRetourneDirections')->name('directions');
            Route::post('/',     'storeDirection')->name('directions.store');
            Route::get('/{key}/departements', 'showDepartementsDirections')->name('direction.departements');
            Route::put('/{key}',    'modifierDirection')->name('modifierDirection');
            Route::delete('/{key}', 'supprimerDirection')->name('supprimerDirection');
        });

        // Départements
        Route::prefix('departements')->group(function () {
            Route::get('/',      'getRetourneDepartements')->name('departements');
            Route::post('/',     'storeDepartement')->name('departements.store');
            Route::get('/{key}/services', 'showServicesDepartements')->name('departement.services');
            Route::put('/{key}', 'modifierDepartement')->name('modifierDepartement');
        });

        // Services
        Route::prefix('services')->group(function () {
            Route::get('/',      'getRetourneServices')->name('services');
            Route::post('/',     'storeService')->name('services.store');
            Route::get('/{key}/agents', 'showAgentsServices')->name('service.agents');
            Route::put('/{key}', 'modifierService')->name('modifierService');
        });

        // Postes
        Route::prefix('postes')->group(function () {
            Route::get('/',      'getRetournePostes')->name('postes');
            Route::post('/',     'storePoste')->name('postes.store');
            Route::get('/{key}/departements', 'showPostesDepartements')->name('poste.agents');
            Route::put('/{key}', 'modifierPoste')->name('modifierPoste');
        });

        // Habilitations
        Route::post('/habilitations', 'storeHabilitation')->name('habilitations.store');

        // Modules
        Route::prefix('modules')->name('modules.')->controller(ModuleController::class)->group(function () {
            Route::get('/',     'index')->name('index');
            Route::post('/',    'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
        });
    });


/*
|==========================================================================
| I. BAROMÈTRE SOCIAL
|==========================================================================
*/

Route::prefix('barometre')->name('barometre.')->group(function () {

    Route::get('/',              [BarometreController::class, 'index'])->name('index');
    Route::get('/questionnaire', [BarometreController::class, 'questionnaire'])->name('questionnaire');
    Route::post('/submit',       [BarometreController::class, 'store'])->name('submit');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/login',   [BarometreAdminController::class, 'showLogin'])->name('login');
        Route::post('/login',  [BarometreAdminController::class, 'login'])->name('login.attempt');
        Route::post('/logout', [BarometreAdminController::class, 'logout'])->name('logout');

        Route::middleware('barometre.admin')->group(function () {
            Route::get('/dashboard',     [BarometreAdminController::class, 'dashboard'])->name('dashboard');
            Route::get('/api/responses', [BarometreAdminController::class, 'apiResponses'])->name('api.responses');
            Route::get('/export/json',   [BarometreAdminController::class, 'exportJson'])->name('export.json');
        });
    });
});


/*
|==========================================================================
| I. NOTIFICATIONS APPLICATIVES (AUTH)
|==========================================================================
| Routes statiques AVANT /{id}
*/

Route::middleware('auth')
    ->prefix('notifications')
    ->name('notifications.')
    ->controller(NotificationController::class)
    ->group(function () {
        Route::get('/',            'index')->name('index');
        Route::get('/resume',      'resume')->name('resume');
        Route::post('/tout-lire',  'toutLire')->name('tout-lire');

        // Notifications push (navigateur) sur l'appareil de l'utilisateur
        Route::post('/push',       [PushAbonnementController::class, 'store'])->name('push.abonner');
        Route::delete('/push',     [PushAbonnementController::class, 'destroy'])->name('push.desabonner');
        Route::post('/push/test',  [PushAbonnementController::class, 'test'])->name('push.test');

        Route::get('/{id}',        'lire')->name('lire');
        Route::delete('/{id}',     'supprimer')->name('supprimer');
    });


/*
|==========================================================================
| J. TECHNIQUES
|==========================================================================
| Les routes de test "/demo-jm" et "test/donne_role" (attribution de rôle
| en GET, sans contrôle) ont été supprimées.
*/

Route::middleware(['auth', 'role:rh|admin'])->group(function () {
    Route::get('/statistiques/demandes/agent', [DemandeRhController::class, 'statistiquesAgentParId2'])->name('agent.statistiques');

    // Test SMTP : envoie un email à l'utilisateur connecté (désactivé en production)
    Route::get('/test-mail', function () {
        abort_if(app()->environment('production'), 404);

        try {
            Mail::raw('Test d\'envoi SI-RH : la configuration SMTP fonctionne.', function ($m) {
                $m->to(auth()->user()->email)->subject('Test SI-RH');
            });
        } catch (\Throwable $e) {
            return response('Échec : ' . e($e->getMessage()), 500);
        }

        return 'OK — email envoyé à ' . e(auth()->user()->email);
    })->name('test-mail');
});
