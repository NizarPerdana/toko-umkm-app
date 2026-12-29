<?php

// Tujuan file: Model Eloquent untuk tabel stores - toko UMKM milik penjual.

namespace App\Models;

use App\Enums\StoreStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'name', 'slug', 'description', 'business_category', 'phone', 'province', 'city',
        'address', 'logo_path', 'banner_path', 'verification_doc_path', 'open_time', 'close_time', 'is_open',
        'status', 'rejection_reason', 'suspend_reason', 'verified_by', 'verified_at', 'suspended_at',
        'avg_rating', 'reviews_count',
    ];

    protected $casts = [
        'is_open' => 'boolean',
        'verified_at' => 'datetime',
        'suspended_at' => 'datetime',
        'avg_rating' => 'decimal:2',
        'reviews_count' => 'integer',
        'status' => StoreStatus::class,
    ];

    /** Milik satu User. */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    /** Milik satu User. */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by')->withTrashed();
    }

    /** Memiliki banyak StoreBankAccount. */
    public function bankAccounts(): HasMany
    {
        return $this->hasMany(StoreBankAccount::class);
    }

    /** Memiliki satu StoreWallet. */
    public function wallet(): HasOne
    {
        return $this->hasOne(StoreWallet::class);
    }

    /** Memiliki banyak Product. */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /** Memiliki banyak Order. */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /** Memiliki banyak Voucher. */
    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class);
    }

    /** Memiliki banyak Withdrawal. */
    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    /** Memiliki banyak ProductReview. */
    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    /** Hanya toko yang sudah disetujui dan tidak ditangguhkan. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', StoreStatus::ACTIVE);
    }

    /** Hitung ulang rating toko dari ulasan yang tampil. */
    public function recalculateRating(): void
    {
        $visible = $this->reviews()->visible();
        $this->update(['avg_rating' => round((float) $visible->avg('rating'), 2), 'reviews_count' => $visible->count()]);
    }
}
