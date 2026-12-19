@extends('layouts.app')

@section('title', 'Keranjang — Gurau Baturraden')

@section('content')
<div class="container page-section stack-md">
    <div>
        <h1 class="page-title">Keranjang</h1>
        <p class="text-muted">Pilihan wisata yang ingin Anda pesan.</p>
    </div>

    @if ($items->isEmpty())
        <div class="empty-box stack-sm">
            <h2 class="section-title">Keranjang masih kosong</h2>
            <p class="text-muted">Tambahkan tiket masuk, paket wisata, atau sewa gazebo terlebih dahulu.</p>
            <div class="row-gap" style="justify-content:center;padding-top:6px;">
                <a href="{{ route('paket-wisata') }}" class="btn btn-primary">Lihat Paket Wisata</a>
                <a href="{{ route('sewa-tempat') }}" class="btn btn-outline">Sewa Tempat</a>
            </div>
        </div>
    @else
        <div class="cart-layout">
            <div class="stack-sm">
                <div class="cart-toolbar">
                    <form action="{{ route('cart.toggle-all') }}" method="POST" class="row-gap">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="select_all" value="{{ $allSelected ? '0' : '1' }}">
                        <button type="submit" class="check-btn {{ $allSelected ? 'checked' : '' }}">
                            {!! $allSelected ? '&#10003;' : '' !!}
                        </button>
                        <button type="submit" style="background:none;border:0;font-weight:600;cursor:pointer;">Pilih semua</button>
                    </form>
                    <span class="text-muted">{{ $items->count() }} item produk</span>
                </div>

                @foreach ($items as $item)
                    @if ($item->product)
                        <div class="cart-item">
                            <div class="cart-item-top">
                                <form action="{{ route('cart.update', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="toggle_select" value="1">
                                    <button type="submit" aria-label="Pilih {{ $item->product->name }}" class="check-btn {{ $item->is_selected ? 'checked' : '' }}">
                                        {!! $item->is_selected ? '&#10003;' : '' !!}
                                    </button>
                                </form>

                                <img src="{{ asset($item->product->image_path) }}" alt="{{ $item->product->name }}" class="cart-thumb">

                                <div style="flex:1;min-width:0;">
                                    <a href="{{ route('products.show', $item->product) }}" style="font-weight:700;">{{ $item->product->name }}</a>
                                    <p class="text-muted">{{ $item->product->formattedPrice() }} / {{ $item->product->unit_label }}</p>
                                </div>

                                <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>

                            <div class="cart-item-bottom">
                                <div>
                                    <p class="text-muted" style="font-size:12px;">{{ $item->quantity }} {{ $item->product->unit_label }} &times; {{ $item->product->formattedPrice() }}</p>
                                    <p style="font-weight:700;">Rp{{ number_format($item->subtotal(), 0, ',', '.') }}</p>
                                </div>

                                <div class="qty-control">
                                    <form action="{{ route('cart.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="decrement">
                                        <button type="submit" {{ $item->quantity <= 1 ? 'disabled' : '' }} class="qty-btn">-</button>
                                    </form>
                                    <span style="min-width:22px;text-align:center;font-weight:700;">{{ $item->quantity }}</span>
                                    <form action="{{ route('cart.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="increment">
                                        <button type="submit" class="qty-btn">+</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <aside class="card stack-md">
                <h2 class="section-title">Ringkasan Pemesanan</h2>
                <div class="row-between" style="border-top:1px solid var(--border);padding-top:12px;">
                    <div>
                        <p style="font-weight:600;">Subtotal</p>
                        <p class="text-muted">{{ $selectedCount }} item produk dipilih</p>
                    </div>
                    <p class="text-price" style="font-size:20px;">Rp {{ number_format($selectedSubtotal, 0, ',', '.') }}</p>
                </div>

                @if ($selectedCount > 0)
                    <a href="{{ route('cart.checkout') }}" class="btn btn-primary btn-block">Lanjut Pemesanan</a>
                @else
                    <button type="button" disabled class="btn btn-block">Pilih produk terlebih dahulu</button>
                @endif
            </aside>
        </div>
    @endif
</div>
@endsection
