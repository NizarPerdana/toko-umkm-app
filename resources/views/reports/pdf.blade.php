{{-- Template bersama laporan PDF. DomPDF tidak mendukung flexbox/grid, jadi tata letak memakai tabel. --}}
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>{{ $report['title'] }}</title>
<style>
    @page { margin: 28px 32px 46px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 8.5px; color: #1e293b; }
    table { width: 100%; border-collapse: collapse; }
    .head td { padding-bottom: 8px; border-bottom: 2px solid #0f766e; vertical-align: middle; }
    h1 { font-size: 15px; margin: 14px 0 2px; }
    .summary { margin: 10px 0; } .summary td { border: 1px solid #cbd5e1; padding: 6px 8px; } .summary strong { font-size: 11px; }
    .data th { background: #0f766e; color: #fff; padding: 5px; text-align: left; } .data td { padding: 4px 5px; border-bottom: 1px solid #e2e8f0; }
    .data .n { text-align: right; white-space: nowrap; } .data .total td { font-weight: bold; border-top: 1.5px solid #0f766e; background: #f1f5f9; }
    .foot { position: fixed; bottom: -28px; left: 0; right: 0; color: #64748b; }
</style></head><body>
@php($numeric = ['money', 'number', 'signed', 'percent', 'decimal'])
<div class="foot">Dicetak {{ now()->translatedFormat('d M Y H:i') }} oleh {{ $meta['printed_by'] }}</div>
<table class="head"><tr><td style="width:42px"><img src="{{ public_path('images/logo.png') }}" width="34" height="34" alt=""></td><td><strong style="font-size:13px">{{ $meta['owner'] }}</strong><br>{{ $meta['address'] }}</td><td style="text-align:right">TokoKita</td></tr></table>
<h1>{{ $report['title'] }}</h1><div>{{ $meta['period'] }}</div>
<table class="summary"><tr>@foreach ($report['summary'] as $card)<td>{{ $card['label'] }}<br><strong><x-report-cell :value="$card['value']" :format="$card['format']" /></strong></td>@endforeach</tr></table>
<table class="data"><thead><tr>@foreach ($report['columns'] as $column)<th class="{{ in_array($column[1] ?? '', $numeric, true) ? 'n' : '' }}">{{ $column[0] }}</th>@endforeach</tr></thead><tbody>
@forelse ($report['rows'] as $row)<tr>@foreach ($report['columns'] as $key => $column)<td class="{{ in_array($column[1] ?? '', $numeric, true) ? 'n' : '' }}"><x-report-cell :value="$row[$key]" :format="$column[1] ?? null" /></td>@endforeach</tr>
@empty<tr><td colspan="{{ count($report['columns']) }}">Tidak ada data pada periode ini.</td></tr>@endforelse
@if ($report['totals'])<tr class="total">@foreach ($report['columns'] as $key => $column)<td class="{{ in_array($column[1] ?? '', $numeric, true) ? 'n' : '' }}">@if ($loop->first){{ $report['totals_label'] ?? 'Total' }}@elseif (isset($report['totals'][$key]))<x-report-cell :value="$report['totals'][$key]" :format="$column[1] ?? null" />@endif</td>@endforeach</tr>@endif
</tbody></table>
</body></html>
