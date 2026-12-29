<?php

// Tujuan file: pelanggaran aturan bisnis yang pesannya aman ditampilkan ke pengguna.

namespace App\Exceptions;

use DomainException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BusinessException extends DomainException
{
    /** Kembalikan pengguna ke halaman sebelumnya dengan pesan galat (atau JSON 422 untuk fetch). */
    public function render(Request $request): Response
    {
        return $request->expectsJson()
            ? response()->json(['message' => $this->getMessage()], 422)
            : back()->withInput($request->except('password'))->with('error', $this->getMessage());
    }

    /** Pelanggaran aturan bisnis bukan kerusakan sistem, jadi tidak perlu masuk log. */
    public function report(): bool
    {
        return true;
    }
}
