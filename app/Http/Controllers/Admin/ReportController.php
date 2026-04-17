<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function daily(Request $request)
    {
        // Ambil range tanggal
        $startDate = $request->input('start_date', now()->format('Y-m-d'));
        $endDate   = $request->input('end_date', now()->format('Y-m-d'));

        // Orders
        $reports = Order::whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])
            ->with(['items', 'table'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Summary - Perbaiki: hitung semua order yang sudah dibayar (paid atau completed)
        $paidOrders = $reports->whereIn('status', ['paid', 'completed']);
        
        $summary = [
            'total_orders' => $reports->count(),
            'total_revenue' => $paidOrders->sum('total_price'),
            'cash_payments' => $paidOrders->where('payment_method', 'cash')->sum('total_price'),
            'online_payments' => $paidOrders->where('payment_method', 'online')->sum('total_price'),
            'avg_order_value' => $paidOrders->count() > 0 ? $paidOrders->avg('total_price') : 0,
        ];

        // Top Items
        $topItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])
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

        // Hourly Sales
        $hourlySales = Order::whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])
            ->whereIn('status', ['paid', 'completed'])
            ->select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('SUM(total_price) as revenue')
            )
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        return view('admin.reports.daily', compact(
            'reports',
            'summary',
            'topItems',
            'hourlySales',
            'startDate',
            'endDate'
        ));
    }

    public function export(Request $request)
    {
        $startDate = $request->input('start_date', now()->format('Y-m-d'));
        $endDate   = $request->input('end_date', now()->format('Y-m-d'));
        $format    = $request->input('format', 'csv');

        $orders = Order::with(['items', 'table'])
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        if ($format === 'csv') {
            return $this->exportCSV($orders, $startDate, $endDate);
        } else {
            return $this->exportPDF($orders, $startDate, $endDate);
        }
    }

    private function exportCSV($orders, $startDate, $endDate)
    {
        $filename = "report_{$startDate}_to_{$endDate}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel
            fwrite($file, "\xEF\xBB\xBF");

            // Headers
            fputcsv($file, ['Order Code', 'Table', 'Date', 'Items', 'Total', 'Payment Method', 'Status']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_code,
                    $order->table->table_number ?? '-',
                    $order->created_at->format('Y-m-d H:i'),
                    $order->items->count(),
                    'Rp ' . number_format($order->total_price, 0, ',', '.'),
                    strtoupper($order->payment_method ?? '-'),
                    strtoupper($order->status)
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportPDF($orders, $startDate, $endDate)
    {
        $data = [
            'orders' => $orders,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->whereIn('status', ['paid', 'completed'])->sum('total_price'),
            'generated_at' => now()->format('d F Y H:i:s')
        ];
        
        $pdf = Pdf::loadView('admin.reports.pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download("report_{$startDate}_to_{$endDate}.pdf");
    }
}