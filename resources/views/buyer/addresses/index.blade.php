@extends('layouts.app')
@section('title', 'Alamat')
@section('content')
<x-title title="Alamat pengiriman"><a href="{{ route('addresses.create') }}" class="btn btn-primary">Tambah alamat</a></x-title>
<div class="grid gap-4 md:grid-cols-2">
    @forelse ($addresses as $address)
        <article class="card">
            <h2>{{ $address->label }} @if ($address->is_default)<span class="ml-1 rounded bg-teal-100 px-2 py-0.5 text-xs text-teal-800">Utama</span>@endif</h2>
            <p class="mt-2 text-sm">{{ $address->recipient_name }} ({{ $address->recipient_phone }})<br>{{ $address->one_line }}</p>
            <div class="mt-4 flex gap-2"><a class="btn btn-sm" href="{{ route('addresses.edit', $address) }}">Ubah</a><x-action :url="route('addresses.destroy', $address)" method="DELETE" label="Hapus" class="btn-danger" confirm="Hapus alamat {{ $address->label }}?" /></div>
        </article>
    @empty
        <p class="muted">Belum ada alamat. Tambahkan satu untuk mulai berbelanja.</p>
    @endforelse
</div>
@endsection
