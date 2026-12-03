<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gurau Baturraden — Natural Experience Destination')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/gurau.css') }}">
</head>
<body class="bg-white text-[#161616] min-h-screen flex flex-col">
    @php
        $cartCount = auth()->check() ? auth()->user()->cartItems()->count() : 0;
        $hideBottomNav = View::hasSection('hide_bottom_nav');
    @endphp

    <header class="hidden md:block sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-[#ebebeb]">
        <div class="max-w-[1200px] mx-auto px-6 lg:px-8 h-[84px] flex items-center justify-between gap-8">
            <a href="{{ route('home') }}" class="flex items-center shrink-0">
                <x-gurau-logo class="h-[50px] w-[124px]" />
            </a>

            <nav class="flex items-center gap-8 text-[14px]">
                <a href="{{ route('home') }}"
                   class="transition {{ request()->routeIs('home') ? 'font-semibold text-[#2c6e49]' : 'font-normal text-[#161616] hover:text-[#2c6e49]' }}">
                    Beranda
                </a>
                <a href="{{ route('paket-wisata') }}"
                   class="transition {{ request()->routeIs('paket-wisata') ? 'font-semibold text-[#2c6e49]' : 'font-normal text-[#161616] hover:text-[#2c6e49]' }}">
                    Paket wisata
                </a>
                <a href="{{ route('sewa-tempat') }}"
                   class="transition {{ request()->routeIs('sewa-tempat') ? 'font-semibold text-[#2c6e49]' : 'font-normal text-[#161616] hover:text-[#2c6e49]' }}">
                    Sewa tempat
                </a>
                <a href="{{ route('orders.index') }}"
                   class="transition {{ request()->routeIs('orders.*') ? 'font-semibold text-[#2c6e49]' : 'font-normal text-[#161616] hover:text-[#2c6e49]' }}">
                    Pesanan
                </a>
                <a href="{{ route('cart.index') }}"
                   class="relative inline-flex items-center gap-1.5 transition {{ request()->routeIs('cart.*') ? 'font-semibold text-[#2c6e49]' : 'font-normal text-[#161616] hover:text-[#2c6e49]' }}">
                    <span>Keranjang</span>
                    @if ($cartCount > 0)
                        <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-[#2c6e49] text-white text-[11px] font-semibold">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
            </nav>

            <div class="flex items-center gap-3 shrink-0">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center justify-center h-[42px] px-4 rounded-[10px] border border-[#2c6e49] text-[#2c6e49] text-[13px] font-semibold hover:bg-[#edf5ef] transition">
                            Panel Admin
                        </a>
                    @endif
                    <a href="{{ route('profile.index') }}"
                       class="inline-flex items-center justify-center h-[42px] px-6 rounded-[10px] bg-[#2c6e49] text-white text-[14px] font-medium hover:bg-[#215538] transition">
                        Profil
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center h-[42px] px-6 rounded-[10px] bg-[#2c6e49] text-white text-[14px] font-medium hover:bg-[#215538] transition">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    @if (session('success') || session('error'))
        <div class="max-w-[1200px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            @if (session('success'))
                <div class="flex items-center justify-between gap-3 rounded-[12px] bg-[#f0fdf4] border border-[#bbf7d0] px-4 py-3 text-[13px] text-[#166534] font-medium">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-[#166534]/70 hover:text-[#166534] font-bold">&times;</button>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-center justify-between gap-3 rounded-[12px] bg-[#fef2f2] border border-[#fecaca] px-4 py-3 text-[13px] text-[#b91c1c] font-medium">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-[#b91c1c]/70 hover:text-[#b91c1c] font-bold">&times;</button>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1 w-full {{ $hideBottomNav ? 'pb-8' : 'pb-24 md:pb-12' }}">
        @yield('content')
    </main>

    <footer class="hidden md:block bg-[#f4f4f4] border-t border-[#ebebeb] mt-auto">
        <div class="max-w-[1200px] mx-auto px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <p class="font-semibold text-[18px] text-[#2c6e49]">Gurau Baturraden</p>
                <p class="text-[13px] text-[#68736c] mt-1">Natural experience destination</p>
            </div>
            <div class="flex flex-wrap items-center gap-6 text-[13px] text-[#68736c]">
                <a href="{{ route('tiket-masuk') }}" class="hover:text-[#2c6e49]">Tiket Masuk</a>
                <a href="{{ route('paket-wisata') }}" class="hover:text-[#2c6e49]">Paket Wisata</a>
                <a href="{{ route('sewa-tempat') }}" class="hover:text-[#2c6e49]">Sewa Tempat</a>
            </div>
        </div>
    </footer>

    @unless ($hideBottomNav)
        <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 px-2 pb-2 pointer-events-none">
            <div class="pointer-events-auto max-w-[430px] mx-auto bg-white border border-[#ebebeb] rounded-[20px] shadow-[0_-2px_12px_rgba(0,0,0,0.06)] h-[67px] px-4 flex items-center justify-around">
                <a href="{{ route('home') }}"
                   aria-label="Beranda"
                   class="relative flex items-center justify-center w-[52px] h-[52px] rounded-full transition {{ request()->routeIs('home') ? 'bg-[#2c6e49] text-white' : 'text-[#161616] hover:bg-[#f4f4f4]' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                </a>

                <a href="{{ route('orders.index') }}"
                   aria-label="Pesanan"
                   class="relative flex items-center justify-center w-[52px] h-[52px] rounded-full transition {{ request()->routeIs('orders.*') ? 'bg-[#2c6e49] text-white' : 'text-[#161616] hover:bg-[#f4f4f4]' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="4" y="4" width="16" height="16" rx="4" />
                        <path stroke-linecap="round" d="M8.5 9.5h7M8.5 12.5h7M8.5 15.5h4.5" />
                    </svg>
                </a>

                <a href="{{ route('cart.index') }}"
                   aria-label="Keranjang"
                   class="relative flex items-center justify-center w-[52px] h-[52px] rounded-full transition {{ request()->routeIs('cart.*') ? 'bg-[#2c6e49] text-white' : 'text-[#161616] hover:bg-[#f4f4f4]' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.2 10.2a1 1 0 001 .8h9.6a1 1 0 001-.78L21 7H6.5" />
                        <circle cx="9.5" cy="19.5" r="1.25" fill="currentColor" stroke="none" />
                        <circle cx="17.5" cy="19.5" r="1.25" fill="currentColor" stroke="none" />
                    </svg>
                    @if ($cartCount > 0)
                        <span class="absolute top-1.5 right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#ec291c] text-white text-[10px] font-bold flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ auth()->check() ? route('profile.index') : route('login') }}"
                   aria-label="Profil"
                   class="relative flex items-center justify-center w-[52px] h-[52px] rounded-full transition {{ request()->routeIs('profile.*') ? 'bg-[#2c6e49] text-white' : 'text-[#161616] hover:bg-[#f4f4f4]' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="8.5" r="3.5" />
                        <path stroke-linecap="round" d="M5.5 20a6.5 6.5 0 0113 0" />
                    </svg>
                </a>
            </div>
        </nav>
    @endunless

    @stack('scripts')
</body>
</html>
