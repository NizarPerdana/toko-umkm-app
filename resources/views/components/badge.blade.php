@props(['status'])
{{-- Lencana status dari enum yang punya label() dan color() --}}
@php
    $colors = ['green' => 'bg-emerald-100 text-emerald-800', 'red' => 'bg-red-100 text-red-800', 'amber' => 'bg-amber-100 text-amber-900', 'blue' => 'bg-sky-100 text-sky-800', 'purple' => 'bg-violet-100 text-violet-800', 'gray' => 'bg-slate-200 text-slate-700'];
@endphp
<span {{ $attributes->merge(['class' => 'inline-block whitespace-nowrap rounded px-2 py-0.5 text-xs font-semibold '.$colors[$status->color()]]) }}>{{ $status->label() }}</span>
