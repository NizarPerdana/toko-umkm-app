# Laporan Iterasi dan Pengujian

Tanggal: 29 Desember 2026. Lingkungan: PHP 8.3, MariaDB 10.11, Chromium.

## Hasil akhir

| Pengujian | Hasil |
| --- | --- |
| PHPUnit (`php artisan test`) | 19 lulus |
| Playwright (`npx playwright test`) | 34 lulus |

PHPUnit memeriksa semua halaman per peran, isolasi antar toko, stok, escrow, refund, pencairan, scheduler, serta kecocokan laporan dengan SQL mentah. Playwright menguji alur pengguna di browser.

## Temuan yang sudah diperbaiki

| Prioritas | Temuan | Perbaikan |
| --- | --- | --- |
| Penting | Query peringkat toko tidak punya indeks yang cocok | Indeks `orders(status, created_at)` |
| Penting | Vite 5 membawa esbuild dengan celah keamanan | Naik ke Vite 6; `npm audit` bersih |
| Penting | Teks berawalan `=` dapat menjadi rumus saat diekspor ke Excel | Teks selalu ditulis sebagai teks |
| Penting | Latihan Pertemuan 4 belum persis modul: rating hanya 6 produk, performa penjual 30 hari, KPI tidak di-cache | Rating semua produk, periode bawaan 3 bulan, KPI dan grafik di-cache 10 menit |
| Kosmetik | Label grafik status pesanan admin terpotong | Batang dibuat mendatar |
| Kosmetik | Garis tren melengkung melewati nilai sebenarnya | Interpolasi monoton |
| Kosmetik | PDF berukuran sekitar 900 KB | Font subsetting |

## Yang masih tersisa

- Reset kata sandi lewat email belum ada (*stretch goal*).
- Aplikasi belum di-deploy ke cloud.
- Laravel 10 dipakai sesuai modul, tetapi sudah tidak menerima pembaruan keamanan. Untuk pemakaian nyata, naikkan versinya.

Video tiap test ada di `test-results/`. Trace hanya disimpan bila test gagal; untuk merekam semuanya jalankan `npx playwright test --trace on`.
