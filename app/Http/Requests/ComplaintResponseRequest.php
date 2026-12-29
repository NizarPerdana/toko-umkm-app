<?php

// Tujuan file: validasi tanggapan komplain penjual (UC-31).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComplaintResponseRequest extends FormRequest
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
            'seller_response' => ['required', 'string', 'min:10', 'max:1000'],
            'evidence' => ['nullable', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];
    }
}
