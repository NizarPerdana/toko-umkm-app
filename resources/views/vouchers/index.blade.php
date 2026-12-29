@extends('layouts.app')
@section('title', 'Voucher')
@section('content')
<x-title title="Voucher"><a class="btn btn-primary" href="{{ route($area.'.vouchers.create') }}">Tambah voucher</a></x-title>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Kode</th><th>Nama</th><th>Potongan</th><th class="num">Min. belanja</th><th class="num">Terpakai</th><th>Berlaku</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($vouchers as $voucher)
            <tr>
                <td><strong>{{ $voucher->code }}</strong></td>
                <td>{{ $voucher->name }}</td>
                <td>{{ $voucher->type->value === 'percentage' ? (float) $voucher->value.'%'.($voucher->max_discount ? ', maks. '.rupiah($voucher->max_discount) : '') : rupiah($voucher->value) }}</td>
                <td class="num">{{ rupiah($voucher->min_purchase) }}</td>
                <td class="num">{{ $voucher->usages_count }}{{ $voucher->usage_limit ? '/'.$voucher->usage_limit : '' }}</td>
                <td>{{ $voucher->starts_at->translatedFormat('d M Y') }} - {{ $voucher->ends_at->translatedFormat('d M Y') }}</td>
                <td>{{ $voucher->isCurrentlyValid() ? 'Berlaku' : 'Tidak berlaku' }}</td>
                <td><div class="flex gap-2"><a class="btn btn-sm" href="{{ route($area.'.vouchers.edit', $voucher) }}">Edit</a><x-action :url="route($area.'.vouchers.destroy', $voucher)" method="DELETE" label="Hapus" class="btn-danger" confirm="Hapus voucher {{ $voucher->code }}?" /></div></td>
            </tr>
        @empty
            <tr><td colspan="8" class="py-10 text-center text-slate-500">Belum ada voucher.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $vouchers->links() }}</div>
@endsection
