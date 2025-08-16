<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TailleurController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MesureController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\RappelController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\AuthController;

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

// Routes publiques (sans authentification)
Route::post('/login', [AuthController::class, 'apiLogin']);
Route::post('/register', [AuthController::class, 'apiRegister']);

// Routes protégées (avec authentification)
Route::middleware('auth:sanctum')->group(function () {
    // Route utilisateur connecté
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'apiLogout']);

    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'apiIndex']);

    // Routes pour les tailleurs
    Route::apiResource('tailleurs', TailleurController::class);

    // Routes pour les clients
    Route::apiResource('clients', ClientController::class);
    Route::get('/clients/{client}/commandes', [ClientController::class, 'apiCommandes']);
    Route::get('/clients/{client}/mesures', [ClientController::class, 'apiMesures']);

    // Routes pour les mesures
    Route::apiResource('mesures', MesureController::class);
    Route::post('/clients/{client}/mesures', [MesureController::class, 'apiStoreForClient']);

    // Routes pour les commandes
    Route::apiResource('commandes', CommandeController::class);
    Route::get('/commandes/statut/{statut}', [CommandeController::class, 'apiFilterByStatus']);
    Route::get('/commandes/date/{date}', [CommandeController::class, 'apiFilterByDate']);

    // Routes pour les rappels
    Route::apiResource('rappels', RappelController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/rappels/config', [RappelController::class, 'apiConfig']);
    Route::post('/rappels/config', [RappelController::class, 'apiSaveConfig']);

    // Routes pour les exports
    Route::get('/export/clients', [ExportController::class, 'apiClients']);
    Route::get('/export/commandes', [ExportController::class, 'apiCommandes']);
    Route::get('/export/mesures', [ExportController::class, 'apiMesures']);

    // Routes pour les statistiques
    Route::get('/stats/overview', [App\Http\Controllers\DashboardController::class, 'apiStats']);
    Route::get('/stats/commandes', [CommandeController::class, 'apiStats']);
    Route::get('/stats/clients', [ClientController::class, 'apiStats']);
});
