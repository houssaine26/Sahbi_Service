<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PrestataireController;
use App\Http\Controllers\ServiceController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Marketplace
    Route::get('/marketplace/offers', [MarketplaceController::class, 'offers'])->name('marketplace.offers');
    Route::get('/marketplace/offers/create', [MarketplaceController::class, 'createOffer'])->name('marketplace.createOffer');
    Route::post('/marketplace/offers', [MarketplaceController::class, 'storeOffer'])->name('marketplace.storeOffer');
    
    Route::get('/marketplace/requests', [MarketplaceController::class, 'requests'])->name('marketplace.requests');
    Route::get('/marketplace/requests/create', [MarketplaceController::class, 'createRequest'])->name('marketplace.createRequest');
    Route::post('/marketplace/requests', [MarketplaceController::class, 'storeRequest'])->name('marketplace.storeRequest');
    
    Route::post('/marketplace/offers/{post}/accept', [MarketplaceController::class, 'acceptOffer'])->name('marketplace.acceptOffer');
    Route::post('/marketplace/requests/{post}/accept', [MarketplaceController::class, 'acceptRequest'])->name('marketplace.acceptRequest');

    // Admin Resources (would ideally be behind 'role:admin')
    Route::resource('clients', ClientController::class);
    Route::resource('prestataires', PrestataireController::class);
    Route::resource('services', ServiceController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
