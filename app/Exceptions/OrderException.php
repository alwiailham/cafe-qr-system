<?php

namespace App\Exceptions;

use Exception;

class OrderException extends Exception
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