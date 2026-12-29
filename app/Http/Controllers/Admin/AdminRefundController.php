<?php

// Tujuan file: proses refund (UC-20).

namespace App\Http\Controllers\Admin;

use App\Enums\RefundStatus;
use App\Exceptions\BusinessException;
use App\Http\Controllers\Controller;
use App\Http\Requests\TransferProofRequest;
use App\Models\Refund;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminRefundController extends Controller
{
    /** Daftar refund. */
    public function index(Request $request): View
    {
        return view('admin.refunds.index', ['refunds' => Refund::with(['order.buyer'])->when(RefundStatus::tryFrom((string) $request->query('status')), fn ($q, $status) => $q->where('status', $status))->orderByRaw("status = 'pending' desc")->latest()->paginate(15)->withQueryString()]);
    }

    /** Detail refund. */
    public function show(Refund $refund): View
    {
        return view('admin.refunds.show', ['refund' => $refund->load(['order.buyer', 'order.store', 'payment', 'processor'])]);
    }

    /** Tandai selesai beserta bukti transfer; nominal tidak boleh melebihi hak pembeli. */
    public function complete(TransferProofRequest $request, Refund $refund, WalletService $wallet): RedirectResponse
    {
        $amount = (float) $request->validated('amount', $refund->amount);

        if ($amount > $refund->amount) {
            throw new BusinessException('Nominal refund melebihi pembayaran pembeli ('.rupiah($refund->amount).').');
        }
        $wallet->completeRefund($request->user(), $refund, $amount, $request->validated('transfer_reference'), $request->file('proof')->store('refund-proofs'));

        return redirect()->route('admin.refunds.index')->with('success', 'Refund selesai.');
    }
}
