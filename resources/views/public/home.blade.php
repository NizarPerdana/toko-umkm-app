@extends('layouts.app')
@section('content')
@if ($banner = $banners->first())
    <section class="relative mb-8 overflow-hidden rounded-xl">
        <img src="{{ media_url($banner->image_path) }}" alt="" class="h-56 w-full object-cover sm:h-72">
        <div class="absolute inset-0 flex max-w-xl flex-col items-start justify-center gap-4 p-6 sm:p-10">
            <h1 class="text-3xl text-white sm:text-4xl">{{ $banner->title }}</h1>
            @if ($banner->target_url)<a href="{{ $banner->target_url }}" class="btn border-amber-400 bg-amber-400 text-slate-900 hover:bg-amber-300">Lihat produk</a>@endif
        </div>
    </section>
@endif
<nav class="mb-8 flex gap-2 overflow-x-auto pb-1" aria-label="Kategori">
    @foreach ($categories as $category)
        <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="btn shrink-0">{{ $category->name }}</a>
    @endforeach
</nav>
<div class="mb-4 flex items-baseline justify-between"><h2 class="text-xl">Paling banyak dibeli</h2><a class="link text-sm" href="{{ route('catalog.index', ['sort' => 'terlaris']) }}">Lihat semua</a></div>
<div class="grid grid-cols-2 gap-4 md:grid-cols-4">@foreach ($popular as $product)<x-product-card :product="$product" />@endforeach</div>
@foreach ($banners->skip(1) as $banner)
    <a href="{{ $banner->target_url ?? '#' }}" class="relative my-8 block overflow-hidden rounded-xl"><img src="{{ media_url($banner->image_path) }}" alt="" class="h-32 w-full object-cover"><span class="absolute inset-0 flex max-w-lg items-center p-6 text-xl font-bold text-white">{{ $banner->title }}</span></a>
@endforeach
<h2 class="mb-4 mt-8 text-xl">Baru di TokoKita</h2>
<div class="grid grid-cols-2 gap-4 md:grid-cols-4">@foreach ($latest as $product)<x-product-card :product="$product" />@endforeach</div>
@endsection
