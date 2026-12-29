@extends('layouts.app')
@section('title', 'Cari toko')
@section('content')
<x-title title="Toko untuk “{{ $keyword }}”" :subtitle="$stores->total().' toko'" />
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($stores as $store)
        <a href="{{ route('stores.show', $store->slug) }}" class="card hover:border-teal-600"><h2>{{ $store->name }}</h2><p class="muted">{{ $store->city }} · {{ $store->products_count }} produk</p></a>
    @empty
        <p class="muted">Tidak ada toko yang cocok.</p>
    @endforelse
</div>
<div class="mt-6">{{ $stores->links() }}</div>
@endsection
