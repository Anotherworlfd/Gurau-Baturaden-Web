@extends('layouts.app')

@section('title', 'Status Pesanan '.$order->order_code.' — Gurau Baturraden')
@section('hide_bottom_nav', true)

@section('content')
@php
    $isApproved = in_array($order->status, [\App\Models\Order::STATUS_DIKONFIRMASI, \App\Models\Order::STATUS_SELESAI], true);
    $isPendingVerify = $order->status === \App\Models\Order::STATUS_MENUNGGU_VERIFIKASI;
    $isRejected = $order->status === \App\Models\Order::STATUS_PERLU_PERBAIKAN;
    $isCancelled = $order->status === \App\Models\Order::STATUS_DIBATALKAN;
@endphp

<div class="container-narrow page-section">
    @if ($isApproved)
        <div class="card stack-md" style="text-align:center;padding:28px 20px;">
            <div>
                <span class="badge badge-success">Pembayaran Berhasil</span>
                <h1 class="page-title" style="color:var(--primary);margin-top:8px;">Pembayaran Disetujui!</h1>
            </div>

            <div class="ticket-code-box stack-sm">
                <p class="text-muted">Kode Booking</p>
                <p class="ticket-code">{{ $order->booking_code }}</p>
                <p class="text-muted">Tunjukkan kode ini di loket masuk saat tiba di lokasi.</p>
            </div>

            <div class="stack-sm" style="text-align:left;border-top:1px solid var(--border);padding-top:14px;">
                <div class="row-between"><span class="text-muted">Order ID</span><strong>{{ $order->order_code }}</strong></div>
                <div class="row-between"><span class="text-muted">Tanggal Kunjungan</span><strong>{{ $order->visit_date->format('d M Y') }}</strong></div>
                <div class="row-between"><span class="text-muted">Total Tagihan</span><strong class="text-price">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong></div>
            </div>

            <div class="grid-2">
                <a href="{{ route('orders.ticket', $order) }}" class="btn btn-outline-green">Lihat E-Tiket</a>
                <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
            </div>
        </div>
    @else
        <div class="card stack-md">
            <div class="row-between">
                <div>
                    <p class="text-muted" style="font-size:12px;">ORDER ID {{ $order->order_code }}</p>
                    <h1 class="page-title">
                        @if ($isCancelled)
                            Pesanan Dibatalkan
                        @elseif ($isPendingVerify)
                            Bukti Terkirim — Menunggu Verifikasi Admin
                        @elseif ($isRejected)
                            Bukti Pembayaran Perlu Diperbaiki
                        @else
                            Detail Pemesanan
                        @endif
                    </h1>
                </div>
                <span class="{{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span>
            </div>

            @if ($isCancelled)
                <div class="alert alert-danger">
                    <strong>Pesanan Dibatalkan oleh Admin:</strong>
                    {{ $order->rejection_note ?: 'Pesanan ini telah dibatalkan.' }}
                </div>
            @elseif ($isPendingVerify)
                <div class="alert alert-success">
                    Terima kasih! Bukti pembayaran Anda sedang diperiksa manual oleh admin Gurau Baturraden.
                </div>
            @elseif ($isRejected)
                <div class="alert alert-danger">
                    <strong>Catatan Admin:</strong> {{ $order->rejection_note }}
                </div>
            @endif

            <div style="border:1px solid var(--border);border-radius:8px;overflow:hidden;">
                @foreach ($order->items as $item)
                    <div class="row-between" style="padding:12px 14px;border-bottom:1px solid var(--border);">
                        <div>
                            <p style="font-weight:600;">{{ $item->product_name }}</p>
                            <p class="text-muted">{{ $item->quantity }} &times; Rp{{ number_format($item->unit_price, 0, ',', '.') }}</p>
                        </div>
                        <strong>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
                <div class="row-between" style="padding:12px 14px;background:var(--bg-soft);">
                    <strong>Total Tagihan</strong>
                    <strong class="text-price" style="font-size:17px;">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>

            @if ($order->payment_proof_path)
                <div class="stack-sm">
                    <p class="form-label">Bukti Pembayaran Terunggah</p>
                    <img src="{{ asset('storage/'.$order->payment_proof_path) }}" alt="Bukti pembayaran {{ $order->order_code }}" class="proof-img">
                </div>
            @endif

            <div class="row-gap">
                @if (! $isPendingVerify && ! $isCancelled)
                    <a href="{{ route('orders.pay', $order) }}" class="btn btn-primary" style="flex:1;">
                        {{ $isRejected ? 'Unggah Ulang Bukti Pembayaran' : 'Lanjutkan Pembayaran' }}
                    </a>
                @endif
                <a href="{{ route('orders.index') }}" class="btn btn-outline" style="flex:1;">Kembali ke Daftar Pesanan</a>
            </div>
        </div>
    @endif
</div>
@endsection
