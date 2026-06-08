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

// API route for featured products
Route::get('/api/featured-products', [FeaturedProductsController::class, 'getFeaturedProducts']);



// API route for collaborations
Route::get('/api/collaborations', [CollaborationController::class, 'getCollaborations']);

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';