<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FeaturedProductsController extends Controller
{
    /**
     * Get featured products with their default and hover images
     * Limited to 5 products for the featured section
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFeaturedProducts()
    {
        try {
            // Get featured products (limit to 5)
            $products = DB::table('products')
                ->where('is_featured', 1)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
            
            // If no featured products, return empty array
            if ($products->isEmpty()) {
                return response()->json([]);
            }
            
            // Get images for each product
            foreach ($products as $product) {
                // Get the image pair with lowest display_order
                $imagePair = DB::table('product_image_pairs')
                    ->where('product_id', $product->id)
                    ->orderBy('display_order', 'asc')
                    ->first();
                
                if ($imagePair) {
                    // Use the values exactly as stored in the database
                    // image_url_default = NEONEL.png (default image)
                    // image_url_hover = 21.png (hover image)
                    $product->default_image = $imagePair->image_url_default;
                    $product->hover_image = $imagePair->image_url_hover ?? $imagePair->image_url_default;
                    $product->alt_text = $imagePair->alt_text ?? $product->title;
                    
                    // Debug logging (remove in production)
                    Log::info('Product images loaded', [
                        'product_id' => $product->id,
                        'default' => $product->default_image,
                        'hover' => $product->hover_image
                    ]);
                } else {
                    // Fallback to placeholder
                    $product->default_image = $this->getPlaceholderImage($product->category);
                    $product->hover_image = $product->default_image;
                    $product->alt_text = $product->title;
                }
                
                // Get category name if needed
                if (!empty($product->category)) {
                    $category = DB::table('categories')
                        ->where('name', $product->category)
                        ->orWhere('slug', $product->category)
                        ->first();
                    
                    $product->category_name = $category ? $category->name : $product->category;
                } else {
                    $product->category_name = 'Collection';
                }
            }
            
            return response()->json($products);
            
        } catch (\Exception $e) {
            Log::error('Featured Products API Error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Unable to load products',
                'message' => config('app.debug') ? $e->getMessage() : 'Server error'
            ], 500);
        }
    }
    
    /**
     * Get a placeholder image based on category
     */
    private function getPlaceholderImage($category = null)
    {
        $category = strtolower($category ?? '');
        
        if (str_contains($category, 'apparel') || str_contains($category, 'shirt') || str_contains($category, 'hoodie')) {
            return 'https://placehold.co/600x600/1a1a1a/fff?text=Apparel';
        }
        if (str_contains($category, 'accessorie') || str_contains($category, 'bag') || str_contains($category, 'cap')) {
            return 'https://placehold.co/600x600/2a2a2a/fff?text=Accessories';
        }
        
        return 'https://placehold.co/600x600/111/fff?text=Imprint+Customs';
    }
}