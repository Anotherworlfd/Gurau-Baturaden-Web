@extends('layouts.auth')

@section('title', 'Daftar Akun — Gurau Baturraden')

@section('content')
<div class="min-h-screen bg-[#f4f4f4] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-[460px] bg-white border border-[#ebebeb] rounded-[24px] p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col items-center text-center mb-6">
            <a href="{{ route('home') }}">
                <x-gurau-logo class="h-[60px] w-[148px]" />
            </a>
            <h1 class="mt-4 text-[22px] font-semibold text-[#161616]">Daftar Akun Customer</h1>
            <p class="text-[13px] text-[#68736c] mt-1">Buat akun untuk memesan tiket, paket wisata, dan gazebo.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-[12px] bg-[#fef2f2] border border-[#fecaca] px-4 py-3 text-[13px] text-[#b91c1c]">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-[12px] font-semibold text-[#161616] mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Masukkan nama lengkap"
                       class="w-full h-[50px] px-4 rounded-[14px] bg-[#f4f4f4] border border-[#ebebeb] text-[14px] focus:bg-white focus:border-[#2c6e49] focus:outline-none">
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-[#161616] mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="nama@email.com"
                       class="w-full h-[50px] px-4 rounded-[14px] bg-[#f4f4f4] border border-[#ebebeb] text-[14px] focus:bg-white focus:border-[#2c6e49] focus:outline-none">
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-[#161616] mb-1.5">Nomor WhatsApp / HP</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                       placeholder="08xxxxxxxxxx"
                       class="w-full h-[50px] px-4 rounded-[14px] bg-[#f4f4f4] border border-[#ebebeb] text-[14px] focus:bg-white focus:border-[#2c6e49] focus:outline-none">
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-[#161616] mb-1.5">Password</label>
                <input type="password" name="password" required
                       placeholder="Minimal 8 karakter"
                       class="w-full h-[50px] px-4 rounded-[14px] bg-[#f4f4f4] border border-[#ebebeb] text-[14px] focus:bg-white focus:border-[#2c6e49] focus:outline-none">
            </div>

            <div>
                <label class="block text-[12px] font-semibold text-[#161616] mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                       placeholder="Ulangi password"
                       class="w-full h-[50px] px-4 rounded-[14px] bg-[#f4f4f4] border border-[#ebebeb] text-[14px] focus:bg-white focus:border-[#2c6e49] focus:outline-none">
            </div>

            <button type="submit"
                    class="w-full h-[52px] rounded-[16px] bg-[#2c6e49] hover:bg-[#215538] text-white text-[15px] font-semibold transition cursor-pointer">
                Daftar Sekarang
            </button>
        </form>

        <p class="mt-6 text-center text-[13px] text-[#68736c]">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#2c6e49] hover:underline">Masuk</a>
        </p>
    </div>
</div>
@endsection
