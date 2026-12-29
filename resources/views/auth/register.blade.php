@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="mx-auto max-w-md py-8">
    <div class="card">
        <h1 class="mb-5">Buat akun</h1>
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <x-field name="name" label="Nama lengkap" required autocomplete="name" />
            <x-field name="email" label="Email" type="email" required autocomplete="username" />
            <x-field name="phone" label="Nomor telepon" type="tel" required autocomplete="tel" />
            <x-field name="password" label="Kata sandi" type="password" required autocomplete="new-password" help="Minimal 8 karakter." />
            <x-field name="password_confirmation" label="Ulangi kata sandi" type="password" required autocomplete="new-password" />
            <button class="btn btn-primary w-full">Daftar</button>
        </form>
        <p class="muted mt-4">Sudah punya akun? <a class="link" href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
@endsection
