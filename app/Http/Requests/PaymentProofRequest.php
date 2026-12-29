<?php

// Tujuan file: validasi unggah bukti pembayaran (UC-17).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentProofRequest extends FormRequest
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
            'sender_bank' => ['required', 'string', 'max:50'],
            'sender_account_name' => ['required', 'string', 'max:100'],
            'transferred_amount' => ['required', 'numeric', 'min:1'],
            'transferred_at' => ['required', 'date', 'before_or_equal:now'],
            'proof' => ['required', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ];
    }
}
