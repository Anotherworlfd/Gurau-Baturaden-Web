@extends('layouts.app')

@section('title', 'Pemesanan Paket — Gurau Baturraden')
@section('hide_bottom_nav', true)

@section('content')
@php
    $unitPrice = $mode === 'single' ? $product->price : 0;
    $cartSubtotal = $mode === 'cart' ? $cartItems->sum(fn ($i) => $i->subtotal()) : 0;
    $initialSubtotal = $mode === 'single' ? ($unitPrice * $quantity) : $cartSubtotal;
    $adminFee = 1000;
@endphp

<div class="container-narrow page-section stack-md">
    <div class="row-gap">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="btn btn-outline btn-sm">&larr; Kembali</a>
        <h1 class="page-title">Pemesanan Paket</h1>
    </div>

    <div class="stepper">
        <div class="step-item active">
            <span class="step-dot">1</span>
            <span>Pilih Paket</span>
        </div>
        <div class="step-line active"></div>
        <div class="step-item active">
            <span class="step-dot">2</span>
            <span>Detail &amp; Tanggal</span>
        </div>
        <div class="step-line"></div>
        <div class="step-item">
            <span class="step-dot">3</span>
            <span>Pembayaran</span>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST" id="checkoutForm" class="split-layout">
        @csrf
        <input type="hidden" name="mode" value="{{ $mode }}">
        @if ($mode === 'single')
            <input type="hidden" name="product_id" value="{{ $product->id }}">
        @endif

        <div class="stack-md">
            <section class="card stack-md">
                @if ($mode === 'single')
                    <div class="row-between">
                        <div>
                            <h2 class="section-title">{{ $product->name }}</h2>
                            <p class="text-price">{{ $product->formattedPrice() }} <span class="text-muted">/{{ $product->unit_label }}</span></p>
                        </div>
                        <div class="qty-control">
                            <button type="button" id="btnMinus" class="qty-btn">-</button>
                            <input type="number" name="quantity" id="qtyInput" value="{{ old('quantity', $quantity) }}" min="1" max="500"
                                   style="width:48px;text-align:center;border:0;font-weight:700;">
                            <button type="button" id="btnPlus" class="qty-btn">+</button>
                        </div>
                    </div>
                @else
                    <div class="stack-sm">
                        <h2 class="section-title">Detail Pesanan dari Keranjang ({{ $cartItems->count() }} Item)</h2>
                        @foreach ($cartItems as $item)
                            <div class="row-between" style="padding:8px 0;border-bottom:1px solid var(--border);">
                                <div>
                                    <p style="font-weight:600;">{{ $item->product->name }}</p>
                                    <p class="text-muted">{{ $item->quantity }} &times; {{ $item->product->formattedPrice() }}</p>
                                </div>
                                <p class="text-price">Rp{{ number_format($item->subtotal(), 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div>
                    <label for="visit_date" class="form-label">Tanggal Kunjungan</label>
                    <input type="date" id="visit_date" name="visit_date"
                           value="{{ old('visit_date', $visitDate) }}"
                           min="{{ now()->toDateString() }}" required class="form-control">
                </div>
            </section>

            <section class="card stack-sm">
                <h2 class="section-title">Data Pemesan</h2>
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name', $user->name) }}" required class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor WhatsApp / Telepon</label>
                    <input type="text" name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" required class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Contoh: jumlah anak atau permintaan khusus" class="form-control">{{ old('notes') }}</textarea>
                </div>
            </section>

            <section class="card stack-sm">
                <h2 class="section-title">Metode Pembayaran</h2>
                <div class="choice-grid">
                    <label class="choice-option">
                        <input type="radio" name="payment_method" value="qris" {{ old('payment_method', 'qris') === 'qris' ? 'checked' : '' }}>
                        <div class="choice-box">
                            <span class="badge badge-soft">QRIS</span>
                            <p style="font-weight:700;margin-top:6px;">Pembayaran QRIS</p>
                            <p class="text-muted">BCA, Mandiri, BRI, GoPay, OVO, Dana</p>
                        </div>
                    </label>

                    <label class="choice-option">
                        <input type="radio" name="payment_method" value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'checked' : '' }}>
                        <div class="choice-box">
                            <span class="badge badge-muted">Transfer</span>
                            <p style="font-weight:700;margin-top:6px;">Transfer Bank BCA</p>
                            <p class="text-muted">000 123 4567 a.n. Gurau Baturraden</p>
                        </div>
                    </label>
                </div>

                @if ($mode === 'cart' || ($product && $product->category !== \App\Models\Product::CATEGORY_TIKET))
                    <div style="border-top:1px solid var(--border);padding-top:10px;">
                        <p class="form-label">Skema Pembayaran</p>
                        <div class="choice-grid">
                            <label class="choice-option">
                                <input type="radio" name="payment_scheme" value="full" checked>
                                <div class="choice-box" style="font-weight:600;">Bayar Lunas (100%)</div>
                            </label>
                            <label class="choice-option">
                                <input type="radio" name="payment_scheme" value="dp_50">
                                <div class="choice-box" style="font-weight:600;">Uang Muka / DP (50%)</div>
                            </label>
                        </div>
                    </div>
                @else
                    <input type="hidden" name="payment_scheme" value="full">
                @endif
            </section>
        </div>

        <aside class="stack-sm">
            <div class="bill-box stack-sm">
                <h2 style="font-size:16px;font-weight:700;">Ringkasan Tagihan</h2>
                <div>
                    <div class="bill-row">
                        <span>Subtotal</span>
                        <span id="subtotalText">Rp{{ number_format($initialSubtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="bill-row">
                        <span>Biaya layanan</span>
                        <span>Rp{{ number_format($adminFee, 0, ',', '.') }}</span>
                    </div>
                    <div class="bill-total">
                        <span style="font-weight:600;">Total Tagihan</span>
                        <span id="totalText" style="font-size:22px;font-weight:800;">
                            Rp{{ number_format($initialSubtotal + $adminFee, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <button type="submit" class="btn btn-outline btn-block" style="margin-top:8px;">Lanjut ke Pembayaran</button>
            </div>

            <div class="card text-muted">
                Kode booking resmi (<strong>BK-...</strong>) diterbitkan setelah admin memverifikasi bukti pembayaran Anda.
            </div>
        </aside>
    </form>
</div>

@if ($mode === 'single')
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const unitPrice = {{ (int) $unitPrice }};
    const adminFee = {{ (int) $adminFee }};
    const qtyInput = document.getElementById('qtyInput');
    const btnMinus = document.getElementById('btnMinus');
    const btnPlus = document.getElementById('btnPlus');
    const subtotalText = document.getElementById('subtotalText');
    const totalText = document.getElementById('totalText');
    const formatRupiah = (n) => 'Rp' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    const sync = () => {
        let qty = Math.max(1, parseInt(qtyInput.value, 10) || 1);
        qtyInput.value = qty;
        const sub = qty * unitPrice;
        subtotalText.textContent = formatRupiah(sub);
        totalText.textContent = formatRupiah(sub + adminFee);
    };
    btnMinus.addEventListener('click', () => { qtyInput.value = Math.max(1, (parseInt(qtyInput.value, 10) || 1) - 1); sync(); });
    btnPlus.addEventListener('click', () => { qtyInput.value = (parseInt(qtyInput.value, 10) || 1) + 1; sync(); });
    qtyInput.addEventListener('input', sync);
});
</script>
@endpush
@endif
@endsection
