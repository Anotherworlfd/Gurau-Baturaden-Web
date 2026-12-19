@extends('layouts.app')

@section('title', $product->name.' — Gurau Baturraden')
@section('hide_bottom_nav', true)

@section('content')
<div class="container page-section stack-md">
    <div class="row-gap text-muted">
        <a href="{{ route('home') }}">Beranda</a>
        <span>/</span>
        <span>{{ $product->categoryLabel() }}</span>
        <span>/</span>
        <strong style="color:var(--text);">{{ $product->name }}</strong>
    </div>

    <div class="detail-grid">
        <div class="detail-image">
            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
        </div>

        <div class="stack-lg">
            <div class="stack-sm">
                <h1 class="page-title">{{ $product->name }}</h1>
                <p style="font-size:24px;font-weight:600;color:var(--primary);">
                    {{ $product->formattedPrice() }} /{{ $product->unit_label }}
                </p>
                @if ($product->capacity)
                    <span class="badge badge-muted">Kapasitas {{ $product->capacity }}</span>
                @endif
            </div>

            @if (! empty($product->includes))
                <div class="stack-sm">
                    <h2 style="font-size:15px;font-weight:600;">Include</h2>
                    <div class="include-list">
                        @foreach ($product->includes as $inc)
                            <div class="include-chip">&#10003; {{ $inc['label'] ?? '' }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="stack-sm">
                <h2 style="font-size:18px;font-weight:600;">Detail</h2>
                <p style="font-size:16px;color:var(--text);">{{ $product->description }}</p>
            </div>

            <div class="stack-sm">
                <a href="{{ auth()->check() ? route('orders.create', $product) : route('login') }}"
                   class="btn btn-primary btn-block" style="height:52px;border-radius:12px;">
                    Pesan Sekarang
                </a>

                @auth
                    <form action="{{ route('cart.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="btn btn-outline btn-block" style="height:52px;border-radius:12px;color:var(--primary);">
                            Tambah ke keranjang
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
