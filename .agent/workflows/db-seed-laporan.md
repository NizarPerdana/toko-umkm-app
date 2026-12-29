---
description: Isi ulang tabel ringkasan laporan dari data transaksi yang sudah ada.
---
# /db-seed-laporan

1. Jalankan `php artisan summary:sales`
2. Jalankan `php artisan summary:products`
3. Cocokkan hasilnya; kedua angka harus sama:
```sql
SELECT SUM(total_revenue) FROM monthly_sales_summaries;
SELECT SUM(products_subtotal) FROM orders WHERE status = 'selesai';
```
4. Laporkan jumlah baris yang diperbarui.
