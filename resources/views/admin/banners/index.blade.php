@extends('layouts.app')
@section('title', 'Banner')
@section('content')
<x-title title="Banner"><a class="btn btn-primary" href="{{ route('admin.banners.create') }}">Tambah banner</a></x-title>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Gambar</th><th>Judul</th><th>Tujuan</th><th class="num">Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($banners as $banner)
            <tr>
                <td><img src="{{ media_url($banner->image_path) }}" alt="" class="h-12 w-32 rounded object-cover"></td>
                <td>{{ $banner->title }}</td>
                <td>{{ $banner->target_url ?? '-' }}</td>
                <td class="num">{{ $banner->sort_order }}</td>
                <td>{{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td><div class="flex gap-2"><a class="btn btn-sm" href="{{ route('admin.banners.edit', $banner) }}">Edit</a><x-action :url="route('admin.banners.destroy', $banner)" method="DELETE" label="Hapus" class="btn-danger" confirm="Hapus banner {{ $banner->title }}?" /></div></td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada banner.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $banners->links() }}</div>
@endsection
