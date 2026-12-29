---
description: Uji semua tugas terjadwal tanpa menunggu jamnya.
---
# /run-scheduler

1. Jalankan `php artisan schedule:list` dan pastikan ada empat jadwal.
2. Jalankan berurutan:
   - `php artisan orders:expire-unpaid`
   - `php artisan orders:auto-complete`
   - `php artisan summary:sales`
   - `php artisan summary:products`
3. Laporkan keluaran tiap perintah.

Untuk menjalankan jadwal terus-menerus di komputer lokal: `php artisan schedule:work`.
