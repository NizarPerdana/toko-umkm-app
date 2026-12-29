@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<x-title title="Profil" />
<div class="grid gap-6 lg:grid-cols-2">
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="card space-y-4">
        @csrf @method('PATCH')
        <h2>Data diri</h2>
        <x-field name="name" label="Nama lengkap" :value="$user->name" required />
        <x-field name="email" label="Email" type="email" :value="$user->email" required />
        <x-field name="phone" label="Nomor telepon" type="tel" :value="$user->phone" required />
        <x-field name="avatar" label="Foto profil" type="file" accept="image/*" />
        <button class="btn btn-primary">Simpan profil</button>
    </form>
    <form method="POST" action="{{ route('password.update') }}" class="card space-y-4">
        @csrf @method('PUT')
        <h2>Ganti kata sandi</h2>
        <x-field name="current_password" label="Kata sandi sekarang" type="password" required autocomplete="current-password" />
        <x-field name="password" label="Kata sandi baru" type="password" required autocomplete="new-password" />
        <x-field name="password_confirmation" label="Ulangi kata sandi baru" type="password" required autocomplete="new-password" />
        <button class="btn btn-primary">Ganti kata sandi</button>
    </form>
</div>
@endsection
