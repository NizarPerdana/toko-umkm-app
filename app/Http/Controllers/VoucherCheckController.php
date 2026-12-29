<?php

// Tujuan file: cek voucher sebelum checkout (UC-14).

namespace App\Http\Controllers;

use App\Enums\VoucherScope;
use App\Http\Requests\ApplyVoucherRequest;
use App\Services\CartService;
use App\Services\VoucherService;
use Illuminate\Http\JsonResponse;

class VoucherCheckController extends Controller
{
    /** Hitung potongan dari isi keranjang di server, bukan dari angka yang dikirim browser. */
    public function apply(ApplyVoucherRequest $request, CartService $cart, VoucherService $vouchers): JsonResponse
    {
        $scope = VoucherScope::from($request->validated('scope'));
        $storeId = $request->integer('store_id') ?: null;
        $items = $cart->selectedItems($request->user())->when($storeId, fn ($c) => $c->where('store_id', $storeId));
        $result = $vouchers->validateAndCalculate($request->user(), $request->validated('code'), $scope, $storeId, $items->sum('subtotal'));

        return response()->json(['discount' => $result['discount'], 'message' => "{$result['voucher']->name}: potongan ".rupiah($result['discount'])]);
    }
}
