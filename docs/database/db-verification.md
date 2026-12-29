# Verifikasi Basis Data

Hasil `php artisan migrate:fresh --seed` lalu `php artisan db:counts` (MariaDB 10.11, 29 Desember 2026). Kode pesanan acak dan tanggal mengikuti waktu seeding, jadi sebagian angka dapat sedikit berbeda di komputer lain.

```text
+-------------------------+--------------+
| Tabel                   | Jumlah baris |
+-------------------------+--------------+
| audit_logs              | 300          |
| banners                 | 2            |
| cart_items              | 0            |
| carts                   | 12           |
| categories              | 14           |
| migrations              | 33           |
| monthly_sales_summaries | 50           |
| notifications           | 2410         |
| order_complaints        | 13           |
| order_groups            | 244          |
| order_items             | 435          |
| order_status_histories  | 1555         |
| orders                  | 289          |
| payments                | 244          |
| product_images          | 50           |
| product_reviews         | 188          |
| product_sales_stats     | 100          |
| product_variants        | 25           |
| products                | 50           |
| refunds                 | 29           |
| settings                | 9            |
| shipping_rates          | 72           |
| stock_movements         | 580          |
| store_bank_accounts     | 5            |
| store_performance_stats | 12           |
| store_wallets           | 5            |
| stores                  | 6            |
| user_addresses          | 18           |
| users                   | 19           |
| voucher_usages          | 77           |
| vouchers                | 7            |
| wallet_transactions     | 541          |
| wishlists               | 0            |
| withdrawals             | 47           |
+-------------------------+--------------+
34 tabel tersedia.
```

Tabel ke-34 adalah `migrations` milik Laravel.
