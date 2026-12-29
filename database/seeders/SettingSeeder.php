<?php

// Tujuan file: pengaturan platform, tarif ongkir lokal, dan banner beranda.

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Setting;
use App\Models\ShippingRate;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public const CITIES = ['Banjarmasin' => 'Kalimantan Selatan', 'Banjarbaru' => 'Kalimantan Selatan', 'Martapura' => 'Kalimantan Selatan', 'Palangka Raya' => 'Kalimantan Tengah', 'Surabaya' => 'Jawa Timur', 'Yogyakarta' => 'DI Yogyakarta'];

    /** Buat pengaturan dasar. */
    public function run(): void
    {
        $settings = [
            'commission_rate' => 5, 'payment_expiry_hours' => 24, 'auto_complete_days' => 7, 'min_withdrawal' => 50000, 'fallback_shipping_rate' => 10000,
            'bank_name' => 'Bank Contoh', 'bank_account_number' => '000-000-0000', 'bank_account_holder' => 'TokoKita Demo', 'support_contact' => 'bantuan@tokokita.test',
        ];
        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        $zone = fn (string $province) => str_starts_with($province, 'Kalimantan') ? 'kalimantan' : 'jawa';
        foreach (self::CITIES as $origin => $originProvince) {
            foreach (self::CITIES as $dest => $destProvince) {
                [$rate, $etd] = match (true) {
                    $origin === $dest => [8000, '1'],
                    $originProvince === $destProvince => [11000, '1-2'],
                    $zone($originProvince) === $zone($destProvince) => [18000, '2-3'],
                    default => [32000, '3-5'],
                };
                ShippingRate::create(['origin_city' => $origin, 'destination_city' => $dest, 'service_name' => 'Hemat', 'rate_per_kg' => $rate, 'etd_days' => $etd]);
                ShippingRate::create(['origin_city' => $origin, 'destination_city' => $dest, 'service_name' => 'Kilat', 'rate_per_kg' => $rate * 1.6, 'etd_days' => '1']);
            }
        }

        Banner::create(['title' => 'Belanja produk lokal, dukung UMKM sekitar', 'image_path' => 'images/banners/belanja-lokal.svg', 'target_url' => '/katalog', 'sort_order' => 1]);
        Banner::create(['title' => 'Hemat ongkir untuk pengiriman dalam kota', 'image_path' => 'images/banners/gratis-ongkir.svg', 'target_url' => '/katalog?category=makanan-minuman', 'sort_order' => 2]);
    }
}
