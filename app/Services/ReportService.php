<?php

// Tujuan file: satu-satunya sumber angka laporan LAP-01 s.d. LAP-13.
//
// Layar, grafik, PDF, dan Excel memakai dataset yang sama sehingga angkanya pasti konsisten.
// Dasar perhitungan: tanggal pesanan dibuat, dan omzet hanya dari pesanan berstatus selesai.
//   Omzet kotor  = subtotal produk
//   Omzet bersih = subtotal produk - diskon toko - komisi (ongkir tidak dihitung sebagai omzet)

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\RefundStatus;
use App\Enums\StoreStatus;
use App\Enums\WalletTransactionType;
use App\Enums\WithdrawalStatus;
use App\Models\MonthlySalesSummary;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Refund;
use App\Models\StockMovement;
use App\Models\Store;
use App\Models\StoreWallet;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Models\Withdrawal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class ReportService
{
    private const NET = 'products_subtotal - store_discount - commission_amount';

    /** Daftar laporan penjual: slug => judul. */
    public const SELLER = [
        'sales' => 'Laporan Penjualan',
        'products' => 'Laporan Produk Terlaris dan Kurang Laku',
        'categories' => 'Laporan Penjualan per Kategori',
        'inventory' => 'Laporan Inventaris dan Stok Menipis',
        'stock-movements' => 'Laporan Mutasi Stok',
        'customers' => 'Laporan Pelanggan dan Loyalitas',
        'cashflow' => 'Laporan Arus Kas dan Komisi',
        'cancellations' => 'Laporan Pembatalan dan Komplain',
    ];

    /** Daftar laporan admin: slug => judul. */
    public const ADMIN = [
        'stores' => 'Laporan Performa dan Pertumbuhan Toko',
        'commissions' => 'Laporan Transaksi dan Komisi',
        'reconciliation' => 'Laporan Rekonsiliasi Pencairan dan Refund',
    ];

    /** Ambil dataset laporan berdasarkan slug. */
    public function getDataset(string $slug, array $filter, ?int $storeId = null): array
    {
        $data = match ($slug) {
            'sales' => $this->getSalesReport($storeId, $filter),
            'products' => $this->getProductPerformanceReport($storeId, $filter),
            'categories' => $this->getCategoryPerformanceReport($storeId, $filter),
            'inventory' => $this->getInventoryReport($storeId, $filter),
            'stock-movements' => $this->getStockMovementReport($storeId, $filter),
            'customers' => $this->getCustomerLoyaltyReport($storeId, $filter),
            'cashflow' => $this->getSellerCashflowReport($storeId, $filter),
            'cancellations' => $this->getCancellationReport($storeId, $filter),
            'stores' => $this->getStoreGrowthReport($filter),
            'commissions' => $this->getPlatformCommissionReport($filter),
            'reconciliation' => $this->getReconciliationReport($filter),
            default => throw new InvalidArgumentException("Laporan {$slug} tidak dikenal."),
        };

        return $data + ['slug' => $slug, 'title' => (self::SELLER + self::ADMIN)[$slug], 'filter' => $filter, 'charts' => [], 'totals' => []];
    }

    /** LAP-01: KPI, tren omzet, dan sebaran status pesanan toko. */
    public function getSellerDashboard(int $storeId, array $range): array
    {
        $orders = Order::where('store_id', $storeId)->byPeriod($range['from'], $range['to']);
        $sum = (clone $orders)->completed()->selectRaw('COUNT(*) n, COALESCE(SUM(products_subtotal),0) gross, COALESCE(SUM('.self::NET.'),0) net')->first();
        $wallet = StoreWallet::where('store_id', $storeId)->first();

        return [
            'kpi' => [
                $this->card('Omzet kotor', $sum->gross), $this->card('Omzet bersih', $sum->net),
                $this->card('Pesanan masuk', (clone $orders)->count(), 'number'),
                $this->card('Rata-rata nilai pesanan', $sum->n ? $sum->gross / $sum->n : 0),
                $this->card('Perlu diproses', Order::where('store_id', $storeId)->whereIn('status', [OrderStatus::DIPROSES, OrderStatus::DIKEMAS])->count(), 'number'),
                $this->card('Produk stok menipis', $this->inventoryRows($storeId)->where('status', '!=', 'Aman')->count(), 'number'),
                $this->card('Saldo tersedia', $wallet?->available_balance ?? 0), $this->card('Saldo tertahan', $wallet?->pending_balance ?? 0),
            ],
            'charts' => [
                $this->salesChart(Order::where('store_id', $storeId), $range, 'line'),
                $this->statusChart($orders),
            ],
        ];
    }

    /** LAP-02: daftar transaksi dan tren omzet kotor vs bersih. */
    public function getSalesReport(int $storeId, array $filter): array
    {
        $base = Order::where('store_id', $storeId)->byPeriod($filter['from'], $filter['to']);
        $status = $filter['status'] ?? OrderStatus::SELESAI->value;
        $rows = (clone $base)->when($status !== 'semua', fn ($q) => $q->where('status', $status))->with(['buyer', 'items'])->oldest()->get()
            ->map(function (Order $order) {
                $net = $order->products_subtotal - $order->store_discount - $order->commission_amount;
                $hasCost = $order->items->every(fn ($item) => $item->unit_cost_price !== null);

                return [
                    'date' => $order->created_at, 'invoice' => $order->invoice_no, 'buyer' => $order->buyer->name,
                    'gross' => (float) $order->products_subtotal, 'shipping' => (float) $order->shipping_cost, 'discount' => (float) $order->store_discount,
                    'commission' => (float) $order->commission_amount, 'net' => $net,
                    'profit' => $hasCost ? $net - $order->items->sum(fn ($item) => $item->unit_cost_price * $item->quantity) : null,
                    'status' => $order->status->label(),
                ];
            });
        $done = $rows->where('status', OrderStatus::SELESAI->label());

        return [
            'columns' => ['date' => ['Tanggal', 'date'], 'invoice' => ['Invoice'], 'buyer' => ['Pembeli'], 'gross' => ['Subtotal', 'money'], 'shipping' => ['Ongkir', 'money'], 'discount' => ['Diskon', 'money'], 'commission' => ['Komisi', 'money'], 'net' => ['Bersih', 'money'], 'profit' => ['Est. laba kotor', 'money'], 'status' => ['Status']],
            'rows' => $rows->values(),
            'totals_label' => 'Total pesanan selesai',
            'totals' => collect(['gross', 'shipping', 'discount', 'commission', 'net', 'profit'])->mapWithKeys(fn ($key) => [$key => $done->sum($key)])->all(),
            'summary' => [$this->card('Pesanan selesai', $done->count(), 'number'), $this->card('Omzet kotor', $done->sum('gross')), $this->card('Omzet bersih', $done->sum('net')), $this->card('Estimasi laba kotor', $done->sum('profit'))],
            'charts' => [$this->salesChart(Order::where('store_id', $storeId), $filter, 'bar')],
        ];
    }

    /** LAP-03: produk terlaris dan kurang laku. */
    public function getProductPerformanceReport(int $storeId, array $filter): array
    {
        $sold = $this->soldItems($storeId, $filter)->groupBy('order_items.product_id')
            ->selectRaw('order_items.product_id, SUM(order_items.quantity) qty, SUM(order_items.subtotal) revenue')->get()->keyBy('product_id');
        $total = $sold->sum('revenue');
        $rows = Product::where('store_id', $storeId)->with('category')
            ->when($filter['category'] ?? null, fn ($q, $id) => $q->where('category_id', $id))->get()
            ->map(fn (Product $product) => [
                'name' => $product->name, 'category' => $product->category->name, 'stock' => $product->stock,
                'qty' => (int) ($sold[$product->id]->qty ?? 0), 'revenue' => (float) ($sold[$product->id]->revenue ?? 0),
                'share' => $total > 0 ? ($sold[$product->id]->revenue ?? 0) / $total * 100 : 0,
            ])->sortByDesc(($filter['sort_by'] ?? '') === 'revenue' ? 'revenue' : 'qty')->values();
        // Fast-moving: terjual di atas rata-rata produk yang laku pada periode ini.
        $average = $rows->where('qty', '>', 0)->avg('qty') ?? 0;
        $rows = $rows->map(fn ($row) => $row + ['label' => match (true) {
            $row['qty'] === 0 => 'Belum terjual', $row['qty'] >= $average => 'Fast-moving', default => 'Slow-moving',
        }]);
        $top = $rows->where('qty', '>', 0)->take(10);

        return [
            'columns' => ['name' => ['Produk'], 'category' => ['Kategori'], 'stock' => ['Stok', 'number'], 'qty' => ['Terjual', 'number'], 'revenue' => ['Omzet', 'money'], 'share' => ['Kontribusi', 'percent'], 'label' => ['Status']],
            'rows' => $rows, 'totals' => ['qty' => $rows->sum('qty'), 'revenue' => $rows->sum('revenue')],
            'summary' => [$this->card('Produk terjual', $rows->sum('qty'), 'number'), $this->card('Omzet', $rows->sum('revenue')), $this->card('Fast-moving', $rows->where('label', 'Fast-moving')->count(), 'number'), $this->card('Belum terjual', $rows->where('label', 'Belum terjual')->count(), 'number')],
            'charts' => [$this->formatChartPayload(['title' => '10 produk terlaris', 'labels' => $top->pluck('name'), 'series' => ['Terjual' => $top->pluck('qty')], 'horizontal' => true], 'bar')],
        ];
    }

    /** LAP-04: kontribusi omzet per kategori. */
    public function getCategoryPerformanceReport(int $storeId, array $filter): array
    {
        $active = Product::where('store_id', $storeId)->where('status', ProductStatus::ACTIVE)->groupBy('category_id')->selectRaw('category_id, COUNT(*) n')->pluck('n', 'category_id');
        $rows = $this->soldItems($storeId, $filter)->join('products', 'products.id', '=', 'order_items.product_id')->join('categories', 'categories.id', '=', 'products.category_id')
            ->groupBy('categories.id', 'categories.name')->selectRaw('categories.id, categories.name, SUM(order_items.quantity) qty, SUM(order_items.subtotal) revenue')->orderByDesc('revenue')->get();
        $total = $rows->sum('revenue');
        $rows = $rows->map(fn ($row) => ['name' => $row->name, 'products' => (int) ($active[$row->id] ?? 0), 'qty' => (int) $row->qty, 'revenue' => (float) $row->revenue, 'share' => $total > 0 ? $row->revenue / $total * 100 : 0]);

        return [
            'columns' => ['name' => ['Kategori'], 'products' => ['Produk aktif', 'number'], 'qty' => ['Terjual', 'number'], 'revenue' => ['Omzet', 'money'], 'share' => ['Kontribusi', 'percent']],
            'rows' => $rows, 'totals' => ['products' => $rows->sum('products'), 'qty' => $rows->sum('qty'), 'revenue' => $total],
            'summary' => [$this->card('Kategori terjual', $rows->count(), 'number'), $this->card('Omzet', $total), $this->card('Kategori teratas', $rows->first()['name'] ?? '-', 'text')],
            'charts' => [$this->formatChartPayload(['title' => 'Proporsi omzet per kategori', 'labels' => $rows->pluck('name'), 'series' => ['Omzet' => $rows->pluck('revenue')], 'money' => true], 'doughnut')],
        ];
    }

    /** LAP-05: posisi stok saat ini beserta nilai asetnya. */
    public function getInventoryReport(int $storeId, array $filter): array
    {
        $all = $this->inventoryRows($storeId, $filter['category'] ?? null);
        $rows = $all->when($filter['stock_status'] ?? null, fn ($c, $status) => $c->filter(fn ($row) => strtolower($row['status']) === $status))->values();

        return [
            'columns' => ['name' => ['Produk'], 'sku' => ['SKU'], 'price' => ['Harga jual', 'money'], 'cost' => ['Harga modal', 'money'], 'stock' => ['Stok', 'number'], 'minimum' => ['Batas min.', 'number'], 'asset' => ['Nilai aset', 'money'], 'status' => ['Status']],
            'rows' => $rows, 'totals' => ['stock' => $rows->sum('stock'), 'asset' => $rows->sum('asset')], 'snapshot' => true,
            'summary' => [$this->card('SKU aman', $all->where('status', 'Aman')->count(), 'number'), $this->card('SKU menipis', $all->where('status', 'Menipis')->count(), 'number'), $this->card('SKU habis', $all->where('status', 'Habis')->count(), 'number'), $this->card('Nilai aset stok', $all->sum('asset'))],
        ];
    }

    /** LAP-06: buku besar mutasi stok. */
    public function getStockMovementReport(int $storeId, array $filter): array
    {
        $rows = StockMovement::where('store_id', $storeId)->whereBetween('created_at', [$filter['from'], $filter['to']])
            ->when($filter['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->when($filter['sku'] ?? null, fn ($q, $key) => $q->where(fn ($w) => $w->whereHas('product', fn ($p) => $p->where('name', 'like', "%{$key}%"))->orWhereHas('variant', fn ($v) => $v->where('sku', 'like', "%{$key}%"))))
            ->with(['product', 'variant', 'creator'])->orderBy('id')->get()
            ->map(fn (StockMovement $move) => [
                'date' => $move->created_at, 'name' => $move->product->name.($move->variant ? " ({$move->variant->name})" : ''), 'type' => $move->type->label(),
                'before' => $move->stock_before, 'change' => $move->qty_change, 'after' => $move->stock_after, 'reason' => $move->reason ?? '-', 'actor' => $move->creator?->name ?? 'Sistem',
            ]);

        return [
            'columns' => ['date' => ['Waktu', 'datetime'], 'name' => ['Produk'], 'type' => ['Tipe'], 'before' => ['Awal', 'number'], 'change' => ['Perubahan', 'signed'], 'after' => ['Akhir', 'number'], 'reason' => ['Keterangan'], 'actor' => ['Pelaku']],
            'rows' => $rows, 'totals' => ['change' => $rows->sum('change')],
            'summary' => [$this->card('Jumlah mutasi', $rows->count(), 'number'), $this->card('Total masuk', $rows->where('change', '>', 0)->sum('change'), 'number'), $this->card('Total keluar', abs($rows->where('change', '<', 0)->sum('change')), 'number')],
        ];
    }

    /** LAP-07: pembeli baru vs berulang dan pembeli teratas. */
    public function getCustomerLoyaltyReport(int $storeId, array $filter): array
    {
        // Pembeli berulang dihitung dari seluruh riwayat sampai akhir periode, bukan hanya di dalam periode.
        $history = Order::where('store_id', $storeId)->completed()->where('created_at', '<=', $filter['to'])->groupBy('user_id')
            ->selectRaw('user_id, COUNT(*) n, MIN(created_at) first_at')->get()->keyBy('user_id');
        $rows = Order::where('store_id', $storeId)->completed()->byPeriod($filter['from'], $filter['to'])->groupBy('user_id')
            ->selectRaw('user_id, COUNT(*) n, SUM(products_subtotal) spent, MAX(created_at) last_at, MAX(destination_city) city')->with('buyer')->orderByDesc('spent')->get()
            ->map(fn ($row) => [
                'name' => $row->buyer->name, 'city' => $row->city, 'orders' => (int) $row->n, 'spent' => (float) $row->spent,
                'first' => Carbon::parse($history[$row->user_id]->first_at), 'last' => Carbon::parse($row->last_at), 'segment' => $history[$row->user_id]->n > 1 ? 'Berulang' : 'Baru',
            ]);
        $all = $rows;
        $rows = $rows->when($filter['segment'] ?? null, fn ($c, $segment) => $c->filter(fn ($row) => strtolower($row['segment']) === $segment))->values();

        return [
            'columns' => ['name' => ['Pembeli'], 'city' => ['Kota'], 'orders' => ['Transaksi', 'number'], 'spent' => ['Total belanja', 'money'], 'first' => ['Pertama beli', 'date'], 'last' => ['Terakhir beli', 'date'], 'segment' => ['Kategori']],
            'rows' => $rows, 'totals' => ['orders' => $rows->sum('orders'), 'spent' => $rows->sum('spent')],
            'summary' => [$this->card('Pembeli', $all->count(), 'number'), $this->card('Pembeli baru', $all->where('segment', 'Baru')->count(), 'number'), $this->card('Pembeli berulang', $all->where('segment', 'Berulang')->count(), 'number'), $this->card('Total belanja', $all->sum('spent'))],
            'charts' => [$this->formatChartPayload(['title' => 'Pembeli baru vs berulang', 'labels' => collect(['Baru', 'Berulang']), 'series' => ['Pembeli' => collect([$all->where('segment', 'Baru')->count(), $all->where('segment', 'Berulang')->count()])]], 'pie')],
        ];
    }

    /** LAP-08: mutasi saldo tersedia, komisi, dan pencairan. */
    public function getSellerCashflowReport(int $storeId, array $filter): array
    {
        $rows = WalletTransaction::where('store_id', $storeId)->whereBetween('created_at', [$filter['from'], $filter['to']])
            ->when($filter['type'] ?? null, fn ($q, $type) => $q->where('type', $type))->orderBy('id')->get();
        $wallet = StoreWallet::where('store_id', $storeId)->first();
        $months = $rows->groupBy(fn ($row) => $row->created_at->format('Y-m'))->sortKeys();
        $paid = Withdrawal::where('store_id', $storeId)->where('status', WithdrawalStatus::PAID)->whereBetween('processed_at', [$filter['from'], $filter['to']])->get();
        $labels = $months->keys()->merge($paid->map(fn ($w) => $w->processed_at->format('Y-m')))->unique()->sort()->values();

        return [
            'columns' => ['date' => ['Tanggal', 'datetime'], 'type' => ['Jenis'], 'description' => ['Keterangan'], 'debit' => ['Debit', 'money'], 'credit' => ['Kredit', 'money'], 'balance' => ['Saldo tersedia', 'money']],
            'rows' => $rows->map(fn ($row) => ['date' => $row->created_at, 'type' => $row->type->label(), 'description' => $row->description, 'debit' => (float) $row->debit, 'credit' => (float) $row->credit, 'balance' => (float) $row->balance_after]),
            'totals' => ['debit' => $rows->sum('debit'), 'credit' => $rows->sum('credit')],
            'summary' => [$this->card('Dana masuk', $rows->where('type', WalletTransactionType::CREDIT_SALE)->sum('credit')), $this->card('Komisi platform', $rows->where('type', WalletTransactionType::COMMISSION)->sum('debit')), $this->card('Dana dicairkan', $paid->sum('amount')), $this->card('Saldo tersedia kini', $wallet?->available_balance ?? 0)],
            'charts' => [$this->formatChartPayload(['title' => 'Dana masuk vs dicairkan per bulan', 'labels' => $labels->map(fn ($m) => $this->monthLabel($m)), 'money' => true, 'series' => [
                'Dana masuk (setelah komisi)' => $labels->map(fn ($m) => ($months[$m] ?? collect())->where('type', WalletTransactionType::CREDIT_SALE)->sum('credit') - ($months[$m] ?? collect())->where('type', WalletTransactionType::COMMISSION)->sum('debit')),
                'Dicairkan' => $labels->map(fn ($m) => $paid->filter(fn ($w) => $w->processed_at->format('Y-m') === $m)->sum('amount')),
            ]], 'bar')],
        ];
    }

    /** LAP-09: pembatalan, retur, dan komplain. */
    public function getCancellationReport(int $storeId, array $filter): array
    {
        $statuses = [OrderStatus::DIBATALKAN, OrderStatus::DIKEMBALIKAN, OrderStatus::KOMPLAIN];
        $rows = Order::where('store_id', $storeId)->byPeriod($filter['from'], $filter['to'])
            ->when($filter['status'] ?? null, fn ($q, $status) => $q->where('status', $status), fn ($q) => $q->whereIn('status', $statuses))
            ->with(['complaint', 'refund'])->oldest()->get()->map(fn (Order $order) => [
                'date' => $order->created_at, 'invoice' => $order->invoice_no, 'status' => $order->status->label(),
                'by' => ['buyer' => 'Pembeli', 'seller' => 'Penjual', 'system' => 'Sistem'][$order->cancelled_by] ?? 'Komplain pembeli',
                'reason' => $order->cancel_reason ?? $order->complaint?->reason ?? '-', 'amount' => (float) $order->total_amount, 'refund' => $order->refund?->status->label() ?? 'Tidak ada',
            ]);
        $reasons = $rows->countBy('reason')->sortDesc()->take(8);

        return [
            'columns' => ['date' => ['Tanggal', 'date'], 'invoice' => ['Invoice'], 'status' => ['Status'], 'by' => ['Pihak'], 'reason' => ['Alasan'], 'amount' => ['Nilai', 'money'], 'refund' => ['Refund']],
            'rows' => $rows, 'totals' => ['amount' => $rows->sum('amount')],
            'summary' => [$this->card('Dibatalkan', $rows->where('status', 'Dibatalkan')->count(), 'number'), $this->card('Dikembalikan', $rows->where('status', 'Dikembalikan')->count(), 'number'), $this->card('Komplain berjalan', $rows->where('status', 'Komplain')->count(), 'number'), $this->card('Nilai terdampak', $rows->sum('amount'))],
            'charts' => [$this->formatChartPayload(['title' => 'Alasan pembatalan dan komplain', 'labels' => $reasons->keys(), 'series' => ['Pesanan' => $reasons->values()], 'horizontal' => true], 'bar')],
        ];
    }

    /** LAP-10: ringkasan eksekutif platform. */
    public function getAdminDashboard(array $range): array
    {
        $orders = Order::byPeriod($range['from'], $range['to']);
        $sum = (clone $orders)->completed()->selectRaw('COALESCE(SUM(products_subtotal),0) gmv, COALESCE(SUM(commission_amount),0) commission')->first();
        $months = MonthlySalesSummary::selectRaw('year, month, SUM(total_revenue) gmv, SUM(total_commission) commission')
            ->whereRaw('year * 100 + month >= ?', [(int) now()->startOfMonth()->subMonths(11)->format('Ym')])->groupBy('year', 'month')->orderBy('year')->orderBy('month')->get();

        return [
            'kpi' => [
                $this->card('Total GMV', $sum->gmv), $this->card('Komisi platform', $sum->commission),
                $this->card('Pesanan', (clone $orders)->count(), 'number'), $this->card('Pengguna aktif', User::where('status', 'active')->count(), 'number'),
                $this->card('Toko aktif', Store::where('status', StoreStatus::ACTIVE)->count(), 'number'), $this->card('Toko menunggu verifikasi', Store::where('status', StoreStatus::PENDING)->count(), 'number'),
                $this->card('Pembayaran perlu dicek', Payment::where('status', PaymentStatus::PENDING)->count(), 'number'), $this->card('Pencairan tertunda', Withdrawal::where('status', WithdrawalStatus::PENDING)->count(), 'number'),
            ],
            'charts' => [
                $this->formatChartPayload(['title' => 'GMV dan komisi 12 bulan (diperbarui tiap malam)', 'labels' => $months->map(fn ($m) => $this->monthLabel(sprintf('%d-%02d', $m->year, $m->month))), 'series' => ['GMV' => $months->pluck('gmv'), 'Komisi' => $months->pluck('commission')], 'money' => true], 'line'),
                $this->statusChart($orders, 'bar'),
            ],
        ];
    }

    /** LAP-11: toko baru per bulan dan peringkat toko. */
    public function getStoreGrowthReport(array $filter): array
    {
        $stats = Order::completed()->byPeriod($filter['from'], $filter['to'])->groupBy('store_id')->selectRaw('store_id, COUNT(*) n, SUM(products_subtotal) gmv')->get()->keyBy('store_id');
        $rows = Store::whereIn('status', [StoreStatus::ACTIVE, StoreStatus::SUSPENDED])->with('owner')
            ->when($filter['city'] ?? null, fn ($q, $city) => $q->where('city', $city))
            ->withCount(['products as active_products' => fn ($q) => $q->where('status', ProductStatus::ACTIVE)])->get()
            ->map(fn (Store $store) => [
                'name' => $store->name, 'owner' => $store->owner->name, 'city' => $store->city, 'approved' => $store->verified_at, 'products' => $store->active_products,
                'orders' => (int) ($stats[$store->id]->n ?? 0), 'gmv' => (float) ($stats[$store->id]->gmv ?? 0), 'rating' => (float) $store->avg_rating,
            ])->sortByDesc(in_array($filter['rank_by'] ?? '', ['orders', 'rating'], true) ? $filter['rank_by'] : 'gmv')->values();
        $new = $rows->filter(fn ($row) => $row['approved'])->groupBy(fn ($row) => $row['approved']->format('Y-m'))->sortKeys()->map->count();
        $top = $rows->take(10);

        return [
            'columns' => ['name' => ['Toko'], 'owner' => ['Pemilik'], 'city' => ['Kota'], 'approved' => ['Disetujui', 'date'], 'products' => ['Produk aktif', 'number'], 'orders' => ['Pesanan selesai', 'number'], 'gmv' => ['GMV', 'money'], 'rating' => ['Rating', 'decimal']],
            'rows' => $rows, 'totals' => ['products' => $rows->sum('products'), 'orders' => $rows->sum('orders'), 'gmv' => $rows->sum('gmv')],
            'summary' => [$this->card('Toko terverifikasi', $rows->count(), 'number'), $this->card('Pesanan selesai', $rows->sum('orders'), 'number'), $this->card('GMV', $rows->sum('gmv'))],
            'charts' => [
                $this->formatChartPayload(['title' => 'Toko baru per bulan', 'labels' => $new->keys()->map(fn ($m) => $this->monthLabel($m)), 'series' => ['Toko baru' => $new->values()]], 'line'),
                $this->formatChartPayload(['title' => 'Perbandingan omzet penjual (10 teratas)', 'labels' => $top->pluck('name'), 'series' => ['GMV' => $top->pluck('gmv')], 'horizontal' => true, 'money' => true], 'bar'),
            ],
        ];
    }

    /** LAP-12: seluruh tagihan beserta komisi platform. */
    public function getPlatformCommissionReport(array $filter): array
    {
        $payments = Payment::whereBetween('created_at', [$filter['from'], $filter['to']])
            ->when($filter['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filter['store_id'] ?? null, fn ($q, $id) => $q->whereHas('orderGroup.orders', fn ($o) => $o->where('store_id', $id)))
            ->with('orderGroup.orders')->oldest()->get();
        $rows = $payments->flatMap(fn (Payment $payment) => $payment->orderGroup->orders
            ->when($filter['store_id'] ?? null, fn ($c, $id) => $c->where('store_id', (int) $id))
            ->map(fn (Order $order) => [
                'date' => $payment->created_at, 'group' => $payment->orderGroup->group_code, 'store' => $order->store_name_snapshot, 'method' => 'Transfer bank',
                'amount' => (float) $order->total_amount, 'payment' => $payment->status->label(), 'order' => $order->status->label(), 'rate' => (float) $order->commission_rate,
                'commission' => $order->status === OrderStatus::SELESAI ? (float) $order->commission_amount : 0.0,
            ]))->values();
        $monthly = $rows->groupBy(fn ($row) => $row['date']->format('Y-m'))->sortKeys()->map(fn ($c) => $c->sum('commission'));
        $statuses = $payments->countBy(fn ($p) => $p->status->label());

        return [
            'columns' => ['date' => ['Tanggal', 'date'], 'group' => ['Kode tagihan'], 'store' => ['Toko'], 'method' => ['Metode'], 'amount' => ['Nilai pesanan', 'money'], 'payment' => ['Pembayaran'], 'order' => ['Pesanan'], 'rate' => ['Tarif', 'percent'], 'commission' => ['Komisi', 'money']],
            'rows' => $rows, 'totals' => ['amount' => $rows->sum('amount'), 'commission' => $rows->sum('commission')],
            'summary' => [$this->card('Tagihan', $payments->count(), 'number'), $this->card('Tagihan lunas', $payments->where('status', PaymentStatus::PAID)->count(), 'number'), $this->card('Nilai lunas', $payments->where('status', PaymentStatus::PAID)->sum('amount')), $this->card('Komisi diterima', $rows->sum('commission'))],
            'charts' => [
                $this->formatChartPayload(['title' => 'Pendapatan komisi per bulan', 'labels' => $monthly->keys()->map(fn ($m) => $this->monthLabel($m)), 'series' => ['Komisi' => $monthly->values()], 'money' => true], 'bar'),
                $this->formatChartPayload(['title' => 'Status pembayaran', 'labels' => $statuses->keys(), 'series' => ['Tagihan' => $statuses->values()]], 'pie'),
            ],
        ];
    }

    /** LAP-13: pencairan dana dan refund untuk rekonsiliasi kas. */
    public function getReconciliationReport(array $filter): array
    {
        $type = $filter['type'] ?? null;
        $status = $filter['status'] ?? null;
        $between = ['created_at', [$filter['from'], $filter['to']]];
        $withdrawals = $type === 'refund' ? collect() : Withdrawal::whereBetween(...$between)->with(['store', 'processor'])->get()->map(fn (Withdrawal $w) => [
            'type' => 'Pencairan', 'code' => $w->withdrawal_code, 'party' => $w->store->name, 'account' => "{$w->bank_name_snapshot} {$w->account_number_snapshot}", 'amount' => (float) $w->amount,
            'status' => $w->status->label(), 'created' => $w->created_at, 'processed' => $w->processed_at, 'admin' => $w->processor?->name ?? '-', 'reference' => $w->transfer_reference ?? '-',
        ]);
        $refunds = $type === 'withdrawal' ? collect() : Refund::whereBetween(...$between)->with(['order.buyer', 'payment', 'processor'])->get()->map(fn (Refund $r) => [
            'type' => 'Refund', 'code' => $r->order->invoice_no, 'party' => $r->order->buyer->name, 'account' => $r->payment->sender_bank ?? '-', 'amount' => (float) $r->amount,
            'status' => $r->status === RefundStatus::COMPLETED ? 'Ditransfer' : 'Menunggu', 'created' => $r->created_at, 'processed' => $r->processed_at, 'admin' => $r->processor?->name ?? '-', 'reference' => $r->transfer_reference ?? '-',
        ]);
        $rows = collect($withdrawals)->concat($refunds)->when($status, fn ($c) => $c->filter(fn ($row) => strtolower($row['status']) === $status))->sortBy('created')->values();

        return [
            'columns' => ['type' => ['Jenis'], 'code' => ['Kode'], 'party' => ['Penerima'], 'account' => ['Rekening'], 'amount' => ['Nominal', 'money'], 'status' => ['Status'], 'created' => ['Diajukan', 'date'], 'processed' => ['Diproses', 'date'], 'admin' => ['Admin'], 'reference' => ['Referensi']],
            'rows' => $rows, 'totals' => ['amount' => $rows->sum('amount')],
            'summary' => collect(['Menunggu', 'Ditransfer', 'Ditolak'])->map(fn ($s) => $this->card($s, $rows->where('status', $s)->sum('amount')))->all(),
        ];
    }

    /** Bentuk konfigurasi siap pakai untuk Chart.js. */
    public function formatChartPayload(array $dataset, string $type): array
    {
        return [
            'type' => $type, 'title' => $dataset['title'], 'labels' => collect($dataset['labels'])->values()->all(),
            'series' => collect($dataset['series'])->map(fn ($data, $label) => ['label' => $label, 'data' => collect($data)->map(fn ($v) => (float) $v)->values()->all()])->values()->all(),
            'horizontal' => $dataset['horizontal'] ?? false, 'money' => $dataset['money'] ?? false,
        ];
    }

    /** Item dari pesanan selesai pada periode laporan. */
    private function soldItems(int $storeId, array $filter): Builder
    {
        return OrderItem::query()->join('orders', 'orders.id', '=', 'order_items.order_id')->where('orders.store_id', $storeId)
            ->where('orders.status', OrderStatus::SELESAI)->whereBetween('orders.created_at', [$filter['from'], $filter['to']]);
    }

    /** Satu baris per SKU: varian aktif, atau produk bila tanpa varian. */
    private function inventoryRows(int $storeId, ?string $categoryId = null): Collection
    {
        return Product::where('store_id', $storeId)->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->with(['variants' => fn ($q) => $q->where('is_active', true)])->orderBy('name')->get()
            ->flatMap(fn (Product $product) => ($product->has_variants ? $product->variants : collect([$product]))->map(function ($item) use ($product) {
                $isVariant = $item !== $product;

                return [
                    'name' => $product->name.($isVariant ? " ({$item->name})" : ''), 'sku' => $isVariant ? $item->sku : '-', 'price' => (float) ($isVariant ? $item->price : $item->base_price),
                    'cost' => $item->cost_price === null ? null : (float) $item->cost_price, 'stock' => $item->stock, 'minimum' => $item->low_stock_threshold,
                    'asset' => (float) $item->cost_price * $item->stock, 'status' => match (true) {
                        $item->stock === 0 => 'Habis', $item->isLowStock() => 'Menipis', default => 'Aman',
                    },
                ];
            }))->values();
    }

    /** Grafik omzet kotor vs bersih; interval menyesuaikan panjang periode. */
    private function salesChart(Builder $orders, array $filter, string $type): array
    {
        $from = Carbon::parse($filter['from']);
        $to = Carbon::parse($filter['to']);
        $group = $filter['group_by'] ?? ($from->diffInDays($to) > 62 ? 'month' : 'day');
        $format = ['day' => 'Y-m-d', 'week' => 'o-W', 'month' => 'Y-m'][$group];
        $daily = $orders->completed()->byPeriod($from, $to)->selectRaw('DATE(created_at) d, SUM(products_subtotal) gross, SUM('.self::NET.') net')->groupBy('d')->get()
            ->groupBy(fn ($row) => Carbon::parse($row->d)->format($format));
        // Isi juga hari tanpa penjualan supaya garis tren tidak menyesatkan.
        $keys = collect();
        for ($day = $from->copy()->startOfDay(); $day <= $to; $day->addDay()) {
            $keys->put($day->format($format), match ($group) {
                'day' => $day->translatedFormat('d M'), 'week' => 'Mg '.$day->format('W/y'), default => $this->monthLabel($day->format('Y-m')),
            });
        }

        return $this->formatChartPayload(['title' => 'Omzet kotor dan bersih', 'labels' => $keys->values(), 'money' => true, 'series' => [
            'Omzet kotor' => $keys->keys()->map(fn ($k) => isset($daily[$k]) ? $daily[$k]->sum('gross') : 0),
            'Omzet bersih' => $keys->keys()->map(fn ($k) => isset($daily[$k]) ? $daily[$k]->sum('net') : 0),
        ]], $type);
    }

    /** Grafik jumlah pesanan per status, berurutan sesuai alur pesanan. */
    private function statusChart(Builder $orders, string $type = 'doughnut'): array
    {
        $counts = (clone $orders)->toBase()->groupBy('status')->selectRaw('status, COUNT(*) n')->pluck('n', 'status');
        $statuses = collect(OrderStatus::cases())->filter(fn ($s) => isset($counts[$s->value]));

        return $this->formatChartPayload(['title' => 'Status pesanan', 'labels' => $statuses->map->label(), 'series' => ['Pesanan' => $statuses->map(fn ($s) => $counts[$s->value])], 'horizontal' => $type === 'bar'], $type);
    }

    /** Kartu angka ringkas. */
    private function card(string $label, mixed $value, string $format = 'money'): array
    {
        return compact('label', 'value', 'format');
    }

    /** Ubah 2026-05 menjadi Mei 2026. */
    private function monthLabel(string $yearMonth): string
    {
        return Carbon::createFromFormat('!Y-m', $yearMonth)->translatedFormat('M Y');
    }
}
