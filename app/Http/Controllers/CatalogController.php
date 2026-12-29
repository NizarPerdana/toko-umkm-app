<?php

// Tujuan file: pencarian dan filter katalog (UC-06, UC-07).

namespace App\Http\Controllers;

use App\Http\Requests\ProductFilterRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /** Katalog produk dengan filter dan pengurutan. */
    public function index(ProductFilterRequest $request): View
    {
        $filter = $request->validated();
        [$column, $direction] = match ($filter['sort'] ?? 'terbaru') {
            'termurah' => ['base_price', 'asc'],
            'termahal' => ['base_price', 'desc'],
            'terlaris' => ['sold_count', 'desc'],
            'rating' => ['avg_rating', 'desc'],
            default => ['id', 'desc'],
        };

        return view('public.catalog', [
            'products' => Product::active()->with(['primaryImage', 'store'])->search($filter['q'] ?? null)->filter($filter)->orderBy($column, $direction)->paginate(12)->withQueryString(),
            'categories' => Category::root()->active()->with(['children' => fn ($q) => $q->active()])->orderBy('sort_order')->get(),
            'cities' => Store::active()->distinct()->orderBy('city')->pluck('city'),
            'filter' => $filter,
        ]);
    }

    /** Pencarian dengan tab produk atau toko. */
    public function search(Request $request): View|RedirectResponse
    {
        $keyword = trim((string) $request->query('q'));

        if ($request->query('tab') !== 'toko') {
            return redirect()->route('catalog.index', ['q' => $keyword]);
        }

        return view('public.stores', [
            'keyword' => $keyword,
            'stores' => Store::active()->where('name', 'like', '%'.addcslashes($keyword, '%_').'%')->withCount('products')->paginate(12)->withQueryString(),
        ]);
    }
}
