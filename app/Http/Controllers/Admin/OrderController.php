<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Build query for orders
        $query = Order::with(['table', 'items', 'payment']);
        
        // Apply filters to the main query
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->has('table_id')) {
            $query->where('table_id', $request->table_id);
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Build separate query for summary (with same filters)
        // IMPORTANT: Use a fresh query instance for summary
        $summaryQuery = Order::query();
        
        // Apply same filters to summary query
        if ($request->has('status') && $request->status != 'all') {
            $summaryQuery->where('status', $request->status);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $summaryQuery->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $summaryQuery->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->has('table_id')) {
            $summaryQuery->where('table_id', $request->table_id);
        }
        
        // Get all orders that match the filter for counting
        $filteredOrders = $summaryQuery->get();
        
        // Calculate summary based on filtered data
        $summary = [
            'total_orders' => $filteredOrders->count(),
            'total_revenue' => $filteredOrders->whereIn('status', ['paid', 'completed'])->sum('total_price'),
            'pending_orders' => $filteredOrders->where('status', 'pending')->count(),
            'unpaid_orders' => $filteredOrders->where('status', 'unpaid')->count(),
            'paid_orders' => $filteredOrders->where('status', 'paid')->count(),
            'completed_orders' => $filteredOrders->where('status', 'completed')->count(),
            'cancelled_orders' => $filteredOrders->where('status', 'cancelled')->count(),
        ];
        
        // Debug log untuk memastikan
        \Log::info('Order Summary', [
            'filters' => [
                'date_from' => $request->date_from,
                'date_to' => $request->date_to,
                'status' => $request->status
            ],
            'summary' => $summary,
            'order_statuses' => $filteredOrders->pluck('status')->toArray()
        ]);
        
        return view('admin.orders.index', compact('orders', 'summary'));
    }
    
    public function show(Order $order)
    {
        $order->load(['table', 'items.menu', 'payment', 'statusLogs.changedBy']);
        return view('admin.orders.show', compact('order'));
    }
}