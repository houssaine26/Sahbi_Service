<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\PrestataireController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', function() {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [ServiceController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

// Protected routes
Route::middleware('auth')->group(function () {
    // Admin only CRUD
    Route::middleware(['role:admin'])->group(function() {
        Route::resource('clients',      ClientController::class);
        Route::resource('prestataires', PrestataireController::class);
    });

    // Missions accessible to all authenticated, but controllers/views will filter
    Route::resource('services',     ServiceController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
