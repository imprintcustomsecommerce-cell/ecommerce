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
     * Uses the oldest (first) product image pair for each product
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
                // Get the OLDEST image pair (lowest ID / earliest created_at)
                // Assuming your product_image_pairs table has 'id' auto-incrementing
                $imagePair = DB::table('product_image_pairs')
                    ->where('product_id', $product->id)
                    ->orderBy('id', 'asc')  // Use oldest by ID (first inserted)
                    // or use: ->orderBy('created_at', 'asc') if you have created_at column
                    ->first();
                
                if ($imagePair) {
                    // Use the values exactly as stored in the database
                    // image_url_default = default image (oldest)
                    // image_url_hover = hover image (oldest)
                    $product->default_image = $imagePair->image_url_default;
                    $product->hover_image = $imagePair->image_url_hover ?? $imagePair->image_url_default;
                    $product->alt_text = $imagePair->alt_text ?? $product->title;
                    
                    // Debug logging (remove in production)
                    Log::info('Product images loaded (oldest pair)', [
                        'product_id' => $product->id,
                        'image_pair_id' => $imagePair->id,
                        'default' => $product->default_image,
                        'hover' => $product->hover_image
                    ]);
                } else {
                    // Fallback to placeholder if no images found
                    $product->default_image = $this->getPlaceholderImage($product->category);
                    $product->hover_image = $product->default_image;
                    $product->alt_text = $product->title;
                    
                    Log::warning('No image pair found for product', [
                        'product_id' => $product->id,
                        'product_code' => $product->product_code
                    ]);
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
     * Alternative method: Get featured products with ALL image pairs
     * Useful if you want to show multiple images per product
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFeaturedProductsWithAllImages()
    {
        try {
            $products = DB::table('products')
                ->where('is_featured', 1)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
            
            if ($products->isEmpty()) {
                return response()->json([]);
            }
            
            foreach ($products as $product) {
                // Get ALL image pairs ordered from oldest to newest
                $imagePairs = DB::table('product_image_pairs')
                    ->where('product_id', $product->id)
                    ->orderBy('id', 'asc')  // Oldest first
                    ->get();
                
                if ($imagePairs->isNotEmpty()) {
                    // Use the oldest pair as default/hover
                    $oldestPair = $imagePairs->first();
                    $product->default_image = $oldestPair->image_url_default;
                    $product->hover_image = $oldestPair->image_url_hover ?? $oldestPair->image_url_default;
                    $product->alt_text = $oldestPair->alt_text ?? $product->title;
                    
                    // Store all images for potential carousel/lightbox use
                    $product->all_images = $imagePairs->map(function($pair) {
                        return [
                            'default' => $pair->image_url_default,
                            'hover' => $pair->image_url_hover,
                            'alt' => $pair->alt_text
                        ];
                    });
                } else {
                    $product->default_image = $this->getPlaceholderImage($product->category);
                    $product->hover_image = $product->default_image;
                    $product->alt_text = $product->title;
                    $product->all_images = [];
                }
                
                // Get category name
                $product->category_name = $product->category ?? 'Collection';
            }
            
            return response()->json($products);
            
        } catch (\Exception $e) {
            Log::error('Featured Products API Error: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to load products'], 500);
        }
    }
    
    /**
     * Get a specific image pair by its ID (oldest, newest, or by position)
     * 
     * @param int $productId
     * @param string $position 'oldest', 'newest', or specific index
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProductImagePair($productId, $position = 'oldest')
    {
        try {
            $query = DB::table('product_image_pairs')
                ->where('product_id', $productId);
            
            switch ($position) {
                case 'oldest':
                    $imagePair = $query->orderBy('id', 'asc')->first();
                    break;
                case 'newest':
                    $imagePair = $query->orderBy('id', 'desc')->first();
                    break;
                default:
                    $imagePair = $query->first();
            }
            
            if (!$imagePair) {
                return response()->json(['error' => 'No image found'], 404);
            }
            
            return response()->json($imagePair);
            
        } catch (\Exception $e) {
            Log::error('Get Product Image Error: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to load image'], 500);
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