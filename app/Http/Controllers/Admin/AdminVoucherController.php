<?php

// Tujuan file: voucher platform (UC-51).

namespace App\Http\Controllers\Admin;

use App\Enums\VoucherScope;
use App\Http\Controllers\Controller;
use App\Http\Requests\VoucherRequest;
use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminVoucherController extends Controller
{
    /** Daftar voucher. */
    public function index(): View
    {
        return view('vouchers.index', ['vouchers' => Voucher::where('scope', VoucherScope::PLATFORM)->withCount('usages')->latest()->paginate(15), 'area' => 'admin']);
    }

    /** Form tambah. */
    public function create(): View
    {
        return view('vouchers.form', ['voucher' => new Voucher(['usage_limit_per_user' => 1, 'min_purchase' => 0, 'is_active' => true, 'starts_at' => now(), 'ends_at' => now()->addMonth()]), 'area' => 'admin']);
    }

    /** Simpan voucher baru. */
    public function store(VoucherRequest $request): RedirectResponse
    {
        Voucher::create(['scope' => VoucherScope::PLATFORM, 'store_id' => null, 'is_active' => $request->boolean('is_active')] + $request->validated());

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher ditambahkan.');
    }

    /** Form ubah. */
    public function edit(Voucher $voucher): View
    {
        $this->authorize('update', $voucher);

        return view('vouchers.form', ['voucher' => $voucher, 'area' => 'admin']);
    }

    /** Simpan perubahan. */
    public function update(VoucherRequest $request, Voucher $voucher): RedirectResponse
    {
        $this->authorize('update', $voucher);
        $voucher->update(['is_active' => $request->boolean('is_active')] + $request->validated());

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher diperbarui.');
    }

    /** Hapus voucher. */
    public function destroy(Voucher $voucher): RedirectResponse
    {
        $this->authorize('delete', $voucher);
        $voucher->delete();

        return back()->with('success', 'Voucher dihapus.');
    }
}
