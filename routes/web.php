<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\tableau_de_bordController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\RecuController;
use App\Http\Controllers\BesionsController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\ShowController;
use App\Http\Controllers\EditController;








Route::get('/', function () {
    return view('welcome');
});



Route::get('/tableau_de_bord', [Tableau_de_bordController::class, 'index'])->name('components.tableau_de_bord');

Route::get('/inscription', [InscriptionController::class, 'index'])->name('components.inscription');
Route::post('/inscription/store', [InscriptionController::class,'store'])->name('inscription.store');

Route::get('/paiement', [PaiementController::class, 'index'])->name('components.paiement');

Route::get('/besions', [BesionsController::class, 'index'])->name('components.besions');

Route::get('/cours', [CoursController::class, 'index'])->name('components.cours');

Route::get('/connexion', [ConnexionController::class, 'index'])->name('components.connexion');
Route::post('/connexion', [ConnexionController::class, 'store'])->name('connexion.store');

    Route::prefix('etudiant')->group(function () {
    Route::get('/', [EtudiantController::class, 'index'])->name('etudiant.index');
    Route::get('/ajouter_un_etudiant', [EtudiantController::class, 'create'])->name('etudiant.ajouter_un_etudiant');
    Route::post('/store', [EtudiantController::class, 'store'])->name('etudiant.store');
    Route::get('/edit/{id}', [EtudiantController::class, 'edit'])->name('etudiant.edit');
    Route::put('/update/{id}', [EtudiantController::class, 'update'])->name('etudiant.update');
    Route::delete('/destroy/{id}', [EtudiantController::class, 'destroy'])->name('etudiant.destroy');
    Route::get('/show/{id}', [EtudiantController::class, 'show'])->name('etudiant.show');


//     Route::get('/paiement', [PaiementController::class, 'index'])->name('paiement.index');
Route::post('/paiement', [PaiementController::class, 'store'])->name('paiement.store');
// Route::get('/paiement/{id}/edit', [PaiementController::class, 'edit'])->name('paiement.edit');
// Route::post('/paiement/{id}/update', [PaiementController::class, 'update'])->name('paiement.update');
Route::delete('/paiement/{id}', [PaiementController::class, 'destroy'])->name('paiement.delete');
// Route::get('/paiement/{id}/recu', [PaiementController::class, 'recu'])->name('paiement.recu');


});


