@extends('layouts.auth')

@section('title', 'Lupa Password — Gurau Baturraden')

@section('content')
<div class="min-h-screen bg-[#f4f4f4] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-[440px] bg-white border border-[#ebebeb] rounded-[24px] p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col items-center text-center mb-6">
            <x-gurau-logo class="h-[58px] w-[144px]" />
        </div>

        @if ($sentEmail)
            <div class="text-center space-y-4">
                <div class="mx-auto w-14 h-14 rounded-full bg-[#edf5ef] text-[#2c6e49] flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h1 class="text-[20px] font-semibold text-[#161616]">Email Terkirim</h1>
                <p class="text-[13px] text-[#68736c] leading-relaxed">
                    Tautan pengaturan ulang password telah dikirim ke <strong class="text-[#161616]">{{ $sentEmail }}</strong>. Periksa kotak masuk atau folder spam Anda.
                </p>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center w-full h-[50px] rounded-[16px] bg-[#2c6e49] hover:bg-[#215538] text-white text-[14px] font-semibold transition">
                    Kembali ke Halaman Masuk
                </a>
            </div>
        @else
            <h1 class="text-[20px] font-semibold text-[#161616]">Lupa Password?</h1>
            <p class="text-[13px] text-[#68736c] mt-1 mb-5">
                Masukkan email yang terdaftar pada akun Gurau Baturraden Anda.
            </p>

            @if ($errors->any())
                <div class="mb-4 rounded-[12px] bg-[#fef2f2] border border-[#fecaca] px-4 py-3 text-[13px] text-[#b91c1c]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[12px] font-semibold text-[#161616] mb-1.5">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@email.com"
                           class="w-full h-[50px] px-4 rounded-[14px] bg-[#f4f4f4] border border-[#ebebeb] text-[14px] focus:bg-white focus:border-[#2c6e49] focus:outline-none">
                </div>
                <button type="submit"
                        class="w-full h-[50px] rounded-[16px] bg-[#2c6e49] hover:bg-[#215538] text-white text-[14px] font-semibold transition cursor-pointer">
                    Kirim Tautan Reset
                </button>
            </form>

            <p class="mt-5 text-center text-[13px]">
                <a href="{{ route('login') }}" class="font-medium text-[#2c6e49] hover:underline">Kembali ke Masuk</a>
            </p>
        @endif
    </div>
</div>
@endsection
