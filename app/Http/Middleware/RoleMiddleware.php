<?php

// Tujuan file: membatasi rute berdasarkan peran akun.

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /** Tolak bila peran pengguna tidak sesuai. */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        abort_unless($request->user()?->role->value === $role, 403, 'Halaman ini tidak tersedia untuk peran Anda.');

        return $next($request);
    }
}
