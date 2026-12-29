<?php

// Tujuan file: Model Eloquent untuk tabel product_sales_stats - statistik penjualan produk, diisi Scheduler.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSalesStat extends Model
{
    protected $fillable = [
        'product_id', 'period', 'total_sold', 'total_revenue', 'avg_rating', 'review_count',
    ];

    protected $casts = [
        'total_sold' => 'integer',
        'total_revenue' => 'decimal:2',
        'avg_rating' => 'decimal:2',
        'review_count' => 'integer',
    ];

    /** Milik satu Product. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }
}
