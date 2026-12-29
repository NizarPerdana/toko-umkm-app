<?php

// Tujuan file: aturan otorisasi komplain (mencegah akses data milik orang lain).

namespace App\Policies;

use App\Enums\ComplaintStatus;
use App\Models\OrderComplaint;
use App\Models\User;

class OrderComplaintPolicy
{
    /** Penjual terkait. */
    public function view(User $user, OrderComplaint $complaint): bool
    {
        return $user->store && $complaint->order->store_id === $user->store->id;
    }

    /** Penjual terkait, selama belum ditanggapi. */
    public function respond(User $user, OrderComplaint $complaint): bool
    {
        return $this->view($user, $complaint) && $complaint->status === ComplaintStatus::OPEN;
    }
}
