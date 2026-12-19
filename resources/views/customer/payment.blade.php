@extends('layouts.app')

@section('title', ($order->payment_method === 'bank_transfer' ? 'Pembayaran Transfer' : 'Pembayaran QRIS').' — Gurau Baturraden')
@section('hide_bottom_nav', true)

@section('content')
@php
    $isTransfer = $order->payment_method === \App\Models\Order::METHOD_BANK_TRANSFER;
    $payable = $order->payableAmount();
    $firstItemName = $order->items->first()?->product_name ?? 'Pesanan Wisata Gurau';
@endphp

<div class="container-narrow page-section stack-md">
    <div class="row-between">
        <div class="row-gap">
            <a href="{{ route('orders.index') }}" class="btn btn-outline btn-sm">&larr; Pesanan</a>
            <div>
                <h1 class="page-title">{{ $isTransfer ? 'Pembayaran Transfer Bank' : 'Pembayaran QRIS' }}</h1>
                <p class="text-muted">Selesaikan pembayaran lalu unggah bukti transaksi Anda.</p>
            </div>
        </div>

        <form action="{{ route('orders.switch-method', $order) }}" method="POST">
            @csrf
            @method('PATCH')
            <input type="hidden" name="payment_method" value="{{ $isTransfer ? 'qris' : 'bank_transfer' }}">
            <button type="submit" class="btn btn-outline-green btn-sm">
                Ganti ke {{ $isTransfer ? 'QRIS' : 'Transfer Bank' }}
            </button>
        </form>
    </div>

    @if ($order->status === \App\Models\Order::STATUS_PERLU_PERBAIKAN)
        <div class="alert alert-danger">
            <strong>Bukti Pembayaran Perlu Diperbaiki:</strong>
            {{ $order->rejection_note ?: 'Silakan unggah ulang bukti pembayaran yang jelas.' }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="split-layout">
        <div class="stack-md">
            <div class="card stack-sm">
                <div class="row-between">
                    <div>
                        <p class="text-muted" style="font-size:11px;font-weight:700;">ORDER ID</p>
                        <p class="text-price">{{ $order->order_code }}</p>
                    </div>
                    <div style="text-align:right;">
                        <p class="text-muted" style="font-size:11px;font-weight:700;">{{ $order->payment_scheme === 'dp_50' ? 'Nominal DP (50%)' : 'Total Tagihan' }}</p>
                        <p class="text-price" style="font-size:20px;">Rp {{ number_format($payable, 0, ',', '.') }}</p>
                    </div>
                </div>
                <p class="text-muted" style="border-top:1px solid var(--border);padding-top:8px;">
                    {{ $firstItemName }}
                    @if ($order->items->count() > 1) + {{ $order->items->count() - 1 }} item lainnya @endif
                    &bull; Kunjungan {{ $order->visit_date->translatedFormat('d M Y') }}
                </p>
            </div>

            @if ($isTransfer)
                <div class="card stack-sm">
                    <div class="row-between">
                        <strong>Bank BCA</strong>
                        <span class="badge badge-soft">a.n. Gurau Baturraden</span>
                    </div>
                    <div class="row-between" style="border-top:1px solid var(--border);padding-top:10px;">
                        <div>
                            <p class="text-muted">Nomor Rekening</p>
                            <p style="font-size:22px;font-weight:700;" id="rekeningNumber">000 123 4567</p>
                        </div>
                        <button type="button"
                                onclick="navigator.clipboard?.writeText('0001234567'); this.textContent='Tersalin!'; setTimeout(() => this.textContent='Salin', 1500);"
                                class="btn btn-outline btn-sm">Salin</button>
                    </div>
                    <div style="border-top:1px solid var(--border);padding-top:10px;">
                        <p class="text-muted">Nominal Transfer Tepat</p>
                        <p class="text-price" style="font-size:22px;">Rp{{ number_format($payable, 0, ',', '.') }}</p>
                    </div>
                </div>
            @else
                <div class="card stack-sm" style="text-align:center;">
                    <div class="row-between">
                        <span class="badge badge-soft">QRIS Resmi</span>
                        <span class="text-muted">NMID: ID1020039281901</span>
                    </div>
                    <p style="font-weight:700;font-size:16px;">Gurau Baturraden</p>
                    <img src="{{ asset('images/gurau/qris-gurau.png') }}" alt="QRIS Gurau Baturraden" class="qris-img">
                    <p class="text-muted">Pindai QR ini melalui mobile banking atau e-wallet Anda.</p>
                </div>
            @endif
        </div>

        <aside>
            <form action="{{ route('orders.upload-proof', $order) }}" method="POST" enctype="multipart/form-data" class="card stack-md">
                @csrf
                <div class="stack-sm">
                    <h2 class="section-title">{{ $isTransfer ? 'Upload Bukti Transfer' : 'Upload Bukti QRIS' }}</h2>
                    <p class="text-muted">Format JPG / PNG / WEBP &bull; Maks. 5 MB</p>

                    <div id="previewContainer" class="hidden">
                        <img id="proofPreview" src="" alt="Preview bukti" class="proof-img">
                    </div>

                    <input type="file" name="payment_proof" id="paymentProofInput"
                           accept="image/png,image/jpeg,image/webp" required class="form-control" style="padding:7px;">

                    <p id="fileNameInfo" class="text-muted" style="font-size:12px;">Pilih foto bukti pembayaran sebelum mengirim.</p>
                </div>

                <button type="submit" id="submitProofBtn" class="btn btn-primary btn-block">Kirim Bukti Pembayaran</button>
            </form>
        </aside>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('paymentProofInput');
    const previewContainer = document.getElementById('previewContainer');
    const previewImg = document.getElementById('proofPreview');
    const fileInfo = document.getElementById('fileNameInfo');
    input?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        fileInfo.textContent = `File dipilih: ${file.name} (${(file.size / 1024).toFixed(0)} KB)`;
        const reader = new FileReader();
        reader.onload = (ev) => {
            previewImg.src = ev.target.result;
            previewContainer.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });
});
</script>
@endpush
@endsection
