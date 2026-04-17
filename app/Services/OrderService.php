<?php

namespace App\Services;

use App\Exceptions\OrderException;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService implements OrderServiceInterface
{
    public function createOrder(array $data, int $tableId): Order
    {
        return DB::transaction(function () use ($data, $tableId) {
            $this->validateItems($data['items']);
            
            $total = $this->calculateTotal($data['items']);
            
            // Determine initial status based on payment method
            $initialStatus = $data['payment_method'] === 'cash' ? 'unpaid' : 'pending';
            
            $order = Order::create([
                'table_id' => $tableId,
                'total_price' => $total,
                'status' => $initialStatus,
                'payment_method' => $data['payment_method'],
                'note' => $data['note'] ?? null,
                'ordered_at' => Carbon::now(),
            ]);
            
            foreach ($data['items'] as $item) {
                $menu = Menu::findOrFail($item['menu_id']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'price' => $menu->price,
                    'qty' => $item['qty'],
                    'subtotal' => $menu->price * $item['qty'],
                    'note' => $item['note'] ?? null,
                ]);
            }
            
            // Log initial status
            $this->logStatusChange($order, null, $initialStatus);
            
            return $order;
        });
    }
    
    public function calculateTotal(array $items): int
    {
        $total = 0;
        
        foreach ($items as $item) {
            $menu = Menu::find($item['menu_id']);
            if (!$menu) {
                throw new OrderException("Menu not found: {$item['menu_id']}");
            }
            $total += $menu->price * $item['qty'];
        }
        
        return (int) $total;
    }
    
    public function generateOrderCode(): string
    {
        return Order::generateOrderCode();
    }
    
    public function updateStatus(Order $order, string $toStatus, ?int $changedBy = null): void
    {
        $oldStatus = $order->status;
        
        // If status is already the same, just return
        if ($oldStatus === $toStatus) {
            Log::info('Status already set', [
                'order_id' => $order->id,
                'status' => $toStatus
            ]);
            return;
        }
        
        // Check if transition is valid
        if (!$order->canTransitionTo($toStatus)) {
            throw new OrderException("Invalid status transition from {$oldStatus} to {$toStatus}");
        }
        
        DB::transaction(function () use ($order, $toStatus, $changedBy, $oldStatus) {
            // Log status change
            $this->logStatusChange($order, $oldStatus, $toStatus, $changedBy);
            
            // Update order status
            $order->status = $toStatus;
            
            // Update timestamps based on status
            switch ($toStatus) {
                case 'paid':
                    $order->paid_at = Carbon::now();
                    break;
                case 'completed':
                    $order->completed_at = Carbon::now();
                    break;
                case 'cancelled':
                    $order->cancelled_at = Carbon::now();
                    break;
            }
            
            $order->save();
            
            Log::info("Order status updated", [
                'order_id' => $order->id,
                'from' => $oldStatus,
                'to' => $toStatus,
                'changed_by' => $changedBy
            ]);
        });
    }
    
    protected function logStatusChange(Order $order, ?string $fromStatus, string $toStatus, ?int $changedBy = null): void
    {
        OrderStatusLog::create([
            'order_id' => $order->id,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'changed_by' => $changedBy,
        ]);
    }
    public function validateItems(array $items): void
    {
        foreach ($items as $item) {
            $menu = Menu::where('id', $item['menu_id'])
                ->where('is_available', true)
                ->first();
                
            if (!$menu) {
                throw new OrderException("Menu item with ID {$item['menu_id']} is not available");
            }
        }
    }
    
    public function getOrderByCode(string $orderCode): ?Order
    {
        return Order::with(['items', 'table', 'payment'])
            ->where('order_code', $orderCode)
            ->first();
    }

    public function cancelOrder(Order $order, string $reason, ?int $changedBy = null): void
{
    DB::transaction(function () use ($order, $reason, $changedBy) {
        // Check if order can be cancelled
        if (!in_array($order->status, ['pending', 'unpaid', 'paid'])) {
            throw new OrderException('Order cannot be cancelled in current status: ' . $order->status);
        }
        
        // Store old status for reference
        $oldStatus = $order->status;
        
        // Update order status
        $order->status = 'cancelled';
        $order->cancelled_at = Carbon::now();
        $order->save();
        
        // Log status change with cancellation reason
        OrderStatusLog::create([
            'order_id' => $order->id,
            'from_status' => $oldStatus,
            'to_status' => 'cancelled',
            'changed_by' => $changedBy,
            'note' => "Cancellation reason: $reason"
        ]);
        
        // If order was paid, we need to handle refund
        if ($oldStatus === 'paid') {
            $this->handleRefund($order, $reason);
        }
        
        // Update table status back to available
        $order->table->update(['status' => 'available']);
        
        Log::info('Order cancelled', [
            'order_id' => $order->id,
            'order_code' => $order->order_code,
            'reason' => $reason,
            'changed_by' => $changedBy
        ]);
    });
}

protected function handleRefund(Order $order, string $reason): void
{
    // For online payments, we need to process refund via Midtrans
    if ($order->payment_method === 'online' && $order->payment) {
        // Log refund request
        Log::info('Refund needed for cancelled paid order', [
            'order_id' => $order->id,
            'payment_id' => $order->payment->id,
            'transaction_id' => $order->payment->transaction_id,
            'amount' => $order->total_price,
            'reason' => $reason
        ]);
        
        // Update payment status to refund
        $order->payment->status = 'refund';
        $order->payment->save();
        
        // In production, you would call Midtrans refund API here
        // $this->midtransService->refund($order->payment->transaction_id, $order->total_price);
    }
}
}