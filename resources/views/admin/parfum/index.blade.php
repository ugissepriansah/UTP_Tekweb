@extends('admin.layout')

@section('page-title', 'Kelola Parfum')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5>Daftar Produk Parfum</h5>
    <a href="{{ route('admin.parfum.create') }}" class="btn btn-primary">+ Tambah Produk</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @if ($parfums->count())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#</th>
                            <th width="15%">Gambar</th>
                            <th width="20%">Nama</th>
                            <th width="10%">Kategori</th>
                            <th width="15%">Harga</th>
                            <th width="20%">Deskripsi</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($parfums as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($p->gambar)
                                        <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}" style="width:50px; height:50px; object-fit:cover; border-radius:5px;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->category->name ?? '-' }}</td>
                                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td>{{ Str::limit($p->deskripsi, 50) }}</td>
                                <td>
                                    <a href="{{ route('admin.parfum.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.parfum.destroy', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">
                Belum ada produk parfum. <a href="{{ route('admin.parfum.create') }}" class="alert-link">Tambah sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
