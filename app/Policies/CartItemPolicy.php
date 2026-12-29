<?php

// Tujuan file: aturan otorisasi isi keranjang (mencegah akses data milik orang lain).

namespace App\Policies;

use App\Models\CartItem;
use App\Models\User;

class CartItemPolicy
{
    /** Hanya pemilik keranjang. */
    public function update(User $user, CartItem $item): bool
    {
        return $item->cart->user_id === $user->id;
    }

    /** Hanya pemilik keranjang. */
    public function delete(User $user, CartItem $item): bool
    {
        return $item->cart->user_id === $user->id;
    }
}
