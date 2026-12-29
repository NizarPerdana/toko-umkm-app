@extends('layouts.app')
@section('title', $store->name)
@section('content')
<section class="card mb-6 flex flex-wrap items-center gap-5">
    <img src="{{ $store->logo_path ? media_url($store->logo_path) : asset('images/logo.svg') }}" alt="" class="h-20 w-20 rounded-lg object-cover">
    <div class="min-w-0 flex-1">
        <h1>{{ $store->name }}</h1>
        <p class="muted">{{ $store->business_category }} · {{ $store->city }}, {{ $store->province }}</p>
        <p class="mt-2 text-sm">{{ $store->description }}</p>
    </div>
    <dl class="text-sm">
        <div><dt class="inline text-slate-500">Rating:</dt> <dd class="inline font-semibold">{{ $store->reviews_count ? number_format($store->avg_rating, 1, ',').' ('.$store->reviews_count.' ulasan)' : 'Belum ada' }}</dd></div>
        @if ($store->open_time)<div><dt class="inline text-slate-500">Buka:</dt> <dd class="inline font-semibold">{{ substr($store->open_time, 0, 5) }}-{{ substr($store->close_time, 0, 5) }}</dd></div>@endif
        @unless ($store->is_open)<div class="font-semibold text-red-700">Sedang tutup sementara</div>@endunless
    </dl>
</section>
<div class="grid grid-cols-2 gap-4 md:grid-cols-4">@foreach ($products as $product)<x-product-card :product="$product" />@endforeach</div>
<div class="mt-6">{{ $products->links() }}</div>
@endsection
