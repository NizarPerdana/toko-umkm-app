<?php

// Tujuan file: varian/SKU produk (UC-43).

namespace App\Http\Controllers\Seller;

use App\Enums\StockMovementType;
use App\Exceptions\BusinessException;
use App\Http\Controllers\Controller;
use App\Http\Requests\VariantRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SellerVariantController extends Controller
{
    /** Daftar varian dan form tambah. */
    public function index(Product $product): View
    {
        $this->authorize('update', $product);

        return view('seller.products.variants', ['product' => $product->load('variants'), 'variant' => new ProductVariant(['weight_gram' => $product->weight_gram, 'price' => $product->base_price, 'cost_price' => $product->cost_price, 'low_stock_threshold' => 5, 'is_active' => true])]);
    }

    /** Tambah varian beserta stok awalnya. */
    public function store(VariantRequest $request, Product $product, InventoryService $inventory): RedirectResponse
    {
        $this->authorize('update', $product);

        if (! $product->has_variants && $product->stock > 0) {
            throw new BusinessException('Kosongkan stok produk induk lewat stock opname sebelum menambah varian.');
        }

        DB::transaction(function () use ($request, $product, $inventory) {
            $variant = $product->variants()->create(['stock' => 0, 'is_active' => $request->boolean('is_active')] + $request->validated());
            $request->integer('stock') && $inventory->adjustManual($request->user(), $variant, StockMovementType::IN, $request->integer('stock'), 'Stok awal varian');
            $product->refresh()->syncFromVariants();
        });

        return back()->with('success', 'Varian berhasil disimpan.');
    }

    /** Form ubah pada halaman yang sama. */
    public function edit(Product $product, ProductVariant $variant): View
    {
        $this->authorize('update', $product);

        return view('seller.products.variants', ['product' => $product->load('variants'), 'variant' => $variant]);
    }

    /** Simpan perubahan varian tanpa menyentuh stok. */
    public function update(VariantRequest $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        $this->authorize('update', $product);
        $variant->update(['is_active' => $request->boolean('is_active')] + $request->validated());
        $product->syncFromVariants();

        return redirect()->route('seller.variants.index', $product)->with('success', 'Varian berhasil disimpan.');
    }

    /** Varian yang pernah terjual hanya dinonaktifkan (BR-06). */
    public function destroy(Product $product, ProductVariant $variant): RedirectResponse
    {
        $this->authorize('update', $product);

        if ($variant->orderItems()->exists()) {
            $variant->update(['is_active' => false]);
            $variant->delete();
        } else {
            $variant->forceDelete();
        }
        $product->syncFromVariants();

        return redirect()->route('seller.variants.index', $product)->with('success', 'Varian dihapus.');
    }
}
