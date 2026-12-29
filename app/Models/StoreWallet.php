<?php

// Tujuan file: Model Eloquent untuk tabel store_wallets - saldo toko: tertahan, tersedia, dan ditahan untuk pencairan.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StoreWallet extends Model
{
    protected $fillable = [
        'store_id', 'available_balance', 'pending_balance', 'held_withdrawal',
    ];

    protected $casts = [
        'available_balance' => 'decimal:2',
        'pending_balance' => 'decimal:2',
        'held_withdrawal' => 'decimal:2',
    ];

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }

    /** Memiliki banyak WalletTransaction. */
    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class, 'wallet_id');
    }
}
