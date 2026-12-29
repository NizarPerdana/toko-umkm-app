<?php

// Tujuan file: Model Eloquent untuk tabel store_bank_accounts - rekening bank tujuan pencairan dana toko.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StoreBankAccount extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'store_id', 'bank_name', 'account_number', 'account_holder_name', 'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }

    /** Memiliki banyak Withdrawal. */
    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class, 'bank_account_id');
    }
}
