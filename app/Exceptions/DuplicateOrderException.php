<?php

namespace App\Exceptions;

use Exception;

class DuplicateOrderException extends Exception
{
    public function render($request)
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'errors' => null
        ], 409);
    }
}