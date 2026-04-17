<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\PrintService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected OrderService $orderService;
    protected PaymentService $paymentService;
    protected PrintService $printService;
    
    public function __construct(
        OrderService $orderService,
        PaymentService $paymentService,
        PrintService $printService
    ) {
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
        $this->printService = $printService;
    }
    
    public function index(Request $request)
    {
        $query = Order::with(['table', 'items']);
        
        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        } else {
            // Default: tampilkan semua order yang belum selesai (pending, unpaid, paid)
            // Completed orders bisa dilihat dengan filter terpisah
            $query->whereIn('status', ['pending', 'unpaid', 'paid']);
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(12);
        
        // Get counts for each status
        $statusCounts = [
            'pending' => Order::where('status', 'pending')->count(),
            'unpaid' => Order::where('status', 'unpaid')->count(),
            'paid' => Order::where('status', 'paid')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];
        
        return view('kasir.orders.index', compact('orders', 'statusCounts'));
    }
    
    public function show(Order $order)
    {
        $order->load(['table', 'items.menu', 'payment']);
        return view('kasir.orders.show', compact('order'));
    }
    
    public function confirmPayment(Order $order)
    {
        try {
            $user = Auth::user();
            $userId = $user ? $user->getAuthIdentifier() : 0;
            
            $this->paymentService->confirmCashPayment($order, $userId);
            
            return response()->json([
                'success' => true,
                'message' => 'Payment confirmed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
    
    public function complete(Order $order)
    {
        try {
            $user = Auth::user();
            $userId = $user ? $user->getAuthIdentifier() : null;
            
            if ($userId) {
                $this->orderService->updateStatus($order, 'completed', $userId);
            } else {
                $this->orderService->updateStatus($order, 'completed');
            }
            
            // Update table status to available
            $table = $order->table;
            if ($table && method_exists($table, 'update')) {
                $table->update(['status' => 'available']);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Order completed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
    
    public function print(Order $order)
    {
        try {
            $this->printService->printBoth($order);
            
            return response()->json([
                'success' => true,
                'message' => 'Print job sent successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function reprint(Order $order, Request $request)
    {
        $type = $request->input('type', 'both');
        
        try {
            $this->printService->reprintOrder($order, $type);
            
            return response()->json([
                'success' => true,
                'message' => 'Reprint job sent successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function cancel(Order $order, Request $request)
{
    try {
        $reason = $request->input('reason', 'Cancelled by kasir');
        $userId = auth()->id();
        
        $this->orderService->cancelOrder($order, $reason, $userId);
        
        return response()->json([
            'success' => true,
            'message' => 'Order cancelled successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 400);
    }
}
}