<?php

// Tujuan file: aturan otorisasi tagihan gabungan (mencegah akses data milik orang lain).

namespace App\Policies;

use App\Models\OrderGroup;
use App\Models\User;

class OrderGroupPolicy
{
    /** Hanya pembeli yang bersangkutan. */
    public function view(User $user, OrderGroup $group): bool
    {
        return $group->user_id === $user->id;
    }

    /** Hanya pembeli yang bersangkutan. */
    public function update(User $user, OrderGroup $group): bool
    {
        return $group->user_id === $user->id;
    }
}
