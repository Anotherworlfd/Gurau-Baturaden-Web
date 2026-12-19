@extends('layouts.admin')

@section('title', 'Dashboard Admin — Gurau Baturraden')

@section('content')
<div class="stack-lg">
    <div class="row-between">
        <div>
            <h1 class="page-title">Dashboard Admin</h1>
            <p class="text-muted">Kelola pesanan, status ketersediaan gazebo, dan verifikasi pembayaran pengguna.</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Keluar</button>
        </form>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <p class="kpi-label">Total Pesanan</p>
            <p class="kpi-value">{{ $totalOrders }}</p>
            <p class="text-muted" style="font-size:12px;">Seluruh transaksi tercatat</p>
        </div>

        <div class="kpi-card kpi-warn">
            <p class="kpi-label">Perlu Verifikasi</p>
            <p class="kpi-value" style="color:var(--warn-text);">{{ $pendingVerificationCount }}</p>
            <p class="text-muted" style="font-size:12px;">Rp{{ number_format($pendingVerificationAmount, 0, ',', '.') }} menunggu cek</p>
        </div>

        <div class="kpi-card">
            <p class="kpi-label">Pemasukan Terverifikasi</p>
            <p class="kpi-value">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-muted" style="font-size:12px;">Tiket, Paket &amp; Sewa Gazebo</p>
        </div>

        <div class="kpi-card">
            <p class="kpi-label">QRIS Perlu Cek</p>
            <p class="kpi-value">{{ $qrisPendingCount }}</p>
            <p class="text-muted" style="font-size:12px;">Antrean bukti QRIS</p>
        </div>
    </div>

    <div class="card row-between" style="background:var(--primary-soft);">
        <div>
            <h2 style="font-size:15px;font-weight:700;color:var(--primary);">Bukti pembayaran perlu diperiksa</h2>
            <p class="text-muted">QRIS dan transfer bank diperiksa manual sebelum kode booking diterbitkan.</p>
        </div>
        <a href="{{ route('admin.payments', ['status' => 'menunggu_verifikasi']) }}" class="btn btn-primary btn-sm">
            Periksa Pembayaran
        </a>
    </div>

    <div class="card stack-md">
        <div>
            <h2 class="section-title">Ketersediaan Sewa Tempat (Gazebo)</h2>
            <p class="text-muted">Atur status ketersediaan gazebo yang tampil di halaman customer.</p>
        </div>

        <div class="gazebo-grid">
            @foreach ($gazebos as $gazebo)
                <div class="gazebo-tile">
                    <div class="row-between">
                        <div>
                            <p style="font-weight:700;">{{ $gazebo->name }}</p>
                            <p class="text-muted" style="font-size:12px;">{{ $gazebo->capacity ?? '-' }}</p>
                        </div>
                        <span class="badge {{ $gazebo->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $gazebo->is_active ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>
                    </div>

                    <form action="{{ route('admin.products.toggle-availability', $gazebo) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-block btn-sm {{ $gazebo->is_active ? 'btn-danger' : 'btn-primary' }}">
                            {{ $gazebo->is_active ? 'Set Tidak Tersedia' : 'Set Tersedia' }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <div class="stack-sm">
        <div class="row-between">
            <h2 class="section-title">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders') }}" style="color:var(--primary);font-weight:600;font-size:13px;">Lihat semua &rarr;</a>
        </div>

        @if ($recentOrders->isEmpty())
            <div class="empty-box stack-sm">
                <p style="font-weight:700;">Belum ada pesanan masuk</p>
                <p class="text-muted">Ketika customer memesan layanan, pesanan akan otomatis muncul di sini.</p>
            </div>
        @else
            <div class="grid-2">
                @foreach ($recentOrders as $order)
                    @php $firstItem = $order->items->first(); @endphp
                    <div class="card stack-sm">
                        <div class="row-between">
                            <span class="text-muted" style="font-size:12px;">#{{ $order->order_code }}</span>
                            <span class="{{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span>
                        </div>

                        <div>
                            <p style="font-weight:700;font-size:15px;">{{ $order->customer_name }}</p>
                            <p class="text-muted">
                                {{ $firstItem?->product_name ?? 'Wisata' }}
                                &bull; {{ $firstItem?->quantity ?? 1 }} qty
                                &bull; {{ $order->visit_date->format('d M Y') }}
                            </p>
                        </div>

                        <div class="row-between" style="border-top:1px solid var(--border);padding-top:10px;">
                            <span class="text-muted" style="font-size:12px;">
                                {{ $order->payment_scheme === 'dp_50' ? 'DP Rp'.number_format($order->payableAmount(), 0, ',', '.') : 'Lunas' }}
                                &bull; {{ $order->paymentMethodLabel() }}
                            </span>
                            <strong class="text-price">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                        </div>

                        <div class="row-gap">
                            <a href="{{ route('admin.payments.verify', $order) }}" class="btn btn-primary btn-sm" style="flex:1;">
                                {{ $order->status === \App\Models\Order::STATUS_DIKONFIRMASI ? 'Lihat Detail' : 'Verifikasi' }}
                            </a>
                            @if ($order->status !== \App\Models\Order::STATUS_DIBATALKAN)
                                <form action="{{ route('admin.payments.cancel', $order) }}" method="POST"
                                      onsubmit="return confirm('Batalkan pesanan #{{ $order->order_code }}?')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
