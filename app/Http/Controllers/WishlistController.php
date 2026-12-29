<?php

// Tujuan file: produk favorit (UC-10).

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /** Daftar favorit. */
    public function index(Request $request): View
    {
        return view('buyer.wishlist', ['items' => $request->user()->wishlists()->whereHas('product', fn ($q) => $q->active())->with(['product.primaryImage', 'product.store'])->latest()->paginate(12)]);
    }

    /** Tambah atau hapus dari favorit. */
    public function toggle(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $removed = (bool) $request->user()->wishlists()->where('product_id', $product->id)->delete();
        $removed || $request->user()->wishlists()->create(['product_id' => $product->id]);

        return $request->expectsJson()
            ? response()->json(['wished' => ! $removed])
            : back()->with('success', $removed ? 'Dihapus dari favorit.' : 'Ditambahkan ke favorit.');
    }

    /** Hapus satu favorit. */
    public function destroy(Request $request, int $id): RedirectResponse
    {
        $request->user()->wishlists()->findOrFail($id)->delete();

        return back()->with('success', 'Dihapus dari favorit.');
    }
}
