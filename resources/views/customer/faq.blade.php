@extends('layouts.app')

@section('title', 'FAQ & Tanya Jawab — Gurau Baturraden')

@section('content')
<div class="container-narrow page-section stack-md">
    <div class="row-between">
        <div>
            <h1 class="page-title">FAQ &amp; Tanya Jawab</h1>
            <p class="text-muted">Pertanyaan seputar tiket masuk, paket wisata, dan sewa gazebo Gurau Baturraden.</p>
        </div>

        <form action="{{ route('faq.index') }}" method="GET" class="search-box">
            <input type="hidden" name="kategori" value="{{ $category }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari pertanyaan..." class="form-control">
        </form>
    </div>

    <div class="filter-pills">
        @foreach ([
            'semua' => 'Semua',
            'umum' => 'Umum',
            'tiket' => 'Tiket Masuk',
            'paket' => 'Paket Wisata',
            'gazebo' => 'Sewa Gazebo',
        ] as $key => $label)
            <a href="{{ route('faq.index', ['kategori' => $key, 'q' => $search]) }}"
               class="pill {{ $category === $key ? 'active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @auth
        <form action="{{ route('faq.store') }}" method="POST" class="faq-card stack-sm">
            @csrf
            <h2 class="section-title">{{ auth()->user()->isAdmin() ? 'Tambah FAQ Baru (Admin)' : 'Ajukan Pertanyaan Baru' }}</h2>

            <div class="faq-edit-grid">
                <div>
                    <label class="form-label">Kategori</label>
                    <select name="category" required class="form-control">
                        <option value="umum">Umum</option>
                        <option value="tiket">Tiket Masuk</option>
                        <option value="paket">Paket Wisata</option>
                        <option value="gazebo">Sewa Gazebo</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Pertanyaan</label>
                    <input type="text" name="question" value="{{ old('question') }}" required
                           placeholder="Contoh: Apakah boleh membawa makanan dari luar?" class="form-control">
                </div>
            </div>

            @if (auth()->user()->isAdmin())
                <div>
                    <label class="form-label">Jawaban (Admin)</label>
                    <textarea name="answer" rows="2" placeholder="Tuliskan jawaban resmi Gurau Baturraden..." class="form-control">{{ old('answer') }}</textarea>
                </div>
            @endif

            <div>
                <button type="submit" class="btn btn-primary">{{ auth()->user()->isAdmin() ? 'Simpan FAQ' : 'Kirim Pertanyaan' }}</button>
            </div>
        </form>
    @else
        <div class="card text-muted">
            <a href="{{ route('login') }}" style="color:var(--primary);font-weight:700;">Masuk</a> untuk mengajukan pertanyaan baru.
        </div>
    @endauth

    @if ($faqs->isEmpty())
        <div class="empty-box stack-sm">
            <p style="font-weight:700;">Belum ada FAQ pada kategori ini</p>
            <p class="text-muted">Jadilah yang pertama mengajukan pertanyaan di atas.</p>
        </div>
    @else
        <div class="stack-sm">
            @foreach ($faqs as $faq)
                <article class="faq-card stack-sm">
                    <div class="row-between">
                        <div>
                            <span class="badge badge-soft">{{ $faq->categoryLabel() }}</span>
                            <h3 style="font-size:15px;font-weight:700;margin-top:4px;">{{ $faq->question }}</h3>
                        </div>
                        <span class="badge {{ $faq->answer ? 'badge-success' : 'badge-warning' }}">
                            {{ $faq->answer ? 'Terjawab' : 'Menunggu Jawaban' }}
                        </span>
                    </div>

                    <p>{{ $faq->answer ?: 'Pertanyaan ini sedang menunggu jawaban dari pengelola Gurau Baturraden.' }}</p>

                    @if (auth()->check() && (auth()->id() === $faq->user_id || auth()->user()->isAdmin()))
                        <div style="border-top:1px solid var(--border);padding-top:10px;">
                            <form action="{{ route('faq.update', $faq) }}" method="POST" class="stack-sm">
                                @csrf
                                @method('PATCH')
                                <div class="faq-edit-grid">
                                    <select name="category" class="form-control">
                                        <option value="umum" {{ $faq->category === 'umum' ? 'selected' : '' }}>Umum</option>
                                        <option value="tiket" {{ $faq->category === 'tiket' ? 'selected' : '' }}>Tiket Masuk</option>
                                        <option value="paket" {{ $faq->category === 'paket' ? 'selected' : '' }}>Paket Wisata</option>
                                        <option value="gazebo" {{ $faq->category === 'gazebo' ? 'selected' : '' }}>Sewa Gazebo</option>
                                    </select>
                                    <input type="text" name="question" value="{{ $faq->question }}" required class="form-control">
                                </div>

                                @if (auth()->user()->isAdmin())
                                    <textarea name="answer" rows="2" placeholder="Tulis / perbarui jawaban admin..." class="form-control">{{ $faq->answer }}</textarea>
                                @endif

                                <div class="row-gap" style="justify-content:flex-end;">
                                    <button type="submit" form="delete-faq-{{ $faq->id }}" onclick="return confirm('Hapus FAQ ini?')" class="btn btn-danger btn-sm">Hapus</button>
                                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                </div>
                            </form>

                            <form id="delete-faq-{{ $faq->id }}" action="{{ route('faq.destroy', $faq) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
