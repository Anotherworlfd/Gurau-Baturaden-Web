<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gurau Baturraden — Natural Experience Destination')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gurau/logo-gurau-small.png') }}">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth-profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/katalog-faq.css') }}">
    <link rel="stylesheet" href="{{ asset('css/transaksi.css') }}">
</head>
<body>
    @php
        $cartCount = auth()->check() ? auth()->user()->cartItems()->count() : 0;
        $hideBottomNav = View::hasSection('hide_bottom_nav');
    @endphp

    <header class="site-header">
        <div class="container site-header-inner">
            <a href="{{ route('home') }}">
                <x-gurau-logo />
            </a>

            <nav class="site-nav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('paket-wisata') }}" class="{{ request()->routeIs('paket-wisata', 'semua-paket', 'sewa-tempat', 'products.*') ? 'active' : '' }}">Paket wisata</a>
                <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">Pesanan</a>
                <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">
                    Keranjang
                    @if ($cartCount > 0)
                        <span class="cart-count">{{ $cartCount }}</span>
                    @endif
                </a>
            </nav>

            <div class="row-gap">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-green">Panel Admin</a>
                    @endif
                    <a href="{{ route('profile.index') }}" class="btn btn-primary" style="min-width:108px;height:42px;border-radius:10px;">Profil</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary" style="min-width:108px;height:42px;border-radius:10px;">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    <div class="mobile-topbar">
        <a href="{{ route('home') }}">
            <x-gurau-logo style="width:96px;height:38px;" />
        </a>
        <div class="row-gap">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="badge badge-soft">Admin</a>
                @endif
                <a href="{{ route('profile.index') }}" class="btn btn-sm btn-outline">{{ auth()->user()->initials() }}</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Masuk</a>
            @endauth
        </div>
    </div>

    @if (session('success') || session('error'))
        <div class="container" style="padding-top: 14px;">
            @if (session('success'))
                <div class="alert alert-success row-between">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;cursor:pointer;font-weight:700;">&times;</button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger row-between">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;cursor:pointer;font-weight:700;">&times;</button>
                </div>
            @endif
        </div>
    @endif

    <main class="main-content" @if($hideBottomNav) style="padding-bottom: 32px;" @endif>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container row-between">
            <div>
                <p style="font-weight:600;font-size:18px;color:var(--primary);">Gurau Baturraden</p>
                <p class="text-muted" style="font-size:13px;margin-top:4px;">Natural experience destination</p>
            </div>
            <div class="footer-links">
                <a href="{{ route('tiket-masuk') }}">Tiket Masuk</a>
                <a href="{{ route('paket-wisata') }}">Paket Wisata</a>
                <a href="{{ route('sewa-tempat') }}">Sewa Tempat</a>
                <a href="{{ route('faq.index') }}">FAQ</a>
            </div>
        </div>
    </footer>

    @unless ($hideBottomNav)
        <nav class="bottom-nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                <span>Beranda</span>
            </a>
            <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
                <span>Pesanan</span>
            </a>
            <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">
                <span>Keranjang {{ $cartCount > 0 ? "($cartCount)" : '' }}</span>
            </a>
            <a href="{{ auth()->check() ? route('profile.index') : route('login') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <span>Profil</span>
            </a>
        </nav>
    @endunless

    @stack('scripts')
</body>
</html>
