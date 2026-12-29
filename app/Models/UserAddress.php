<?php

// Tujuan file: Model Eloquent untuk tabel user_addresses - buku alamat pengiriman pembeli.

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserAddress extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'label', 'recipient_name', 'recipient_phone', 'province', 'city', 'district',
        'postal_code', 'full_address', 'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    /** Milik satu User. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /** Hanya alamat utama. */
    public function scopeDefault(Builder $query): Builder
    {
        return $query->where('is_default', true);
    }

    /** Alamat lengkap satu baris, dipakai sebagai snapshot pesanan. */
    public function getOneLineAttribute(): string
    {
        return "{$this->full_address}, {$this->district}, {$this->city}, {$this->province} {$this->postal_code}";
    }
}
