<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VerifyMidtransSignature
{
    public function handle(Request $request, Closure $next)
    {
        $payload = $request->all();
        
        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $receivedSignature = $payload['signature_key'] ?? null;
        
        if (!$orderId || !$statusCode || !$grossAmount || !$receivedSignature) {
            Log::warning('Midtrans callback missing required fields', $payload);
            return response()->json(['error' => 'Invalid callback data'], 400);
        }
        
        $serverKey = config('midtrans.server_key');
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        
        if (!hash_equals($expectedSignature, $receivedSignature)) {
            Log::warning('Invalid Midtrans signature', [
                'expected' => $expectedSignature,
                'received' => $receivedSignature,
                'order_id' => $orderId
            ]);
            return response()->json(['error' => 'Invalid signature'], 403);
        }
        
        return $next($request);
    }
}