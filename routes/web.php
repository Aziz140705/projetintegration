<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BienMobilController;
use App\Http\Controllers\ContratController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotificationController;
use App\Http\Middleware\AdminMiddleware;


// ============================================================================
// ROUTES PUBLIQUES (sans connexion)
// ============================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentification (guest seulement)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/signup', [AuthController::class, 'showRegister'])->name('users.create');
    Route::post('/signup', [AuthController::class, 'register'])->name('users.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Page À propos
Route::get('/a-propos', [HomeController::class, 'about'])->name('about');

// ============================================================================
// ROUTES BIENS
// ============================================================================
Route::prefix('biens')->name('biens.')->group(function () {
    // Publiques (tout le monde voit la liste et les détails)
    Route::get('/', [BienMobilController::class, 'index'])->name('index');
    Route::get('/search', [BienMobilController::class, 'search'])->name('search');
    Route::get('/{bien}', [BienMobilController::class, 'show'])->name('show');

    // Protégées : création, édition, suppression (seulement connectés)
    Route::middleware('auth')->group(function () {
        Route::get('/biens/create', [BienMobilController::class, 'create'])->name('create');
        Route::post('/', [BienMobilController::class, 'store'])->name('store');
        Route::get('/{bien}/edit', [BienMobilController::class, 'edit'])->name('edit');
        Route::put('/{bien}', [BienMobilController::class, 'update'])->name('update');
        Route::delete('/{bien}', [BienMobilController::class, 'destroy'])->name('destroy');
    });
});

// ============================================================================
// ROUTES CONTRATS (protégées par auth)
// ============================================================================
Route::prefix('contrats')->name('contrats.')->middleware('auth')->group(function () {
    // CRUD
    Route::get('/', [ContratController::class, 'index'])->name('index');
    Route::get('/create', [ContratController::class, 'create'])->name('create');
    Route::post('/', [ContratController::class, 'store'])->name('store');

    Route::get('/{contrat}', [ContratController::class, 'show'])->name('show');
    Route::get('/{contrat}/edit', [ContratController::class, 'edit'])->name('edit');
    Route::put('/{contrat}', [ContratController::class, 'update'])->name('update');
    Route::delete('/{contrat}', [ContratController::class, 'destroy'])->name('destroy');

    // Actions workflow
    Route::post('/{contrat}/terminate', [ContratController::class, 'terminate'])->name('terminate');
    Route::post('/{contrat}/confirm-locataire', [ContratController::class, 'confirmByLocataire'])->name('confirm_locataire');
    Route::post('/{contrat}/accept-owner', [ContratController::class, 'acceptByOwner'])->name('accept_owner');
    Route::post('/{contrat}/finalize-admin', [ContratController::class, 'finalizeByAdmin'])->name('finalize_admin');

    // PDF
    Route::get('/{contrat}/pdf', [ContratController::class, 'downloadPdf'])->name('pdf');
});

// ============================================================================
// ROUTES PROFIL (protégées)
// ============================================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [UserController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/profile', [UserController::class, 'update'])->name('users.update');
    Route::delete('/profile', [UserController::class, 'destroy'])->name('users.destroy');

    // ============================================================================
    // ROUTES NOTIFICATIONS (NOUVEAU)
    // ============================================================================
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/{notification}/lire', [NotificationController::class, 'marquerCommeLu'])->name('lire');
        Route::get('/lire-tout', [NotificationController::class, 'lireTout'])->name('lireTout');
        Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('destroy');
        Route::post('/supprimer-tout', [NotificationController::class, 'supprimerTout'])->name('supprimerTout');
    });
});

// ============================================================================
// ROUTES ADMIN – PAGE CENTRALE + LISTES UNIQUES
// ============================================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Page centrale admin (les 3 cartes stylées)
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // Liste utilisateurs
    Route::get('/users', [UserController::class, 'adminIndex'])->name('users');

    // Liste biens
    Route::get('/biens', [BienMobilController::class, 'adminIndex'])->name('biens');

    // Liste contrats
    Route::get('/contrats', [ContratController::class, 'adminIndex'])->name('contrats');
});