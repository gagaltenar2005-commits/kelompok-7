<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Sederhana</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">Toko Sederhana</a>

        <div class="d-flex gap-2">
            <a href="/keranjang" class="btn btn-warning btn-sm">
                Keranjang ({{ count(session('keranjang', [])) }})
            </a>

            @auth
                <form method="POST" action="/logout">
                    @csrf
                    <button class="btn btn-danger btn-sm">Logout</button>
                </form>
            @else
                <a href="/user/login" class="btn btn-outline-light btn-sm">
                    Login
                </a>
            @endauth
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-3">Katalog Produk</h3>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- SEARCH --}}
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari produk..." value="{{ request('search') }}">
        </div>

        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">-- Semua Kategori --</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                        {{ $kat }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    {{-- PRODUK --}}
    @if($produks->isEmpty())
        <div class="alert alert-warning">Produk tidak ditemukan</div>
    @else
        <div class="row">
            @foreach($produks as $produk)
                <div class="col-md-4">
                    <div class="card mb-4 shadow-sm">
                        <div class="card-body">
                            <h5>{{ $produk->nama_produk }}</h5>
                            <p>Kategori: {{ $produk->kategori }}</p>
   @php
    $hargaAsli = $produk->harga;
    $diskon = $produk->diskon;
    $hargaDiskon = $diskon > 0
        ? $hargaAsli - ($hargaAsli * $diskon / 100)
        : $hargaAsli;
@endphp

@if($diskon > 0)
    <p class="text-danger text-decoration-line-through mb-1">
        Rp {{ number_format($hargaAsli,0,',','.') }}
    </p>

    <p class="fw-bold text-success mb-1">
        Rp {{ number_format($hargaDiskon,0,',','.') }}
        <span class="badge bg-danger ms-1">{{ $diskon }}%</span>
    </p>
@else
    <p class="fw-bold">
        Rp {{ number_format($hargaAsli,0,',','.') }}
    </p>
@endif
                            @if(Auth::check() && Auth::user()->role === 'user')
    <form method="POST" action="/keranjang/tambah/{{ $produk->id }}">
        @csrf
        <button class="btn btn-primary btn-sm">
            + Keranjang
        </button>
    </form>
@elseif(!Auth::check())
    <a href="/login" class="btn btn-primary btn-sm">
        + Keranjang
    </a>
@else
    <button class="btn btn-secondary btn-sm" disabled>
        Admin tidak bisa beli
    </button>
@endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<footer class="text-center py-3 bg-light">
    © {{ date('Y') }} Toko Sederhana
</footer>

</body>
</html>
