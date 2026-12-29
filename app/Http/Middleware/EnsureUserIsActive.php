<?php

// Tujuan file: mengeluarkan pengguna yang ditangguhkan walaupun sesinya masih aktif.

namespace App\Http\Middleware;

use App\Enums\UserStatus;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /** Periksa status akun di setiap permintaan. */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->status === UserStatus::SUSPENDED) {
            $reason = $request->user()->suspend_reason;
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', "Akun Anda ditangguhkan. Alasan: {$reason}");
        }

        return $next($request);
    }
}
