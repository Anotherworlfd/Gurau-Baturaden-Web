@extends('layouts.app')

@section('title', 'Profil — Gurau Baturraden')

@section('content')
<div class="container page-section stack-lg">
    <h1 class="page-title">Profil</h1>

    <div class="profile-grid">
        <div class="stack-md">
            <div class="profile-sidebar-card stack-md">
                <div class="avatar-circle">{{ $user->initials() }}</div>
                <div>
                    <p style="font-weight:600;font-size:20px;">{{ $user->name }}</p>
                    <p class="text-muted" style="font-size:13px;margin-top:4px;">{{ $user->email }}</p>
                    @if ($user->phone)
                        <p class="text-muted" style="font-size:13px;">{{ $user->phone }}</p>
                    @endif
                </div>

                <button type="button"
                        onclick="document.getElementById('editProfileForm').classList.toggle('hidden')"
                        class="btn btn-outline btn-block" style="height:48px;border-radius:10px;color:var(--primary);">
                    Edit Profil
                </button>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-block" style="height:48px;border-radius:10px;color:var(--primary);">Keluar</button>
                </form>

                <form id="editProfileForm"
                      action="{{ route('profile.update') }}"
                      method="POST"
                      class="{{ $errors->any() ? '' : 'hidden' }}"
                      style="border-top:1px solid var(--border);padding-top:14px;">
                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Simpan Perubahan</button>
                </form>
            </div>

            @if (! $user->isAdmin())
                <form action="{{ route('profile.destroy') }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus akun ini secara permanen?')"
                      class="danger-box stack-sm">
                    @csrf
                    @method('DELETE')
                    <p style="font-weight:700;font-size:13px;color:var(--danger-text);">Hapus Akun Permanen</p>
                    <input type="password" name="password" required placeholder="Konfirmasi password Anda" class="form-control">
                    <button type="submit" class="btn btn-danger btn-block btn-sm">Hapus Akun Saya</button>
                </form>
            @endif
        </div>

        <div class="stack-md">
            <div class="stack-sm">
                <p class="form-label">Akun</p>
                <div class="menu-list">
                    <button type="button" onclick="document.getElementById('editProfileForm').classList.remove('hidden')" class="menu-item">
                        <div>	
                            <p style="font-weight:600;">Informasi Pribadi</p>
                            <p class="text-muted">Nama dan informasi kontak</p>
                        </div>
                        <span>&rsaquo;</span>
                    </button>
                    <a href="{{ route('orders.index') }}" class="menu-item">
                        <div>
                            <p style="font-weight:600;">Pesanan Saya ({{ $ordersCount }})</p>
                            <p class="text-muted">Lihat riwayat pesanan kamu</p>
                        </div>
                        <span>&rsaquo;</span>
                    </a>
                </div>
            </div>

            <div class="stack-sm">
                <p class="form-label">Bantuan &amp; Informasi</p>
                <div class="menu-list">
                    <a href="{{ route('faq.index') }}" class="menu-item">
                        <div>
                            <p style="font-weight:600;">FAQ &amp; Tanya Jawab</p>
                            <p class="text-muted">Pertanyaan umum seputar layanan wisata</p>
                        </div>
                        <span>&rsaquo;</span>
                    </a>
                    <div class="menu-item" style="cursor:default;">
                        <div>
                            <p style="font-weight:600;">Loket Bantuan</p>
                            <p class="text-muted">Operasional Gurau Baturraden (08:00 - 17:00 WIB)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
