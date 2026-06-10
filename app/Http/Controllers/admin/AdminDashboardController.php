<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalProducts = DB::table('products')->count();
        $totalCollaborations = DB::table('collaborations')->count();
        $totalOrders = DB::table('orders')->count();
        $pendingOrders = DB::table('orders')->where('order_status', 'pending')->count();
        
        // Recent orders
        $recentOrders = DB::table('orders')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Monthly sales (if orders table exists)
        $monthlySales = DB::table('orders')
            ->where('order_status', 'delivered')
            ->whereMonth('created_at', now()->month)
            ->sum('total') ?? 0;
        
        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCollaborations',
            'totalOrders',
            'pendingOrders',
            'recentOrders',
            'monthlySales'
        ));
    }
}