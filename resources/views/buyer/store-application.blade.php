@extends('layouts.app')
@section('title', 'Buka toko')
@section('content')
<x-title title="Buka toko" subtitle="Admin memeriksa pengajuan sebelum toko tampil di TokoKita." />
@if ($store)<section class="card mb-6 max-w-3xl"><h2>{{ $store->name }} <x-badge :status="$store->status" class="ml-1" /></h2><p class="mt-2 text-sm">{{ $store->rejection_reason ?? $store->suspend_reason ?? 'Pengajuan Anda sedang diperiksa admin.' }}</p></section>@endif
@if (! $store || $store->status === App\Enums\StoreStatus::REJECTED)
<form method="POST" action="{{ route('store-application.store') }}" enctype="multipart/form-data" class="card grid max-w-3xl gap-4 sm:grid-cols-2">
    @csrf
    <x-field name="name" label="Nama toko" :value="$store?->name" required />
    <x-field name="business_category" label="Bidang usaha" :value="$store?->business_category" required />
    <x-field name="phone" label="Telepon toko" :value="$store?->phone" required />
    <x-field name="province" label="Provinsi" :value="$store?->province" required />
    <x-field name="city" label="Kota" :value="$store?->city" required />
    <div class="sm:col-span-2"><x-textarea name="address" label="Alamat usaha" :value="$store?->address" rows="2" required /></div>
    <div class="sm:col-span-2"><x-textarea name="description" label="Deskripsi toko" :value="$store?->description" /></div>
    <div class="sm:col-span-2"><x-field name="verification_doc" label="Dokumen usaha" type="file" accept=".jpg,.jpeg,.png,.pdf" help="NIB, SKU, atau foto tempat usaha. Hanya dapat dilihat admin." required /></div>
    <div class="sm:col-span-2"><button class="btn btn-primary">Kirim pengajuan</button></div>
</form>
@endif
@endsection
