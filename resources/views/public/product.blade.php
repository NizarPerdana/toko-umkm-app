@extends('layouts.app')
@section('title', $product->name)
@section('content')
@php($options = $product->variants->map(fn ($v) => ['id' => $v->id, 'name' => $v->name, 'price' => (float) $v->price, 'stock' => $v->stock])->values())
<nav class="muted mb-4" aria-label="Lokasi halaman"><a class="link" href="{{ route('catalog.index') }}">Katalog</a> / <a class="link" href="{{ route('catalog.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></nav>
<div class="grid gap-8 lg:grid-cols-2" x-data="{ options: {{ Js::from($options) }}, picked: null, get price() { return this.picked?.price ?? {{ (float) $product->base_price }} }, get stock() { return this.picked?.stock ?? {{ $product->stock }} }, photo: {{ Js::from($product->image_url) }} }">
    <div>
        <img :src="photo" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="aspect-square w-full rounded-xl border border-slate-200 bg-white object-cover">
        @if ($product->images->count() > 1)
            <div class="mt-3 flex gap-2">@foreach ($product->images as $image)<button type="button" @click="photo = {{ Js::from(media_url($image->image_path)) }}"><img src="{{ media_url($image->image_path) }}" alt="Foto {{ $loop->iteration }}" class="h-16 w-16 rounded border object-cover"></button>@endforeach</div>
        @endif
    </div>
    <div>
        <h1>{{ $product->name }}</h1>
        <p class="muted mt-1">{{ $product->reviews_count ? '★ '.number_format($product->avg_rating, 1, ',').' dari '.$product->reviews_count.' ulasan' : 'Belum ada ulasan' }} · {{ $product->sold_count }} terjual</p>
        <p class="mt-4 text-3xl font-bold text-slate-900" x-text="rupiah(price)">{{ rupiah($product->base_price) }}</p>
        <form method="POST" action="{{ route('cart.store') }}" class="mt-6 space-y-5">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            @if ($product->has_variants)
                <fieldset>
                    <legend class="label">Pilih varian</legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($product->variants as $variant)
                            <label class="btn cursor-pointer has-[:checked]:border-teal-700 has-[:checked]:bg-teal-50 has-[:checked]:text-teal-800 has-[:disabled]:opacity-50">
                                <input type="radio" name="variant_id" value="{{ $variant->id }}" class="sr-only" required @disabled($variant->stock < 1) @change="picked = options.find(o => o.id === {{ $variant->id }})">{{ $variant->name }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endif
            <p class="text-sm">Stok: <strong x-text="stock">{{ $product->stock }}</strong> · Berat {{ $product->weight_gram }} gram · Kondisi {{ $product->condition }}</p>
            <div class="flex flex-wrap items-end gap-3">
                <div class="w-24"><x-field name="quantity" label="Jumlah" type="number" :min="$product->min_order" :value="$product->min_order" required /></div>
                <button class="btn btn-primary" @disabled($product->stock < 1)>Tambah ke keranjang</button>
                <button class="btn" name="buy_now" value="1" @disabled($product->stock < 1)>Beli sekarang</button>
            </div>
        </form>
        <div class="mt-3"><x-action :url="route('wishlist.toggle', $product)" :label="$wished ? 'Hapus dari favorit' : 'Simpan ke favorit'" /></div>
        <a href="{{ route('stores.show', $product->store->slug) }}" class="card mt-6 block hover:border-teal-600"><span class="font-semibold text-slate-900">{{ $product->store->name }}</span><span class="muted block">{{ $product->store->city }}</span></a>
        <div class="mt-6 whitespace-pre-line text-sm leading-relaxed">{{ $product->description }}</div>
    </div>
</div>
<section class="mt-10" id="ulasan">
    <h2 class="mb-4 text-xl">Ulasan pembeli</h2>
    <div class="space-y-3">
        @forelse ($reviews as $review)
            <article class="card">
                <p class="text-amber-700" aria-label="{{ $review->rating }} dari 5 bintang">{{ str_repeat('★', $review->rating) }}<span class="text-slate-300">{{ str_repeat('★', 5 - $review->rating) }}</span></p>
                <p class="mt-1 text-sm">{{ $review->comment }}</p>
                @if ($review->photo_path)<img src="{{ media_url($review->photo_path) }}" alt="Foto ulasan" class="mt-2 h-24 rounded">@endif
                <p class="muted mt-1">{{ $review->user->name }}, {{ $review->created_at->translatedFormat('d M Y') }}</p>
                @if ($review->seller_reply)<p class="mt-3 rounded bg-slate-100 p-3 text-sm"><strong>Balasan penjual:</strong> {{ $review->seller_reply }}</p>@endif
            </article>
        @empty
            <p class="muted">Belum ada ulasan untuk produk ini.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $reviews->fragment('ulasan')->links() }}</div>
</section>
@if ($related->isNotEmpty())
    <h2 class="mb-4 mt-10 text-xl">Produk serupa</h2>
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">@foreach ($related as $item)<x-product-card :product="$item" />@endforeach</div>
@endif
@endsection
