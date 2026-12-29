<?php

// Tujuan file: pesanan masuk penjual (UC-24 s.d. UC-26).

namespace App\Http\Controllers\Seller;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReasonRequest;
use App\Http\Requests\ShipOrderRequest;
use App\Models\Order;
use App\Services\OrderWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerOrderController extends Controller
{
    public function __construct(private OrderWorkflowService $workflow)
    {
    }

    /** Daftar pesanan toko. */
    public function index(Request $request): View
    {
        $orders = $request->user()->store->orders()->with(['buyer', 'items'])
            ->when(OrderStatus::tryFrom((string) $request->query('status')), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('q'), fn ($q, $key) => $q->where('invoice_no', 'like', "%{$key}%"))
            ->latest()->latest('id')->paginate(15)->withQueryString();

        return view('seller.orders.index', compact('orders'));
    }

    /** Detail pesanan. */
    public function show(Order $order): View
    {
        $this->authorize('manage', $order);

        return view('seller.orders.show', ['order' => $order->load(['items', 'buyer', 'statusHistories.actor', 'complaint', 'refund'])]);
    }

    /** Mulai kemas. */
    public function pack(Order $order): RedirectResponse
    {
        $this->authorize('manage', $order);
        $this->workflow->pack($order);

        return back()->with('success', 'Pesanan ditandai sedang dikemas.');
    }

    /** Tolak pesanan dan jadwalkan refund. */
    public function reject(ReasonRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('manage', $order);
        $this->workflow->rejectBySeller($order, $request->validated('reason'));

        return back()->with('success', 'Pesanan ditolak dan refund dijadwalkan.');
    }

    /** Kirim pesanan. */
    public function ship(ShipOrderRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('manage', $order);
        $this->workflow->ship($order, $request->validated('courier_name'), $request->validated('tracking_number'));

        return back()->with('success', 'Pesanan dikirim.');
    }
}
