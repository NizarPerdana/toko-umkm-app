<?php

// Tujuan file: perintah artisan summary:sales - Isi ringkasan penjualan bulanan per toko

namespace App\Console\Commands;

use App\Services\SummaryService;
use Illuminate\Console\Command;

class SummarizeSalesCommand extends Command
{
    protected $signature = 'summary:sales';

    protected $description = 'Isi ringkasan penjualan bulanan per toko';

    /** Jalankan perintah. */
    public function handle(SummaryService $service): int
    {
        $this->info($service->sales().' baris ringkasan bulanan diperbarui.');

        return self::SUCCESS;
    }
}
