@extends('layouts.app')
@section('title', 'Pesanan saya')
@section('content')
<x-title title="Pesanan saya" />
<x-filter>
    <x-field name="q" label="Nomor invoice" :value="request('q')" />
    <x-select name="status" label="Status" :options="collect(App\Enums\OrderStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="request('status')" placeholder="Semua" />
</x-filter>
<div class="space-y-3">
    @forelse ($orders as $order)
        <article class="card flex flex-wrap items-center justify-between gap-4">
            <div><a class="link" href="{{ route('orders.show', $order) }}">{{ $order->invoice_no }}</a> <x-badge :status="$order->status" class="ml-2" />
                <p class="mt-1 text-sm">{{ $order->store_name_snapshot }}: {{ $order->items->pluck('product_name_snapshot')->join(', ') }}</p><p class="muted">{{ $order->created_at->translatedFormat('d M Y H:i') }}</p></div>
            <div class="flex items-center gap-3"><span class="font-bold tabular-nums">{{ rupiah($order->total_amount) }}</span>
                @if ($order->status === App\Enums\OrderStatus::MENUNGGU_PEMBAYARAN)<a class="btn btn-primary btn-sm" href="{{ route('payments.show', $order->orderGroup) }}">Bayar</a>@else<a class="btn btn-sm" href="{{ route('orders.show', $order) }}">Detail</a>@endif</div>
        </article>
    @empty
        <p class="card py-16 text-center">Tidak ada pesanan.</p>
    @endforelse
</div>
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
