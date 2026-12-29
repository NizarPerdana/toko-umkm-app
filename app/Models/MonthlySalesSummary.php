<?php

// Tujuan file: Model Eloquent untuk tabel monthly_sales_summaries - ringkasan penjualan bulanan per toko, diisi Scheduler.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonthlySalesSummary extends Model
{
    protected $fillable = [
        'store_id', 'year', 'month', 'total_orders', 'total_revenue', 'total_commission', 'avg_order_value',
    ];

    protected $casts = [
        'year' => 'integer',
        'month' => 'integer',
        'total_orders' => 'integer',
        'total_revenue' => 'decimal:2',
        'total_commission' => 'decimal:2',
        'avg_order_value' => 'decimal:2',
    ];

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }
}
