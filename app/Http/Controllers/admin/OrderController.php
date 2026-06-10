<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('orders')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        
        if (!$order) {
            return redirect('/admin/orders')->with('error', 'Order not found!');
        }
        
        $items = DB::table('order_items')
            ->where('order_id', $id)
            ->get();
        
        return view('admin.orders.show', compact('order', 'items'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'order_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        DB::table('orders')
            ->where('id', $id)
            ->update([
                'order_status' => $validated['order_status'],
                'updated_at' => now(),
            ]);

        return redirect('/admin/orders/' . $id)->with('success', 'Order status updated!');
    }
}