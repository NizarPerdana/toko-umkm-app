<?php

// Tujuan file: riwayat transaksi 12 bulan dengan menjalankan alur bisnis yang sebenarnya.

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\RefundStatus;
use App\Enums\StockMovementType;
use App\Models\Order;
use App\Models\OrderGroup;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Refund;
use App\Models\Store;
use App\Models\User;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\InventoryService;
use App\Services\OrderWorkflowService;
use App\Services\PaymentService;
use App\Services\WalletService;
use Closure;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use SplPriorityQueue;

class OrderSeeder extends Seeder
{
    private const PROOF = 'seed/contoh-bukti.png';

    /** Antrean kejadian berurutan waktu, sehingga saldo dan stok berjalan sesuai kronologi. */
    private SplPriorityQueue $events;

    private Carbon $present;

    private User $admin;

    public function __construct(
        private CartService $cart,
        private CheckoutService $checkout,
        private PaymentService $payments,
        private OrderWorkflowService $workflow,
        private WalletService $wallet,
        private InventoryService $inventory,
    ) {
    }

    /** Simulasikan sekitar 240 checkout; kejadian di masa depan tidak dijalankan sehingga statusnya bervariasi. */
    public function run(): void
    {
        mt_srand(2026);
        $this->present = now();
        $this->events = new SplPriorityQueue();
        $this->admin = User::firstWhere('email', 'admin@tokokita.test');
        $this->createProof();
        $buyers = User::where('email', 'like', 'pembeli%')->get()->all();

        for ($i = 0; $i < 230; $i++) {
            // Akar kuadrat membuat pesanan makin ramai mendekati hari ini, seperti toko yang bertumbuh.
            $daysAgo = (1 - sqrt(mt_rand(0, 1000) / 1000)) * 360;
            $this->at($this->present->copy()->subMinutes((int) ($daysAgo * 1440) + 40), fn () => $this->shop($buyers[mt_rand(0, 11)]));
        }
        // Pesanan segar supaya setiap tahap (bayar, kemas, kirim, komplain) punya contoh saat demo.
        for ($i = 0; $i < 14; $i++) {
            $this->at($this->present->copy()->subHours(4 + $i * 7), fn () => $this->shop($buyers[mt_rand(0, 11)]));
        }
        foreach (Store::active()->get() as $store) {
            for ($month = 10; $month >= 0; $month--) {
                $this->at($this->present->copy()->subMonths($month)->subDays(mt_rand(1, 3)), fn () => $this->withdraw($store));
                $this->at($this->present->copy()->subMonths($month)->subDays(12), fn () => $this->restock($store));
            }
        }

        while (! $this->events->isEmpty()) {
            [$time, $action] = $this->events->extract();
            Carbon::setTestNow($time);
            $action();
        }

        // Beberapa produk dibuat menipis dan habis agar peringatan stok terlihat saat demo.
        foreach (Store::active()->get() as $store) {
            $this->as($store->owner, fn () => $store->products()->where('has_variants', false)->limit(3)->get()
                ->each(fn (Product $product, int $i) => $i < 2 || $this->inventory->adjustManual($store->owner, $product, StockMovementType::OPNAME, $store->id % 5, 'Hasil hitung fisik gudang')));
        }

        Carbon::setTestNow();
        auth()->guard()->forgetUser();
        // Notifikasi lama dianggap sudah dibaca; yang tiga hari terakhir tetap baru.
        DB::table('notifications')->where('created_at', '<', now()->subDays(3))->update(['read_at' => now()]);
        Storage::disk('local')->put('seed/.gitignore', "*\n");
    }

    /** Jadwalkan kejadian; yang melewati saat ini diabaikan. */
    private function at(Carbon $time, Closure $action): void
    {
        if ($time <= $this->present) {
            $this->events->insert([$time, $action], -$time->getTimestamp());
        }
    }

    /** Waktu acak beberapa jam setelah sekarang. */
    private function later(int $minHours, int $maxHours): Carbon
    {
        return now()->addMinutes(mt_rand($minHours * 60, $maxHours * 60));
    }

    /** Jalankan aksi sebagai pengguna tertentu agar jejak pelakunya benar. */
    private function as(User $user, Closure $action): void
    {
        auth()->setUser($user);
        $action();
    }

    /** Satu pembeli berbelanja dari satu atau dua toko. */
    private function shop(User $buyer): void
    {
        $stores = Store::active()->where('verified_at', '<', now()->subHours(4))->inRandomOrder(mt_rand())->limit(mt_rand(1, 4) === 1 ? 2 : 1)->get();

        foreach ($stores as $store) {
            foreach ($store->products()->where('stock', '>', 12)->inRandomOrder(mt_rand())->limit(mt_rand(1, 2))->get() as $product) {
                $variant = $product->has_variants ? $product->variants()->where('stock', '>', 4)->first() : null;
                if (! $product->has_variants || $variant) {
                    $this->cart->addItem($buyer, ['product_id' => $product->id, 'variant_id' => $variant?->id, 'quantity' => mt_rand(1, 3)]);
                }
            }
        }

        $items = $this->cart->selectedItems($buyer);
        if ($items->isEmpty()) {
            return;
        }

        $storeVouchers = $items->groupBy('store_id')->filter(fn ($group, $id) => $group->sum('subtotal') >= 80000 && mt_rand(1, 5) === 1 && DB::table('voucher_usages')->join('vouchers', 'vouchers.id', '=', 'voucher_id')->where(['user_id' => $buyer->id, 'code' => "HEMAT{$id}"])->count() < 5)->map(fn ($group, $id) => "HEMAT{$id}")->all();
        $canUsePlatform = $items->sum('subtotal') >= 130000 && mt_rand(1, 5) === 1 && DB::table('voucher_usages')->join('vouchers', 'vouchers.id', '=', 'voucher_id')->where(['user_id' => $buyer->id, 'code' => 'TOKOKITA10'])->count() < 5;
        $group = null;
        $this->as($buyer, function () use (&$group, $buyer, $storeVouchers, $canUsePlatform) {
            $group = $this->checkout->process($buyer, [
                'address_id' => $buyer->addresses()->value('id'), 'shipping' => [], 'store_vouchers' => $storeVouchers, 'platform_voucher' => $canUsePlatform ? 'TOKOKITA10' : null,
            ]);
        });

        match (true) {
            mt_rand(1, 100) <= 7 => $this->at(now()->addHours(25), fn () => $this->payments->expireUnpaid()),
            default => $this->at($this->later(0, 6), fn () => $this->pay($group)),
        };
    }

    /** Unggah bukti lalu verifikasi admin. */
    private function pay(OrderGroup $group): void
    {
        $this->as($group->buyer, fn () => $this->payments->submitProof($group->payment, [
            'sender_bank' => 'Bank Contoh', 'sender_account_name' => $group->buyer->name, 'transferred_amount' => $group->grand_total, 'transferred_at' => now(), 'proof_path' => self::PROOF,
        ]));
        $this->at($this->later(1, 10), function () use ($group) {
            $this->as($this->admin, fn () => $this->payments->verify($this->admin, $group->payment->fresh(), 'approve', null));
            $group->orders()->get()->each(fn ($order) => $this->fulfil($order));
        });
    }

    /** Lanjutan pesanan lunas: dikirim, dibatalkan, atau ditolak. */
    private function fulfil(Order $order): void
    {
        $seller = $order->store->owner;
        $luck = mt_rand(1, 100);

        if ($luck <= 4) {
            $reason = ['Salah pilih varian', 'Ingin mengubah alamat', 'Menemukan harga lain'][mt_rand(0, 2)];
            $this->at($this->later(1, 3), fn () => $this->as($order->buyer, fn () => $this->workflow->cancelByBuyer($order, $reason)));
            $this->scheduleRefund($order);

            return;
        }
        if ($luck <= 7) {
            $this->at($this->later(1, 6), fn () => $this->as($seller, fn () => $this->workflow->rejectBySeller($order, 'Bahan baku habis')));
            $this->scheduleRefund($order);

            return;
        }

        $this->at($pack = $this->later(3, 20), fn () => $this->as($seller, fn () => $this->workflow->pack($order)));
        $this->at($ship = $pack->copy()->addHours(mt_rand(3, 24)), fn () => $this->as($seller, fn () => $this->workflow->ship($order, ['Kurir Lokal', 'Kurir Antar Pulau'][mt_rand(0, 1)], 'RESI'.mt_rand(10000000, 99999999))));
        $arrive = $ship->copy()->addHours(mt_rand(24, 96));

        if ($luck <= 13) {
            $this->at($arrive, fn () => $this->complain($order));
        } elseif ($luck <= 22) {
            $this->at($ship->copy()->addDays(7)->addHour(), fn () => $this->workflow->autoCompleteExpired());
        } else {
            $this->at($arrive, fn () => $this->as($order->buyer, fn () => $this->workflow->completeByBuyer($order)));
            $this->at($arrive->copy()->addHours(mt_rand(2, 30)), fn () => $this->review($order));
        }
    }

    /** Komplain, tanggapan penjual, dan keputusan admin. */
    private function complain(Order $order): void
    {
        $reason = ['Barang rusak', 'Barang tidak sesuai', 'Jumlah kurang'][mt_rand(0, 2)];
        $complaint = null;
        $this->as($order->buyer, function () use (&$complaint, $order, $reason) {
            $complaint = $this->workflow->complain($order, ['reason' => $reason, 'description' => "{$reason} saat paket dibuka.", 'evidence_path' => self::PROOF]);
        });
        $this->at($reply = $this->later(5, 24), fn () => $this->as($order->store->owner, fn () => $this->workflow->respondComplaint($complaint, 'Kami sudah memeriksa dan menunggu keputusan admin.', null)));
        $this->at($reply->copy()->addHours(20), function () use ($complaint, $order) {
            $this->as($this->admin, fn () => $this->workflow->decideComplaint($this->admin, $complaint, mt_rand(1, 3) > 1, 'Keputusan berdasarkan bukti kedua pihak.'));
            $this->scheduleRefund($order);
        });
    }

    /** Admin mentransfer refund sekitar dua hari kemudian. */
    private function scheduleRefund(Order $order): void
    {
        $this->at(now()->addHours(50), function () use ($order) {
            $refund = Refund::firstWhere(['order_id' => $order->id, 'status' => RefundStatus::PENDING]);
            $refund && $this->as($this->admin, fn () => $this->wallet->completeRefund($this->admin, $refund, $refund->amount, 'TRF'.mt_rand(100000, 999999), self::PROOF));
        });
    }

    /** Sebagian besar pembeli memberi ulasan. */
    private function review(Order $order): void
    {
        if (mt_rand(1, 100) > 70 || $order->fresh()->status !== OrderStatus::SELESAI) {
            return;
        }
        $texts = [5 => 'Bagus sekali, sesuai foto dan rapi.', 4 => 'Kualitas baik, pengiriman cukup cepat.', 3 => 'Cukup sesuai harga.', 2 => 'Kemasan kurang rapi.'];
        foreach ($order->items as $item) {
            /** @var OrderItem $item */
            $rating = [5, 5, 5, 4, 4, 4, 3, 2][mt_rand(0, 7)];
            $review = $item->review()->create(['product_id' => $item->product_id, 'store_id' => $order->store_id, 'user_id' => $order->user_id, 'rating' => $rating, 'comment' => $texts[$rating]]);
            if (mt_rand(1, 3) === 1) {
                $review->update(['seller_reply' => 'Terima kasih atas ulasannya.', 'seller_replied_at' => now()]);
            }
            $item->product->recalculateRating();
        }
        $order->store->recalculateRating();
    }

    /** Penjual mencairkan sebagian saldo; pengajuan terbaru dibiarkan menunggu. */
    private function withdraw(Store $store): void
    {
        $amount = floor(($store->wallet()->value('available_balance') ?? 0) * 0.6 / 10000) * 10000;
        if ($amount < 50000) {
            return;
        }
        $withdrawal = null;
        $this->as($store->owner, function () use (&$withdrawal, $store, $amount) {
            $withdrawal = $this->wallet->requestWithdrawal($store, $store->bankAccounts()->first(), $amount, 'Pencairan bulanan');
        });
        $this->at(now()->addDays(4), fn () => $this->as($this->admin, fn () => mt_rand(1, 12) === 1
            ? $this->wallet->rejectWithdrawal($this->admin, $withdrawal, 'Nama pemilik rekening tidak sesuai')
            : $this->wallet->approveWithdrawal($this->admin, $withdrawal, 'TRF'.mt_rand(100000, 999999), self::PROOF)));
    }

    /** Isi ulang barang yang stoknya rendah. */
    private function restock(Store $store): void
    {
        $this->as($store->owner, fn () => $store->products()->with('variants')->get()->each(function (Product $product) use ($store) {
            foreach ($product->has_variants ? $product->variants : [$product] as $item) {
                if ($item->stock < 15 && mt_rand(1, 3) > 1) {
                    $this->inventory->adjustManual($store->owner, $item, StockMovementType::IN, mt_rand(20, 50), 'Produksi bulanan');
                }
            }
        }));
    }

    /** Gambar contoh bukti transfer, jelas bertanda data demo. */
    private function createProof(): void
    {
        $image = imagecreatetruecolor(480, 300);
        imagefill($image, 0, 0, imagecolorallocate($image, 241, 245, 249));
        imagestring($image, 5, 130, 120, 'CONTOH BUKTI TRANSFER', imagecolorallocate($image, 15, 118, 110));
        imagestring($image, 4, 175, 150, 'DATA DEMO SEEDER', imagecolorallocate($image, 100, 116, 139));
        ob_start();
        imagepng($image);
        Storage::disk('local')->put(self::PROOF, ob_get_clean());
    }
}
