@extends('layouts.app')
@section('title', $banner->exists ? 'Edit banner' : 'Tambah banner')
@section('content')
<x-title :title="$banner->exists ? 'Edit banner' : 'Tambah banner'" />
<form method="POST" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" enctype="multipart/form-data" class="card grid max-w-3xl gap-4 sm:grid-cols-2">
    @csrf @method($banner->exists ? 'PUT' : 'POST')
    <div class="sm:col-span-2"><x-field name="title" label="Judul" :value="$banner->title" required /></div>
    <x-field name="image" label="Gambar" type="file" accept="image/*" :required="! $banner->exists" help="Rasio 10:3, maksimal 3 MB." />
    <x-field name="target_url" label="Tautan tujuan" :value="$banner->target_url" placeholder="/katalog" />
    <x-field name="starts_at" label="Mulai tayang" type="datetime-local" :value="$banner->starts_at?->format('Y-m-d\TH:i')" />
    <x-field name="ends_at" label="Selesai tayang" type="datetime-local" :value="$banner->ends_at?->format('Y-m-d\TH:i')" />
    <x-field name="sort_order" label="Urutan" type="number" min="0" :value="$banner->sort_order" required />
    <div class="self-end"><x-check name="is_active" label="Banner aktif" :checked="$banner->is_active" /></div>
    <div class="flex gap-2 sm:col-span-2"><button class="btn btn-primary">Simpan banner</button><a class="btn" href="{{ route('admin.banners.index') }}">Batal</a></div>
</form>
@endsection
