<?php

// Tujuan file: validasi batas minimum stok (UC-48).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThresholdRequest extends FormRequest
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
            'low_stock_threshold' => ['required', 'integer', 'between:0,1000000'],
            'variant_id' => ['nullable', 'integer'],
        ];
    }
}
