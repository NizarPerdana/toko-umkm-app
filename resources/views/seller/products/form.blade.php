@extends('layouts.app')
@section('title', $product->exists ? 'Edit produk' : 'Tambah produk')
@section('content')
<x-title :title="$product->exists ? 'Edit produk' : 'Tambah produk'" />
<form method="POST" action="{{ $product->exists ? route('seller.products.update', $product) : route('seller.products.store') }}" enctype="multipart/form-data" novalidate x-data="productForm" @submit="submit" @focusout="check" class="card grid max-w-3xl gap-4 sm:grid-cols-2">
    @csrf @method($product->exists ? 'PUT' : 'POST')
    <div class="sm:col-span-2"><x-field name="name" label="Nama produk" :value="$product->name" required><p x-text="errors.name" class="mt-1 text-sm text-red-700" data-testid="live-name"></p></x-field></div>
    <x-select name="category_id" label="Kategori" :options="$categories->mapWithKeys(fn ($c) => [$c->id => ($c->parent ? $c->parent->name.' / ' : '').$c->name])" :value="$product->category_id" placeholder="Pilih kategori" />
    <x-select name="condition" label="Kondisi" :options="['baru' => 'Baru', 'bekas' => 'Bekas']" :value="$product->condition" />
    <x-field name="base_price" label="Harga jual (Rp)" type="number" min="1" :value="$product->base_price ? (int) $product->base_price : null" :readonly="$product->has_variants" :help="$product->has_variants ? 'Mengikuti varian termurah.' : null" required><p x-text="errors.base_price" class="mt-1 text-sm text-red-700" data-testid="live-price"></p></x-field>
    <x-field name="compare_price" label="Harga coret (Rp)" type="number" min="1" :value="$product->compare_price ? (int) $product->compare_price : null" />
    <x-field name="cost_price" label="Harga modal (Rp)" type="number" min="0" :value="$product->cost_price ? (int) $product->cost_price : null" help="Dipakai untuk estimasi laba. Tidak terlihat pembeli." />
    <x-field name="weight_gram" label="Berat (gram)" type="number" min="1" :value="$product->weight_gram" required />
    @unless ($product->exists)
        <x-field name="stock" label="Stok awal" type="number" min="0" :value="0" required><p x-text="errors.stock" class="mt-1 text-sm text-red-700" data-testid="live-stock"></p></x-field>
    @endunless
    <x-field name="low_stock_threshold" label="Peringatkan saat stok" type="number" min="0" :value="$product->low_stock_threshold" required />
    <x-field name="min_order" label="Minimal pembelian" type="number" min="1" :value="$product->min_order" required />
    <x-select name="status" label="Status" :options="['active' => 'Aktif', 'draft' => 'Draf', 'archived' => 'Diarsipkan']" :value="$product->status?->value" />
    <div class="sm:col-span-2"><x-textarea name="description" label="Deskripsi" rows="5" :value="$product->description" /></div>
    <div class="sm:col-span-2"><x-field name="images[]" label="Foto produk" type="file" accept="image/*" multiple help="Maksimal 5 foto, masing-masing 2 MB." /></div>
    <div class="flex gap-2 sm:col-span-2"><button class="btn btn-primary">Simpan produk</button><a class="btn" href="{{ route('seller.products.index') }}">Batal</a></div>
</form>
@if ($product->exists && $product->images->isNotEmpty())
    <h2 class="mb-3 mt-6">Foto saat ini</h2>
    <div class="flex flex-wrap gap-3">@foreach ($product->images as $image)<div class="text-center"><img src="{{ media_url($image->image_path) }}" alt="Foto {{ $loop->iteration }}" class="mb-2 h-28 w-28 rounded object-cover"><x-action :url="route('seller.products.images.destroy', [$product, $image->id])" method="DELETE" label="Hapus" class="btn-danger" confirm="Hapus foto ini?" /></div>@endforeach</div>
@endif
@endsection
