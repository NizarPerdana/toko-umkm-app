<?php

// Tujuan file: menjalankan seluruh seeder secara berurutan.

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class DatabaseSeeder extends Seeder
{
    /** Isi basis data dengan data demo. */
    public function run(): void
    {
        $this->call([SettingSeeder::class, CategorySeeder::class, UserSeeder::class, StoreSeeder::class, ProductSeeder::class, VoucherSeeder::class, OrderSeeder::class]);

        // Dashboard yang tersimpan di cache berasal dari data lama, jadi harus dibuang.
        Cache::flush();

        // Isi tabel ringkasan agar grafik 12 bulan langsung tampil tanpa menunggu Scheduler.
        Artisan::call('summary:sales');
        Artisan::call('summary:products');
    }
}
