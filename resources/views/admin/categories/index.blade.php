@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<x-title title="Kategori"><a class="btn btn-primary" href="{{ route('admin.categories.create') }}">Tambah kategori</a></x-title>
<div class="table-wrap"><table class="table"><thead><tr><th>Kategori</th><th class="num">Produk</th><th class="num">Urutan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @foreach ($categories as $root)
        @foreach (collect([$root])->concat($root->children) as $category)
            <tr><td class="{{ $category->parent_id ? '!pl-10' : 'font-semibold text-slate-900' }}">{{ $category->name }}</td><td class="num">{{ $category->products_count }}</td><td class="num">{{ $category->sort_order }}</td><td>{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td><div class="flex gap-2"><a class="btn btn-sm" href="{{ route('admin.categories.edit', $category) }}">Edit</a><x-action :url="route('admin.categories.destroy', $category)" method="DELETE" label="Hapus" class="btn-danger" confirm="Hapus kategori {{ $category->name }}?" /></div></td></tr>
        @endforeach
    @endforeach
</tbody></table></div>
@endsection
