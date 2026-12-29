<?php

// Tujuan file: perintah artisan orders:expire-unpaid - Batalkan tagihan yang melewati batas waktu pembayaran

namespace App\Console\Commands;

use App\Services\PaymentService;
use Illuminate\Console\Command;

class ExpireUnpaidOrdersCommand extends Command
{
    protected $signature = 'orders:expire-unpaid';

    protected $description = 'Batalkan tagihan yang melewati batas waktu pembayaran';

    /** Jalankan perintah. */
    public function handle(PaymentService $service): int
    {
        $this->info($service->expireUnpaid().' tagihan kedaluwarsa dibatalkan.');

        return self::SUCCESS;
    }
}
