@extends('layouts.app')
@section('title', $voucher->exists ? 'Edit voucher' : 'Tambah voucher')
@section('content')
<x-title :title="$voucher->exists ? 'Edit voucher' : 'Tambah voucher'" />
<form method="POST" action="{{ $voucher->exists ? route($area.'.vouchers.update', $voucher) : route($area.'.vouchers.store') }}" class="card grid max-w-3xl gap-4 sm:grid-cols-2">
    @csrf @method($voucher->exists ? 'PUT' : 'POST')
    <x-field name="code" label="Kode voucher" :value="$voucher->code" class="uppercase" required />
    <x-field name="name" label="Nama" :value="$voucher->name" required />
    <x-select name="type" label="Jenis potongan" :options="['percentage' => 'Persentase', 'fixed' => 'Nominal']" :value="$voucher->type?->value" />
    <x-field name="value" label="Nilai (persen atau Rp)" type="number" min="1" :value="$voucher->value ? (float) $voucher->value : null" required />
    <x-field name="max_discount" label="Potongan maksimal (Rp)" type="number" min="1" :value="$voucher->max_discount ? (int) $voucher->max_discount : null" />
    <x-field name="min_purchase" label="Minimal belanja (Rp)" type="number" min="0" :value="(int) $voucher->min_purchase" required />
    <x-field name="usage_limit" label="Kuota total" type="number" min="1" :value="$voucher->usage_limit" help="Kosongkan bila tanpa batas." />
    <x-field name="usage_limit_per_user" label="Kuota per pembeli" type="number" min="1" :value="$voucher->usage_limit_per_user" required />
    <x-field name="starts_at" label="Mulai" type="datetime-local" :value="$voucher->starts_at?->format('Y-m-d\TH:i')" required />
    <x-field name="ends_at" label="Berakhir" type="datetime-local" :value="$voucher->ends_at?->format('Y-m-d\TH:i')" required />
    <x-check name="is_active" label="Voucher aktif" :checked="$voucher->is_active" />
    <div class="flex gap-2 sm:col-span-2"><button class="btn btn-primary">Simpan voucher</button><a class="btn" href="{{ route($area.'.vouchers.index') }}">Batal</a></div>
</form>
@endsection
