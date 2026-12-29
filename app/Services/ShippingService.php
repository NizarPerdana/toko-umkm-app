<?php

// Tujuan file: menghitung ongkos kirim dari tabel tarif lokal (UC-13).

namespace App\Services;

use App\Models\Setting;
use App\Models\ShippingRate;
use Illuminate\Support\Collection;

class ShippingService
{
    /** Hitung ongkir satu layanan. Berat dibulatkan ke atas per kilogram. */
    public function calculate(string $origin, string $dest, int $weightGram, ?string $service = null): array
    {
        $options = $this->options($origin, $dest, $weightGram);

        return $options->firstWhere('service', $service) ?? $options->first();
    }

    /** Semua layanan yang tersedia; memakai tarif cadangan bila rute belum terdaftar. */
    public function options(string $origin, string $dest, int $weightGram): Collection
    {
        $kg = max(1, (int) ceil($weightGram / 1000));
        $rates = ShippingRate::matchRoute($origin, $dest)->orderBy('rate_per_kg')->get()
            ->map(fn ($rate) => ['service' => $rate->service_name, 'etd' => $rate->etd_days, 'cost' => $rate->rate_per_kg * $kg]);

        return $rates->isNotEmpty() ? $rates : collect([[
            'service' => 'Reguler',
            'etd' => '3-7',
            'cost' => (float) Setting::get('fallback_shipping_rate', config('tokokita.fallback_shipping_rate')) * $kg,
        ]]);
    }
}
