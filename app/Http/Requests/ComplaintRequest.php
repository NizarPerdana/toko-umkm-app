<?php

// Tujuan file: validasi pengajuan komplain (UC-30).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComplaintRequest extends FormRequest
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
            'reason' => ['required', 'in:Barang rusak,Barang tidak sesuai,Jumlah kurang,Lainnya'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'evidence' => ['required', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];
    }
}
