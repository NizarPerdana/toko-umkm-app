<?php

// Tujuan file: Model Eloquent untuk tabel store_performance_stats - statistik performa toko, diisi Scheduler.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StorePerformanceStat extends Model
{
    protected $fillable = [
        'store_id', 'period', 'total_orders', 'total_revenue', 'completion_rate', 'avg_rating',
    ];

    protected $casts = [
        'total_orders' => 'integer',
        'total_revenue' => 'decimal:2',
        'completion_rate' => 'decimal:2',
        'avg_rating' => 'decimal:2',
    ];

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }
}
