@extends('layouts.app')
@section('title', 'Profil toko')
@section('content')
<x-title title="Profil toko"><a class="btn" href="{{ route('stores.show', $store->slug) }}">Lihat toko</a></x-title>
<form method="POST" action="{{ route('seller.store.update') }}" enctype="multipart/form-data" class="card grid max-w-3xl gap-4 sm:grid-cols-2">
    @csrf @method('PUT')
    <x-field name="name" label="Nama toko" :value="$store?->name" required />
    <x-field name="business_category" label="Bidang usaha" :value="$store?->business_category" required />
    <x-field name="phone" label="Telepon toko" :value="$store?->phone" required />
    <x-field name="province" label="Provinsi" :value="$store?->province" required />
    <x-field name="city" label="Kota" :value="$store?->city" required />
    <div class="sm:col-span-2"><x-textarea name="address" label="Alamat usaha" :value="$store?->address" rows="2" required /></div>
    <div class="sm:col-span-2"><x-textarea name="description" label="Deskripsi toko" :value="$store?->description" /></div>
    <x-field name="open_time" label="Jam buka" type="time" :value="substr((string) $store->open_time, 0, 5)" />
    <x-field name="close_time" label="Jam tutup" type="time" :value="substr((string) $store->close_time, 0, 5)" />
    <x-field name="logo" label="Logo toko" type="file" accept="image/*" />
    <div class="self-end"><x-check name="is_open" label="Toko menerima pesanan" :checked="$store->is_open" /></div>
    <div class="sm:col-span-2"><button class="btn btn-primary">Simpan profil toko</button></div>
</form>
@endsection
