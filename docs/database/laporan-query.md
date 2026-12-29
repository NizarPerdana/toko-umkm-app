# Analisis Query dan Indeks 13 Laporan

Semua angka dihitung di `app/Services/ReportService.php`. Dasar perhitungan: tanggal pesanan dibuat, dan omzet hanya dari pesanan berstatus `selesai`.

| Kode | Laporan | Sumber data | Indeks yang dipakai |
| --- | --- | --- | --- |
| LAP-01 | Dashboard toko | `orders`, `store_wallets`, `products` | `orders(store_id, status, created_at)` |
| LAP-02 | Penjualan | `orders`, `order_items` | `orders(store_id, status, created_at)` |
| LAP-03 | Produk terlaris | `order_items` JOIN `orders` | `orders(store_id, status, created_at)`, FK `order_items.order_id` |
| LAP-04 | Kategori | `order_items` JOIN `orders`, `products`, `categories` | sama dengan LAP-03 |
| LAP-05 | Inventaris | `products`, `product_variants` | `products(store_id, status)`, `product_variants(product_id, is_active)` |
| LAP-06 | Mutasi stok | `stock_movements` | `stock_movements(store_id, type, created_at)` |
| LAP-07 | Pelanggan | `orders` GROUP BY `user_id` | `orders(store_id, status, created_at)` |
| LAP-08 | Arus kas | `wallet_transactions`, `withdrawals` | `wallet_transactions(store_id, created_at)` |
| LAP-09 | Pembatalan | `orders`, `order_complaints`, `refunds` | `orders(store_id, status, created_at)` |
| LAP-10 | Dashboard platform | `orders`, `monthly_sales_summaries` | `orders(status, created_at)` |
| LAP-11 | Pertumbuhan toko | `stores`, `orders` GROUP BY `store_id` | `orders(status, created_at)` |
| LAP-12 | Transaksi dan komisi | `payments`, `order_groups`, `orders` | `payments(created_at)` |
| LAP-13 | Rekonsiliasi | `withdrawals`, `refunds` | belum perlu, jumlah baris kecil |
| - | Invoice dan label PDF | `orders` per id | PRIMARY |

## Contoh query

```sql
-- LAP-02: tren omzet harian satu toko
SELECT DATE(created_at) d, SUM(products_subtotal) gross,
       SUM(products_subtotal - store_discount - commission_amount) net
FROM orders
WHERE store_id = ? AND status = 'selesai' AND created_at BETWEEN ? AND ?
GROUP BY d;

-- LAP-03: produk terlaris
SELECT i.product_id, SUM(i.quantity) qty, SUM(i.subtotal) revenue
FROM order_items i JOIN orders o ON o.id = i.order_id
WHERE o.store_id = ? AND o.status = 'selesai' AND o.created_at BETWEEN ? AND ?
GROUP BY i.product_id;
```

## Tabel ringkasan

Diisi Scheduler setiap malam, bukan saat transaksi.

| Tabel | Perintah | Jadwal | Dipakai untuk |
| --- | --- | --- | --- |
| `monthly_sales_summaries` | `summary:sales` | 01:00 | Grafik GMV 12 bulan di LAP-10 |
| `product_sales_stats` | `summary:products` | 01:30 | Statistik produk siap pakai |
| `store_performance_stats` | `summary:products` | 01:30 | Statistik toko siap pakai |

Dua tabel terakhir sudah terisi otomatis tetapi belum dibaca halaman mana pun. LAP-03 dan LAP-11 menghitung langsung supaya filter tanggal bebas tetap akurat; tabel ini disiapkan bila data membesar.

## Tiga query yang paling berpotensi lambat (Latihan 2)

1. **Peringkat toko, LAP-11.** Memindai pesanan semua toko, sehingga indeks yang diawali `store_id` tidak membantu. `EXPLAIN` awal menunjukkan MariaDB menggabungkan dua indeks yang kurang cocok dan memperkirakan 54 baris. Setelah ditambah `orders(status, created_at)`, query memakai satu indeks itu dengan perkiraan 26 baris.
2. **Produk terlaris, LAP-03.** JOIN dan GROUP BY pada tabel terbesar (`order_items`). Indeks `orders(store_id, status, created_at)` menyaring pesanan lebih dulu, lalu JOIN lewat foreign key.
3. **Pelanggan berulang, LAP-07.** Membaca seluruh riwayat toko, bukan hanya periode terpilih. Memakai indeks yang sama; bila riwayat mencapai ratusan ribu pesanan per toko, sebaiknya dibuatkan tabel ringkasan pelanggan.
