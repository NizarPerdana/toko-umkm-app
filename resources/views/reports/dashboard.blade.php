@extends('layouts.app')
@section('title', $title)
{{-- KPI dimuat ulang otomatis setiap 5 menit --}}
@section('head')<meta http-equiv="refresh" content="300">@endsection
@section('content')
<x-title :title="$title" :subtitle="$subtitle.', '.$filter['from']->translatedFormat('d M Y').' - '.$filter['to']->translatedFormat('d M Y')"><a class="btn" href="{{ route($route, ['refresh' => 1] + request()->only('preset', 'from', 'to')) }}">Refresh data</a></x-title>
<x-report-filter :filter="$filter" />
<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4" data-testid="kpi">@foreach ($kpi as $card)<x-kpi :card="$card" />@endforeach</div>
<div class="grid gap-6 xl:grid-cols-[3fr_2fr]">@foreach ($charts as $chart)<x-chart :chart="$chart" />@endforeach</div>
<p class="muted mt-4">Angka ringkasan langsung dari basis data. Grafik disimpan sementara 10 menit; tekan Refresh data untuk memuat ulang.</p>
@endsection
