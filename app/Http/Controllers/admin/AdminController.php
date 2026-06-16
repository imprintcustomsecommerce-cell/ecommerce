<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        'category' => 'required',
        'image_default' => 'required|image',
        'image_hover' => 'nullable|image',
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
        'category' => $request->category,
        'description' => $request->description,
        'is_featured' => $request->has('is_featured'),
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
        'category' => 'required',
        'image_default' => 'nullable|image',
        'image_hover' => 'nullable|image',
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
            'category' => $request->category,
            'description' => $request->description,
            'is_featured' => $request->has('is_featured'),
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

    DB::table('orders')->where('id', $id)->update([
        'order_status' => $request->order_status,
        'updated_at'   => now(),
    ]);

    return redirect()->back()->with('success', 'Order status updated.');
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




}

