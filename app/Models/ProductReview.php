<?php

// Tujuan file: Model Eloquent untuk tabel product_reviews - ulasan terverifikasi (satu per item pesanan).

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductReview extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_item_id', 'product_id', 'store_id', 'user_id', 'rating', 'comment', 'photo_path',
        'seller_reply', 'seller_replied_at', 'is_visible', 'moderation_note',
    ];

    protected $casts = [
        'rating' => 'integer',
        'seller_replied_at' => 'datetime',
        'is_visible' => 'boolean',
    ];

    /** Milik satu OrderItem. */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    /** Milik satu Product. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }

    /** Milik satu User. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /** Hanya ulasan yang tidak disembunyikan admin. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }
}
