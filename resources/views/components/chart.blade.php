@props(['chart'])
<section class="card">
    <h2 class="mb-3">{{ $chart['title'] }}</h2>
    @if (collect($chart['series'])->flatMap->data->filter()->isEmpty())
        <p class="muted py-16 text-center">Belum ada data pada periode ini.</p>
    @else
        <div class="{{ $chart['horizontal'] ? 'h-80' : 'h-72' }}"><canvas data-chart="{{ json_encode($chart) }}" role="img" aria-label="Grafik {{ $chart['title'] }}"></canvas></div>
    @endif
</section>
