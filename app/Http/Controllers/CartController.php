<?php

// Tujuan file: keranjang belanja (UC-11).

namespace App\Http\Controllers;

use App\Http\Requests\CartItemRequest;
use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    /** Isi keranjang per toko. */
    public function index(Request $request): View
    {
        $groups = $this->cart->getGroupedCart($request->user());

        return view('buyer.cart', ['groups' => $groups, 'total' => $groups->flatten()->where('is_selected', true)->sum('subtotal')]);
    }

    /** Tambah produk; tombol "Beli sekarang" langsung menuju keranjang. */
    public function store(CartItemRequest $request): RedirectResponse
    {
        $this->cart->addItem($request->user(), $request->validated());

        return $request->boolean('buy_now') ? redirect()->route('cart.index') : back()->with('success', 'Produk masuk ke keranjang.');
    }

    /** Ubah jumlah atau pilihan item. */
    public function update(CartItemRequest $request, CartItem $item): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $item);
        $result = $this->cart->updateItem($request->user(), $item, $request->validated());

        return $request->expectsJson() ? response()->json($result) : back();
    }

    /** Hapus item. */
    public function destroy(Request $request, CartItem $item): RedirectResponse
    {
        $this->authorize('delete', $item);
        $this->cart->removeItem($request->user(), $item);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
