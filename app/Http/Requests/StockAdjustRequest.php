<?php

// Tujuan file: validasi penyesuaian stok (UC-47).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockAdjustRequest extends FormRequest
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
            'product_id' => ['required', 'integer'],
            'variant_id' => ['nullable', 'integer'],
            'type' => ['required', 'in:in,out,opname'],
            'qty' => ['required', 'integer', 'max:1000000', $this->input('type') === 'opname' ? 'min:0' : 'min:1'],
            'reason' => ['required', 'string', 'max:300'],
        ];
    }
}
