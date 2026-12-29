<?php

// Tujuan file: validasi profil toko (UC-37).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStoreRequest extends FormRequest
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
            'description' => ['nullable', 'string', 'max:1000'],
            'business_category' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9+]{9,15}$/'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'open_time' => ['nullable', 'date_format:H:i'],
            'close_time' => ['nullable', 'date_format:H:i'],
            'is_open' => ['boolean'],
            'logo' => ['nullable', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
