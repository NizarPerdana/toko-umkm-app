<?php

// Tujuan file: menampilkan berkas privat (bukti transfer, dokumen toko) hanya kepada pihak terkait.

namespace App\Http\Controllers;

use App\Models\OrderComplaint;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Store;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PrivateFileController extends Controller
{
    /** Tampilkan berkas setelah memeriksa hak akses. */
    public function show(Request $request, string $type, int $id): Response
    {
        // Setiap jenis: [path berkas, daftar id pengguna selain admin yang boleh melihat]
        [$path, $allowed] = match ($type) {
            'payment' => (fn ($p) => [$p->proof_path, [$p->orderGroup->user_id]])(Payment::findOrFail($id)),
            'refund' => (fn ($r) => [$r->proof_path, [$r->order->user_id, $r->order->store->user_id]])(Refund::findOrFail($id)),
            'withdrawal' => (fn ($w) => [$w->proof_path, [$w->store->user_id]])(Withdrawal::findOrFail($id)),
            'store' => (fn ($s) => [$s->verification_doc_path, [$s->user_id]])(Store::findOrFail($id)),
            'complaint' => (fn ($c) => [$c->evidence_path, [$c->user_id, $c->order->store->user_id]])(OrderComplaint::findOrFail($id)),
            'complaint-reply' => (fn ($c) => [$c->seller_evidence_path, [$c->user_id, $c->order->store->user_id]])(OrderComplaint::findOrFail($id)),
            default => abort(404),
        };

        abort_unless($request->user()->isAdmin() || in_array($request->user()->id, $allowed, true), 403);
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, ['X-Content-Type-Options' => 'nosniff']);
    }
}
