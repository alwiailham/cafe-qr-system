<?php

namespace App\Services;

use App\Models\Order;

interface PrintServiceInterface
{
    public function printCustomerReceipt(Order $order): void;
    public function printKitchenTicket(Order $order): void;
    public function printBoth(Order $order): void;
    public function reprintOrder(Order $order, string $type = 'both'): void;
    public function shouldPrint(Order $order): bool;
}