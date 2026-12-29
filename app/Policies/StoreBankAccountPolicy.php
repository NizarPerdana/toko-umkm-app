<?php

// Tujuan file: aturan otorisasi rekening toko (mencegah akses data milik orang lain).

namespace App\Policies;

use App\Models\StoreBankAccount;
use App\Models\User;

class StoreBankAccountPolicy
{
    /** Hanya pemilik toko. */
    public function update(User $user, StoreBankAccount $account): bool
    {
        return $user->store && $account->store_id === $user->store->id;
    }

    /** Hanya pemilik toko. */
    public function delete(User $user, StoreBankAccount $account): bool
    {
        return $user->store && $account->store_id === $user->store->id;
    }
}
