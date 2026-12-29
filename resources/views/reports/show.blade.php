@extends('layouts.app')
@section('title', $report['title'])
@section('content')
@php
    $labels = fn (string $enum, array $only = []) => collect($enum::cases())->filter(fn ($s) => ! $only || in_array($s->value, $only, true))->mapWithKeys(fn ($s) => [$s->value => $s->label()])->all();
    $fields = ['sales' => ['group_by', 'status'], 'products' => ['category', 'sort_by'], 'inventory' => ['category', 'stock_status'], 'stock-movements' => ['type', 'sku'], 'customers' => ['segment'], 'cashflow' => ['type'], 'cancellations' => ['status'], 'stores' => ['city', 'rank_by'], 'commissions' => ['store_id', 'status'], 'reconciliation' => ['type', 'status']][$report['slug']] ?? [];
    $options += match ($report['slug']) {
        'sales' => ['status' => ['selesai' => 'Selesai', 'semua' => 'Semua status'] + $labels(App\Enums\OrderStatus::class)],
        'cancellations' => ['status' => $labels(App\Enums\OrderStatus::class, ['dibatalkan', 'dikembalikan', 'komplain'])],
        'commissions' => ['status' => $labels(App\Enums\PaymentStatus::class)],
        'stock-movements' => ['type' => $labels(App\Enums\StockMovementType::class)],
        'cashflow' => ['type' => $labels(App\Enums\WalletTransactionType::class)],
        'reconciliation' => ['type' => ['withdrawal' => 'Pencairan', 'refund' => 'Refund'], 'status' => ['menunggu' => 'Menunggu', 'ditransfer' => 'Ditransfer', 'ditolak' => 'Ditolak']],
        default => [],
    };
    $export = ['slug' => $report['slug']] + request()->except('page') + ['preset' => $filter['preset']];
    $numeric = ['money', 'number', 'signed', 'percent', 'decimal'];
@endphp
<x-title :title="$report['title']" :subtitle="isset($report['snapshot']) ? 'Posisi stok saat ini' : $filter['from']->translatedFormat('d M Y').' - '.$filter['to']->translatedFormat('d M Y')">
    <a class="btn" href="{{ route($area.'.reports.pdf', $export) }}">Unduh PDF</a>
    <a class="btn" href="{{ route($area.'.reports.excel', $export) }}">Unduh Excel</a>
</x-title>
<x-report-filter :filter="$filter" :fields="$fields" :options="$options" :snapshot="isset($report['snapshot'])" />
<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4" data-testid="kpi">@foreach ($report['summary'] as $card)<x-kpi :card="$card" />@endforeach</div>
@if ($report['charts'])<div class="mb-6 grid gap-6 {{ count($report['charts']) > 1 ? 'xl:grid-cols-2' : '' }}">@foreach ($report['charts'] as $chart)<x-chart :chart="$chart" />@endforeach</div>@endif
<div class="table-wrap">
    <table class="table" data-testid="report-table">
        <thead><tr>@foreach ($report['columns'] as $column)<th class="{{ in_array($column[1] ?? '', $numeric, true) ? 'num' : '' }}">{{ $column[0] }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>@foreach ($report['columns'] as $key => $column)<td class="{{ in_array($column[1] ?? '', $numeric, true) ? 'num' : '' }}"><x-report-cell :value="$row[$key]" :format="$column[1] ?? null" /></td>@endforeach</tr>
            @empty
                <tr><td colspan="{{ count($report['columns']) }}" class="py-10 text-center text-slate-500">Belum ada data pada periode ini.</td></tr>
            @endforelse
        </tbody>
        @if ($report['totals'])
            <tfoot><tr class="bg-slate-50 font-bold text-slate-900">@foreach ($report['columns'] as $key => $column)<td class="{{ in_array($column[1] ?? '', $numeric, true) ? 'num' : '' }}">@if ($loop->first){{ $report['totals_label'] ?? 'Total' }}@elseif (isset($report['totals'][$key]))<x-report-cell :value="$report['totals'][$key]" :format="$column[1] ?? null" />@endif</td>@endforeach</tr></tfoot>
        @endif
    </table>
</div>
<div class="mt-4">{{ $rows->links() }}</div>
@endsection
