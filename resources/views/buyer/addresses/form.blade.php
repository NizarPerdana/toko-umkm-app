@extends('layouts.app')
@section('title', $address->exists ? 'Ubah alamat' : 'Tambah alamat')
@section('content')
<x-title :title="$address->exists ? 'Ubah alamat' : 'Tambah alamat'" />
<form method="POST" action="{{ $address->exists ? route('addresses.update', $address) : route('addresses.store') }}" class="card grid max-w-2xl gap-4 sm:grid-cols-2">
    @csrf @method($address->exists ? 'PUT' : 'POST')
    <x-field name="label" label="Label" :value="$address->label ?? 'Rumah'" required />
    <x-field name="recipient_name" label="Nama penerima" :value="$address->recipient_name ?? auth()->user()->name" required />
    <x-field name="recipient_phone" label="Telepon penerima" :value="$address->recipient_phone ?? auth()->user()->phone" required />
    <x-field name="province" label="Provinsi" :value="$address->province" required />
    <x-field name="city" label="Kota" :value="$address->city" list="kota" required><datalist id="kota">@foreach ($cities as $city)<option value="{{ $city }}">@endforeach</datalist></x-field>
    <x-field name="district" label="Kecamatan" :value="$address->district" required />
    <x-field name="postal_code" label="Kode pos" :value="$address->postal_code" inputmode="numeric" required />
    <div class="sm:col-span-2"><x-textarea name="full_address" label="Alamat lengkap" :value="$address->full_address" required /></div>
    <x-check name="is_default" label="Jadikan alamat utama" :checked="$address->is_default" />
    <div class="flex gap-2 sm:col-span-2"><button class="btn btn-primary">Simpan alamat</button><a class="btn" href="{{ route('addresses.index') }}">Batal</a></div>
</form>
@endsection
