<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    // This method handles the WEB route - should return HTML view
    public function index(Request $request)
    {
        // Log for debugging
        Log::info('ProductController@index called', [
            'url' => $request->fullUrl(),
            'wants_json' => $request->wantsJson(),
            'is_api' => $request->is('api/*')
        ]);
        
        // Check if this is an API request
        if ($request->wantsJson() || $request->is('api/*')) {
            // Return JSON for API requests
            $query = DB::table('products')
                ->leftJoin('product_image_pairs', 'products.id', '=', 'product_image_pairs.product_id')
                ->select(
                    'products.*',
                    'product_image_pairs.image_url_default',
                    'product_image_pairs.image_url_hover',
                    'product_image_pairs.alt_text'
                );

            // The Sale page requests ?sale=1 — only products with a real markdown
            // (a sale_price set and genuinely lower than the regular price).
            if ($request->boolean('sale')) {
                $query->whereNotNull('products.sale_price')
                      ->whereColumn('products.sale_price', '<', 'products.price');
            }

            $products = $query->get();

            return response()->json($products->map(function($product) {
                $defaultImage = $product->image_url_default;
                $hoverImage = $product->image_url_hover;
                
                if ($defaultImage && !str_starts_with($defaultImage, 'http') && !str_starts_with($defaultImage, '/')) {
                    $defaultImage = '/' . $defaultImage;
                }
                if ($hoverImage && !str_starts_with($hoverImage, 'http') && !str_starts_with($hoverImage, '/')) {
                    $hoverImage = '/' . $hoverImage;
                }
                
                return [
                    'id' => $product->id,
                    'title' => $product->title ?? 'Untitled',
                    'price' => $product->price,
                    'sale_price' => $product->sale_price,
                    'description' => $product->description ?? '',
                    'default_image' => $defaultImage,
                    'hover_image' => $hoverImage,
                    'alt_text' => $product->alt_text ?? '',
                    'category_name' => null,
                    'category' => $product->category ?? null,
                    'stock_quantity' => $product->stock_quantity,
                ];
            }));
        }
        
        // For WEB requests - return the Blade view
        $category = $request->get('category');
        
        // Fetch products for the view (optional - or let JS fetch via API)
        $products = DB::table('products')
            ->leftJoin('product_image_pairs', 'products.id', '=', 'product_image_pairs.product_id')
            ->select('products.*', 'product_image_pairs.image_url_default', 'product_image_pairs.image_url_hover');
        
        if ($category && $category !== 'All Items') {
            $products->where('products.category', $category);
        }
        
        $products = $products->get();
        
        // Return the products Blade view
        return view('products', [
            'products' => $products,
            'currentCategory' => $category
        ]);
    }
    
    public function show($id)
    {
        try {
            $product = DB::table('products')
                ->leftJoin('product_image_pairs', 'products.id', '=', 'product_image_pairs.product_id')
                ->where('products.id', $id)
                ->select('products.*', 'product_image_pairs.image_url_default', 'product_image_pairs.image_url_hover', 'product_image_pairs.alt_text')
                ->first();
            
            if (!$product) {
                if (request()->wantsJson()) {
                    return response()->json(['error' => 'Product not found'], 404);
                }
                abort(404, 'Product not found');
            }
            
            if (request()->wantsJson() || request()->is('api/*')) {
                return response()->json([
                    'id' => $product->id,
                    'title' => $product->title,
                    'price' => $product->price,
                    'description' => $product->description,
                    'default_image' => $product->image_url_default ? '/' . $product->image_url_default : null,
                    'hover_image' => $product->image_url_hover ? '/' . $product->image_url_hover : null,
                    'alt_text' => $product->alt_text,
                ]);
            }
            
            // All image pairs for the gallery (a product may have several)
            $images = DB::table('product_image_pairs')
                ->where('product_id', $id)
                ->orderBy('display_order')
                ->get();

            // A few related products from the same category
            $related = DB::table('products')
                ->leftJoin('product_image_pairs', 'products.id', '=', 'product_image_pairs.product_id')
                ->where('products.category', $product->category)
                ->where('products.id', '!=', $product->id)
                ->select('products.id', 'products.title', 'products.price', 'products.category', 'product_image_pairs.image_url_default')
                ->limit(4)
                ->get();

            // Reviews & rating summary
            $reviews = DB::table('reviews')
                ->join('users', 'users.id', '=', 'reviews.user_id')
                ->where('reviews.product_id', $id)
                ->select('reviews.*', 'users.name as reviewer_name')
                ->orderByDesc('reviews.created_at')
                ->get();
            $reviewCount = $reviews->count();
            $avgRating = $reviewCount ? round($reviews->avg('rating'), 1) : null;
            $userReview = auth()->check()
                ? $reviews->firstWhere('user_id', auth()->id())
                : null;

            // Return product detail view
            return view('product-detail', [
                'product'      => $product,
                'images'       => $images,
                'related'      => $related,
                'reviews'      => $reviews,
                'reviewCount'  => $reviewCount,
                'avgRating'    => $avgRating,
                'userReview'   => $userReview,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Product show error: ' . $e->getMessage());
            if (request()->wantsJson()) {
                return response()->json(['error' => 'Product not found'], 404);
            }
            abort(404, 'Product not found');
        }
    }
}