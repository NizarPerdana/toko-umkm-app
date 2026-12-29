<?php

// Tujuan file: validasi keputusan sengketa (UC-32).

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComplaintDecisionRequest extends FormRequest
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
            'decision' => ['required', 'in:refund,release'],
            'admin_decision' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }
}
