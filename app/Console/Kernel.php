<?php

// Tujuan file: jadwal tugas otomatis TokoKita.

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /** Daftar jadwal. Di komputer lokal jalankan dengan: php artisan schedule:work */
    protected function schedule(Schedule $schedule): void
    {
        $log = storage_path('logs/scheduler.log');

        $schedule->command('orders:expire-unpaid')->everyFiveMinutes()->withoutOverlapping()->appendOutputTo($log);
        $schedule->command('orders:auto-complete')->hourly()->withoutOverlapping()->appendOutputTo($log);
        $schedule->command('summary:sales')->dailyAt('01:00')->withoutOverlapping()->appendOutputTo($log);
        $schedule->command('summary:products')->dailyAt('01:30')->withoutOverlapping()->appendOutputTo($log);
    }

    /** Daftarkan perintah artisan. */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
