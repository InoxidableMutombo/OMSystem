<?php

use App\Http\Controllers\MissionAgentController;
use App\Http\Controllers\MissionAvenueController;
use App\Http\Controllers\MissionBudgetController;
use App\Http\Controllers\MissionBureauController;
use App\Http\Controllers\MissionCommuneController;
use App\Http\Controllers\MissionConcernerController;
use App\Http\Controllers\MissionDeviseController;
use App\Http\Controllers\MissionDirectionController;
use App\Http\Controllers\MissionEtatCivilController;
use App\Http\Controllers\MissionFaireObjetController;
use App\Http\Controllers\MissionFonctionController;
use App\Http\Controllers\MissionGradeController;
use App\Http\Controllers\MissionGrilleTarifaireTransportController;
use App\Http\Controllers\MissionLigneBudgetaireController;
use App\Http\Controllers\MissionMoyenTransportController;
use App\Http\Controllers\MissionNiveauEtudeController;
use App\Http\Controllers\MissionOrdreMissionController;
use App\Http\Controllers\MissionProvinceController;
use App\Http\Controllers\MissionQuartierController;
use App\Http\Controllers\MissionServiceController;
use App\Http\Controllers\MissionSexeController;
use App\Http\Controllers\MissionTauxEchangeController;
use App\Http\Controllers\MissionTauxFretMissionController;
use App\Http\Controllers\MissionMissionTypeAgent;
use App\Http\Controllers\MissionTypeBilletController;
use App\Http\Controllers\MissionTypeVolController;
use App\Http\Controllers\MissionVilleController;
use App\Models\MissionDetailLigneBudget;
use App\Models\MissionDevise;
use App\Models\Missionniveauetude;
use App\Models\MissionTypeAgent;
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
/*
|--------------------------------------------------------------------------
| Routes pour MissionProvinces
|--------------------------------------------------------------------------
*/
Route::prefix('provinces')->group(function () {
    Route::get('/',            [MissionProvinceController::class, 'index']);           // Liste paginée
    Route::post('/',           [MissionProvinceController::class, 'store']);           // Création
    Route::get('{id}',         [MissionProvinceController::class, 'show']);            // Recherche par ID
    Route::put('{id}',         [MissionProvinceController::class, 'update']);          // Modification
    Route::delete('{id}', [MissionProvinceController::class, 'destroy']);
    Route::patch('{id}/etat',  [MissionProvinceController::class, 'updateEtatProvince']); // Mise à jour état/visible
});
/*
|--------------------------------------------------------------------------
| Routes pour MissionGrade
|--------------------------------------------------------------------------
*/
Route::prefix('grades')->group(function () {
    Route::get('/', [MissionGradeController::class, 'index']);          // Liste paginée
    Route::post('/', [MissionGradeController::class, 'store']);         // Création
    Route::get('/{id}', [MissionGradeController::class, 'show']);       // Affichage par ID
    Route::put('/{id}', [MissionGradeController::class, 'update']);     // Modification
    Route::delete('/{id}', [MissionGradeController::class, 'destroy']); // Suppression
    Route::patch('/{id}/etat', [MissionGradeController::class, 'updateEtatGrade']);
});
/*
|--------------------------------------------------------------------------
| Routes pour MissionFonction
|--------------------------------------------------------------------------
*/
Route::prefix('Fonctions')->group(function () {
    Route::get('/', [MissionFonctionController::class, 'index']);
    Route::post('/', [MissionFonctionController::class, 'store']);
    Route::get('/{id}', [MissionFonctionController::class, 'show']);
    Route::put('/{id}', [MissionFonctionController::class, 'update']);
    Route::patch('/{id}', [MissionFonctionController::class, 'update']);
    Route::delete('/{id}', [MissionFonctionController::class, 'destroy']);
    Route::patch('/{id}/etat', [MissionFonctionController::class, 'updateEtatGrade']);
});
/*
|--------------------------------------------------------------------------
| Routes pour Missionniveauetude
|--------------------------------------------------------------------------
*/
Route::prefix('niveau-etude')->group(function () {
    Route::get('/', [MissionNiveauEtudeController::class, 'index']);
    Route::post('/', [MissionNiveauEtudeController::class, 'store']);
    Route::get('/{id}', [MissionNiveauEtudeController::class, 'show']);
    Route::put('/{id}', [MissionNiveauEtudeController::class, 'update']);
    Route::patch('/{id}', [MissionNiveauEtudeController::class, 'update']);
    Route::delete('/{id}', [MissionNiveauEtudeController::class, 'destroy']);
    Route::patch('/{id}/etat', [MissionNiveauEtudeController::class, 'updateEtat']);
});
/*
|--------------------------------------------------------------------------
| Routes pour Missiontypevol
|--------------------------------------------------------------------------
*/
Route::prefix('mission-type-vols')->group(function () {
    Route::get('/', [MissionTypeVolController::class, 'index']);
    Route::post('/', [MissionTypeVolController::class, 'store']);
    Route::get('{id}', [MissionTypeVolController::class, 'show']);
    Route::put('{id}', [MissionTypeVolController::class, 'update']);
    Route::patch('{id}', [MissionTypeVolController::class, 'update']);
    Route::delete('{id}', [MissionTypeVolController::class, 'destroy']);
    Route::patch('{id}/etat', [MissionTypeVolController::class, 'updateEtatMissionTypeVol']);
});
/*
|--------------------------------------------------------------------------
| Routes pour Missiontypebillet
|--------------------------------------------------------------------------
*/
Route::prefix('mission-type-billets')->group(function () {
    Route::get('/', [MissionTypeBilletController::class, 'index']);
    Route::post('/', [MissionTypeBilletController::class, 'store']);
    Route::get('{id}', [MissionTypeBilletController::class, 'show']);
    Route::put('{id}', [MissionTypeBilletController::class, 'update']);
    Route::patch('{id}', [MissionTypeBilletController::class, 'update']);
    Route::delete('{id}', [MissionTypeBilletController::class, 'destroy']);
    Route::patch('{id}/etat', [MissionTypeBilletController::class, 'updateEtatMissionTypeBillet']);
});
/*
|--------------------------------------------------------------------------
| Routes pour MissionTypeAgent
|--------------------------------------------------------------------------
*/
Route::prefix('type-agents')->group(function () {
    Route::get('/', [MissionTypeAgent::class, 'index']);
    Route::post('/', [MissionTypeAgent::class, 'store']);
    Route::get('/{id}', [MissionTypeAgent::class, 'show']);
    Route::put('/{id}', [MissionTypeAgent::class, 'update']);
    Route::patch('/{id}', [MissionTypeAgent::class, 'update']); // pour patch
    Route::delete('/{id}', [MissionTypeAgent::class, 'destroy']);
    Route::patch('/{id}/etat', [MissionTypeAgent::class, 'updateEtat']);
});
