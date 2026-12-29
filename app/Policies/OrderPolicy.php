<?php

// Tujuan file: aturan otorisasi pesanan (mencegah akses data milik orang lain).

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /** Pembeli, penjual terkait, atau admin. */
    public function view(User $user, Order $order): bool
    {
        return $order->user_id === $user->id || $this->manage($user, $order) || $user->isAdmin();
    }

    /** Pembeli, selama belum dikemas. */
    public function cancel(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->canCancel();
    }

    /** Penjual pemilik pesanan. */
    public function manage(User $user, Order $order): bool
    {
        return $user->hasActiveStore() && $order->store_id === $user->store->id;
    }

    /** Pembeli, saat pesanan sedang dikirim. */
    public function confirm(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->status === OrderStatus::DIKIRIM;
    }

    /** Pembeli, saat dikirim dan belum pernah komplain. */
    public function complain(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->canComplain();
    }

    /** Pembeli, setelah pesanan selesai. */
    public function review(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->status === OrderStatus::SELESAI;
    }
}
