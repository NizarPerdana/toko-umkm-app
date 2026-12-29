<?php

// Tujuan file: Model Eloquent untuk tabel vouchers - voucher diskon toko dan platform.

namespace App\Models;

use App\Enums\VoucherScope;
use App\Enums\VoucherType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voucher extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'store_id', 'scope', 'code', 'name', 'type', 'value', 'max_discount', 'min_purchase', 'usage_limit',
        'usage_limit_per_user', 'starts_at', 'ends_at', 'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'min_purchase' => 'decimal:2',
        'usage_limit' => 'integer',
        'usage_limit_per_user' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
        'scope' => VoucherScope::class,
        'type' => VoucherType::class,
    ];

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }

    /** Memiliki banyak VoucherUsage. */
    public function usages(): HasMany
    {
        return $this->hasMany(VoucherUsage::class);
    }

    /** Apakah voucher aktif dan berada dalam masa berlaku. */
    public function isCurrentlyValid(): bool
    {
        return $this->is_active && now()->between($this->starts_at, $this->ends_at);
    }
}
