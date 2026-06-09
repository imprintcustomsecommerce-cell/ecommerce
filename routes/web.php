<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FeaturedProductsController;
use App\Http\Controllers\CollaborationController;
use App\Http\Controllers\AccessoriesController;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

// Product routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// Accessories route - This should return Inertia view
Route::get('/accessories', [AccessoriesController::class, 'index'])->name('accessories');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';