@extends('layouts.app')

@section('title', 'Pesanan Saya — Gurau Baturraden')

@section('content')
<div class="container page-section stack-lg">
    <div class="stack-md">
        <h1 class="page-title">Pesanan</h1>

        <div class="filter-pills">
            @foreach ([
                'semua' => 'Semua',
                'belum_bayar' => 'Belum bayar',
                'diproses' => 'Diproses',
                'selesai' => 'Selesai',
            ] as $key => $label)
                <a href="{{ route('orders.index', ['status' => $key]) }}"
                   class="pill {{ $filter === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    @if ($orders->isEmpty())
        <div class="empty-box stack-sm">
            <h2 class="section-title">Belum ada pesanan pada kategori ini</h2>
            <p class="text-muted">Mulai pesan tiket masuk, paket outbound, camping, atau gazebo sekarang.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Jelajahi Beranda</a>
        </div>
    @else
        <div class="stack-md">
            @foreach ($orders as $order)
                @php
                    $firstItem = $order->items->first();
                    $thumb = $firstItem?->product?->image_path ?? 'images/gurau/hero-gurau.png';
                @endphp
                <article class="order-row-card">
                    <div class="row-between">
                        <span class="text-muted" style="font-size:12px;">
                            ORDER ID {{ $order->order_code }}
                            @if ($order->booking_code)
                                &bull; <strong style="color:var(--primary);">{{ $order->booking_code }}</strong>
                            @endif
                        </span>
                        <span class="{{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span>
                    </div>

                    <div class="order-row-body">
                        <div class="cart-item-top">
                            <img src="{{ asset($thumb) }}" alt="{{ $firstItem?->product_name ?? 'Produk Gurau' }}" class="cart-thumb">
                            <div>
                                <h2 style="font-size:17px;font-weight:600;">
                                    {{ $firstItem?->product_name ?? 'Paket Wisata Gurau' }}
                                    @if ($order->items->count() > 1)
                                        <span class="text-muted" style="font-size:13px;">(+{{ $order->items->count() - 1 }} item)</span>
                                    @endif
                                </h2>
                                <p class="text-muted" style="font-size:13px;margin-top:4px;">{{ $order->visit_date->format('d M Y') }} &bull; {{ $order->paymentMethodLabel() }}</p>
                            </div>
                        </div>

                        <div class="order-row-actions">
                            <p style="font-size:20px;font-weight:600;color:var(--primary);">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>

                            @if (in_array($order->status, [\App\Models\Order::STATUS_MENUNGGU_PEMBAYARAN, \App\Models\Order::STATUS_PERLU_PERBAIKAN], true))
                                <a href="{{ route('orders.pay', $order) }}" class="btn btn-primary" style="min-width:164px;height:44px;border-radius:10px;">
                                    {{ $order->status === \App\Models\Order::STATUS_PERLU_PERBAIKAN ? 'Unggah ulang' : 'Bayar sekarang' }}
                                </a>
                            @elseif ($order->booking_code)
                                <a href="{{ route('orders.ticket', $order) }}" class="btn btn-outline-green" style="min-width:164px;height:44px;border-radius:10px;">Lihat tiket</a>
                            @else
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-green" style="min-width:164px;height:44px;border-radius:10px;">Lihat detail</a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
