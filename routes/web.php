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

use App\Http\Controllers\admin\AdminController;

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
Route::post('/customize/quote', [DesignRequestController::class, 'store'])->name('customize.quote');
Route::get('/collaboration', fn() => view('collaboration'))->name('collaboration');
Route::get('/about', fn() => view('about'))->name('about');

Route::get('/admin/products', function () {
    return view('admin.products.index');
});

Route::get('/admin/products/create', function () {
    return view('admin.products.create');
});

Route::get('/admin/collaborations', function () {
    return view('admin.collaborations.index');
});

Route::get('/admin/collaborations/create', function () {
    return view('admin.collaborations.create');
});

Route::get('/admin/orders', function () {
    return view('admin.orders.index');
});

Route::get('/admin/reports', function () {
    return view('admin.reports.index');
});

// Authentication routes
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});


Route::prefix('admin')->group(function () {

    Route::get(
        '/products/create',
        [AdminController::class, 'createProduct']
    );

    Route::post(
        '/products/store',
        [AdminController::class, 'storeProduct']
    );

    Route::get(
    '/products',
    [AdminController::class, 'products']
);

    Route::get(
    '/collaborations/create',
    [AdminController::class, 'createCollaboration']
);

Route::post(
    '/collaborations/store',
    [AdminController::class, 'storeCollaboration']
);

    Route::get(
    '/collaborations',
    [AdminController::class, 'collaborations']
);

Route::get(
    '/orders',
    [AdminController::class, 'orders']
);

Route::get(
    '/reports',
    [AdminController::class, 'reports']
);

});

// Custom design / quote requests
Route::get('/admin/quotes', [DesignRequestController::class, 'index']);
Route::post('/admin/quotes/{id}/status', [DesignRequestController::class, 'updateStatus']);

Route::get('/admin/products/edit/{id}', [AdminController::class, 'editProduct']);
Route::post('/admin/products/update/{id}', [AdminController::class, 'updateProduct']);
Route::delete('/admin/products/delete/{id}', [AdminController::class, 'deleteProduct']);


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

// Include additional route files
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';