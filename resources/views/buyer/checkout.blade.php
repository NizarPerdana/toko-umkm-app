@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<x-title title="Checkout" subtitle="Satu pembayaran, dikirim terpisah oleh tiap toko." />
<form method="GET" class="card mb-6">
    <label class="label" for="address">Alamat pengiriman</label>
    <select id="address" name="address" class="input" onchange="this.form.submit()">
        @foreach ($addresses as $option)<option value="{{ $option->id }}" @selected($option->id === $address->id)>{{ $option->label }}: {{ $option->recipient_name }}, {{ $option->one_line }}</option>@endforeach
    </select>
    <noscript><button class="btn mt-2">Ganti alamat</button></noscript>
</form>
@php
    $initial = $stores->map(fn ($s) => ['subtotal' => (float) $s['subtotal'], 'shipping' => (float) $s['shipping']->first()['cost'], 'discount' => 0, 'code' => '', 'note' => '']);
@endphp
<form method="POST" action="{{ route('checkout.store') }}" class="grid gap-6 lg:grid-cols-[1fr_20rem]"
    x-data="{ stores: {{ Js::from($initial) }}, platform: { code: '', discount: 0, note: '' },
        sum(key) { return Object.values(this.stores).reduce((t, s) => t + s[key], 0) },
        async apply(target, scope, storeId = null) { try { const r = await sendJson('{{ route('checkout.voucher') }}', 'POST', { code: target.code, scope, store_id: storeId }); target.discount = r.discount; target.note = r.message } catch (e) { target.discount = 0; target.note = e.message } },
        get total() { return this.sum('subtotal') - this.sum('discount') + this.sum('shipping') - this.platform.discount } }">
    @csrf
    <input type="hidden" name="address_id" value="{{ $address->id }}">
    <div class="space-y-4">
        @foreach ($stores as $id => $group)
            <section class="card" data-testid="checkout-store">
                <h2 class="mb-3">{{ $group['store']->name }}</h2>
                <ul class="mb-4 space-y-2 text-sm">
                    @foreach ($group['items'] as $item)<li class="flex justify-between gap-4"><span>{{ $item->product->name }} {{ $item->variant ? "({$item->variant->name})" : '' }} x{{ $item->quantity }}</span><span class="tabular-nums">{{ rupiah($item->subtotal) }}</span></li>@endforeach
                </ul>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="shipping-{{ $id }}">Pengiriman ({{ $group['weight'] }} gram)</label>
                        <select id="shipping-{{ $id }}" name="shipping[{{ $id }}]" class="input" @change="stores[{{ $id }}].shipping = Number($event.target.selectedOptions[0].dataset.cost)">
                            @foreach ($group['shipping'] as $option)<option value="{{ $option['service'] }}" data-cost="{{ $option['cost'] }}">{{ $option['service'] }}, {{ $option['etd'] }} hari: {{ rupiah($option['cost']) }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label" for="voucher-{{ $id }}">Voucher toko</label>
                        <div class="flex gap-2"><input id="voucher-{{ $id }}" name="store_vouchers[{{ $id }}]" x-model="stores[{{ $id }}].code" class="input uppercase"><button type="button" class="btn" @click="apply(stores[{{ $id }}], 'store', {{ $id }})">Pakai</button></div>
                        <p class="mt-1 text-xs" x-text="stores[{{ $id }}].note" aria-live="polite"></p>
                    </div>
                    <div class="sm:col-span-2"><label class="label" for="note-{{ $id }}">Catatan untuk penjual</label><input id="note-{{ $id }}" name="notes[{{ $id }}]" maxlength="300" class="input"></div>
                </div>
            </section>
        @endforeach
    </div>
    <aside class="card h-fit space-y-4 lg:sticky lg:top-24">
        <div>
            <label class="label" for="platform_voucher">Voucher platform</label>
            <div class="flex gap-2"><input id="platform_voucher" name="platform_voucher" x-model="platform.code" class="input uppercase"><button type="button" class="btn" @click="apply(platform, 'platform')">Pakai</button></div>
            <p class="mt-1 text-xs" x-text="platform.note" aria-live="polite"></p>
        </div>
        <dl class="grid grid-cols-2 gap-y-2 text-sm">
            <dt>Subtotal</dt><dd class="num" x-text="rupiah(sum('subtotal'))">{{ rupiah($subtotal) }}</dd>
            <dt>Ongkir</dt><dd class="num" x-text="rupiah(sum('shipping'))"></dd>
            <dt>Diskon</dt><dd class="num" x-text="'-' + rupiah(sum('discount') + platform.discount)"></dd>
            <dt class="text-base font-bold text-slate-900">Total</dt><dd class="num text-base font-bold text-slate-900" x-text="rupiah(total)" data-testid="checkout-total"></dd>
        </dl>
        <button class="btn btn-primary w-full">Buat pesanan</button>
        <p class="muted">Total akhir dihitung ulang oleh sistem saat pesanan dibuat.</p>
    </aside>
</form>
@endsection
