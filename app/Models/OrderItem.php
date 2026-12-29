<?php

// Tujuan file: Model Eloquent untuk tabel order_items - rincian produk pesanan (harga dan nama dibekukan).

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'variant_id', 'product_name_snapshot', 'variant_name_snapshot',
        'sku_snapshot', 'unit_price', 'unit_cost_price', 'weight_gram', 'quantity', 'subtotal',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'unit_cost_price' => 'decimal:2',
        'weight_gram' => 'integer',
        'quantity' => 'integer',
        'subtotal' => 'decimal:2',
    ];

    /** Milik satu Order. */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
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

    /** Memiliki satu ProductReview. */
    public function review(): HasOne
    {
        return $this->hasOne(ProductReview::class);
    }

    /** Nama produk lengkap dengan variannya, diambil dari snapshot. */
    public function getFullNameAttribute(): string
    {
        return $this->product_name_snapshot.($this->variant_name_snapshot ? " ({$this->variant_name_snapshot})" : '');
    }
}
