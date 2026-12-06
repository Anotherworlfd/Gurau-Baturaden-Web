@extends('layouts.app')

@section('title', 'Profil — Gurau Baturraden')

@section('content')
<div class="max-w-[960px] mx-auto px-4 sm:px-6 lg:px-8 pt-4 md:pt-8 space-y-6">
    <h1 class="text-[22px] md:text-[28px] font-bold text-[#161616]">Profil</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white border border-[#ebebeb] rounded-[16px] p-5 shadow-[0_2px_4px_rgba(24,56,34,0.04)] space-y-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-[56px] h-[56px] rounded-full bg-[#f4f4f4] text-[#2c6e49] font-semibold text-[20px] flex items-center justify-center shrink-0">
                        {{ $user->initials() }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-[16px] text-[#161616] truncate">{{ $user->name }}</p>
                        <p class="text-[12px] text-[#68736c] truncate">{{ $user->email }}</p>
                        @if ($user->phone)
                            <p class="text-[11px] text-[#68736c] mt-0.5">{{ $user->phone }}</p>
                        @endif
                    </div>
                </div>

                <button type="button"
                        onclick="document.getElementById('editProfileForm').classList.toggle('hidden')"
                        class="w-full h-[38px] rounded-[10px] border border-[#2c6e49] text-[#2c6e49] hover:bg-[#edf5ef] text-[12px] font-semibold flex items-center justify-center gap-2 transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M4 20h4l10.293-10.293a1 1 0 000-1.414l-2.586-2.586a1 1 0 00-1.414 0L4 16v4z" />
                    </svg>
                    <span>Edit Profil</span>
                </button>

                <form id="editProfileForm"
                      action="{{ route('profile.update') }}"
                      method="POST"
                      class="{{ $errors->any() ? '' : 'hidden' }} pt-3 border-t border-[#ebebeb] space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-[11px] font-semibold text-[#161616] mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full h-[42px] px-3 rounded-[10px] border border-[#ebebeb] text-[13px] focus:border-[#2c6e49] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#161616] mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full h-[42px] px-3 rounded-[10px] border border-[#ebebeb] text-[13px] focus:border-[#2c6e49] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#161616] mb-1">Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full h-[42px] px-3 rounded-[10px] border border-[#ebebeb] text-[13px] focus:border-[#2c6e49] focus:outline-none">
                    </div>
                    <button type="submit"
                            class="w-full h-[40px] rounded-[10px] bg-[#2c6e49] hover:bg-[#215538] text-white text-[12px] font-semibold cursor-pointer">
                        Simpan Perubahan
                    </button>
                </form>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full h-[46px] rounded-[12px] bg-white border border-[#ebebeb] hover:border-[#fecaca] hover:bg-[#fef2f2] text-[#ec291c] text-[13px] font-semibold flex items-center justify-center gap-2 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>

            @if (! $user->isAdmin())
                <form action="{{ route('profile.destroy') }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus akun ini secara permanen?')"
                      class="bg-white border border-[#fecaca] rounded-[16px] p-4 space-y-2.5">
                    @csrf
                    @method('DELETE')
                    <p class="text-[12px] font-semibold text-[#b91c1c]">Hapus Akun Permanen</p>
                    <input type="password" name="password" required placeholder="Konfirmasi password Anda"
                           class="w-full h-[38px] px-3 rounded-[10px] border border-[#fecaca] text-[12px] focus:outline-none">
                    <button type="submit"
                            class="w-full h-[38px] rounded-[10px] bg-[#dc2626] hover:bg-[#b91c1c] text-white text-[12px] font-semibold cursor-pointer">
                        Hapus Akun Saya
                    </button>
                </form>
            @endif
        </div>

        <div class="lg:col-span-7 space-y-5">
            <div class="space-y-2.5">
                <p class="text-[12px] font-semibold text-[#68736c]">Akun</p>
                <div class="bg-white border border-[#ebebeb] rounded-[16px] shadow-[0_2px_4px_rgba(24,56,34,0.04)] divide-y divide-[#ebebeb]">
                    <button type="button"
                            onclick="document.getElementById('editProfileForm').classList.remove('hidden')"
                            class="w-full px-4 py-4 flex items-center gap-3 text-left hover:bg-[#f9faf9] transition cursor-pointer">
                        <span class="w-9 h-9 rounded-full bg-[#edf5ef] text-[#2c6e49] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M5 20a7 7 0 0114 0" />
                            </svg>
                        </span>
                        <div class="flex-1">
                            <p class="font-semibold text-[13px] text-[#161616]">Informasi Pribadi</p>
                            <p class="text-[11px] text-[#68736c]">Nama dan informasi kontak</p>
                        </div>
                        <span class="text-[#68736c]">&rsaquo;</span>
                    </button>

                    <a href="{{ route('orders.index') }}" class="px-4 py-4 flex items-center gap-3 hover:bg-[#f9faf9] transition">
                        <span class="w-9 h-9 rounded-full bg-[#edf5ef] text-[#2c6e49] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </span>
                        <div class="flex-1">
                            <p class="font-semibold text-[13px] text-[#161616]">Pesanan Saya ({{ $ordersCount }})</p>
                            <p class="text-[11px] text-[#68736c]">Lihat riwayat pesanan kamu</p>
                        </div>
                        <span class="text-[#68736c]">&rsaquo;</span>
                    </a>
                </div>
            </div>

            <div class="space-y-2.5">
                <p class="text-[12px] font-semibold text-[#68736c]">Bantuan &amp; informasi</p>
                <div class="bg-white border border-[#ebebeb] rounded-[16px] shadow-[0_2px_4px_rgba(24,56,34,0.04)] divide-y divide-[#ebebeb]">
                    <div class="px-4 py-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-full bg-[#f4f4f4] text-[#2c6e49] flex items-center justify-center shrink-0 font-bold text-[13px]">?</span>
                        <div class="flex-1">
                            <p class="font-semibold text-[13px] text-[#161616]">Bantuan</p>
                            <p class="text-[11px] text-[#68736c]">Hubungi loket Gurau Baturraden (08:00 - 17:00 WIB)</p>
                        </div>
                    </div>
                    <div class="px-4 py-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-full bg-[#f4f4f4] text-[#2c6e49] flex items-center justify-center shrink-0 font-bold text-[13px]">&#10003;</span>
                        <div class="flex-1">
                            <p class="font-semibold text-[13px] text-[#161616]">Kebijakan Privasi</p>
                            <p class="text-[11px] text-[#68736c]">Data pemesanan digunakan khusus untuk verifikasi kunjungan</p>
                        </div>
                    </div>
                    <div class="px-4 py-4 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-full bg-[#f4f4f4] text-[#2c6e49] flex items-center justify-center shrink-0 font-bold text-[13px]">i</span>
                        <div class="flex-1">
                            <p class="font-semibold text-[13px] text-[#161616]">Tentang Aplikasi</p>
                            <p class="text-[11px] text-[#68736c]">Gurau Baturraden &bull; Natural experience destination</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
