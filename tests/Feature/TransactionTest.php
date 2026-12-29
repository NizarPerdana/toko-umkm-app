<?php

// Tujuan file: alur transaksi kritis - pemecahan pesanan, stok, escrow, refund, pencairan, dan isolasi antar toko.

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Exceptions\BusinessException;
use App\Models\Order;
use App\Models\OrderGroup;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreWallet;
use App\Models\Voucher;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\OrderWorkflowService;
use App\Services\PaymentService;
use App\Services\ReportService;
use App\Services\WalletService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    /** Buat checkout berisi satu produk tanpa varian dari tiap toko. */
    private function checkout(array $storeIds = [1, 2], array $extra = [], int $quantity = 2): OrderGroup
    {
        $buyer = $this->account('pembeli1');
        foreach ($storeIds as $id) {
            $product = Product::where(['store_id' => $id, 'has_variants' => false])->where('stock', '>', 20)->first();
            app(CartService::class)->addItem($buyer, ['product_id' => $product->id, 'quantity' => $quantity]);
        }

        return app(CheckoutService::class)->process($buyer, $extra + ['address_id' => $buyer->addresses()->value('id'), 'shipping' => []]);
    }

    private function pay(OrderGroup $group): void
    {
        app(PaymentService::class)->submitProof($group->payment, ['proof_path' => 'x.png']);
        app(PaymentService::class)->verify($this->account('admin'), $group->payment->fresh(), 'approve', null);
    }

    private function wallet(int $storeId): StoreWallet
    {
        return StoreWallet::firstWhere('store_id', $storeId);
    }

    public function test_checkout_memecah_pesanan_per_toko_dan_mengurangi_stok(): void
    {
        $before = Product::pluck('stock', 'id');
        $group = $this->checkout();

        $this->assertCount(2, $group->orders);
        $this->assertEquals($group->orders->sum('total_amount'), $group->grand_total);
        $this->assertEquals($group->grand_total, $group->payment->amount);
        foreach ($group->orders->flatMap->items as $item) {
            $this->assertSame($before[$item->product_id] - 2, $item->product->fresh()->stock);
            $this->assertDatabaseHas('stock_movements', ['product_id' => $item->product_id, 'type' => 'sale', 'qty_change' => -2, 'reference_id' => $item->order_id]);
        }
        $this->assertSame(0, $this->account('pembeli1')->cart->items()->count());
    }

    public function test_checkout_gagal_total_bila_stok_kurang(): void
    {
        $buyer = $this->account('pembeli1');
        $products = Product::where('has_variants', false)->whereIn('store_id', [1, 2])->where('stock', '>', 5)->get()->unique('store_id');
        $products->each(fn ($p) => app(CartService::class)->addItem($buyer, ['product_id' => $p->id, 'quantity' => 3]));
        $products->last()->update(['stock' => 1]);
        $orders = Order::count();

        try {
            app(CheckoutService::class)->process($buyer, ['address_id' => $buyer->addresses()->value('id'), 'shipping' => []]);
            $this->fail('Checkout seharusnya ditolak.');
        } catch (BusinessException $e) {
            $this->assertStringContainsString('tidak mencukupi', $e->getMessage());
        }

        $this->assertSame($orders, Order::count());
        $this->assertSame($products->first()->stock, $products->first()->fresh()->stock);
        $this->assertSame(2, $buyer->cart->items()->count());
    }

    public function test_dana_ditahan_lalu_dilepas_sekali_setelah_selesai(): void
    {
        $group = $this->checkout([1]);
        $order = $group->orders->first();
        $start = $this->wallet(1);
        $this->pay($group);
        $this->assertEquals($start->pending_balance + $order->seller_net_amount, $this->wallet(1)->pending_balance);

        $flow = app(OrderWorkflowService::class);
        $flow->pack($order);
        $flow->ship($order, 'Kurir Uji', 'R1');
        $flow->completeByBuyer($order);
        app(WalletService::class)->releaseOrderFunds($order->fresh());

        $end = $this->wallet(1);
        $this->assertEquals($start->pending_balance, $end->pending_balance);
        $this->assertEquals($start->available_balance + $order->seller_net_amount, $end->available_balance);
        $this->assertEquals(round(($order->products_subtotal - $order->store_discount) * 0.05), $order->commission_amount);
    }

    public function test_pembatalan_setelah_dibayar_mengembalikan_stok_dan_membuat_refund(): void
    {
        $voucher = Voucher::firstWhere('code', 'TOKOKITA10');
        $group = $this->checkout([1, 3], ['platform_voucher' => $voucher->code]);
        $this->assertGreaterThan(0, $group->platform_discount);
        $stocks = Product::pluck('stock', 'id');
        $this->pay($group);
        $flow = app(OrderWorkflowService::class);
        $group->orders->each(fn ($order) => $flow->cancelByBuyer($order, 'Berubah pikiran'));

        foreach ($group->orders->flatMap->items as $item) {
            $this->assertSame($stocks[$item->product_id] + 2, $item->product->fresh()->stock);
        }
        $refunds = $group->orders->map(fn ($order) => $order->refund()->first());
        $this->assertEqualsWithDelta($group->grand_total, $refunds->sum('amount'), 1);

        $storeId = $group->orders[0]->store_id;
        $before = $this->wallet($storeId)->pending_balance;
        app(WalletService::class)->completeRefund($this->account('admin'), $refunds[0], $refunds[0]->amount, 'T1', 'x.png');
        $this->assertEquals($before - $group->orders[0]->seller_net_amount, $this->wallet($storeId)->pending_balance);
        app(WalletService::class)->completeRefund($this->account('admin'), $refunds[1], $refunds[1]->amount, 'T2', 'x.png');
        $this->assertSame(PaymentStatus::REFUNDED, $group->payment->fresh()->status);
    }

    public function test_batal_satu_pesanan_sebelum_bayar_mengurangi_tagihan(): void
    {
        $group = $this->checkout();
        [$first, $second] = $group->orders;
        app(OrderWorkflowService::class)->cancelByBuyer($first, 'Tidak jadi');

        $this->assertEquals($second->total_amount, $group->payment->fresh()->amount);
        $this->assertSame(OrderStatus::MENUNGGU_PEMBAYARAN, $second->fresh()->status);
        $this->assertNull($first->refund);
    }

    public function test_scheduler_membatalkan_tagihan_kedaluwarsa(): void
    {
        $group = $this->checkout([1]);
        $item = $group->orders->first()->items->first();
        $stock = $item->product->fresh()->stock;
        $this->travel(25)->hours();
        $this->artisan('orders:expire-unpaid')->assertSuccessful();

        $this->assertSame(PaymentStatus::EXPIRED, $group->payment->fresh()->status);
        $this->assertSame(OrderStatus::DIBATALKAN, $group->orders->first()->fresh()->status);
        $this->assertSame($stock + 2, $item->product->fresh()->stock);
    }

    public function test_scheduler_menyelesaikan_pesanan_yang_lama_dikirim(): void
    {
        $group = $this->checkout([1]);
        $this->pay($group);
        $order = $group->orders->first();
        app(OrderWorkflowService::class)->pack($order);
        app(OrderWorkflowService::class)->ship($order, 'Kurir', 'R2');
        $this->travel(8)->days();
        $this->artisan('orders:auto-complete')->assertSuccessful();

        $this->assertSame(OrderStatus::SELESAI, $order->fresh()->status);
        $this->assertTrue($order->fresh()->is_auto_completed);
    }

    public function test_pencairan_dana_divalidasi_dan_saldo_ditahan(): void
    {
        $seller = $this->account('penjual1');
        $wallet = $this->wallet(1);
        $account = $seller->store->bankAccounts()->first();
        $this->actingAs($seller);

        $this->post('/seller/withdrawals', ['bank_account_id' => $account->id, 'amount' => $wallet->available_balance + 1])->assertSessionHas('error');
        $this->post('/seller/withdrawals', ['bank_account_id' => $account->id, 'amount' => 1000])->assertSessionHas('error');
        $this->post('/seller/withdrawals', ['bank_account_id' => Store::find(2)->bankAccounts()->value('id'), 'amount' => 60000])->assertNotFound();
        $this->post('/seller/withdrawals', ['bank_account_id' => $account->id, 'amount' => 60000])->assertSessionHas('success');
        $this->assertEquals($wallet->available_balance - 60000, $this->wallet(1)->available_balance);

        $withdrawal = $seller->store->withdrawals()->latest('id')->first();
        $this->actingAs($this->account('admin'))->post("/admin/withdrawals/{$withdrawal->id}/reject", ['reason' => 'Rekening tidak cocok'])->assertSessionHas('success');
        $this->assertEquals($wallet->available_balance, $this->wallet(1)->available_balance);
        $this->post("/admin/withdrawals/{$withdrawal->id}/reject", ['reason' => 'Coba ulangi lagi'])->assertSessionHas('error');
    }

    public function test_penjual_tidak_dapat_menyentuh_data_toko_lain(): void
    {
        $other = Product::firstWhere('store_id', 2);
        $order = Order::firstWhere('store_id', 2);
        $this->actingAs($this->account('penjual1'));

        $this->get("/seller/products/{$other->id}/edit")->assertForbidden();
        $this->delete("/seller/products/{$other->id}")->assertForbidden();
        $this->get("/seller/orders/{$order->id}")->assertForbidden();
        $this->post("/seller/orders/{$order->id}/pack")->assertForbidden();
        $this->get("/orders/{$order->id}/invoice-pdf")->assertStatus($order->user_id === auth()->id() ? 200 : 403);
        $this->post('/seller/inventory/adjust', ['product_id' => $other->id, 'type' => 'in', 'qty' => 5, 'reason' => 'x'])->assertForbidden();
        $this->get('/seller/vouchers/'.Voucher::firstWhere('store_id', 2)->id.'/edit')->assertForbidden();
    }

    public function test_pembeli_tidak_dapat_membuka_pesanan_dan_bukti_orang_lain(): void
    {
        $order = Order::whereHas('orderGroup.payment', fn ($q) => $q->whereNotNull('proof_path'))->first();
        $stranger = $this->account('pembeli1')->id === $order->user_id ? $this->account('pembeli2') : $this->account('pembeli1');
        $this->actingAs($stranger);

        $this->get("/orders/{$order->id}")->assertForbidden();
        $this->get("/pembayaran/{$order->orderGroup->group_code}")->assertForbidden();
        $this->get("/berkas/payment/{$order->orderGroup->payment->id}")->assertForbidden();
        $this->actingAs($order->buyer)->get("/berkas/payment/{$order->orderGroup->payment->id}")->assertOk();
    }

    public function test_aturan_voucher(): void
    {
        $buyer = $this->account('pembeli1');
        app(CartService::class)->addItem($buyer, ['product_id' => Product::where(['store_id' => 1, 'has_variants' => false])->where('stock', '>', 3)->orderByDesc('base_price')->first()->id, 'quantity' => 1]);
        $this->actingAs($buyer);

        $this->postJson('/checkout/apply-voucher', ['code' => 'TIDAKADA', 'scope' => 'platform'])->assertUnprocessable();
        $this->postJson('/checkout/apply-voucher', ['code' => 'LEWAT', 'scope' => 'platform'])->assertUnprocessable()->assertJsonFragment(['message' => 'Voucher belum aktif atau sudah kedaluwarsa.']);
        $this->postJson('/checkout/apply-voucher', ['code' => 'HEMAT2', 'scope' => 'store', 'store_id' => 1])->assertUnprocessable();
        $this->postJson('/checkout/apply-voucher', ['code' => 'hemat1', 'scope' => 'store', 'store_id' => 1])->assertOk()->assertJson(['discount' => 10000]);
    }

    public function test_buku_besar_selalu_cocok_dengan_saldo(): void
    {
        foreach (StoreWallet::all() as $wallet) {
            $sum = $wallet->transactions()->selectRaw('SUM(credit) - SUM(debit) total')->value('total');
            $this->assertEquals($wallet->available_balance, $sum);
            $this->assertEquals($wallet->available_balance, $wallet->transactions()->latest('id')->value('balance_after'));
        }
        foreach (Product::where('has_variants', false)->get() as $product) {
            $this->assertEquals($product->stock, $product->stockMovements()->sum('qty_change'), $product->name);
        }
    }

    public function test_angka_laporan_cocok_dengan_sql_mentah(): void
    {
        $filter = ['from' => now()->subYear(), 'to' => now()];
        $raw = DB::selectOne("SELECT COUNT(*) n, SUM(products_subtotal) gross, SUM(products_subtotal - store_discount - commission_amount) net, SUM(commission_amount) commission FROM orders WHERE store_id = 1 AND status = 'selesai' AND created_at BETWEEN ? AND ?", [$filter['from'], $filter['to']]);
        $reports = app(ReportService::class);
        $sales = $reports->getDataset('sales', $filter, 1);

        $this->assertEquals($raw->n, $sales['rows']->count());
        $this->assertEquals($raw->gross, $sales['totals']['gross']);
        $this->assertEquals($raw->net, $sales['totals']['net']);
        $this->assertEquals($raw->gross, array_sum($sales['charts'][0]['series'][0]['data']));
        foreach (['products' => 'revenue', 'categories' => 'revenue', 'customers' => 'spent'] as $slug => $column) {
            $this->assertEquals($raw->gross, $reports->getDataset($slug, $filter, 1)['totals'][$column], $slug);
        }
        $this->assertEquals($raw->gross, $reports->getSellerDashboard(1, $filter)['kpi'][0]['value']);
        $all = DB::selectOne("SELECT SUM(products_subtotal) gmv, SUM(commission_amount) commission FROM orders WHERE status = 'selesai' AND created_at BETWEEN ? AND ?", [$filter['from'], $filter['to']]);
        $this->assertEquals($all->gmv, $reports->getDataset('stores', $filter)['totals']['gmv']);
        $this->assertEquals($all->commission, $reports->getDataset('commissions', $filter)['totals']['commission']);
        $this->assertEquals(DB::table('orders')->where('status', 'selesai')->sum('products_subtotal'), DB::table('monthly_sales_summaries')->sum('total_revenue'));
    }

    public function test_komplain_sampai_keputusan_refund(): void
    {
        Storage::fake('local');
        $group = $this->checkout([1]);
        $this->pay($group);
        $order = $group->orders->first();
        app(OrderWorkflowService::class)->pack($order);
        app(OrderWorkflowService::class)->ship($order, 'Kurir', 'R3');

        $this->actingAs($this->account('pembeli1'))->post("/orders/{$order->id}/complaints", ['reason' => 'Barang rusak', 'description' => 'Kemasan robek dan isi rusak.', 'evidence' => UploadedFile::fake()->image('bukti.jpg')])->assertSessionHas('success');
        $this->post("/orders/{$order->id}/confirm-received")->assertForbidden();
        $complaint = $order->complaint()->first();
        $this->actingAs($this->account('penjual1'))->post("/seller/complaints/{$complaint->id}/respond", ['seller_response' => 'Kami setuju mengembalikan dana.'])->assertSessionHas('success');
        $this->actingAs($this->account('admin'))->post("/admin/complaints/{$complaint->id}/decide", ['decision' => 'refund', 'admin_decision' => 'Bukti pembeli kuat.'])->assertSessionHas('success');

        $this->assertSame(OrderStatus::DIKEMBALIKAN, $order->fresh()->status);
        $this->assertDatabaseHas('refunds', ['order_id' => $order->id, 'status' => 'pending']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'complaint.resolved_refund', 'auditable_id' => $complaint->id]);
    }
}
