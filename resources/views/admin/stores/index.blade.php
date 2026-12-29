@extends('layouts.app')
@section('title', 'Toko')
@section('content')
<x-title title="Toko" />
<x-filter>
    <x-field name="q" label="Nama toko" :value="request('q')" />
    <x-select name="status" label="Status" :options="collect(App\Enums\StoreStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="request('status')" placeholder="Semua" />
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Toko</th><th>Pemilik</th><th>Kota</th><th class="num">Produk</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($stores as $store)
            <tr>
                <td><a class="link" href="{{ route('admin.stores.show', $store) }}">{{ $store->name }}</a></td>
                <td>{{ $store->owner->name }}</td>
                <td>{{ $store->city }}</td>
                <td class="num">{{ $store->products_count }}</td>
                <td><x-badge :status="$store->status" /></td>
            </tr>
        @empty
            <tr><td colspan="5" class="py-10 text-center text-slate-500">Tidak ada toko.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $stores->links() }}</div>
@endsection
