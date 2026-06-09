<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        try {
            if ($request->wantsJson() || $request->is('api/*')) {
                // Join products with product_image_pairs to get images
                $products = DB::table('products')
                    ->leftJoin('product_image_pairs', 'products.id', '=', 'product_image_pairs.product_id')
                    ->select(
                        'products.*',
                        'product_image_pairs.image_url_default',
                        'product_image_pairs.image_url_hover',
                        'product_image_pairs.alt_text'
                    )
                    ->get();
                
                return response()->json($products->map(function($product) {
                    // Add leading slash to image paths if needed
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
                        'description' => $product->description ?? '',
                        'default_image' => $defaultImage,
                        'hover_image' => $hoverImage,
                        'alt_text' => $product->alt_text ?? '',
                        'category_name' => null,
                        'category' => null,
                    ];
                }));
            }
            
            // For regular requests
            $products = DB::table('products')
                ->leftJoin('product_image_pairs', 'products.id', '=', 'product_image_pairs.product_id')
                ->select('products.*', 'product_image_pairs.image_url_default', 'product_image_pairs.image_url_hover')
                ->get();
                
            return response()->json($products);
            
        } catch (\Exception $e) {
            Log::error('Product index error: ' . $e->getMessage());
            
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'error' => 'Failed to load products',
                    'message' => $e->getMessage()
                ], 500);
            }
            
            throw $e;
        }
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
                return response()->json(['error' => 'Product not found'], 404);
            }
            
            if (request()->wantsJson()) {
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
            
            return response()->json($product);
            
        } catch (\Exception $e) {
            Log::error('Product show error: ' . $e->getMessage());
            return response()->json(['error' => 'Product not found'], 404);
        }
    }
}