<?php

// Tujuan file: aturan otorisasi alamat (mencegah akses data milik orang lain).

namespace App\Policies;

use App\Models\UserAddress;
use App\Models\User;

class UserAddressPolicy
{
    /** Hanya pemilik alamat. */
    public function update(User $user, UserAddress $address): bool
    {
        return $address->user_id === $user->id;
    }

    /** Hanya pemilik alamat. */
    public function delete(User $user, UserAddress $address): bool
    {
        return $address->user_id === $user->id;
    }
}
