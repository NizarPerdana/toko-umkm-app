@extends('layouts.app')
@section('title', 'Komplain')
@section('content')
<x-title title="Komplain" />
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Invoice</th><th>Toko</th><th>Pembeli</th><th>Alasan</th><th>Diajukan</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($complaints as $complaint)
            <tr>
                <td><a class="link" href="{{ route('admin.complaints.show', $complaint) }}">{{ $complaint->order->invoice_no }}</a></td>
                <td>{{ $complaint->order->store->name }}</td>
                <td>{{ $complaint->buyer->name }}</td>
                <td>{{ $complaint->reason }}</td>
                <td>{{ $complaint->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                <td><x-badge :status="$complaint->status" /></td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada komplain.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $complaints->links() }}</div>
@endsection
