<?php

// Tujuan file: validasi pengajuan pencairan dana (UC-55).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WithdrawalRequest extends FormRequest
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
            'bank_account_id' => ['required', 'integer'],
            'amount' => ['required', 'numeric', 'min:1'],
            'note' => ['nullable', 'string', 'max:300'],
        ];
    }
}
