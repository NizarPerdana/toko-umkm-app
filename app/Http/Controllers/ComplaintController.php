<?php

// Tujuan file: pengajuan komplain pembeli (UC-30).

namespace App\Http\Controllers;

use App\Http\Requests\ComplaintRequest;
use App\Models\Order;
use App\Services\OrderWorkflowService;
use Illuminate\Http\RedirectResponse;

class ComplaintController extends Controller
{
    /** Simpan komplain dan tahan dana pesanan. */
    public function store(ComplaintRequest $request, Order $order, OrderWorkflowService $workflow): RedirectResponse
    {
        $this->authorize('complain', $order);
        $workflow->complain($order, $request->safe()->only(['reason', 'description']) + ['evidence_path' => $request->file('evidence')->store('complaints')]);

        return back()->with('success', 'Komplain diajukan dan dana pesanan ditahan.');
    }
}
