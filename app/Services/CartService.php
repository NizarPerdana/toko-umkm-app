<?php

// Tujuan file: logika keranjang multi-toko (UC-11).

namespace App\Services;

use App\Exceptions\BusinessException;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Collection;

class CartService
{
    /** Tambah produk ke keranjang; mengembalikan jumlah baris keranjang. */
    public function addItem(User $user, array $payload): int
    {
        $product = Product::active()->findOrFail($payload['product_id']);
        $variant = $product->has_variants
            ? $product->variants()->where('is_active', true)->find($payload['variant_id'] ?? 0)
            : null;

        if ($product->has_variants && ! $variant) {
            throw new BusinessException('Pilih varian produk terlebih dahulu.');
        }
        if ($product->store->user_id === $user->id) {
            throw new BusinessException('Anda tidak dapat membeli produk dari toko sendiri.');
        }

        $cart = $user->cart()->firstOrCreate([]);
        $item = $cart->items()->firstOrNew(['product_id' => $product->id, 'variant_id' => $variant?->id]);
        $quantity = (int) $item->quantity * (int) $item->exists + (int) $payload['quantity'];

        $this->ensureQuantity($product, $variant, $quantity);
        $item->fill(['store_id' => $product->store_id, 'quantity' => $quantity, 'is_selected' => true])->save();

        return $cart->items()->count();
    }

    /** Ubah jumlah atau status pilih; mengembalikan total terbaru. */
    public function updateItem(User $user, CartItem $item, array $data): array
    {
        if (isset($data['quantity'])) {
            $this->ensureQuantity($item->product, $item->variant, (int) $data['quantity']);
        }
        $item->update($data);

        return ['subtotal' => $item->subtotal, 'total' => $this->selectedItems($user)->sum('subtotal')];
    }

    /** Hapus satu baris keranjang. */
    public function removeItem(User $user, CartItem $item): void
    {
        $item->delete();
    }

    /** Isi keranjang dikelompokkan per toko. */
    public function getGroupedCart(User $user): Collection
    {
        return $this->items($user)->groupBy('store_id');
    }

    /** Hanya item yang dicentang untuk checkout. */
    public function selectedItems(User $user): Collection
    {
        return $this->items($user)->where('is_selected', true)->values();
    }

    /** Muat seluruh item beserta relasinya. */
    private function items(User $user): Collection
    {
        return CartItem::whereHas('cart', fn ($q) => $q->where('user_id', $user->id))
            ->with(['product.primaryImage', 'product.store', 'variant', 'store'])->latest('id')->get();
    }

    /** Periksa minimal pembelian dan ketersediaan stok. */
    private function ensureQuantity(Product $product, ?ProductVariant $variant, int $quantity): void
    {
        $stock = $variant?->stock ?? $product->stock;

        if ($quantity < $product->min_order) {
            throw new BusinessException("Minimal pembelian {$product->name} adalah {$product->min_order}.");
        }
        if ($quantity > $stock) {
            throw new BusinessException("Stok {$product->name} tidak mencukupi. Tersisa {$stock}.");
        }
    }
}
