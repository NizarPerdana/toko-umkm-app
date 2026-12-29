---
name: laravel-model
description: Konvensi Model Eloquent TokoKita, termasuk fillable, casts, relasi, dan scope.
---
# Skill: Model Eloquent TokoKita

1. Baris pertama setelah `<?php` adalah komentar tujuan file.
2. `$fillable` berisi semua kolom kecuali `id`, timestamps, dan `deleted_at`. Pengecualian: `role`, `status`, dan `suspend_reason` pada `User` tidak fillable; ubah dengan `forceFill`.
3. `$casts`: `decimal:2` untuk uang, `boolean`, `datetime`, `array` untuk JSON, dan kelas enum untuk status.
4. Tabel dengan `deleted_at` memakai trait `SoftDeletes`.
5. Relasi `belongsTo` ke model soft delete ditambah `->withTrashed()` supaya riwayat lama tetap terbaca.
6. Buku besar memakai `public const UPDATED_AT = null;`.
7. Tampilan dihitung lewat accessor (`image_url`, `full_name`), filter lewat scope (`active`, `filter`, `completed`).
8. Logika yang mengubah lebih dari satu tabel ditempatkan di `app/Services`, bukan di model.

Contoh lengkap: `app/Models/Product.php` dan `app/Models/Order.php`.
