<?php

// Tujuan file: checkout multi-toko (UC-12).

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private CheckoutService $checkout)
    {
    }

    /** Ringkasan checkout; alamat dapat diganti lewat parameter address. */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $address = $request->filled('address') ? $user->addresses()->findOrFail($request->integer('address')) : null;
        $summary = $this->checkout->prepareSummary($user, $address);

        if ($summary['stores']->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Pilih produk di keranjang terlebih dahulu.');
        }
        if (! $summary['address']) {
            return redirect()->route('addresses.create')->with('error', 'Tambahkan alamat pengiriman terlebih dahulu.');
        }

        return view('buyer.checkout', $summary + ['addresses' => $user->addresses()->get()]);
    }

    /** Proses checkout. */
    public function store(CheckoutRequest $request): RedirectResponse
    {
        $group = $this->checkout->process($request->user(), $request->validated());

        return redirect()->route('payments.show', $group)->with('success', 'Pesanan dibuat. Silakan lakukan pembayaran.');
    }
}
