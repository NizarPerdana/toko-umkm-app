<?php

// Tujuan file: validasi profil pengguna (UC-03).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
            'email' => ['required', 'string', 'lowercase', 'email', 'max:100', Rule::unique('users')->ignore($this->user()->id)],
            'phone' => ['required', 'regex:/^[0-9+]{9,15}$/'],
            'avatar' => ['nullable', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
