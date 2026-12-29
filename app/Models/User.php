<?php

// Tujuan file: Model Eloquent untuk tabel users - akun pembeli, penjual, dan admin.

namespace App\Models;

use App\Enums\StoreStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /** Peran dan status sengaja tidak fillable agar tidak bisa diubah lewat input pengguna. */
    protected $fillable = ['name', 'email', 'phone', 'password', 'avatar_path'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'role' => UserRole::class,
        'status' => UserStatus::class,
    ];

    /** Buku alamat pengiriman. */
    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    /** Toko yang dimiliki (maksimal satu). */
    public function store(): HasOne
    {
        return $this->hasOne(Store::class);
    }

    /** Keranjang belanja. */
    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    /** Produk favorit. */
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /** Seluruh checkout. */
    public function orderGroups(): HasMany
    {
        return $this->hasMany(OrderGroup::class);
    }

    /** Seluruh pesanan sebagai pembeli. */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /** Ulasan yang ditulis. */
    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    /** Jejak aksi yang dilakukan. */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /** Apakah pengguna adalah admin platform. */
    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    /** Apakah pengguna adalah penjual dengan toko aktif. */
    public function hasActiveStore(): bool
    {
        return $this->store?->status === StoreStatus::ACTIVE;
    }
}
