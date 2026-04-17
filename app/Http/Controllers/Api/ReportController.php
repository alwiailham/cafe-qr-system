<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function getReport(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfDay()->format('Y-m-d'));
        $endDate = $request->query('end_date', now()->endOfDay()->format('Y-m-d'));
        
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();
        
        $orders = Order::with('table')
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $totalRevenue = $orders->whereIn('status', ['paid', 'completed'])->sum('total_price');
        
        // Prepare chart data
        $dates = [];
        $revenues = [];
        $current = clone $start;
        
        while ($current <= $end) {
            $dateStr = $current->format('Y-m-d');
            $dayRevenue = $orders->filter(function($order) use ($dateStr) {
                return $order->created_at->format('Y-m-d') === $dateStr 
                    && in_array($order->status, ['paid', 'completed']);
            })->sum('total_price');
            
            $dates[] = $current->format('d M');
            $revenues[] = $dayRevenue;
            $current->addDay();
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_orders' => $orders->count(),
                'total_revenue' => $totalRevenue,
                'avg_order_value' => $orders->count() > 0 ? $totalRevenue / $orders->count() : 0,
                'orders' => $orders->map(function($order) {
                    return [
                        'order_code' => $order->order_code,
                        'table_number' => $order->table->table_number ?? 'N/A',
                        'total_price' => $order->total_price,
                        'status' => $order->status,
                        'payment_method' => $order->payment_method,
                        'created_at' => $order->created_at
                    ];
                }),
                'chart_labels' => $dates,
                'chart_data' => $revenues
            ]
        ]);
    }
}