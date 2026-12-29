<?php

// Tujuan file: aturan otorisasi voucher (mencegah akses data milik orang lain).

namespace App\Policies;

use App\Enums\VoucherScope;
use App\Models\Voucher;
use App\Models\User;

class VoucherPolicy
{
    /** Admin untuk voucher platform, penjual untuk voucher tokonya. */
    public function update(User $user, Voucher $voucher): bool
    {
        return $voucher->scope === VoucherScope::PLATFORM ? $user->isAdmin() : ($user->store && $voucher->store_id === $user->store->id);
    }

    /** Sama dengan aturan ubah. */
    public function delete(User $user, Voucher $voucher): bool
    {
        return $this->update($user, $voucher);
    }
}
