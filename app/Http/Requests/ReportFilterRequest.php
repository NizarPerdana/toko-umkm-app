<?php

// Tujuan file: validasi filter laporan dan dashboard.

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class ReportFilterRequest extends FormRequest
{
    /** Kepemilikan data diperiksa oleh Policy di controller. */
    public function authorize(): bool
    {
        return true;
    }

    /** Aturan validasi. */
    public function rules(): array
    {
        return [
            'preset' => ['nullable', 'in:today,7d,30d,month,3m,year,12m,custom'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'group_by' => ['nullable', 'in:day,week,month'],
            'status' => ['nullable', 'string', 'max:30'],
            'category' => ['nullable', 'integer'],
            'sort_by' => ['nullable', 'in:qty,revenue'],
            'stock_status' => ['nullable', 'in:aman,menipis,habis'],
            'type' => ['nullable', 'string', 'max:30'],
            'sku' => ['nullable', 'string', 'max:60'],
            'segment' => ['nullable', 'in:baru,berulang'],
            'city' => ['nullable', 'string', 'max:100'],
            'rank_by' => ['nullable', 'in:gmv,orders,rating'],
            'store_id' => ['nullable', 'integer'],
        ];
    }

    /** Ubah preset atau rentang kustom menjadi filter siap pakai untuk ReportService. */
    public function filter(string $default = '30d'): array
    {
        $preset = $this->validated('preset') ?? ($this->validated('from') ? 'custom' : $default);
        $from = match ($preset) {
            'today' => now(),
            '7d' => now()->subDays(6),
            'month' => now()->startOfMonth(),
            '3m' => now()->subMonthsNoOverflow(3),
            'year' => now()->startOfYear(),
            '12m' => now()->subMonths(11)->startOfMonth(),
            'custom' => Carbon::parse($this->validated('from') ?? now()->subDays(29)),
            default => now()->subDays(29),
        };
        $to = $preset === 'custom' ? Carbon::parse($this->validated('to') ?? now()) : now();

        return array_merge(
            array_filter($this->validated()),
            ['preset' => $preset, 'from' => $from->startOfDay(), 'to' => $to->endOfDay()],
        );
    }
}
