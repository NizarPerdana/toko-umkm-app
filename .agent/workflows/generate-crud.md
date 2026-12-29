---
description: Buat modul CRUD baru lengkap dari satu nama entitas.
---
# /generate-crud nama=<Entitas>

Contoh: `/generate-crud nama=Supplier`. Bila kolom atau pemilik modul (penjual atau admin) belum jelas, tanyakan dulu.

1. **Migration**: ikuti Skill `laravel-migration`.
2. **Model**: ikuti Skill `laravel-model`.
3. **Form Request** `<Entitas>Request`: aturan sesuai tipe kolom. `authorize()` mengembalikan `true` karena kepemilikan diperiksa Policy.
4. **Policy** `<Entitas>Policy`: bandingkan `store_id` atau `user_id` dengan pengguna.
5. **Service**: wajib bila aksi menyentuh lebih dari satu tabel, stok, atau saldo. Bungkus dengan `DB::transaction()` dan `lockForUpdate()`. Lempar `BusinessException` untuk pelanggaran aturan. CRUD satu tabel cukup di controller.
6. **Controller** di `Seller/` atau `Admin/`: tipis, panggil `$this->authorize()` sebelum mengubah data.
7. **Route**: `Route::resource()` di grup peran yang sesuai.
8. **View** `index`, `form` (tambah dan ubah), `show`: extend `layouts.app` dan pakai komponen `x-title`, `x-field`, `x-select`, `x-action`, `x-badge`.
9. **Menu**: tambahkan di `$menus` pada `layouts/app.blade.php`.
10. **Test**: tambah skenario di `tests/e2e/`, jalankan `php artisan test` dan `npx playwright test`.
