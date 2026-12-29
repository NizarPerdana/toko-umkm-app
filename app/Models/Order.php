<?php

// Tujuan file: Model Eloquent untuk tabel orders - pesanan per toko beserta snapshot transaksi.

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_group_id', 'store_id', 'user_id', 'invoice_no', 'store_name_snapshot', 'recipient_name',
        'recipient_phone', 'shipping_address_snapshot', 'destination_city', 'shipping_service',
        'courier_name', 'tracking_number', 'total_weight_gram', 'shipping_cost', 'store_voucher_id',
        'products_subtotal', 'store_discount', 'commission_rate', 'commission_amount', 'total_amount',
        'seller_net_amount', 'buyer_note', 'status', 'cancelled_by', 'cancel_reason', 'is_auto_completed',
        'packed_at', 'shipped_at', 'auto_complete_at', 'completed_at',
    ];

    protected $casts = [
        'total_weight_gram' => 'integer',
        'shipping_cost' => 'decimal:2',
        'products_subtotal' => 'decimal:2',
        'store_discount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'seller_net_amount' => 'decimal:2',
        'is_auto_completed' => 'boolean',
        'packed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'auto_complete_at' => 'datetime',
        'completed_at' => 'datetime',
        'status' => OrderStatus::class,
    ];

    /** Milik satu OrderGroup. */
    public function orderGroup(): BelongsTo
    {
        return $this->belongsTo(OrderGroup::class);
    }

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }

    /** Milik satu User. */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    /** Milik satu Voucher. */
    public function storeVoucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'store_voucher_id')->withTrashed();
    }

    /** Memiliki banyak OrderItem. */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Memiliki banyak OrderStatusHistory. */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    /** Memiliki satu OrderComplaint. */
    public function complaint(): HasOne
    {
        return $this->hasOne(OrderComplaint::class);
    }

    /** Memiliki satu Refund. */
    public function refund(): HasOne
    {
        return $this->hasOne(Refund::class);
    }

    /** Hanya pesanan selesai; menjadi dasar perhitungan omzet. */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('orders.status', OrderStatus::SELESAI);
    }

    /** Pesanan yang dibuat dalam rentang tanggal. */
    public function scopeByPeriod(Builder $query, $from, $to): Builder
    {
        return $query->whereBetween('orders.created_at', [$from, $to]);
    }

    /** Pembeli hanya boleh membatalkan sebelum pesanan dikemas (BR-12). */
    public function canCancel(): bool
    {
        return in_array($this->status, [OrderStatus::MENUNGGU_PEMBAYARAN, OrderStatus::DIPROSES], true);
    }

    /** Komplain hanya untuk pesanan yang sedang dikirim dan belum pernah dikomplain. */
    public function canComplain(): bool
    {
        return $this->status === OrderStatus::DIKIRIM && ! $this->complaint()->exists();
    }
}
