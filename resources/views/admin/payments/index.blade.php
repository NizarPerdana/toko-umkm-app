@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
<x-title title="Pembayaran" />
<x-filter>
    <x-field name="q" label="Kode tagihan" :value="request('q')" />
    <x-select name="status" label="Status" :options="collect(App\Enums\PaymentStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="request('status')" placeholder="Semua" />
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Kode</th><th>Pembeli</th><th>Tanggal</th><th class="num">Nominal</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($payments as $payment)
            <tr>
                <td><a class="link" href="{{ route('admin.payments.show', $payment) }}">{{ $payment->orderGroup->group_code }}</a></td>
                <td>{{ $payment->orderGroup->buyer->name }}</td>
                <td>{{ $payment->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                <td class="num">{{ rupiah($payment->amount) }}</td>
                <td><x-badge :status="$payment->status" /></td>
            </tr>
        @empty
            <tr><td colspan="5" class="py-10 text-center text-slate-500">Tidak ada pembayaran.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $payments->links() }}</div>
@endsection
