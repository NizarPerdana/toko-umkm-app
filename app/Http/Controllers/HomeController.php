<?php

// Tujuan file: beranda toko (UC-05).

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Banner, kategori, produk terlaris, dan produk terbaru. */
    public function index(): View
    {
        $products = fn () => Product::active()->with(['primaryImage', 'store'])->where('stock', '>', 0);

        return view('public.home', [
            'banners' => Banner::active()->orderBy('sort_order')->get(),
            'categories' => Category::root()->active()->orderBy('sort_order')->get(),
            'popular' => $products()->orderByDesc('sold_count')->limit(8)->get(),
            'latest' => $products()->latest('id')->limit(4)->get(),
        ]);
    }
}
