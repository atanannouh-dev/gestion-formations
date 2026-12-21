<?php

use App\Http\Controllers\DemandeController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// --------------------------------------------------------------------------------------------------------------
Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/formations', [FormationController::class, 'index'])
    ->name('formations');

Route::get('/formations/create', [FormationController::class, 'create'])
    ->name('ajouterFormation');

Route::post('/formations/store', [FormationController::class, 'store'])
    ->name('storeFormation');

Route::get('/formations/{formation}/edit', [FormationController::class, 'edit'])
    ->name('formations.edit');

Route::put('/formations/{formation}', [FormationController::class, 'update'])
    ->name('updateFormation');
Route::delete('/formations/{formation}', [FormationController::class, 'destroy'])
    ->name('deleteFormation');
Route::get('/formations/{formation}', [FormationController::class, 'show'])
    ->name('formations.show');

// ------------------------demand routes------------------------------------------------------------

Route::get('/demandes', [DemandeController::class, 'index'])
    ->name('demandes');

Route::get('/demandes/create', [DemandeController::class, 'create'])
    ->name('demandes.create');

Route::post('/demandes/store', [DemandeController::class, 'store'])
    ->name('demandes.store');

Route::get('/demandes/{demande}/edit', [DemandeController::class, 'edit'])
    ->name('demandes.edit');

Route::put('/demandes/{demande}', [DemandeController::class, 'update'])
    ->name('demandes.update');

Route::get('/demandes/{demande}', [DemandeController::class, 'show'])
    ->name('demandes.show');

Route::delete('/demandes/{demande}', [DemandeController::class, 'destroy'])
    ->name('demandes.destroy');
