@extends('layouts.app')
@section('title', 'Saldo dan pencairan')
@section('content')
<x-title title="Saldo dan pencairan"><a class="btn btn-primary" href="{{ route('seller.withdrawals.create') }}">Cairkan dana</a></x-title>
<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <x-kpi :card="['label' => 'Saldo tersedia', 'value' => $wallet->available_balance, 'format' => 'money']" />
    <x-kpi :card="['label' => 'Saldo tertahan (pesanan berjalan)', 'value' => $wallet->pending_balance, 'format' => 'money']" />
    <x-kpi :card="['label' => 'Sedang dicairkan', 'value' => $wallet->held_withdrawal, 'format' => 'money']" />
</div>
<h2 class="mb-3">Pengajuan pencairan</h2>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Kode</th><th>Tanggal</th><th>Rekening</th><th class="num">Nominal</th><th>Status</th><th>Keterangan</th></tr></thead>
        <tbody>
        @forelse ($withdrawals as $row)
            <tr>
                <td>{{ $row->withdrawal_code }}</td>
                <td>{{ $row->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                <td>{{ $row->bank_name_snapshot }} {{ $row->account_number_snapshot }}</td>
                <td class="num">{{ rupiah($row->amount) }}</td>
                <td><x-badge :status="$row->status" /></td>
                <td>{{ $row->rejection_reason ?? $row->transfer_reference ?? '-' }} @if ($row->proof_path)<a class="link" target="_blank" href="{{ route('files.show', ['withdrawal', $row->id]) }}">Bukti</a>@endif</td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada pengajuan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<h2 class="mb-3 mt-8">Mutasi saldo tersedia</h2>
<x-filter>
    <x-select name="type" label="Jenis" :options="collect(App\Enums\WalletTransactionType::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="request('type')" placeholder="Semua" />
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th class="num">Debit</th><th class="num">Kredit</th><th class="num">Saldo</th></tr></thead>
        <tbody>
        @forelse ($transactions as $row)
            <tr>
                <td>{{ $row->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                <td><x-badge :status="$row->type" /></td>
                <td>{{ $row->description }}</td>
                <td class="num">{{ $row->debit > 0 ? rupiah($row->debit) : '-' }}</td>
                <td class="num">{{ $row->credit > 0 ? rupiah($row->credit) : '-' }}</td>
                <td class="num">{{ rupiah($row->balance_after) }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada mutasi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $transactions->links() }}</div>
@endsection
