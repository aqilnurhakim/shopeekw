<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin MallKita')</title>
    <link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <span class="market-brand-mark">AD</span>
                <div>
                    <div>Admin Center</div>
                    <div class="admin-subtitle">MallKita Operation Panel</div>
                </div>
            </div>
            <nav>
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
                <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">📦 Produk</a>
                <a class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">🧾 Pesanan</a>
                <a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">👥 Pembeli</a>
                <a href="{{ route('store.home') }}">🛍️ Lihat Toko</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">🚪 Logout</button>
                </form>
            </nav>
        </aside>
        <main class="admin-main">
            <div class="admin-top">
                <div>
                    <div class="admin-page-kicker">Panel Admin</div>
                    <h1>@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="admin-user-pill">{{ auth()->user()->name }}</div>
            </div>
            @include('layouts.partials.flash')
            @yield('content')
        </main>
    </div>
</body>
</html>
