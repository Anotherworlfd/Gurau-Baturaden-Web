@extends('layouts.admin')

@section('title', 'Kelola Paket & Harga — Admin Gurau')

@section('content')
<div class="stack-md">
    <div class="row-between">
        <div>
            <h1 class="page-title">Kelola Tiket, Paket Wisata &amp; Sewa Tempat</h1>
            <p class="text-muted">Ubah harga, kapasitas, status aktif, atau tambah layanan wisata baru.</p>
        </div>

        <button type="button" onclick="document.getElementById('addProductPanel').classList.toggle('hidden')" class="btn btn-primary">
            + Tambah Paket / Layanan
        </button>
    </div>

    <div class="row-gap">
        @foreach ([
            'semua' => 'Semua Layanan',
            'tiket' => 'Tiket Masuk',
            'paket_wisata' => 'Paket Wisata',
            'sewa_tempat' => 'Sewa Tempat (Gazebo)',
        ] as $key => $label)
            <a href="{{ route('admin.products', ['category' => $key]) }}"
               class="btn btn-sm {{ $category === $key ? 'btn-primary' : 'btn-outline' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div id="addProductPanel" class="hidden card stack-sm">
        <h2 class="section-title">Tambah Layanan Baru</h2>
        <form action="{{ route('admin.products.store') }}" method="POST" class="grid-2">
            @csrf
            <div>
                <label class="form-label">Nama Layanan / Paket</label>
                <input type="text" name="name" required placeholder="Contoh: Paket Family Gathering" class="form-control">
            </div>
            <div>
                <label class="form-label">Kategori</label>
                <select name="category" required class="form-control">
                    <option value="tiket">Tiket Masuk</option>
                    <option value="paket_wisata">Paket Wisata</option>
                    <option value="sewa_tempat">Sewa Tempat (Gazebo)</option>
                </select>
            </div>
            <div>
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" required min="1000" placeholder="150000" class="form-control">
            </div>
            <div class="grid-2">
                <div>
                    <label class="form-label">Satuan</label>
                    <input type="text" name="unit_label" required value="pax" class="form-control">
                </div>
                <div>
                    <label class="form-label">Kapasitas (opsional)</label>
                    <input type="text" name="capacity" placeholder="40 Orang" class="form-control">
                </div>
            </div>
            <div style="grid-column: 1 / -1;">
                <label class="form-label">Deskripsi Lengkap</label>
                <textarea name="description" rows="2" required placeholder="Jelaskan fasilitas dan keunggulan paket..." class="form-control"></textarea>
            </div>
            <div style="grid-column: 1 / -1; text-align:right;">
                <button type="submit" class="btn btn-primary">Simpan Layanan</button>
            </div>
        </form>
    </div>

    <div class="grid-2">
        @foreach ($products as $product)
            <form action="{{ route('admin.products.update', $product) }}" method="POST" class="card stack-sm">
                @csrf
                @method('PATCH')

                <div class="row-gap">
                    <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" style="width:56px;height:56px;border-radius:8px;object-fit:cover;">
                    <div style="flex:1;min-width:0;">
                        <span class="badge badge-soft">{{ $product->categoryLabel() }}</span>
                        <input type="text" name="name" value="{{ $product->name }}" required class="form-control" style="margin-top:6px;font-weight:700;">
                    </div>
                </div>

                <div class="grid-2">
                    <div>
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ $product->price }}" required min="1000" class="form-control">
                    </div>
                    <div>
                        <label class="form-label">Kapasitas</label>
                        <input type="text" name="capacity" value="{{ $product->capacity }}" placeholder="-" class="form-control">
                    </div>
                </div>

                <div class="row-between" style="border-top:1px solid var(--border);padding-top:10px;">
                    <label class="row-gap" style="font-size:12px;cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}>
                        <span>Aktif tampil di web</span>
                    </label>

                    <div class="row-gap">
                        <button type="submit" form="delete-product-{{ $product->id }}"
                                onclick="return confirm('Hapus produk {{ $product->name }}?')"
                                class="btn btn-danger btn-sm">Hapus</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    </div>
                </div>
            </form>
            <form id="delete-product-{{ $product->id }}" action="{{ route('admin.products.destroy', $product) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>
</div>
@endsection
