<?php

// Tujuan file: keputusan sengketa (UC-32).

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ComplaintDecisionRequest;
use App\Models\OrderComplaint;
use App\Services\OrderWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminComplaintController extends Controller
{
    /** Daftar komplain. */
    public function index(): View
    {
        return view('admin.complaints.index', ['complaints' => OrderComplaint::with(['order.store', 'buyer'])->orderByRaw("status IN ('open','waiting_admin') desc")->latest()->paginate(15)]);
    }

    /** Perbandingan bukti kedua pihak. */
    public function show(OrderComplaint $complaint): View
    {
        return view('admin.complaints.show', ['complaint' => $complaint->load(['order.items', 'order.store', 'buyer', 'resolver'])]);
    }

    /** Putuskan sengketa. */
    public function decide(ComplaintDecisionRequest $request, OrderComplaint $complaint, OrderWorkflowService $workflow): RedirectResponse
    {
        $refund = $request->validated('decision') === 'refund';
        $workflow->decideComplaint($request->user(), $complaint, $refund, $request->validated('admin_decision'));

        return back()->with('success', $refund ? 'Refund disetujui.' : 'Dana diteruskan ke penjual.');
    }
}
