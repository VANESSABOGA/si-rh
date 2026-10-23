<?php

use App\Http\Controllers\ActualiteController;
use App\Http\Controllers\Admin\BarometreAdminController;
use App\Http\Controllers\ConflitsCampagneController;
use App\Http\Controllers\Admin\CongeAdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\Auth\RegisteredAgentController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BarometreController;
use App\Http\Controllers\ConflitInteretAdminController2;
use App\Http\Controllers\ConflitInteretController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandeCongeController;
use App\Http\Controllers\DemandeRhController;
use App\Http\Controllers\DocumentRHController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ParametrageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ValidationN1Controller;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Onboarding forcé (1ère connexion / agents.verifier = 0)
|--------------------------------------------------------------------------
| Doit rester accessible même quand le middleware "agent.onboarded" bloque
| le reste de l'application (cf. sa liste ROUTES_EXCLUES). Seul "auth" est
| requis ici : un agent non vérifié ne doit pas être bloqué avant d'avoir
| pu se mettre à jour.
*/
Route::middleware('auth')->prefix('onboarding')->name('onboarding.')->group(function () {
    Route::get('/profil', [OnboardingController::class, 'showProfil'])->name('profil');
    Route::post('/profil', [OnboardingController::class, 'updateProfil'])->name('profil.update');
    Route::get('/deontologie', [OnboardingController::class, 'showDeontologie'])->name('deontologie');
    Route::post('/deontologie', [OnboardingController::class, 'sign'])->name('deontologie.sign');
    // Route::post('/deontologie', [OnboardingController::class, 'signDeontologie'])->name('deontologie.sign');
    Route::get('/bienvenue', [OnboardingController::class, 'bienvenue'])->name('bienvenue');

    Route::get('/deontologie/verify', [OnboardingController::class, 'showVerify'])->name('deontologie.verify.show');
    Route::post('/deontologie/verify', [OnboardingController::class, 'verify'])
        ->name('deontologie.verify.submit');

    // Renvoi du code
    Route::post('/deontologie/resend', [OnboardingController::class, 'resend'])
        ->name('deontologie.resend');
});

/*
|--------------------------------------------------------------------------
| Dashboards par rôle
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'agent.onboarded'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('dashboard.admin')->middleware('role:admin');
    Route::get('/rh/dashboard', [DashboardController::class, 'rh'])->name('dashboard.rh')->middleware('role:rh');
    Route::get('/superviseur/dashboard', [DashboardController::class, 'superviseur'])->name('dashboard.superviseur')->middleware('role:superviseur');
    Route::get('/n1/dashboard', [DashboardController::class, 'n1'])->name('dashboard.n1')->middleware('role:n1');
    Route::get('/agent/dashboard', [DashboardController::class, 'agent'])->name('dashboard.agent')->middleware('role:agent');

    // Consultation libre du Code de Déontologie (Mod. E - GED / Base Doc.)
    Route::get('/documents/code-deontologie', [OnboardingController::class, 'consulterDeontologie'])->name('codeDeontologie');
});


Route::put('/agents/{agent}', [AgentController::class, 'update'])->name('agents.update');
Route::put('/agents/{agent}/photo', [AgentController::class, 'updatePhoto'])->name('agents.update_photo');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update'); // si self-service
Route::get('/agents', [AgentController::class, 'list'])->name('list_agents');

////DASHBORD

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//     Route::get('/admin/dashboard',       [DashboardController::class, 'admin'])->name('dashboard.admin')->middleware('role:admin');
//     Route::get('/rh/dashboard',          [DashboardController::class, 'rh'])->name('dashboard.rh')->middleware('role:rh');
//     Route::get('/superviseur/dashboard', [DashboardController::class, 'superviseur'])->name('dashboard.superviseur')->middleware('role:superviseur');
//     Route::get('/n1/dashboard',          [DashboardController::class, 'n1'])->name('dashboard.n1')->middleware('role:n1');
//     Route::get('/agent/dashboard',       [DashboardController::class, 'agent'])->name('dashboard.agent')->middleware(['role:agent', 'agent.onboarded']);
// });

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


Route::get('/qui-sommes-nous', [OnboardingController::class, 'quiSommesNous'])->name('qui-sommes-nous');
Route::get('/presentation-directions', [ParametrageController::class, 'presentationDirections'])->name('presentation-directions');
Route::get('/directions/{code}', [ParametrageController::class, 'getAllDirectionPrametrer'])->name('getAllDirectionPrametrer.show');
Route::get('/bibliotheque', [DocumentRHController::class, 'index'])->name('bibliotheque.index');
Route::get('/NouvelArrivant', [DocumentRHController::class, 'nouvelleArrivant'])->name('NouvelArrivant');


Route::get('/documents/test', [DocumentRHController::class, 'index'])->name('documents.index');
Route::get('/documents/consulter/{slug}', [DocumentRHController::class, 'show'])->name('documents.show');
Route::get('/documents/consulter/{slug}/fichier', [DocumentRHController::class, 'fichier'])->name('documents.fichier');
Route::get('/documents/consulter/{slug}/telecharger', [DocumentRHController::class, 'telecharger'])->name('documents.telecharger');

/*
|--------------------------------------------------------------------------
| Profil utilisateur
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Demandes RH
|--------------------------------------------------------------------------
| Important : la route "pieces/{uuid}/download" doit rester déclarée
| avant "/{uuid}" pour éviter que le segment "pieces" ne soit capturé
| comme un uuid.
*/
// Route::middleware('auth')->prefix('mes-demandes-rh')->name('mes-demandes-rh.')->group(function () {
//     Route::get('/', [DemandeRhController::class, 'index'])->name('index');
//     Route::get('/liste-demandes', [DemandeRhController::class, 'liste_demandes_RhV2'])->name('liste-demandes');
//     Route::get('/create', [DemandeRhController::class, 'create'])->name('create');
//     Route::post('/', [DemandeRhController::class, 'store'])->name('store');
//     Route::get('/pieces/{uuid}/download', [DemandeRhController::class, 'downloadPieceJointe'])->name('pieces.download');
//     Route::get('/{uuid}', [DemandeRhController::class, 'show'])->name('show');


//     Route::get('/', [DemandeRhController::class, 'liste_demandes_RhV2'])->name('liste');
//     // Route::post('/', [DemandeRhController::class, 'store'])->name('enregistrement-demande.store');

//     // IMPORTANT : avant /{uuid}
//     // Route::get('/{uuid}', [DemandeRhController::class, 'show'])->name('detail-demande.show');
//     Route::get('/{uuid}', [DemandeRhController::class, 'show'])->name('detail-demande.show');
// });

Route::middleware('auth')->prefix('mes-demandes-rh')->name('mes-demandes-rh.')->group(function () {
    // Page principale (alias index)
    Route::get('/', [DemandeRhController::class, 'index'])->name('index');

    // Route::get('/liste-demandes', [DemandeRhController::class, 'liste_demandes_Rh'])->name('liste-demandes');


    // Alias plus explicite (redirection ou même méthode)
    Route::get('/liste-demandes', [DemandeRhController::class, 'liste_demandes_RhV2'])->name('liste-demandes');

    Route::get('/create', [DemandeRhController::class, 'create'])->name('create');
    Route::post('/', [DemandeRhController::class, 'store'])->name('store');
    Route::get('/pieces/{uuid}/download', [DemandeRhController::class, 'downloadPieceJointe'])->name('pieces.download');
    Route::get('/{uuid}', [DemandeRhController::class, 'show'])->name('show');
    Route::get('/details/{uuid}', [DemandeRhController::class, 'detailsDemande'])->name('details');
});




Route::prefix('admin/demandes-rh')->name('admin.demandes-rh.')->middleware(['auth', 'role:rh|admin'])->group(function () {

    Route::get('/', [DemandeRhController::class, 'index'])->name('liste');
    // IMPORTANT : avant /{demande}
    Route::get('/data', [DemandeRhController::class, 'dataTableDemandesRh'])->name('data');
    Route::get('/{demande}', [DemandeRhController::class, 'detailDemande'])->name('show');
    Route::get('/pieces/{uuid}/downloadAdmin', [DemandeRhController::class, 'downloadPieceJointeAdmin'])->name('pieces.downloadAdmin');
});

Route::prefix('demandes-rh')->name('demandes-rh.')->middleware(['auth', 'role:rh|admin'])->group(function () {

    // Route::get('/agent/{agent}', [DemandeRhController::class, 'statistiquesAgentParId'])->name('agent');

    Route::patch('/{demande}/prise-en-charge', [DemandeRhController::class, 'priseEnCharge'])->name('prise-en-charge');
    Route::patch('/{demande}/mettre-en-cours', [DemandeRhController::class, 'mettreEnCours'])->name('mettre-en-cours');
    Route::patch('/{demande}/demander-informations', [DemandeRhController::class, 'demanderInformations'])->name('demander-informations');
    Route::patch('/{demande}/valider', [DemandeRhController::class, 'valider'])->name('valider');
    Route::patch('/{demande}/rejeter', [DemandeRhController::class, 'rejeter'])->name('rejeter');
    Route::patch('/{demande}/cloturer', [DemandeRhController::class, 'cloturer'])->name('cloturer');
    Route::patch('/{demande}/affecter', [DemandeRhController::class, 'affecter'])->name('affecter');
    Route::post('/{demande}/commentaire', [DemandeRhController::class, 'commentaire'])->name('commentaire');
    Route::post('/{demande}/pieces', [DemandeRhController::class, 'ajouterPieceJointe'])->name('pieces.store');
});

Route::get('/statistiques/demandes/agent', [DemandeRhController::class, 'statistiquesAgentParId2'])->name('agent.statistiques');
Route::get('/demo-jm', [DemandeRhController::class, 'dataTableDemandesRh']);
// Route::get('/admin/demandes-rh/data', [DemandeRhController::class, 'dataTableDemandesRh'])->name('admin.demandes-rh.data');

/*
|--------------------------------------------------------------------------
| Gestion des agents (admin)
|--------------------------------------------------------------------------
| Regroupé sous un seul prefix/name "admins." pour éviter les doublons de
| noms de route (l'ancienne version définissait "/agents/{agent}" avec le
| nom "admins.agents.show" EN DEHORS du groupe "admins", en plus du
| Route::resource() qui générait déjà ce même nom -> conflit silencieux,
| la 2e définition écrasait la 1re).
*/

Route::middleware(['auth'])->prefix('admins')->name('admins.')->group(function () {
    Route::resource('agents', AgentController::class)->except(['show'])->names('agents');
    Route::get('/agents/{agent}', [AgentController::class, 'show'])->name('agents.show');

    Route::put('/agents/{agent}/update-photo', [AgentController::class, 'updatePhotoAdmin'])->name('agents.update_photo');
    Route::post('/agents/{agent}/habiliter', [AgentController::class, 'habiliter'])->name('agents.habiliter');

    Route::get('/agents/{id}/resume', [AgentController::class, 'resumetest'])->name('agents.resumetest');

    Route::get('/carrieres', [ParametrageController::class, 'carrieres'])->name('carrieres');
    Route::get('/carrieres/agent/{agentId}/info', [AgentController::class, 'infoParAgent'])->name('carrieres.agent.info');
    Route::post('/carrieres', [ParametrageController::class, 'updateCarriere'])->name('carrieres.update');
});

Route::get('test/donne_role', [AgentController::class, 'donne_role'])->name('donne_role');
/*
|--------------------------------------------------------------------------
| Agents (routes "publiques" côté agent connecté, hors espace admin)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/nouvel-agent', [AgentController::class, 'create'])->name('nouvel_agent');
    Route::get('/agents', [AgentController::class, 'listeAgents'])->name('list_agents');
    Route::get('/ma-fiche-agent', [AgentController::class, 'afficheFicheAgent'])->name('ficheAgent');
    Route::put('/agents/{agent}/update-photo', [AgentController::class, 'updatePhoto'])->name('agents.update_photo');

    Route::get('/demande-conges', function () {
        return view('pages.demande-conges');
    })->name('demande-conges');

    Route::get('/envoi-mail-test', [AgentController::class, 'testEnvoiMail'])->name('testEnvoiMail');
});



/*
|--------------------------------------------------------------------------
| Paramétrage
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('parametres')->name('parametres.')->group(function () {
    Route::get('/', [ParametrageController::class, 'index'])->name('index');
    Route::get('/liste', [ParametrageController::class, 'index'])->name('index');

    // Directions
    Route::get('/directions', [ParametrageController::class, 'getRetourneDirections'])->name('directions');
    Route::post('/directions', [ParametrageController::class, 'storeDirection'])->name('directions.store');
    Route::put('/direction/{key}', [ParametrageController::class, 'modifierDirection'])->name('modifierDirection');
    Route::delete('/direction/{key}', [ParametrageController::class, 'supprimerDirection'])->name('supprimerDirection');

    // Départements
    Route::get('/departements', [ParametrageController::class, 'getRetourneDepartements'])->name('departements');
    Route::post('/departements', [ParametrageController::class, 'storeDepartement'])->name('departements.store');
    Route::put('/departement/{key}', [ParametrageController::class, 'modifierDepartement'])->name('modifierDepartement');

    // Services
    Route::get('/services', [ParametrageController::class, 'getRetourneServices'])->name('services');
    Route::post('/services', [ParametrageController::class, 'storeService'])->name('services.store');
    Route::put('/service/{key}', [ParametrageController::class, 'modifierService'])->name('modifierService');

    // Postes
    Route::get('/postes', [ParametrageController::class, 'getRetournePostes'])->name('postes');
    Route::post('/postes', [ParametrageController::class, 'storePoste'])->name('postes.store');
    Route::put('/poste/{key}', [ParametrageController::class, 'modifierPoste'])->name('modifierPoste');

    // Habilitations agent
    Route::post('/habilitations', [ParametrageController::class, 'storeHabilitation'])->name('habilitations.store');

    // Cascade AJAX (formulaire "Nouvel agent") : Direction -> Départements -> Services -> Agents
    Route::get('/direction/{key}/departements', [ParametrageController::class, 'showDepartementsDirections'])->name('direction.departements');
    Route::get('/departement/{key}/services', [ParametrageController::class, 'showServicesDepartements'])->name('departement.services');
    Route::get('/service/{key}/agents', [ParametrageController::class, 'showAgentsServices'])->name('service.agents');
    Route::get('/poste/{key}/departements', [ParametrageController::class, 'showPostesDepartements'])->name('poste.agents');

    // Modules
    Route::get('/modules', [ModuleController::class, 'index'])->name('modules.index');
    Route::post('/modules', [ModuleController::class, 'store'])->name('modules.store');
    Route::put('/module/{id}', [ModuleController::class, 'update'])->name('modules.update');
});



Route::get('/home', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('home');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Route par défaut après login
// Route::get('/dashboard', [HomeController::class, 'index'])
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');


/*
|--------------------------------------------------------------------------
| Actualités
|--------------------------------------------------------------------------
*/


Route::middleware('auth')->prefix('actualites')->name('actualites.')->group(function () {

    Route::get('/', [ActualiteController::class, 'index'])->name('index');
    Route::get('/{actualite}', [ActualiteController::class, 'show'])->name('show');
    Route::get('/{actualite}/document', [ActualiteController::class, 'downloadDocument'])->name('document');

    Route::post('/{actualite}/like', [ActualiteController::class, 'toggleLike'])->name('like');
    Route::post('/{actualite}/commentaires', [ActualiteController::class, 'storeCommentaire'])->name('commentaires.store');
    Route::delete('/commentaires/{commentaire}', [ActualiteController::class, 'destroyCommentaire'])->name('commentaires.destroy');

    Route::middleware('role:rh|admin|direction')->group(function () {
        Route::get('/create/nouvelle', [ActualiteController::class, 'create'])->name('create');
        Route::post('/', [ActualiteController::class, 'store'])->name('store');
    });
});





Route::middleware('guest')->group(function () {
    // Étape 1 : email + confirmation
    Route::get('register', [RegisteredAgentController::class, 'create'])->name('register');
    Route::post('register/code', [RegisteredAgentController::class, 'envoyerCode'])->name('register.send');



    // Étape 2 : code de vérification
    Route::get('register/verification', [RegisteredAgentController::class, 'afficherVerification'])
        ->name('register.verify');
    Route::post('register/verification', [RegisteredAgentController::class, 'verifierCode'])
        ->middleware('throttle:10,1')->name('register.verify.submit');
    Route::post('register/renvoyer', [RegisteredAgentController::class, 'renvoyerCode'])
        ->middleware('throttle:3,1')->name('register.resend');

    // Étape 3 : création du compte
    Route::get('register/compte', [RegisteredAgentController::class, 'afficherCompte'])
        ->name('register.account');
    Route::post('register/compte', [RegisteredAgentController::class, 'store'])->name('register.account.store');

    // Route::post('register/ocr', [RegisteredUserController::class, 'ocrExtraire'])->middleware('throttle:5,1')->name('register.ocr');
});



/*
|--------------------------------------------------------------------------
| ROUTES WEB
|--------------------------------------------------------------------------
*/

// ============================================================
// ESPACE COLLABORATEUR — Déclaration des conflits d'intérêts
// ============================================================

// Route::middleware(['auth'])->prefix('conflits-interets')->name('conflits.')->controller(ConflitInteretController::class)->group(function () {
//     Route::get('/', 'index')->name('index');
//     Route::get('/declarer', 'create')->name('create');
//     Route::post('/declarer', 'store')->name('store');
//     Route::get('/ma-declaration', 'show')->name('show');
//     Route::get('/ma-declaration/modifier', 'edit')->name('edit');
//     Route::put('/ma-declaration', 'update')->name('update');
//     Route::get('/ma-declaration/accuse-reception', 'accusePdf')->name('accuse.pdf');
// });


// routes/web.php

// Route::middleware(['auth'])->get('/tableau-de-bord', function () {
//     $user = auth()->user();

//     if ($user->hasRole('admin') || $user->hasRole('rh')) {
//         return redirect()->route('admin.conflits.index');
//     }

//     return redirect()->route('conflits.index');
// })->name('dashboard');


// Route::middleware(['auth'])->prefix('conflits-interets')->name('conflits.')->controller(ConflitInteretController::class)
//     ->group(function () {
//         Route::get('/',                    'index')->name('index');
//         Route::get('/declarer',            'create')->name('create');
//         Route::post('/declarer', 'store')->name('store');

//         // ⚠️ Routes spécifiques AVANT la route dynamique

//         Route::get('/{declaration}/modifier',         'edit')->name('edit');
//         Route::put('/{declaration}',                  'update')->name('update');
//         Route::get('/{declaration}',                  'show')->name('show');

//         // Route::get('/{declaration}/accuse-reception', 'accusePdf')->name('accuse.pdf');
//         Route::get('/{declaration}/accuse-reception',         'accusePreview')->name('accuse.preview');
//         Route::get('/{declaration}/accuse-reception/download', 'accusePdf')->name('accuse.pdf');
//     });

// // ============================================================
// // ESPACE ADMIN / CONFORMITÉ / RH
// // ============================================================
// Route::middleware(['auth', 'role:admin|rh'])->prefix('admin/conflits-interets')->name('admin.conflits.')
//     ->controller(ConflitInteretAdminController2::class)->group(function () {
//         Route::get('/', 'index')->name('index');
//         Route::get('/{declaration}', 'show')->name('show');
//         Route::patch('/{declaration}/valider', 'valider')->name('valider');
//         Route::patch('/{declaration}/rejeter', 'rejeter')->name('rejeter');
//     });


// ============================================================
// DASHBOARD → redirige vers Conflits d'intérêt
// ============================================================
// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::get('/dashboard', function () {
//         $user = auth()->user();

//         return match (true) {
//             $user->hasAnyRole(['admin', 'rh']) => redirect()->route('admin.conflits.index'),
//             default                            => redirect()->route('conflits.index'),
//         };
//     })->name('dashboard');
// });

// routes/web.php
Route::middleware(['auth', 'role:admin|rh'])
    ->prefix('admin/conflits-interets/campagnes')
    ->name('admin.conflits.campagnes.')
    ->controller(ConflitsCampagneController::class)
    ->group(function () {
        Route::get('/',                    'index')->name('index');
        Route::get('/creer',               'create')->name('create');
        Route::post('/',                   'store')->name('store');
        Route::patch('/{campagne}/ouvrir', 'ouvrir')->name('ouvrir');
        Route::patch('/{campagne}/cloturer', 'cloturer')->name('cloturer');

Route::get('/{campagne}',              'show')->name('show');
    });

// ============================================================
// ESPACE AGENT — Déclarations de conflits d'intérêt
// ============================================================
Route::middleware(['auth'])
    ->prefix('conflits-interets')
    ->name('conflits.')
    ->controller(ConflitInteretController::class)
    ->group(function () {
        Route::get('/',                    'index')->name('index');
        Route::get('/declarer',            'create')->name('create');
        Route::post('/declarer',           'store')->name('store');

        // ⚠️ Routes spécifiques AVANT la route dynamique
        Route::get('/{declaration}/modifier',         'edit')->name('edit');
        Route::put('/{declaration}',                  'update')->name('update');
        Route::get('/{declaration}/accuse-reception',         'accusePreview')->name('accuse.preview');
        Route::get('/{declaration}/accuse-reception/download', 'accusePdf')->name('accuse.pdf');
        Route::get('/{declaration}',                  'show')->name('show');
    });

// ============================================================
// ESPACE ADMIN / CONFORMITÉ / RH
// ============================================================
Route::middleware(['auth', 'role:admin|rh'])
    ->prefix('admin/conflits-interets')
    ->name('admin.conflits.')
    ->controller(ConflitInteretAdminController2::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{declaration}', 'show')->name('show');
        Route::patch('/{declaration}/valider', 'valider')->name('valider');
        Route::patch('/{declaration}/rejeter', 'rejeter')->name('rejeter');
    });




// // ============================================================
// // ESPACE AGENT — Mes demandes de congés
// // ============================================================
// Route::middleware('auth')->prefix('conges')->name('conges.')->controller(DemandeCongeController::class)->group(function () {
//     Route::get('/',                       'index')->name('index');
//     Route::get('/nouvelle',               'create')->name('create');
//     Route::post('/',                      'store')->name('store');

//     Route::get('/{demande}/modifier',     'edit')->name('edit');
//     Route::put('/{demande}',              'update')->name('update');
//     Route::patch('/{demande}/annuler',    'annuler')->name('annuler');

//     Route::get('/{demande}',              'show')->name('show');
// });

// // ============================================================
// // ESPACE N+1 — Validation manager
// // ============================================================
// Route::middleware('auth')
//     ->prefix('conges/validation-n1')
//     ->name('conges.validation-n1.')
//     ->controller(ValidationN1Controller::class)
//     ->group(function () {
//         Route::get('/index', 'index')->name('index');
//         Route::get('/{demande}', 'show')->name('show');
//         Route::patch('/{demande}/valider', 'valider')->name('valider');
//         Route::patch('/{demande}/rejeter', 'rejeter')->name('rejeter');
//     });



// Route::middleware(['auth'])
//     ->prefix('mon-equipe')
//     ->name('conges.mon-equipe.')     // ← POINT FINAL
//     ->controller(CongeAdminController::class)
//     ->group(function () {
//         Route::get('/indexEquipes', 'indexEquipes')->name('liste');
//         // → nom complet = "conges.mon-equipe.liste" ✅
//     });


Route::middleware('auth')
    ->get('/agents/{agent}/fiche', [DashboardController::class, 'fichePublique'])
    ->name('agents.fiche');


Route::middleware('auth')
    ->get('/annuaire', [DashboardController::class, 'annuaire'])
    ->name('agents.annuaire');

// // ============================================================
// // ESPACE RH / ADMIN — Validation finale + soldes
// // ============================================================
// Route::middleware(['auth', 'role:rh|admin'])
//     ->prefix('admin/conges')
//     ->name('admin.conges.')
//     ->controller(CongeAdminController::class)
//     ->group(function () {
//         Route::get('/',                          'index')->name('index');
//         Route::get('/soldes',                    'soldes')->name('soldes');
//         Route::patch('/soldes/{solde}',          'updateSolde')->name('soldes.update');

//         Route::get('/{demande}',                 'show')->name('show');
//         Route::patch('/{demande}/valider',       'valider')->name('valider');
//         Route::patch('/{demande}/rejeter',       'rejeter')->name('rejeter');
//     });



// ============================================================
// 1. ESPACE N+1 — Validation manager  (À DÉCLARER EN PREMIER)
// ============================================================
Route::middleware('auth')
    ->prefix('conges/validation-n1')
    ->name('conges.validation-n1.')
    ->controller(ValidationN1Controller::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{demande}', 'show')->name('show');
        Route::patch('/{demande}/valider', 'valider')->name('valider');
        Route::patch('/{demande}/rejeter', 'rejeter')->name('rejeter');
    });

// ============================================================
// 2. ESPACE MON ÉQUIPE
// ============================================================
Route::middleware('auth')
    ->prefix('mon-equipe')
    ->name('conges.mon-equipe.')
    ->controller(CongeAdminController::class)
    ->group(function () {
        Route::get('/indexEquipes', 'indexEquipes')->name('index');
    });

// ============================================================
// 3. ESPACE ADMIN / RH
// ============================================================
Route::middleware(['auth', 'role:rh|admin'])
    ->prefix('admin/conges')
    ->name('admin.conges.')
    ->controller(CongeAdminController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/soldes', 'soldes')->name('soldes');
        Route::patch('/soldes/{solde}', 'updateSolde')->name('soldes.update');

        Route::get('/{demande}', 'show')->name('show');
        Route::patch('/{demande}/valider', 'valider')->name('valider');
        Route::patch('/{demande}/rejeter', 'rejeter')->name('rejeter');
    });

// ============================================================
// 4. ESPACE AGENT — Mes demandes de congés (EN DERNIER)
// ============================================================
Route::middleware('auth')
    ->prefix('conges')
    ->name('conges.')
    ->controller(DemandeCongeController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/nouvelle', 'create')->name('create');
        Route::post('/', 'store')->name('store');

        Route::get('/{demande}/modifier', 'edit')->name('edit');
        Route::put('/{demande}', 'update')->name('update');
        Route::patch('/{demande}/annuler', 'annuler')->name('annuler');

        Route::get('/{demande}', 'show')->name('show');
    });


/*
|--------------------------------------------------------------------------
| Baromètre social
|--------------------------------------------------------------------------
*/
Route::prefix('barometre')->name('barometre.')->group(function () {
    Route::get('/', [BarometreController::class, 'index'])->name('index');
    Route::get('/questionnaire', [BarometreController::class, 'questionnaire'])->name('questionnaire');
    Route::post('/submit', [BarometreController::class, 'store'])->name('submit');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/login', [BarometreAdminController::class, 'showLogin'])->name('login');
        Route::post('/login', [BarometreAdminController::class, 'login'])->name('login.attempt');
        Route::post('/logout', [BarometreAdminController::class, 'logout'])->name('logout');

        Route::middleware('barometre.admin')->group(function () {
            Route::get('/dashboard', [BarometreAdminController::class, 'dashboard'])->name('dashboard');
            Route::get('/api/responses', [BarometreAdminController::class, 'apiResponses'])->name('api.responses');
            Route::get('/export/json', [BarometreAdminController::class, 'exportJson'])->name('export.json');
        });
    });
});
