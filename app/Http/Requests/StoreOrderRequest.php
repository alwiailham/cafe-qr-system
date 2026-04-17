<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.qty' => 'required|integer|min:1|max:20',
            'items.*.note' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cash,online',
            'table_token' => 'required|string|exists:tables,qr_code_token',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Cart tidak boleh kosong',
            'items.*.qty.min' => 'Quantity minimal 1',
            'items.*.qty.max' => 'Quantity maksimal 20 per item',
            'payment_method.in' => 'Metode pembayaran tidak valid',
        ];
    }
}