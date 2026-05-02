@extends('layouts.app')

@section('title', 'Home - WangiStore')

@section('content')
<div class="rounded-4 shadow-sm p-5 mb-5 bg-white">
    <div class="row align-items-center gy-4">
        <div class="col-lg-6">
            <span class="badge bg-primary mb-3">Parfum Premium</span>
            <h1 class="display-5 fw-bold">WangiStore - Tempat Belanja Parfum Terbaik</h1>
            <p class="lead text-muted">Temukan aroma eksklusif untuk pria dan wanita dengan koleksi parfum premium kami. Pilih wangi yang sesuai dengan kepribadian Anda dan rasakan sensasi baru setiap hari.</p>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('shop') }}" class="btn btn-primary btn-lg">Lihat Koleksi</a>
                <a href="{{ route('kategori.show', 2) }}" class="btn btn-outline-secondary btn-lg">Kategori Pria</a>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="ratio ratio-4x3 rounded-4 overflow-hidden shadow-sm">
                <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=900&q=80" class="img-fluid" alt="Parfum Wangi" loading="lazy">
            </div>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="h4 mb-0">Produk Pilihan</h2>
        <p class="text-muted">Aroma terbaik kami untuk Anda.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <a href="{{ route('shop') }}" class="btn btn-outline-primary">Lihat Semua Produk</a>
    </div>
</div>

<div class="row g-4">
    @forelse ($parfums as $parfum)
        <div class="col-xl-4 col-lg-6">
            <div class="card h-100 shadow-sm border-0 card-transparent">
                @if ($parfum->gambar)
                    <img src="{{ asset('storage/' . $parfum->gambar) }}" class="card-img-top rounded-top" alt="{{ $parfum->nama }}" style="height:240px; object-fit:contain; object-position:center; border-bottom-left-radius: 0; border-bottom-right-radius: 0;">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded-top" style="height:240px;">
                        <span class="fw-semibold">Tidak ada gambar</span>
                    </div>
                @endif
                <div class="card-body d-flex flex-column align-items-center text-center justify-content-between" style="min-height: 240px;">
                    <div class="d-flex flex-column align-items-center justify-content-center flex-grow-1">
                        <h5 class="card-title">{{ $parfum->nama }}</h5>
                        <p class="text-muted mb-2">Rp {{ number_format($parfum->harga, 0, ',', '.') }}</p>
                        <p class="card-text text-muted mb-3" style="max-width: 14rem;">{{ Str::limit($parfum->deskripsi, 110) }}</p>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm w-75 mx-auto mt-2" data-bs-toggle="modal" data-bs-target="#cartModal" data-id="{{ $parfum->id }}" data-name="{{ $parfum->nama }}">Tambah ke Keranjang</button>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada produk parfum yang tersedia saat ini.</div>
        </div>
    @endforelse
</div>
@endsection