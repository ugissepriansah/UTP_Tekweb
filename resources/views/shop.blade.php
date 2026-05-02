@extends('layouts.app')

@section('title', 'Shop - WangiStore')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Shop Parfum</h1>
        <p class="text-muted mb-0">{{ request('search') ? 'Hasil pencarian untuk "' . request('search') . '"' : 'Pilihan parfum terbaik kami untuk Anda.' }}</p>
    </div>
    <div class="text-muted small">
        {{ $parfums->count() }} produk ditemukan
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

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
                        <p class="card-text text-muted mb-3" style="max-width: 14rem;">{{ Str::limit($parfum->deskripsi, 100) }}</p>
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
