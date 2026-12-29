<?php

// Tujuan file: stok manual, batas minimum, dan buku besar stok (UC-47 s.d. UC-49).

namespace App\Http\Controllers\Seller;

use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Http\Requests\StockAdjustRequest;
use App\Http\Requests\ThresholdRequest;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerInventoryController extends Controller
{
    /** Penyesuaian stok manual. */
    public function adjust(StockAdjustRequest $request, InventoryService $inventory): RedirectResponse
    {
        $product = Product::findOrFail($request->validated('product_id'));
        $this->authorize('update', $product);
        $item = $product->has_variants ? $product->variants()->findOrFail($request->validated('variant_id')) : $product;
        $inventory->adjustManual($request->user(), $item, StockMovementType::from($request->validated('type')), $request->integer('qty'), $request->validated('reason'));

        return back()->with('success', 'Stok berhasil disesuaikan.');
    }

    /** Ubah batas minimum stok. */
    public function updateThreshold(ThresholdRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);
        $item = $request->validated('variant_id') ? $product->variants()->findOrFail($request->validated('variant_id')) : $product;
        $item->update(['low_stock_threshold' => $request->validated('low_stock_threshold')]);

        return back()->with('success', 'Batas minimum stok diperbarui.');
    }

    /** Halaman stok: form penyesuaian dan mutasi terbaru. */
    public function movements(Request $request): View
    {
        $store = $request->user()->store;

        return view('seller.inventory', [
            'products' => $store->products()->with(['variants' => fn ($q) => $q->where('is_active', true)])->orderBy('name')->get(),
            'movements' => StockMovement::where('store_id', $store->id)->with(['product', 'variant', 'creator'])
                ->when(StockMovementType::tryFrom((string) $request->query('type')), fn ($q, $type) => $q->where('type', $type))
                ->when($request->query('sku'), fn ($q, $key) => $q->where(fn ($w) => $w->whereHas('product', fn ($p) => $p->search($key))->orWhereHas('variant', fn ($v) => $v->where('sku', 'like', "%{$key}%"))))
                ->latest('id')->paginate(20)->withQueryString(),
        ]);
    }
}
