<?php

// Tujuan file: profil toko penjual (UC-37).

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateStoreRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerStoreController extends Controller
{
    /** Form profil toko. */
    public function edit(Request $request): View
    {
        return view('seller.store', ['store' => $request->user()->store]);
    }

    /** Simpan profil toko. */
    public function update(UpdateStoreRequest $request): RedirectResponse
    {
        $data = ['is_open' => $request->boolean('is_open')] + $request->safe()->except('logo');

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('stores', 'public');
        }
        $request->user()->store->update($data);

        return back()->with('success', 'Profil toko diperbarui.');
    }
}
