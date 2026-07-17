<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Setting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminController extends Controller
{

    public function dashboard()
    {
        
        return view('admin.dashboard');
    }


public function createProduct()
{
    try {

        $categories = DB::table('categories')
            ->orderBy('display_order')
            ->get();

        // dd([
        //     'status' => 'controller reached',
        //     'categories_count' => $categories->count(),
        //     'categories' => $categories
        // ]);

        return view(
            'admin.products.create',
            compact('categories')
        );

    } catch (\Exception $e) {

        dd([
            'ERROR' => $e->getMessage(),
            'FILE' => $e->getFile(),
            'LINE' => $e->getLine()
        ]);

    }
}

    public function products()
{
    $products = DB::table('products')
        ->leftJoin('product_image_pairs', 'products.id', '=', 'product_image_pairs.product_id')
        ->select(
            'products.*',
            'product_image_pairs.image_url_default',
            'product_image_pairs.image_url_hover'
        )
        ->orderBy('products.id', 'desc')
        ->get();

    return view(
        'admin.products.index',
        compact('products')
    );
}



 public function storeProduct(Request $request)
{
    $request->validate([
        'product_code' => 'required|unique:products',
        'title' => 'required',
        'price' => 'required|numeric',
        'sale_price' => 'nullable|numeric|min:0|lt:price',
        'category' => 'required',
        'image_default' => 'required|image',
        'image_hover' => 'nullable|image',
        'stock_quantity' => 'nullable|integer|min:0',
    ]);

    $defaultPath = null;
    $hoverPath = null;

    if ($request->hasFile('image_default')) {
        $file = $request->file('image_default');

        $name = time() . '_default.' . $file->extension();

        $file->move(public_path(), $name);

        $defaultPath = $name;
    }

    if ($request->hasFile('image_hover')) {
        $file = $request->file('image_hover');

        $name = time() . '_hover.' . $file->extension();

        $file->move(public_path(), $name);

        $hoverPath = $name;
    }

    $productId = DB::table('products')->insertGetId([
        'product_code' => $request->product_code,
        'title' => $request->title,
        'price' => $request->price,
        'sale_price' => $request->filled('sale_price') ? $request->sale_price : null,
        'category' => $request->category,
        'description' => $request->description,
        'is_featured' => $request->has('is_featured'),
        'stock_quantity' => $request->stock_quantity !== null && $request->stock_quantity !== '' ? $request->stock_quantity : null,
    ]);

    DB::table('product_image_pairs')->insert([
    'product_id' => $productId,
    'image_url_default' => $defaultPath,
    'image_url_hover' => $hoverPath ?? $defaultPath,
    'alt_text' => $request->title,
]);

    return redirect()
        ->back()
        ->with('success', 'Product created successfully');
}

        public function createCollaboration()
{
    return view('admin.collaboration.create');
}

public function editProduct($id)
{
    $product = DB::table('products')
        ->leftJoin('product_image_pairs', 'products.id', '=', 'product_image_pairs.product_id')
        ->select(
            'products.*',
            'product_image_pairs.image_url_default',
            'product_image_pairs.image_url_hover'
        )
        ->where('products.id', $id)
        ->first();

    if (!$product) {
        abort(404);
    }

    $categories = DB::table('categories')
        ->orderBy('display_order')
        ->get();

    return view(
        'admin.products.edit',
        compact('product', 'categories')
    );
}

public function updateProduct(Request $request, $id)
{
    $request->validate([
        'product_code' => 'required|unique:products,product_code,' . $id,
        'title' => 'required',
        'price' => 'required|numeric',
        'sale_price' => 'nullable|numeric|min:0|lt:price',
        'category' => 'required',
        'image_default' => 'nullable|image',
        'image_hover' => 'nullable|image',
        'stock_quantity' => 'nullable|integer|min:0',
    ]);

    $imagePair = DB::table('product_image_pairs')
        ->where('product_id', $id)
        ->first();

    $defaultPath = $imagePair->image_url_default ?? null;
    $hoverPath = $imagePair->image_url_hover ?? null;

    if ($request->hasFile('image_default')) {
        $file = $request->file('image_default');
        $name = time() . '_default.' . $file->extension();
        $file->move(public_path(), $name);
        $defaultPath = $name;
    }

    if ($request->hasFile('image_hover')) {
        $file = $request->file('image_hover');
        $name = time() . '_hover.' . $file->extension();
        $file->move(public_path(), $name);
        $hoverPath = $name;
    }

    DB::table('products')
        ->where('id', $id)
        ->update([
            'product_code' => $request->product_code,
            'title' => $request->title,
            'price' => $request->price,
            'sale_price' => $request->filled('sale_price') ? $request->sale_price : null,
            'category' => $request->category,
            'description' => $request->description,
            'is_featured' => $request->has('is_featured'),
            'stock_quantity' => $request->stock_quantity !== null && $request->stock_quantity !== '' ? $request->stock_quantity : null,
        ]);

    DB::table('product_image_pairs')
        ->where('product_id', $id)
        ->update([
            'image_url_default' => $defaultPath,
            'image_url_hover' => $hoverPath ?? $defaultPath,
            'alt_text' => $request->title,
        ]);

    return redirect()
        ->back()
        ->with('success', 'Product updated successfully');
}

public function deleteProduct($id)
{
    DB::table('product_image_pairs')
        ->where('product_id', $id)
        ->delete();

    DB::table('products')
        ->where('id', $id)
        ->delete();

    return redirect()
        ->back()
        ->with('success', 'Product deleted successfully');
}

/* ---------------- Newsletter subscribers ---------------- */

public function subscribers()
{
    $subscribers = DB::table('subscribers')
        ->orderByDesc('created_at')
        ->paginate(50);

    $total = DB::table('subscribers')->where('active', true)->count();

    return view('admin.subscribers.index', compact('subscribers', 'total'));
}

public function exportSubscribers()
{
    $rows = DB::table('subscribers')
        ->where('active', true)
        ->orderBy('created_at')
        ->get(['email', 'source', 'created_at']);

    $filename = 'imprint-subscribers-' . date('Y-m-d') . '.csv';

    return response()->streamDownload(function () use ($rows) {
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Email', 'Source', 'Subscribed At']);
        foreach ($rows as $r) {
            fputcsv($out, [$r->email, $r->source, $r->created_at]);
        }
        fclose($out);
    }, $filename, ['Content-Type' => 'text/csv']);
}

/* ---------------- Riders wall (community photos) ---------------- */

public function riders()
{
    $riders = DB::table('rider_photos')
        ->orderBy('display_order')
        ->orderByDesc('id')
        ->get();

    return view('admin.riders.index', compact('riders'));
}

public function storeRider(Request $request)
{
    $request->validate([
        'photo'         => 'required|image|max:20480',
        'rider_name'    => 'nullable|string|max:120',
        'social_handle' => 'nullable|string|max:120',
        'caption'       => 'nullable|string|max:255',
        'jersey'        => 'nullable|string|max:120',
        'display_order' => 'nullable|integer|min:0',
    ]);

    $name = 'rider_' . time() . '_' . Str::random(5) . '.webp';
    $this->saveResizedWebp($request->file('photo')->getPathname(), public_path($name));

    DB::table('rider_photos')->insert([
        'image_path'    => $name,
        'rider_name'    => $request->rider_name,
        'social_handle' => $request->social_handle ? ltrim($request->social_handle, '@') : null,
        'caption'       => $request->caption,
        'jersey'        => $request->jersey,
        'display_order' => $request->display_order ?? 0,
        'active'        => true,
        'created_at'    => now(),
        'updated_at'    => now(),
    ]);

    return redirect()->back()->with('success', 'Rider photo added.');
}

public function toggleRider($id)
{
    $rider = DB::table('rider_photos')->where('id', $id)->first();
    if (!$rider) {
        return redirect()->back()->with('error', 'Photo not found.');
    }

    DB::table('rider_photos')->where('id', $id)->update([
        'active'     => !$rider->active,
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Photo ' . ($rider->active ? 'hidden' : 'shown') . '.');
}

public function deleteRider($id)
{
    $rider = DB::table('rider_photos')->where('id', $id)->first();
    if ($rider) {
        // Only remove uploads this feature created — never touch product artwork.
        if (Str::startsWith($rider->image_path, 'rider_') && is_file(public_path($rider->image_path))) {
            @unlink(public_path($rider->image_path));
        }
        DB::table('rider_photos')->where('id', $id)->delete();
    }

    return redirect()->back()->with('success', 'Rider photo deleted.');
}

/**
 * Downscale an uploaded photo and write it out as WebP, so the riders wall
 * never ends up serving multi-megabyte originals.
 */
private function saveResizedWebp(string $sourcePath, string $destPath, int $maxDim = 1400, int $quality = 82): void
{
    [$w, $h, $type] = getimagesize($sourcePath);

    $src = match ($type) {
        IMAGETYPE_JPEG => imagecreatefromjpeg($sourcePath),
        IMAGETYPE_PNG  => imagecreatefrompng($sourcePath),
        IMAGETYPE_WEBP => imagecreatefromwebp($sourcePath),
        IMAGETYPE_GIF  => imagecreatefromgif($sourcePath),
        default        => null,
    };

    if (!$src) {
        return;
    }

    imagepalettetotruecolor($src);
    $scale = min(1, $maxDim / max($w, $h));
    $nw = max(1, (int) round($w * $scale));
    $nh = max(1, (int) round($h * $scale));

    $dst = imagecreatetruecolor($nw, $nh);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    imagealphablending($dst, true);
    imagesavealpha($dst, true);
    imagewebp($dst, $destPath, $quality);

    imagedestroy($src);
    imagedestroy($dst);
}

public function storeCollaboration(Request $request)
{
    $request->validate([
        'product_code' => 'required|unique:collaborations',
        'title' => 'required',
        'brand' => 'required',
        'price' => 'required|numeric',
        'image_url' => 'required|image',
    ]);

    $imagePath = null;

    if ($request->hasFile('image_url')) {
        $file = $request->file('image_url');

        $name = time() . '_collaboration.' . $file->extension();

        $file->move(public_path(), $name);

        $imagePath = $name;
    }

    DB::table('collaborations')->insert([
        'product_code' => $request->product_code,
        'title' => $request->title,
        'brand' => $request->brand,
        'price' => $request->price,
        'image_url' => $imagePath,
        'description' => $request->description,
        'is_limited' => $request->has('is_limited'),
        'display_order' => $request->display_order ?? 0,
    ]);

    return redirect()
        ->back()
        ->with('success', 'Collaboration created successfully');
}

public function collaborations()
{
    $collaborations = DB::table('collaborations')
        ->orderBy('display_order')
        ->orderBy('id', 'desc')
        ->get();

    return view(
        'admin.collaboration.index',
        compact('collaborations')
    );
}

public function orders()
{
    $orders = DB::table('orders')
        ->orderBy('created_at', 'desc')
        ->paginate(20);

    // attach item counts
    $ids = $orders->pluck('id');
    $counts = DB::table('order_items')
        ->whereIn('order_id', $ids)
        ->select('order_id', DB::raw('SUM(quantity) as qty'))
        ->groupBy('order_id')
        ->pluck('qty', 'order_id');

    $orders->getCollection()->transform(function ($o) use ($counts) {
        $o->item_count = (int) ($counts[$o->id] ?? 0);
        return $o;
    });

    return view('admin.orders.index', compact('orders'));
}

public function updateOrderStatus(Request $request, $id)
{
    $request->validate([
        'order_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
    ]);

    $order = DB::table('orders')->where('id', $id)->first();
    if (!$order) {
        return redirect()->back()->with('error', 'Order not found.');
    }

    $newStatus = $request->order_status;
    $isNewlyCancelled = $newStatus === 'cancelled' && $order->order_status !== 'cancelled';

    DB::transaction(function () use ($id, $newStatus, $isNewlyCancelled) {
        DB::table('orders')->where('id', $id)->update([
            'order_status' => $newStatus,
            'updated_at'   => now(),
        ]);

        if ($isNewlyCancelled) {
            // Give back the stock this order reserved at checkout. Untracked
            // products (stock_quantity = NULL) are a no-op here since SQL
            // arithmetic on NULL stays NULL — matches how the decrement on
            // checkout skips them too.
            foreach (DB::table('order_items')->where('order_id', $id)->get() as $item) {
                DB::table('products')->where('id', $item->product_id)->increment('stock_quantity', $item->quantity);
            }
        }
    });

    if ($order->order_status !== $newStatus) {
        $this->sendOrderStatusEmail($order, $newStatus);
    }

    return redirect()->back()->with('success', 'Order status updated.');
}

private function sendOrderStatusEmail($order, string $status): void
{
    $copy = [
        'pending'    => ['Order Received', "We've received your order and it's currently pending confirmation."],
        'processing' => ['Order Processing', 'Good news — your order is now being processed and prepared.'],
        'shipped'    => ['Order Shipped! 📦', "Your order is on its way! We'll get it to you as soon as possible."],
        'delivered'  => ['Order Delivered! ✅', 'Your order has been delivered. We hope you love it!'],
        'cancelled'  => ['Order Cancelled', 'Your order has been cancelled. Please contact us if you have any questions.'],
    ][$status] ?? ['Order Update', 'Your order status has been updated.'];

    try {
        Mail::send('emails.order-status-update', [
            'orderNumber'    => $order->order_number,
            'name'           => $order->customer_name,
            'status'         => $status,
            'statusHeadline' => $copy[0],
            'statusMessage'  => $copy[1],
            'orderUrl'       => url('/order/' . $order->order_number),
        ], function ($m) use ($order, $status) {
            $m->to($order->customer_email, $order->customer_name)
              ->subject("Order {$order->order_number} — " . ucfirst($status) . ' — Imprint Customs');
        });
    } catch (\Throwable $e) {
        Log::error('Order status email failed: ' . $e->getMessage());
    }
}


public function coupons()
{
    $coupons = Coupon::orderByDesc('id')->get();
    return view('admin.coupons.index', compact('coupons'));
}

public function createCoupon()
{
    return view('admin.coupons.create');
}

public function storeCoupon(Request $request)
{
    $request->validate([
        'code'              => 'required|string|max:50|unique:coupons,code',
        'type'              => 'required|in:percent,fixed',
        'value'             => 'required|numeric|min:0.01',
        'min_order_amount'  => 'nullable|numeric|min:0',
        'usage_limit'       => 'nullable|integer|min:1',
        'expires_at'        => 'nullable|date',
    ]);

    Coupon::create([
        'code'             => strtoupper($request->code),
        'type'             => $request->type,
        'value'            => $request->value,
        'min_order_amount' => $request->min_order_amount ?? 0,
        'usage_limit'      => $request->usage_limit,
        'active'           => $request->boolean('active', true),
        'expires_at'       => $request->expires_at,
    ]);

    return redirect('/admin/coupons')->with('success', 'Coupon created.');
}

public function toggleCoupon($id)
{
    $coupon = Coupon::findOrFail($id);
    $coupon->update(['active' => !$coupon->active]);
    return redirect('/admin/coupons')->with('success', 'Coupon updated.');
}

public function deleteCoupon($id)
{
    Coupon::findOrFail($id)->delete();
    return redirect('/admin/coupons')->with('success', 'Coupon deleted.');
}

public function reports()
{
    $totalProducts =
    DB::table('products')->count();

    $featuredProducts =
    DB::table('products')
    ->where('is_featured',1)
    ->count();

    $totalCollaborations =
    DB::table('collaborations')
    ->count();

    $limitedCollaborations =
    DB::table('collaborations')
    ->where('is_limited',1)
    ->count();

    $categories =
    DB::table('products')
    ->select(
        'category',
        DB::raw('COUNT(*) as total')
    )
    ->groupBy('category')
    ->get();

    return view(
        'admin.reports.index',
        compact(
            'totalProducts',
            'featuredProducts',
            'totalCollaborations',
            'limitedCollaborations',
            'categories'
        )
    );
}

public function settings()
{
    $settings = Setting::pluck('value', 'key');
    return view('admin.settings.index', compact('settings'));
}

public function updateSettings(Request $request)
{
    $request->validate([
        'store_email'             => 'nullable|email|max:255',
        'store_phone_primary'     => 'nullable|string|max:50',
        'store_phone_secondary'   => 'nullable|string|max:50',
        'store_address'           => 'nullable|string|max:500',
        'order_notification_email' => 'nullable|email|max:255',
        'facebook_url'            => 'nullable|url|max:500',
        'instagram_url'           => 'nullable|url|max:500',
        'youtube_url'             => 'nullable|url|max:500',
        'tiktok_url'              => 'nullable|url|max:500',
        'announcement_text'       => 'nullable|string|max:500',
    ]);

    foreach ($request->only([
        'store_email', 'store_phone_primary', 'store_phone_secondary', 'store_address',
        'order_notification_email', 'facebook_url', 'instagram_url', 'youtube_url',
        'tiktok_url', 'announcement_text',
    ]) as $key => $value) {
        Setting::set($key, $value);
    }

    return redirect('/admin/settings')->with('success', 'Settings updated.');
}

public function pancakeLogs()
{
    $logs = DB::table('pancake_webhook_logs')->orderByDesc('id')->limit(100)->get();
    $webhookUrl = url('/webhooks/pancake');
    $webhookHeader = config('services.pancake.webhook_header');

    return view('admin.pancake.index', compact('logs', 'webhookUrl', 'webhookHeader'));
}


}

