@extends('layouts.app')

@section('content')
<div class="mb-4">
    <div class="mb-3">
        <h1>Produk Kategori</h1>
        <p class="text-muted">Koleksi parfum dalam kategori ini.</p>
    </div>

    <div class="row">
        @forelse ($parfums as $parfum)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="position-relative">
                        @if ($parfum->gambar)
                            <img src="{{ asset('storage/' . $parfum->gambar) }}" class="card-img-top" alt="{{ $parfum->nama }}" style="height:220px; object-fit:cover;">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height:220px;">
                                <span class="fw-semibold">Tidak ada gambar</span>
                            </div>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $parfum->nama }}</h5>
                        <p class="text-muted mb-1">Rp {{ number_format($parfum->harga, 0, ',', '.') }}</p>
                        <p class="card-text text-muted" style="font-size:0.95rem;">{{ Str::limit($parfum->deskripsi, 100) }}</p>
                        <div class="mt-auto">
                            <button class="btn btn-primary btn-sm w-100">Lihat Detail</button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Belum ada produk parfum dalam kategori ini.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection