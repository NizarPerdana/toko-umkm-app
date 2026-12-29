<?php

// Tujuan file: saldo dan mutasi dana toko (UC-54).

namespace App\Http\Controllers\Seller;

use App\Enums\WalletTransactionType;
use App\Http\Controllers\Controller;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerWalletController extends Controller
{
    /** Saldo, mutasi, dan riwayat pencairan. */
    public function index(Request $request): View
    {
        $store = $request->user()->store;

        return view('seller.wallet', [
            'wallet' => $store->wallet()->firstOrCreate([]),
            'transactions' => WalletTransaction::where('store_id', $store->id)->when(WalletTransactionType::tryFrom((string) $request->query('type')), fn ($q, $type) => $q->where('type', $type))->latest('id')->paginate(15)->withQueryString(),
            'withdrawals' => $store->withdrawals()->latest('id')->limit(10)->get(),
        ]);
    }
}
