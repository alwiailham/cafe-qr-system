<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->format('Y-m-d');
        
        $totalMenus = Menu::count();
        $totalTables = Table::count();
        $todayOrders = Order::whereDate('created_at', $today)->count();
        
        // Revenue dari order yang sudah paid ATAU completed
        $todayRevenue = Order::whereDate('created_at', $today)
            ->whereIn('status', ['paid', 'completed'])
            ->sum('total_price');
        
        // Data untuk chart (7 hari terakhir)
        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $revenue = Order::whereDate('created_at', $date)
                ->whereIn('status', ['paid', 'completed'])
                ->sum('total_price');
            $orders = Order::whereDate('created_at', $date)->count();
            
            $last7Days->push([
                'date' => now()->subDays($i)->format('d M'),
                'revenue' => $revenue,
                'orders' => $orders,
            ]);
        }
        
        // Recent orders
        $recentOrders = Order::with('table')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalMenus',
            'totalTables',
            'todayOrders',
            'todayRevenue',
            'last7Days',
            'recentOrders'
        ));
    }
}