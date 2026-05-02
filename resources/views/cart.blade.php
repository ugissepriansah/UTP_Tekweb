@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-end">
    <div class="card shadow-sm vh-100 border-0" style="width: 420px; max-width: 100%;">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-start">
            <div>
                <h2 class="h5 mb-1">Keranjang Belanja</h2>
                <p class="mb-0 text-muted">Daftar parfum yang telah Anda tambahkan ke keranjang.</p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light ms-2">×</a>
        </div>
        <div class="card-body overflow-auto" style="max-height: calc(100vh - 140px);">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (empty($cart) || count($cart) === 0)
                <div class="alert alert-info">Keranjang Anda masih kosong.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Parfum</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cart as $item)
                                <tr>
                                    <td>{{ $item['nama'] }}</td>
                                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                    <td>{{ $item['quantity'] }}</td>
                                    <td>Rp {{ number_format($item['harga'] * $item['quantity'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        @if (!empty($cart) && count($cart) > 0)
            <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                <div>
                    <strong>Total:</strong>
                    <span class="text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="#" class="btn btn-success">Checkout</a>
            </div>
        @endif
    </div>
</div>
@endsection
