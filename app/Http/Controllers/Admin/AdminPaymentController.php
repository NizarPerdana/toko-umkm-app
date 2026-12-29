<?php

// Tujuan file: verifikasi pembayaran (UC-18).

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\DecisionRequest;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPaymentController extends Controller
{
    /** Daftar pembayaran; yang menunggu verifikasi tampil lebih dulu. */
    public function index(Request $request): View
    {
        $payments = Payment::with('orderGroup.buyer')
            ->when(PaymentStatus::tryFrom((string) $request->query('status')), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('q'), fn ($q, $key) => $q->whereHas('orderGroup', fn ($g) => $g->where('group_code', 'like', "%{$key}%")))
            ->orderByRaw("status = 'pending' desc")->latest()->paginate(15)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    /** Detail pembayaran dan buktinya. */
    public function show(Payment $payment): View
    {
        return view('admin.payments.show', ['payment' => $payment->load(['orderGroup.orders.items', 'orderGroup.buyer', 'verifier'])]);
    }

    /** Terima atau tolak. */
    public function verify(DecisionRequest $request, Payment $payment, PaymentService $payments): RedirectResponse
    {
        $payments->verify($request->user(), $payment, $request->validated('decision'), $request->validated('reason'));

        return back()->with('success', $request->validated('decision') === 'approve' ? 'Pembayaran disetujui.' : 'Bukti pembayaran ditolak.');
    }
}
