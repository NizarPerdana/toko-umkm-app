<?php

// Tujuan file: validasi pengiriman pesanan (UC-26).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShipOrderRequest extends FormRequest
{
    /** Kepemilikan data diperiksa oleh Policy di controller. */
    public function authorize(): bool
    {
        return true;
    }

    /** Aturan validasi. */
    public function rules(): array
    {
        return [
            'courier_name' => ['required', 'string', 'max:50'],
            'tracking_number' => ['required', 'string', 'max:60'],
        ];
    }
}
