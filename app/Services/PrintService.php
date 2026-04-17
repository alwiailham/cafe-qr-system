<?php

namespace App\Services;

use App\Exceptions\PrintException;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class PrintService implements PrintServiceInterface
{
    protected bool $autoPrint;
    protected string $printMethod;
    
    public function __construct()
    {
        $this->autoPrint = config('print.auto', true);
        $this->printMethod = config('print.method', 'browser');
    }
    
    public function printCustomerReceipt(Order $order): void
    {
        try {
            $receiptHtml = $this->generateCustomerReceipt($order);
            $this->sendToPrinter($receiptHtml, 'customer', $order);
            
            Log::info('Customer receipt printed', ['order_id' => $order->id]);
        } catch (\Exception $e) {
            Log::error('Failed to print customer receipt', [
                'order_id' => $order->id ?? 'unknown',
                'error' => $e->getMessage()
            ]);
            throw new PrintException('Failed to print customer receipt: ' . $e->getMessage());
        }
    }
    
    public function printKitchenTicket(Order $order): void
    {
        try {
            $ticketHtml = $this->generateKitchenTicket($order);
            $this->sendToPrinter($ticketHtml, 'kitchen', $order);
            
            Log::info('Kitchen ticket printed', ['order_id' => $order->id]);
        } catch (\Exception $e) {
            Log::error('Failed to print kitchen ticket', [
                'order_id' => $order->id ?? 'unknown',
                'error' => $e->getMessage()
            ]);
            throw new PrintException('Failed to print kitchen ticket: ' . $e->getMessage());
        }
    }
    
    public function printBoth(Order $order): void
    {
        $this->printCustomerReceipt($order);
        $this->printKitchenTicket($order);
        
        $order->update(['is_printed' => true]);
        
        Log::info('Both receipts printed', ['order_id' => $order->id]);
    }
    
    public function reprintOrder(Order $order, string $type = 'both'): void
    {
        if ($type === 'customer') {
            $this->printCustomerReceipt($order);
        } elseif ($type === 'kitchen') {
            $this->printKitchenTicket($order);
        } else {
            $this->printBoth($order);
        }
    }
    
    public function shouldPrint(Order $order): bool
    {
        return $this->autoPrint && $order->status === 'paid' && !$order->is_printed;
    }
    
    protected function generateCustomerReceipt(Order $order): string
    {
        $cafeName = config('app.name', 'Cafe');
        $cafeAddress = config('cafe.address', 'Jl. Contoh No. 123');
        
        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'name' => $item->menu_name,
                'qty' => $item->qty,
                'price' => $item->price,
                'subtotal' => $item->subtotal,
            ];
        }
        
        $tableNumber = $order->table ? $order->table->table_number : 'N/A';
        $orderedAt = $order->ordered_at ? $order->ordered_at->format('d M Y H:i') : now()->format('d M Y H:i');
        $paymentMethod = strtoupper($order->payment_method ?? 'CASH');
        
        $receiptData = [
            'cafe_name' => $cafeName,
            'cafe_address' => $cafeAddress,
            'order_code' => $order->order_code,
            'table_number' => $tableNumber,
            'ordered_at' => $orderedAt,
            'items' => $items,
            'total' => $order->total_price,
            'payment_method' => $paymentMethod,
            'status' => 'LUNAS',
        ];
        
        return View::make('prints.customer-receipt', $receiptData)->render();
    }
    
    protected function generateKitchenTicket(Order $order): string
    {
        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'name' => $item->menu_name,
                'qty' => $item->qty,
                'note' => $item->note,
            ];
        }
        
        $tableNumber = $order->table ? $order->table->table_number : 'N/A';
        $orderedAt = $order->ordered_at ? $order->ordered_at->format('H:i') : now()->format('H:i');
        
        $ticketData = [
            'order_code' => $order->order_code,
            'table_number' => $tableNumber,
            'ordered_at' => $orderedAt,
            'items' => $items,
        ];
        
        return View::make('prints.kitchen-ticket', $ticketData)->render();
    }
    
    protected function sendToPrinter(string $html, string $type, Order $order): void
    {
        if ($this->printMethod === 'browser') {
            // Store in session for browser print
            $orderId = $order->id ?? 'unknown';
            session()->flash("print_{$type}_{$orderId}", $html);
        } else {
            // Handle direct printing via Laravel Snappy
            // $pdf = \PDF::loadHTML($html);
            // $pdf->setPaper('A4')->save(storage_path("prints/{$type}_{$order->id}.pdf"));
        }
    }
}