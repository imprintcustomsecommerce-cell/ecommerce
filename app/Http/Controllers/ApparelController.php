<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApparelController extends Controller
{
    // This returns the HTML view for the apparel page
    public function index(Request $request)
    {
        Log::info('ApparelController@index - Rendering blade view', [
            'url' => $request->fullUrl(),
            'path' => $request->path(),
            'method' => $request->method()
        ]);
        
        return view('apparel');
    }
    
    // This returns JSON for the API (called by JavaScript)
    public function getApparel(Request $request)
    {
        Log::info('ApparelController@getApparel - API called', [
            'url' => $request->fullUrl(),
            'path' => $request->path(),
            'method' => $request->method(),
            'category_param' => $request->get('category', 'all')
        ]);
        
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
            )
            ->whereIn('products.category', [
                'Long Sleeves', 
                'Shirts', 
                'Polo Shirts', 
                'Hoodies & Jackets', 
                'Bottoms', 
                'Tank Tops', 
                'Activewear',
                'All Items'
            ]);
        
        if ($category !== 'all') {
            $query->where('products.category', $category);
        }
        
        $products = $query->get();
        
        Log::info('ApparelController@getApparel - Query results', [
            'category' => $category,
            'count' => $products->count(),
            'first_product' => $products->first() ? $products->first()->title : null
        ]);
        
        return response()->json($products);
    }
}