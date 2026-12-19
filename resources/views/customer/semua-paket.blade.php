@extends('layouts.app')

@section('title', 'Semua Paket & Layanan — Gurau Baturraden')

@section('content')
<div class="container page-section stack-md">
    <div class="row-between">
        <div>
            <h1 class="page-title">Semua Paket &amp; Layanan</h1>
            <p class="text-muted">Jelajahi seluruh tiket masuk, paket wisata, dan sewa tempat (gazebo) di Gurau Baturraden.</p>
        </div>

        <form action="{{ route('semua-paket') }}" method="GET" class="search-box">
            <input type="hidden" name="kategori" value="{{ $category }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari paket, gazebo, atau tiket..." class="form-control">
        </form>
    </div>

    <div class="filter-pills">
        @foreach ([
            'semua' => 'Semua Paket',
            'paket_wisata' => 'Paket Wisata',
            'sewa_tempat' => 'Sewa Tempat (Gazebo)',
            'tiket' => 'Tiket Masuk',
        ] as $key => $label)
            <a href="{{ route('semua-paket', ['kategori' => $key, 'q' => $search]) }}"
               class="pill {{ $category === $key ? 'active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($products->isEmpty())
        <div class="empty-box stack-sm">
            <p style="font-weight:700;">Paket atau tempat tidak ditemukan</p>
            <p class="text-muted">Coba kata kunci lain atau tampilkan semua kategori.</p>
            <a href="{{ route('semua-paket') }}" class="btn btn-outline btn-sm">Reset filter</a>
        </div>
    @else
        <div class="grid-3">
            @foreach ($products as $product)
                @php $isAvailable = (bool) $product->is_active; @endphp
                <article class="product-card {{ $isAvailable ? '' : 'is-disabled' }}">
                    @if ($isAvailable)
                        <a href="{{ route('products.show', $product) }}" class="product-thumb">
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                            <span class="badge badge-soft thumb-badge-left">{{ $product->categoryLabel() }}</span>
                            @if ($product->capacity)
                                <span class="badge badge-muted thumb-badge-right">{{ $product->capacity }}</span>
                            @endif
                        </a>
                    @else
                        <div class="product-thumb">
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                            <span class="badge badge-danger thumb-badge-left">Tidak Tersedia</span>
                        </div>
                    @endif

                    <div class="product-body">
                        <div>
                            <div class="row-between">
                                <h2 style="font-size:16px;font-weight:700;">{{ $product->name }}</h2>
                                <span class="text-price" style="font-size:12px;">★ {{ number_format((float) $product->rating, 1) }}</span>
                            </div>
                            @if ($product->short_description)
                                <p class="text-muted" style="margin-top:4px;">{{ $product->short_description }}</p>
                            @endif
                        </div>

                        <div class="product-footer">
                            <div>
                                <span class="text-price" style="font-size:16px;">{{ $product->formattedPrice() }}</span>
                                <span class="text-muted">/{{ $product->unit_label }}</span>
                            </div>

                            @if ($isAvailable)
                                <a href="{{ route('products.show', $product) }}" class="btn btn-primary btn-sm">Pilih</a>
                            @else
                                <button type="button" disabled class="btn btn-sm">Tidak Tersedia</button>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
