<?php

namespace App\Exceptions;

use Exception;

class PaymentException extends Exception
{
    public function render($request)
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'errors' => null
        ], $this->getCode() ?: 400);
    }
}