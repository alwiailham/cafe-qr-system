<?php

namespace App\Services;

use App\Models\Order;

interface MidtransServiceInterface
{
    public function requestSnapToken(Order $order): string;
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $serverKey, string $receivedSignature): bool;
    public function buildItemDetails(Order $order): array;
    public function buildCustomerDetails(Order $order): array;
    public function getSnapJsUrl(): string; // Add this method
}