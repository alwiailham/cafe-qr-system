<?php

namespace App\Listeners;

use App\Events\PaymentSuccessEvent;
use App\Services\PrintService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class HandlePaymentSuccess implements ShouldQueue
{
    protected PrintService $printService;
    
    public function __construct(PrintService $printService)
    {
        $this->printService = $printService;
    }
    
    public function handle(PaymentSuccessEvent $event): void
    {
        $order = $event->order;
        
        if ($this->printService->shouldPrint($order)) {
            $this->printService->printBoth($order);
        }
        
        Log::info('Payment success handled', ['order_id' => $order->id]);
    }
}