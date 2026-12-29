<?php

// Tujuan file: moderasi produk (UC-44).

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\DecisionRequest;
use App\Models\Product;
use App\Models\Store;
use App\Notifications\SystemNotification;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminProductController extends Controller
{
    /** Daftar produk seluruh toko. */
    public function index(Request $request): View
    {
        $products = Product::with(['store', 'category', 'primaryImage'])->search($request->query('q'))
            ->when(ProductStatus::tryFrom((string) $request->query('status')), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('store'), fn ($q, $id) => $q->where('store_id', $id))->latest('id')->paginate(15)->withQueryString();

        return view('admin.products', ['products' => $products, 'stores' => Store::orderBy('name')->pluck('name', 'id')]);
    }

    /** Turunkan produk (reject) atau pulihkan (approve). */
    public function moderate(DecisionRequest $request, Product $product, AuditLogService $audit): RedirectResponse
    {
        $restore = $request->validated('decision') === 'approve';
        abort_if($restore && $product->status !== ProductStatus::TAKEDOWN, 409, 'Produk ini tidak sedang diturunkan.');

        DB::transaction(function () use ($request, $product, $audit, $restore) {
            $old = $product->status->value;
            $product->update(['status' => $restore ? ProductStatus::ACTIVE : ProductStatus::TAKEDOWN, 'moderation_note' => $restore ? null : $request->validated('reason'), 'moderated_by' => $request->user()->id, 'moderated_at' => now()]);
            $audit->record($restore ? 'product.restored' : 'product.takedown', $product, ['status' => $old], ['status' => $product->status->value, 'reason' => $request->validated('reason')]);
        });
        $product->store->owner->notify(new SystemNotification($restore ? 'Produk dipulihkan' : 'Produk diturunkan admin', $product->name.($restore ? '' : ': '.$request->validated('reason')), "/seller/products/{$product->id}"));

        return back()->with('success', $restore ? 'Produk dipulihkan.' : 'Produk diturunkan.');
    }
}
