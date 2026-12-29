@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
<x-title title="Keranjang" />
@if ($groups->isEmpty())
    <p class="card py-16 text-center">Keranjang masih kosong. <a class="link" href="{{ route('catalog.index') }}">Mulai belanja</a></p>
@else
<div class="grid gap-6 lg:grid-cols-[1fr_18rem]" x-data="{ total: {{ (float) $total }}, error: '', async save(url, data, row) { try { const r = await sendJson(url, 'PATCH', data); this.total = r.total; if (row) row.textContent = rupiah(r.subtotal); this.error = '' } catch (e) { this.error = e.message } } }">
    <div class="space-y-4">
        <p x-show="error" x-text="error" x-cloak role="alert" class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900"></p>
        @foreach ($groups as $items)
            <section class="card">
                <h2 class="mb-3">{{ $items->first()->store->name }} <span class="muted font-normal">{{ $items->first()->store->city }}</span></h2>
                <ul class="divide-y divide-slate-100">
                    @foreach ($items as $item)
                        <li class="flex flex-wrap items-center gap-4 py-3" data-testid="cart-item">
                            <input type="checkbox" aria-label="Pilih {{ $item->product->name }}" @checked($item->is_selected) class="rounded border-slate-300 text-teal-700 focus:ring-teal-600" @change="save('{{ route('cart.update', $item) }}', { is_selected: $event.target.checked })">
                            <img src="{{ $item->product->image_url }}" alt="" class="h-16 w-16 rounded object-cover">
                            <div class="min-w-0 flex-1"><a class="font-medium text-slate-800 hover:text-teal-700" href="{{ route('products.show', $item->product->slug) }}">{{ $item->product->name }}</a>
                                <p class="muted">{{ $item->variant?->name }} {{ rupiah($item->unit_price) }} · stok {{ $item->available_stock }}</p></div>
                            <input type="number" min="{{ $item->product->min_order }}" max="{{ $item->available_stock }}" value="{{ $item->quantity }}" aria-label="Jumlah {{ $item->product->name }}" class="input w-20" @change="save('{{ route('cart.update', $item) }}', { quantity: Number($event.target.value) }, $refs.sub{{ $item->id }})">
                            <span class="w-28 text-right font-semibold tabular-nums" x-ref="sub{{ $item->id }}">{{ rupiah($item->subtotal) }}</span>
                            <x-action :url="route('cart.destroy', $item)" method="DELETE" label="Hapus" class="btn-danger" />
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
    <aside class="card h-fit lg:sticky lg:top-24">
        <p class="muted">Total barang dipilih</p>
        <p class="mb-4 text-2xl font-bold text-slate-900" x-text="rupiah(total)" data-testid="cart-total">{{ rupiah($total) }}</p>
        <a href="{{ route('checkout.index') }}" class="btn btn-primary w-full">Lanjut ke checkout</a>
        <p class="muted mt-3">Ongkir dan voucher dihitung di langkah berikutnya.</p>
    </aside>
</div>
@endif
@endsection
