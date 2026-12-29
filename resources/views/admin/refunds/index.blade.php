@extends('layouts.app')
@section('title', 'Refund')
@section('content')
<x-title title="Refund" />
<x-filter>
    <x-select name="status" label="Status" :options="collect(App\Enums\RefundStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="request('status')" placeholder="Semua" />
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Invoice</th><th>Pembeli</th><th>Alasan</th><th class="num">Nominal</th><th>Diajukan</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($refunds as $refund)
            <tr>
                <td><a class="link" href="{{ route('admin.refunds.show', $refund) }}">{{ $refund->order->invoice_no }}</a></td>
                <td>{{ $refund->order->buyer->name }}</td>
                <td>{{ $refund->reason }}</td>
                <td class="num">{{ rupiah($refund->amount) }}</td>
                <td>{{ $refund->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                <td><x-badge :status="$refund->status" /></td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Tidak ada refund.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $refunds->links() }}</div>
@endsection
