<?php

// Tujuan file: validasi registrasi akun (UC-01).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'email' => ['required', 'string', 'lowercase', 'email', 'max:100', 'unique:users'],
            'phone' => ['required', 'regex:/^[0-9+]{9,15}$/'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }
}
