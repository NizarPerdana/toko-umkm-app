<?php

// Tujuan file: registrasi akun baru (UC-01).

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /** Form registrasi. */
    public function create(): View
    {
        return view('auth.register');
    }

    /** Simpan akun lalu langsung masuk. */
    public function store(RegisterRequest $request): RedirectResponse
    {
        Auth::login(User::create($request->validated()));
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Selamat datang di TokoKita. Akun Anda sudah aktif.');
    }
}
