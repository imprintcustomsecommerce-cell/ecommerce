<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CollaborationController extends Controller
{
    public function index()
    {
        $collaborations = DB::table('collaborations')
            ->orderBy('display_order', 'asc')
            ->paginate(10);
        
        return view('admin.collaborations.index', compact('collaborations'));
    }

    public function create()
    {
        return view('admin.collaborations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_code' => 'required|unique:collaborations|max:50',
            'title' => 'required|max:200',
            'brand' => 'required|max:100',
            'price' => 'required|numeric',
            'image_url' => 'nullable|string',
            'description' => 'nullable|string',
            'is_limited' => 'boolean',
            'display_order' => 'integer',
        ]);

        DB::table('collaborations')->insert([
            'product_code' => $validated['product_code'],
            'title' => $validated['title'],
            'brand' => $validated['brand'],
            'price' => $validated['price'],
            'image_url' => $validated['image_url'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_limited' => $validated['is_limited'] ?? true,
            'display_order' => $validated['display_order'] ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/admin/collaborations')->with('success', 'Collaboration added successfully!');
    }

    public function edit($id)
    {
        $collaboration = DB::table('collaborations')->where('id', $id)->first();
        
        if (!$collaboration) {
            return redirect('/admin/collaborations')->with('error', 'Collaboration not found!');
        }
        
        return view('admin.collaborations.edit', compact('collaboration'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'product_code' => 'required|max:50|unique:collaborations,product_code,' . $id,
            'title' => 'required|max:200',
            'brand' => 'required|max:100',
            'price' => 'required|numeric',
            'image_url' => 'nullable|string',
            'description' => 'nullable|string',
            'is_limited' => 'boolean',
            'display_order' => 'integer',
        ]);

        DB::table('collaborations')
            ->where('id', $id)
            ->update([
                'product_code' => $validated['product_code'],
                'title' => $validated['title'],
                'brand' => $validated['brand'],
                'price' => $validated['price'],
                'image_url' => $validated['image_url'] ?? null,
                'description' => $validated['description'] ?? null,
                'is_limited' => $validated['is_limited'] ?? true,
                'display_order' => $validated['display_order'] ?? 0,
                'updated_at' => now(),
            ]);

        return redirect('/admin/collaborations')->with('success', 'Collaboration updated successfully!');
    }

    public function destroy($id)
    {
        DB::table('collaborations')->where('id', $id)->delete();
        return redirect('/admin/collaborations')->with('success', 'Collaboration deleted successfully!');
    }
}