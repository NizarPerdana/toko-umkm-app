<?php

// Tujuan file: pengajuan pencairan dana (UC-55).

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\WithdrawalRequest;
use App\Models\Setting;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerWithdrawalController extends Controller
{
    /** Form pencairan. */
    public function create(Request $request): View|RedirectResponse
    {
        $store = $request->user()->store;

        return $store->bankAccounts()->exists()
            ? view('seller.withdraw', ['wallet' => $store->wallet()->firstOrCreate([]), 'accounts' => $store->bankAccounts()->orderByDesc('is_primary')->get(), 'minimum' => Setting::get('min_withdrawal', config('tokokita.min_withdrawal'))])
            : redirect()->route('seller.bank-accounts.index')->with('error', 'Tambahkan rekening bank terlebih dahulu.');
    }

    /** Ajukan pencairan. */
    public function store(WithdrawalRequest $request, WalletService $wallet): RedirectResponse
    {
        $store = $request->user()->store;
        $wallet->requestWithdrawal($store, $store->bankAccounts()->findOrFail($request->validated('bank_account_id')), (float) $request->validated('amount'), $request->validated('note'));

        return redirect()->route('seller.wallet')->with('success', 'Pengajuan pencairan dikirim.');
    }
}
