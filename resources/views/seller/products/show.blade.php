@extends('layouts.app')
@section('title', $product->name)
@section('content')
<x-title :title="$product->name"><x-badge :status="$product->status" class="self-center" /><a class="btn" href="{{ route('seller.variants.index', $product) }}">Varian ({{ $product->variants->count() }})</a><a class="btn btn-primary" href="{{ route('seller.products.edit', $product) }}">Edit</a></x-title>
@if ($product->moderation_note)<p role="alert" class="mb-5 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900">Diturunkan admin: {{ $product->moderation_note }}</p>@endif
<div class="grid gap-6 lg:grid-cols-[18rem_1fr]">
    <div class="space-y-3">@foreach ($product->images as $image)<img src="{{ media_url($image->image_path) }}" alt="Foto {{ $loop->iteration }}" class="w-full rounded-lg border border-slate-200">@endforeach</div>
    <div class="space-y-6">
        <dl class="card grid grid-cols-2 gap-4 text-sm md:grid-cols-4">
            @foreach (['Harga jual' => rupiah($product->base_price), 'Harga modal' => $product->cost_price ? rupiah($product->cost_price) : '-', 'Stok' => $product->stock, 'Batas minimum' => $product->low_stock_threshold, 'Kategori' => $product->category->name, 'Berat' => $product->weight_gram.' gram', 'Terjual' => $product->sold_count, 'Rating' => $product->reviews_count ? $product->avg_rating : '-'] as $label => $value)
                <div><dt class="text-slate-500">{{ $label }}</dt><dd class="font-semibold text-slate-900">{{ $value }}</dd></div>
            @endforeach
        </dl>
        <section class="card"><h2 class="mb-2">Deskripsi</h2><p class="whitespace-pre-line text-sm">{{ $product->description ?: 'Belum ada deskripsi.' }}</p></section>
        <section><h2 class="mb-3">Mutasi stok terakhir</h2>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Waktu</th><th>Varian</th><th>Tipe</th><th class="num">Perubahan</th><th class="num">Stok akhir</th><th>Keterangan</th></tr></thead>
        <tbody>
        @forelse ($movements as $move)
            <tr>
                <td>{{ $move->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                <td>{{ $move->variant?->name ?? '-' }}</td>
                <td><x-badge :status="$move->type" /></td>
                <td class="num">{{ sprintf('%+d', $move->qty_change) }}</td>
                <td class="num">{{ $move->stock_after }}</td>
                <td>{{ $move->reason }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada mutasi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
        </section>
    </div>
</div>
@endsection
