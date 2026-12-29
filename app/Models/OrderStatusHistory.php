<?php

// Tujuan file: Model Eloquent untuk tabel order_status_histories - riwayat perubahan status pesanan.

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderStatusHistory extends Model
{
    /** Catatan bersifat permanen, sehingga tidak ada updated_at. */
    public const UPDATED_AT = null;

    protected $fillable = [
        'order_id', 'status', 'note', 'changed_by', 'created_at',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'created_at' => 'datetime',
    ];

    /** Milik satu Order. */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** Milik satu User. */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by')->withTrashed();
    }
}
