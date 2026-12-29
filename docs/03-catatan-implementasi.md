# Catatan Implementasi

Perbedaan antara rancangan UML (Pertemuan 1) dan kode, beserta alasannya.

| Rancangan | Implementasi | Alasan |
| --- | --- | --- |
| `AddressPolicy`, `ReviewPolicy` | `UserAddressPolicy`, `ProductReviewPolicy` | Mengikuti nama model supaya ditemukan otomatis oleh Laravel. |
| `InventoryPolicy` | Memakai `ProductPolicy` | Hak mengubah stok sama dengan hak mengubah produk. |
| Mutasi `credit_sale` dicatat sebesar nilai bersih, komisi hanya catatan | Dicatat bruto, lalu komisi sebagai debit | Total kredit dikurangi debit selalu sama dengan saldo tersedia, jadi buku besar bisa diperiksa. Saldo akhirnya sama. |
| Belum ada tabel ringkasan | 3 tabel ringkasan, `SummaryService`, `summary:sales`, `summary:products` | Diminta modul Pertemuan 2 dan 4. |
| Belum ada pengaman berkas | `PrivateFileController` | Bukti transfer dan dokumen toko tidak boleh dapat dibuka lewat URL publik. |

## Aturan yang ditetapkan saat implementasi

- **Voucher platform** ditanggung platform, sehingga pendapatan penjual tidak berkurang.
- **Refund** sebesar uang yang benar-benar dibayar: total pesanan dikurangi bagian proporsional diskon platform.
- **Batal sebelum bayar** pada tagihan multi-toko mengurangi total tagihan; pesanan lain tetap berjalan.
- **Bukti ditolak** memberi pembeli tambahan waktu minimal 12 jam untuk mengunggah ulang.
- **Produk bervarian**: harga mengikuti varian termurah dan stok adalah jumlah varian aktif.

## Di luar cakupan v1.0

Reset kata sandi lewat email, Midtrans, dan laporan voucher adalah *stretch goal* di `02-scope-aplikasi.md` dan belum dikerjakan. Deploy ke cloud juga belum dilakukan, sehingga tidak ada berkas konfigurasi deployment.
