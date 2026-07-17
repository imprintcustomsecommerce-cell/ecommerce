<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FeaturedProductsController;
use App\Http\Controllers\CollaborationController; 
use App\Http\Controllers\AccessoriesController;
use App\Http\Controllers\ApparelController;
use App\Http\Controllers\DesignRequestController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\PancakeWebhookController;
use App\Http\Controllers\PaymongoWebhookController;

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\AdminAuthController;
use App\Http\Middleware\AdminMiddleware;

Route::get('/', function () {
    return view('app');
})->name('home');

// Product routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::post('/product/{id}/reviews', [ReviewController::class, 'store'])
    ->middleware(['auth', 'throttle:10,1'])
    ->name('reviews.store');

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
Route::get('/wishlist', fn() => view('wishlist'))->name('wishlist');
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
Route::get('/riders', function () {
    $riders = DB::table('rider_photos')
        ->where('active', true)
        ->orderBy('display_order')
        ->orderByDesc('id')
        ->get();

    return view('riders', compact('riders'));
})->name('riders');

// ============ Newsletter ============
Route::post('/subscribe', function (\Illuminate\Http\Request $request) {
    // Honeypot — bots fill hidden fields; pretend success and drop it.
    if ($request->filled('company')) {
        return response()->json(['ok' => true, 'message' => 'Thanks for subscribing!']);
    }

    $data = $request->validate([
        'email' => 'required|email:rfc|max:255',
    ]);

    $email = strtolower(trim($data['email']));
    $db = \Illuminate\Support\Facades\DB::table('subscribers');

    if ($existing = $db->where('email', $email)->first()) {
        // Re-subscribing is a no-op success; re-activate if they'd opted out,
        // but keep the original signup date.
        if (!$existing->active) {
            $db->where('id', $existing->id)->update(['active' => true, 'updated_at' => now()]);
        }
    } else {
        $db->insert([
            'email' => $email, 'source' => 'homepage', 'active' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    return response()->json(['ok' => true, 'message' => 'Thanks for subscribing!']);
})->middleware('throttle:5,1')->name('subscribe');

// ============ Cart & Checkout ============
Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/order/{orderNumber}', [OrderController::class, 'confirmation'])->name('order.confirmation');
Route::get('/order/{orderNumber}/payment-status', [OrderController::class, 'paymentStatus'])
    ->middleware('throttle:30,1')
    ->name('order.payment-status');
Route::post('/order/{orderNumber}/cancel-pending', [OrderController::class, 'cancelPending'])
    ->middleware('throttle:20,1')
    ->name('order.cancel-pending');
Route::post('/coupon/validate', [CouponController::class, 'validateCode'])
    ->middleware('throttle:20,1')
    ->name('coupon.validate');

// ============ Admin authentication (public) ============
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Customer account
Route::middleware(['auth'])->group(function () {
    Route::get('account', function () {
        $user = auth()->user();
        $orders = DB::table('orders')
            ->where('customer_email', $user->email)
            ->orderByDesc('id')
            ->get();

        return view('account', compact('user', 'orders'));
    })->name('account');
});


// ============ Admin panel (protected by admin login) ============
Route::middleware(AdminMiddleware::class)->group(function () {

    Route::get('/dashboard', function () {
        $totalProducts = DB::table('products')->count();
        $totalCollaborations = DB::table('collaborations')->count();
        $totalOrders = DB::table('orders')->count();
        $pendingOrders = DB::table('orders')->where('order_status', 'pending')->count();
        $designRequests = DB::table('design_requests')->count();
        $newDesignRequests = DB::table('design_requests')->where('status', 'new')->count();
        $recentDesignRequests = DB::table('design_requests')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCollaborations',
            'totalOrders',
            'pendingOrders',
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

    // Newsletter subscribers
    Route::get('/admin/subscribers', [AdminController::class, 'subscribers']);
    Route::get('/admin/subscribers/export', [AdminController::class, 'exportSubscribers']);

    // Riders wall
    Route::get('/admin/riders', [AdminController::class, 'riders']);
    Route::post('/admin/riders/store', [AdminController::class, 'storeRider']);
    Route::post('/admin/riders/{id}/toggle', [AdminController::class, 'toggleRider']);
    Route::delete('/admin/riders/{id}', [AdminController::class, 'deleteRider']);

    // Orders & Reports
    Route::get('/admin/orders', [AdminController::class, 'orders']);
    Route::post('/admin/orders/{id}/status', [AdminController::class, 'updateOrderStatus']);
    Route::get('/admin/reports', [AdminController::class, 'reports']);

    // Coupons
    Route::get('/admin/coupons', [AdminController::class, 'coupons']);
    Route::get('/admin/coupons/create', [AdminController::class, 'createCoupon']);
    Route::post('/admin/coupons/store', [AdminController::class, 'storeCoupon']);
    Route::post('/admin/coupons/{id}/toggle', [AdminController::class, 'toggleCoupon']);
    Route::delete('/admin/coupons/{id}', [AdminController::class, 'deleteCoupon']);

    // Design / quote requests
    Route::get('/admin/quotes', [DesignRequestController::class, 'index']);
    Route::post('/admin/quotes/{id}/status', [DesignRequestController::class, 'updateStatus']);

    // Account
    Route::get('/admin/password', [AdminAuthController::class, 'showChangePassword'])->name('admin.password');
    Route::post('/admin/password', [AdminAuthController::class, 'updatePassword']);

    // Settings
    Route::get('/admin/settings', [AdminController::class, 'settings']);
    Route::post('/admin/settings', [AdminController::class, 'updateSettings']);

    // Pancake connection
    Route::get('/admin/pancake', [AdminController::class, 'pancakeLogs']);
});

// Pancake webhook receiver (external — no CSRF, excluded in bootstrap/app.php)
Route::post('/webhooks/pancake', [PancakeWebhookController::class, 'handle']);

// PayMongo webhook receiver (external — no CSRF, excluded in bootstrap/app.php)
Route::post('/webhooks/paymongo', [PaymongoWebhookController::class, 'handle']);

// Sitemap for SEO
Route::get('/sitemap.xml', function () {
    $urls = [
        ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
        ['loc' => url('/apparel'), 'priority' => '0.9', 'changefreq' => 'daily'],
        ['loc' => url('/accessories'), 'priority' => '0.9', 'changefreq' => 'daily'],
        ['loc' => url('/customized'), 'priority' => '0.8', 'changefreq' => 'weekly'],
        ['loc' => url('/collaboration'), 'priority' => '0.8', 'changefreq' => 'weekly'],
        ['loc' => url('/sale'), 'priority' => '0.8', 'changefreq' => 'daily'],
        ['loc' => url('/faqs'), 'priority' => '0.5', 'changefreq' => 'monthly'],
        ['loc' => url('/sizechart'), 'priority' => '0.5', 'changefreq' => 'monthly'],
        ['loc' => url('/locations'), 'priority' => '0.5', 'changefreq' => 'monthly'],
        ['loc' => url('/about'), 'priority' => '0.5', 'changefreq' => 'monthly'],
    ];

    $products = DB::table('products')->select('id', 'created_at')->get();
    foreach ($products as $p) {
        $urls[] = ['loc' => url('/product/' . $p->id), 'priority' => '0.7', 'changefreq' => 'weekly', 'lastmod' => $p->created_at ? date('Y-m-d', strtotime($p->created_at)) : null];
    }

    return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
});

// Include additional route files
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';