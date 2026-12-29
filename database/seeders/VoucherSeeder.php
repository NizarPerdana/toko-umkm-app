<?php

// Tujuan file: voucher platform dan voucher toko.

namespace Database\Seeders;

use App\Models\Store;
use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    /** Buat voucher demo yang berlaku satu tahun ke belakang sampai tiga bulan ke depan. */
    public function run(): void
    {
        $period = ['starts_at' => now()->subYear(), 'ends_at' => now()->addMonths(3)];
        Voucher::create($period + ['scope' => 'platform', 'code' => 'TOKOKITA10', 'name' => 'Diskon platform 10%', 'type' => 'percentage', 'value' => 10, 'max_discount' => 25000, 'min_purchase' => 100000, 'usage_limit' => 200, 'usage_limit_per_user' => 5]);

        foreach (Store::active()->get() as $store) {
            Voucher::create($period + ['store_id' => $store->id, 'scope' => 'store', 'code' => 'HEMAT'.$store->id, 'name' => "Potongan {$store->name}", 'type' => 'fixed', 'value' => 10000, 'min_purchase' => 80000, 'usage_limit' => 100, 'usage_limit_per_user' => 5]);
        }
        Voucher::create(['scope' => 'platform', 'code' => 'LEWAT', 'name' => 'Voucher kedaluwarsa', 'type' => 'fixed', 'value' => 5000, 'starts_at' => now()->subMonths(6), 'ends_at' => now()->subMonth()]);
    }
}
