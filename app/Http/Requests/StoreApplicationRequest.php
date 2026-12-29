<?php

// Tujuan file: validasi pengajuan buka toko (UC-36).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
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
            'verification_doc' => ['required', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ];
    }
}
