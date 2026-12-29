<?php

// Tujuan file: Model Eloquent untuk tabel wallet_transactions - buku besar saldo tersedia toko (hanya ditambah, tidak diubah).

namespace App\Models;

use App\Enums\WalletTransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    /** Catatan bersifat permanen, sehingga tidak ada updated_at. */
    public const UPDATED_AT = null;

    protected $fillable = [
        'wallet_id', 'store_id', 'type', 'debit', 'credit', 'balance_after', 'reference_type',
        'reference_id', 'description', 'created_at',
    ];

    protected $casts = [
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'type' => WalletTransactionType::class,
        'created_at' => 'datetime',
    ];

    /** Milik satu StoreWallet. */
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(StoreWallet::class);
    }

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }
}
