@extends('layouts.app')
@section('title', 'Favorit')
@section('content')
<x-title title="Favorit" />
@if ($items->isEmpty())<p class="card py-16 text-center">Belum ada favorit. <a class="link" href="{{ route('catalog.index') }}">Jelajahi katalog</a></p>@endif
<div class="grid grid-cols-2 gap-4 md:grid-cols-4">
    @foreach ($items as $item)
        <div><x-product-card :product="$item->product" /><div class="mt-2"><x-action :url="route('wishlist.destroy', $item)" method="DELETE" label="Hapus" class="w-full" /></div></div>
    @endforeach
</div>
<div class="mt-6">{{ $items->links() }}</div>
@endsection
