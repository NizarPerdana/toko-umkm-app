<?php

// Tujuan file: Model Eloquent untuk tabel order_complaints - komplain/retur dan keputusan sengketa.

namespace App\Models;

use App\Enums\ComplaintStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderComplaint extends Model
{
    protected $fillable = [
        'order_id', 'user_id', 'reason', 'description', 'evidence_path', 'seller_response',
        'seller_evidence_path', 'responded_at', 'status', 'admin_decision', 'resolved_by', 'resolved_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
        'resolved_at' => 'datetime',
        'status' => ComplaintStatus::class,
    ];

    /** Milik satu Order. */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** Milik satu User. */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    /** Milik satu User. */
    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by')->withTrashed();
    }
}
