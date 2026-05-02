@extends('admin.layout')

@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Total Produk</h5>
                <h2 class="text-primary">{{ $totalPerfume }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Total Harga</h5>
                <h2 class="text-success">Rp {{ number_format($totalPrice, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Rata-rata Harga</h5>
                <h2 class="text-info">Rp {{ number_format($averagePrice, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mt-4">
    <div class="card-header">
        <h5>Produk Terbaru</h5>
    </div>
    <div class="card-body">
        @if($recentPerfumes->count())
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPerfumes as $p)
                            <tr>
                                <td>{{ $p->nama }}</td>
                                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td>{{ $p->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Belum ada produk</p>
        @endif
    </div>
</div>
@endsection
