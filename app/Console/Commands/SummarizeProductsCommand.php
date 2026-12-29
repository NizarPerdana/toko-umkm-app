<?php

// Tujuan file: perintah artisan summary:products - Isi statistik penjualan produk dan performa toko

namespace App\Console\Commands;

use App\Services\SummaryService;
use Illuminate\Console\Command;

class SummarizeProductsCommand extends Command
{
    protected $signature = 'summary:products';

    protected $description = 'Isi statistik penjualan produk dan performa toko';

    /** Jalankan perintah. */
    public function handle(SummaryService $service): int
    {
        $this->info($service->products().' statistik produk dan '.$service->stores().' statistik toko diperbarui.');

        return self::SUCCESS;
    }
}
