@extends('layouts.app')
@section('title', 'Pencairan dana')
@section('content')
<x-title title="Pencairan dana" />
<x-filter>
    <x-select name="status" label="Status" :options="collect(App\Enums\WithdrawalStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="request('status')" placeholder="Semua" />
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Kode</th><th>Toko</th><th>Rekening</th><th class="num">Nominal</th><th>Diajukan</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($withdrawals as $row)
            <tr>
                <td><a class="link" href="{{ route('admin.withdrawals.show', $row) }}">{{ $row->withdrawal_code }}</a></td>
                <td>{{ $row->store->name }}</td>
                <td>{{ $row->bank_name_snapshot }} {{ $row->account_number_snapshot }}</td>
                <td class="num">{{ rupiah($row->amount) }}</td>
                <td>{{ $row->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                <td><x-badge :status="$row->status" /></td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Tidak ada pengajuan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $withdrawals->links() }}</div>
@endsection
