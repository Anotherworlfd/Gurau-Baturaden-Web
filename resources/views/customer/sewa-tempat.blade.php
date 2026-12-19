@extends('layouts.app')

@section('title', 'Sewa Tempat — Gurau Baturraden')

@section('content')
<div class="container page-section stack-md">
    <div class="row-between">
        <div>
            <h1 class="page-title">Sewa Tempat</h1>
            <p class="text-muted">Pilihan gazebo nyaman untuk keluarga kecil hingga acara akbar.</p>
        </div>

        <form action="{{ route('sewa-tempat') }}" method="GET" class="search-box">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari gazebo atau kapasitas..." class="form-control">
        </form>
    </div>

    @if ($products->isEmpty())
        <div class="empty-box stack-sm">
            <p style="font-weight:700;">Gazebo tidak ditemukan</p>
            <a href="{{ route('sewa-tempat') }}" class="btn btn-outline btn-sm">Tampilkan semua gazebo</a>
        </div>
    @else
        <div class="grid-2">
            @foreach ($products as $product)
                @php $isAvailable = (bool) $product->is_active; @endphp
                <article class="product-card {{ $isAvailable ? '' : 'is-disabled' }}">
                    @if ($isAvailable)
                        <a href="{{ route('products.show', $product) }}" class="product-thumb">
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                            <span class="badge badge-success thumb-badge-left">Tersedia</span>
                            @if ($product->capacity)
                                <span class="badge badge-muted thumb-badge-right">{{ $product->capacity }}</span>
                            @endif
                        </a>
                    @else
                        <div class="product-thumb">
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                            <span class="badge badge-danger thumb-badge-left">Tidak Tersedia</span>
                            @if ($product->capacity)
                                <span class="badge badge-muted thumb-badge-right">{{ $product->capacity }}</span>
                            @endif
                        </div>
                    @endif

                    <div class="product-body">
                        <div>
                            <div class="row-between">
                                <h2 style="font-size:16px;font-weight:700;">{{ $product->name }}</h2>
                                <span class="text-price" style="font-size:12px;">★ {{ number_format((float) $product->rating, 1) }}</span>
                            </div>
                            <p class="text-muted" style="margin-top:4px;">{{ $product->short_description }}</p>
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
