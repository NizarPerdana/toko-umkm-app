<?php

// Tujuan file: Model Eloquent untuk tabel order_groups - satu kali checkout; dipecah menjadi beberapa pesanan per toko.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderGroup extends Model
{
    protected $fillable = [
        'user_id', 'group_code', 'platform_voucher_id', 'products_total', 'shipping_total',
        'store_discount_total', 'platform_discount', 'grand_total',
    ];

    protected $casts = [
        'products_total' => 'decimal:2',
        'shipping_total' => 'decimal:2',
        'store_discount_total' => 'decimal:2',
        'platform_discount' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    /** Milik satu User. */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    /** Memiliki banyak Order. */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /** Memiliki satu Payment. */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /** Milik satu Voucher. */
    public function platformVoucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'platform_voucher_id')->withTrashed();
    }

    /** Gunakan kode grup pada URL pembayaran. */
    public function getRouteKeyName(): string
    {
        return 'group_code';
    }
}
