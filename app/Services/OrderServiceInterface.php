<?php

namespace App\Services;

use App\Models\Order;

interface OrderServiceInterface

{
    public function createOrder(array $data, int $tableId): Order;
    public function calculateTotal(array $items): int;
    public function generateOrderCode(): string;
    public function updateStatus(Order $order, string $toStatus, ?int $changedBy = null): void;
    public function cancelOrder(Order $order, string $reason, ?int $changedBy = null): void;
    public function validateItems(array $items): void;
}