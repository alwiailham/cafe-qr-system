<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentCallbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_id' => 'required|string',
            'status_code' => 'required|string',
            'transaction_status' => 'required|string',
            'gross_amount' => 'required|string',
            'signature_key' => 'required|string',
            'payment_type' => 'nullable|string',
            'transaction_id' => 'nullable|string',
        ];
    }
}