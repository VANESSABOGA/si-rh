<?php

use App\Http\Controllers\Admin\BarometreAdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\BarometreController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandeRhController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ParametrageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

require __DIR__ . '/auth.php';

Route::get('/', function () {
    return view('welcome');
});

// Route::post('/login', [App\Http\Controllers\ParametrageController::class, 'AjouterDirections'])->name('AjouterDirections');

/*
|--------------------------------------------------------------------------
| Onboarding forcé (1ère connexion / agents.verifier = 0)
|--------------------------------------------------------------------------
| Ces routes doivent rester accessibles même quand le middleware
| "agent.onboarded" bloque le reste de l'application (cf. sa liste
| ROUTES_EXCLUES). Seul le middleware "auth" est requis ici : un agent
| non "verifié" ne doit pas être bloqué avant d'avoir pu se mettre à jour.
*/
Route::middleware('auth')->prefix('onboarding')->name('onboarding.')->group(function () {
    Route::get('/profil', [OnboardingController::class, 'showProfil'])->name('profil');
    Route::post('/profil', [OnboardingController::class, 'updateProfil'])->name('profil.update');
    Route::get('/deontologie', [OnboardingController::class, 'showDeontologie'])->name('deontologie');
    Route::post('/deontologie', [OnboardingController::class, 'signDeontologie'])->name('deontologie.sign');
    Route::get('/bienvenue', [OnboardingController::class, 'bienvenue'])->name('bienvenue');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'agent.onboarded'])->name('dashboard');

Route::middleware(['auth', 'verified', 'agent.onboarded'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('dashboard.admin')->middleware('role:admin');
    Route::get('/rh/dashboard', [DashboardController::class, 'rh'])->name('dashboard.rh')->middleware('role:rh');
    Route::get('/superviseur/dashboard', [DashboardController::class, 'superviseur'])->name('dashboard.superviseur')->middleware('role:superviseur');
    Route::get('/n1/dashboard', [DashboardController::class, 'n1'])->name('dashboard.n1')->middleware('role:n1');
    Route::get('/agent/dashboard', [DashboardController::class, 'agent'])->name('dashboard.agent')->middleware('role:agent');

    // Consultation libre du Code de Déontologie (Mod. E - GED / Base Doc.)
    Route::get('/documents/code-deontologie', [OnboardingController::class, 'consulterDeontologie'])->name('codeDeontologie');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth'])->prefix('mes-demandes-rh')->group(function () {

    Route::get('/', [DemandeRhController::class, 'index'])->name('mes-demandes-rh.index');
    Route::get('/create', [DemandeRhController::class, 'create'])->name('nouvelle-demande.create');
    Route::post('/', [DemandeRhController::class, 'store'])->name('enregistrement-demande.store');

    // IMPORTANT : avant /{uuid}
    Route::get('/pieces/{uuid}/download', [DemandeRhController::class, 'downloadPieceJointe'])->name('pieces.download');
    Route::get('/{uuid}', [DemandeRhController::class, 'show'])->name('detail-demande.show');
});

// /list_agents

Route::prefix('admins')->name('admins.')->middleware(['auth'])->group(function () {Route::resource('agents', AgentController::class)->names('agents');});



Route::get('/nouvel_agent', [AgentController::class, 'create'])->name('nouvel_agent');
Route::get('/nouveau-agent', [AgentController::class, 'create'])->name('nouveau-agent');

Route::get('/list_agents', [AgentController::class, 'listeAgents'])->name('list_agents');

/// ROUTES POUR L AGENT
Route::get('/ficheAgent', [AgentController::class, 'afficheFicheAgent'])->name('ficheAgent');

//admins.agents.show
Route::get('/agents/{agent}', [AgentController::class, 'show'])->name('admins.agents.show');

Route::get('/carrieres', [ParametrageController::class, 'carrieres'])->name('admins.carrieres');

Route::get('/admin/carrieres/agent/{agentId}/info', [AgentController::class, 'infoParAgent'])->name('carrieres.agent.info');


Route::post('/agents/carriere',  [ParametrageController::class, 'updateCarriere'])->name('agents.carriere.update');
Route::put('/agents/{agent}/update-photo', [AgentController::class, 'updatePhoto'])->name('agents.update_photo');
Route::put('/agents/admin/{agent}/update-photo', [AgentController::class, 'updatePhotoAdmin'])->name('admins.agents.update_photo');

// Route::get('agents/{agent}/resume', [AgentController::class, 'resume'])->name('admins.agents.resume');
Route::post('agents/{agent}/habiliter', [AgentController::class, 'habiliter'])->name('admins.agents.habiliter');



Route::get('/demande-conges', function () {
    return view('pages.demande-conges');
});

Route::get('/envoiMail', [AgentController::class, 'testEnvoiMail'])->name('testEnvoiMail');



//ROUTES pour paramétrage 

// Route::prefix('parametres')->name('parametres.')->group(function () {

//     Route::get('/', [ParametrageController::class, 'index'])->name('index');

//     /*
//     |--------------------------------------------------------------------
//     | DIRECTIONS
//     |--------------------------------------------------------------------
//     | Corrigé : la route pointait vers ParametrageController::storeDirection,
//     | méthode qui n'existait pas dans le contrôleur (il existait seulement
//     | AjouterDirections, prévue pour un usage JSON/API). J'ai ajouté une
//     | méthode storeDirection() dédiée au formulaire web (validation +
//     | redirection + message flash), donc la route ci-dessous fonctionne
//     | maintenant réellement.
//     */
//     Route::get('/directions', [ParametrageController::class, 'getRetourneDirections'])->name('directions');
//     Route::post('/directions', [ParametrageController::class, 'storeDirection'])->name('directions.store');
//     Route::put('/direction/{key}', [ParametrageController::class, 'modifierDirection'])->name('modifierDirection');
//     Route::get('/direction/{key}/supprimer', [ParametrageController::class, 'supprimerDirection'])->name('supprimerDirection');

//     /*
//     |--------------------------------------------------------------------
//     | DÉPARTEMENTS
//     |--------------------------------------------------------------------
//     */
//     Route::get('/departements', [ParametrageController::class, 'getRetourneDepartements'])->name('departements');
//     Route::post('/departements', [ParametrageController::class, 'storeDepartement'])->name('departements.store');
//     Route::put('/departement/{key}', [ParametrageController::class, 'modifierDepartement'])->name('modifierDepartement');

//     /*
//     |--------------------------------------------------------------------
//     | POSTES
//     |--------------------------------------------------------------------
//     */
//     Route::get('/postes', [ParametrageController::class, 'getRetournePostes'])->name('postes');
//     Route::post('/postes', [ParametrageController::class, 'storePoste'])->name('postes.store');
//     Route::put('/poste/{key}', [ParametrageController::class, 'modifierPoste'])->name('modifierPoste');

//     /*
//     |--------------------------------------------------------------------
//     | HABILITATIONS AGENT
//     |--------------------------------------------------------------------
//     */
//     Route::post('/habilitations', [ParametrageController::class, 'storeHabilitation'])->name('habilitations.store');

//     /*
//     |--------------------------------------------------------------------
//     | MODULES
//     |--------------------------------------------------------------------
//     */
//     Route::get('/modules', [ModuleController::class, 'index'])->name('modules.index');
//     Route::post('/modules', [ModuleController::class, 'store'])->name('modules.store');
//     Route::put('/module/{id}', [ModuleController::class, 'update'])->name('modules.update');
// });

Route::prefix('parametres')->name('parametres.')->group(function () {

    Route::get('/', [ParametrageController::class, 'index'])->name('index');

    /*
    |--------------------------------------------------------------------
    | DIRECTIONS
    |--------------------------------------------------------------------
    | Corrigé : la route pointait vers ParametrageController::storeDirection,
    | méthode qui n'existait pas dans le contrôleur (il existait seulement
    | AjouterDirections, prévue pour un usage JSON/API). J'ai ajouté une
    | méthode storeDirection() dédiée au formulaire web (validation +
    | redirection + message flash), donc la route ci-dessous fonctionne
    | maintenant réellement.
    */
    Route::get('/directions', [ParametrageController::class, 'getRetourneDirections'])->name('directions');
    Route::post('/directions', [ParametrageController::class, 'storeDirection'])->name('directions.store');
    Route::put('/direction/{key}', [ParametrageController::class, 'modifierDirection'])->name('modifierDirection');
    Route::get('/direction/{key}/supprimer', [ParametrageController::class, 'supprimerDirection'])->name('supprimerDirection');

    /*
    |--------------------------------------------------------------------
    | DÉPARTEMENTS
    |--------------------------------------------------------------------
    */
    Route::get('/departements', [ParametrageController::class, 'getRetourneDepartements'])->name('departements');
    Route::post('/departements', [ParametrageController::class, 'storeDepartement'])->name('departements.store');
    Route::put('/departement/{key}', [ParametrageController::class, 'modifierDepartement'])->name('modifierDepartement');

    /*
    |--------------------------------------------------------------------
    | POSTES
    |--------------------------------------------------------------------
    */
    Route::get('/postes', [ParametrageController::class, 'getRetournePostes'])->name('postes');
    Route::post('/postes', [ParametrageController::class, 'storePoste'])->name('postes.store');
    Route::put('/poste/{key}', [ParametrageController::class, 'modifierPoste'])->name('modifierPoste');

    /*
    |--------------------------------------------------------------------
    | HABILITATIONS AGENT
    |--------------------------------------------------------------------
    */
    Route::post('/habilitations', [ParametrageController::class, 'storeHabilitation'])->name('habilitations.store');

    /*
    |--------------------------------------------------------------------
    | CASCADE AJAX (formulaire "Nouvel agent")
    |--------------------------------------------------------------------
    | Direction -> Départements -> Services -> Agents (candidats "Supérieur
    | hiérarchique"). Chaque route renvoie du JSON consommé en JS.
    */
    Route::get('/direction/{key}/departements', [ParametrageController::class, 'showDepartementsDirections'])->name('direction.departements');
    Route::get('/departement/{key}/services', [ParametrageController::class, 'showServicesDepartements'])->name('departement.services');
    Route::get('/service/{key}/agents', [ParametrageController::class, 'showAgentsServices'])->name('service.agents');
    Route::get('/poste/{key}/departements', [ParametrageController::class, 'showPostesDepartements'])->name('poste.agents');

    /*
    |--------------------------------------------------------------------
    | MODULES
    |--------------------------------------------------------------------
    */
    Route::get('/modules', [ModuleController::class, 'index'])->name('modules.index');
    Route::post('/modules', [ModuleController::class, 'store'])->name('modules.store');
    Route::put('/module/{id}', [ModuleController::class, 'update'])->name('modules.update');

    Route::get('/admins/agents/{id}/resume', [AgentController::class, 'resumetest'])->name('admins.agents.resumetest');
});


// Route::get('/barometres', function () {
//     return view('pages.barometres2');
// })->name('barometres');


// Route::get('/questionnaire-barometres', function () {
//     return view('pages.questionnaire-barometres');
// })->name('questionnaire.barometres');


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
