<?php

// Tujuan file: Model Eloquent untuk tabel carts - keranjang belanja (satu per pengguna).

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
    ];

    /** Milik satu User. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /** Memiliki banyak CartItem. */
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }
}
