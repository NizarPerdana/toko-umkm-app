@props(['card'])
<div class="card">
    <p class="muted">{{ $card['label'] }}</p>
    <p class="mt-1 text-xl font-bold tabular-nums text-slate-900">{{ match ($card['format']) { 'money' => rupiah($card['value']), 'number' => number_format($card['value'], 0, ',', '.'), default => $card['value'] } }}</p>
</div>
