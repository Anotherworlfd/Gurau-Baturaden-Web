<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — Gurau Baturraden')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gurau/logo-gurau-small.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">
    @php
        $pendingBadge = \App\Models\Order::where('status', \App\Models\Order::STATUS_MENUNGGU_VERIFIKASI)->count();
    @endphp

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <a href="{{ route('admin.dashboard') }}">
                    <x-gurau-logo style="width:92px;height:36px;" />
                </a>
                <span class="badge badge-soft">ADMIN</span>
            </div>

            <nav class="admin-menu">
                <a href="{{ route('admin.dashboard') }}" class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.orders') }}" class="admin-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                    <span>Pemesanan</span>
                </a>
                <a href="{{ route('admin.payments') }}" class="admin-link {{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
                    <span>Pembayaran</span>
                    @if ($pendingBadge > 0)
                        <span class="badge badge-warning">{{ $pendingBadge }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.products') }}" class="admin-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                    <span>Paket &amp; Harga</span>
                </a>
                <a href="{{ route('home') }}" class="admin-link" style="margin-top:12px;border-top:1px solid var(--border);border-radius:0;padding-top:14px;">
                    <span>Lihat Web Customer &rarr;</span>
                </a>
            </nav>

            <div class="admin-sidebar-foot">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-block btn-sm">Keluar Admin</button>
                </form>
            </div>
        </aside>

        <div class="admin-content-wrap">
            <header class="admin-topbar">
                <form action="{{ route('admin.orders') }}" method="GET" style="width:300px;">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari ID transaksi, nama pelanggan..." class="form-control">
                </form>

                <div class="row-gap">
                    <span class="badge badge-soft">Admin: {{ auth()->user()->name }}</span>
                </div>
            </header>

            <main class="admin-main">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <nav class="admin-bottom-nav">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders') ? 'active' : '' }}">Pemesanan</a>
        <a href="{{ route('admin.payments') }}" class="{{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
            Pembayaran {{ $pendingBadge > 0 ? "($pendingBadge)" : '' }}
        </a>
        <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">Paket</a>
    </nav>

    @stack('scripts')
</body>
</html>
