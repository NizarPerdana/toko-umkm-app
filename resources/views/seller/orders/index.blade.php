@extends('layouts.app')
@section('title', 'Pesanan')
@section('content')
<x-title title="Pesanan" />
<x-filter>
    <x-field name="q" label="Nomor invoice" :value="request('q')" />
    <x-select name="status" label="Status" :options="collect(App\Enums\OrderStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="request('status')" placeholder="Semua" />
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Invoice</th><th>Tanggal</th><th>Pembeli</th><th>Produk</th><th class="num">Total</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td><a class="link" href="{{ route('seller.orders.show', $order) }}">{{ $order->invoice_no }}</a></td>
                <td>{{ $order->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                <td>{{ $order->buyer->name }}</td>
                <td>{{ $order->items->pluck('product_name_snapshot')->join(', ') }}</td>
                <td class="num">{{ rupiah($order->total_amount) }}</td>
                <td><x-badge :status="$order->status" /></td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Tidak ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
