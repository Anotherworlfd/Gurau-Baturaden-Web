@extends('layouts.admin')

@section('title', 'Pemesanan Admin — Gurau Baturraden')

@section('content')
<div class="stack-md">
    <div class="row-between">
        <div>
            <h1 class="page-title">Daftar Pemesanan</h1>
            <p class="text-muted">Kelola seluruh pesanan tiket masuk, paket wisata, dan sewa gazebo.</p>
        </div>

        <form action="{{ route('admin.orders') }}" method="GET" class="row-gap">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari order / nama..." class="form-control" style="width:220px;">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>

    <div class="filter-pills">
        @foreach ([
            'semua' => 'Semua',
            'menunggu_verifikasi' => 'Perlu Verifikasi',
            'menunggu_pembayaran' => 'Belum Bayar',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'dikonfirmasi' => 'Dikonfirmasi',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ] as $key => $label)
            <a href="{{ route('admin.orders', ['status' => $key, 'q' => $search]) }}"
               class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-outline' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Pelanggan</th>
                    <th>Item &amp; Kunjungan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    @php $first = $order->items->first(); @endphp
                    <tr>
                        <td>
                            <strong>#{{ $order->order_code }}</strong>
                            @if ($order->booking_code)
                                <div class="text-price" style="font-size:12px;">{{ $order->booking_code }}</div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $order->customer_name }}</strong>
                            <div class="text-muted" style="font-size:12px;">{{ $order->customer_phone }}</div>
                        </td>
                        <td>
                            <div>{{ $first?->product_name ?? '-' }} ({{ $first?->quantity ?? 1 }})</div>
                            <div class="text-muted" style="font-size:12px;">{{ $order->visit_date->format('d M Y') }} &bull; {{ $order->paymentMethodLabel() }}</div>
                        </td>
                        <td class="text-price">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td><span class="{{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span></td>
                        <td>
                            <a href="{{ route('admin.payments.verify', $order) }}" class="btn btn-primary btn-sm">Periksa</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-muted" style="text-align:center;padding:24px;">Tidak ada pesanan ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $orders->links() }}
    </div>
</div>
@endsection
