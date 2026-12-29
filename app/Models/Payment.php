<?php

// Tujuan file: Model Eloquent untuk tabel payments - tagihan dan bukti transfer per checkout.

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_group_id', 'payment_method', 'amount', 'sender_bank', 'sender_account_name',
        'transferred_amount', 'transferred_at', 'proof_path', 'status', 'rejection_reason', 'verified_by',
        'verified_at', 'expired_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transferred_amount' => 'decimal:2',
        'transferred_at' => 'datetime',
        'verified_at' => 'datetime',
        'expired_at' => 'datetime',
        'status' => PaymentStatus::class,
    ];

    /** Milik satu OrderGroup. */
    public function orderGroup(): BelongsTo
    {
        return $this->belongsTo(OrderGroup::class);
    }

    /** Milik satu User. */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by')->withTrashed();
    }

    /** Apakah tagihan sudah melewati batas waktu pembayaran. */
    public function isExpired(): bool
    {
        return $this->status === PaymentStatus::EXPIRED
            || ($this->status === PaymentStatus::UNPAID && $this->expired_at?->isPast());
    }
}
