<?php

// Tujuan file: perintah artisan orders:auto-complete - Selesaikan otomatis pesanan terkirim yang melewati batas konfirmasi

namespace App\Console\Commands;

use App\Services\OrderWorkflowService;
use Illuminate\Console\Command;

class AutoCompleteOrdersCommand extends Command
{
    protected $signature = 'orders:auto-complete';

    protected $description = 'Selesaikan otomatis pesanan terkirim yang melewati batas konfirmasi';

    /** Jalankan perintah. */
    public function handle(OrderWorkflowService $service): int
    {
        $this->info($service->autoCompleteExpired().' pesanan diselesaikan otomatis.');

        return self::SUCCESS;
    }
}
