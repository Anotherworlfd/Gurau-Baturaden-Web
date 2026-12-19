@extends('layouts.app')

@section('title', 'Bukti Booking '.$order->booking_code.' — Gurau Baturraden')
@section('hide_bottom_nav', true)

@section('content')
<div class="container-narrow page-section stack-md" style="max-width:580px;">
    <div>
        <a href="{{ route('orders.index') }}" class="btn btn-outline btn-sm">&larr; Kembali ke Pesanan</a>
    </div>

    <div class="ticket-card">
        <div class="ticket-head">
            <p style="font-size:11px;text-transform:uppercase;letter-spacing:1px;">E-Tiket &amp; Bukti Booking Resmi</p>
            <h1 style="font-size:22px;font-weight:700;margin-top:4px;">Gurau Baturraden</h1>
            <p style="font-size:12px;opacity:0.9;">Natural experience destination</p>
        </div>

        <div class="card stack-md" style="border:0;border-radius:0;">
            <div class="ticket-code-box stack-sm">
                <p class="text-muted" style="font-size:11px;text-transform:uppercase;font-weight:700;">Kode Booking</p>
                <p class="ticket-code">{{ $order->booking_code }}</p>
                <p class="text-muted">Tunjukkan halaman e-tiket ini kepada petugas loket saat tiba di lokasi.</p>
            </div>

            <div class="grid-2">
                <div>
                    <p class="text-muted" style="font-size:12px;">Nama Pemesan</p>
                    <p style="font-weight:700;">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <p class="text-muted" style="font-size:12px;">Nomor WhatsApp</p>
                    <p style="font-weight:700;">{{ $order->customer_phone }}</p>
                </div>
                <div>
                    <p class="text-muted" style="font-size:12px;">Tanggal Kunjungan</p>
                    <p style="font-weight:700;">{{ $order->visit_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-muted" style="font-size:12px;">Order ID</p>
                    <p style="font-weight:700;">{{ $order->order_code }}</p>
                </div>
            </div>

            <div class="stack-sm" style="border-top:1px solid var(--border);padding-top:12px;">
                <p class="form-label">Rincian Item</p>
                @foreach ($order->items as $item)
                    <div class="row-between">
                        <span>{{ $item->product_name }} &times; {{ $item->quantity }}</span>
                        <strong>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
                <div class="row-between" style="border-top:1px solid var(--border);padding-top:10px;font-weight:700;color:var(--primary);">
                    <span>Total Dibayar ({{ $order->payment_scheme === 'dp_50' ? 'DP 50%' : 'Lunas' }})</span>
                    <span>Rp{{ number_format($order->paid_amount ?: $order->total_amount, 0, ',', '.') }}</span>
                </div>
                @if ($order->remainingAmount() > 0)
                    <div class="row-between" style="color:var(--warn-text);font-weight:600;font-size:13px;">
                        <span>Sisa Pelunasan di Loket</span>
                        <span>Rp{{ number_format($order->remainingAmount(), 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
