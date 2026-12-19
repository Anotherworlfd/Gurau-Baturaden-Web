@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran #'.$order->order_code.' — Admin Gurau')

@section('content')
@php
    $first = $order->items->first();
    $isApproved = in_array($order->status, [\App\Models\Order::STATUS_DIKONFIRMASI, \App\Models\Order::STATUS_SELESAI], true);
    $isCancelled = $order->status === \App\Models\Order::STATUS_DIBATALKAN;
@endphp

<div class="stack-md" style="max-width:920px;">
    <div class="row-between">
        <a href="{{ route('admin.payments') }}" class="btn btn-outline btn-sm">&larr; Kembali</a>
        <span class="{{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span>
    </div>

    <h1 class="page-title">Verifikasi pembayaran</h1>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="split-layout">
        <div class="stack-md">
            <div class="card stack-sm">
                <div>
                    <p style="font-size:16px;font-weight:700;">{{ $order->customer_name }}</p>
                    <p class="text-muted">
                        #{{ $order->order_code }} &bull; {{ $first?->product_name ?? 'Wisata' }} &bull; {{ $first?->quantity ?? 1 }} qty
                    </p>
                </div>

                <p style="font-weight:600;">
                    {{ $order->paymentMethodLabel() }} &bull; {{ $order->payment_scheme === 'dp_50' ? 'DP 50%' : 'Lunas 100%' }}
                </p>

                <div class="row-between" style="border-top:1px solid var(--border);padding-top:10px;">
                    <span class="text-muted">Nominal bukti</span>
                    <span class="text-price" style="font-size:20px;">
                        Rp{{ number_format($order->paid_amount ?: $order->payableAmount(), 0, ',', '.') }}
                    </span>
                </div>

                <p class="text-muted">
                    Total Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    &bull; Sisa Rp{{ number_format($order->remainingAmount(), 0, ',', '.') }}
                    &bull; Kunjungan {{ $order->visit_date->format('d M Y') }}
                </p>

                @if ($order->booking_code)
                    <div class="alert alert-success row-between" style="margin-bottom:0;">
                        <span>Kode Booking Aktif</span>
                        <strong>{{ $order->booking_code }}</strong>
                    </div>
                @endif
            </div>

            <div class="card stack-sm">
                <h2 class="section-title">Bukti pembayaran customer</h2>

                @if ($order->payment_proof_path)
                    <img src="{{ asset('storage/'.$order->payment_proof_path) }}"
                         alt="Bukti transfer {{ $order->order_code }}"
                         style="width:100%;max-height:340px;object-fit:contain;border:1px solid var(--border);border-radius:8px;background:var(--bg-soft);padding:8px;">
                    <a href="{{ asset('storage/'.$order->payment_proof_path) }}" target="_blank" class="btn btn-outline-green btn-block btn-sm">
                        Buka Bukti Ukuran Penuh
                    </a>
                @else
                    <div class="empty-box">
                        <p class="text-muted">Belum ada file bukti pembayaran diunggah.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="stack-md">
            <div class="alert alert-success" style="margin-bottom:0;">
                <strong>Periksa sebelum menyetujui:</strong>
                Cocokkan penerima, nominal, dan mutasi rekening sebelum menerbitkan kode booking.
            </div>

            @if ($isCancelled)
                <div class="card stack-sm" style="border-color:var(--danger-border);text-align:center;">
                    <p style="font-weight:700;color:var(--danger-text);">Pesanan Telah Dibatalkan</p>
                    @if ($order->rejection_note)
                        <p class="text-muted">Alasan: {{ $order->rejection_note }}</p>
                    @endif
                </div>
            @elseif ($isApproved)
                <div class="card stack-sm" style="text-align:center;">
                    <p style="font-weight:700;color:var(--success-text);">Pembayaran Telah Disetujui</p>
                    <p class="text-muted">
                        Diverifikasi oleh {{ $order->verifier?->name ?? 'Admin' }}
                        @if ($order->verified_at) pada {{ $order->verified_at->format('d M Y, H:i') }} WIB @endif
                    </p>
                    <form action="{{ route('admin.payments.cancel', $order) }}" method="POST"
                          onsubmit="return confirm('Yakin membatalkan pesanan yang sudah dikonfirmasi ini?')">
                        @csrf
                        <input type="hidden" name="cancellation_note" value="Pesanan dibatalkan oleh admin.">
                        <button type="submit" class="btn btn-danger btn-block btn-sm">Batalkan Pesanan Ini</button>
                    </form>
                </div>
            @else
                <form action="{{ route('admin.payments.approve', $order) }}" method="POST" class="card stack-sm">
                    @csrf
                    <label class="row-gap" style="cursor:pointer;align-items:flex-start;">
                        <input type="checkbox" name="confirmed_check" id="confirmedCheck" value="1" style="margin-top:3px;">
                        <span style="font-size:13px;">Saya sudah mencocokkan bukti dan riwayat transaksi penerima.</span>
                    </label>

                    <button type="submit" id="approveBtn" disabled class="btn btn-primary btn-block">
                        {{ $order->payment_scheme === 'dp_50' ? 'Setujui DP & Konfirmasi Pesanan' : 'Setujui Pembayaran & Terbitkan Kode Booking' }}
                    </button>
                </form>

                <form action="{{ route('admin.payments.reject', $order) }}" method="POST" class="card stack-sm">
                    @csrf
                    <p style="font-weight:700;color:var(--warn-text);">Minta Unggah Ulang Bukti</p>
                    <textarea name="rejection_note" rows="2" required
                              placeholder="Contoh: Nominal transfer tidak sesuai atau foto buram..."
                              class="form-control">{{ old('rejection_note') }}</textarea>
                    <button type="submit" class="btn btn-outline btn-block btn-sm">Minta Unggah Ulang</button>
                </form>

                <form action="{{ route('admin.payments.cancel', $order) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin membatalkan pesanan #{{ $order->order_code }}?')"
                      class="card stack-sm" style="border-color:var(--danger-border);">
                    @csrf
                    <p style="font-weight:700;color:var(--danger-text);">Batalkan Pesanan</p>
                    <textarea name="cancellation_note" rows="2"
                              placeholder="Alasan pembatalan (opsional, terlihat oleh customer)..."
                              class="form-control">{{ old('cancellation_note') }}</textarea>
                    <button type="submit" class="btn btn-danger btn-block btn-sm">Batalkan Pesanan</button>
                </form>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cb = document.getElementById('confirmedCheck');
    const btn = document.getElementById('approveBtn');
    if (cb && btn) {
        cb.addEventListener('change', () => { btn.disabled = !cb.checked; });
    }
});
</script>
@endpush
@endsection
