# Deskripsi dan Analisis Kebutuhan Sistem — TokoKita

**Versi Dokumen:** 1.0  
**Tanggal:** 23 Desember 2026  
**Nama Aplikasi:** TokoKita  
**Jenis Sistem:** Platform E-Commerce Multi-Toko (Marketplace) untuk UMKM  
**Teknologi Utama:** Laravel 10 (PHP 8.1+) & MySQL 8.0 / MariaDB  
**Konteks Proyek:** Tugas Akhir / Skripsi  

---

## 1. Pendahuluan

### 1.1 Tujuan Dokumen
Dokumen ini berisi analisis kebutuhan sistem secara menyeluruh untuk pengembangan aplikasi web **TokoKita**. Dokumen ini menjadi acuan utama bagi tahap perancangan basis data (ERD), pemodelan sistem (UML/Use Case/Activity/Sequence Diagram), perancangan antarmuka (UI/UX), implementasi kode dengan Laravel 10 dan MySQL, serta pengujian perangkat lunak (Black-box Testing, UAT, dan evaluasi kelayakan).

### 1.2 Latar Belakang Masalah
Pelaku Usaha Mikro, Kecil, dan Menengah (UMKM) menghadapi sejumlah kendala dalam mengelola penjualan dan operasional bisnis secara konvensional, antara lain:
1. **Jangkauan pasar terbatas:** Penjualan yang hanya mengandalkan toko fisik atau media sosial membuat produk sulit ditemukan oleh pembeli baru secara terstruktur.
2. **Pengelolaan katalog dan stok kurang akurat:** Pencatatan stok manual rawan menyebabkan selisih jumlah barang, *overselling*, dan keterlambatan mengetahui produk yang hampir habis.
3. **Proses pemesanan dan pembayaran terpecah:** Pesanan masuk melalui pesan singkat (chat), verifikasi transfer dilakukan manual tanpa jejak audit yang jelas, dan riwayat pesanan sulit ditelusuri kembali.
4. **Minimnya laporan kinerja bisnis:** Pemilik UMKM kesulitan mengetahui omzet bersih, produk terlaris, tren penjualan harian/bulanan, performa kategori, serta arus kas saldo toko secara cepat dan akurat untuk pengambilan keputusan.

### 1.3 Gambaran Umum Sistem
**TokoKita** adalah platform e-commerce berbasis web dengan model **multi-toko (*multi-vendor marketplace*)** yang memungkinkan banyak pemilik UMKM membuka toko online masing-masing di dalam satu ekosistem terpadu. Pembeli umum dapat menjelajahi produk dari berbagai toko, melakukan transaksi dalam satu alur *checkout*, dan melacak status pesanan hingga selesai.

Dari sisi operasional, TokoKita menyediakan pengelolaan toko secara lengkap—mulai dari profil toko, manajemen produk dan varian, mutasi stok, promo/voucher, pemrosesan pesanan dan pengiriman, pengelolaan pembayaran serta saldo toko (*escrow* sederhana), hingga modul **pelaporan dan analitik bisnis** dalam bentuk grafik dan berkas ekspor (PDF/Excel/CSV).

### 1.4 Tujuan dan Manfaat Sistem
| Pemangku Kepentingan | Manfaat Utama |
| --- | --- |
| **Pemilik UMKM (Penjual)** | Memiliki toko online siap pakai, mengelola katalog/stok/pesanan secara terstruktur, menerima pembayaran terdokumentasi, serta memantau performa bisnis melalui laporan otomatis. |
| **Pembeli Umum (Customer)** | Menemukan produk UMKM lokal dengan mudah melalui fitur pencarian dan filter, bertransaksi dengan aman, memantau pengiriman, dan memberikan ulasan produk. |
| **Pengelola Platform (Admin)** | Mengawasi kualitas toko dan produk melalui moderasi, mengelola kategori dan konfigurasi platform, memantau transaksi serta pencairan dana, dan mengevaluasi pertumbuhan ekosistem UMKM. |
| **Peneliti / Pengembang** | Menerapkan arsitektur MVC modern Laravel 10 dan basis data relasional MySQL dengan integritas transaksi tinggi untuk kebutuhan studi akademik skripsi. |

---

## 2. Ruang Lingkup, Batasan, dan Asumsi

### 2.1 Ruang Lingkup (*In-Scope*)
1. Manajemen akun pengguna dengan autentikasi berbasis sesi web, verifikasi email (opsional lokal), reset kata sandi, dan kontrol akses berbasis peran (RBAC).
2. Pendaftaran dan verifikasi pembukaan toko UMKM oleh Administrator.
3. Manajemen katalog multi-level (kategori global, kategori toko), produk dengan varian (SKU), multi-gambar, atribut harga, berat, diskon, dan status aktif.
4. Manajemen inventaris lengkap: stok otomatis berkurang/kembali sesuai transaksi, penyesuaian stok manual (*stock opname*), riwayat mutasi stok, dan peringatan stok menipis.
5. Eksplorasi produk di halaman depan (*storefront*), pencarian, filter, pengurutan, *wishlist*, dan halaman profil toko.
6. Keranjang belanja multi-toko yang otomatis memecah transaksi per toko saat *checkout*.
7. Manajemen pembayaran: dukungan **transfer bank manual dengan unggah bukti bayar** sebagai metode utama yang stabil untuk pengujian skripsi, serta arsitektur terbuka untuk integrasi **Payment Gateway Sandbox** (mis. Midtrans Snap).
8. Manajemen pesanan dan pengiriman: pemrosesan pesanan, cetak invoice/label pengiriman, pencatatan kurir & resi, pelacakan status, konfirmasi penerimaan, pembatalan, dan pengajuan komplain/retur sederhana.
9. Manajemen promosi: kode voucher tingkat toko dan tingkat platform.
10. Ulasan dan rating terverifikasi (hanya untuk pembeli yang telah menyelesaikan pesanan) beserta balasan penjual.
11. Manajemen keuangan toko (*ledger* saldo, komisi platform opsional, pengajuan pencairan dana/*withdrawal*, dan bukti transfer dari admin).
12. Dashboard KPI dan berbagai laporan operasional & finansial untuk Penjual maupun Admin dengan ekspor PDF dan Excel/CSV.
13. Notifikasi dalam aplikasi (*database notification*) dan log aktivitas (*audit log*) untuk transaksi/aksi penting.
14. Moderasi konten (toko, produk, ulasan), penanganan sengketa, dan pengaturan konfigurasi platform.

### 2.2 Batasan Sistem (*Out-of-Scope*)
Agar ruang lingkup skripsi tetap fokus, terukur, dan selesai tepat waktu, hal-hal berikut tidak termasuk dalam pengembangan inti:
1. Aplikasi mobile native (Android/iOS); sistem diakses melalui browser web dengan desain responsif.
2. Integrasi pelacakan ekspedisi *real-time* berbayar penuh dan penjemputan kurir otomatis (nomor resi dan status pengiriman dikelola oleh penjual; kalkulasi ongkir mendukung tarif zona/flat per kg dan dapat diperluas ke API eksternal seperti RajaOngkir).
3. Perhitungan perpajakan resmi (PPN kompleks, e-Faktur) dan akuntansi *double-entry* penuh (sistem berfokus pada laporan operasional penjualan, stok, dan arus kas saldo toko).
4. Fitur *live streaming* jualan dan *realtime chat* berbasis infrastruktur WebSocket skala besar (komunikasi didukung melalui notifikasi, catatan pesanan, dan balasan ulasan/komplain; fitur pesan teks sederhana bersifat opsional).
5. Dukungan multi-mata uang dan multi-bahasa; sistem menggunakan mata uang **Rupiah (IDR)** dan antarmuka **Bahasa Indonesia**.

### 2.3 Asumsi dan Ketergantungan
- **Lingkungan pengembangan:** XAMPP (Apache, PHP >= 8.1, MySQL 8.0 / MariaDB 10.4+), Composer, dan Node.js/NPM untuk kompilasi aset frontend.
- **Zona waktu aplikasi:** Default `Asia/Jakarta` (WIB) atau dapat disesuaikan ke `Asia/Makassar` (WITA) / `Asia/Jayapura` (WIT) melalui konfigurasi `.env`.
- **Ketergantungan pihak ketiga (opsional):** Layanan email SMTP (mis. Mailtrap/Gmail SMTP untuk pengujian lokal) dan Sandbox Payment Gateway jika fitur pembayaran otomatis diaktifkan.

---

## 3. Aktor Pengguna dan Matriks Hak Akses (RBAC)

### 3.1 Definisi Aktor
1. **Pengunjung (*Guest*):** Pengguna belum login yang dapat menelusuri beranda, mencari produk, melihat detail produk dan toko, serta mendaftar akun.
2. **Pembeli (*Customer*):** Pengguna terdaftar yang dapat berbelanja, mengelola alamat, melakukan pembayaran, melacak pesanan, mengajukan komplain/pembatalan, menggunakan voucher, mengelola *wishlist*, dan menulis ulasan.
3. **Pemilik Toko / Penjual (*Seller*):** Pengguna terdaftar yang telah membuka toko UMKM dan disetujui Admin. Selain seluruh kemampuan Pembeli (untuk membeli dari toko lain bila diinginkan), Penjual dapat mengelola toko sendiri, produk, varian, stok, voucher toko, pesanan masuk, saldo/pencairan dana, ulasan toko, dan laporan bisnis toko.
4. **Administrator Platform (*Super Admin*):** Pengelola sistem TokoKita yang berwenang memverifikasi toko, mengelola kategori global, memoderasi produk/ulasan, memverifikasi pembayaran manual & pencairan dana, mengelola voucher platform, menyelesaikan sengketa, mengatur parameter sistem, serta melihat laporan lintas toko dan audit log.

> **Catatan Pengembangan Lanjutan:** Pada rilis awal (skripsi), satu toko dimiliki dan dikelola oleh satu akun **Pemilik Toko**. Struktur tabel relasi pengguna–toko tetap dirancang agar mudah diperluas ke peran **Staf Toko** (kasir/admin gudang) di masa mendatang.

### 3.2 Matriks Hak Akses Modul
Keterangan: **C** = Create, **R** = Read, **U** = Update, **D** = Delete/Nonaktifkan, **A** = Approve/Verify/Moderasi, **—** = Tidak memiliki akses.

| Modul / Fitur | Pengunjung | Pembeli | Penjual (Toko Sendiri) | Admin Platform |
| --- | :---: | :---: | :---: | :---: |
| Beranda, Katalog & Profil Toko | R | R | R | R |
| Registrasi & Login | C | R/U | R/U | R/U |
| Profil Akun & Buku Alamat | — | C/R/U/D | C/R/U/D | R/U |
| Wishlist | — | C/R/D | C/R/D | — |
| Keranjang & Checkout | — | C/R/U/D | C/R/U/D (toko lain) | — |
| Pendaftaran Toko UMKM | — | C | R/U | R/A |
| Kategori Global | R | R | R | C/R/U/D |
| Produk & Varian | R (aktif) | R (aktif) | C/R/U/D | R/A/D |
| Inventaris & Mutasi Stok | — | — | C/R/U | R |
| Pesanan & Pengiriman | — | C/R (milik sendiri) | R/U (pesanan masuk) | R/A (sengketa) |
| Pembayaran (Unggah Bukti) | — | C/R | R (status lunas) | R/A (verifikasi) |
| Voucher Toko | — | R (pakai) | C/R/U/D | R/D |
| Voucher Platform | — | R (pakai) | — | C/R/U/D |
| Ulasan & Rating | R | C/R/U (pesanan selesai) | R/C (balasan) | R/D (moderasi) |
| Komplain / Retur | — | C/R | R/U (tanggapi) | R/A (keputusan) |
| Saldo Toko & Pencairan Dana | — | — | C/R (ajukan) | R/A (proses) |
| Laporan Toko (UMKM) | — | — | R & Ekspor | R |
| Laporan Platform & GMV | — | — | — | R & Ekspor |
| Pengaturan Sistem & Banner | — | — | — | C/R/U/D |
| Manajemen Pengguna & Audit Log | — | — | — | R/U (suspend) |

---

## 4. Arsitektur Konseptual dan Alur Bisnis Utama

### 4.1 Konsep Multi-Toko dan Pemecahan Pesanan (*Order Splitting*)
Dalam satu sesi belanja, Pembeli dapat memasukkan produk dari beberapa toko UMKM sekaligus ke dalam keranjang. Saat *checkout*:
1. Sistem membuat **1 entitas Grup Transaksi (`order_groups`)** sebagai payung pembayaran tunggal (termasuk potongan voucher platform jika ada).
2. Sistem memecah item berdasarkan `store_id` menjadi **1 atau lebih Pesanan Toko (`orders`)** dengan nomor invoice unik masing-masing (mis. `INV-20261223-A001`), ongkos kirim per toko, serta kode voucher toko masing-masing.
3. Pembayaran dilakukan satu kali berdasarkan total `order_groups`. Setelah terverifikasi lunas, masing-masing toko memproses pesanan miliknya secara independen tanpa saling memengaruhi status pengiriman toko lain.

```mermaid
flowchart LR
    A["Pembeli memilih produk dari Toko A dan Toko B"] --> B["Keranjang Belanja Multi-Toko"]
    B --> C["Checkout: Validasi stok, ongkir per toko, dan voucher"]
    C --> D["1 Order Group / Tagihan Pembayaran Gabungan"]
    D --> E["Pesanan Toko A (Invoice A)"]
    D --> F["Pesanan Toko B (Invoice B)"]
    E --> G["Verifikasi Pembayaran"]
    F --> G
    G --> H["Toko A Proses, Kemas, dan Kirim"]
    G --> I["Toko B Proses, Kemas, dan Kirim"]
    H --> J["Selesai -> Dana masuk Saldo Toko A"]
    I --> K["Selesai -> Dana masuk Saldo Toko B"]
```

### 4.2 Siklus Hidup Toko (*Store Lifecycle*)
```mermaid
stateDiagram-v2
    [*] --> pending: Pembeli ajukan buka toko
    pending --> active: Admin menyetujui
    pending --> rejected: Admin menolak (dengan alasan)
    rejected --> pending: Penjual perbaiki & ajukan ulang
    active --> suspended: Admin menonaktifkan (pelanggaran)
    suspended --> active: Admin mengaktifkan kembali
```

### 4.3 Siklus Hidup Pesanan (*Order Lifecycle*)
```mermaid
stateDiagram-v2
    [*] --> menunggu_pembayaran: Checkout berhasil
    menunggu_pembayaran --> menunggu_verifikasi: Pembeli unggah bukti bayar
    menunggu_pembayaran --> dibatalkan: Dibatalkan pembeli / Kedaluwarsa
    menunggu_verifikasi --> diproses: Pembayaran valid / Terkonfirmasi
    menunggu_verifikasi --> menunggu_pembayaran: Bukti bayar ditolak (minta ulang)
    diproses --> dikemas: Penjual menerima & menyiapkan barang
    diproses --> dibatalkan: Penjual menolak (stok kosong/alasan jelas)
    dikemas --> dikirim: Penjual input kurir & nomor resi
    dikirim --> selesai: Pembeli konfirmasi terima / Auto-complete
    dikirim --> komplain: Pembeli ajukan retur/komplain
    komplain --> selesai: Sengketa selesai (dana diteruskan ke penjual)
    komplain --> dikembalikan: Sengketa selesai (refund ke pembeli)
    selesai --> [*]
    dibatalkan --> [*]
    dikembalikan --> [*]
```

### 4.4 Siklus Hidup Pembayaran dan Dana Toko (*Escrow* Sederhana)
```mermaid
stateDiagram-v2
    [*] --> unpaid: Tagihan dibuat
    unpaid --> pending: Bukti transfer diunggah / Snap dibuat
    unpaid --> expired: Lewat batas waktu bayar
    pending --> paid: Admin memverifikasi / Callback gateway sukses
    pending --> unpaid: Bukti ditolak
    paid --> held_escrow: Dana ditahan platform
    held_escrow --> released_to_seller: Pesanan selesai (dipotong komisi opsional)
    held_escrow --> refunded: Pesanan dibatalkan / retur disetujui
```

---

## 5. Kebutuhan Fungsional (*Functional Requirements*)

Penentuan prioritas menggunakan metode **MoSCoW**:
- **Must (M):** Wajib ada pada rilis utama skripsi (MVP operasional lengkap).
- **Should (S):** Sangat disarankan ada untuk kelengkapan nilai bisnis dan analitik.
- **Could (C):** Opsional / pengembangan nilai tambah apabila jadwal mencukupi.

### 5.1 Modul Autentikasi, Otorisasi, dan Profil (`FR-AUTH`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-AUTH-01` | Sistem memungkinkan pengunjung mendaftar akun baru menggunakan nama, email unik, nomor telepon, dan kata sandi dengan validasi kekuatan minimal. | M | Pengunjung |
| `FR-AUTH-02` | Sistem memungkinkan pengguna masuk (*login*) dan keluar (*logout*) dengan proteksi sesi serta opsi *remember me*. | M | Semua |
| `FR-AUTH-03` | Sistem menyediakan fitur lupa kata sandi (*reset password*) melalui tautan email bertoken dengan masa kedaluwarsa. | S | Semua |
| `FR-AUTH-04` | Sistem memungkinkan pengguna memperbarui profil pribadi (nama, foto profil, nomor telepon, ubah kata sandi). | M | Pembeli, Penjual, Admin |
| `FR-AUTH-05` | Sistem memungkinkan pembeli mengelola banyak alamat pengiriman (tambah, ubah, hapus, tandai alamat utama) lengkap dengan provinsi, kota/kabupaten, kecamatan, kode pos, dan catatan. | M | Pembeli |
| `FR-AUTH-06` | Sistem menerapkan otorisasi berbasis peran (RBAC) dan kepemilikan data (*Policy*) sehingga penjual hanya dapat mengakses data tokonya sendiri. | M | Sistem |

### 5.2 Modul Manajemen Toko UMKM (`FR-STORE`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-STORE-01` | Pembeli dapat mengajukan pembukaan toko UMKM dengan mengisi nama toko, slug unik, deskripsi, kategori usaha, alamat asal pengiriman, nomor kontak, logo/banner, serta data verifikasi singkat (opsional KTP/NIB). | M | Pembeli |
| `FR-STORE-02` | Admin dapat meninjau pengajuan toko, menyetujui (*approve*), atau menolak (*reject*) disertai catatan alasan. | M | Admin |
| `FR-STORE-03` | Penjual dapat memperbarui informasi toko (deskripsi, logo, banner, alamat gudang/pengiriman, jam operasional, status buka/libur sementara). | M | Penjual |
| `FR-STORE-04` | Penjual dapat mengelola daftar rekening bank toko untuk keperluan pencairan dana penjualan. | M | Penjual |
| `FR-STORE-05` | Admin dapat menangguhkan (*suspend*) dan mengaktifkan kembali toko yang melanggar ketentuan platform. | M | Admin |
| `FR-STORE-06` | Pengunjung/Pembeli dapat melihat halaman profil publik toko berisi informasi toko, rating rata-rata, jumlah produk, jumlah terjual, dan daftar produk aktif toko. | M | Semua |

### 5.3 Modul Katalog, Kategori, dan Produk (`FR-PROD`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-PROD-01` | Admin dapat mengelola kategori produk global (hierarki induk–subkategori, nama, slug, ikon/gambar, status aktif). | M | Admin |
| `FR-PROD-02` | Penjual dapat mengelola kategori/etalase internal toko untuk mengelompokkan produk di halaman tokonya. | S | Penjual |
| `FR-PROD-03` | Penjual dapat menambah, mengubah, mengarsipkan, mengaktifkan/menonaktifkan, dan menghapus (soft delete) produk dengan atribut: nama, slug, deskripsi, kategori, berat (gram), dimensi opsional, harga dasar, harga coret/diskon, kondisi (baru/bekas), dan minimal pembelian. | M | Penjual |
| `FR-PROD-04` | Penjual dapat mengelola multi-gambar produk (unggah, hapus, atur urutan, pilih gambar utama/thumbnail). | M | Penjual |
| `FR-PROD-05` | Penjual dapat mendefinisikan **varian produk** (mis. ukuran, warna, rasa) dengan kode SKU unik, harga berbeda per varian, berat, dan stok terpisah. | M | Penjual |
| `FR-PROD-06` | Sistem mendukung pencarian, penyaringan status (aktif, draf, stok habis, diarsipkan), dan manajemen massal sederhana di halaman daftar produk penjual. | M | Penjual |
| `FR-PROD-07` | Admin dapat memoderasi produk (melihat seluruh produk, menurunkan/*takedown* produk yang melanggar aturan beserta alasan). | M | Admin |
| `FR-PROD-08` | Penjual dapat mengimpor daftar produk massal menggunakan templat berkas CSV/Excel. | C | Penjual |

### 5.4 Modul Inventaris dan Pergerakan Stok (`FR-INV`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-INV-01` | Sistem otomatis mengurangi stok produk/varian secara atomik saat pesanan berhasil dibuat (*checkout*) guna mencegah *overselling*. | M | Sistem |
| `FR-INV-02` | Sistem otomatis mengembalikan stok produk/varian ketika pesanan dibatalkan, ditolak penjual, atau kedaluwarsa belum dibayar. | M | Sistem |
| `FR-INV-03` | Penjual dapat melakukan penambahan stok masuk (*stock in*), pengurangan karena rusak/hilang, dan penyesuaian stok manual (*stock opname*) dengan catatan alasan wajib. | M | Penjual |
| `FR-INV-04` | Sistem mencatat setiap perubahan stok ke dalam log **riwayat mutasi stok** (`stock_movements`: stok awal, jumlah perubahan, stok akhir, tipe transaksi, referensi invoice, pelaku, waktu). | M | Sistem |
| `FR-INV-05` | Penjual dapat menetapkan batas minimum stok (*low stock threshold*) per produk/varian; sistem menampilkan peringatan stok menipis di dashboard penjual. | M | Penjual |

### 5.5 Modul Eksplorasi, Pencarian, dan Wishlist (`FR-CAT`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-CAT-01` | Beranda menampilkan banner promosi, daftar kategori unggulan, produk terbaru, produk terlaris, dan toko UMKM pilihan. | M | Semua |
| `FR-CAT-02` | Pengguna dapat mencari produk maupun toko berdasarkan kata kunci. | M | Semua |
| `FR-CAT-03` | Pengguna dapat memfilter daftar produk berdasarkan kategori, rentang harga, lokasi kota/provinsi toko, rating minimum, dan ketersediaan stok. | M | Semua |
| `FR-CAT-04` | Pengguna dapat mengurutkan hasil produk berdasarkan relevansi, terbaru, terlaris, harga terendah, harga tertinggi, dan rating tertinggi. | M | Semua |
| `FR-CAT-05` | Halaman detail produk menampilkan galeri gambar, pilihan varian dengan pembaruan harga & stok dinamis, deskripsi, estimasi berat, informasi toko, dan ulasan pembeli. | M | Semua |
| `FR-CAT-06` | Pembeli dapat menyimpan dan menghapus produk dari daftar favorit (*wishlist*). | S | Pembeli |

### 5.6 Modul Keranjang Belanja dan Checkout (`FR-CART`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-CART-01` | Pembeli dapat menambah produk/varian ke keranjang, mengubah kuantitas, menghapus item, dan memilih item tertentu untuk di-*checkout*. | M | Pembeli |
| `FR-CART-02` | Sistem mengelompokkan item di keranjang berdasarkan toko asal dan memvalidasi stok terkini serta status aktif produk/toko sebelum *checkout*. | M | Sistem |
| `FR-CART-03` | Saat *checkout*, pembeli memilih alamat pengiriman, metode/layanan pengiriman per toko, catatan untuk penjual, serta menerapkan kode voucher toko dan/atau voucher platform. | M | Pembeli |
| `FR-CART-04` | Sistem menghitung rincian biaya secara server-side: subtotal per toko, berat total, ongkos kirim per toko (berbasis zona/berat atau tarif flat yang dikonfigurasi), diskon voucher, dan total akhir pembayaran. | M | Sistem |
| `FR-CART-05` | Sistem membuat satu `order_groups` dan memecahnya menjadi satu `orders` per toko, menyimpan *snapshot* harga, nama produk, varian, dan alamat pengiriman agar riwayat tetap utuh meski data master berubah. | M | Sistem |

### 5.7 Modul Pembayaran dan Verifikasi (`FR-PAY`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-PAY-01` | Sistem menyediakan metode pembayaran **Transfer Bank Manual** ke rekening resmi platform TokoKita dengan nomor tagihan dan batas waktu pembayaran (mis. 24 jam). | M | Pembeli, Sistem |
| `FR-PAY-02` | Pembeli dapat mengunggah bukti pembayaran (gambar/PDF tervalidasi), nominal transfer, nama bank pengirim, dan waktu transfer. | M | Pembeli |
| `FR-PAY-03` | Admin dapat memverifikasi bukti pembayaran (terima → seluruh pesanan pada grup berubah menjadi `diproses`, atau tolak disertai alasan agar pembeli dapat mengunggah ulang). | M | Admin |
| `FR-PAY-04` | Sistem otomatis membatalkan tagihan yang melewati batas waktu pembayaran (*expired*) melalui perintah terjadwal (*Laravel Scheduler*) dan mengembalikan stok. | M | Sistem |
| `FR-PAY-05` | Sistem dirancang dengan *abstraction layer* (`PaymentService`) agar dapat diintegrasikan dengan **Payment Gateway Sandbox** (mis. Midtrans Snap) beserta penanganan *webhook/callback* secara idempoten. | C | Pembeli, Sistem |
| `FR-PAY-06` | Sistem mencatat riwayat pengembalian dana (*refund*) ketika pesanan yang sudah dibayar dibatalkan atau klaim retur disetujui. | S | Admin, Sistem |

### 5.8 Modul Manajemen Pesanan, Pengiriman, dan Komplain (`FR-ORD`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-ORD-01` | Pembeli dapat melihat daftar pesanan dengan filter status (semua, menunggu bayar, diproses, dikirim, selesai, dibatalkan, komplain) serta melihat detail dan lini masa status pesanan. | M | Pembeli |
| `FR-ORD-02` | Penjual dapat melihat pesanan masuk per status, menerima pesanan untuk dikemas, atau menolak pesanan sebelum dikirim (dengan alasan wajib dan pengembalian stok + penandaan *refund*). | M | Penjual |
| `FR-ORD-03` | Penjual dapat mencetak **Invoice** dan **Label Pengiriman** dalam format ramah cetak / PDF. | M | Penjual |
| `FR-ORD-04` | Penjual dapat memperbarui status menjadi `dikirim` dengan mengisi nama kurir/ekspedisi dan nomor resi pengiriman. | M | Penjual |
| `FR-ORD-05` | Pembeli dapat mengonfirmasi **Pesanan Diterima** untuk mengubah status menjadi `selesai`, yang sekaligus memicu pelepasan dana ke saldo toko. | M | Pembeli |
| `FR-ORD-06` | Sistem dapat menyelesaikan pesanan secara otomatis (*auto-complete*) setelah X hari (dikonfigurasi admin, mis. 7 hari) sejak status `dikirim` bila tidak ada komplain. | S | Sistem |
| `FR-ORD-07` | Pembeli dapat mengajukan pembatalan sebelum pesanan berstatus `dikemas`/`dikirim`. | M | Pembeli |
| `FR-ORD-08` | Pembeli dapat mengajukan **komplain/retur** pada pesanan berstatus `dikirim` atau masa garansi selesai singkat dengan mengunggah bukti foto dan alasan; penjual dapat menanggapi dan admin dapat mengambil keputusan akhir (teruskan dana atau *refund*). | S | Pembeli, Penjual, Admin |
| `FR-ORD-09` | Pembeli dapat mengunduh invoice resmi pesanan berformat PDF. | S | Pembeli |

### 5.9 Modul Promosi dan Voucher (`FR-PRO`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-PRO-01` | Penjual dapat membuat dan mengelola voucher khusus tokonya (kode unik, jenis diskon persentase/nominal tetap, batas maksimal potongan, minimal belanja, kuota total, kuota per pengguna, masa berlaku, status aktif). | S | Penjual |
| `FR-PRO-02` | Admin dapat membuat dan mengelola voucher tingkat platform yang berlaku lintas toko dengan aturan serupa. | S | Admin |
| `FR-PRO-03` | Sistem memvalidasi seluruh ketentuan voucher saat *checkout* dan mencatat pemakaian voucher agar kuota tidak terlampaui. | S | Sistem |
| `FR-PRO-04` | Admin dapat mengelola banner promosi halaman beranda (gambar, tautan, urutan tampil, periode aktif). | S | Admin |

### 5.10 Modul Ulasan dan Rating (`FR-REV`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-REV-01` | Pembeli hanya dapat memberikan rating (bintang 1–5) dan ulasan teks (opsional unggah foto) pada item produk dari pesanan yang berstatus `selesai`. | M | Pembeli |
| `FR-REV-02` | Sistem otomatis menghitung dan memperbarui rata-rata rating serta jumlah ulasan pada produk dan toko. | M | Sistem |
| `FR-REV-03` | Penjual dapat memberikan satu balasan resmi pada setiap ulasan produk di tokonya. | S | Penjual |
| `FR-REV-04` | Admin dapat menyembunyikan atau menghapus ulasan yang mengandung spam atau konten tidak pantas. | S | Admin |

### 5.11 Modul Keuangan Toko, Saldo, dan Pencairan Dana (`FR-FIN`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-FIN-01` | Setiap toko memiliki dompet/saldo tercatat berbasis **buku besar mutasi saldo (`wallet_transactions`)**: saldo tertahan (*escrow*), saldo tersedia (*available*), kredit penjualan bersih (setelah potongan komisi platform bila aktif), dan debit pencairan dana. | M | Sistem, Penjual |
| `FR-FIN-02` | Sistem otomatis mengkreditkan dana ke saldo tersedia toko saat pesanan mencapai status `selesai`. | M | Sistem |
| `FR-FIN-03` | Penjual dapat mengajukan permohonan pencairan dana (*withdrawal*) ke rekening bank terdaftar dengan validasi saldo mencukupi dan nominal minimum penarikan. | M | Penjual |
| `FR-FIN-04` | Admin dapat meninjau pengajuan pencairan dana, menyetujui dan mengunggah bukti transfer pencairan, atau menolak (dengan mengembalikan saldo yang di-*hold*). | M | Admin |
| `FR-FIN-05` | Penjual dapat melihat riwayat mutasi saldo dan status seluruh pengajuan pencairan dana. | M | Penjual |

### 5.12 Modul Dashboard dan Pelaporan Bisnis (`FR-REP`)
Modul ini merupakan **fitur unggulan** untuk membantu pemilik UMKM maupun admin memantau kinerja bisnis berbasis data. Seluruh laporan mendukung **filter rentang tanggal** (hari ini, 7 hari, 30 hari, bulan tertentu, atau rentang kustom), tampilan visual (grafik/tabel), serta **ekspor ke PDF dan Excel/CSV**.

#### A. Dashboard & Laporan Pemilik UMKM (Penjual)
| Kode | Laporan / Widget | Metrik & Isi Utama | Prioritas |
| --- | --- | --- | :---: |
| `FR-REP-01` | **Dashboard KPI Toko** | Omzet kotor, omzet bersih (setelah diskon & komisi), total pesanan, pesanan perlu diproses, nilai rata-rata pesanan (AOV), stok menipis, saldo tersedia vs tertahan, dan grafik tren penjualan. | M |
| `FR-REP-02` | **Laporan Penjualan** | Ringkasan penjualan harian, mingguan, bulanan, dan tahunan; daftar transaksi per invoice, status pesanan, ongkir, diskon voucher toko, komisi platform, dan pendapatan bersih. | M |
| `FR-REP-03` | **Laporan Produk Terlaris & Performa Kategori** | Peringkat produk berdasarkan kuantitas terjual dan kontribusi omzet, produk kurang laku (*slow-moving*), serta distribusi penjualan per kategori. | M |
| `FR-REP-04` | **Laporan Inventaris & Mutasi Stok** | Posisi stok terkini seluruh produk/varian, nilai aset inventaris (opsional bila harga modal diisi), daftar stok menipis/habis, dan riwayat mutasi stok per periode. | M |
| `FR-REP-05` | **Laporan Pelanggan Toko** | Daftar pembeli berdasarkan total belanja/frekuensi transaksi, jumlah pelanggan baru vs pelanggan berulang (*repeat buyer*). | S |
| `FR-REP-06` | **Laporan Keuangan, Komisi & Pencairan** | Arus kas saldo toko (dana masuk, potongan komisi, dana ditarik, saldo akhir), rekap *withdrawal* beserta status dan bukti transfer. | M |
| `FR-REP-07` | **Laporan Performa Pembatalan & Komplain** | Tingkat pembatalan pesanan (*cancellation rate*), alasan pembatalan terbanyak, serta rekap retur/komplain. | S |
| `FR-REP-08` | **Laporan Efektivitas Voucher Toko** | Jumlah pemakaian per kode voucher, total diskon yang diberikan, dan total nilai transaksi yang dihasilkan. | C |
| `FR-REP-09` | **Ekspor Laporan Toko** | Ekspor seluruh laporan utama ke format **PDF** (siap cetak dengan kop toko & periode) dan **Excel/CSV** untuk olah lanjut. | M |

#### B. Dashboard & Laporan Administrator Platform
| Kode | Laporan / Widget | Metrik & Isi Utama | Prioritas |
| --- | --- | --- | :---: |
| `FR-REP-10` | **Dashboard Admin Platform** | Total GMV (*Gross Merchandise Value*), total komisi platform, jumlah toko aktif & menunggu verifikasi, pembayaran menunggu verifikasi, permintaan pencairan tertunda, total pengguna, dan grafik transaksi lintas toko. | M |
| `FR-REP-11` | **Laporan Pertumbuhan UMKM & Peringkat Toko** | Pertumbuhan toko baru per bulan, daftar toko dengan GMV tertinggi, jumlah pesanan per toko, dan rata-rata rating toko. | M |
| `FR-REP-12` | **Laporan Transaksi & Pendapatan Komisi** | Rekap seluruh pembayaran masuk/gagal/refund, rincian `order_groups`, dan pendapatan komisi platform per toko maupun per periode. | M |
| `FR-REP-13` | **Laporan Pencairan Dana Platform** | Rekap seluruh pengajuan *withdrawal* (pending, disetujui, ditolak) untuk kebutuhan rekonsiliasi keuangan admin. | M |
| `FR-REP-14` | **Ekspor Laporan Platform** | Ekspor laporan GMV, komisi, toko, dan pencairan dana ke format **PDF** dan **Excel/CSV**. | S |

> **Catatan Laba Kotor (Opsional):** Jika atribut opsional `harga_modal` (`cost_price`) ditambahkan pada tabel produk/varian, Laporan Penjualan Toko juga dapat menampilkan estimasi **Laba Kotor** (`harga_jual - harga_modal - diskon_toko - komisi`) yang sangat bernilai bagi UMKM.

### 5.13 Modul Notifikasi, Pengaturan, dan Audit (`FR-SYS`)
| Kode | Kebutuhan Fungsional | Prioritas | Aktor |
| --- | --- | :---: | --- |
| `FR-SYS-01` | Sistem mengirim notifikasi dalam aplikasi (*database notification*) untuk peristiwa penting: pesanan baru, bukti bayar diunggah, pembayaran terverifikasi/ditolak, pesanan dikirim/selesai, stok menipis, toko disetujui/ditolak, dan status pencairan dana. | M | Semua |
| `FR-SYS-02` | Sistem dapat mengirim notifikasi email untuk peristiwa kritikal (verifikasi/reset password, pesanan lunas, status toko) bila konfigurasi SMTP aktif. | C | Sistem |
| `FR-SYS-03` | Admin dapat mengelola pengaturan global platform: nama aplikasi, logo, kontak dukungan, rekening bank tujuan transfer, persentase komisi platform default, batas waktu pembayaran, hari *auto-complete*, minimal pencairan dana, dan aturan ongkos kirim default. | M | Admin |
| `FR-SYS-04` | Sistem mencatat log aktivitas penting (*audit log*: aktor, aksi, target entitas, perubahan ringkas, IP address, timestamp) untuk verifikasi pembayaran, perubahan status toko, moderasi produk, dan pencairan dana. | S | Admin, Sistem |
| `FR-SYS-05` | Admin dapat mengelola halaman informasi statis sederhana (Tentang Kami, Syarat & Ketentuan, Kebijakan Privasi, Bantuan/FAQ). | C | Admin |

---

## 6. Kebutuhan Non-Fungsional (*Non-Functional Requirements*)

| Kode | Kategori | Deskripsi & Target Terukur |
| --- | --- | --- |
| `NFR-01` | **Performa** | Waktu muat halaman utama dan daftar produk pada kondisi pengujian lokal/staging <= 2 detik (target P95 <= 3 detik) untuk dataset awal hingga 1.000 produk dan 5.000 transaksi. |
| `NFR-02` | **Efisiensi Query** | Wajib menggunakan *pagination* pada seluruh daftar data, *eager loading* Eloquent (`with()`) untuk menghindari masalah *N+1 query*, serta indeks database pada kolom pencarian/filter/foreign key. |
| `NFR-03` | **Keamanan Autentikasi** | Kata sandi di-hash menggunakan `bcrypt` atau `argon2id` bawaan Laravel; dilengkapi pembatasan percobaan login (*rate limiting*) untuk mencegah *brute-force*. |
| `NFR-04` | **Keamanan Aplikasi** | Perlindungan bawaan Laravel terhadap **CSRF** (`@csrf`), **XSS** (output escaping Blade `{{ }}`), **SQL Injection** (Eloquent/Query Builder terparameterisasi), dan validasi server-side menyeluruh melalui `FormRequest`. |
| `NFR-05` | **Otorisasi Data** | Setiap aksi sensitif (ubah produk, proses pesanan, unduh laporan, ajukan pencairan) diverifikasi menggunakan **Middleware** dan **Laravel Policy** agar mencegah celah *IDOR (Insecure Direct Object Reference)*. |
| `NFR-06` | **Keamanan Unggah Berkas** | Validasi tipe MIME, ekstensi, dan batas ukuran (mis. maks. 2 MB untuk gambar, 5 MB untuk bukti transfer); nama berkas diacak menggunakan UUID/hash Laravel `Storage`. |
| `NFR-07` | **Integritas & ACID** | Seluruh proses kritis (*checkout*, pengurangan stok, verifikasi pembayaran, pelepasan dana *escrow*, pengajuan *withdrawal*) wajib dibungkus `DB::transaction()` dan `lockForUpdate()` pada baris stok/saldo guna mencegah *race condition*. |
| `NFR-08` | **Keandalan & Audit** | Menggunakan mesin penyimpanan MySQL **InnoDB** dengan *foreign key constraints*, *soft deletes* pada entitas transaksi/master penting, serta pencatatan log kesalahan aplikasi (`storage/logs/laravel.log`). |
| `NFR-09` | **Usability & Responsivitas** | Antarmuka berbahasa Indonesia yang konsisten, responsif pada desktop (1280px+), tablet, dan ponsel (360px+), dengan pesan umpan balik (*flash message* / validasi form) yang mudah dipahami pelaku UMKM non-teknis. |
| `NFR-10` | **Kompatibilitas** | Berjalan baik pada browser modern versi terbaru: Google Chrome, Mozilla Firefox, Microsoft Edge, dan Safari. |
| `NFR-11` | **Maintainability** | Menerapkan konvensi PSR-12, struktur MVC Laravel 10 yang rapi dengan pemisahan *Service Layer* untuk logika bisnis kompleks, PHP 8.1 `Enum` untuk status, *migration*, dan *seeder* data realistis untuk kemudahan pengujian/demo sidang. |
| `NFR-12` | **Skalabilitas** | Desain database mendukung pertumbuhan multi-toko tanpa perubahan skema besar; proses berat (mis. ekspor laporan besar atau email) dapat dialihkan ke *Laravel Queue* saat sistem berkembang. |

---

## 7. Kebutuhan Data Awal (Konseptual Entitas Utama)

Bagian ini menjadi jembatan awal menuju dokumen perancangan basis data (`docs/02-desain-database.md` / ERD):

| Kelompok | Entitas (Tabel) | Atribut Kunci & Deskripsi |
| --- | --- | --- |
| **Pengguna & Akses** | `users`, `user_addresses`, `notifications`, `audit_logs` | Identitas pengguna, peran (`admin`/`customer`), status aktif, alamat pengiriman tersimpan, notifikasi, jejak audit. |
| **Toko UMKM** | `stores`, `store_bank_accounts`, `store_categories` | Profil toko, relasi ke `users`, status verifikasi (`pending`/`active`/`rejected`/`suspended`), alamat asal pengiriman, rekening bank pencairan, etalase toko. |
| **Katalog & Stok** | `categories`, `products`, `product_variants`, `product_images`, `stock_movements` | Hierarki kategori global, detail produk (harga dasar, harga modal opsional, berat, status, soft delete), varian SKU & stok, galeri gambar, riwayat mutasi stok. |
| **Interaksi** | `wishlists`, `carts`, `cart_items`, `product_reviews` | Produk favorit, keranjang belanja persisten di database, ulasan & rating terverifikasi beserta balasan penjual. |
| **Transaksi & Pengiriman** | `order_groups`, `orders`, `order_items`, `order_status_histories`, `order_complaints` | Grup tagihan gabungan, pesanan per toko (*snapshot* alamat & biaya), item pesanan (*snapshot* harga/nama/SKU), riwayat perubahan status, data komplain/retur. |
| **Pembayaran & Keuangan** | `payments`, `refunds`, `store_wallets`, `wallet_transactions`, `withdrawals` | Data pembayaran & bukti transfer, catatan pengembalian dana, saldo tertahan/tersedia toko, buku besar mutasi saldo, pengajuan & bukti pencairan dana. |
| **Promosi & Konfigurasi** | `vouchers`, `voucher_usages`, `banners`, `settings`, `pages` | Voucher toko/platform & log pemakaian, banner beranda, pengaturan global (key-value), halaman informasi statis. |

> **Prinsip Snapshot Transaksi:** Tabel `orders` dan `order_items` wajib menyimpan salinan nilai penting saat *checkout* (nama produk, nama varian, SKU, harga satuan, diskon, nama toko, alamat penerima) sehingga perubahan harga atau penghapusan produk di masa mendatang tidak merusak akurasi invoice maupun laporan historis.

---

## 8. Kebutuhan Antarmuka Eksternal

### 8.1 Antarmuka Pengguna (UI)
Aplikasi terdiri atas empat area antarmuka utama:
1. **Storefront Publik:** Beranda, katalog produk, pencarian & filter, detail produk, halaman toko.
2. **Portal Pembeli:** Keranjang, *checkout*, unggah bukti bayar, daftar & detail pesanan, buku alamat, *wishlist*, ulasan, komplain, profil akun.
3. **Dashboard Penjual (UMKM):** Sidebar manajemen operasional (Ringkasan KPI, Produk & Varian, Inventaris & Stok, Pesanan & Cetak Label, Voucher Toko, Ulasan, Komplain, Saldo & Pencairan Dana, Laporan Bisnis, Pengaturan Toko).
4. **Panel Administrator:** Sidebar pengawasan platform (Ringkasan GMV, Verifikasi Toko, Moderasi Produk & Ulasan, Kategori Global, Verifikasi Pembayaran, Pengelolaan Pesanan & Sengketa, Pencairan Dana, Voucher Platform, Banner, Laporan Platform, Manajemen Pengguna, Pengaturan Sistem & Audit Log).

### 8.2 Antarmuka Perangkat Lunak & Lingkungan Teknis
| Komponen | Spesifikasi yang Direkomendasikan |
| --- | --- |
| **Framework Backend** | Laravel 10.x (PHP >= 8.1) |
| **Basis Data** | MySQL 8.0+ / MariaDB 10.4+ (Engine InnoDB, `utf8mb4_unicode_ci`) |
| **Template & Styling** | Blade + Tailwind CSS (atau Bootstrap 5) + Alpine.js |
| **Visualisasi Grafik** | Chart.js (untuk grafik tren penjualan, kategori, dan GMV di dashboard/laporan) |
| **Ekspor PDF** | `barryvdh/laravel-dompdf` |
| **Ekspor Excel/CSV** | `maatwebsite/excel` (atau CSV streaming bawaan PHP untuk dataset ringan) |
| **Otentikasi** | Laravel Breeze (Blade stack) — bersih, ringan, dan mudah dikustomisasi untuk RBAC |
| **Manipulasi Gambar** | Validasi Laravel + `intervention/image` (opsional untuk resize/thumbnail) |
| **Web Server Lokal** | Apache (XAMPP) atau `php artisan serve` |

### 8.3 Antarmuka Layanan Eksternal (Opsional / Extensible)
- **Payment Gateway:** Midtrans Snap API (mode *Sandbox* untuk simulasi pembayaran otomatis VA/QRIS/e-Wallet) sebagai opsi pelengkap transfer bank manual.
- **API Ongkos Kirim:** RajaOngkir Starter (opsional) dengan *fallback* kalkulasi tarif pengiriman per zona/berat yang disimpan di database lokal agar demo tetap berjalan tanpa bergantung pada koneksi internet.
- **SMTP Mail Server:** Mailtrap / Mailpit lokal untuk pengujian reset password dan notifikasi email.

---

## 9. Aturan Bisnis (*Business Rules*)

| Kode | Aturan Bisnis |
| --- | --- |
| `BR-01` | Satu akun pengguna standar hanya dapat memiliki maksimal **1 toko UMKM** pada rilis awal. |
| `BR-02` | Hanya toko berstatus `active` yang produknya dapat tampil di *storefront* dan dapat dibeli oleh pembeli. |
| `BR-03` | Pembeli tidak dapat membeli produk dari tokonya sendiri. |
| `BR-04` | Harga, diskon, ongkos kirim, komisi, dan total tagihan **selalu dihitung ulang di sisi server**; nilai yang dikirim dari browser tidak pernah dipercaya langsung. |
| `BR-05` | Stok dikurangi saat *checkout* berhasil. Jika batas waktu pembayaran (default 24 jam) habis tanpa pembayaran terverifikasi, pesanan otomatis dibatalkan dan stok dikembalikan. |
| `BR-06` | Produk atau varian yang sudah pernah muncul pada transaksi tidak dihapus permanen (*hard delete*), melainkan di-*soft delete* / dinonaktifkan demi integritas riwayat pesanan dan laporan. |
| `BR-07` | Kode voucher bersifat unik. Dalam satu `order_group`, pembeli dapat memakai maksimal **1 voucher platform**, dan dalam setiap `order` toko dapat memakai maksimal **1 voucher toko**. |
| `BR-08` | Komisi platform dihitung dari subtotal produk setelah diskon voucher toko (tidak termasuk ongkos kirim), dengan persentase diambil dari pengaturan sistem (bisa diset `0%` bila platform bebas komisi). |
| `BR-09` | Dana hasil penjualan baru berpindah dari **saldo tertahan** ke **saldo tersedia** toko setelah pesanan berstatus `selesai` (konfirmasi pembeli, *auto-complete*, atau keputusan akhir admin atas sengketa). |
| `BR-10` | Penjual hanya dapat mengajukan pencairan dana apabila jumlah yang diminta >= batas minimal pencairan dan <= saldo tersedia saat itu. Saldo langsung di-*hold* selama status pengajuan `pending`. |
| `BR-11` | Ulasan produk hanya dapat dibuat **1 kali per `order_item`** pada pesanan berstatus `selesai`. |
| `BR-12` | Pembatalan pesanan oleh pembeli hanya diizinkan sebelum penjual mengubah status menjadi `dikemas` atau `dikirim`. |

---

## 10. Identifikasi Risiko dan Strategi Mitigasi

| Risiko | Dampak | Strategi Mitigasi |
| --- | :---: | --- |
| ***Overselling* stok** akibat dua pembeli memesan unit terakhir bersamaan | Tinggi | Gunakan `DB::transaction()` dan `lockForUpdate()` pada baris produk/varian saat validasi dan pengurangan stok di proses *checkout*. |
| **Manipulasi harga atau ID toko** dari sisi klien | Tinggi | Hitung ulang seluruh harga, ongkir, dan diskon dari database di server (`CheckoutService`); terapkan `Policy` pada seluruh endpoint penjual. |
| **Bukti transfer manual palsu atau ganda** | Sedang | Sediakan antarmuka verifikasi admin dengan pratinjau bukti, pencatatan referensi nominal & bank, dan jejak *audit log* setiap keputusan. |
| **Ketidakcocokan saldo toko (*wallet*)** | Tinggi | Simpan seluruh perubahan saldo dalam buku besar (`wallet_transactions`) yang *immutable* di dalam transaksi DB; sediakan pengecekan konsistensi saldo. |
| **Performa lambat pada laporan** saat transaksi meningkat | Sedang | Gunakan query agregasi SQL (`SUM`, `COUNT`, `GROUP BY`) terindeks pada `orders.created_at`, `orders.store_id`, dan `orders.status`; batasi rentang ekspor besar atau gunakan *streaming*. |
| **Ketergantungan API eksternal** saat demo sidang skripsi | Sedang | Jadikan transfer bank manual dan tarif ongkir zona lokal sebagai metode *default* yang 100% dapat berjalan *offline* di XAMPP. |

---

## 11. Rekomendasi Arsitektur Kode dan Tahapan Pengembangan

### 11.1 Pola Arsitektur Laravel 10
- **Controllers tipis:** Fokus menerima request, memanggil *Service/Action*, dan mengembalikan view/redirect.
- **Form Requests:** Menangani seluruh aturan validasi dan pesan kesalahan berbahasa Indonesia.
- **Policies & Middleware:** Menangani otorisasi peran (`role:admin`, `role:seller`, `EnsureStoreIsActive`) dan kepemilikan resource.
- **Service Layer (`app/Services/`):**
  - `CartService` — manajemen keranjang & validasi ketersediaan.
  - `CheckoutService` — pemecahan multi-toko, kalkulasi ongkir/voucher, pengurangan stok atomik.
  - `InventoryService` — mutasi stok & pencatatan `stock_movements`.
  - `PaymentService` — alur transfer manual & adaptor gateway opsional.
  - `OrderWorkflowService` — transisi status pesanan & validasi aturan bisnis.
  - `WalletService` — kredit saldo *escrow*, komisi, *hold*, *refund*, dan pencairan dana.
  - `ReportService` — agregasi metrik KPI, grafik, dan dataset ekspor PDF/Excel.
- **Enums PHP 8.1 (`app/Enums/`):** `UserRole`, `StoreStatus`, `OrderStatus`, `PaymentStatus`, `StockMovementType`, `WithdrawalStatus`, `VoucherType`, `ComplaintStatus`.

### 11.2 Peta Jalan Pengembangan (*Implementation Roadmap*)
| Fase | Fokus Utama | Keluaran Terukur |
| --- | --- | --- |
| **Fase 1 — Fondasi & Akses** | Instalasi Laravel 10, konfigurasi MySQL, migrasi inti, Breeze auth, RBAC, profil, buku alamat, dan pengajuan/verifikasi toko. | Pengguna dapat login dan membuka toko UMKM yang diverifikasi admin. |
| **Fase 2 — Katalog & Inventaris** | Kategori global & toko, CRUD produk + varian + gambar, manajemen stok & riwayat mutasi, *storefront* pencarian/filter/wishlist. | Toko aktif dapat memasang produk dan pembeli dapat menjelajahi katalog. |
| **Fase 3 — Transaksi Lengkap** | Keranjang multi-toko, *checkout* dengan *order splitting*, ongkir zona/berat, pembayaran manual + verifikasi admin, siklus pesanan, cetak invoice/label, scheduler *expired*. | Siklus belanja *end-to-end* dari keranjang hingga pesanan selesai berjalan atomik. |
| **Fase 4 — Operasional Lanjutan** | Voucher toko & platform, ulasan & rating, komplain/retur sederhana, dompet saldo toko (*escrow*) & pencairan dana, notifikasi, audit log. | Operasional toko harian dan pengelolaan keuangan tuntas. |
| **Fase 5 — Pelaporan & Analitik** | Dashboard KPI Penjual & Admin (Chart.js), seluruh laporan (penjualan, produk, stok, pelanggan, keuangan, GMV/komisi), ekspor PDF & Excel/CSV. | Pemilik toko & admin memperoleh wawasan kinerja bisnis siap cetak/unduh. |
| **Fase 6 — Pengujian & Finalisasi** | *Database Seeder* data demo realistis, pengujian *Black-box*, *feature test* transaksi kritis (stok/saldo), uji responsivitas, UAT, dan dokumentasi skripsi. | Aplikasi siap diuji, didemonstrasikan saat sidang, dan diserahkan. |

---

## 12. Strategi Pengujian dan Kriteria Penerimaan Awal

Untuk kebutuhan Bab IV (Pengujian & Pembahasan) skripsi, kebutuhan pada dokumen ini dapat dipetakan ke metode pengujian berikut:

1. **Black-Box Testing:** Memverifikasi seluruh skenario fungsional (`FR-AUTH`, `FR-STORE`, `FR-PROD`, `FR-INV`, `FR-CART`, `FR-PAY`, `FR-ORD`, `FR-PRO`, `FR-REV`, `FR-FIN`, `FR-REP`, `FR-SYS`) untuk input valid maupun tidak valid.
2. **Automated Feature Testing (PHPUnit/Pest bawaan Laravel):** Memprioritaskan logika berisiko tinggi:
   - Pemecahan keranjang multi-toko menjadi beberapa `orders`.
   - Konsistensi pengurangan dan pengembalian stok (termasuk kasus *checkout* gagal / *expired*).
   - Validasi kuota dan perhitungan diskon voucher.
   - Otorisasi lintas toko (Penjual A tidak dapat mengakses pesanan/produk/laporan Toko B).
   - Akurasi perhitungan komisi, kredit saldo tersedia, dan validasi pencairan dana.
   - Kesesuaian angka antara data transaksi mentah dan hasil agregasi **Laporan Penjualan & Keuangan**.
3. **User Acceptance Testing (UAT) / SUS (Opsional):** Evaluasi kemudahan penggunaan dan kebermanfaatan laporan bisnis oleh responden pemilik UMKM dan pembeli umum.

---

*Dokumen selanjutnya yang disarankan: `docs/02-desain-database.md` (ERD, kamus data, tipe kolom MySQL, dan indeks).*
