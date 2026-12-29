<?php

// Tujuan file: validasi alamat pengiriman (UC-04).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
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
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:100'],
            'recipient_phone' => ['required', 'regex:/^[0-9+]{9,15}$/'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'digits:5'],
            'full_address' => ['required', 'string', 'max:500'],
            'is_default' => ['boolean'],
        ];
    }
}
