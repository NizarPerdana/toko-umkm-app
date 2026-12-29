@extends('layouts.app')
@section('title', 'Ulasan')
@section('content')
<x-title title="Ulasan" />
<div class="space-y-3">
    @forelse ($reviews as $review)
        <article class="card"><p class="text-amber-700" aria-label="{{ $review->rating }} dari 5 bintang">{{ str_repeat('★', $review->rating) }}</p><p class="font-medium text-slate-800">{{ $review->product->name }}</p><p class="text-sm">{{ $review->comment }}</p><p class="muted">{{ $review->user->name }}, {{ $review->created_at->translatedFormat('d M Y') }} {{ $review->is_visible ? '' : '(disembunyikan admin)' }}</p>
            <form method="POST" action="{{ route('seller.reviews.reply', $review) }}" class="mt-3 flex flex-wrap gap-2">@csrf<input name="seller_reply" value="{{ $review->seller_reply }}" maxlength="500" required aria-label="Balasan untuk {{ $review->user->name }}" placeholder="Tulis balasan" class="input min-w-0 flex-1"><button class="btn">{{ $review->seller_reply ? 'Perbarui' : 'Balas' }}</button></form></article>
    @empty
        <p class="card py-10 text-center">Belum ada ulasan.</p>
    @endforelse
</div>
<div class="mt-4">{{ $reviews->links() }}</div>
@endsection
