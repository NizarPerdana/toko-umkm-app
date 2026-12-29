<?php

// Tujuan file: mengisi tabel ringkasan laporan; dijalankan Scheduler setiap malam.

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\MonthlySalesSummary;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductSalesStat;
use App\Models\Store;
use App\Models\StorePerformanceStat;
use Illuminate\Support\Facades\DB;

class SummaryService
{
    /** Hitung ulang seluruh ringkasan bulanan, termasuk bulan lama yang pesanannya baru selesai. */
    public function sales(): int
    {
        $rows = Order::completed()->groupByRaw('store_id, YEAR(created_at), MONTH(created_at)')
            ->selectRaw('store_id, YEAR(created_at) year, MONTH(created_at) month, COUNT(*) total_orders, SUM(products_subtotal) total_revenue, SUM(commission_amount) total_commission, AVG(products_subtotal) avg_order_value')
            ->get()->map(fn ($row) => $row->only(['store_id', 'year', 'month', 'total_orders', 'total_revenue', 'total_commission', 'avg_order_value']) + $this->stamps());

        return $this->replace(MonthlySalesSummary::class, $rows->all());
    }

    /** Statistik produk untuk 30 hari terakhir (monthly) dan sepanjang waktu (alltime). */
    public function products(): int
    {
        $rows = [];
        foreach ($this->periods() as $period => $from) {
            $sold = OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')->where('orders.status', OrderStatus::SELESAI)
                ->when($from, fn ($q) => $q->where('orders.created_at', '>=', $from))->groupBy('order_items.product_id')
                ->selectRaw('order_items.product_id, SUM(order_items.quantity) qty, SUM(order_items.subtotal) revenue')->get()->keyBy('product_id');
            foreach (Product::all(['id', 'avg_rating', 'reviews_count']) as $product) {
                $rows[] = [
                    'product_id' => $product->id, 'period' => $period, 'total_sold' => $sold[$product->id]->qty ?? 0, 'total_revenue' => $sold[$product->id]->revenue ?? 0,
                    'avg_rating' => $product->avg_rating, 'review_count' => $product->reviews_count,
                ] + $this->stamps();
            }
        }

        return $this->replace(ProductSalesStat::class, $rows);
    }

    /** Statistik toko: omzet, jumlah pesanan, dan persentase pesanan yang berhasil selesai. */
    public function stores(): int
    {
        $rows = [];
        foreach ($this->periods() as $period => $from) {
            $stats = Order::when($from, fn ($q) => $q->where('created_at', '>=', $from))->groupBy('store_id')
                ->selectRaw("store_id, SUM(status = 'selesai') done, SUM(status IN ('selesai','dibatalkan','dikembalikan')) closed, SUM(CASE WHEN status = 'selesai' THEN products_subtotal ELSE 0 END) revenue")->get()->keyBy('store_id');
            foreach (Store::all(['id', 'avg_rating']) as $store) {
                $stat = $stats[$store->id] ?? null;
                $rows[] = [
                    'store_id' => $store->id, 'period' => $period, 'total_orders' => $stat->done ?? 0, 'total_revenue' => $stat->revenue ?? 0,
                    'completion_rate' => ($stat->closed ?? 0) > 0 ? $stat->done / $stat->closed * 100 : 0, 'avg_rating' => $store->avg_rating,
                ] + $this->stamps();
            }
        }

        return $this->replace(StorePerformanceStat::class, $rows);
    }

    /** Batas awal tiap periode. */
    private function periods(): array
    {
        return ['monthly' => now()->subDays(30), 'alltime' => null];
    }

    /** Ganti seluruh isi tabel dalam satu transaksi sehingga pembaca tidak pernah melihat tabel kosong. */
    private function replace(string $model, array $rows): int
    {
        DB::transaction(function () use ($model, $rows) {
            $model::query()->delete();
            foreach (array_chunk($rows, 500) as $chunk) {
                $model::insert($chunk);
            }
        });

        return count($rows);
    }

    /** Waktu pembaruan. */
    private function stamps(): array
    {
        return ['created_at' => now(), 'updated_at' => now()];
    }
}
