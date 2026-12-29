<?php

// Tujuan file: validasi bukti transfer admin untuk refund dan pencairan (UC-20, UC-56).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferProofRequest extends FormRequest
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
            'amount' => ['sometimes', 'required', 'numeric', 'min:1'],
            'transfer_reference' => ['required', 'string', 'max:100'],
            'proof' => ['required', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }
}
