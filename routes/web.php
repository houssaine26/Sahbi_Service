<?php

use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PrestataireController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Root → dashboard
Route::get('/', fn() => redirect()->route('dashboard'));

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Protected routes
Route::middleware('auth')->group(function () {

    // ── Public catalogue (all authenticated users) ──
    Route::get('/catalogue',               [CatalogueController::class, 'index'])->name('catalogue.index');
    Route::get('/catalogue/{prestataire}', [CatalogueController::class, 'show'])->name('catalogue.show');

    // ── Public client profile ──
    Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');

    // ── Admin-only CRUD ──
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('clients',      ClientController::class)->except(['show']);
        Route::resource('prestataires', PrestataireController::class);
    });

    // Missions — all authenticated users
    Route::resource('services', ServiceController::class);
    Route::patch('/services/{service}/accept', [ServiceController::class, 'accept'])->name('services.accept');
    Route::patch('/services/{service}/complete', [ServiceController::class, 'complete'])->name('services.complete');
    Route::patch('/services/{service}/cancel', [ServiceController::class, 'cancel'])->name('services.cancel');
    Route::post('/services/{service}/messages', [\App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');

    // Profile
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/professional', [ProfileController::class, 'updateProfessional'])->name('profile.update-professional');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // ── API Search Routes for TomSelect ──
    Route::get('/api/search/clients', function (\Illuminate\Http\Request $request) {
        $q = $request->get('q');
        return \App\Models\Client::when($q, fn($query) => $query->where('name', 'like', "%{$q}%")->orWhere('company', 'like', "%{$q}%"))
            ->select('id', 'name', 'company')->orderBy('name')->take(20)->get()
            ->map(fn($c) => ['value' => $c->id, 'text' => $c->name . ($c->company ? " - {$c->company}" : "")]);
    })->name('api.search.clients');

    Route::get('/api/search/prestataires', function (\Illuminate\Http\Request $request) {
        $q = $request->get('q');
        return \App\Models\Prestataire::when($q, fn($query) => $query->where('name', 'like', "%{$q}%")->orWhere('specialty', 'like', "%{$q}%"))
            ->select('id', 'name', 'specialty')->orderBy('name')->take(20)->get()
            ->map(fn($p) => ['value' => $p->id, 'text' => $p->name . " — " . $p->specialty]);
    })->name('api.search.prestataires');
});

require __DIR__.'/auth.php';
