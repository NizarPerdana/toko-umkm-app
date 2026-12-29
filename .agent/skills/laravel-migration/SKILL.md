---
name: laravel-migration
description: Konvensi membuat atau mengubah migration TokoKita agar konsisten dengan ERD.
---
# Skill: Laravel Migration TokoKita

## Urutan tabel
1. `users`, `settings`, `categories`
2. `user_addresses`, `stores`, `store_bank_accounts`
3. `products`, `product_variants`, `product_images`, `stock_movements`, `vouchers`
4. `wishlists`, `carts`, `cart_items`
5. `order_groups`, `orders`, `order_items`, `order_status_histories`, `order_complaints`
6. `payments`, `refunds`, `store_wallets`, `wallet_transactions`, `withdrawals`, `voucher_usages`, `product_reviews`
7. Pendukung dan ringkasan: `banners`, `shipping_rates`, `notifications`, `audit_logs`, `monthly_sales_summaries`, `product_sales_stats`, `store_performance_stats`

## Tipe data
| Data | Blueprint |
| --- | --- |
| Harga satuan | `decimal('price', 12, 2)` |
| Total transaksi | `decimal('total', 14, 2)`; jangan `float` |
| Stok, jumlah | `unsignedInteger` |
| Status | `enum`, nilainya sama persis dengan enum di `app/Enums` |
| Berkas | `string('..._path')->nullable()` |
| Waktu peristiwa | `timestamp()->nullable()` |

## Foreign key
- Milik induk: `->constrained()->cascadeOnDelete()`
- Riwayat transaksi: `->restrictOnDelete()`
- Pelaku (`verified_by`, `created_by`): `->nullable()->constrained('users')->nullOnDelete()`
- Relasi 1:1: tambahkan `->unique()` sebelum `->constrained()`

## Pola
```php
// Transaksi: indeks komposit mengikuti urutan WHERE laporan
$table->index(['store_id', 'status', 'created_at']);

// Pivot N:M
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->foreignId('product_id')->constrained()->cascadeOnDelete();
$table->unique(['user_id', 'product_id']);

// Buku besar: hanya created_at, tanpa updated_at
$table->timestamp('created_at')->useCurrent();
```

## Setelah mengubah migration
Perbarui `docs/database/erd.dbml`, `docs/database/README.md`, dan `$fillable`/`$casts` model, lalu jalankan `/db-reset`.
