@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
@php($payment = $group->payment)
<x-title title="Pembayaran {{ $group->group_code }}"><x-badge :status="$payment->status" class="text-sm" /></x-title>
<div class="grid gap-6 lg:grid-cols-2">
    <section class="card">
        <p class="muted">Total tagihan</p>
        <p class="text-3xl font-bold text-slate-900" data-testid="grand-total">{{ rupiah($payment->amount) }}</p>
        @if ($payment->status === App\Enums\PaymentStatus::UNPAID && ! $payment->isExpired())
            <p class="mt-2 text-sm">Bayar sebelum <strong>{{ $payment->expired_at->translatedFormat('l, d M Y H:i') }}</strong></p>
            <dl class="mt-4 rounded-lg bg-slate-100 p-4 text-sm"><dt class="text-slate-500">Transfer ke</dt><dd class="font-semibold text-slate-900">{{ $bank['name'] }} {{ $bank['number'] }}<br>a.n. {{ $bank['holder'] }}</dd></dl>
        @endif
        @if ($payment->rejection_reason)<p role="alert" class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-900">Bukti sebelumnya ditolak: {{ $payment->rejection_reason }}</p>@endif
        <h2 class="mb-2 mt-6">Pesanan dalam tagihan ini</h2>
        <ul class="divide-y divide-slate-100 text-sm">
            @foreach ($group->orders as $order)
                <li class="flex flex-wrap items-center justify-between gap-2 py-3"><span><a class="link" href="{{ route('orders.show', $order) }}">{{ $order->invoice_no }}</a><br>{{ $order->store_name_snapshot }}</span><span class="text-right tabular-nums">{{ rupiah($order->total_amount) }}<br><x-badge :status="$order->status" /></span></li>
            @endforeach
        </ul>
        @if ($group->platform_discount > 0)<p class="mt-2 text-sm">Diskon platform: -{{ rupiah($group->platform_discount) }}</p>@endif
    </section>
    @if ($payment->status === App\Enums\PaymentStatus::UNPAID && ! $payment->isExpired())
        <form method="POST" action="{{ route('payments.proof', $group) }}" enctype="multipart/form-data" class="card h-fit space-y-4">
            @csrf
            <h2>Unggah bukti transfer</h2>
            <x-field name="sender_bank" label="Bank pengirim" required />
            <x-field name="sender_account_name" label="Nama pemilik rekening" :value="auth()->user()->name" required />
            <x-field name="transferred_amount" label="Nominal transfer" type="number" min="1" step="1" :value="(int) $payment->amount" required />
            <x-field name="transferred_at" label="Waktu transfer" type="datetime-local" :value="now()->format('Y-m-d\TH:i')" required />
            <x-field name="proof" label="Bukti transfer" type="file" accept=".jpg,.jpeg,.png,.pdf" help="JPG, PNG, atau PDF, maksimal 3 MB." required />
            <button class="btn btn-primary">Kirim bukti</button>
        </form>
    @elseif ($payment->proof_path)
        <section class="card h-fit"><h2 class="mb-2">Bukti transfer</h2><p class="text-sm">{{ $payment->sender_bank }} a.n. {{ $payment->sender_account_name }}, {{ rupiah($payment->transferred_amount) }}</p><a class="link text-sm" target="_blank" href="{{ route('files.show', ['payment', $payment->id]) }}">Lihat berkas</a></section>
    @endif
</div>
@endsection
