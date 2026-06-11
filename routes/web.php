<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ChambreController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\DisponibilitePdfController;
use App\Http\Controllers\Admin\AdminChambreController;
use App\Http\Controllers\Admin\AdminTarifController;
use App\Http\Controllers\Admin\AdminSaisonController;
use App\Http\Controllers\Admin\AdminReservationController;
use App\Http\Controllers\Admin\AdminParametreController;
use App\Http\Controllers\DashboardController;

use Illuminate\Support\Facades\Route;

// =============================================
// PAGES PUBLIQUES
// =============================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/chambres', [ChambreController::class, 'index'])->name('chambres.index');
Route::get('/chambres/{chambre}', [ChambreController::class, 'show'])->name('chambres.show');
Route::get('/disponibilite', [DisponibilitePdfController::class, 'formulaire'])->name('disponibilite.formulaire');
Route::get('/disponibilite/pdf', [DisponibilitePdfController::class, 'generer'])->name('pdf.disponibilite.generer');
Route::get('/calendrier/pdf', [DisponibilitePdfController::class, 'calendrierMensuel'])->name('pdf.calendrier.generer');

// Reservation (POST) - Accessible à tous (sans authentification)
Route::post('/reservation', [ReservationController::class, 'store'])->name('reservations.store');

// Page de confirmation (GET) - Accessible à tous
Route::get('/reservation-confirmee', function () {
    return view('reservations.confirmation');
})->name('reservation.confirmation');

// =============================================
// AUTHENTIFICATION (LARAVEL BREEZE)
// =============================================
require __DIR__ . '/auth.php';

// =============================================
// DASHBOARD UTILISATEUR (ROUTE AJOUTEE)
// =============================================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('reservations.mes-reservations');
    })->name('user.dashboard');
});

// =============================================
// ESPACE CLIENT AUTHENTIFIE
// =============================================
Route::middleware('auth')->group(function () {
    Route::get('/mes-reservations', [ReservationController::class, 'mesReservations'])->name('reservations.mes-reservations');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::patch('/reservations/{reservation}/annuler', [ReservationController::class, 'annuler'])->name('reservations.annuler');
});

// =============================================
// ESPACE ADMINISTRATEUR
// =============================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Gestion des ressources
    Route::resource('chambres', AdminChambreController::class);
    Route::resource('tarifs', AdminTarifController::class);
    Route::resource('saisons', AdminSaisonController::class);
    Route::resource('reservations', AdminReservationController::class);

    // Actions supplementaires sur les reservations
    Route::patch('reservations/{reservation}/confirmer', [AdminReservationController::class, 'confirmer'])->name('reservations.confirmer');
    Route::patch('reservations/{reservation}/annuler', [AdminReservationController::class, 'annuler'])->name('reservations.annuler');
    Route::patch('reservations/{reservation}/terminer', [AdminReservationController::class, 'terminer'])->name('reservations.terminer');
    
    // Gestion des parametres
    Route::get('/parametres', [AdminParametreController::class, 'index'])->name('parametres.index');
    Route::post('/parametres', [AdminParametreController::class, 'update'])->name('parametres.update');
});
Route::get('/test-simple', function() {
    return view('test-reservation-simple');
});