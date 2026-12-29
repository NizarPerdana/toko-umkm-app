@extends('layouts.app')
@section('title', 'Katalog')
@section('content')
<x-title :title="($filter['q'] ?? null) ? 'Hasil untuk “'.$filter['q'].'”' : 'Katalog produk'" :subtitle="$products->total().' produk'">
    @if ($filter['q'] ?? null)<a class="btn" href="{{ route('search', ['q' => $filter['q'], 'tab' => 'toko']) }}">Cari toko</a>@endif
</x-title>
<div class="grid gap-6 lg:grid-cols-[15rem_1fr]">
    <form method="GET" class="card h-fit space-y-4" aria-label="Filter katalog">
        <div>
            <label class="label" for="category">Kategori</label>
            <select id="category" name="category" class="input">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(($filter['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                    @foreach ($category->children as $child)<option value="{{ $child->slug }}" @selected(($filter['category'] ?? '') === $child->slug)>&nbsp;&nbsp;{{ $child->name }}</option>@endforeach
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <x-field name="min_price" label="Harga min." type="number" min="0" :value="$filter['min_price'] ?? null" />
            <x-field name="max_price" label="Harga maks." type="number" min="0" :value="$filter['max_price'] ?? null" />
        </div>
        <x-select name="city" label="Kota toko" :options="$cities->combine($cities)" :value="$filter['city'] ?? null" placeholder="Semua kota" />
        <x-select name="rating" label="Rating" :options="[4 => '4 ke atas', 3 => '3 ke atas']" :value="$filter['rating'] ?? null" placeholder="Semua rating" />
        <x-select name="sort" label="Urutkan" :options="['terbaru' => 'Terbaru', 'terlaris' => 'Terlaris', 'termurah' => 'Harga terendah', 'termahal' => 'Harga tertinggi', 'rating' => 'Rating tertinggi']" :value="$filter['sort'] ?? 'terbaru'" />
        <x-check name="in_stock" label="Hanya yang tersedia" :checked="$filter['in_stock'] ?? false" />
        <button class="btn btn-primary w-full">Terapkan filter</button>
        <input type="hidden" name="q" value="{{ $filter['q'] ?? '' }}">
        <a href="{{ route('catalog.index') }}" class="link block text-center text-sm">Atur ulang</a>
    </form>
    <div>
        @if ($products->isEmpty())
            <p class="card py-16 text-center">Tidak ada produk yang cocok. Coba longgarkan filter.</p>
        @endif
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3">@foreach ($products as $product)<x-product-card :product="$product" />@endforeach</div>
        <div class="mt-6">{{ $products->links() }}</div>
    </div>
</div>
@endsection
