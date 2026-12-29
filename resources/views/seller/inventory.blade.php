@extends('layouts.app')
@section('title', 'Stok')
@section('content')
<x-title title="Stok" />
<form method="POST" action="{{ route('seller.inventory.adjust') }}" class="card mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" x-data="{ products: {{ Js::from($products->mapWithKeys(fn ($p) => [$p->id => ['stock' => $p->stock, 'variants' => $p->has_variants ? $p->variants->map->only(['id', 'name', 'stock']) : []]])) }}, id: '{{ old('product_id') }}', type: '{{ old('type', 'in') }}' }">
    @csrf
    <h2 class="sm:col-span-2 lg:col-span-3">Sesuaikan stok</h2>
    <div><label class="label" for="product_id">Produk</label><select id="product_id" name="product_id" class="input" x-model="id" required><option value="">Pilih produk</option>@foreach ($products as $product)<option value="{{ $product->id }}">{{ $product->name }}</option>@endforeach</select></div>
    <div x-show="products[id]?.variants.length" x-cloak><label class="label" for="variant_id">Varian</label><select id="variant_id" name="variant_id" class="input"><template x-for="v in products[id]?.variants ?? []" :key="v.id"><option :value="v.id" x-text="`${v.name} (stok ${v.stock})`"></option></template></select></div>
    <div><label class="label" for="type">Jenis</label><select id="type" name="type" class="input" x-model="type"><option value="in">Stok masuk</option><option value="out">Rusak atau hilang</option><option value="opname">Stock opname</option></select></div>
    <div><label class="label" for="qty" x-text="type === 'opname' ? 'Jumlah fisik sebenarnya' : 'Jumlah'">Jumlah</label><input id="qty" name="qty" type="number" min="0" class="input" value="{{ old('qty') }}" required><p class="mt-1 text-xs text-slate-500" x-show="products[id] && ! products[id].variants.length" x-text="`Stok sekarang ${products[id]?.stock}`"></p></div>
    <x-field name="reason" label="Keterangan" required />
    <div class="self-end"><button class="btn btn-primary">Simpan penyesuaian</button></div>
</form>
<h2 class="mb-3">Buku besar mutasi stok</h2>
<x-filter>
    <x-select name="type" label="Tipe" :options="collect(App\Enums\StockMovementType::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="request('type')" placeholder="Semua" />
    <x-field name="sku" label="Produk atau SKU" :value="request('sku')" />
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Waktu</th><th>Produk</th><th>Tipe</th><th class="num">Awal</th><th class="num">Perubahan</th><th class="num">Akhir</th><th>Keterangan</th><th>Pelaku</th></tr></thead>
        <tbody>
        @forelse ($movements as $move)
            <tr>
                <td>{{ $move->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                <td>{{ $move->product->name }} {{ $move->variant ? "({$move->variant->name})" : '' }}</td>
                <td><x-badge :status="$move->type" /></td>
                <td class="num">{{ $move->stock_before }}</td>
                <td class="num">{{ sprintf('%+d', $move->qty_change) }}</td>
                <td class="num">{{ $move->stock_after }}</td>
                <td>{{ $move->reason }}</td>
                <td>{{ $move->creator?->name ?? 'Sistem' }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="py-10 text-center text-slate-500">Belum ada mutasi stok.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection
