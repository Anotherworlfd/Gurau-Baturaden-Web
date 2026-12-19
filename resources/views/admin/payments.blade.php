@extends('layouts.admin')

@section('title', 'Manajemen Pembayaran — Gurau Baturraden')

@section('content')
<div class="stack-md">
    <div>
        <h1 class="page-title">Manajemen Pembayaran &amp; Transaksi</h1>
        <p class="text-muted">Tinjau bukti QRIS &amp; transfer bank secara manual, cocokkan mutasi, dan setujui pesanan.</p>
    </div>

    <div class="grid-3">
        <div class="kpi-card">
            <p class="kpi-label">Total Pemasukan Terkonfirmasi</p>
            <p class="kpi-value">Rp{{ number_format($confirmedRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="kpi-card kpi-warn">
            <p class="kpi-label">Menunggu Verifikasi Manual</p>
            <p class="kpi-value" style="color:var(--warn-text);">{{ $pendingCount }} Transaksi</p>
            <p class="text-muted" style="font-size:12px;">Rp{{ number_format($pendingAmount, 0, ',', '.') }} perlu cek mutasi</p>
        </div>
        <div class="kpi-card">
            <p class="kpi-label">QRIS Perlu Verifikasi</p>
            <p class="kpi-value">{{ $qrisPending }} Transaksi</p>
        </div>
    </div>

    <div class="row-between">
        <div class="row-gap">
            @foreach ([
                'semua' => 'Semua Status',
                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                'perlu_perbaikan' => 'Perlu Perbaikan',
                'dikonfirmasi' => 'Disetujui',
                'dibatalkan' => 'Dibatalkan',
            ] as $key => $label)
                <a href="{{ route('admin.payments', ['status' => $key, 'method' => $method]) }}"
                   class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-outline' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="row-gap">
            @foreach (['semua' => 'Semua Metode', 'qris' => 'QRIS', 'bank_transfer' => 'Transfer Bank'] as $mKey => $mLabel)
                <a href="{{ route('admin.payments', ['status' => $status, 'method' => $mKey]) }}"
                   class="btn btn-sm {{ $method === $mKey ? 'btn-primary' : 'btn-outline' }}">
                    {{ $mLabel }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid-2">
        @forelse ($orders as $order)
            @php $first = $order->items->first(); @endphp
            <div class="card stack-sm">
                <div class="row-between">
                    <span class="text-muted" style="font-size:12px;">#{{ $order->order_code }} &bull; {{ $order->paymentMethodLabel() }}</span>
                    <span class="{{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span>
                </div>

                <div>
                    <p style="font-weight:700;font-size:15px;">{{ $order->customer_name }}</p>
                    <p class="text-muted">{{ $first?->product_name ?? 'Pesanan Wisata' }} &bull; {{ $order->visit_date->format('d M Y') }}</p>
                </div>

                <div class="row-between" style="border-top:1px solid var(--border);padding-top:10px;">
                    <div>
                        <p class="text-muted" style="font-size:11px;">Nominal Bukti</p>
                        <p class="text-price" style="font-size:16px;">Rp{{ number_format($order->paid_amount ?: $order->payableAmount(), 0, ',', '.') }}</p>
                    </div>
                    <a href="{{ route('admin.payments.verify', $order) }}" class="btn btn-primary btn-sm">Verifikasi Bukti</a>
                </div>
            </div>
        @empty
            <div class="empty-box" style="grid-column: 1 / -1;">
                Belum ada transaksi pembayaran pada filter ini.
            </div>
        @endforelse
    </div>

    <div>
        {{ $orders->links() }}
    </div>
</div>
@endsection
