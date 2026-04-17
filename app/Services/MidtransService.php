<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService implements MidtransServiceInterface
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;
    
    public function __construct()
    {
        $this->serverKey = config('midtrans.server_key');
        $this->clientKey = config('midtrans.client_key');
        $this->isProduction = config('midtrans.is_production', false);
        
        // Configure Midtrans
        Config::$serverKey = $this->serverKey;
        Config::$clientKey = $this->clientKey;
        Config::$isProduction = $this->isProduction;
        Config::$isSanitized = true;
        Config::$is3ds = true;
        
        Log::info('MidtransService initialized', [
            'is_production' => $this->isProduction,
            'has_server_key' => !empty($this->serverKey),
            'has_client_key' => !empty($this->clientKey)
        ]);
    }
    
    public function requestSnapToken(Order $order): string
    {
        // Validate order has items
        if ($order->items->count() === 0) {
            throw new \Exception('Order has no items');
        }
        
        // Build item details
        $itemDetails = [];
        foreach ($order->items as $item) {
            $itemDetails[] = [
                'id' => (string) $item->menu_id,
                'price' => (int) $item->price,
                'quantity' => (int) $item->qty,
                'name' => substr($item->menu_name, 0, 50),
            ];
        }
        
        // Build customer details
        $customerDetails = [
            'first_name' => 'Customer',
            'email' => 'customer@example.com',
            'phone' => '08123456789',
        ];
        
        $params = [
            'transaction_details' => [
                'order_id' => $order->order_code,
                'gross_amount' => (int) $order->total_price,
            ],
            'item_details' => $itemDetails,
            'customer_details' => $customerDetails,
            'credit_card' => [
                'secure' => true,
            ],
        ];
        
        Log::info('Midtrans Snap Request', [
            'order_id' => $order->id,
            'order_code' => $order->order_code,
            'amount' => $order->total_price,
            'params' => $params
        ]);
        
        try {
            // Get Snap Token from Midtrans
            $snapToken = Snap::getSnapToken($params);
            
            Log::info('Midtrans Snap Token Created', [
                'order_id' => $order->id,
                'snap_token' => $snapToken
            ]);
            
            return $snapToken;
            
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            
            // Check common error patterns
            if (strpos($errorMessage, 'Unauthorized') !== false || strpos($errorMessage, '401') !== false) {
                $errorMessage = 'Invalid Server Key. Please check your Midtrans server key.';
            } elseif (strpos($errorMessage, 'Connection') !== false || strpos($errorMessage, 'curl') !== false) {
                $errorMessage = 'Cannot connect to Midtrans. Please check your internet connection.';
            } elseif (strpos($errorMessage, 'timeout') !== false) {
                $errorMessage = 'Connection to Midtrans timed out. Please try again.';
            } elseif (strpos($errorMessage, '404') !== false) {
                $errorMessage = 'Midtrans API endpoint not found. Please check your configuration.';
            }
            
            Log::error('Midtrans Snap Token Failed', [
                'order_id' => $order->id,
                'error_message' => $e->getMessage(),
                'error_code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw new \Exception($errorMessage);
        }
    }
    
    /**
     * Get transaction status from Midtrans
     */
    public function getTransactionStatus(string $orderId): array
    {
        try {
            $status = Transaction::status($orderId);
            return [
                'success' => true,
                'data' => $status
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get transaction status', [
                'order_id' => $orderId,
                'error' => $e->getMessage()
            ]);
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $serverKey, string $receivedSignature): bool
    {
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        return hash_equals($expectedSignature, $receivedSignature);
    }
    
    public function buildItemDetails(Order $order): array
    {
        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'id' => (string) $item->menu_id,
                'price' => (int) $item->price,
                'quantity' => (int) $item->qty,
                'name' => substr($item->menu_name, 0, 50),
            ];
        }
        return $items;
    }
    
    public function buildCustomerDetails(Order $order): array
    {
        return [
            'first_name' => 'Customer',
            'email' => 'customer@example.com',
            'phone' => '08123456789',
        ];
    }
    
    public function getSnapJsUrl(): string
    {
        return $this->isProduction 
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }
}