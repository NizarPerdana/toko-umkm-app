@extends('layouts.app')
@section('title', $category->exists ? 'Edit kategori' : 'Tambah kategori')
@section('content')
<x-title :title="$category->exists ? 'Edit kategori' : 'Tambah kategori'" />
<form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="card max-w-xl space-y-4">
    @csrf @method($category->exists ? 'PUT' : 'POST')
    <x-field name="name" label="Nama kategori" :value="$category->name" required />
    <x-select name="parent_id" label="Kategori induk" :options="$parents->pluck('name', 'id')" :value="$category->parent_id" placeholder="Tanpa induk" />
    <x-field name="sort_order" label="Urutan" type="number" min="0" :value="$category->sort_order" required />
    <x-check name="is_active" label="Kategori aktif" :checked="$category->is_active" />
    <div class="flex gap-2"><button class="btn btn-primary">Simpan kategori</button><a class="btn" href="{{ route('admin.categories.index') }}">Batal</a></div>
</form>
@endsection
