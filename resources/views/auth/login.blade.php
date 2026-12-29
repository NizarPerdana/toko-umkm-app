@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="mx-auto max-w-md py-8">
    <div class="card">
        <h1 class="mb-5">Masuk ke TokoKita</h1>
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <x-field name="email" label="Email" type="email" required autofocus autocomplete="username" />
            <x-field name="password" label="Kata sandi" type="password" required autocomplete="current-password" />
            <x-check name="remember" label="Ingat saya" />
            <button class="btn btn-primary w-full">Masuk</button>
        </form>
        <p class="muted mt-4">Belum punya akun? <a class="link" href="{{ route('register') }}">Daftar</a></p>
    </div>
</div>
@endsection
