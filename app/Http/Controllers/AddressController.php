<?php

// Tujuan file: buku alamat pembeli (UC-04).

namespace App\Http\Controllers;

use App\Http\Requests\AddressRequest;
use App\Models\ShippingRate;
use App\Models\UserAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    /** Daftar alamat. */
    public function index(Request $request): View
    {
        return view('buyer.addresses.index', ['addresses' => $request->user()->addresses()->orderByDesc('is_default')->latest()->get()]);
    }

    /** Form tambah. */
    public function create(): View
    {
        return view('buyer.addresses.form', ['address' => new UserAddress(), 'cities' => $this->cities()]);
    }

    /** Simpan alamat baru; alamat pertama otomatis menjadi utama. */
    public function store(AddressRequest $request): RedirectResponse
    {
        $isFirst = ! $request->user()->addresses()->exists();
        $this->save($request->user()->addresses()->make(), $request, $isFirst);

        return redirect()->route('addresses.index')->with('success', 'Alamat ditambahkan.');
    }

    /** Form ubah. */
    public function edit(UserAddress $address): View
    {
        $this->authorize('update', $address);

        return view('buyer.addresses.form', ['address' => $address, 'cities' => $this->cities()]);
    }

    /** Simpan perubahan. */
    public function update(AddressRequest $request, UserAddress $address): RedirectResponse
    {
        $this->authorize('update', $address);
        $this->save($address, $request, $address->is_default);

        return redirect()->route('addresses.index')->with('success', 'Alamat diperbarui.');
    }

    /** Hapus alamat; alamat lain menggantikan bila yang dihapus adalah utama. */
    public function destroy(Request $request, UserAddress $address): RedirectResponse
    {
        $this->authorize('delete', $address);
        $address->delete();

        if ($address->is_default) {
            $request->user()->addresses()->latest()->first()?->update(['is_default' => true]);
        }

        return back()->with('success', 'Alamat dihapus.');
    }

    /** Simpan dan pastikan hanya ada satu alamat utama. */
    private function save(UserAddress $address, AddressRequest $request, bool $forceDefault): void
    {
        DB::transaction(function () use ($address, $request, $forceDefault) {
            $default = $forceDefault || $request->boolean('is_default');
            if ($default) {
                $request->user()->addresses()->update(['is_default' => false]);
            }
            $address->fill(['is_default' => $default] + $request->validated())->save();
        });
    }

    /** Kota yang punya tarif ongkir, sebagai saran isian. */
    private function cities(): array
    {
        return ShippingRate::distinct()->orderBy('destination_city')->pluck('destination_city')->all();
    }
}
