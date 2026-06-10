<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = DB::table('products')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:200',
            'category' => 'required|max:100',
            'price' => 'required|numeric',
            'default_image' => 'nullable|string',
            'hover_image' => 'nullable|string',
            'description' => 'nullable|string',
            'stock' => 'nullable|integer',
        ]);

        DB::table('products')->insert([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'default_image' => $validated['default_image'] ?? null,
            'hover_image' => $validated['hover_image'] ?? null,
            'description' => $validated['description'] ?? null,
            'stock' => $validated['stock'] ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/admin/products')->with('success', 'Product added successfully!');
    }

    public function edit($id)
    {
        $product = DB::table('products')->where('id', $id)->first();
        
        if (!$product) {
            return redirect('/admin/products')->with('error', 'Product not found!');
        }
        
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|max:200',
            'category' => 'required|max:100',
            'price' => 'required|numeric',
            'default_image' => 'nullable|string',
            'hover_image' => 'nullable|string',
            'description' => 'nullable|string',
            'stock' => 'nullable|integer',
        ]);

        DB::table('products')
            ->where('id', $id)
            ->update([
                'title' => $validated['title'],
                'category' => $validated['category'],
                'price' => $validated['price'],
                'default_image' => $validated['default_image'] ?? null,
                'hover_image' => $validated['hover_image'] ?? null,
                'description' => $validated['description'] ?? null,
                'stock' => $validated['stock'] ?? 0,
                'updated_at' => now(),
            ]);

        return redirect('/admin/products')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        DB::table('products')->where('id', $id)->delete();
        return redirect('/admin/products')->with('success', 'Product deleted successfully!');
    }
}