@extends('layouts.app')
@section('title', 'Produk')
@section('content')
<x-title title="Produk"><a class="btn btn-primary" href="{{ route('seller.products.create') }}">Tambah produk</a></x-title>
<x-filter>
    <x-field name="q" label="Nama produk" :value="request('q')" />
    <x-select name="status" label="Status" :options="collect(App\Enums\ProductStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="request('status')" placeholder="Semua" />
    <x-select name="category" label="Kategori" :options="$categories->pluck('name', 'slug')" :value="request('category')" placeholder="Semua" />
    <div class="w-28"><x-field name="min_price" label="Harga min." type="number" min="0" :value="request('min_price')" /></div>
    <div class="w-28"><x-field name="max_price" label="Harga maks." type="number" min="0" :value="request('max_price')" /></div>
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Produk</th><th>Kategori</th><th class="num">Harga</th><th class="num">Stok</th><th class="num">Terjual</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($products as $product)
            <tr>
                <td><a class="flex items-center gap-3 font-medium text-slate-800 hover:text-teal-700" href="{{ route('seller.products.show', $product) }}"><img src="{{ $product->image_url }}" alt="" class="h-10 w-10 rounded object-cover">{{ $product->name }}</a></td>
                <td>{{ $product->category->name }}</td>
                <td class="num">{{ rupiah($product->base_price) }}</td>
                <td class="num"><span class="{{ $product->isLowStock() ? 'font-bold text-red-700' : '' }}">{{ $product->stock }}</span></td>
                <td class="num">{{ $product->sold_count }}</td>
                <td><x-badge :status="$product->status" /></td>
                <td><div class="flex gap-2"><a class="btn btn-sm" href="{{ route('seller.products.edit', $product) }}">Edit</a><x-action :url="route('seller.products.destroy', $product)" method="DELETE" label="Hapus" class="btn-danger" confirm="Hapus produk {{ $product->name }}?" /></div></td>
            </tr>
        @empty
            <tr><td colspan="7" class="py-10 text-center text-slate-500">Tidak ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
