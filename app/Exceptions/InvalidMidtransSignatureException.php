<?php

namespace App\Exceptions;

use Exception;

class InvalidMidtransSignatureException extends Exception
{
    public function render($request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Invalid payment signature',
            'errors' => null
        ], 403);
    }
}