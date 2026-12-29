@if ($paginator->hasPages())
<nav class="flex flex-wrap items-center justify-between gap-3 text-sm" aria-label="Halaman">
    <p class="muted">{{ $paginator->firstItem() }}-{{ $paginator->lastItem() }} dari {{ $paginator->total() }}</p>
    <div class="flex flex-wrap gap-1">
        @unless ($paginator->onFirstPage())<a class="btn btn-sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>@endunless
        @foreach ($elements as $element)
            @if (is_string($element))<span class="px-2 py-1.5">{{ $element }}</span>@else
                @foreach ($element as $page => $url)
                    @if ($page === $paginator->currentPage())<span class="btn btn-primary btn-sm" aria-current="page">{{ $page }}</span>@else<a class="btn btn-sm" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>@endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())<a class="btn btn-sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>@endif
    </div>
</nav>
@endif
