@extends('layouts.app')
@section('title', 'Ulasan')
@section('content')
<x-title title="Ulasan" />
<div class="mb-8 grid gap-6 lg:grid-cols-2">
    <x-chart :chart="$chart" />
    <section><h2 class="mb-3">Rata-rata rating per produk</h2><div class="table-wrap">
    <table class="table">
        <thead><tr><th>Produk</th><th>Toko</th><th class="num">Rating</th><th class="num">Ulasan</th></tr></thead>
        <tbody>
        @forelse ($ratings as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->store->name }}</td>
                <td class="num">{{ $product->avg_rating }}</td>
                <td class="num">{{ $product->reviews_count }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="py-10 text-center text-slate-500">Belum ada ulasan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div><div class="mt-4">{{ $ratings->links() }}</div></section>
</div>
<h2 class="mb-3">Ulasan terbaru untuk dimoderasi</h2>
<x-filter>
    <x-field name="q" label="Isi ulasan" :value="request('q')" />
    <x-select name="rating" label="Rating" :options="[1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5']" :value="request('rating')" placeholder="Semua" />
    <x-select name="visible" label="Tampil" :options="['1' => 'Ya', '0' => 'Tidak']" :value="request('visible')" placeholder="Semua" />
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Produk</th><th>Pembeli</th><th class="num">Rating</th><th>Ulasan</th><th>Tampil</th><th>Tindakan</th></tr></thead>
        <tbody>
        @forelse ($reviews as $review)
            <tr>
                <td>{{ $review->product->name }}</td>
                <td>{{ $review->user->name }}</td>
                <td class="num">{{ $review->rating }}</td>
                <td>{{ $review->comment }}</td>
                <td>{{ $review->is_visible ? 'Ya' : 'Tidak' }}</td>
                <td>@if ($review->is_visible)<form method="POST" action="{{ route('admin.reviews.moderate', $review) }}" class="flex gap-2">@csrf<input type="hidden" name="decision" value="reject"><input name="reason" required maxlength="300" placeholder="Alasan" aria-label="Alasan menyembunyikan ulasan {{ $review->user->name }}" class="input w-36"><button class="btn btn-danger btn-sm">Sembunyikan</button></form>
                    @else<x-action :url="route('admin.reviews.moderate', $review)" label="Tampilkan"><input type="hidden" name="decision" value="approve"></x-action>@endif</td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Tidak ada ulasan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $reviews->links() }}</div>
@endsection
