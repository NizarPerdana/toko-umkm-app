<?php

// Tujuan file: Model Eloquent untuk tabel shipping_rates - tarif ongkir lokal per rute dan layanan.

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{
    protected $fillable = [
        'origin_city', 'destination_city', 'service_name', 'rate_per_kg', 'etd_days', 'is_active',
    ];

    protected $casts = [
        'rate_per_kg' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /** Tarif aktif untuk rute dan layanan tertentu. */
    public function scopeMatchRoute(Builder $query, string $origin, string $dest, ?string $service = null): Builder
    {
        return $query->where('is_active', true)->where('origin_city', $origin)->where('destination_city', $dest)
            ->when($service, fn ($q) => $q->where('service_name', $service));
    }
}
