# TokoKita

![Laravel 10](https://img.shields.io/badge/Laravel-10-0f766e) ![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-0f766e) ![Lisensi MIT](https://img.shields.io/badge/Lisensi-MIT-f59e0b)

Platform e-commerce multi-toko untuk UMKM. Penjual membuka toko dan mengelola produk, stok, pesanan, serta keuangan. Pembeli dapat belanja dari beberapa toko dalam satu pembayaran. Admin memverifikasi toko, pembayaran, dan pencairan dana.

Proyek praktikum **Pemrograman Web Berbasis AI**, Program Studi Teknik Informatika.

| Beranda | Dashboard penjual |
| --- | --- |
| ![Beranda](docs/screenshots/beranda.png) | ![Dashboard penjual](docs/screenshots/dashboard-penjual.png) |

| Dashboard admin | Laporan penjualan |
| --- | --- |
| ![Dashboard admin](docs/screenshots/dashboard-admin.png) | ![Laporan penjualan](docs/screenshots/laporan-penjualan.png) |

| Laporan PDF | Laporan Excel |
| --- | --- |
| ![PDF](docs/screenshots/laporan-pdf.png) | ![Excel](docs/screenshots/laporan-excel.png) |

![Hasil test Playwright](docs/screenshots/hasil-playwright.png)

## Fitur

- **Pembeli**: katalog dengan pencarian dan filter, varian produk, favorit, keranjang multi-toko, voucher, unggah bukti transfer, lacak pesanan, komplain, ulasan.
- **Penjual**: produk dan varian, buku besar stok, proses pesanan, label pengiriman, voucher toko, saldo dan pencairan dana, 8 laporan.
- **Admin**: verifikasi toko dan pembayaran, refund, sengketa, moderasi, kategori, banner, pengaturan, audit log, 3 laporan.
- **Laporan**: 13 jenis, terdiri dari 2 dashboard dan 11 laporan yang dapat diunduh sebagai PDF dan Excel, dengan 10 di antaranya bergrafik.
- **Otomatis**: tagihan kedaluwarsa dibatalkan, pesanan terkirim diselesaikan, dan ringkasan laporan diperbarui lewat Laravel Scheduler.

## Teknologi

Laravel 10, PHP 8.1+, MySQL/MariaDB, Blade, Tailwind CSS 3, Alpine.js, Chart.js, DomPDF, Laravel Excel, PHPUnit, Playwright.

## Instalasi

Prasyarat: PHP 8.1+, Composer 2, Node.js 18+, dan MySQL (XAMPP atau Laragon).

> **Pengguna XAMPP:** buka `C:\xampp\php\php.ini`, hapus tanda `;` di depan `extension=gd`, `extension=zip`, dan `extension=intl`, lalu simpan. Tanpa `gd` dan `zip`, `composer install` akan gagal.

```bash
git clone https://github.com/NizarPerdana/toko-umkm-app.git
cd toko-umkm-app
composer install
npm install
npm run build
```

Buat basis data `tokokita` lewat phpMyAdmin (collation `utf8mb4_unicode_ci`), lalu:

```bash
copy .env.example .env      # Linux/macOS: cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://localhost:8000. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env` bila perlu.

### Akun demo

Semua kata sandi: `password`. Akun ini hanya untuk data demo lokal.

| Peran | Email |
| --- | --- |
| Admin | `admin@tokokita.test` |
| Penjual | `penjual1@tokokita.test` sampai `penjual5@tokokita.test` |
| Calon penjual | `penjual6@tokokita.test` (toko menunggu verifikasi) |
| Pembeli | `pembeli1@tokokita.test` sampai `pembeli12@tokokita.test` |

### Tugas terjadwal

```bash
php artisan schedule:work     # biarkan berjalan di terminal terpisah
```

## Pengujian

```bash
# PHPUnit: buat dulu basis data tokokita_test
php artisan test

# Playwright: buat dulu basis data tokokita_e2e
npx playwright install chromium
npx playwright test
npx playwright show-report docs/testing/playwright-report
```

Kedua pengujian memakai basis data terpisah sehingga data di `tokokita` tidak terhapus. Hasil terakhir: 17 test PHPUnit dan 34 test Playwright lulus.

## Dokumentasi

| Lokasi | Isi |
| --- | --- |
| [`docs/01-deskripsi-sistem.md`](docs/01-deskripsi-sistem.md) | Analisis kebutuhan |
| [`docs/02-scope-aplikasi.md`](docs/02-scope-aplikasi.md) | Ruang lingkup |
| [`docs/03-catatan-implementasi.md`](docs/03-catatan-implementasi.md) | Perbedaan rancangan dan kode |
| [`docs/uml/`](docs/uml/README.md) | Use case, activity, sequence, dan class diagram |
| [`docs/database/`](docs/database/README.md) | ERD, normalisasi, analisis query |
| [`docs/testing/`](docs/testing/laporan-iterasi.md) | Laporan iterasi, hasil test, video, contoh PDF dan Excel |
| [`.agent/`](.agent) | Rules, skills, dan workflows |

## Penulis

**Muhammad Nizar Perdana**, NIM 2310010243  
S1 Teknik Informatika, Universitas Islam Kalimantan Muhammad Arsyad Al Banjari  
Email: nizarperdanam@gmail.com  
GitHub: [@NizarPerdana](https://github.com/NizarPerdana)

Proyek ini dikerjakan dengan bantuan AI: Google Antigravity untuk perancangan (Pertemuan 1) dan Claude untuk implementasi (Pertemuan 2 sampai 4).

## Lisensi

[MIT](LICENSE)
