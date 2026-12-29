<?php

// Tujuan file: validasi produk (UC-42).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:5', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'condition' => ['required', 'in:baru,bekas'],
            'min_order' => ['required', 'integer', 'between:1,999'],
            'weight_gram' => ['required', 'integer', 'between:1,1000000'],
            'base_price' => ['required', 'numeric', 'min:1', 'max:9999999999'],
            'compare_price' => ['nullable', 'numeric', 'gt:base_price'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => [$this->isMethod('post') ? 'required' : 'exclude', 'integer', 'between:0,1000000'],
            'low_stock_threshold' => ['required', 'integer', 'between:0,1000000'],
            'status' => ['required', 'in:draft,active,archived'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
