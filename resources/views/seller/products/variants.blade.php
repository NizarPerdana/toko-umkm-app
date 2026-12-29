@extends('layouts.app')
@section('title', 'Varian: '.$product->name)
@section('content')
<x-title :title="'Varian: '.$product->name"><a class="btn" href="{{ route('seller.products.show', $product) }}">Kembali ke produk</a></x-title>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Varian</th><th>SKU</th><th class="num">Harga</th><th class="num">Modal</th><th class="num">Stok</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($product->variants as $row)
            <tr>
                <td>{{ $row->name }}</td>
                <td>{{ $row->sku }}</td>
                <td class="num">{{ rupiah($row->price) }}</td>
                <td class="num">{{ $row->cost_price ? rupiah($row->cost_price) : '-' }}</td>
                <td class="num">{{ $row->stock }}</td>
                <td>{{ $row->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td><div class="flex gap-2"><a class="btn btn-sm" href="{{ route('seller.variants.edit', [$product, $row]) }}">Edit</a><x-action :url="route('seller.variants.destroy', [$product, $row])" method="DELETE" label="Hapus" class="btn-danger" confirm="Hapus varian {{ $row->name }}?" /></div></td>
            </tr>
        @empty
            <tr><td colspan="7" class="py-10 text-center text-slate-500">Produk ini belum punya varian.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<form method="POST" action="{{ $variant->exists ? route('seller.variants.update', [$product, $variant]) : route('seller.variants.store', $product) }}" class="card mt-6 grid gap-4 sm:grid-cols-3">
    @csrf @method($variant->exists ? 'PUT' : 'POST')
    <h2 class="sm:col-span-3">{{ $variant->exists ? 'Edit varian' : 'Tambah varian' }}</h2>
    <x-field name="name" label="Nama varian" :value="$variant->name" required />
    <x-field name="sku" label="SKU" :value="$variant->sku" required />
    <x-field name="price" label="Harga (Rp)" type="number" min="1" :value="(int) $variant->price" required />
    <x-field name="cost_price" label="Harga modal (Rp)" type="number" min="0" :value="$variant->cost_price ? (int) $variant->cost_price : null" />
    <x-field name="weight_gram" label="Berat (gram)" type="number" min="1" :value="$variant->weight_gram" required />
    @unless ($variant->exists)<x-field name="stock" label="Stok awal" type="number" min="0" :value="0" required />@endunless
    <x-field name="low_stock_threshold" label="Peringatkan saat stok" type="number" min="0" :value="$variant->low_stock_threshold" required />
    <div class="self-end"><x-check name="is_active" label="Varian aktif" :checked="$variant->is_active" /></div>
    <div class="sm:col-span-3"><button class="btn btn-primary">Simpan varian</button></div>
</form>
@endsection
