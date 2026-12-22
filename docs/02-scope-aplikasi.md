# Scope Aplikasi Realistis (1 Semester Skripsi) — TokoKita

**Versi Dokumen:** 1.0  
**Tanggal:** 23 Desember 2026  
**Acuan:** [`docs/01-deskripsi-sistem.md`](01-deskripsi-sistem.md)  
**Target Waktu:** 1 Semester (± 16 Minggu Efektif, Pengembang Tunggal / Mahasiswa)  
**Teknologi Utama:** Laravel 10 (PHP 8.1+), MySQL 8.0 / MariaDB, Blade, Tailwind CSS / Bootstrap 5, Alpine.js, Chart.js, DomPDF, Maatwebsite/Excel  

---

## 1. Tujuan dan Prinsip Penentuan Scope

Berdasarkan analisis kebutuhan lengkap pada `docs/01-deskripsi-sistem.md`, dokumen ini menetapkan **batasan ruang lingkup (*scope*) yang realistis untuk diselesaikan dalam 1 semester skripsi** tanpa mengorbankan bobot kompleksitas sistem.

Prinsip utama penetapan scope ini:
1. **Cukup kompleks untuk standar skripsi:** Bukan sekadar aplikasi CRUD toko tunggal, melainkan platform *multi-vendor marketplace* dengan pemecahan pesanan (*order splitting*), manajemen varian & mutasi stok atomik, *escrow wallet ledger*, serta otorisasi lintas peran yang ketat.
2. **Kuat di sisi pelaporan bisnis:** Menyediakan **13 jenis laporan** (9 laporan Penjual/UMKM + 4 laporan Admin Platform) dalam **4 format lengkap**: Dashboard interaktif, Grafik (Chart.js), Cetak/PDF (DomPDF), dan Excel `.xlsx` (Maatwebsite/Excel).
3. **Mandiri & stabil saat demo sidang (*offline-ready*):** Alur pembayaran dan perhitungan ongkos kirim berjalan 100% secara lokal di XAMPP tanpa bergantung pada layanan berbayar atau koneksi API pihak ketiga.
4. **Memiliki batas tegas (*anti scope-creep*):** Fitur bernilai tambah namun berisiko memakan waktu dipisahkan secara eksplisit ke kategori *Stretch Goal* atau *Out-of-Scope* (saran pengembangan lanjutan pada Bab V skripsi).

---

## 2. Ringkasan Cakupan Kuantitatif

| Parameter | Target Scope v1.0 (Skripsi) |
| --- | --- |
| **Jumlah Peran Aktor** | 4 (Pengunjung, Pembeli, Pemilik Toko/Penjual, Admin Platform) |
| **Jumlah Modul Utama** | 12 modul fungsional inti |
| **Estimasi Jumlah Tabel Basis Data** | ± 26–28 tabel inti (InnoDB, terrelasi penuh dengan FK) |
| **Jumlah Jenis Laporan Bisnis** | **13 laporan** (melebihi target minimal 10 laporan) |
| **Format Laporan** | **4 format**: Dashboard, Grafik (Chart.js), Cetak/PDF, Excel (`.xlsx`) |
| **Dokumen Operasional Cetak** | 2 dokumen transaksi PDF (Invoice Pesanan & Label Pengiriman) |
| **Durasi Pengerjaan** | 16 minggu (12 minggu pengembangan + 4 minggu pengujian, *buffer*, & penulisan Bab IV–V) |

---

## 3. Daftar Scope yang Dikerjakan (*In-Scope* — Rilis v1.0)

### 3.1 Rekap Modul Inti & Pemetaan terhadap `01-deskripsi-sistem.md`

| No | Modul | Kode FR yang Masuk Scope | Tingkat Kompleksitas | Fokus Utama |
| :-: | --- | --- | :---: | --- |
| 1 | **Autentikasi, RBAC & Profil** | `FR-AUTH-01, 02, 04, 05, 06` | Sedang | Registrasi, login (Laravel Breeze), edit profil, multi-alamat pembeli, *middleware* peran & *Laravel Policy* anti-IDOR. |
| 2 | **Manajemen Toko UMKM** | `FR-STORE-01..06` | Sedang | Pengajuan buka toko, verifikasi/penolakan/suspend admin, profil publik toko, jam operasional, rekening bank pencairan. |
| 3 | **Katalog, Kategori & Produk Varian** | `FR-PROD-01, 03..07` | Tinggi | Kategori global hierarki (induk–subkategori), CRUD produk, multi-gambar, **varian/SKU** dengan harga & stok terpisah, `cost_price` opsional untuk estimasi laba kotor, moderasi admin. |
| 4 | **Inventaris & Mutasi Stok** | `FR-INV-01..05` | **Tinggi** | Pengurangan & pengembalian stok atomik (`DB::transaction` + `lockForUpdate`), *stock in*, rusak/hilang, *stock opname*, buku besar `stock_movements`, peringatan stok menipis. |
| 5 | **Storefront, Pencarian & Wishlist** | `FR-CAT-01..06` | Sedang | Beranda dinamis, pencarian produk/toko, filter (kategori, harga, kota, rating, stok), sorting, detail produk interaktif (ganti varian dinamis), *wishlist*. |
| 6 | **Keranjang Multi-Toko & Checkout** | `FR-CART-01..05` | **Tinggi** | Keranjang persisten DB per toko, ***order splitting*** (`order_groups` → banyak `orders`), kalkulasi ongkir lokal berbasis zona/berat (`shipping_rates`), validasi server-side, *snapshot* transaksi. |
| 7 | **Pembayaran & Verifikasi** | `FR-PAY-01..04, 06` | Tinggi | Transfer bank manual, unggah bukti bayar tervalidasi, verifikasi terima/tolak oleh admin, **auto-expired via Laravel Scheduler** (kembalikan stok otomatis), pencatatan *refund*. |
| 8 | **Pesanan, Pengiriman & Komplain** | `FR-ORD-01..09` | **Tinggi** | Siklus status lengkap, input kurir & resi, cetak **Invoice & Label Pengiriman (PDF)**, konfirmasi terima, **auto-complete scheduler**, pembatalan terkendali, komplain/retur sederhana dengan keputusan admin. |
| 9 | **Promosi, Voucher & Banner** | `FR-PRO-01..04` | Sedang | Voucher toko & platform (persentase/nominal, batas maks, min belanja, kuota total/per user, masa berlaku), tabel `voucher_usages`, manajemen banner beranda. |
| 10 | **Ulasan & Rating Terverifikasi** | `FR-REV-01..04` | Rendah–Sedang | Rating 1–5 + ulasan + foto opsional khusus `order_item` selesai, agregasi otomatis rating produk/toko, balasan penjual, moderasi admin. |
| 11 | **Keuangan Toko (*Escrow*) & Pencairan** | `FR-FIN-01..05` | **Tinggi** | `store_wallets` (saldo tertahan & tersedia), buku besar `wallet_transactions` *immutable*, perhitungan komisi platform, pengajuan *withdrawal*, *hold* saldo, verifikasi & unggah bukti transfer admin. |
| 12 | **Notifikasi, Pengaturan & Audit Log** | `FR-SYS-01, 03, 04` | Sedang | Notifikasi *database* in-app (lonceng header), pengaturan global (komisi, rekening, batas bayar, *auto-complete*, minimal pencairan), *audit log* aksi sensitif admin/keuangan. |

> **Catatan Fitur Pendukung Ongkir Lokal:** Karena API RajaOngkir tidak dimasukkan ke scope inti, modul **Pengaturan Sistem** akan menyediakan tabel master tarif pengiriman sederhana (`shipping_rates`: asal provinsi/kota atau zona, tujuan zona/kota, nama layanan reguler/hemat, tarif per kg, estimasi hari). Cara ini tetap realistis secara bisnis dan 100% stabil saat pengujian maupun sidang.

---

## 4. Rincian Scope Pelaporan & Analitik (13 Jenis Laporan — 4 Format)

Sesuai kebutuhan utama aplikasi untuk membantu pemilik UMKM dan pengelola platform memantau kinerja bisnis, ditetapkan **13 jenis laporan** terstruktur. Seluruh laporan mendukung **filter rentang tanggal** (preset: *Hari Ini, 7 Hari, 30 Hari, Bulan Ini, Tahun Ini*, serta *Rentang Kustom*) dan filter relevan sesuai konteks (status, kategori, toko).

### 4.1 Matriks 13 Jenis Laporan & Format Keluaran

Keterangan: ✅ = Wajib disediakan pada format tersebut, ➖ = Tidak diperlukan.

| Kode | Nama Laporan | Pengguna | Acuan FR | Dashboard Interaktif | Grafik (Chart.js) | Cetak / PDF | Excel (`.xlsx`) |
| :-: | --- | :---: | :---: | :---: | :---: | :---: | :---: |
| `LAP-01` | **Dashboard KPI & Ringkasan Kinerja Toko** | Penjual | `FR-REP-01` | ✅ | ✅ | ➖ | ➖ |
| `LAP-02` | **Laporan Penjualan per Periode** *(harian/mingguan/bulanan + estimasi laba kotor jika harga modal diisi)* | Penjual | `FR-REP-02` | ✅ | ✅ | ✅ | ✅ |
| `LAP-03` | **Laporan Produk Terlaris & Kurang Laku (*Fast/Slow-Moving*)** | Penjual | `FR-REP-03` | ➖ | ✅ | ✅ | ✅ |
| `LAP-04` | **Laporan Performa Penjualan per Kategori** | Penjual | `FR-REP-03` | ➖ | ✅ | ✅ | ✅ |
| `LAP-05` | **Laporan Posisi Inventaris & Stok Menipis** *(termasuk nilai aset stok jika harga modal diisi)* | Penjual | `FR-REP-04` | ✅ | ➖ | ✅ | ✅ |
| `LAP-06` | **Laporan Mutasi & Riwayat Pergerakan Stok** | Penjual | `FR-REP-04` | ➖ | ➖ | ✅ | ✅ |
| `LAP-07` | **Laporan Pelanggan & Loyalitas Pembeli** *(pembeli baru vs berulang & top buyer)* | Penjual | `FR-REP-05` | ➖ | ✅ | ✅ | ✅ |
| `LAP-08` | **Laporan Arus Kas Saldo, Komisi & Pencairan Toko** | Penjual | `FR-REP-06` | ✅ | ✅ | ✅ | ✅ |
| `LAP-09` | **Laporan Pembatalan, Retur & Komplain Pesanan** | Penjual | `FR-REP-07` | ➖ | ✅ | ✅ | ✅ |
| `LAP-10` | **Dashboard Eksekutif Platform (GMV & Operasional)** | Admin | `FR-REP-10` | ✅ | ✅ | ➖ | ➖ |
| `LAP-11` | **Laporan Pertumbuhan UMKM & Peringkat Toko** | Admin | `FR-REP-11` | ➖ | ✅ | ✅ | ✅ |
| `LAP-12` | **Laporan Rekap Transaksi, Pembayaran & Pendapatan Komisi** | Admin | `FR-REP-12` | ➖ | ✅ | ✅ | ✅ |
| `LAP-13` | **Laporan Rekonsiliasi Pencairan Dana (*Withdrawal*) & Refund** | Admin | `FR-REP-13` | ➖ | ➖ | ✅ | ✅ |

**Rekap Ketersediaan per Format:**
- **Dashboard Interaktif (KPI Cards + Tabel Ringkas):** 5 laporan (`LAP-01`, `LAP-02`, `LAP-05`, `LAP-08`, `LAP-10`)
- **Grafik Visual (Chart.js — Line, Bar, Horizontal Bar, Doughnut/Pie):** **10 laporan** (`LAP-01`, `LAP-02`, `LAP-03`, `LAP-04`, `LAP-07`, `LAP-08`, `LAP-09`, `LAP-10`, `LAP-11`, `LAP-12`)
- **Cetak / Ekspor PDF (DomPDF dengan kop toko/platform, periode, ringkasan, dan tanggal cetak):** **11 laporan** (`LAP-02` s.d. `LAP-09`, `LAP-11` s.d. `LAP-13`) + 2 dokumen operasional (Invoice & Label Pengiriman)
- **Ekspor Excel `.xlsx` (Maatwebsite/Excel dengan header terformat, tipe angka/rupiah rapi, dan baris total):** **11 laporan** (`LAP-02` s.d. `LAP-09`, `LAP-11` s.d. `LAP-13`)

### 4.2 Detail Metrik & Visualisasi Kunci per Laporan

| Kode | Metrik / Kolom Utama | Jenis Grafik / Ringkasan |
| :-: | --- | --- |
| `LAP-01` | Omzet kotor, omzet bersih, total pesanan, pesanan perlu diproses, *Average Order Value* (AOV), stok menipis, saldo tersedia vs tertahan. | Line chart tren omzet 30 hari; Doughnut distribusi status pesanan. |
| `LAP-02` | Tanggal/periode, nomor invoice, nama pembeli, subtotal, ongkir, diskon voucher toko, komisi, pendapatan bersih, estimasi laba kotor *(opsional `cost_price`)*, status. | Combo/Bar chart omzet kotor vs bersih per hari/bulan. |
| `LAP-03` | Nama produk/varian, SKU, stok saat ini, qty terjual, kontribusi omzet (%), status (*fast-moving* / *slow-moving* / belum terjual). | Horizontal Bar chart Top 10 produk terlaris. |
| `LAP-04` | Kategori global, jumlah produk aktif, total qty terjual, total omzet, persentase kontribusi terhadap omzet toko. | Doughnut/Pie chart proporsi omzet per kategori. |
| `LAP-05` | Produk/varian, SKU, harga jual, harga modal *(opsional)*, stok terkini, batas minimum, nilai aset stok, status (*aman / menipis / habis*). | Kartu ringkasan total SKU aman, menipis, habis & estimasi nilai inventaris. |
| `LAP-06` | Waktu, SKU/produk, tipe mutasi (`in`/`out`/`sale`/`cancel_return`/`opname`), stok awal, perubahan (`+/-`), stok akhir, referensi invoice, keterangan, pelaku. | Tabel audit terurut kronologis dengan filter tipe mutasi. |
| `LAP-07` | Nama pembeli, kota, total transaksi selesai, total belanja, tanggal transaksi pertama & terakhir, kategori (*baru* / *berulang*). | Stacked/Grouped Bar atau Pie pembeli baru vs *repeat buyer*. |
| `LAP-08` | Tanggal, tipe (`credit_sale`/`commission`/`withdrawal_hold`/`withdrawal_paid`/`refund`), referensi, debit, kredit, saldo akhir + rekap pengajuan pencairan. | Bar chart dana masuk vs dana dicairkan per bulan. |
| `LAP-09` | Nomor invoice, status akhir (`dibatalkan`/`dikembalikan`/`komplain`), pihak pembatal, alasan, nilai transaksi terdampak, status *refund*. | Bar chart distribusi alasan pembatalan/komplain. |
| `LAP-10` | Total GMV, total komisi platform, jumlah toko aktif/pending, pembayaran menunggu verifikasi, pencairan tertunda, total pengguna aktif. | Line chart GMV & komisi 12 bulan; Bar chart status pesanan lintas toko. |
| `LAP-11` | Nama toko, pemilik, kota, tanggal disetujui, jumlah produk aktif, total pesanan selesai, total GMV, rata-rata rating. | Line chart pertumbuhan toko baru per bulan + Horizontal Bar Top 10 Toko. |
| `LAP-12` | Periode, kode `order_group`, metode bayar, nominal tagihan, status bayar, toko terkait, persentase & nominal komisi platform. | Bar chart pendapatan komisi per bulan + Pie status pembayaran. |
| `LAP-13` | Kode pengajuan, nama toko, bank & rekening, nominal diminta, status, tanggal pengajuan & proses, admin pemroses, referensi bukti transfer. | Tabel rekonsiliasi siap cetak/audit dengan subtotal per status. |

> **Standar Kualitas Teknis Laporan:** Seluruh angka laporan dihitung terpusat di **`ReportService`** menggunakan query agregasi SQL terindeks (`SUM`, `COUNT`, `GROUP BY`) sehingga angka di Dashboard, Grafik, PDF, dan Excel dijamin **100% konsisten** satu sama lain.

---

## 5. Daftar Fitur yang Ditunda / Di Luar Scope

### 5.1 *Stretch Goals* (Hanya Dikerjakan Bila Target Inti Selesai ≤ Minggu ke-12)
Fitur berikut **tidak wajib** untuk kelulusan/kelengkapan v1.0, tetapi boleh ditambahkan sebagai bonus bila seluruh modul inti dan 13 laporan sudah lulus uji:
1. **`FR-PAY-05` — Integrasi Payment Gateway Midtrans Snap Sandbox** (sebagai opsi tambahan di samping transfer manual).
2. **`FR-REP-08` — Laporan Efektivitas Voucher Toko** (sebagai laporan ke-14).
3. **`FR-SYS-02` — Notifikasi Email Otomatis via Mailpit/SMTP Lokal** & **Reset Password (`FR-AUTH-03`)**.

### 5.2 *Out-of-Scope* (Dinyatakan sebagai Batasan Masalah & Saran Pengembangan)
| Fitur / Kode FR | Alasan Dikeluarkan dari Scope 1 Semester |
| --- | --- |
| `FR-PROD-02` — Etalase/Kategori Internal Toko | Cukup menggunakan kategori global hierarki agar struktur navigasi dan laporan kategori konsisten. |
| `FR-PROD-08` — Impor Produk Massal CSV/Excel | Nilai akademis tambahan rendah dibandingkan effort validasi multi-varian dan multi-gambar. |
| `FR-SYS-05` — CMS Halaman Statis Dinamis | Cukup diimplementasikan sebagai halaman Blade statis (Tentang Kami, S&K, FAQ). |
| Integrasi API RajaOngkir *Real-time* & *Tracking* Kurir | Berisiko kendala kuota/ketersediaan API eksternal saat demo sidang; diganti tabel `shipping_rates` lokal. |
| Multi-Staf / Karyawan per Toko | Cukup 1 Pemilik Toko per UMKM; skema tabel tetap mudah diperluas di pengembangan berikutnya. |
| Live Chat WebSocket & Live Streaming | Memerlukan infrastruktur *realtime* terpisah di luar fokus operasional e-commerce & pelaporan skripsi. |
| Aplikasi Mobile Native (Android/iOS) | Fokus pada web responsif Laravel 10 yang berjalan baik di desktop maupun ponsel. |
| Akuntansi *Double-Entry*, Pajak PPN/e-Faktur | Di luar cakupan platform e-commerce operasional; digantikan laporan penjualan, estimasi laba kotor, & arus kas saldo. |
| Multi-Bahasa & Multi-Mata Uang | Sistem difokuskan untuk UMKM Indonesia (Bahasa Indonesia & Rupiah/IDR). |

---

## 6. Justifikasi Bobot Kompleksitas untuk Skripsi

Ruang lingkup ini memiliki **kedalaman teknis yang kuat** dan dapat dipertanggungjawabkan di hadapan dosen pembimbing maupun penguji karena mencakup:
1. **Arsitektur Multi-Tenant / Multi-Vendor Sederhana:** Isolasi data ketat antar toko (`store_id` scoping + `Policy`), 4 peran akses, dan moderasi lintas entitas.
2. **Transaksi Terdistribusi dalam Satu Checkout (*Order Splitting*):** 1 pembayaran gabungan (`order_groups`) dipecah menjadi beberapa `orders` independen lengkap dengan *snapshot* data historis.
3. **Konkurensi & Integritas Data:** Penggunaan `DB::transaction()` dan `lockForUpdate()` untuk mencegah *overselling* stok dan inkonsistensi saldo saat banyak permintaan terjadi bersamaan.
4. **Buku Besar (*Ledger*) Stok & Saldo *Escrow*:** Pencatatan *immutable* pada `stock_movements` dan `wallet_transactions`, bukan sekadar menimpa angka kolom.
5. **Otomasi Latar Belakang (*Task Scheduling*):** Pembatalan pesanan kedaluwarsa + pengembalian stok otomatis dan *auto-complete* pesanan terkirim melalui *Laravel Scheduler*.
6. **Analitik Bisnis Multi-Format:** 13 laporan dengan agregasi SQL terpusat (`ReportService`) yang konsisten di 4 format keluaran (Dashboard, Grafik Chart.js, PDF DomPDF, Excel `.xlsx`).

---

## 7. Rencana Pengerjaan Realistis (1 Semester / 16 Minggu)

```mermaid
flowchart LR
    P1["M1-M2: Desain DB, UML & Setup Laravel 10"] --> P2["M3-M4: Auth, RBAC, Toko & Katalog Varian"]
    P2 --> P3["M5-M6: Inventaris, Storefront & Wishlist"]
    P3 --> P4["M7-M8: Cart Multi-Toko, Checkout & Pembayaran"]
    P4 --> P5["M9-M10: Pesanan, Voucher, Ulasan & Escrow"]
    P5 --> P6["M11-M12: 13 Laporan (4 Format) & Audit Log"]
    P6 --> P7["M13-M14: Seeder, Testing & Perbaikan Bug"]
    P7 --> P8["M15-M16: UAT, Bab IV-V & Persiapan Sidang"]
```

| Minggu | Fase | Target Deliverable | Milestone / Cek Progres |
| :-: | --- | --- | --- |
| **M1–M2** | Perancangan & Fondasi | Finalisasi ERD & migrasi MySQL, UML/Use Case, setup Laravel 10 + Breeze + Tailwind/Bootstrap + Enum + Seeder awal. | Skema DB ±26–28 tabel siap, login/register jalan. |
| **M3–M4** | Akses, Toko & Katalog | RBAC & Policy, buku alamat, pengajuan & verifikasi toko, rekening bank, kategori global, CRUD produk + varian/SKU + multi-gambar + moderasi admin. | Toko aktif dapat mengelola katalog produk lengkap. |
| **M5–M6** | Inventaris & Storefront | `InventoryService` (`stock_movements`, opname, low stock alert), beranda dinamis, pencarian, filter multi-kriteria, sorting, detail produk, *wishlist*. | Stok terlacak rapi & katalog publik selesai. |
| **M7–M8** | Transaksi Inti | `CartService` multi-toko, `CheckoutService` (*order splitting*, `shipping_rates`, `lockForUpdate`), pembayaran manual + bukti bayar + verifikasi admin + *scheduler expired*. | Alur belanja *end-to-end* berjalan atomik. |
| **M9–M10** | Operasional & Keuangan | Siklus pesanan, resi, cetak Invoice & Label PDF, *auto-complete*, komplain/retur sederhana, voucher toko/platform, ulasan & rating, `WalletService` (*escrow*, komisi, *withdrawal*), notifikasi in-app. | **Pembekuan Fitur Operasional (*Feature Freeze* M10).** |
| **M11–M12** | Pelaporan (13 Laporan) | `ReportService`, Dashboard KPI Penjual & Admin, 10 grafik Chart.js, ekspor **11 laporan ke PDF & Excel `.xlsx`**, `audit_logs`, pengaturan sistem. | **Pembekuan Scope Total (*Code Freeze* M12).** |
| **M13–M14** | Seeder, Pengujian & Buffer | Seeder data demo realistis (multi-toko, ratusan transaksi 6–12 bulan agar grafik hidup), *Black-box Testing*, PHPUnit Feature Test (stok, *order split*, saldo, laporan), *bug fixing*. | Seluruh pengujian fungsional & angka laporan lulus. |
| **M15–M16** | Evaluasi & Dokumentasi | UAT/SUS responden UMKM & pembeli (jika dipakai), penyusunan screenshot & Bab IV–V, latihan demo sidang. | Aplikasi & naskah skripsi siap sidang. |

> **Aturan *Scope Freeze*:** Setelah **Minggu ke-10**, tidak ada penambahan fitur operasional baru. Setelah **Minggu ke-12**, tidak ada penambahan jenis laporan baru—waktu dialokasikan penuh untuk stabilitas, akurasi data laporan, pengujian, dan penulisan skripsi.

---

## 8. Risiko Jadwal dan Rencana Kontinjensi

| Potensi Hambatan | Dampak | Rencana Kontinjensi |
| --- | :---: | --- |
| **Keterlambatan di modul transaksi multi-toko (M7–M8)** | Tinggi | Sederhanakan tampilan pemilihan kurir menjadi 1 dropdown tarif per toko dari `shipping_rates`; tetap pertahankan *order splitting* dan `lockForUpdate`. |
| **Terlalu banyak variasi UI laporan memakan waktu (M11–M12)** | Sedang | Buat **1 *layout template* Blade PDF bersama** dan **1 *base class* Excel export** yang dipakai ulang untuk seluruh 11 laporan ekspor. |
| **Komplain/retur memperlambat M10** | Sedang | Batasi alur komplain menjadi 1 putaran (*pembeli ajukan → penjual tanggapi → admin putuskan selesai atau refund*), tanpa percakapan panjang berbalas-balas. |
| **Grafik terlihat kosong saat demo sidang** | Sedang | Wajib siapkan *Database Seeder* historis 6–12 bulan ke belakang dengan minimal 5 toko UMKM, 40+ produk, dan 150–300 transaksi realistis. |

---

## 9. Kriteria Selesai (*Definition of Done* Skripsi v1.0)

Aplikasi TokoKita dinyatakan selesai dan siap diujikan pada sidang skripsi apabila:
1. Seluruh **12 modul *In-Scope*** pada Bagian 3 berjalan tanpa *error* fatal pada skenario valid maupun tidak valid.
2. Seluruh **13 jenis laporan** pada Bagian 4 menampilkan data akurat (teruji cocok dengan hitungan SQL mentah) sesuai masing-masing format: **Dashboard, Grafik, Cetak/PDF, dan Excel (`.xlsx`)**.
3. Pengujian otomatis (*PHPUnit Feature Test*) lulus untuk alur kritis: pemecahan keranjang multi-toko, pengurangan/pengembalian stok atomik, pembatasan otorisasi lintas toko, pelepasan saldo *escrow*, dan pencairan dana.
4. Aplikasi dapat diinstal ulang dan didemonstrasikan secara **100% lokal (offline)** di XAMPP melalui perintah standar `migrate --seed`.

---

*Dokumen selanjutnya yang disarankan: `docs/03-desain-database.md` (ERD Mermaid, kamus data lengkap ±26–28 tabel MySQL InnoDB, tipe kolom, relasi, dan strategi indeks).*
