<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\NiveauController;
use App\Http\Controllers\SousNiveauController;
use App\Http\Controllers\AnneeAcademiqueController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\TarifClasseController;
use App\Models\AnneeAcademique;

Route::get('/', function () {
    return view('dashbord');
});

// Routes pour les filières
Route::resource('filieres', FiliereController::class);

// Routes pour les niveaux
Route::resource('niveaux', NiveauController::class);

// Routes pour les sous-niveaux
Route::resource('sous-niveaux', SousNiveauController::class);

// Routes pour les années académiques
Route::resource('annees-academiques', AnneeAcademiqueController::class);

// Routes pour la gestion des statuts
Route::post('/annees-academiques/{id}/changer-statut', [AnneeAcademiqueController::class, 'changerStatut'])
    ->name('annees-academiques.changer-statut');

Route::post('/annees-academiques/{id}/publier', [AnneeAcademiqueController::class, 'publier'])
    ->name('annees-academiques.publier');

Route::post('/annees-academiques/{id}/ouvrir-inscriptions', [AnneeAcademiqueController::class, 'ouvrirInscriptions'])
    ->name('annees-academiques.ouvrir-inscriptions');

Route::post('/annees-academiques/{id}/fermer-inscriptions', [AnneeAcademiqueController::class, 'fermerInscriptions'])
    ->name('annees-academiques.fermer-inscriptions');

Route::post('/annees-academiques/{id}/cloturer', [AnneeAcademiqueController::class, 'cloturer'])
    ->name('annees-academiques.cloturer');

// Routes pour les tarifs
Route::resource('tarifs', TarifController::class);

// Routes pour les classes
Route::resource('classes', ClasseController::class);

// Routes pour le rattachement tarif-classe
Route::resource('tarif-classe', TarifClasseController::class);
Route::get('classes/{classe}/historique-tarifs', [TarifClasseController::class, 'historique'])
    ->name('classes.historique-tarifs');



// Routes API pour les années académiques
Route::get('/annees-academiques', [AnneeAcademiqueController::class, 'index']);
Route::get('/annees-academiques/{id}', function ($id) {
    $annee = AnneeAcademique::findOrFail($id);
    return response()->json($annee);
});
Route::post('/annees-academiques', [AnneeAcademiqueController::class, 'store']);
Route::post('/annees-academiques/{id}/publier', [AnneeAcademiqueController::class, 'publier']);


// Routes pour les années académiques
Route::resource('annees-academiques', AnneeAcademiqueController::class);

// Routes supplémentaires pour les actions personnalisées
Route::prefix('annees-academiques')->group(function () {
    Route::get('{id_annee_ac}/changer-statut', [AnneeAcademiqueController::class, 'changerStatut'])->name('annees-academiques.changerStatut');
    Route::get('{id_annee_ac}/publier', [AnneeAcademiqueController::class, 'publier'])->name('annees-academiques.publier');
    Route::get('{id_annee_ac}/ouvrir-inscriptions', [AnneeAcademiqueController::class, 'ouvrirInscriptions'])->name('annees-academiques.ouvrirInscriptions');
    Route::get('{id_annee_ac}/fermer-inscriptions', [AnneeAcademiqueController::class, 'fermerInscriptions'])->name('annees-academiques.fermerInscriptions');
    Route::get('{id_annee_ac}/cloturer', [AnneeAcademiqueController::class, 'cloturer'])->name('annees-academiques.cloturer');
});