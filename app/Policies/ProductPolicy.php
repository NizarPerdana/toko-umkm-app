<?php

// Tujuan file: aturan otorisasi produk dan stoknya (mencegah akses data milik orang lain).

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /** Hanya pemilik toko. */
    public function update(User $user, Product $product): bool
    {
        return $user->store && $product->store_id === $user->store->id;
    }

    /** Hanya pemilik toko. */
    public function delete(User $user, Product $product): bool
    {
        return $user->store && $product->store_id === $user->store->id;
    }
}
