<?php

// Tujuan file: ulasan pembeli (UC-33).

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Http\Requests\ReviewRequest;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /** Satu ulasan untuk satu item pesanan selesai. */
    public function store(ReviewRequest $request, OrderItem $item): RedirectResponse
    {
        $this->authorize('review', $item->order);

        if ($item->review()->withTrashed()->exists()) {
            throw new BusinessException('Produk ini sudah Anda ulas.');
        }

        $item->review()->create($request->safe()->only(['rating', 'comment']) + [
            'product_id' => $item->product_id, 'store_id' => $item->order->store_id, 'user_id' => $request->user()->id,
            'photo_path' => $request->file('photo')?->store('reviews', 'public'),
        ]);
        $item->product->recalculateRating();
        $item->order->store->recalculateRating();

        return back()->with('success', 'Ulasan tersimpan.');
    }
}
