<?php

// Tujuan file: profil publik toko (UC-09).

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\View\View;

class StorePublicController extends Controller
{
    /** Profil toko beserta produknya. */
    public function show(string $slug): View
    {
        $store = Store::active()->where('slug', $slug)->firstOrFail();

        return view('public.store', ['store' => $store, 'products' => Product::active()->with(['primaryImage', 'store'])->where('store_id', $store->id)->latest('id')->paginate(12)]);
    }
}
