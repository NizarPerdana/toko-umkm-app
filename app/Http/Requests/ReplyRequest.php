<?php

// Tujuan file: validasi balasan ulasan (UC-34).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReplyRequest extends FormRequest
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
            'seller_reply' => ['required', 'string', 'max:500'],
        ];
    }
}
