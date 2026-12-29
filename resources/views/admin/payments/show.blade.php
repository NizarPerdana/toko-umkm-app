@extends('layouts.app')
@section('title', 'Pembayaran '.$payment->orderGroup->group_code)
@section('content')
<x-title :title="'Pembayaran '.$payment->orderGroup->group_code"><x-badge :status="$payment->status" class="self-center" /></x-title>
<div class="grid gap-6 lg:grid-cols-2">
    <section class="card text-sm">
        <dl class="grid grid-cols-2 gap-y-2"><dt>Pembeli</dt><dd>{{ $payment->orderGroup->buyer->name }}</dd><dt>Tagihan</dt><dd class="font-bold">{{ rupiah($payment->amount) }}</dd><dt>Ditransfer</dt><dd class="{{ $payment->transferred_amount !== null && $payment->transferred_amount != $payment->amount ? 'font-bold text-red-700' : 'font-bold' }}">{{ $payment->transferred_amount !== null ? rupiah($payment->transferred_amount) : '-' }}</dd><dt>Pengirim</dt><dd>{{ $payment->sender_bank ?? '-' }} {{ $payment->sender_account_name }}</dd><dt>Waktu transfer</dt><dd>{{ $payment->transferred_at?->translatedFormat('d M Y H:i') ?? '-' }}</dd><dt>Diverifikasi</dt><dd>{{ $payment->verifier?->name ?? '-' }}</dd></dl>
        <h2 class="mb-2 mt-6">Pesanan</h2>
        <ul class="space-y-2">@foreach ($payment->orderGroup->orders as $order)<li class="flex justify-between gap-3"><span>{{ $order->invoice_no }}, {{ $order->store_name_snapshot }} <x-badge :status="$order->status" /></span><span class="tabular-nums">{{ rupiah($order->total_amount) }}</span></li>@endforeach</ul>
    </section>
    <section class="card"><h2 class="mb-3">Bukti transfer</h2>
        @if ($payment->proof_path)
            @if (str_ends_with($payment->proof_path, '.pdf'))<a class="link" target="_blank" href="{{ route('files.show', ['payment', $payment->id]) }}">Buka PDF</a>@else<a target="_blank" href="{{ route('files.show', ['payment', $payment->id]) }}"><img src="{{ route('files.show', ['payment', $payment->id]) }}" alt="Bukti transfer" class="max-h-80 rounded border"></a>@endif
        @else<p class="muted">Pembeli belum mengunggah bukti.</p>@endif
        @if ($payment->status === App\Enums\PaymentStatus::PENDING)<div class="mt-5"><form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="space-y-3">@csrf<x-textarea name="reason" label="Alasan (wajib bila menolak)" rows="2" /><div class="flex gap-2"><button name="decision" value="approve" class="btn btn-primary">Terima pembayaran</button><button name="decision" value="reject" class="btn btn-danger">Tolak bukti</button></div></form></div>@endif
    </section>
</div>
@endsection
