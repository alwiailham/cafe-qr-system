<?php

namespace App\Listeners;

use App\Events\OrderStatusUpdated;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class LogOrderActivity
{
    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order;
        
        // Check if order exists and has id property
        if (!$order || !isset($order->id)) {
            return;
        }
        
        $userId = Auth::id();
        
        Log::channel('order')->info('Order status changed', [
            'order_id' => $order->id,
            'order_code' => $order->order_code ?? 'N/A',
            'new_status' => $order->status ?? 'N/A',
            'user_id' => $userId,
            'ip' => request()->ip(),
            'timestamp' => now()->toIso8601String()
        ]);
    }
}