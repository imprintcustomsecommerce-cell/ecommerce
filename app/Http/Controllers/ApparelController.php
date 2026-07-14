<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApparelController extends Controller
{
    // This returns the HTML view for the apparel page
    public function index(Request $request)
    {
        return view('apparel');
    }
    
    // This returns JSON for the API (called by JavaScript)
    public function getApparel(Request $request)
    {
        $category = $request->get('category', 'all');

        // Accessory categories belong to the Accessories page, not Apparel.
        $accessoryCategories = ['Bags', 'Caps', 'Gadgets', 'Headwear', 'Helmet', 'Lighting', 'Others'];

        $query = DB::table('products')
            ->leftJoin('product_image_pairs', 'products.id', '=', 'product_image_pairs.product_id')
            ->select(
                'products.id',
                'products.product_code',
                'products.title',
                'products.price',
                'products.sale_price',
                'products.category',
                'products.description',
                'products.stock_quantity',
                'product_image_pairs.image_url_default as default_image',
                'product_image_pairs.image_url_hover as hover_image',
                'product_image_pairs.alt_text'
            );

        if ($category !== 'all') {
            // A specific apparel sub-category was requested.
            $query->where('products.category', $category);
        } else {
            // "All apparel" = everything that isn't an accessory.
            $query->whereNotIn('products.category', $accessoryCategories);
        }

        $products = $query->get();
        
        // Log for debugging (optional)
        \Log::info('Apparel API called', ['category' => $category, 'count' => $products->count()]);
        
        return response()->json($products);
    }
}