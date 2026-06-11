<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

// Panel admin uniquement : la racine renvoie vers le tableau de bord
// (qui exige une authentification) ou vers la page de connexion.
Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Gestion des produits & stock
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/stock', [StockMovementController::class, 'store'])
        ->name('products.stock.store');

    // Gestion des catégories (pas de page show)
    Route::resource('categories', CategoryController::class)->except('show');

    // Gestion des clients (pas de page show)
    Route::resource('customers', CustomerController::class)->except('show');
});

require __DIR__.'/auth.php';
