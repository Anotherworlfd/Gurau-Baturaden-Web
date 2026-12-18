@extends('layouts.auth')

@section('title', $mode === 'admin' ? 'Masuk Admin — Gurau Baturraden' : 'Masuk — Gurau Baturraden')

@section('content')
<div class="auth-center">
    <div class="auth-box stack-md">
        <div class="row-between">
            <a href="{{ route('home') }}" class="text-muted">&larr; Beranda</a>
            <div class="role-switch">
                <a href="{{ route('login', ['mode' => 'customer']) }}" class="{{ $mode !== 'admin' ? 'active' : '' }}">Pengguna</a>
                <a href="{{ route('login', ['mode' => 'admin']) }}" class="{{ $mode === 'admin' ? 'active' : '' }}">Admin</a>
            </div>
        </div>

        <div class="auth-header">
            <x-gurau-logo />
            <h1 class="auth-title">{{ $mode === 'admin' ? 'Masuk Admin' : 'Masuk' }}</h1>
            <p class="auth-sub">{{ $mode === 'admin' ? 'Gunakan akun admin yang terdaftar' : 'Selamat datang kembali di Gurau Baturraden' }}</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" class="stack-sm">
            @csrf
            <input type="hidden" name="mode" value="{{ $mode }}">

            <div class="form-group">
                <label class="form-label">{{ $mode === 'admin' ? 'Email Admin' : 'Email atau Nomor HP' }}</label>
                <input type="text" name="login" value="{{ old('login') }}" required
                       placeholder="{{ $mode === 'admin' ? 'admin@guraubaturraden.id' : 'Email atau nomor HP' }}"
                       class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" required placeholder="Masukkan password" class="form-control">
            </div>

            <div class="row-between" style="font-size:12px;">
                <label class="row-gap" style="cursor:pointer;">
                    <input type="checkbox" name="remember" value="1">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('password.request') }}" style="color:var(--primary);font-weight:600;">Lupa Password?</a>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                {{ $mode === 'admin' ? 'Masuk sebagai Admin' : 'Masuk' }}
            </button>
        </form>

        @if ($mode === 'admin')
            <p class="text-muted" style="text-align:center;">Akses khusus pengelola Gurau Baturraden.</p>
        @else
            <p class="text-muted" style="text-align:center;">
                Belum punya akun?
                <a href="{{ route('register') }}" style="color:var(--primary);font-weight:700;">Daftar</a>
            </p>
        @endif
    </div>
</div>
@endsection
