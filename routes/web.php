<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\MaterielController;
use App\Http\Controllers\MaterielAjoutController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\FicheSuiviController;
use App\Models\FicheSuivi;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('login', function () {
    return redirect()->route('login');
});
Route::get('/', function () {
    return redirect()->route('accueil');
});



Route::get('/accueil', [AccueilController::class, 'index'])->middleware(['auth'])->name('accueil');






require __DIR__.'/auth.php';

Route::get('/employes', [EmployeController::class, 'index'])->middleware(['auth'])->name('employes.index');


Route::middleware(['auth'])->group(function () {
    Route::resource('employes', EmployeController::class);
});


 // Étape de sélection du matériel avant de créer une fiche
Route::get('/fiches_suivi/select-materiel', [FicheSuiviController::class, 'selectMateriel'])
    ->name('fiche_suivi.selectMateriel');



    // ✅ Toutes les fiches de suivi (tous matériels confondus)
Route::get('/fiches_suivi', [FicheSuiviController::class, 'all'])
    ->middleware(['auth'])
    ->name('fiches_suivi.all');




      
    // ✅ Fiches de suivi rattachées à un matériel
Route::prefix('materiels/{materiel}/fiches_suivi')->middleware(['auth'])->name('fiche_suivi.')->group(function () {
    Route::get('/', [FicheSuiviController::class, 'index'])->name('index');
    Route::get('/create', [FicheSuiviController::class, 'create'])->name('create');
    Route::post('/', [FicheSuiviController::class, 'store'])->name('store');
    Route::get('/{fiche}/edit', [FicheSuiviController::class, 'edit'])->name('edit');
    Route::put('/{fiche}', [FicheSuiviController::class, 'update'])->name('update');
    Route::delete('/{fiche}', [FicheSuiviController::class, 'destroy'])->name('destroy');
});








Route::get('/materiels', [EmployeController::class, 'index'])->middleware(['auth'])->name('materiels.index');

Route::middleware(['auth'])->group(function () {
    Route::resource('materiels', MaterielController::class);
});

// qr code route
Route::get('/materiels/{id}/qr', [MaterielController::class, 'generateQrCode'])->name('materiels.qr');












Route::middleware(['auth'])->group(function () {
   
    Route::resource('materiel_ajout', MaterielAjoutController::class);

});


Route::get('/historique', [HistoriqueController::class, 'index'])->name('historique.index');

Route::get('/quantite-disponible', [MaterielController::class, 'quantiteDisponible']);
