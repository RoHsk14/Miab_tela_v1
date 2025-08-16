<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TailleurController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\MesureController;
use App\Http\Controllers\RappelController;

// ----------------- Auth -----------------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Password reset
Route::get('/password/reset', [AuthController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [AuthController::class, 'reset'])->name('password.update');

// ----------------- Dashboard -----------------
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


// Configurer rappels
Route::get('/rappels/config', [RappelController::class, 'config'])->name('rappels.config');
Route::post('/rappels/config', [RappelController::class, 'saveConfig'])->name('rappels.saveConfig');


// ----------------- Ressources principales -----------------
Route::resource('clients', ClientController::class);
Route::resource('tailleurs', TailleurController::class);
Route::resource('commandes', CommandeController::class);
Route::resource('mesures', MesureController::class);
Route::resource('rappels', RappelController::class);

// ----------------- Routes supplémentaires -----------------
// Historique commandes / mesures d’un client
Route::get('/clients/{id}/commandes', [ClientController::class, 'commandes'])->name('clients.commandes');
Route::get('/clients/{id}/mesures', [ClientController::class, 'mesures'])->name('clients.mesures');
Route::post('/clients/{id}/mesures', [MesureController::class, 'storeForClient'])->name('clients.mesures.store');

// AJAX : commandes d’un client
Route::get('/ajax/clients/{client}/commandes', [RappelController::class, 'commandesDuClient'])->name('ajax.clients.commandes');

// Filtrage commandes
Route::get('/commandes/statut/{statut}', [CommandeController::class, 'filterByStatus'])->name('commandes.filter.status');
Route::get('/commandes/date/{date}', [CommandeController::class, 'filterByDate'])->name('commandes.filter.date');

// Export
Route::get('/export/clients', [App\Http\Controllers\ExportController::class, 'clients'])->name('export.clients');
Route::get('/export/commandes', [App\Http\Controllers\ExportController::class, 'commandes'])->name('export.commandes');
Route::get('/export/mesures', [App\Http\Controllers\ExportController::class, 'mesures'])->name('export.mesures');

// ----------------- Pages de test -----------------
Route::get('/test-csrf', function () { return view('test-csrf'); });
Route::post('/test-csrf', function () { return 'OK - CSRF validé !'; });
