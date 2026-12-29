<?php

// Tujuan file: Model Eloquent untuk tabel cart_items - isi keranjang lintas toko.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id', 'store_id', 'product_id', 'variant_id', 'quantity', 'is_selected',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'is_selected' => 'boolean',
    ];

    /** Milik satu Cart. */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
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

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }

    /** Harga satuan terkini (varian bila ada). */
    public function getUnitPriceAttribute(): float
    {
        return (float) ($this->variant?->price ?? $this->product->base_price);
    }

    /** Stok yang tersedia saat ini. */
    public function getAvailableStockAttribute(): int
    {
        return (int) ($this->variant?->stock ?? $this->product->stock);
    }

    /** Subtotal baris keranjang. */
    public function getSubtotalAttribute(): float
    {
        return $this->unit_price * $this->quantity;
    }
}
