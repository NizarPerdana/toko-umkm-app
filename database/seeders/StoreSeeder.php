<?php

// Tujuan file: toko UMKM demo: lima aktif dan satu menunggu verifikasi.

namespace Database\Seeders;

use App\Enums\StoreStatus;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StoreSeeder extends Seeder
{
    /** Buat toko, rekening, dan dompet. */
    public function run(): void
    {
        $stores = [
            ['Sasirangan Banua', 'Fashion', 'Banjarmasin', 'Kain dan busana sasirangan buatan perajin Banjarmasin.', 13],
            ['Dapur Acil Noor', 'Kuliner', 'Martapura', 'Camilan khas Banjar yang dibuat segar setiap minggu.', 12],
            ['Anyaman Purun', 'Kerajinan', 'Banjarbaru', 'Tas, tikar, dan aksesori dari purun serta rotan.', 12],
            ['Kopi Tepian', 'Kuliner', 'Yogyakarta', 'Kopi dan teh nusantara langsung dari petani.', 9],
            ['Rumah Hijau', 'Rumah Tangga', 'Surabaya', 'Tanaman hias, dekorasi, dan perawatan alami.', 6],
        ];
        $admin = User::firstWhere('email', 'admin@tokokita.test');

        foreach ($stores as $i => [$name, $category, $city, $description, $months]) {
            $approved = now()->subMonths($months);
            $store = $this->store($i + 1, compact('name', 'city', 'description') + ['business_category' => $category, 'status' => StoreStatus::ACTIVE, 'verified_by' => $admin->id, 'verified_at' => $approved]);
            $store->forceFill(['created_at' => $approved->copy()->subDays(2)])->saveQuietly();
            $store->bankAccounts()->create(['bank_name' => 'Bank Contoh', 'account_number' => '00000000'.($i + 1), 'account_holder_name' => $store->owner->name, 'is_primary' => true]);
            $store->wallet()->create([]);
        }

        $this->store(6, ['name' => 'Kaos Kayuh Baimbai', 'city' => 'Banjarmasin', 'description' => 'Kaos dengan tulisan khas Banjar.', 'business_category' => 'Fashion', 'status' => StoreStatus::PENDING]);
    }

    /** Satu toko milik penjual ke-n. */
    private function store(int $n, array $data): Store
    {
        return Store::create($data + [
            'user_id' => User::firstWhere('email', "penjual{$n}@tokokita.test")->id, 'slug' => Str::slug($data['name']), 'phone' => "08120001{$n}00",
            'province' => SettingSeeder::CITIES[$data['city']], 'address' => "Jl. Usaha Contoh No. {$n}", 'open_time' => '08:00', 'close_time' => '17:00',
        ]);
    }
}
