@extends('layouts.auth')

@section('title', 'Lupa Password — Gurau Baturraden')

@section('content')
<div class="auth-center">
    <div class="auth-box stack-md">
        <div class="auth-header">
            <x-gurau-logo />
        </div>

        @if ($sentEmail)
            <div class="stack-sm" style="text-align:center;">
                <h1 class="auth-title">Email Terkirim</h1>
                <p class="text-muted">
                    Tautan pengaturan ulang password telah dikirim ke <strong>{{ $sentEmail }}</strong>.
                </p>
                <a href="{{ route('login') }}" class="btn btn-primary btn-block">Kembali ke Halaman Masuk</a>
            </div>
        @else
            <div>
                <h1 class="auth-title" style="margin-top:0;">Lupa Password?</h1>
                <p class="auth-sub">Masukkan email yang terdaftar pada akun Gurau Baturraden Anda.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="stack-sm">
                @csrf
                <div class="form-group">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Kirim Tautan Reset</button>
            </form>

            <p style="text-align:center;font-size:13px;">
                <a href="{{ route('login') }}" style="color:var(--primary);font-weight:600;">Kembali ke Masuk</a>
            </p>
        @endif
    </div>
</div>
@endsection
