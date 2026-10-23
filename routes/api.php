<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ApiNotificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// Nom "api.login" : "login" était déjà utilisé par la route web (liens des emails).
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

// Notifications applicatives
Route::middleware('auth:sanctum')->prefix('notifications')->group(function () {
    Route::get('/',             [ApiNotificationController::class, 'index']);
    Route::post('/tout-lire',   [ApiNotificationController::class, 'toutLire']);
    Route::get('/{id}',         [ApiNotificationController::class, 'show']);
    Route::patch('/{id}/lue',   [ApiNotificationController::class, 'update']);
    Route::delete('/{id}',      [ApiNotificationController::class, 'destroy']);
});

//routes pour le parametrage  Directions , Departements , Postes , Formations


Route::get('/parametrage/departements', [App\Http\Controllers\ParametrageController::class, 'getRetourneDepartements']);
Route::get('/parametrage/postes', [App\Http\Controllers\ParametrageController::class, 'getRetournePostes']);
Route::get('/parametrage/formations', [App\Http\Controllers\ParametrageController::class, 'getRetourneFormations']);


//ajouter les routes pour les directions
Route::get('/parametrage/directions', [App\Http\Controllers\ParametrageController::class, 'getRetourneDirections']);
Route::get('/parametrage/directions/{key}', [App\Http\Controllers\ParametrageController::class, 'showDirection']);
Route::post('/parametrage/modifierDirections', [App\Http\Controllers\ParametrageController::class, 'modifierDirection'])->name('modifierDirections');
Route::post('/parametrage/AjouterDirections', [App\Http\Controllers\ParametrageController::class, 'AjouterDirections'])->name('AjouterDirections');


//ajouter les routes pour les departements
// Route::get('/parametrage/departementsDirections/{key}', [App\Http\Controllers\ParametrageController::class, 'showDepartementsDirections']);

//routes pour un agent
Route::get('/agents/{agentId}/infos', [AgentController::class, 'infoParAgent']);

// Route::middleware('auth:sanctum')->get('/agents/{agentId}/infos', [AgentController::class, 'infoParAgent']);