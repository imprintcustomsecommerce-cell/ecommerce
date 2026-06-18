<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FeaturedProductsController;
use App\Http\Controllers\CollaborationController; 
use App\Http\Controllers\AccessoriesController;
use App\Http\Controllers\ApparelController;
use App\Http\Controllers\DesignRequestController;
use App\Http\Controllers\OrderController;

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\AdminAuthController;
use App\Http\Middleware\AdminMiddleware;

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
Route::get('/customize', fn() => view('customize'))->name('customize');
Route::post('/customize/quote', [DesignRequestController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('customize.quote');
Route::get('/collaboration', fn() => view('collaboration'))->name('collaboration');
Route::get('/collaboration/{id}', [CollaborationController::class, 'show'])->whereNumber('id')->name('collaboration.show');
Route::get('/about', fn() => view('about'))->name('about');

// ============ Cart & Checkout ============
Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/order/{orderNumber}', [OrderController::class, 'confirmation'])->name('order.confirmation');

// ============ Admin authentication (public) ============
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Authentication routes
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});


// ============ Admin panel (protected by admin login) ============
Route::middleware(AdminMiddleware::class)->group(function () {

    Route::get('/dashboard', function () {
        $designRequests = DB::table('design_requests')->count();
        $newDesignRequests = DB::table('design_requests')->where('status', 'new')->count();
        $recentDesignRequests = DB::table('design_requests')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'designRequests',
            'newDesignRequests',
            'recentDesignRequests'
        ));
    })->name('admin.dashboard');

    // Products
    Route::get('/admin/products', [AdminController::class, 'products']);
    Route::get('/admin/products/create', [AdminController::class, 'createProduct']);
    Route::post('/admin/products/store', [AdminController::class, 'storeProduct']);
    Route::get('/admin/products/edit/{id}', [AdminController::class, 'editProduct']);
    Route::post('/admin/products/update/{id}', [AdminController::class, 'updateProduct']);
    Route::delete('/admin/products/delete/{id}', [AdminController::class, 'deleteProduct']);

    // Collaborations
    Route::get('/admin/collaborations', [AdminController::class, 'collaborations']);
    Route::get('/admin/collaborations/create', [AdminController::class, 'createCollaboration']);
    Route::post('/admin/collaborations/store', [AdminController::class, 'storeCollaboration']);

    // Orders & Reports
    Route::get('/admin/orders', [AdminController::class, 'orders']);
    Route::post('/admin/orders/{id}/status', [AdminController::class, 'updateOrderStatus']);
    Route::get('/admin/reports', [AdminController::class, 'reports']);

    // Design / quote requests
    Route::get('/admin/quotes', [DesignRequestController::class, 'index']);
    Route::post('/admin/quotes/{id}/status', [DesignRequestController::class, 'updateStatus']);

    // Account
    Route::get('/admin/password', [AdminAuthController::class, 'showChangePassword'])->name('admin.password');
    Route::post('/admin/password', [AdminAuthController::class, 'updatePassword']);
});

// Include additional route files
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';