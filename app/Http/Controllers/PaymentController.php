<?php

// Tujuan file: tagihan dan unggah bukti transfer pembeli (UC-16, UC-17).

namespace App\Http\Controllers;

use App\Http\Requests\PaymentProofRequest;
use App\Models\OrderGroup;
use App\Models\Setting;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /** Rincian tagihan gabungan. */
    public function show(OrderGroup $group): View
    {
        $this->authorize('view', $group);

        return view('buyer.payment', [
            'group' => $group->load(['payment', 'orders.items', 'orders.store']),
            'bank' => ['name' => Setting::get('bank_name'), 'number' => Setting::get('bank_account_number'), 'holder' => Setting::get('bank_account_holder')],
        ]);
    }

    /** Simpan bukti transfer di penyimpanan privat. */
    public function uploadProof(PaymentProofRequest $request, OrderGroup $group, PaymentService $payments): RedirectResponse
    {
        $this->authorize('update', $group);
        $payments->submitProof($group->payment, $request->safe()->except('proof') + ['proof_path' => $request->file('proof')->store('payment-proofs')]);

        return back()->with('success', 'Bukti pembayaran terkirim dan menunggu verifikasi admin.');
    }
}
