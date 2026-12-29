<?php

// Tujuan file: aturan otorisasi ulasan (mencegah akses data milik orang lain).

namespace App\Policies;

use App\Models\ProductReview;
use App\Models\User;

class ProductReviewPolicy
{
    /** Hanya pemilik toko. */
    public function reply(User $user, ProductReview $review): bool
    {
        return $user->store && $review->store_id === $user->store->id;
    }
}
