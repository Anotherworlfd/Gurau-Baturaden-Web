@extends('layouts.auth')

@section('title', 'Selamat Datang — Gurau Baturraden')

@section('content')
<div class="relative min-h-screen w-full overflow-hidden flex items-center justify-center">
    <img src="{{ asset('images/gurau/welcome-bg.png') }}"
         alt="Gurau Baturraden"
         class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 backdrop-blur-[2px]"
         style="background: linear-gradient(180.65deg, rgba(0, 0, 0, 0.15) 8.44%, rgba(20, 20, 20, 0.88) 100%);">
    </div>

    <div class="relative z-10 w-full max-w-[460px] mx-auto px-6 py-12 min-h-screen flex flex-col justify-between items-center text-center">
        <div class="pt-14 sm:pt-20 flex flex-col items-center">
            <x-gurau-logo class="h-[96px] w-[236px] sm:h-[112px] sm:w-[276px]" />
            <p class="mt-3 text-[15px] sm:text-[17px] font-medium text-white/95 tracking-wide">
                Natural experience destination
            </p>
        </div>

        <div class="w-full max-w-[320px] pb-8 space-y-4">
            <a href="{{ route('home') }}"
               class="flex items-center justify-center w-full h-[54px] rounded-[20px] bg-[#2c6e49] hover:bg-[#215538] text-[#f4f4f4] text-[18px] font-medium shadow-lg transition">
                Mulai
            </a>
            <p class="text-[14px] font-medium text-white/90">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="underline font-semibold text-white hover:text-[#bbf7d0]">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection
