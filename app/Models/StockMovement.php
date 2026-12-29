<?php

// Tujuan file: Model Eloquent untuk tabel stock_movements - buku besar mutasi stok (hanya ditambah, tidak diubah).

namespace App\Models;

use App\Enums\StockMovementType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    /** Catatan bersifat permanen, sehingga tidak ada updated_at. */
    public const UPDATED_AT = null;

    protected $fillable = [
        'store_id', 'product_id', 'variant_id', 'type', 'qty_change', 'stock_before', 'stock_after',
        'reference_type', 'reference_id', 'reason', 'created_by', 'created_at',
    ];

    protected $casts = [
        'qty_change' => 'integer',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
        'type' => StockMovementType::class,
        'created_at' => 'datetime',
    ];

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }

    /** Milik satu Product. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    /** Milik satu ProductVariant. */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class)->withTrashed();
    }

    /** Milik satu User. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }
}
