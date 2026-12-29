@props(['order'])
<ol class="space-y-3 border-l-2 border-slate-200 pl-4">
    @foreach ($order->statusHistories->sortByDesc('id') as $history)
        <li>
            <p class="text-sm font-semibold text-slate-800">{{ $history->status->label() }}</p>
            <p class="text-sm text-slate-600">{{ $history->note }}</p>
            <time class="text-xs text-slate-500">{{ $history->created_at->translatedFormat('d M Y H:i') }}</time>
        </li>
    @endforeach
</ol>
