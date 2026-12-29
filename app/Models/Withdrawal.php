<?php

// Tujuan file: Model Eloquent untuk tabel withdrawals - pengajuan pencairan dana toko.

namespace App\Models;

use App\Enums\WithdrawalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Withdrawal extends Model
{
    protected $fillable = [
        'store_id', 'bank_account_id', 'withdrawal_code', 'bank_name_snapshot', 'account_number_snapshot',
        'account_holder_snapshot', 'amount', 'note', 'status', 'transfer_reference', 'proof_path',
        'rejection_reason', 'processed_by', 'processed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime',
        'status' => WithdrawalStatus::class,
    ];

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }

    /** Milik satu StoreBankAccount. */
    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(StoreBankAccount::class)->withTrashed();
    }

    /** Milik satu User. */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by')->withTrashed();
    }
}
