<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\MenuItem;
use App\Models\Canteen;
use App\Models\OrderItem;

class AdminDashboardController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'delivered')->count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');
        $totalMenuItems = MenuItem::count();
        $totalCanteens = Canteen::count();
        $recentOrders = Order::with('items')->orderBy('created_at', 'desc')->take(10)->get();
        $topItems = OrderItem::selectRaw('name, SUM(quantity) as total_sold')
            ->groupBy('name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders', 'pendingOrders', 'completedOrders', 'totalRevenue',
            'totalMenuItems', 'totalCanteens', 'recentOrders', 'topItems'
        ));
    }
}