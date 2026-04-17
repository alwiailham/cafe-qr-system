<?php

namespace App\Exceptions;

use Exception;

class PrintException extends Exception
{
    public function render($request)
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'errors' => null
        ], 500);
    }
}