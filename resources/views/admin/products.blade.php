@extends('layouts.app')
@section('title', 'Moderasi produk')
@section('content')
<x-title title="Moderasi produk" />
<x-filter>
    <x-field name="q" label="Nama produk" :value="request('q')" />
    <x-select name="status" label="Status" :options="collect(App\Enums\ProductStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="request('status')" placeholder="Semua" />
    <x-select name="store" label="Toko" :options="$stores" :value="request('store')" placeholder="Semua" />
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Produk</th><th>Toko</th><th>Kategori</th><th class="num">Harga</th><th>Status</th><th>Tindakan</th></tr></thead>
        <tbody>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->store->name }}</td>
                <td>{{ $product->category->name }}</td>
                <td class="num">{{ rupiah($product->base_price) }}</td>
                <td><x-badge :status="$product->status" /> @if ($product->moderation_note)<p class="mt-1 text-xs">{{ $product->moderation_note }}</p>@endif</td>
                <td>@if ($product->status === App\Enums\ProductStatus::TAKEDOWN)<x-action :url="route('admin.products.moderate', $product)" label="Pulihkan"><input type="hidden" name="decision" value="approve"></x-action>
                    @else<form method="POST" action="{{ route('admin.products.moderate', $product) }}" class="flex gap-2">@csrf<input type="hidden" name="decision" value="reject"><input name="reason" required maxlength="300" placeholder="Alasan" aria-label="Alasan menurunkan {{ $product->name }}" class="input w-40"><button class="btn btn-danger btn-sm">Turunkan</button></form>@endif</td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Tidak ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
