<?php

// Tujuan file: kelola produk penjual (UC-42).

namespace App\Http\Controllers\Seller;

use App\Enums\ProductStatus;
use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductFilterRequest;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SellerProductController extends Controller
{
    /** Daftar produk dengan pencarian, kategori, rentang harga, dan status. */
    public function index(ProductFilterRequest $request): View
    {
        $filter = $request->validated();
        $products = Product::where('store_id', $request->user()->store->id)->with(['primaryImage', 'category'])
            ->search($filter['q'] ?? null)->filter($filter)
            ->when(ProductStatus::tryFrom((string) $request->query('status')), fn ($q, $status) => $q->where('status', $status))
            ->latest('id')->paginate(15)->withQueryString();

        return view('seller.products.index', ['products' => $products, 'categories' => Category::orderBy('name')->get()]);
    }

    /** Form tambah. */
    public function create(): View
    {
        return view('seller.products.form', ['product' => new Product(['condition' => 'baru', 'min_order' => 1, 'low_stock_threshold' => 5, 'status' => ProductStatus::ACTIVE]), 'categories' => $this->categories()]);
    }

    /** Simpan produk; stok awal dicatat sebagai mutasi stok masuk. */
    public function store(ProductRequest $request, InventoryService $inventory): RedirectResponse
    {
        $product = DB::transaction(function () use ($request, $inventory) {
            $data = $request->safe()->except(['images', 'stock']);
            $product = $request->user()->store->products()->create($data + ['slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(5)), 'stock' => 0]);
            $request->integer('stock') && $inventory->adjustManual($request->user(), $product, StockMovementType::IN, $request->integer('stock'), 'Stok awal');
            $this->saveImages($product, $request);

            return $product;
        });

        return redirect()->route('seller.products.show', $product)->with('success', 'Produk berhasil ditambahkan.');
    }

    /** Detail produk, varian, dan mutasi stok terakhir. */
    public function show(Product $product): View
    {
        $this->authorize('update', $product);

        return view('seller.products.show', ['product' => $product->load(['images', 'category', 'variants']), 'movements' => $product->stockMovements()->with('variant')->latest('id')->limit(8)->get()]);
    }

    /** Form ubah. */
    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        return view('seller.products.form', ['product' => $product->load('images'), 'categories' => $this->categories()]);
    }

    /** Simpan perubahan; stok hanya boleh berubah lewat menu penyesuaian stok. */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);
        $data = $request->safe()->except('images');

        if ($product->status === ProductStatus::TAKEDOWN) {
            // Produk yang diturunkan admin tidak dapat diaktifkan kembali oleh penjual.
            unset($data['status']);
        }
        if ($product->has_variants) {
            // Harga produk bervarian mengikuti varian termurah.
            unset($data['base_price']);
        }

        $product->update($data);
        $this->saveImages($product, $request);

        return redirect()->route('seller.products.show', $product)->with('success', 'Produk berhasil diperbarui.');
    }

    /** Hapus (soft delete) sehingga riwayat pesanan tetap utuh. */
    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);
        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    /** Hapus satu gambar produk. */
    public function destroyImage(Product $product, int $image): RedirectResponse
    {
        $this->authorize('update', $product);
        $product->images()->findOrFail($image)->delete();

        return back()->with('success', 'Gambar dihapus.');
    }

    /** Simpan gambar baru setelah gambar yang sudah ada. */
    private function saveImages(Product $product, ProductRequest $request): void
    {
        $order = (int) $product->images()->max('sort_order');
        foreach ($request->file('images', []) as $file) {
            $product->images()->create(['image_path' => $file->store('products', 'public'), 'is_primary' => ! $product->images()->exists(), 'sort_order' => ++$order]);
        }
    }

    /** Kategori aktif untuk pilihan form. */
    private function categories()
    {
        return Category::active()->with('parent')->orderBy('sort_order')->get();
    }
}
