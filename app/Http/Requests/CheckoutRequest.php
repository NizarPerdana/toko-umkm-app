<?php

// Tujuan file: validasi checkout (UC-12).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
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
            'address_id' => ['required', 'integer'],
            'shipping' => ['nullable', 'array'],
            'shipping.*' => ['nullable', 'string', 'max:50'],
            'store_vouchers' => ['nullable', 'array'],
            'store_vouchers.*' => ['nullable', 'string', 'max:30'],
            'platform_voucher' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'string', 'max:300'],
        ];
    }
}
