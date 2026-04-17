<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Menu;
use App\Models\Table;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    protected OrderService $orderService;
    protected PaymentService $paymentService;
    
    public function __construct(OrderService $orderService, PaymentService $paymentService)
    {
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
    }
    
    /**
     * Get table information by token
     */
    public function getTableInfo(Request $request)
    {
        $token = $request->query('token');
        
        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Table token is required',
                'data' => null
            ], 400);
        }
        
        $table = Table::where('qr_code_token', $token)->first();
        
        if (!$table) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid table token',
                'data' => null
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Table info retrieved successfully',
            'data' => [
                'table_number' => $table->table_number,
                'capacity' => $table->capacity,
                'status' => $table->status
            ],
            'meta' => [
                'timestamp' => now()->toIso8601String(),
                'version' => '1.0'
            ]
        ]);
    }
    
    public function getMenus(Request $request)
    {
        $tableToken = $request->query('table');
        
        if (!$tableToken || !Table::where('qr_code_token', $tableToken)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid table token',
                'data' => null
            ], 400);
        }
        
        // PERBAIKAN: Hapus filter 'where is_available true'
        // Ambil SEMUA menu, termasuk yang tidak tersedia
        $menus = Menu::with('category')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category.name');
        
        // Format ulang data untuk memastikan is_available ada
        $formattedMenus = [];
        foreach ($menus as $categoryName => $categoryMenus) {
            $formattedMenus[$categoryName] = $categoryMenus->map(function($menu) {
                return [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'description' => $menu->description,
                    'price' => (float) $menu->price,
                    'image' => $menu->image,
                    'is_available' => (bool) $menu->is_available,
                    'sort_order' => $menu->sort_order,
                    'category' => [
                        'id' => $menu->category->id,
                        'name' => $menu->category->name
                    ]
                ];
            });
        }
            
        return response()->json([
            'success' => true,
            'message' => 'Menus retrieved successfully',
            'data' => $formattedMenus,
            'meta' => [
                'timestamp' => now()->toIso8601String(),
                'version' => '1.0'
            ]
        ]);
    }
    
    public function getMenu($id)
    {
        $menu = Menu::with('category')->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'message' => 'Menu retrieved successfully',
            'data' => [
                'id' => $menu->id,
                'name' => $menu->name,
                'description' => $menu->description,
                'price' => (float) $menu->price,
                'image' => $menu->image,
                'is_available' => (bool) $menu->is_available,
                'sort_order' => $menu->sort_order,
                'category' => [
                    'id' => $menu->category->id,
                    'name' => $menu->category->name
                ]
            ],
            'meta' => [
                'timestamp' => now()->toIso8601String(),
                'version' => '1.0'
            ]
        ]);
    }
    
    public function createOrder(StoreOrderRequest $request)
    {
        $table = Table::where('qr_code_token', $request->table_token)->firstOrFail();
        
        if (!$table->isAvailable()) {
            return response()->json([
                'success' => false,
                'message' => 'Table is not available',
                'data' => null
            ], 400);
        }
        
        DB::beginTransaction();
        
        try {
            $order = $this->orderService->createOrder($request->validated(), $table->id);
            
            if ($request->payment_method === 'online') {
                $payment = $this->paymentService->createTransaction($order, 'online');
                
                DB::commit();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Order created successfully',
                    'data' => [
                        'order' => $order,
                        'snap_token' => $payment->snap_token,
                        'order_code' => $order->order_code
                    ],
                    'meta' => [
                        'timestamp' => now()->toIso8601String(),
                        'version' => '1.0'
                    ]
                ]);
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => [
                    'order' => $order,
                    'order_code' => $order->order_code
                ],
                'meta' => [
                    'timestamp' => now()->toIso8601String(),
                    'version' => '1.0'
                ]
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
    
    public function getOrderStatus($orderCode)
    {
        $order = $this->orderService->getOrderByCode($orderCode);
        
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
                'data' => null
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Order status retrieved successfully',
            'data' => [
                'order_code' => $order->order_code,
                'status' => $order->status,
                'total_price' => $order->total_price,
                'payment_method' => $order->payment_method,
                'created_at' => $order->created_at
            ],
            'meta' => [
                'timestamp' => now()->toIso8601String(),
                'version' => '1.0'
            ]
        ]);
    }
    
    public function getOrderDetails($orderCode)
    {
        $order = $this->orderService->getOrderByCode($orderCode);
        
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
                'data' => null
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Order details retrieved successfully',
            'data' => [
                'order_code' => $order->order_code,
                'status' => $order->status,
                'total_price' => $order->total_price,
                'payment_method' => $order->payment_method,
                'items' => $order->items,
                'created_at' => $order->created_at
            ],
            'meta' => [
                'timestamp' => now()->toIso8601String(),
                'version' => '1.0'
            ]
        ]);
    }
}