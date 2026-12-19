@extends('layouts.app')

@section('title', 'Beranda — Gurau Baturraden')

@section('content')
<div class="container page-section stack-lg">
    <section class="hero-box">
        <img src="{{ asset('images/gurau/hero-gurau.png') }}" alt="Pemandangan Gurau Baturraden">
        <div class="hero-content">
            <h1 class="hero-title">Liburan seru bersama keluarga di Gurau Baturraden</h1>
        </div>
    </section>

    <section class="stack-md">
        <h2 class="section-title">Pilih Paket anda</h2>
        <div class="category-grid">
            <a href="{{ route('tiket-masuk') }}" class="category-tile">
                <span class="category-dot" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
                </span>
                <span>Tiket Masuk</span>
            </a>
            <a href="{{ route('paket-wisata') }}" class="category-tile">
                <span class="category-dot" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 10 4.5 15.5"/><path d="M12 12 6 6a7.5 7.5 0 0 1 12 0l-6 6Z"/><path d="M2 20h20"/></svg>
                </span>
                <span>Paket wisata</span>
            </a>
            <a href="{{ route('sewa-tempat') }}" class="category-tile">
                <span class="category-dot" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 8 6-3-6-3v10"/><path d="m8 11.99-5.5 3.14a1 1 0 0 0 0 1.74l8.5 4.86a2 2 0 0 0 2 0l8.5-4.86a1 1 0 0 0 0-1.74L16 12"/></svg>
                </span>
                <span>Sewa tempat</span>
            </a>
        </div>
    </section>

    <section class="stack-sm">
        <div class="row-between">
            <h2 class="section-title">Paket Populer</h2>
            <a href="{{ route('semua-paket') }}" style="color:var(--primary);font-weight:600;font-size:13px;">Lihat semua &rarr;</a>
        </div>

        <div class="grid-4">
            @foreach ($popularProducts as $product)
                @php $isAvailable = (bool) $product->is_active; @endphp
                <article class="product-card {{ $isAvailable ? '' : 'is-disabled' }}">
                    @if ($isAvailable)
                        <a href="{{ route('products.show', $product) }}" class="product-thumb">
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                            @if ($product->capacity)
                                <span class="badge badge-soft thumb-badge-right">{{ $product->capacity }}</span>
                            @endif
                        </a>
                    @else
                        <div class="product-thumb">
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                            <span class="badge badge-danger thumb-badge-left">Tidak Tersedia</span>
                        </div>
                    @endif

                    <div class="product-body">
                        <h3 style="font-size:15px;font-weight:700;">{{ $product->name }}</h3>
                        <p class="text-muted">
                            @if ($isAvailable)
                                mulai dari <span class="text-price">{{ $product->formattedPrice() }}</span>/{{ $product->unit_label }}
                            @else
                                <span style="color:var(--danger-text);font-weight:600;">Tidak Tersedia</span>
                            @endif
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="stack-md">
        <h2 class="section-title">Rating dan Review</h2>

        <div class="rating-summary">
            <div>
                <p style="font-size:52px;font-weight:600;color:var(--primary);line-height:1.1;">4.8</p>
                <p style="color:#f59e0b;font-size:15px;letter-spacing:2px;margin-top:6px;">★★★★★</p>
                <p class="text-muted" style="font-size:14px;margin-top:8px;">dari 1.250+ ulasan</p>
            </div>

            <div class="stack-sm">
                @foreach ([5 => 85, 4 => 10, 3 => 3, 2 => 1, 1 => 1] as $star => $percent)
                    <div class="row-gap" style="font-size:13px;color:var(--muted);">
                        <span style="width:14px;font-weight:600;">{{ $star }}</span>
                        <div class="bar-track"><div class="bar-fill" style="width: {{ $percent }}%"></div></div>
                        <span style="width:36px;text-align:right;font-weight:600;">{{ $percent }}%</span>
                    </div>
                @endforeach
            </div>

            <div class="stack-md" style="font-size:14px;">
                <div class="row-between"><span class="text-muted">Suasana</span><strong style="color:var(--primary);font-size:18px;font-weight:600;">4.9 / 5</strong></div>
                <div class="row-between"><span class="text-muted">Kebersihan</span><strong style="color:var(--primary);font-size:18px;font-weight:600;">4.8 / 5</strong></div>
                <div class="row-between"><span class="text-muted">Pelayanan</span><strong style="color:var(--primary);font-size:18px;font-weight:600;">4.9 / 5</strong></div>
            </div>
        </div>

        @if ($reviews->isNotEmpty())
            <div class="grid-3">
                @foreach ($reviews as $review)
                    <article class="card stack-sm">
                        <div class="row-between">
                            <strong>{{ $review->reviewer_name }}</strong>
                            <span class="badge badge-soft">★ {{ number_format($review->rating, 1) }}</span>
                        </div>
                        <p class="text-muted">{{ $review->comment }}</p>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
