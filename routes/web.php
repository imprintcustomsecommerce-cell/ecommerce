<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FeaturedProductsController;
use App\Http\Controllers\CollaborationController; 

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

// Product routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});

// API routes (prefix with /api for clarity)
Route::prefix('api')->group(function () {
    Route::get('/featured-products', [FeaturedProductsController::class, 'getFeaturedProducts']);
    Route::get('/collaborations', [CollaborationController::class, 'getCollaborations']);
    Route::get('/products', [ProductController::class, 'index']); // Add this for search
});

// routes/web.php
Route::get('/accessories', [App\Http\Controllers\AccessoriesController::class, 'index'])->name('accessories');

// routes/api.php
Route::get('/accessories', [App\Http\Controllers\AccessoriesController::class, 'getAccessories']);
Route::get('/accessories/{category}', [App\Http\Controllers\AccessoriesController::class, 'getAccessories']);

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';