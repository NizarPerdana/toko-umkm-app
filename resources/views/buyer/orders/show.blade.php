@extends('layouts.app')
@section('title', $order->invoice_no)
@section('content')
<x-title :title="$order->invoice_no" :subtitle="$order->store_name_snapshot.', '.$order->created_at->translatedFormat('d M Y H:i')">
    <x-badge :status="$order->status" class="self-center text-sm" />
    @if ($order->status === App\Enums\OrderStatus::MENUNGGU_PEMBAYARAN)<a class="btn btn-primary" href="{{ route('payments.show', $order->orderGroup) }}">Bayar</a>@endif
    <a class="btn" href="{{ route('orders.invoice', $order) }}">Unduh invoice PDF</a>
</x-title>
<div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
    <div class="space-y-6">
        <x-order-items :order="$order" />
        @can('confirm', $order)
            <section class="card"><h2>Pesanan sudah sampai?</h2><p class="muted mb-3">Setelah dikonfirmasi, dana diteruskan ke penjual. Pesanan selesai otomatis pada {{ $order->auto_complete_at->translatedFormat('d M Y') }}.</p><x-action :url="route('orders.confirm', $order)" label="Pesanan diterima" class="btn-primary" confirm="Konfirmasi pesanan sudah diterima dengan baik?" /></section>
        @endcan
        @can('complain', $order)
            <details class="card" @if ($errors->hasAny(['description', 'evidence'])) open @endif><summary class="cursor-pointer font-semibold text-slate-900">Ajukan komplain</summary>
                <form method="POST" action="{{ route('orders.complain', $order) }}" enctype="multipart/form-data" class="mt-4 space-y-4">@csrf
                    @php($reasons = ['Barang rusak', 'Barang tidak sesuai', 'Jumlah kurang', 'Lainnya'])
                    <x-select name="reason" label="Alasan" :options="array_combine($reasons, $reasons)" /><x-textarea name="description" label="Penjelasan" required /><x-field name="evidence" label="Foto bukti" type="file" accept="image/*" required />
                    <button class="btn btn-danger">Kirim komplain</button></form></details>
        @endcan
        @if ($order->complaint)
            <section class="card"><h2>Komplain <x-badge :status="$order->complaint->status" class="ml-1" /></h2><p class="mt-2 text-sm"><strong>{{ $order->complaint->reason }}.</strong> {{ $order->complaint->description }}</p>
                @if ($order->complaint->seller_response)<p class="mt-2 text-sm"><strong>Tanggapan penjual:</strong> {{ $order->complaint->seller_response }}</p>@endif
                @if ($order->complaint->admin_decision)<p class="mt-2 text-sm"><strong>Keputusan admin:</strong> {{ $order->complaint->admin_decision }}</p>@endif</section>
        @endif
        @if ($order->refund)
            <section class="card"><h2>Refund <x-badge :status="$order->refund->status" class="ml-1" /></h2><p class="mt-2 text-sm">{{ rupiah($order->refund->amount) }} @if ($order->refund->proof_path) · <a class="link" target="_blank" href="{{ route('files.show', ['refund', $order->refund->id]) }}">Bukti transfer</a>@endif</p></section>
        @endif
        @can('review', $order)
            @foreach ($order->items as $item)
                <section class="card">
                    <h2>{{ $item->full_name }}</h2>
                    @if ($item->review)
                        <p class="mt-1 text-amber-700">{{ str_repeat('★', $item->review->rating) }}</p><p class="text-sm">{{ $item->review->comment }}</p>
                    @else
                        <form method="POST" action="{{ route('reviews.store', $item) }}" enctype="multipart/form-data" class="mt-3 space-y-3">@csrf
                            <fieldset><legend class="label">Rating</legend><div class="flex gap-4">@foreach (range(1, 5) as $star)<label class="flex items-center gap-1 text-sm"><input type="radio" name="rating" value="{{ $star }}" required class="text-teal-700 focus:ring-teal-600">{{ $star }}</label>@endforeach</div></fieldset>
                            <label class="block text-sm"><span class="label">Ulasan</span><textarea name="comment" rows="2" class="input"></textarea></label>
                            <label class="block text-sm"><span class="label">Foto (opsional)</span><input type="file" name="photo" accept="image/*"></label>
                            <button class="btn btn-primary btn-sm">Kirim ulasan</button></form>
                    @endif
                </section>
            @endforeach
        @endcan
        @can('cancel', $order)
            <details class="card"><summary class="cursor-pointer font-semibold text-slate-900">Batalkan pesanan</summary><form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-4 space-y-3">@csrf<x-textarea name="reason" label="Alasan pembatalan" rows="2" required /><button class="btn btn-danger">Batalkan pesanan</button></form></details>
        @endcan
    </div>
    <aside class="space-y-6">
        <section class="card text-sm"><h2 class="mb-2">Pengiriman</h2><p><strong>{{ $order->recipient_name }}</strong> ({{ $order->recipient_phone }})<br>{{ $order->shipping_address_snapshot }}</p>@if ($order->tracking_number)<p class="mt-3">{{ $order->courier_name }}<br>Resi: <strong>{{ $order->tracking_number }}</strong></p>@endif</section>
        <section class="card"><h2 class="mb-3">Riwayat</h2><x-timeline :order="$order" /></section>
    </aside>
</div>
@endsection
