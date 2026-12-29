---
name: laravel-setup
description: Menyiapkan proyek Laravel 10 TokoKita di komputer baru, dari instalasi paket sampai server menyala.
---
# Skill: Setup Laravel TokoKita

## Kapan digunakan
Saat memasang proyek di komputer baru atau memperbaiki instalasi yang rusak.

## Prasyarat
- PHP 8.1+ dengan ekstensi `gd`, `zip`, `pdo_mysql`, `mbstring`, `fileinfo`, `intl`. Di XAMPP, hapus tanda `;` di depan `extension=gd`, `extension=zip`, dan `extension=intl` pada `php.ini`.
- Composer 2, Node.js 18+, MySQL 8 atau MariaDB 10.4+.

## Paket wajib
| Paket | Fungsi |
| --- | --- |
| `laravel/framework:^10` | Kerangka utama |
| `laravel/breeze:^1.29` (dev) | Dasar autentikasi Blade + Tailwind |
| `barryvdh/laravel-dompdf:^2.2` | PDF |
| `maatwebsite/excel:^3.1` | Excel |
| `chart.js`, `alpinejs`, `tailwindcss` | Antarmuka |

## Langkah
1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu `php artisan key:generate`
3. Isi `DB_DATABASE=tokokita`, `DB_USERNAME`, `DB_PASSWORD`; buat basis datanya dengan `utf8mb4_unicode_ci`
4. `php artisan migrate --seed` dan `php artisan storage:link`
5. `npm install` lalu `npm run build`
6. `php artisan serve`, buka http://localhost:8000

## Larangan
- Jangan menjalankan `breeze:install` lagi; berkas auth dan layout sudah disesuaikan.
- Jangan menulis kredensial di kode atau di `.env.example`.
