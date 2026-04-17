<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;

interface PaymentServiceInterface
{
    public function createTransaction(Order $order, string $method): Payment;
    public function handleMidtransCallback(array $payload): void;
    public function confirmCashPayment(Order $order, int $kasirId): void;
    public function isValidCallback(array $payload): bool;
    public function markAsPaid(Payment $payment, array $data): void;
}