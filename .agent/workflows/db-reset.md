---
description: Hapus dan buat ulang seluruh tabel, isi data demo, lalu laporkan jumlah baris.
---
# /db-reset

Semua data di basis data aktif akan hilang. Pastikan `APP_ENV=local` sebelum melanjutkan.

1. Jalankan `php artisan migrate:fresh --seed`
2. Jalankan `php artisan db:counts`
3. Pastikan ada 34 tabel dan minimal 3 toko, 10 pembeli, 50 produk, serta 100 pesanan.
4. Laporkan tabel jumlah baris. Bila gagal, tampilkan pesan galat dan migration yang bermasalah.
