# Desain Basis Data TokoKita

**33 tabel** MySQL/MariaDB (InnoDB): 30 tabel entitas dari `class-diagram.puml` dan 3 tabel ringkasan laporan.

| Berkas | Isi |
| --- | --- |
| [`erd.dbml`](erd.dbml) | ERD lengkap, impor ke dbdiagram.io |
| [`erd-preview.png`](erd-preview.png) | Gambar ERD (kolom kunci saja supaya terbaca) |
| [`laporan-query.md`](laporan-query.md) | Analisis query dan indeks 13 laporan |
| [`db-verification.md`](db-verification.md) | Jumlah baris tiap tabel setelah seeding |

![ERD](erd-preview.png)

## Daftar tabel

| Tabel | Keterangan | Merujuk ke |
| --- | --- | --- |
| `users` | akun pengguna (pembeli, penjual, admin) | - |
| `settings` | pengaturan global platform (key-value) | - |
| `categories` | kategori global bertingkat (induk - subkategori) | `categories` (parent_id) |
| `user_addresses` | buku alamat pengiriman pembeli | `users` (user_id) |
| `stores` | toko UMKM milik penjual | `users` (user_id), `users` (verified_by) |
| `store_bank_accounts` | rekening bank tujuan pencairan dana toko | `stores` (store_id) |
| `products` | produk yang dijual toko | `stores` (store_id), `categories` (category_id), `users` (moderated_by) |
| `product_variants` | varian/SKU produk dengan harga dan stok sendiri | `products` (product_id) |
| `product_images` | galeri gambar produk | `products` (product_id) |
| `stock_movements` | buku besar mutasi stok (hanya ditambah, tidak diubah) | `stores` (store_id), `products` (product_id), `product_variants` (variant_id), `users` (created_by) |
| `vouchers` | voucher diskon toko dan platform | `stores` (store_id) |
| `wishlists` | tabel pivot produk favorit (N:M users - products) | `users` (user_id), `products` (product_id) |
| `carts` | keranjang belanja (satu per pengguna) | `users` (user_id) |
| `cart_items` | isi keranjang lintas toko | `carts` (cart_id), `stores` (store_id), `products` (product_id), `product_variants` (variant_id) |
| `order_groups` | satu kali checkout; dipecah menjadi beberapa pesanan per toko | `users` (user_id), `vouchers` (platform_voucher_id) |
| `orders` | pesanan per toko beserta snapshot transaksi | `order_groups` (order_group_id), `stores` (store_id), `users` (user_id), `vouchers` (store_voucher_id) |
| `order_items` | rincian produk pesanan (harga dan nama dibekukan) | `orders` (order_id), `products` (product_id), `product_variants` (variant_id) |
| `order_status_histories` | riwayat perubahan status pesanan | `orders` (order_id), `users` (changed_by) |
| `order_complaints` | komplain/retur dan keputusan sengketa | `orders` (order_id), `users` (user_id), `users` (resolved_by) |
| `payments` | tagihan dan bukti transfer per checkout | `order_groups` (order_group_id), `users` (verified_by) |
| `refunds` | pengembalian dana ke pembeli | `orders` (order_id), `payments` (payment_id), `users` (processed_by) |
| `store_wallets` | saldo toko: tertahan, tersedia, dan ditahan untuk pencairan | `stores` (store_id) |
| `wallet_transactions` | buku besar saldo tersedia toko (hanya ditambah, tidak diubah) | `store_wallets` (wallet_id), `stores` (store_id) |
| `withdrawals` | pengajuan pencairan dana toko | `stores` (store_id), `store_bank_accounts` (bank_account_id), `users` (processed_by) |
| `voucher_usages` | pemakaian voucher | `vouchers` (voucher_id), `users` (user_id), `order_groups` (order_group_id), `orders` (order_id) |
| `product_reviews` | ulasan terverifikasi (satu per item pesanan) | `order_items` (order_item_id), `products` (product_id), `stores` (store_id), `users` (user_id) |
| `banners` | banner promosi beranda | - |
| `shipping_rates` | tarif ongkir lokal per rute dan layanan | - |
| `notifications` | notifikasi dalam aplikasi (format bawaan Laravel) | - |
| `audit_logs` | jejak aksi sensitif admin dan keuangan | `users` (user_id) |
| `monthly_sales_summaries` | ringkasan penjualan bulanan per toko, diisi Scheduler | `stores` (store_id) |
| `product_sales_stats` | statistik penjualan produk, diisi Scheduler | `products` (product_id) |
| `store_performance_stats` | statistik performa toko, diisi Scheduler | `stores` (store_id) |

## Relasi utama

- **1:1**: `users`-`stores`, `users`-`carts`, `stores`-`store_wallets`, `order_groups`-`payments`, `orders`-`refunds`, `orders`-`order_complaints`, `order_items`-`product_reviews`. Dijamin oleh indeks unik pada foreign key.
- **1:N**: `stores`-`products`, `products`-`product_variants`, `order_groups`-`orders`, `orders`-`order_items`, dan seterusnya.
- **N:M**: `wishlists` adalah tabel pivot `users` dan `products` dengan indeks unik (`user_id`, `product_id`).
- **Hierarki**: `categories.parent_id` merujuk ke `categories.id`.

## Pemeriksaan normalisasi

| Bentuk | Hasil | Penjelasan |
| --- | --- | --- |
| 1NF | Terpenuhi | Tidak ada kolom berisi daftar. Gambar dan varian produk dipisah ke tabel sendiri. Kolom JSON hanya di `audit_logs` dan `notifications`, sebagai catatan utuh yang tidak diolah per elemen. |
| 2NF | Terpenuhi | Semua tabel memakai kunci tunggal `id`, sehingga tidak ada ketergantungan sebagian. |
| 3NF | Terpenuhi, dengan denormalisasi yang disengaja | Lihat di bawah. |

Denormalisasi yang disengaja:

1. **Snapshot transaksi** (`orders.*_snapshot`, `order_items.*_snapshot`, `withdrawals.*_snapshot`). Invoice lama harus tetap sama walaupun produk, alamat, atau rekening berubah.
2. **Agregat** (`products.stock` untuk produk bervarian, `avg_rating`, `sold_count`). Dihitung ulang oleh service di setiap perubahan supaya katalog cepat disaring dan diurutkan.
3. **`store_id` pada `cart_items`, `product_reviews`, `stock_movements`, `wallet_transactions`**. Menghindari JOIN pada query yang selalu dibatasi per toko.

## Aturan hapus

Data induk yang punya riwayat transaksi memakai *soft delete* (`users`, `stores`, `products`, `vouchers`, dan lainnya) dan `RESTRICT` pada foreign key pesanan, sehingga riwayat tidak bisa hilang.
