@extends('layouts.app')
@section('title', 'Pencairan '.$withdrawal->withdrawal_code)
@section('content')
<x-title :title="'Pencairan '.$withdrawal->withdrawal_code"><x-badge :status="$withdrawal->status" class="self-center" /></x-title>
<div class="grid gap-6 lg:grid-cols-2">
    <dl class="card grid h-fit grid-cols-2 gap-y-2 text-sm"><dt>Toko</dt><dd>{{ $withdrawal->store->name }}</dd><dt>Pemilik</dt><dd>{{ $withdrawal->store->owner->name }}</dd><dt>Rekening</dt><dd>{{ $withdrawal->bank_name_snapshot }} {{ $withdrawal->account_number_snapshot }}<br>a.n. {{ $withdrawal->account_holder_snapshot }}</dd><dt>Nominal</dt><dd class="font-bold">{{ rupiah($withdrawal->amount) }}</dd><dt>Saldo tersedia toko</dt><dd>{{ rupiah($withdrawal->store->wallet?->available_balance) }}</dd><dt>Catatan</dt><dd>{{ $withdrawal->note ?? '-' }}</dd><dt>Diproses oleh</dt><dd>{{ $withdrawal->processor?->name ?? '-' }}</dd><dt>Hasil</dt><dd>{{ $withdrawal->rejection_reason ?? $withdrawal->transfer_reference ?? '-' }}</dd></dl>
    @if ($withdrawal->status === App\Enums\WithdrawalStatus::PENDING)
        <div class="space-y-6"><form method="POST" action="{{ route('admin.withdrawals.approve', $withdrawal) }}" enctype="multipart/form-data" class="card space-y-4">@csrf<h2>Setujui dan catat transfer</h2><x-field name="transfer_reference" label="Nomor referensi" required /><x-field name="proof" label="Bukti transfer" type="file" accept=".jpg,.jpeg,.png,.pdf" required /><button class="btn btn-primary">Tandai sudah ditransfer</button></form>
        <details class="card"><summary class="cursor-pointer font-semibold text-slate-900">Tolak pengajuan</summary><div class="mt-4"><form method="POST" action="{{ route('admin.withdrawals.reject', $withdrawal) }}" class="space-y-3">@csrf<x-textarea name="reason" label="Alasan penolakan" rows="2" required /><button class="btn btn-danger">Tolak pengajuan</button></form></div></details></div>
    @endif
</div>
@endsection
