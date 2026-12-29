<?php

// Tujuan file: validasi pengecekan voucher (UC-14).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplyVoucherRequest extends FormRequest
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
            'code' => ['required', 'string', 'max:30'],
            'scope' => ['required', 'in:store,platform'],
            'store_id' => ['nullable', 'required_if:scope,store', 'integer'],
        ];
    }
}
