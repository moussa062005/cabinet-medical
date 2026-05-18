<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\DossierMedicalController;
use App\Http\Controllers\OrdonnanceController;

/**
 * Fichier de routes web
 * Définit toutes les URLs de l'application et les relie aux controllers
 */

/**
 * Route principale : redirige vers la liste des patients
 * URL : GET /
 */
Route::get('/', function () {
    return redirect()->route('patients.index');
});

/**
 * Routes pour les patients
 * Route::resource crée automatiquement 7 routes :
 * GET    /patients              → index()   : liste
 * GET    /patients/create       → create()  : formulaire création
 * POST   /patients              → store()   : enregistrer
 * GET    /patients/{id}         → show()    : afficher un patient
 * GET    /patients/{id}/edit    → edit()    : formulaire modification
 * PUT    /patients/{id}         → update()  : modifier
 * DELETE /patients/{id}         → destroy() : supprimer
 */
Route::resource('patients', PatientController::class);

/**
 * Routes pour les médecins
 * Même structure que patients avec 7 routes automatiques
 */
Route::resource('medecins', MedecinController::class);

/**
 * Routes pour les rendez-vous
 * Même structure que patients avec 7 routes automatiques
 */
Route::resource('rendez-vous', RendezVousController::class);

/**
 * Routes pour les dossiers médicaux
 * Routes manuelles car on utilise le patient comme paramètre
 * (pas de create car le dossier est créé automatiquement avec le patient)
 */

// Affiche la liste de tous les dossiers médicaux
Route::get('/dossiers', [DossierMedicalController::class, 'index'])->name('dossiers.index');

// Affiche le dossier médical d'un patient spécifique
Route::get('/dossiers/{patient}', [DossierMedicalController::class, 'show'])->name('dossiers.show');

// Affiche le formulaire de modification du dossier d'un patient
Route::get('/dossiers/{patient}/edit', [DossierMedicalController::class, 'edit'])->name('dossiers.edit');

// Met à jour le dossier médical d'un patient
Route::put('/dossiers/{patient}', [DossierMedicalController::class, 'update'])->name('dossiers.update');

/**
 * Routes pour les ordonnances
 * Même structure que patients avec 7 routes automatiques
 */
Route::resource('ordonnances', OrdonnanceController::class);