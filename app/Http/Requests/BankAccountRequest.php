<?php

// Tujuan file: validasi rekening bank toko (UC-38).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BankAccountRequest extends FormRequest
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
            'bank_name' => ['required', 'string', 'max:50'],
            'account_number' => ['required', 'regex:/^[0-9-]{5,30}$/'],
            'account_holder_name' => ['required', 'string', 'max:100'],
            'is_primary' => ['boolean'],
        ];
    }
}
