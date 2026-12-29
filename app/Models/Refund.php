<?php

// Tujuan file: Model Eloquent untuk tabel refunds - pengembalian dana ke pembeli.

namespace App\Models;

use App\Enums\RefundStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    protected $fillable = [
        'order_id', 'payment_id', 'amount', 'reason', 'transfer_reference', 'proof_path', 'status',
        'processed_by', 'processed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime',
        'status' => RefundStatus::class,
    ];

    /** Milik satu Order. */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** Milik satu Payment. */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    /** Milik satu User. */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by')->withTrashed();
    }
}
