@extends('layouts.auth')

@section('title', $mode === 'admin' ? 'Masuk Admin — Gurau Baturraden' : 'Masuk — Gurau Baturraden')

@section('content')
<div class="min-h-screen bg-[#f4f4f4] flex flex-col lg:flex-row">
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden items-end p-12">
        <img src="{{ asset('images/gurau/welcome-bg.png') }}" alt="Gurau Baturraden" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-black/10"></div>
        <div class="relative z-10 text-white max-w-md space-y-3">
            <x-gurau-logo class="h-[64px] w-[158px]" />
            <h2 class="text-3xl font-bold leading-snug">Liburan seru bersama keluarga di Gurau Baturraden</h2>
            <p class="text-sm text-white/85">Pesan tiket masuk, paket outbound, camping, makrab, hingga sewa gazebo secara praktis dan aman.</p>
        </div>
    </div>

    <div class="flex-1 flex flex-col justify-between px-5 py-6 sm:px-10 lg:px-16 max-w-[520px] mx-auto w-full">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-[13px] font-medium text-[#68736c] hover:text-[#2c6e49] inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Beranda
            </a>

            <a href="{{ route('login', ['mode' => $mode === 'admin' ? 'customer' : 'admin']) }}"
               class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-white border border-[#ebebeb] shadow-xs">
                <span class="text-[12px] font-medium text-[#2c6e49]">
                    {{ $mode === 'admin' ? 'Admin' : 'Pengguna' }}
                </span>
                <span class="relative inline-flex items-center w-[48px] h-[26px] rounded-full bg-[#2c6e49] p-0.5 transition">
                    <span class="w-[22px] h-[22px] rounded-full bg-[#f4f4f4] shadow transform transition {{ $mode === 'admin' ? 'translate-x-[22px]' : 'translate-x-0' }}"></span>
                </span>
            </a>
        </div>

        <div class="my-auto py-8">
            <div class="flex justify-center mb-8 lg:hidden">
                <x-gurau-logo class="h-[84px] w-[206px]" />
            </div>

            <div class="mb-6">
                <h1 class="text-[22px] sm:text-[26px] font-semibold text-[#161616]">
                    {{ $mode === 'admin' ? 'Masuk Admin' : 'Masuk' }}
                </h1>
                <p class="text-[14px] sm:text-[15px] text-[#373737] mt-1">
                    {{ $mode === 'admin' ? 'Gunakan akun admin yang terdaftar' : 'Selamat datang kembali' }}
                </p>
            </div>

            @if (session('error'))
                <div class="mb-4 rounded-[14px] bg-[#fef2f2] border border-[#fecaca] px-4 py-3 text-[13px] text-[#b91c1c]">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-[14px] bg-[#fef2f2] border border-[#fecaca] px-4 py-3 text-[13px] text-[#b91c1c]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="mode" value="{{ $mode }}">

                <div class="relative flex items-center bg-[#f4f4f4] lg:bg-white border border-[#ebebeb] rounded-[20px] h-[60px] px-4 shadow-[0_2px_6px_rgba(0,0,0,0.04)] focus-within:border-[#2c6e49] focus-within:ring-2 focus-within:ring-[#2c6e49]/15 transition">
                    <svg class="w-5 h-5 text-[#68736c] shrink-0 mr-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path d="M3 7l9 6 9-6" />
                    </svg>
                    <input type="text"
                           name="login"
                           value="{{ old('login') }}"
                           required
                           placeholder="{{ $mode === 'admin' ? 'Email admin' : 'Email atau nomor HP' }}"
                           class="w-full bg-transparent text-[15px] text-[#161616] placeholder-[#68736c] focus:outline-none">
                </div>

                <div class="relative flex items-center bg-[#f4f4f4] lg:bg-white border border-[#ebebeb] rounded-[20px] h-[60px] px-4 shadow-[0_2px_6px_rgba(0,0,0,0.04)] focus-within:border-[#2c6e49] focus-within:ring-2 focus-within:ring-[#2c6e49]/15 transition">
                    <svg class="w-5 h-5 text-[#68736c] shrink-0 mr-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="5" y="11" width="14" height="10" rx="2" />
                        <path d="M8 11V7a4 4 0 118 0v4" />
                    </svg>
                    <input type="password"
                           name="password"
                           required
                           placeholder="Password"
                           class="w-full bg-transparent text-[15px] text-[#161616] placeholder-[#68736c] focus:outline-none">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-[12px] font-medium text-[#161616] cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-[#161616] text-[#2c6e49] focus:ring-[#2c6e49]">
                        <span>Ingat saya</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-[12px] font-medium text-[#2c6e49] hover:underline">
                        Lupa Password?
                    </a>
                </div>

                <button type="submit"
                        class="w-full h-[53px] rounded-[20px] bg-[#2c6e49] hover:bg-[#215538] text-[#f4f4f4] text-[15px] font-medium shadow-sm transition cursor-pointer">
                    {{ $mode === 'admin' ? 'Masuk sebagai Admin' : 'Masuk' }}
                </button>
            </form>

            @if ($mode === 'admin')
                <p class="mt-6 text-center text-[12px] text-[#68736c]">
                    Akses khusus pengelola Gurau Baturraden.
                </p>
            @else
                <p class="mt-6 text-center text-[12px] text-[#161616]">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-[#2c6e49] hover:underline">Daftar</a>
                </p>
            @endif
        </div>

        <div class="text-center text-[11px] text-[#68736c]">
            Gurau Baturraden &bull; Natural experience destination
        </div>
    </div>
</div>
@endsection
