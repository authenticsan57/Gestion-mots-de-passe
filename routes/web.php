<?php
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LogController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/profile', function () {
    return redirect('/dashboard')->with('info', 'Page profil en développement');
})->name('profile.edit');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Routes pour la gestion des mots de passe
    Route::resource('passwords', PasswordController::class);
});

    // Routes admin seulement
    Route::middleware(['role:admin'])->group(function () {
        // Routes pour la gestion des mots de passe
        // (à créer plus tard)
    });
    Route::middleware(['auth'])->group(function () {    
    // Routes pour les logs
    Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
    Route::get('/logs/{log}', [LogController::class, 'show'])->name('logs.show');
    Route::get('/logs-statistics', [LogController::class, 'statistics'])->name('logs.statistics');

});
Route::middleware(['auth'])->group(function () {

    Route::get('/logs-statistics', [LogController::class, 'statistics'])->name('logs.statistics');
});
Route::middleware(['auth'])->group(function () {
    // ... routes existantes ...
    
    // Génération de mot de passe
    Route::post('/generate-password', [PasswordController::class, 'generatePassword'])->name('generate.password');
});
require __DIR__.'/auth.php';
