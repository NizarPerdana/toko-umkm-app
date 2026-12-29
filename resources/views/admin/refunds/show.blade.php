@extends('layouts.app')
@section('title', 'Refund '.$refund->order->invoice_no)
@section('content')
<x-title :title="'Refund '.$refund->order->invoice_no"><x-badge :status="$refund->status" class="self-center" /></x-title>
<div class="grid gap-6 lg:grid-cols-2">
    <dl class="card grid grid-cols-2 gap-y-2 text-sm"><dt>Pembeli</dt><dd>{{ $refund->order->buyer->name }}</dd><dt>Toko</dt><dd>{{ $refund->order->store->name }}</dd><dt>Alasan</dt><dd>{{ $refund->reason }}</dd><dt>Nominal</dt><dd class="font-bold">{{ rupiah($refund->amount) }}</dd><dt>Rekening asal pembayaran</dt><dd>{{ $refund->payment->sender_bank }} a.n. {{ $refund->payment->sender_account_name }}</dd><dt>Diproses oleh</dt><dd>{{ $refund->processor?->name ?? '-' }}</dd><dt>Referensi</dt><dd>{{ $refund->transfer_reference ?? '-' }}</dd></dl>
    @if ($refund->status === App\Enums\RefundStatus::PENDING)
        <form method="POST" action="{{ route('admin.refunds.complete', $refund) }}" enctype="multipart/form-data" class="card space-y-4">@csrf<h2>Catat transfer</h2><x-field name="amount" label="Nominal ditransfer (Rp)" type="number" min="1" :value="(int) $refund->amount" required /><x-field name="transfer_reference" label="Nomor referensi" required /><x-field name="proof" label="Bukti transfer" type="file" accept=".jpg,.jpeg,.png,.pdf" required /><button class="btn btn-primary">Selesaikan refund</button></form>
    @elseif ($refund->proof_path)<p class="card h-fit"><a class="link" target="_blank" href="{{ route('files.show', ['refund', $refund->id]) }}">Lihat bukti transfer</a></p>@endif
</div>
@endsection
