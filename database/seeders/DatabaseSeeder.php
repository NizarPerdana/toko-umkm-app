<?php

// Tujuan file: menjalankan seluruh seeder secara berurutan.

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    /** Isi basis data dengan data demo. */
    public function run(): void
    {
        $this->call([SettingSeeder::class, CategorySeeder::class, UserSeeder::class, StoreSeeder::class, ProductSeeder::class, VoucherSeeder::class, OrderSeeder::class]);

        // Isi tabel ringkasan agar grafik 12 bulan langsung tampil tanpa menunggu Scheduler.
        Artisan::call('summary:sales');
        Artisan::call('summary:products');
    }
}
