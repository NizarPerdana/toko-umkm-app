<?php

// Tujuan file: detail produk dan varian (UC-08).

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductDetailController extends Controller
{
    /** Detail produk aktif. */
    public function show(Request $request, string $slug): View
    {
        $product = Product::active()->where('slug', $slug)->with(['images', 'store', 'category.parent', 'variants' => fn ($q) => $q->where('is_active', true)])->firstOrFail();

        return view('public.product', [
            'product' => $product,
            'reviews' => $product->reviews()->visible()->with('user')->latest()->paginate(5),
            'related' => Product::active()->with(['primaryImage', 'store'])->where('category_id', $product->category_id)->whereKeyNot($product->id)->limit(4)->get(),
            'wished' => (bool) $request->user()?->wishlists()->where('product_id', $product->id)->exists(),
        ]);
    }
}
