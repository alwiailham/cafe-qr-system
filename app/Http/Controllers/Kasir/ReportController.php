<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();
        
        // Get orders with pagination
        $reports = Order::with(['table', 'items.menu'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        // Calculate summary
        $totalRevenue = Order::whereBetween('created_at', [$start, $end])
            ->whereIn('status', ['paid', 'completed'])
            ->sum('total_price');
        
        $totalOrders = Order::whereBetween('created_at', [$start, $end])->count();
        
        $totalItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$start, $end])
            ->sum('order_items.qty');
        
        $summary = [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'total_items' => $totalItems,
            'cash_payments' => Order::whereBetween('created_at', [$start, $end])
                ->where('payment_method', 'cash')
                ->whereIn('status', ['paid', 'completed'])
                ->sum('total_price'),
            'online_payments' => Order::whereBetween('created_at', [$start, $end])
                ->where('payment_method', 'online')
                ->whereIn('status', ['paid', 'completed'])
                ->sum('total_price'),
            'avg_order_value' => $totalOrders > 0 ? $totalRevenue / $totalOrders : 0,
        ];
        
        // Get top selling items
        $topItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$start, $end])
            ->whereIn('orders.status', ['paid', 'completed'])
            ->select(
                'order_items.menu_name',
                DB::raw('SUM(order_items.qty) as total_qty'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('order_items.menu_name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();
        
        // Get hourly sales for chart
        $hourlySales = Order::whereBetween('created_at', [$start, $end])
            ->whereIn('status', ['paid', 'completed'])
            ->select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('SUM(total_price) as revenue')
            )
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();
        
        // Prepare hours array for chart
        $hours = [];
        $revenues = [];
        for ($i = 0; $i < 24; $i++) {
            $hourData = $hourlySales->firstWhere('hour', $i);
            $hours[] = sprintf('%02d:00', $i);
            $revenues[] = $hourData ? $hourData->revenue : 0;
        }
        
        return view('kasir.reports.index', compact(
            'reports', 'summary', 'topItems', 'hours', 'revenues', 'hourlySales',
            'startDate', 'endDate'
        ));
    }
    
    public function export(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();
        
        $orders = Order::with(['table', 'items'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $summary = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->whereIn('status', ['paid', 'completed'])->sum('total_price'),
            'cash_payments' => $orders->where('payment_method', 'cash')->whereIn('status', ['paid', 'completed'])->sum('total_price'),
            'online_payments' => $orders->where('payment_method', 'online')->whereIn('status', ['paid', 'completed'])->sum('total_price'),
        ];
        
        return $this->exportExcel($orders, $summary, $startDate, $endDate);
    }
    
    private function exportExcel($orders, $summary, $startDate, $endDate)
    {
        $filename = "sales_report_{$startDate}_to_{$endDate}.xlsx";
        
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];
        
        $callback = function() use ($orders, $summary, $startDate, $endDate) {
            $file = fopen('php://output', 'w');
            
            fwrite($file, "\xEF\xBB\xBF");
            
            fputcsv($file, ['SALES REPORT']);
            fputcsv($file, ['Period: ' . Carbon::parse($startDate)->format('d F Y') . ' - ' . Carbon::parse($endDate)->format('d F Y')]);
            fputcsv($file, ['Generated: ' . now()->format('d F Y H:i:s')]);
            fputcsv($file, []);
            
            fputcsv($file, ['SUMMARY']);
            fputcsv($file, ['Total Orders', $summary['total_orders']]);
            fputcsv($file, ['Total Revenue', 'Rp ' . number_format($summary['total_revenue'], 0, ',', '.')]);
            fputcsv($file, ['Cash Payments', 'Rp ' . number_format($summary['cash_payments'], 0, ',', '.')]);
            fputcsv($file, ['Online Payments', 'Rp ' . number_format($summary['online_payments'], 0, ',', '.')]);
            fputcsv($file, []);
            
            fputcsv($file, ['ORDER DETAILS']);
            fputcsv($file, ['Order Code', 'Table', 'Total', 'Status', 'Payment Method', 'Date', 'Time']);
            
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_code,
                    'Meja ' . ($order->table->table_number ?? 'N/A'),
                    'Rp ' . number_format($order->total_price, 0, ',', '.'),
                    strtoupper($order->status),
                    strtoupper($order->payment_method ?? '-'),
                    $order->created_at->format('d M Y'),
                    $order->created_at->format('H:i')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}