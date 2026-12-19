@extends('layouts.app')

@section('title', 'Paket Wisata — Gurau Baturraden')

@section('content')
<div class="container page-section stack-md">
    <div class="row-between">
        <div>
            <h1 class="page-title">Paket Wisata</h1>
            <p class="text-muted">Pilih aktivitas outbound, camping, atau acara komunitas Anda.</p>
        </div>

        <form action="{{ route('paket-wisata') }}" method="GET" class="search-box">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari paket wisata..." class="form-control">
        </form>
    </div>

    @if ($products->isEmpty())
        <div class="empty-box stack-sm">
            <p style="font-weight:700;">Paket wisata tidak ditemukan</p>
            <a href="{{ route('paket-wisata') }}" class="btn btn-outline btn-sm">Reset pencarian</a>
        </div>
    @else
        <div class="grid-3">
            @foreach ($products as $product)
                @php $isAvailable = (bool) $product->is_active; @endphp
                <article class="product-card catalog-card {{ $isAvailable ? '' : 'is-disabled' }}">
                    @if ($isAvailable)
                        <a href="{{ route('products.show', $product) }}" class="product-thumb">
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                        </a>
                    @else
                        <div class="product-thumb">
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                            <span class="badge badge-danger thumb-badge-left">Tidak Tersedia</span>
                        </div>
                    @endif

                    <div class="product-body">
                        <div class="stack-sm">
                            <h2 style="font-size:20px;font-weight:600;">{{ $product->name }}</h2>
                            <p style="font-size:18px;color:var(--primary);">{{ $product->formattedPrice() }} /{{ $product->unit_label }}</p>
                        </div>

                        @if ($isAvailable)
                            <a href="{{ route('products.show', $product) }}" class="btn btn-primary btn-block" style="height:52px;border-radius:12px;">Pilih</a>
                        @else
                            <button type="button" disabled class="btn btn-block" style="height:52px;border-radius:12px;">Tidak Tersedia</button>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
