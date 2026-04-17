<?php

namespace App\Services;

use App\Exceptions\PaymentException;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService implements PaymentServiceInterface
{
    protected MidtransService $midtransService;
    protected OrderService $orderService;
    
    public function __construct(MidtransService $midtransService, OrderService $orderService)
    {
        $this->midtransService = $midtransService;
        $this->orderService = $orderService;
    }
    
    public function createTransaction(Order $order, string $method): Payment
    {
        return DB::transaction(function () use ($order, $method) {
            // Check if payment already exists
            $existingPayment = Payment::where('order_id', $order->id)->first();
            if ($existingPayment) {
                return $existingPayment;
            }
            
            $payment = Payment::create([
                'order_id' => $order->id,
                'gross_amount' => $order->total_price,
                'status' => 'pending',
            ]);
            
            if ($method === 'online') {
                try {
                    $snapToken = $this->midtransService->requestSnapToken($order);
                    $payment->snap_token = $snapToken;
                    $payment->save();
                    
                    Log::info('Payment transaction created', [
                        'order_id' => $order->id,
                        'snap_token' => $snapToken
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to create payment transaction', [
                        'order_id' => $order->id,
                        'error' => $e->getMessage()
                    ]);
                    throw new PaymentException('Failed to create payment transaction: ' . $e->getMessage());
                }
            }
            
            return $payment;
        });
    }
    
public function handleMidtransCallback(array $payload): void
{
    // Log callback yang diterima
    Log::info('Midtrans Callback Received', [
        'payload' => $payload,
        'ip' => request()->ip(),
        'timestamp' => now()
    ]);
    
    DB::transaction(function () use ($payload) {
        $orderCode = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $transactionId = $payload['transaction_id'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;
        
        Log::info('Processing callback', [
            'order_code' => $orderCode,
            'transaction_status' => $transactionStatus,
            'transaction_id' => $transactionId
        ]);
        
        if (!$orderCode) {
            Log::error('Callback missing order_id');
            throw new PaymentException('Invalid callback: missing order_id');
        }
        
        $order = Order::where('order_code', $orderCode)->first();
        
        if (!$order) {
            Log::warning('Order not found for callback', ['order_code' => $orderCode]);
            throw new PaymentException("Order not found: {$orderCode}");
        }
        
        Log::info('Order found', [
            'order_id' => $order->id,
            'current_status' => $order->status
        ]);
        
        // If order already paid, ignore
        if (in_array($order->status, ['paid', 'completed'])) {
            Log::info('Order already paid, ignoring callback', ['order_id' => $order->id]);
            return;
        }
        
        // Get or create payment record
        $payment = Payment::where('order_id', $order->id)->first();
        if (!$payment) {
            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->gross_amount = $order->total_price;
        }
        
        $payment->transaction_id = $transactionId;
        $payment->payment_type = $paymentType;
        $payment->raw_response = $payload;
        
        // Update status based on transaction_status
        if ($transactionStatus === 'settlement') {
            $payment->status = 'settlement';
            $payment->paid_at = Carbon::now();
            
            Log::info('Updating order to PAID', ['order_id' => $order->id]);
            $this->orderService->updateStatus($order, 'paid');
            
        } elseif ($transactionStatus === 'pending') {
            $payment->status = 'pending';
            Log::info('Payment pending', ['order_id' => $order->id]);
            
        } elseif ($transactionStatus === 'expire' || $transactionStatus === 'cancel') {
            $payment->status = 'expire';
            $this->orderService->updateStatus($order, 'cancelled');
            Log::info('Payment expired/cancelled', ['order_id' => $order->id]);
            
        } elseif ($transactionStatus === 'deny') {
            $payment->status = 'deny';
            $this->orderService->updateStatus($order, 'unpaid');
            Log::info('Payment denied', ['order_id' => $order->id]);
        }
        
        $payment->save();
        
        Log::info('Callback processed successfully', [
            'order_id' => $order->id,
            'new_status' => $order->status,
            'payment_status' => $payment->status
        ]);
    });
}
    
public function confirmCashPayment(Order $order, int $kasirId): void
{
    DB::transaction(function () use ($order, $kasirId) {
        // Check if order can be paid (status should be unpaid)
        if ($order->status !== 'unpaid') {
            throw new PaymentException('Order cannot be paid with current status: ' . $order->status . '. Only unpaid orders can be paid.');
        }
        
        // Create or update payment record
        $payment = Payment::where('order_id', $order->id)->first();
        
        if (!$payment) {
            $payment = Payment::create([
                'order_id' => $order->id,
                'gross_amount' => $order->total_price,
                'status' => 'settlement',
                'payment_type' => 'cash',
                'paid_at' => Carbon::now(),
            ]);
        } else {
            $payment->status = 'settlement';
            $payment->payment_type = 'cash';
            $payment->paid_at = Carbon::now();
            $payment->save();
        }
        
        // Update order status to paid
        $this->orderService->updateStatus($order, 'paid', $kasirId);
        
        Log::info('Cash payment confirmed', [
            'order_id' => $order->id,
            'kasir_id' => $kasirId,
            'order_code' => $order->order_code
        ]);
    });
}
    
    public function isValidCallback(array $payload): bool
    {
        $requiredFields = ['order_id', 'status_code', 'transaction_status', 'gross_amount', 'signature_key'];
        
        foreach ($requiredFields as $field) {
            if (!isset($payload[$field])) {
                return false;
            }
        }
        
        return true;
    }
    
    public function markAsPaid(Payment $payment, array $data): void
    {
        DB::transaction(function () use ($payment, $data) {
            $payment->status = 'settlement';
            $payment->paid_at = Carbon::now();
            $payment->transaction_id = $data['transaction_id'] ?? null;
            $payment->payment_type = $data['payment_type'] ?? null;
            $payment->raw_response = $data;
            $payment->save();
            
            $this->orderService->updateStatus($payment->order, 'paid');
        });
    }
    
    protected function mapMidtransStatusToPaymentStatus(string $transactionStatus): string
    {
        return match ($transactionStatus) {
            'settlement' => 'settlement',
            'pending' => 'pending',
            'expire' => 'expire',
            'cancel' => 'cancel',
            'deny' => 'deny',
            default => 'pending',
        };
    }
}