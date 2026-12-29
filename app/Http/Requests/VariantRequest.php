<?php

// Tujuan file: validasi varian produk (UC-43).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VariantRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:100'],
            'sku' => ['required', 'string', 'max:60', Rule::unique('product_variants')->ignore($this->route('variant'))],
            'price' => ['required', 'numeric', 'min:1', 'max:9999999999'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'weight_gram' => ['required', 'integer', 'between:1,1000000'],
            'stock' => [$this->isMethod('post') ? 'required' : 'exclude', 'integer', 'between:0,1000000'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }
}
