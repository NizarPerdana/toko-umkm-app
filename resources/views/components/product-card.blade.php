@props(['product'])
<article class="group overflow-hidden rounded-lg border border-slate-200 bg-white">
    <a href="{{ route('products.show', $product->slug) }}" class="block">
        <img src="{{ $product->image_url }}" alt="" loading="lazy" class="aspect-square w-full bg-slate-100 object-cover">
        <div class="p-3">
            <h3 class="line-clamp-2 min-h-10 text-sm font-medium text-slate-800 group-hover:text-teal-700">{{ $product->name }}</h3>
            <p class="mt-1 font-bold text-slate-900">{{ rupiah($product->base_price) }}
                @if ($product->compare_price)<s class="ml-1 text-xs font-normal text-slate-500">{{ rupiah($product->compare_price) }}</s>@endif
            </p>
            <p class="mt-1 truncate text-xs text-slate-500">{{ $product->store->name }}, {{ $product->store->city }}</p>
            <p class="mt-1 text-xs text-slate-500">
                @if ($product->reviews_count)<span class="text-amber-700">★ {{ number_format($product->avg_rating, 1, ',') }}</span> · @endif
                {{ $product->stock > 0 ? $product->sold_count.' terjual' : 'Stok habis' }}
            </p>
        </div>
    </a>
</article>
