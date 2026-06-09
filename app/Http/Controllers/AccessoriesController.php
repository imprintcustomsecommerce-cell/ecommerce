<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccessoriesController extends Controller
{
    // This returns the HTML view
    public function index(Request $request)
    {
        return view('accessories'); // or Inertia::render('Accessories') if using React
    }
    
    // This returns JSON for the API
    public function getAccessories(Request $request)
    {
        $category = $request->get('category', 'all');
        
        $query = DB::table('products')
            ->leftJoin('product_image_pairs', 'products.id', '=', 'product_image_pairs.product_id')
            ->select(
                'products.id',
                'products.product_code',
                'products.title',
                'products.price',
                'products.category',
                'products.description',
                'product_image_pairs.image_url_default as default_image',
                'product_image_pairs.image_url_hover as hover_image',
                'product_image_pairs.alt_text'
            );
        
        if ($category !== 'all') {
            $query->where('products.category', $category);
        }
        
        $products = $query->get();
        
        // Log for debugging
        \Log::info('API called', ['category' => $category, 'count' => $products->count()]);
        
        return response()->json($products);
    }
}