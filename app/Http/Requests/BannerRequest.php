<?php

// Tujuan file: validasi banner beranda (UC-52).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:100'],
            'image' => [$this->isMethod('post') ? 'required' : 'nullable', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'target_url' => ['nullable', 'max:255', 'regex:#^(/|https?://)#'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'is_active' => ['boolean'],
        ];
    }
}
