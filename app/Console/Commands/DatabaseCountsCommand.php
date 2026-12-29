<?php

// Tujuan file: perintah artisan db:counts - menghitung baris tiap tabel untuk verifikasi /db-reset.

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseCountsCommand extends Command
{
    protected $signature = 'db:counts';

    protected $description = 'Tampilkan jumlah baris setiap tabel';

    /** Jalankan perintah. */
    public function handle(): int
    {
        $tables = collect(DB::select('SHOW TABLES'))->map(fn ($row) => array_values((array) $row)[0])->filter(fn ($table) => Schema::hasTable($table));
        $this->table(['Tabel', 'Jumlah baris'], $tables->map(fn ($table) => [$table, DB::table($table)->count()]));
        $this->info($tables->count().' tabel tersedia.');

        return self::SUCCESS;
    }
}
