<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WangiStore')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">WangiStore</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('shop')) active @endif" href="{{ route('shop') }}">Shop</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle @if(request()->routeIs('kategori.show')) active @endif" href="#" id="kategoriDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Kategori
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="kategoriDropdown">
                            <li><a class="dropdown-item" href="{{ route('kategori.show', 2) }}">Pria</a></li>
                            <li><a class="dropdown-item" href="{{ route('kategori.show', 3) }}">Wanita</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="d-flex me-3" role="search" method="GET" action="{{ route('shop') }}">
                    <input class="form-control" type="search" name="search" placeholder="Cari parfum..." aria-label="Search" value="{{ request('search') }}">
                </form>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#" role="button" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-controls="cartOffcanvas" aria-label="Keranjang">🛒</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header bg-dark text-white">
            <div>
                <h5 class="offcanvas-title" id="cartOffcanvasLabel">Keranjang</h5>
                <small class="text-light">Tutup dengan tombol × atau klik di luar.</small>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body p-0">
            @php
                $cart = session('cart', []);
                $total = collect($cart)->sum(function ($item) {
                    return $item['harga'] * $item['quantity'];
                });
            @endphp
            <div class="p-3">
                @if (empty($cart) || count($cart) === 0)
                    <div class="alert alert-info mb-0">Keranjang Anda masih kosong.</div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($cart as $item)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">{{ $item['nama'] }}</h6>
                                        <div class="small text-muted">Ukuran: {{ $item['size'] ?? '-' }} | Qty: {{ $item['quantity'] }}</div>
                                    </div>
                                    <div class="text-end">
                                        <span class="text-primary d-block">Rp {{ number_format($item['harga'] * $item['quantity'], 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            @if (!empty($cart) && count($cart) > 0)
                <div class="border-top p-3">
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total</strong>
                        <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                    <a href="#" class="btn btn-success w-100">Checkout</a>
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="cartModalForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title" id="cartModalLabel">Tambah ke Keranjang</h5>
                            <p class="small text-muted mb-0" id="cartModalProductName"></p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="mb-3">
                            <label class="form-label">Pilih ukuran</label>
                            <select name="size" class="form-select">
                                <option value="30ml">30 ml</option>
                                <option value="60ml" selected>60 ml</option>
                                <option value="100ml">100 ml</option>
                                <option value="150ml">150 ml</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah</label>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary" id="modalQuantityMinus">−</button>
                                <input type="number" name="quantity" id="modalQuantityInput" class="form-control text-center" value="1" min="1">
                                <button type="button" class="btn btn-outline-secondary" id="modalQuantityPlus">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Tambahkan ke Keranjang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <main class="py-5">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="py-4 text-center">
        <div class="container">
            <p class="mb-0">&copy; 2026 WangiStore - Toko Parfum Premium</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.dropdown-submenu').forEach(function(submenu) {
                submenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const submenuMenu = this.querySelector('.dropdown-menu');
                    submenuMenu.classList.toggle('show');
                });
            });

            const cartModal = document.getElementById('cartModal');
            const cartModalForm = document.getElementById('cartModalForm');
            const cartModalProductName = document.getElementById('cartModalProductName');
            const quantityInput = document.getElementById('modalQuantityInput');
            const quantityMinus = document.getElementById('modalQuantityMinus');
            const quantityPlus = document.getElementById('modalQuantityPlus');
            const baseUrl = '{{ url('') }}';

            if (cartModal) {
                cartModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const productId = button.getAttribute('data-id');
                    const productName = button.getAttribute('data-name');

                    cartModalProductName.textContent = productName;
                    cartModalForm.action = baseUrl + '/cart/add/' + productId;
                    quantityInput.value = 1;
                });
            }

            if (quantityMinus) {
                quantityMinus.addEventListener('click', function() {
                    let value = parseInt(quantityInput.value) || 1;
                    if (value > 1) {
                        quantityInput.value = value - 1;
                    }
                });
            }

            if (quantityPlus) {
                quantityPlus.addEventListener('click', function() {
                    let value = parseInt(quantityInput.value) || 1;
                    quantityInput.value = value + 1;
                });
            }
        });
    </script>
</body>
</html>
