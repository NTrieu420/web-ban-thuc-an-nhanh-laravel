<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 4 chỉ số thống kê chính
        $totalRevenue = Order::where('status', 'completed')->sum('total');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalProducts = Product::count();
        $totalUsers = User::where('role', '!=', 'admin')->count();

        // Doanh thu 7 ngày gần nhất (chỉ tính đơn đã hoàn thành)
        $labels = [];
        $revenues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('d/m');
            $revenues[] = (int) Order::where('status', 'completed')
                ->whereDate('created_at', $date)
                ->sum('total');
        }

        // 5 đơn hàng mới nhất
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'totalProducts',
            'totalUsers',
            'labels',
            'revenues',
            'recentOrders'
        ));
    }
}
