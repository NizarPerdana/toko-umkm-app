<?php

// Tujuan file: ulasan toko (UC-34).

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReplyRequest;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerReviewController extends Controller
{
    /** Daftar ulasan. */
    public function index(Request $request): View
    {
        return view('seller.reviews', ['reviews' => $request->user()->store->reviews()->with(['product', 'user'])->latest()->paginate(15)]);
    }

    /** Balas ulasan. */
    public function reply(ReplyRequest $request, ProductReview $review): RedirectResponse
    {
        $this->authorize('reply', $review);
        $review->update($request->validated() + ['seller_replied_at' => now()]);

        return back()->with('success', 'Balasan tersimpan.');
    }
}
