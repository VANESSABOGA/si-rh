<?php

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


//routes pour le parametrage  Directions , Departements , Postes , Formations


Route::get('/parametrage/departements', [App\Http\Controllers\ParametrageController::class, 'getRetourneDepartements']);
Route::get('/parametrage/postes', [App\Http\Controllers\ParametrageController::class, 'getRetournePostes']);
Route::get('/parametrage/formations', [App\Http\Controllers\ParametrageController::class, 'getRetourneFormations']);


//ajouter les routes pour les directions
Route::get('/parametrage/directions', [App\Http\Controllers\ParametrageController::class, 'getRetourneDirections']);
Route::get('/parametrage/directions/{key}', [App\Http\Controllers\ParametrageController::class, 'showDirection']);
Route::post('/parametrage/modifierDirections', [App\Http\Controllers\ParametrageController::class, 'modifierDirection'])->name('modifierDirections');
Route::post('/parametrage/AjouterDirections', [App\Http\Controllers\ParametrageController::class, 'AjouterDirections'])->name('AjouterDirections');
