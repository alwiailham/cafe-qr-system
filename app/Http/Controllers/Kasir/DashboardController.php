<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        // Get counts for each status
        $statusCounts = [
            'pending' => Order::where('status', 'pending')->count(),
            'unpaid' => Order::where('status', 'unpaid')->count(),
            'paid' => Order::where('status', 'paid')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'total' => Order::count(),
        ];
        
        // Today's revenue
        $todayRevenue = Order::whereDate('created_at', $today)
            ->whereIn('status', ['paid', 'completed'])
            ->sum('total_price');
        
        // Today's order count
        $todayOrders = Order::whereDate('created_at', $today)->count();
        
        // Active orders (pending, unpaid, paid) - this is the variable needed
        $activeOrders = Order::with('table', 'items')
            ->whereIn('status', ['pending', 'unpaid', 'paid'])
            ->latest()
            ->take(8)
            ->get();
        
        return view('kasir.dashboard', compact(
            'statusCounts', 
            'todayRevenue', 
            'todayOrders', 
            'activeOrders'
        ));
    }
    
    public function getDashboardData(Request $request)
    {
        $filter = $request->get('filter', 'today');
        $data = $this->getFilteredData($filter);
        
        // Render active orders table partial
        $activeOrdersHtml = view('kasir.partials.active-orders-table', [
            'activeOrders' => $data['activeOrders']
        ])->render();
        
        return response()->json([
            'stats' => $data['stats'],
            'revenue' => $data['revenue'],
            'orderCount' => $data['orderCount'],
            'activeOrdersHtml' => $activeOrdersHtml
        ]);
    }
    
    private function getFilteredData($filter)
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        
        switch ($filter) {
            case 'today':
                $startDate = $today->startOfDay();
                $endDate = $today->endOfDay();
                break;
            case 'tomorrow':
                $startDate = $tomorrow->startOfDay();
                $endDate = $tomorrow->endOfDay();
                break;
            default:
                $startDate = null;
                $endDate = null;
                break;
        }
        
        // Build query based on date filter
        $ordersQuery = Order::query();
        $activeOrdersQuery = Order::with(['table', 'items']);
        
        if ($startDate && $endDate) {
            $ordersQuery->whereBetween('created_at', [$startDate, $endDate]);
            $activeOrdersQuery->whereBetween('created_at', [$startDate, $endDate]);
        }
        
        // Get stats
        $stats = [
            'pending' => (clone $ordersQuery)->where('status', 'pending')->count(),
            'unpaid' => (clone $ordersQuery)->where('status', 'unpaid')->count(),
            'paid' => (clone $ordersQuery)->where('status', 'paid')->count(),
            'completed' => (clone $ordersQuery)->where('status', 'completed')->count(),
            'cancelled' => (clone $ordersQuery)->where('status', 'cancelled')->count(),
        ];
        
        // Get revenue
        $revenue = (clone $ordersQuery)->whereIn('status', ['paid', 'completed'])->sum('total_price');
        
        // Get order count
        $orderCount = $ordersQuery->count();
        
        // Get active orders
        $activeOrders = (clone $activeOrdersQuery)
            ->whereIn('status', ['pending', 'unpaid', 'paid'])
            ->latest()
            ->take(8)
            ->get();
        
        return [
            'stats' => $stats,
            'revenue' => $revenue,
            'orderCount' => $orderCount,
            'activeOrders' => $activeOrders,
        ];
    }
}