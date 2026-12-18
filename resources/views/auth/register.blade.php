@extends('layouts.auth')

@section('title', 'Daftar Akun — Gurau Baturraden')

@section('content')
<div class="auth-center">
    <div class="auth-box stack-md">
        <div class="auth-header">
            <a href="{{ route('home') }}"><x-gurau-logo /></a>
            <h1 class="auth-title">Daftar Akun Customer</h1>
            <p class="auth-sub">Buat akun untuk memesan tiket, paket wisata, dan gazebo.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Nomor WhatsApp / HP</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" required placeholder="Minimal 8 karakter" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required placeholder="Ulangi password" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
        </form>

        <p class="text-muted" style="text-align:center;">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color:var(--primary);font-weight:700;">Masuk</a>
        </p>
    </div>
</div>
@endsection
