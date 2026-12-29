<?php

// Tujuan file: pesanan pembeli (UC-21, UC-22, UC-28).

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\ReasonRequest;
use App\Models\Order;
use App\Services\OrderWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private OrderWorkflowService $workflow)
    {
    }

    /** Daftar pesanan dengan filter status dan pencarian invoice. */
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()->with(['items', 'store', 'orderGroup.payment'])
            ->when(OrderStatus::tryFrom((string) $request->query('status')), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('q'), fn ($q, $key) => $q->where('invoice_no', 'like', "%{$key}%"))
            ->latest()->latest('id')->paginate(10)->withQueryString();

        return view('buyer.orders.index', compact('orders'));
    }

    /** Detail dan pelacakan pesanan. */
    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return view('buyer.orders.show', ['order' => $order->load(['items.review', 'store', 'statusHistories', 'complaint', 'refund', 'orderGroup.payment'])]);
    }

    /** Batalkan pesanan. */
    public function cancel(ReasonRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('cancel', $order);
        $this->workflow->cancelByBuyer($order, $request->validated('reason'));

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    /** Konfirmasi barang diterima. */
    public function confirmReceived(Order $order): RedirectResponse
    {
        $this->authorize('confirm', $order);
        $this->workflow->completeByBuyer($order);

        return back()->with('success', 'Terima kasih. Silakan beri ulasan produk.');
    }
}
