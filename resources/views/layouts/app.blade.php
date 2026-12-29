@php
    $user = auth()->user();
    $area = request()->routeIs('seller.*') ? 'seller' : (request()->routeIs('admin.*') ? 'admin' : null);
    $menus = [
        'seller' => [
            'Toko' => ['seller.dashboard' => 'Ringkasan', 'seller.products.index' => 'Produk', 'seller.inventory.index' => 'Stok', 'seller.orders.index' => 'Pesanan', 'seller.complaints.index' => 'Komplain', 'seller.reviews.index' => 'Ulasan', 'seller.vouchers.index' => 'Voucher'],
            'Keuangan' => ['seller.wallet' => 'Saldo dan pencairan', 'seller.bank-accounts.index' => 'Rekening bank'],
            'Laporan' => ['seller.reports.sales' => 'Penjualan', 'seller.reports.products' => 'Produk terlaris', 'seller.reports.categories' => 'Kategori', 'seller.reports.inventory' => 'Inventaris', 'seller.reports.stock-movements' => 'Mutasi stok', 'seller.reports.customers' => 'Pelanggan', 'seller.reports.cashflow' => 'Arus kas', 'seller.reports.cancellations' => 'Pembatalan'],
            'Pengaturan' => ['seller.store.edit' => 'Profil toko'],
        ],
        'admin' => [
            'Platform' => ['admin.dashboard' => 'Ringkasan', 'admin.stores.index' => 'Toko', 'admin.users.index' => 'Pengguna', 'admin.categories.index' => 'Kategori', 'admin.products.index' => 'Moderasi produk', 'admin.reviews.index' => 'Ulasan'],
            'Transaksi' => ['admin.payments.index' => 'Pembayaran', 'admin.refunds.index' => 'Refund', 'admin.complaints.index' => 'Komplain', 'admin.withdrawals.index' => 'Pencairan dana'],
            'Promosi' => ['admin.vouchers.index' => 'Voucher platform', 'admin.banners.index' => 'Banner'],
            'Laporan' => ['admin.reports.stores' => 'Pertumbuhan toko', 'admin.reports.commissions' => 'Transaksi dan komisi', 'admin.reports.reconciliation' => 'Rekonsiliasi'],
            'Sistem' => ['admin.settings' => 'Pengaturan', 'admin.audit-logs' => 'Audit log'],
        ],
    ];
    $isCurrent = fn (string $name) => request()->routeIs(str_ends_with($name, '.index') ? Str::beforeLast($name, '.').'.*' : $name);
    $unread = $user?->unreadNotifications()->count();
    $cartCount = $user && ! $user->isAdmin() ? ($user->cart?->items()->count() ?? 0) : 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('head')
    <title>@yield('title', 'Belanja produk UMKM') - {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-700 antialiased" x-data="{ menu: false }">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:p-3">Langsung ke konten</a>
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-3">
            @if ($area)
                <button type="button" class="btn btn-sm lg:hidden" @click="menu = ! menu" :aria-expanded="menu">Menu</button>
            @endif
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-extrabold text-teal-800"><img src="{{ asset('images/logo.svg') }}" alt="" class="h-8 w-8"><span class="{{ $area ? '' : 'max-sm:sr-only' }}">TokoKita</span></a>
            @unless ($area)
                <form action="{{ route('catalog.index') }}" class="flex min-w-0 flex-1" role="search">
                    <input name="q" value="{{ request('q') }}" type="search" placeholder="Cari produk UMKM" aria-label="Cari produk" class="input rounded-r-none">
                    <button class="btn btn-primary rounded-l-none">Cari</button>
                </form>
            @endunless
            <nav class="ml-auto flex items-center gap-1 text-sm sm:gap-2" aria-label="Menu pengguna">
                @auth
                    @unless ($user->isAdmin())
                        <a href="{{ route('cart.index') }}" class="rounded-md px-2 py-2 font-medium hover:bg-slate-100">Keranjang<span class="{{ $cartCount ? '' : 'hidden' }} ml-1 rounded bg-amber-400 px-1.5 text-xs font-bold text-slate-900">{{ $cartCount }}</span></a>
                    @endunless
                    <a href="{{ route('notifications.index') }}" class="rounded-md px-2 py-2 font-medium hover:bg-slate-100 max-sm:hidden">Notifikasi<span class="{{ $unread ? '' : 'hidden' }} ml-1 rounded bg-red-600 px-1.5 text-xs font-bold text-white">{{ $unread }}</span></a>
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                        <button type="button" class="flex items-center gap-2 rounded-md px-2 py-1.5 font-medium hover:bg-slate-100" @click="open = ! open" :aria-expanded="open" data-testid="user-menu">
                            @if ($user->avatar_path)<img src="{{ media_url($user->avatar_path) }}" alt="" class="h-7 w-7 rounded-full object-cover">@else<span class="grid h-7 w-7 place-items-center rounded-full bg-teal-700 text-xs font-bold text-white" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</span>@endif
                            <span class="max-w-32 truncate max-md:sr-only">{{ $user->name }}</span>
                        </button>
                        <div x-show="open" x-cloak class="absolute right-0 mt-1 w-56 rounded-lg border border-slate-200 bg-white p-1 shadow-lg [&_a]:block [&_a]:rounded [&_a]:px-3 [&_a]:py-2 hover:[&_a]:bg-slate-100">
                            @if ($user->isAdmin())
                                <a href="{{ route('admin.dashboard') }}">Panel admin</a>
                            @else
                                <a href="{{ route('orders.index') }}">Pesanan saya</a>
                                <a href="{{ route('wishlist.index') }}">Favorit</a>
                                <a href="{{ route('addresses.index') }}">Alamat</a>
                                @if ($user->hasActiveStore())<a href="{{ route('seller.dashboard') }}">Kelola toko</a>@else<a href="{{ route('store-application.create') }}">Buka toko</a>@endif
                            @endif
                            <a href="{{ route('notifications.index') }}" class="sm:!hidden">Notifikasi ({{ $unread }})</a>
                            <a href="{{ route('profile.edit') }}">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full rounded px-3 py-2 text-left hover:bg-slate-100">Keluar</button></form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm max-sm:hidden">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <div class="mx-auto flex w-full max-w-7xl flex-1">
        @if ($area)
            <aside class="w-56 shrink-0 bg-slate-900 p-3 max-lg:fixed max-lg:inset-y-0 max-lg:left-0 max-lg:z-20 max-lg:overflow-y-auto max-lg:pt-20" :class="menu ? '' : 'max-lg:hidden'">
                <nav aria-label="{{ $area === 'seller' ? 'Menu penjual' : 'Menu admin' }}">
                    @foreach ($menus[$area] as $group => $links)
                        <p class="mb-1 mt-4 px-3 text-xs font-semibold text-slate-400 first:mt-1">{{ $group }}</p>
                        @foreach ($links as $name => $label)
                            <a href="{{ route($name) }}" class="nav-item" @if ($isCurrent($name)) aria-current="page" @endif>{{ $label }}</a>
                        @endforeach
                    @endforeach
                </nav>
            </aside>
        @endif
        <main id="konten" class="min-w-0 flex-1 px-4 py-6 lg:px-8">
            @foreach (['success' => 'border-emerald-300 bg-emerald-50 text-emerald-900', 'error' => 'border-red-300 bg-red-50 text-red-900'] as $type => $class)
                @if (session($type))
                    <div role="{{ $type === 'error' ? 'alert' : 'status' }}" data-testid="flash-{{ $type }}" class="mb-5 rounded-lg border px-4 py-3 text-sm font-medium {{ $class }}">{{ session($type) }}</div>
                @endif
            @endforeach
            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900">
                    <p class="font-semibold">Periksa kembali isian Anda:</p>
                    <ul class="ml-5 list-disc">@foreach (array_unique($errors->all()) as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap justify-between gap-2 px-4 py-5 text-sm text-slate-500">
            <p>TokoKita, tempat UMKM berjualan.</p>
            <p>Proyek praktikum Pemrograman Web Berbasis AI, {{ now()->year }}</p>
        </div>
    </footer>

    <dialog id="confirm-dialog" class="w-full max-w-sm rounded-lg p-6 backdrop:bg-slate-900/50">
        <form method="dialog">
            <h2>Konfirmasi</h2>
            <p class="my-4 text-sm text-slate-600"></p>
            <div class="flex justify-end gap-2"><button value="tidak" class="btn">Batal</button><button value="ya" class="btn btn-primary">Ya, lanjutkan</button></div>
        </form>
    </dialog>
</body>
</html>
