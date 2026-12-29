<?php

// Tujuan file: dokumen PDF pesanan: invoice dan label pengiriman (UC-23, UC-27).

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class OrderDocumentController extends Controller
{
    /** Unduh invoice. Harga dan nama memakai snapshot transaksi. */
    public function invoicePdf(Order $order): Response
    {
        $this->authorize('view', $order);

        return Pdf::loadView('reports.invoice', ['order' => $order->load(['items', 'store', 'buyer', 'orderGroup.payment'])])->setPaper('a4')->download("invoice-{$order->invoice_no}.pdf");
    }

    /** Unduh label pengiriman sekaligus surat jalan. */
    public function shippingLabelPdf(Order $order): Response
    {
        $this->authorize('manage', $order);

        return Pdf::loadView('reports.shipping-label', ['order' => $order->load(['items', 'store'])])->setPaper('a5', 'landscape')->download("label-{$order->invoice_no}.pdf");
    }
}
