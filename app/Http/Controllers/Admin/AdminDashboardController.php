<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Product stats
        $totalProducts = Product::count();
        $lowStockItems = Product::where('stock', '<=', 5)->orderBy('stock')->limit(6)->get();
        $lowStockCount = Product::where('stock', '<=', 5)->count();

        // Order stats
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $paidOrders = Order::where('status', 'paid')->count();
        $todayRevenue = Order::where('status', 'paid')
            ->whereDate('created_at', today())
            ->sum('grand_total');
        $totalRevenue = Order::where('status', 'paid')->sum('grand_total');


        // Weekly revenue (7 hari terakhir)
$weekly = Order::selectRaw('DATE(created_at) as tgl, SUM(grand_total) as total')
    ->where('status', 'paid')
    ->whereDate('created_at', '>=', Carbon::now()->subDays(6))
    ->groupBy('tgl')
    ->orderBy('tgl')
    ->get();

$weeklyLabels = $weekly->pluck('tgl')
    ->map(fn ($d) => Carbon::parse($d)->format('d M'));

$weeklyData = $weekly->pluck('total')
    ->map(fn ($n) => (int) $n);

        // Recent orders
        $recentOrders = Order::with('items')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'lowStockItems' => $lowStockItems,
            'lowStockCount' => $lowStockCount,
            'storeStatus'   => 'Online',
            'totalOrders'   => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'paidOrders'    => $paidOrders,
            'todayRevenue'  => $todayRevenue,
            'totalRevenue'  => $totalRevenue,
            'totalProducts' => $totalProducts,
            'totalOrders' => $totalOrders,
            'todayRevenue' => $todayRevenue,
            'recentOrders'  => $recentOrders,
        ]);
    }
}
