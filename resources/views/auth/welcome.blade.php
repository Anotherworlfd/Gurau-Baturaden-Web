@extends('layouts.auth')

@section('title', 'Selamat Datang — Gurau Baturraden')

@section('content')
<div class="welcome-screen">
    <div class="welcome-card stack-md">
        <div>
            <x-gurau-logo style="width:180px;height:72px;" />
            <p style="margin-top:8px;font-size:15px;">Natural experience destination</p>
        </div>

        <div class="stack-sm">
            <a href="{{ route('home') }}" class="btn btn-primary btn-block">Mulai</a>
            <p style="font-size:13px;">
                Sudah punya akun?
                <a href="{{ route('login') }}" style="text-decoration:underline;font-weight:700;">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection
