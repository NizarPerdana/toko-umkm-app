<?php

// Tujuan file: validasi tarif ongkir lokal (UC-58).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShippingRateRequest extends FormRequest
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
            'origin_city' => ['required', 'string', 'max:100'],
            'destination_city' => ['required', 'string', 'max:100'],
            'service_name' => ['required', 'string', 'max:50'],
            'rate_per_kg' => ['required', 'numeric', 'min:0'],
            'etd_days' => ['required', 'string', 'max:20'],
            'is_active' => ['boolean'],
        ];
    }
}
