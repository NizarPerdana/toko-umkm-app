# Dokumentasi Diagram UML — TokoKita

**Acuan Utama:** [`../01-deskripsi-sistem.md`](../01-deskripsi-sistem.md) & [`../02-scope-aplikasi.md`](../02-scope-aplikasi.md)  
**Format:** PlantUML (`.puml`)  
**Total Diagram:** **154 berkas** (1 Use Case Diagram + 1 Class Diagram + 76 Activity Diagram + 76 Sequence Diagram)

---

## Ringkasan & Konvensi Diagram

Seluruh diagram diturunkan secara konsisten 1-ke-1 dari [`use-case.puml`](use-case.puml):
1. **Activity Diagram (`activity-[kode-dan-nama].puml`):**
   - **Swimlane (`|...|`):** Memisahkan tanggung jawab antara aktor manusia/scheduler, lapisan aplikasi (`Sistem (Laravel)` / `Browser (Chart.js)`), dan basis data (`Basis Data (MySQL)`).
   - **Decision Node (`if / elseif / else / endif` & `repeat`):** Menunjukkan validasi, otorisasi, pemeriksaan stok/saldo atomik, cabang *error/rollback*, dan perulangan.
   - **Titik Awal & Akhir (`start` / `stop`):** Setiap jalur memiliki terminasi yang jelas.
2. **Sequence Diagram (`sequence-[kode-dan-nama].puml`):**
   - **Pemetaan Swimlane → Lifeline Teknis Laravel 10 (MVC):**
     | Swimlane Activity Diagram | Lifeline Sequence Diagram (Laravel 10 MVC) |
     | --- | --- |
     | `Pengunjung / Pembeli / Penjual / Admin` | `actor` + `boundary` (`Blade View` / `Browser` / `Alpine.js` / `Chart.js`) |
     | `Laravel Scheduler` | `actor` (`Cron`) + `boundary` (`Artisan Command`) |
     | `Sistem (Laravel)` | `control` (`Middleware` / `Policy` / `FormRequest` / `Controller` / `Service` / `DomPDF` / `Maatwebsite/Excel`) + `entity` (`Eloquent Model`) |
     | `Basis Data (MySQL)` | `database` (`MySQL InnoDB`) & `collections` (`Laravel Storage` untuk berkas unggahan) |
   - **Decision Node → Blok `alt / else / end`** dan perulangan → **`loop / end`**, dilengkapi `autonumber` dan `activate`/`deactivate`.

---

## Diagram Utama

| Kode | Nama Diagram | Berkas | Deskripsi |
| :-: | --- | --- | --- |
| `UC-ALL` | **Use Case Diagram TokoKita** | [`use-case.puml`](use-case.puml) | Peta keseluruhan interaksi 5 aktor (Guest, Pembeli, Penjual, Admin, Laravel Scheduler) terhadap 14 paket modul (60 UC inti, 13 laporan bisnis, dan 3 utilitas ekspor/visualisasi) lengkap dengan relasi generalisasi, `<<include>>`, dan `<<extend>>`. |
| `CD-ALL` | **Class Diagram TokoKita** | [`class-diagram.puml`](class-diagram.puml) | Sintesis arsitektur penuh Laravel 10 (MVC + Service Layer) dari seluruh Use Case, Activity, dan Sequence Diagram: **13 PHP 8.1 Enums**, **30 Eloquent Models**, **10 Services**, **2 Artisan Commands**, **BaseReportExport + 11 Concrete Exports**, **2 Middleware**, **9 Policies**, dan **48 Controllers** lengkap dengan atribut, method, kardinalitas, dan relasi dependensi. |

---

## Daftar Activity & Sequence Diagram per Modul

### 1. Autentikasi, Profil & Buku Alamat (`UC-01` s.d. `UC-04`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-01` | Registrasi Akun | Pengunjung | [`activity`](activity-uc-01-registrasi-akun.puml) | [`sequence`](sequence-uc-01-registrasi-akun.puml) | Validasi `RegisterRequest`, cek keunikan email, hashing bcrypt, simpan `users` (`customer`), auto-login, dan notifikasi selamat datang. |
| `UC-02` | Login & Logout | Semua | [`activity`](activity-uc-02-login-logout.puml) | [`sequence`](sequence-uc-02-login-logout.puml) | Login dengan `RateLimiter`, cek status `suspended`, regenerasi sesi, pengalihan sesuai peran, dan logout aman. |
| `UC-03` | Kelola Profil & Ubah Password | Buyer/Seller/Admin | [`activity`](activity-uc-03-kelola-profil-password.puml) | [`sequence`](sequence-uc-03-kelola-profil-password.puml) | Pembaruan profil & avatar (UUID di Storage) serta perubahan password dengan validasi `current_password`. |
| `UC-04` | Kelola Multi-Alamat Pengiriman | Pembeli | [`activity`](activity-uc-04-kelola-alamat-pengiriman.puml) | [`sequence`](sequence-uc-04-kelola-alamat-pengiriman.puml) | CRUD alamat pengiriman dengan `AddressPolicy`, transaksi DB untuk `is_default`, dan penetapan utama pengganti. |

### 2. Storefront, Pencarian & Wishlist (`UC-05` s.d. `UC-10`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-05` | Lihat Beranda & Banner Promosi | Guest/Buyer | [`activity`](activity-uc-05-lihat-beranda-banner.puml) | [`sequence`](sequence-uc-05-lihat-beranda-banner.puml) | Cache beranda, banner aktif, kategori global, produk terbaru/terlaris, toko unggulan, & badge akun login. |
| `UC-06` | Cari Produk & Toko | Guest/Buyer | [`activity`](activity-uc-06-cari-produk-toko.puml) | [`sequence`](sequence-uc-06-cari-produk-toko.puml) | Sanitasi kata kunci, pencarian tab Produk maupun tab Toko dari toko `active` dengan pagination. |
| `UC-07` | Filter & Urutkan Produk | Guest/Buyer | [`activity`](activity-uc-07-filter-urutkan-produk.puml) | [`sequence`](sequence-uc-07-filter-urutkan-produk.puml) | Validasi `ProductFilterRequest`, query Eloquent dinamis terindeks, dan pagination `withQueryString()`. |
| `UC-08` | Lihat Detail Produk & Varian | Guest/Buyer | [`activity`](activity-uc-08-lihat-detail-produk-varian.puml) | [`sequence`](sequence-uc-08-lihat-detail-produk-varian.puml) | Eager loading produk/ulasan dan pembaruan harga/SKU/stok varian dinamis melalui Alpine.js. |
| `UC-09` | Lihat Profil Publik Toko | Guest/Buyer | [`activity`](activity-uc-09-lihat-profil-publik-toko.puml) | [`sequence`](sequence-uc-09-lihat-profil-publik-toko.puml) | Verifikasi toko `active`, agregasi statistik toko, serta tab Produk dan Ulasan. |
| `UC-10` | Kelola Wishlist | Pembeli | [`activity`](activity-uc-10-kelola-wishlist.puml) | [`sequence`](sequence-uc-10-kelola-wishlist.puml) | Toggle produk favorit (cek login) serta pengelolaan daftar Wishlist. |

### 3. Keranjang Multi-Toko & Checkout (`UC-11` s.d. `UC-15`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-11` | Kelola Keranjang Multi-Toko | Pembeli | [`activity`](activity-uc-11-kelola-keranjang-multi-toko.puml) | [`sequence`](sequence-uc-11-kelola-keranjang-multi-toko.puml) | `CartService`: tambah item (validasi `BR-03` & stok), ubah qty/centang, hapus, dan tampilan terkelompok per toko. |
| `UC-12` | Checkout (*Order Splitting* per Toko) | Pembeli | [`activity`](activity-uc-12-checkout-order-splitting.puml) | [`sequence`](sequence-uc-12-checkout-order-splitting.puml) | `CheckoutService` dalam `DB::transaction()` + `lockForUpdate()`: ongkir, voucher, pemecahan `order_groups` → `orders`, pengurangan stok, dan tagihan. |
| `UC-13` | Hitung Ongkir Lokal (Zona & Berat) | Sistem | [`activity`](activity-uc-13-hitung-ongkir-lokal.puml) | [`sequence`](sequence-uc-13-hitung-ongkir-lokal.puml) | `ShippingService`: pembulatan berat per kg, lookup `shipping_rates`, dan tarif *fallback* dari `settings`. |
| `UC-14` | Terapkan Voucher Toko / Platform | Pembeli | [`activity`](activity-uc-14-terapkan-voucher.puml) | [`sequence`](sequence-uc-14-terapkan-voucher.puml) | `VoucherService`: validasi berjenjang (aktif, periode, `BR-07`, min. belanja, kuota) & hitung diskon persen/nominal. |
| `UC-15` | Simpan Snapshot Transaksi & Order Group | Sistem | [`activity`](activity-uc-15-simpan-snapshot-transaksi.puml) | [`sequence`](sequence-uc-15-simpan-snapshot-transaksi.puml) | Penyimpanan `order_groups`, loop `orders` per toko (snapshot alamat & komisi `BR-08`), loop `order_items`, dan log status awal. |

### 4. Pembayaran & Verifikasi (`UC-16` s.d. `UC-20`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-16` | Lihat Tagihan & Instruksi Transfer | Pembeli | [`activity`](activity-uc-16-lihat-tagihan-transfer.puml) | [`sequence`](sequence-uc-16-lihat-tagihan-transfer.puml) | `OrderGroupPolicy`, nominal tepat, countdown kedaluwarsa, rekening platform, dan status pembayaran. |
| `UC-17` | Unggah Bukti Pembayaran | Pembeli | [`activity`](activity-uc-17-unggah-bukti-pembayaran.puml) | [`sequence`](sequence-uc-17-unggah-bukti-pembayaran.puml) | Validasi `PaymentProofRequest` (<= 5 MB), simpan UUID di Storage, ubah `payments` → `pending` & `orders` → `menunggu_verifikasi`. |
| `UC-18` | Verifikasi Pembayaran (Terima / Tolak) | Admin | [`activity`](activity-uc-18-verifikasi-pembayaran.puml) | [`sequence`](sequence-uc-18-verifikasi-pembayaran.puml) | `PaymentService` + `lockForUpdate()`: terima (`diproses` & `pending_balance`) atau tolak (alasan wajib), plus `audit_logs`. |
| `UC-19` | Batalkan Tagihan Kedaluwarsa | Scheduler | [`activity`](activity-uc-19-batalkan-tagihan-kedaluwarsa.puml) | [`sequence`](sequence-uc-19-batalkan-tagihan-kedaluwarsa.puml) | Artisan Command `orders:expire-unpaid`: batalkan tagihan `unpaid` lewat `expired_at` & kembalikan stok (`UC-46`). |
| `UC-20` | Catat Pengembalian Dana (*Refund*) | Admin | [`activity`](activity-uc-20-catat-refund.puml) | [`sequence`](sequence-uc-20-catat-refund.puml) | Simpan bukti transfer refund, kurangi `pending_balance`, catat `wallet_transactions` & `audit_logs`. |

### 5. Pesanan, Pengiriman & Komplain (`UC-21` s.d. `UC-32`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-21` | Lihat & Lacak Status Pesanan | Buyer/Admin | [`activity`](activity-uc-21-lihat-lacak-pesanan.puml) | [`sequence`](sequence-uc-21-lihat-lacak-pesanan.puml) | Daftar berfilter & halaman detail dengan `OrderPolicy`, kurir/resi, dan lini masa `order_status_histories`. |
| `UC-22` | Ajukan Pembatalan Pesanan | Pembeli | [`activity`](activity-uc-22-ajukan-pembatalan-pembeli.puml) | [`sequence`](sequence-uc-22-ajukan-pembatalan-pembeli.puml) | Validasi `BR-12`, ubah `dibatalkan`, restore stok (`UC-46`), dan antrean `refunds` jika sudah dibayar. |
| `UC-23` | Unduh / Cetak Invoice (PDF) | Buyer/Seller/Admin | [`activity`](activity-uc-23-unduh-cetak-invoice-pdf.puml) | [`sequence`](sequence-uc-23-unduh-cetak-invoice-pdf.puml) | Cek `OrderPolicy` dan stream PDF resmi `Invoice-{invoice_no}.pdf` via DomPDF. |
| `UC-24` | Proses & Kemas Pesanan | Penjual | [`activity`](activity-uc-24-proses-kemas-pesanan.puml) | [`sequence`](sequence-uc-24-proses-kemas-pesanan.puml) | Transisi `diproses` → `dikemas`, catat riwayat status, dan kirim notifikasi ke Pembeli. |
| `UC-25` | Tolak Pesanan (Sebelum Dikirim) | Penjual | [`activity`](activity-uc-25-tolak-pesanan-penjual.puml) | [`sequence`](sequence-uc-25-tolak-pesanan-penjual.puml) | Alasan wajib, ubah `dibatalkan`, restore stok (`UC-46`), dan buat antrean `refunds`. |
| `UC-26` | Input Kurir & Nomor Resi | Penjual | [`activity`](activity-uc-26-input-kurir-resi.puml) | [`sequence`](sequence-uc-26-input-kurir-resi.puml) | Validasi resi, ubah `dikemas` → `dikirim`, hitung `auto_complete_at`, dan notifikasi resi. |
| `UC-27` | Cetak Label Pengiriman (PDF) | Penjual | [`activity`](activity-uc-27-cetak-label-pengiriman-pdf.puml) | [`sequence`](sequence-uc-27-cetak-label-pengiriman-pdf.puml) | Cek `OrderPolicy` dan render label ukuran A6/thermal via DomPDF. |
| `UC-28` | Konfirmasi Pesanan Diterima | Pembeli | [`activity`](activity-uc-28-konfirmasi-pesanan-diterima.puml) | [`sequence`](sequence-uc-28-konfirmasi-pesanan-diterima.puml) | Transisi `dikirim` → `selesai`, picu `WalletService::releaseOrderFunds()` (`UC-53`), & ajakan ulasan. |
| `UC-29` | Selesaikan Pesanan Otomatis | Scheduler | [`activity`](activity-uc-29-auto-complete-pesanan.puml) | [`sequence`](sequence-uc-29-auto-complete-pesanan.puml) | Artisan Command `orders:auto-complete`: selesaikan pesanan melewati batas tanpa komplain aktif & lepas saldo. |
| `UC-30` | Ajukan Komplain / Retur | Pembeli | [`activity`](activity-uc-30-ajukan-komplain-retur.puml) | [`sequence`](sequence-uc-30-ajukan-komplain-retur.puml) | Upload bukti foto, ubah pesanan → `komplain`, blokir *auto-complete*, dan notifikasi Penjual & Admin. |
| `UC-31` | Tanggapi Komplain | Penjual | [`activity`](activity-uc-31-tanggapi-komplain.puml) | [`sequence`](sequence-uc-31-tanggapi-komplain.puml) | Tanggapan & bukti opsional penjual, ubah status komplain → `waiting_admin`. |
| `UC-32` | Putuskan Sengketa Komplain | Admin | [`activity`](activity-uc-32-putuskan-sengketa-komplain.puml) | [`sequence`](sequence-uc-32-putuskan-sengketa-komplain.puml) | Putusan akhir: refund ke pembeli (`dikembalikan`) atau teruskan dana (`selesai` + `UC-53`), tercatat di `audit_logs`. |

### 6. Ulasan & Rating Terverifikasi (`UC-33` s.d. `UC-35`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-33` | Beri Rating & Ulasan Produk | Pembeli | [`activity`](activity-uc-33-beri-rating-ulasan.puml) | [`sequence`](sequence-uc-33-beri-rating-ulasan.puml) | Cek `BR-11` (1 ulasan per `order_item` selesai), simpan rating/foto, hitung ulang rating produk & toko. |
| `UC-34` | Balas Ulasan Pembeli | Penjual | [`activity`](activity-uc-34-balas-ulasan-pembeli.puml) | [`sequence`](sequence-uc-34-balas-ulasan-pembeli.puml) | `ReviewPolicy`, satu balasan resmi penjual, dan notifikasi kembali ke Pembeli. |
| `UC-35` | Moderasi Ulasan | Admin | [`activity`](activity-uc-35-moderasi-ulasan.puml) | [`sequence`](sequence-uc-35-moderasi-ulasan.puml) | Sembunyikan/tampilkan atau soft delete spam, hitung ulang rating, dan catat `audit_logs`. |

### 7. Manajemen Toko UMKM (`UC-36` s.d. `UC-40`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-36` | Ajukan Pembukaan Toko UMKM | Pembeli | [`activity`](activity-uc-36-ajukan-pembukaan-toko.puml) | [`sequence`](sequence-uc-36-ajukan-pembukaan-toko.puml) | Cek `BR-01` (1 toko/akun), dukung pengajuan baru atau ulang dari `rejected`, simpan dokumen opsional. |
| `UC-37` | Kelola Profil & Jam Operasional Toko | Penjual | [`activity`](activity-uc-37-kelola-profil-toko.puml) | [`sequence`](sequence-uc-37-kelola-profil-toko.puml) | Pembaruan logo/banner, deskripsi, alamat asal, jam operasional, dan status buka/libur sementara. |
| `UC-38` | Kelola Rekening Bank Pencairan | Penjual | [`activity`](activity-uc-38-kelola-rekening-bank-toko.puml) | [`sequence`](sequence-uc-38-kelola-rekening-bank-toko.puml) | CRUD rekening pencairan toko dengan perlindungan terhadap hapus rekening yang sedang dipakai `withdrawal pending`. |
| `UC-39` | Verifikasi Pengajuan Toko | Admin | [`activity`](activity-uc-39-verifikasi-pengajuan-toko.puml) | [`sequence`](sequence-uc-39-verifikasi-pengajuan-toko.puml) | Setujui (aktifkan + buat `store_wallets`) atau tolak dengan alasan wajib, tercatat di `audit_logs`. |
| `UC-40` | Tangguhkan / Aktifkan Kembali Toko | Admin | [`activity`](activity-uc-40-tangguhkan-aktifkan-toko.puml) | [`sequence`](sequence-uc-40-tangguhkan-aktifkan-toko.puml) | Toggle `active` ↔ `suspended` (efek `BR-02` menyembunyikan produk dari storefront) + `audit_logs`. |

### 8. Katalog, Kategori & Produk Varian (`UC-41` s.d. `UC-44`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-41` | Kelola Kategori Global | Admin | [`activity`](activity-uc-41-kelola-kategori-global.puml) | [`sequence`](sequence-uc-41-kelola-kategori-global.puml) | CRUD hierarki induk–subkategori, cegah hapus jika masih dipakai, dan invalidasi cache menu. |
| `UC-42` | Kelola Produk & Multi-Gambar | Penjual | [`activity`](activity-uc-42-kelola-produk-multi-gambar.puml) | [`sequence`](sequence-uc-42-kelola-produk-multi-gambar.puml) | CRUD produk + multi-gambar (urutan & thumbnail); arsip/soft delete mengikuti `BR-06`. |
| `UC-43` | Kelola Varian (SKU) & Harga Modal | Penjual | [`activity`](activity-uc-43-kelola-varian-sku-harga.puml) | [`sequence`](sequence-uc-43-kelola-varian-sku-harga.puml) | CRUD varian SKU unik, harga modal (`cost_price`), catat stok awal ke `stock_movements`, & aturan `BR-06`. |
| `UC-44` | Moderasi / Takedown Produk | Admin | [`activity`](activity-uc-44-moderasi-takedown-produk.puml) | [`sequence`](sequence-uc-44-moderasi-takedown-produk.puml) | Takedown produk pelanggaran atau pulihkan kembali, dengan notifikasi Penjual dan `audit_logs`. |

### 9. Inventaris & Mutasi Stok (`UC-45` s.d. `UC-49`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-45` | Kurangi Stok Atomik | Sistem | [`activity`](activity-uc-45-kurangi-stok-atomik.puml) | [`sequence`](sequence-uc-45-kurangi-stok-atomik.puml) | `InventoryService`: `lockForUpdate()`, cegah *overselling* (exception → rollback), catat `sale`, & alert stok menipis. |
| `UC-46` | Kembalikan Stok Otomatis | Sistem | [`activity`](activity-uc-46-kembalikan-stok-otomatis.puml) | [`sequence`](sequence-uc-46-kembalikan-stok-otomatis.puml) | Restore stok `withTrashed()` secara atomik & catat mutasi `cancel_return`. |
| `UC-47` | Kelola Stok Masuk, Rusak & Opname | Penjual | [`activity`](activity-uc-47-kelola-stok-manual-opname.puml) | [`sequence`](sequence-uc-47-kelola-stok-manual-opname.puml) | Penyesuaian stok manual dengan `lockForUpdate()`, cegah stok negatif, & catat `stock_movements`. |
| `UC-48` | Atur Batas Minimum Stok & Alert | Penjual | [`activity`](activity-uc-48-atur-batas-min-stok-alert.puml) | [`sequence`](sequence-uc-48-atur-batas-min-stok-alert.puml) | Ubah `low_stock_threshold` dan evaluasi langsung status aman/menipis/habis + notifikasi restok. |
| `UC-49` | Catat / Lihat Buku Besar Mutasi Stok | Sistem/Penjual | [`activity`](activity-uc-49-buku-besar-mutasi-stok.puml) | [`sequence`](sequence-uc-49-buku-besar-mutasi-stok.puml) | Dual mode: append-only log *immutable* & halaman penelusuran riwayat mutasi stok berfilter. |

### 10. Promosi, Voucher & Banner (`UC-50` s.d. `UC-52`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-50` | Kelola Voucher Toko | Penjual | [`activity`](activity-uc-50-kelola-voucher-toko.puml) | [`sequence`](sequence-uc-50-kelola-voucher-toko.puml) | CRUD voucher `scope = store` dengan proteksi histori `voucher_usages`. |
| `UC-51` | Kelola Voucher Platform | Admin | [`activity`](activity-uc-51-kelola-voucher-platform.puml) | [`sequence`](sequence-uc-51-kelola-voucher-platform.puml) | CRUD voucher `scope = platform` lintas toko dengan validasi kode unik global. |
| `UC-52` | Kelola Banner Beranda | Admin | [`activity`](activity-uc-52-kelola-banner-beranda.puml) | [`sequence`](sequence-uc-52-kelola-banner-beranda.puml) | CRUD gambar/tautan/urutan/periode banner & invalidasi cache `home.data`. |

### 11. Keuangan Toko (*Escrow*) & Pencairan (`UC-53` s.d. `UC-56`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-53` | Lepas Dana ke Saldo Toko | Sistem | [`activity`](activity-uc-53-lepas-dana-saldo-toko.puml) | [`sequence`](sequence-uc-53-lepas-dana-saldo-toko.puml) | `WalletService`: cek idempotensi + `lockForUpdate()`, potong komisi (`BR-08`), pindah `pending` → `available`, catat ledger. |
| `UC-54` | Lihat Saldo *Escrow* & Mutasi | Penjual | [`activity`](activity-uc-54-lihat-saldo-escrow-mutasi.puml) | [`sequence`](sequence-uc-54-lihat-saldo-escrow-mutasi.puml) | Kartu 3 jenis saldo, riwayat `wallet_transactions` berfilter, dan status `withdrawals`. |
| `UC-55` | Ajukan Pencairan Dana (*Withdrawal*) | Penjual | [`activity`](activity-uc-55-ajukan-pencairan-dana.puml) | [`sequence`](sequence-uc-55-ajukan-pencairan-dana.puml) | Validasi rekening & `BR-10`, hold saldo atomik, simpan snapshot rekening, dan catat `withdrawal_hold`. |
| `UC-56` | Verifikasi & Proses Pencairan Dana | Admin | [`activity`](activity-uc-56-verifikasi-pencairan-dana.puml) | [`sequence`](sequence-uc-56-verifikasi-pencairan-dana.puml) | Setujui (unggah bukti, `withdrawal_paid`) atau tolak (lepas hold kembali, `withdrawal_rejected`), plus `audit_logs`. |

### 12. Notifikasi, Pengaturan & Audit Log (`UC-57` s.d. `UC-60`)

| Kode | Use Case | Aktor | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `UC-57` | Lihat Notifikasi In-App | Buyer/Seller/Admin | [`activity`](activity-uc-57-lihat-notifikasi-in-app.puml) | [`sequence`](sequence-uc-57-lihat-notifikasi-in-app.puml) | Daftar `notifications`, tandai 1 dibaca (+ redirect) atau tandai semua dibaca. |
| `UC-58` | Kelola Pengaturan & Ongkir Lokal | Admin | [`activity`](activity-uc-58-kelola-pengaturan-global-ongkir.puml) | [`sequence`](sequence-uc-58-kelola-pengaturan-global-ongkir.puml) | Kelola key-value `settings` (+ `audit_logs` & flush cache) serta master `shipping_rates`. |
| `UC-59` | Kelola / Suspend Akun Pengguna | Admin | [`activity`](activity-uc-59-kelola-suspend-pengguna.puml) | [`sequence`](sequence-uc-59-kelola-suspend-pengguna.puml) | Suspend/aktifkan kembali akun pengguna (cegah suspend akun sendiri) + `audit_logs`. |
| `UC-60` | Lihat Audit Log Aktivitas | Sistem/Admin | [`activity`](activity-uc-60-lihat-audit-log.puml) | [`sequence`](sequence-uc-60-lihat-audit-log.puml) | Dual mode: perekaman *immutable* otomatis & halaman audit berfilter dengan modal diff JSON. |

### 13. Pelaporan & Analitik Toko (`LAP-01` s.d. `LAP-09`)

| Kode | Laporan | Format | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `LAP-01` | Dashboard KPI & Grafik Kinerja Toko | Dashboard, Grafik | [`activity`](activity-lap-01-dashboard-kpi-toko.puml) | [`sequence`](sequence-lap-01-dashboard-kpi-toko.puml) | KPI omzet/AOV/pesanan/stok/saldo + Line Chart tren & Doughnut status (`ReportService`). |
| `LAP-02` | Laporan Penjualan per Periode | Dashboard, Grafik, PDF, Excel | [`activity`](activity-lap-02-laporan-penjualan-periode.puml) | [`sequence`](sequence-lap-02-laporan-penjualan-periode.puml) | Rincian harian/mingguan/bulanan, estimasi laba kotor opsional, Combo Chart, PDF/Excel. |
| `LAP-03` | Laporan Produk Terlaris & Kurang Laku | Grafik, PDF, Excel | [`activity`](activity-lap-03-laporan-produk-terlaris-slow.puml) | [`sequence`](sequence-lap-03-laporan-produk-terlaris-slow.puml) | Klasifikasi *fast/slow-moving/belum terjual* + Horizontal Bar Chart Top 10 & ekspor. |
| `LAP-04` | Laporan Performa Penjualan per Kategori | Grafik, PDF, Excel | [`activity`](activity-lap-04-laporan-performa-kategori.puml) | [`sequence`](sequence-lap-04-laporan-performa-kategori.puml) | Proporsi omzet per kategori global dengan Doughnut/Pie Chart & ekspor. |
| `LAP-05` | Laporan Posisi Inventaris & Stok Menipis | Dashboard, PDF, Excel | [`activity`](activity-lap-05-laporan-inventaris-stok-menipis.puml) | [`sequence`](sequence-lap-05-laporan-inventaris-stok-menipis.puml) | Status stok aman/menipis/habis, valuasi aset stok (`cost_price`), & ekspor. |
| `LAP-06` | Laporan Mutasi & Riwayat Pergerakan Stok | PDF, Excel | [`activity`](activity-lap-06-laporan-mutasi-stok.puml) | [`sequence`](sequence-lap-06-laporan-mutasi-stok.puml) | Rekap kronologis `stock_movements`, ringkasan masuk vs keluar, & ekspor. |
| `LAP-07` | Laporan Pelanggan & Loyalitas Pembeli | Grafik, PDF, Excel | [`activity`](activity-lap-07-laporan-pelanggan-loyalitas.puml) | [`sequence`](sequence-lap-07-laporan-pelanggan-loyalitas.puml) | Segmen baru vs *repeat buyer*, peringkat *top buyer*, grafik, & ekspor. |
| `LAP-08` | Laporan Arus Kas Saldo, Komisi & Pencairan | Dashboard, Grafik, PDF, Excel | [`activity`](activity-lap-08-laporan-arus-kas-komisi-toko.puml) | [`sequence`](sequence-lap-08-laporan-arus-kas-komisi-toko.puml) | Mutasi ledger saldo, rekap pencairan, Bar Chart masuk vs keluar, & ekspor. |
| `LAP-09` | Laporan Pembatalan, Retur & Komplain | Grafik, PDF, Excel | [`activity`](activity-lap-09-laporan-pembatalan-komplain.puml) | [`sequence`](sequence-lap-09-laporan-pembatalan-komplain.puml) | *Cancellation rate*, status refund, Bar Chart distribusi alasan, & ekspor. |

### 14. Pelaporan & Analitik Platform (`LAP-10` s.d. `LAP-13`)

| Kode | Laporan | Format | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `LAP-10` | Dashboard Eksekutif Platform | Dashboard, Grafik | [`activity`](activity-lap-10-dashboard-eksekutif-platform.puml) | [`sequence`](sequence-lap-10-dashboard-eksekutif-platform.puml) | GMV, komisi platform, antrean verifikasi, Line Chart GMV & Bar Chart status lintas toko. |
| `LAP-11` | Laporan Pertumbuhan UMKM & Peringkat Toko | Grafik, PDF, Excel | [`activity`](activity-lap-11-laporan-pertumbuhan-umkm-peringkat.puml) | [`sequence`](sequence-lap-11-laporan-pertumbuhan-umkm-peringkat.puml) | Tren toko baru per bulan, Top 10 Toko GMV, 2 grafik visual, & ekspor. |
| `LAP-12` | Laporan Rekap Transaksi, Pembayaran & Komisi | Grafik, PDF, Excel | [`activity`](activity-lap-12-laporan-rekap-transaksi-komisi.puml) | [`sequence`](sequence-lap-12-laporan-rekap-transaksi-komisi.puml) | Rekap `order_groups`/pembayaran/komisi, Bar & Pie Chart, & ekspor. |
| `LAP-13` | Laporan Rekonsiliasi Pencairan Dana & Refund | PDF, Excel | [`activity`](activity-lap-13-laporan-rekonsiliasi-pencairan-refund.puml) | [`sequence`](sequence-lap-13-laporan-rekonsiliasi-pencairan-refund.puml) | Audit `withdrawals` dan `refunds` beserta subtotal & referensi transfer + ekspor. |

### 15. Utilitas Keluaran Ekspor & Visualisasi Laporan (`EXP-01` s.d. `EXP-03`)

| Kode | Utilitas | Teknologi | Activity Diagram | Sequence Diagram | Penjelasan Alur |
| :-: | --- | --- | --- | --- | --- |
| `EXP-01` | Cetak / Ekspor PDF | `barryvdh/laravel-dompdf` | [`activity`](activity-exp-01-ekspor-pdf-dompdf.puml) | [`sequence`](sequence-exp-01-ekspor-pdf-dompdf.puml) | Layout Blade bersama `pdf.reports.layout`, dataset tunggal dari `ReportService`, & stream PDF. |
| `EXP-02` | Ekspor Excel (`.xlsx`) | `maatwebsite/excel` | [`activity`](activity-exp-02-ekspor-excel-xlsx.puml) | [`sequence`](sequence-exp-02-ekspor-excel-xlsx.puml) | Turunan `BaseReportExport` dengan styling header, auto-size, format Rupiah, & baris TOTAL. |
| `EXP-03` | Visualisasi Grafik | Chart.js | [`activity`](activity-exp-03-visualisasi-grafik-chartjs.puml) | [`sequence`](sequence-exp-03-visualisasi-grafik-chartjs.puml) | Embed payload `@json($chartData)` ke `<canvas>` & render grafik interaktif responsif. |

---

## Cara Me-render Diagram `.puml`

1. **VS Code (Direkomendasikan):** Pasang ekstensi **PlantUML** (`jebbs.plantuml`), buka berkas `.puml`, tekan `Alt + D` untuk pratinjau langsung atau klik kanan → *Export Current Diagram* (`PNG` / `SVG`).
2. **Online (Tanpa Instalasi):** Salin isi berkas `.puml` ke https://www.plantuml.com/plantuml atau https://kroki.io.
3. **CLI Lokal (Java + Graphviz):**
   ```powershell
   java -jar plantuml.jar -tsvg docs/uml/*.puml
   ```
