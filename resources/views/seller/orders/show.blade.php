@extends('layouts.app')
@section('title', $order->invoice_no)
@section('content')
<x-title :title="$order->invoice_no" :subtitle="$order->buyer->name.', '.$order->created_at->translatedFormat('d M Y H:i')"><x-badge :status="$order->status" class="self-center" /><a class="btn" href="{{ route('seller.orders.label', $order) }}">Label pengiriman PDF</a><a class="btn" href="{{ route('orders.invoice', $order) }}">Invoice PDF</a></x-title>
<div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
    <div class="space-y-6">
        <x-order-items :order="$order" />
        <dl class="card grid grid-cols-2 gap-y-1 text-sm"><dt>Komisi platform ({{ (float) $order->commission_rate }}%)</dt><dd class="num">-{{ rupiah($order->commission_amount) }}</dd><dt class="font-bold">Diterima toko</dt><dd class="num font-bold">{{ rupiah($order->seller_net_amount) }}</dd></dl>
        @if ($order->buyer_note)<p class="card text-sm"><strong>Catatan pembeli:</strong> {{ $order->buyer_note }}</p>@endif
        @if ($order->status === App\Enums\OrderStatus::DIPROSES)
            <section class="card"><h2 class="mb-3">Pesanan siap dikemas</h2><x-action :url="route('seller.orders.pack', $order)" label="Mulai kemas" class="btn-primary" /></section>
        @elseif ($order->status === App\Enums\OrderStatus::DIKEMAS)
            <form method="POST" action="{{ route('seller.orders.ship', $order) }}" class="card grid gap-4 sm:grid-cols-2">@csrf<h2 class="sm:col-span-2">Kirim pesanan</h2><x-field name="courier_name" label="Kurir" required /><x-field name="tracking_number" label="Nomor resi" required /><div><button class="btn btn-primary">Tandai dikirim</button></div></form>
        @endif
        @if (in_array($order->status, [App\Enums\OrderStatus::DIPROSES, App\Enums\OrderStatus::DIKEMAS], true))
            <details class="card"><summary class="cursor-pointer font-semibold text-slate-900">Tolak pesanan</summary><form method="POST" action="{{ route('seller.orders.reject', $order) }}" class="mt-4 space-y-3">@csrf<x-textarea name="reason" label="Alasan penolakan" rows="2" required /><button class="btn btn-danger">Tolak dan kembalikan dana</button></form></details>
        @endif
        @if ($order->complaint)<p class="card text-sm">Pesanan ini memiliki komplain. <a class="link" href="{{ route('seller.complaints.show', $order->complaint) }}">Buka komplain</a></p>@endif
        @if ($order->refund)<p class="card text-sm">Refund {{ rupiah($order->refund->amount) }} <x-badge :status="$order->refund->status" /></p>@endif
    </div>
    <aside class="space-y-6">
        <section class="card text-sm"><h2 class="mb-2">Kirim ke</h2><p><strong>{{ $order->recipient_name }}</strong> ({{ $order->recipient_phone }})<br>{{ $order->shipping_address_snapshot }}</p><p class="mt-2">Layanan {{ $order->shipping_service }}, {{ $order->total_weight_gram }} gram</p>@if ($order->tracking_number)<p class="mt-2">{{ $order->courier_name }}, resi {{ $order->tracking_number }}</p>@endif</section>
        <section class="card"><h2 class="mb-3">Riwayat</h2><x-timeline :order="$order" /></section>
    </aside>
</div>
@endsection
