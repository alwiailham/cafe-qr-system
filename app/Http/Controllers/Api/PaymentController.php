<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;
    
    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }
    
    public function callback(Request $request)
    {
        // Log semua yang masuk
        Log::info('=== MIDTRANS CALLBACK HIT ===');
        Log::info('Method: ' . $request->method());
        Log::info('Headers: ' . json_encode($request->headers->all()));
        Log::info('Payload: ' . json_encode($request->all()));
        
        try {
            $this->paymentService->handleMidtransCallback($request->all());
            
            Log::info('Callback processed successfully');
            
            return response()->json([
                'status_code' => 200,
                'message' => 'OK'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Callback failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'status_code' => 500,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}