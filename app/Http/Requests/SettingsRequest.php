<?php

// Tujuan file: validasi pengaturan global (UC-58).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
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
            'commission_rate' => ['required', 'numeric', 'between:0,50'],
            'payment_expiry_hours' => ['required', 'integer', 'between:1,168'],
            'auto_complete_days' => ['required', 'integer', 'between:1,30'],
            'min_withdrawal' => ['required', 'numeric', 'min:1000'],
            'fallback_shipping_rate' => ['required', 'numeric', 'min:0'],
            'bank_name' => ['required', 'string', 'max:50'],
            'bank_account_number' => ['required', 'string', 'max:40'],
            'bank_account_holder' => ['required', 'string', 'max:100'],
            'support_contact' => ['required', 'string', 'max:100'],
        ];
    }
}
