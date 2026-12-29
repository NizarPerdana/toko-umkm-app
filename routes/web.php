<?php

// Tujuan file: seluruh rute web TokoKita, dikelompokkan per peran.

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDocumentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PrivateFileController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportExportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Seller;
use App\Http\Controllers\StoreApplicationController;
use App\Http\Controllers\StorePublicController;
use App\Http\Controllers\VoucherCheckController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/search', [CatalogController::class, 'search'])->name('search');
Route::get('/produk/{slug}', [ProductDetailController::class, 'show'])->name('products.show');
Route::get('/toko/{slug}', [StorePublicController::class, 'show'])->name('stores.show');

// Tamu
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:20,1');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// Semua pengguna yang sudah masuk
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', fn () => redirect()->route(match (true) {
        auth()->user()->isAdmin() => 'admin.dashboard',
        auth()->user()->hasActiveStore() => 'seller.dashboard',
        default => 'home',
    }))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::get('/berkas/{type}/{id}', [PrivateFileController::class, 'show'])->whereNumber('id')->name('files.show');
    Route::get('/orders/{order}/invoice-pdf', [OrderDocumentController::class, 'invoicePdf'])->name('orders.invoice');
});

// Pembeli (penjual juga dapat berbelanja)
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::resource('addresses', AddressController::class)->except('show');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/items', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{item}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/apply-voucher', [VoucherCheckController::class, 'apply'])->middleware('throttle:30,1')->name('checkout.voucher');
    Route::get('/pembayaran/{group}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/pembayaran/{group}/proof', [PaymentController::class, 'uploadProof'])->name('payments.proof');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/confirm-received', [OrderController::class, 'confirmReceived'])->name('orders.confirm');
    Route::post('/orders/{order}/complaints', [ComplaintController::class, 'store'])->name('orders.complain');
    Route::post('/order-items/{item}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/buka-toko', [StoreApplicationController::class, 'create'])->name('store-application.create');
    Route::post('/buka-toko', [StoreApplicationController::class, 'store'])->name('store-application.store');
});

// Penjual dengan toko aktif
Route::middleware(['auth', 'role:customer', 'store.active'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [Seller\SellerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/store/edit', [Seller\SellerStoreController::class, 'edit'])->name('store.edit');
    Route::put('/store', [Seller\SellerStoreController::class, 'update'])->name('store.update');
    Route::resource('bank-accounts', Seller\SellerBankAccountController::class)->except(['create', 'show'])->parameters(['bank-accounts' => 'account']);
    Route::resource('products', Seller\SellerProductController::class);
    Route::delete('/products/{product}/images/{image}', [Seller\SellerProductController::class, 'destroyImage'])->name('products.images.destroy');
    Route::resource('products.variants', Seller\SellerVariantController::class)->except(['create', 'show'])->names('variants')->scoped();
    Route::post('/inventory/adjust', [Seller\SellerInventoryController::class, 'adjust'])->name('inventory.adjust');
    Route::patch('/inventory/{product}/threshold', [Seller\SellerInventoryController::class, 'updateThreshold'])->name('inventory.threshold');
    Route::get('/stock-movements', [Seller\SellerInventoryController::class, 'movements'])->name('inventory.index');
    Route::resource('vouchers', Seller\SellerVoucherController::class)->except('show');
    Route::get('/orders', [Seller\SellerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Seller\SellerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/pack', [Seller\SellerOrderController::class, 'pack'])->name('orders.pack');
    Route::post('/orders/{order}/reject', [Seller\SellerOrderController::class, 'reject'])->name('orders.reject');
    Route::post('/orders/{order}/ship', [Seller\SellerOrderController::class, 'ship'])->name('orders.ship');
    Route::get('/orders/{order}/label-pdf', [OrderDocumentController::class, 'shippingLabelPdf'])->name('orders.label');
    Route::get('/complaints', [Seller\SellerComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [Seller\SellerComplaintController::class, 'show'])->name('complaints.show');
    Route::post('/complaints/{complaint}/respond', [Seller\SellerComplaintController::class, 'respond'])->name('complaints.respond');
    Route::get('/reviews', [Seller\SellerReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/reply', [Seller\SellerReviewController::class, 'reply'])->name('reviews.reply');
    Route::get('/wallet', [Seller\SellerWalletController::class, 'index'])->name('wallet');
    Route::get('/withdrawals/create', [Seller\SellerWithdrawalController::class, 'create'])->name('withdrawals.create');
    Route::post('/withdrawals', [Seller\SellerWithdrawalController::class, 'store'])->name('withdrawals.store');

    Route::controller(Seller\SellerReportController::class)->prefix('reports')->name('reports.')->group(function () {
        Route::get('/sales', 'sales')->name('sales');
        Route::get('/products', 'products')->name('products');
        Route::get('/categories', 'categories')->name('categories');
        Route::get('/inventory', 'inventory')->name('inventory');
        Route::get('/stock-movements', 'stockMovements')->name('stock-movements');
        Route::get('/customers', 'customers')->name('customers');
        Route::get('/cashflow', 'cashflow')->name('cashflow');
        Route::get('/cancellations', 'cancellations')->name('cancellations');
    });
    Route::get('/reports/{slug}/export-pdf', [ReportExportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/{slug}/export-excel', [ReportExportController::class, 'exportExcel'])->name('reports.excel');
});

// Admin platform
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/stores', [Admin\AdminStoreController::class, 'index'])->name('stores.index');
    Route::get('/stores/{store}', [Admin\AdminStoreController::class, 'show'])->name('stores.show');
    Route::post('/stores/{store}/verify', [Admin\AdminStoreController::class, 'verify'])->name('stores.verify');
    Route::post('/stores/{store}/suspend', [Admin\AdminStoreController::class, 'suspend'])->name('stores.suspend');
    Route::post('/stores/{store}/activate', [Admin\AdminStoreController::class, 'activate'])->name('stores.activate');
    Route::resource('categories', Admin\AdminCategoryController::class)->except('show');
    Route::get('/products', [Admin\AdminProductController::class, 'index'])->name('products.index');
    Route::post('/products/{product}/moderate', [Admin\AdminProductController::class, 'moderate'])->name('products.moderate');
    Route::get('/reviews', [Admin\AdminReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/moderate', [Admin\AdminReviewController::class, 'moderate'])->name('reviews.moderate');
    Route::get('/payments', [Admin\AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [Admin\AdminPaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{payment}/verify', [Admin\AdminPaymentController::class, 'verify'])->name('payments.verify');
    Route::get('/refunds', [Admin\AdminRefundController::class, 'index'])->name('refunds.index');
    Route::get('/refunds/{refund}', [Admin\AdminRefundController::class, 'show'])->name('refunds.show');
    Route::post('/refunds/{refund}/complete', [Admin\AdminRefundController::class, 'complete'])->name('refunds.complete');
    Route::get('/complaints', [Admin\AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [Admin\AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::post('/complaints/{complaint}/decide', [Admin\AdminComplaintController::class, 'decide'])->name('complaints.decide');
    Route::resource('vouchers', Admin\AdminVoucherController::class)->except('show');
    Route::resource('banners', Admin\AdminBannerController::class)->except('show');
    Route::get('/withdrawals', [Admin\AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::get('/withdrawals/{withdrawal}', [Admin\AdminWithdrawalController::class, 'show'])->name('withdrawals.show');
    Route::post('/withdrawals/{withdrawal}/approve', [Admin\AdminWithdrawalController::class, 'approve'])->name('withdrawals.approve');
    Route::post('/withdrawals/{withdrawal}/reject', [Admin\AdminWithdrawalController::class, 'reject'])->name('withdrawals.reject');
    Route::get('/users', [Admin\AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [Admin\AdminUserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/suspend', [Admin\AdminUserController::class, 'suspend'])->name('users.suspend');
    Route::post('/users/{user}/activate', [Admin\AdminUserController::class, 'activate'])->name('users.activate');
    Route::get('/settings', [Admin\AdminSettingController::class, 'index'])->name('settings');
    Route::put('/settings', [Admin\AdminSettingController::class, 'updateSettings'])->name('settings.update');
    Route::post('/shipping-rates', [Admin\AdminSettingController::class, 'manageShippingRates'])->name('shipping-rates.store');
    Route::delete('/shipping-rates/{rate}', [Admin\AdminSettingController::class, 'destroyShippingRate'])->name('shipping-rates.destroy');
    Route::get('/audit-logs', [Admin\AdminAuditLogController::class, 'index'])->name('audit-logs');

    Route::controller(Admin\AdminReportController::class)->prefix('reports')->name('reports.')->group(function () {
        Route::get('/stores', 'stores')->name('stores');
        Route::get('/commissions', 'commissions')->name('commissions');
        Route::get('/reconciliation', 'reconciliation')->name('reconciliation');
    });
    Route::get('/reports/{slug}/export-pdf', [ReportExportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/{slug}/export-excel', [ReportExportController::class, 'exportExcel'])->name('reports.excel');
});
