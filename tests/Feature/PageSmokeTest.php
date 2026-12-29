<?php

// Tujuan file: memastikan setiap halaman GET terbuka untuk peran yang tepat dan tertutup untuk peran lain.

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderComplaint;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Refund;
use App\Models\Voucher;
use App\Models\Withdrawal;
use App\Services\ReportService;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PageSmokeTest extends TestCase
{
    public function test_semua_halaman_terbuka_tanpa_galat(): void
    {
        $seller = $this->account('penjual1');
        $store = $seller->store;
        $buyer = Order::where('status', OrderStatus::SELESAI)->first()->buyer;
        $order = $buyer->orders()->first();
        $complaint = OrderComplaint::first();
        $variantProduct = Product::where('store_id', $store->id)->where('has_variants', true)->first();
        $params = [
            'products.show' => $variantProduct->slug, 'stores.show' => $store->slug, 'payments.show' => $order->orderGroup, 'orders.show' => $order, 'orders.invoice' => $order,
            'addresses.edit' => $buyer->addresses()->first(), 'files.show' => ['payment', Payment::whereNotNull('proof_path')->first()->id],
            'seller.bank-accounts.edit' => $store->bankAccounts()->first(), 'seller.products.show' => $variantProduct, 'seller.products.edit' => $variantProduct,
            'seller.variants.index' => $variantProduct, 'seller.variants.edit' => [$variantProduct, $variantProduct->variants()->first()], 'seller.vouchers.edit' => $store->vouchers()->first(),
            'seller.orders.show' => $store->orders()->first(), 'seller.orders.label' => $store->orders()->first(),
            'admin.stores.show' => 6, 'admin.categories.edit' => 1, 'admin.payments.show' => Payment::where('status', 'paid')->first(), 'admin.refunds.show' => Refund::first(), 'admin.complaints.show' => $complaint,
            'admin.vouchers.edit' => Voucher::firstWhere('scope', 'platform'), 'admin.banners.edit' => 1, 'admin.withdrawals.show' => Withdrawal::firstWhere('status', 'pending'), 'admin.users.show' => $buyer,
        ];
        $count = 0;

        foreach (Route::getRoutes() as $route) {
            $name = $route->getName();
            if (! in_array('GET', $route->methods(), true) || ! $name || preg_match('/ignition|\.pdf$|\.excel$|^checkout\.index$/', $name)) {
                continue;
            }
            $user = match (true) {
                str_starts_with($name, 'seller.') => $seller,
                str_starts_with($name, 'admin.'), $name === 'files.show' => $this->account('admin'),
                in_array($name, ['login', 'register'], true) => null,
                default => $buyer,
            };
            if ($name === 'seller.complaints.show') {
                $user = $complaint->order->store->owner;
                $params[$name] = $complaint;
            }
            $user ? $this->actingAs($user) : auth()->logout();
            $response = $this->get(route($name, $params[$name] ?? []));
            $this->assertContains($response->getStatusCode(), [200, 302], "{$name}: ".$response->getStatusCode().' '.($response->exception ?? null)?->getMessage());
            $response->getStatusCode() === 302 && $this->assertContains($name, ['dashboard', 'search'], "{$name} dialihkan ke ".$response->headers->get('Location'));
            $count++;
        }

        $this->assertGreaterThan(70, $count);
    }

    public function test_seluruh_laporan_dapat_diunduh_sebagai_pdf_dan_excel(): void
    {
        foreach (['seller' => [ReportService::SELLER, 'penjual1'], 'admin' => [ReportService::ADMIN, 'admin']] as $area => [$reports, $handle]) {
            foreach (array_keys($reports) as $slug) {
                $this->actingAs($this->account($handle))->get(route("{$area}.reports.pdf", ['slug' => $slug, 'preset' => '30d']))->assertOk()->assertHeader('content-type', 'application/pdf');
                $this->get(route("{$area}.reports.excel", ['slug' => $slug, 'preset' => '30d']))->assertOk()->assertDownload();
            }
        }
    }

    public function test_dashboard_memakai_cache_sampai_data_direfresh(): void
    {
        $this->actingAs($this->account('admin'));
        $active = fn () => collect($this->get('/admin/dashboard')->assertOk()->viewData('kpi'))->firstWhere('label', 'Toko aktif')['value'];
        $before = $active();
        \App\Models\Store::where('status', 'pending')->update(['status' => 'active']);

        $this->assertSame($before, $active());
        $this->get('/admin/dashboard?refresh=1')->assertRedirect();
        $this->assertSame($before + 1, $active());
    }

    public function test_performa_penjual_dan_rating_sesuai_modul(): void
    {
        $this->actingAs($this->account('admin'));
        $filter = $this->get('/admin/reports/stores')->assertOk()->assertSee('Perbandingan omzet penjual')->assertSee('preset=3m')->viewData('filter');
        $this->assertSame(now()->subMonthsNoOverflow(3)->toDateString(), $filter['from']->toDateString());

        $ratings = $this->get('/admin/reviews')->assertOk()->viewData('ratings');
        $this->assertSame(Product::where('reviews_count', '>', 0)->count(), $ratings->total());
    }

    public function test_halaman_dibatasi_sesuai_peran(): void
    {
        $this->get('/seller/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->actingAs($this->account('pembeli1'))->get('/admin/users')->assertForbidden();
        $this->actingAs($this->account('pembeli1'))->get('/seller/products')->assertRedirect('/buka-toko');
        $this->actingAs($this->account('penjual6'))->get('/seller/products')->assertRedirect('/buka-toko');
        $this->actingAs($this->account('admin'))->get('/cart')->assertForbidden();
        $this->actingAs($this->account('penjual1'))->get('/seller/reports/commissions/export-pdf')->assertNotFound();
    }
}
