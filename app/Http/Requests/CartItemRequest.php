<?php

// Tujuan file: validasi penambahan dan perubahan isi keranjang (UC-11).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartItemRequest extends FormRequest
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
            'product_id' => [$this->isMethod('post') ? 'required' : 'exclude', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer'],
            'quantity' => [$this->isMethod('post') ? 'required' : 'sometimes', 'integer', 'between:1,999'],
            'is_selected' => ['sometimes', 'boolean'],
        ];
    }
}
