<?php

// Tujuan file: memastikan hanya penjual dengan toko aktif yang masuk ke area penjual.

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoreIsActive
{
    /** Arahkan ke halaman pengajuan toko bila belum punya toko aktif. */
    public function handle(Request $request, Closure $next): Response
    {
        return $request->user()->hasActiveStore()
            ? $next($request)
            : redirect()->route('store-application.create')->with('error', 'Area penjual hanya untuk toko yang sudah aktif.');
    }
}
