<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FeaturedProductsController;
use App\Http\Controllers\CollaborationController; 
use App\Http\Controllers\AccessoriesController;
use App\Http\Controllers\ApparelController;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

// Product routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// ============ API Routes (must come BEFORE web routes with parameters) ============
Route::prefix('api')->group(function () {
    Route::get('/featured-products', [FeaturedProductsController::class, 'getFeaturedProducts']);
    Route::get('/collaborations', [CollaborationController::class, 'getCollaborations']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/accessories', [AccessoriesController::class, 'getAccessories']);
    Route::get('/apparel', [ApparelController::class, 'getApparel']);
});

// ============ Web Routes (HTML pages) ============
Route::get('/apparel', [ApparelController::class, 'index'])->name('apparel');
Route::get('/accessories', [AccessoriesController::class, 'index'])->name('accessories');
Route::get('/faqs', fn() => view('faqs'))->name('faqs');
Route::get('/sizechart', fn() => view('sizechart'))->name('sizechart');
Route::get('/locations', fn() => view('locations'))->name('locations');
Route::get('/sale', fn() => view('sale'))->name('sale');
Route::get('/customized', fn() => view('customized'))->name('customized');
Route::get('/collaboration', fn() => view('collaboration'))->name('collaboration');
Route::get('/about', fn() => view('about'))->name('about');

// Authentication routes
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});


    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

// Include additional route files
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';