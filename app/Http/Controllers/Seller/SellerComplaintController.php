<?php

// Tujuan file: tanggapan komplain (UC-31).

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\ComplaintResponseRequest;
use App\Models\OrderComplaint;
use App\Services\OrderWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerComplaintController extends Controller
{
    /** Daftar komplain toko. */
    public function index(Request $request): View
    {
        return view('seller.complaints.index', ['complaints' => OrderComplaint::whereHas('order', fn ($q) => $q->where('store_id', $request->user()->store->id))->with('order.buyer')->latest()->paginate(15)]);
    }

    /** Detail komplain. */
    public function show(OrderComplaint $complaint): View
    {
        $this->authorize('view', $complaint);

        return view('seller.complaints.show', ['complaint' => $complaint->load(['order.items', 'buyer'])]);
    }

    /** Kirim tanggapan. */
    public function respond(ComplaintResponseRequest $request, OrderComplaint $complaint, OrderWorkflowService $workflow): RedirectResponse
    {
        $this->authorize('respond', $complaint);
        $workflow->respondComplaint($complaint, $request->validated('seller_response'), $request->file('evidence')?->store('complaints'));

        return back()->with('success', 'Tanggapan terkirim. Menunggu keputusan admin.');
    }
}
