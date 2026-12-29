<?php

// Tujuan file: Model Eloquent untuk tabel product_variants - varian/SKU produk dengan harga dan stok sendiri.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id', 'name', 'sku', 'price', 'compare_price', 'cost_price', 'weight_gram', 'stock',
        'low_stock_threshold', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'weight_gram' => 'integer',
        'stock' => 'integer',
        'low_stock_threshold' => 'integer',
        'is_active' => 'boolean',
    ];

    /** Milik satu Product. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    /** Memiliki banyak StockMovement. */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'variant_id');
    }

    /** Memiliki banyak OrderItem. */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'variant_id');
    }

    /** Apakah stok varian sudah menyentuh batas minimum. */
    public function isLowStock(): bool
    {
        return $this->stock <= $this->low_stock_threshold;
    }
}
