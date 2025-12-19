<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand">Dashboard Admin</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<<div class="container mt-4">

    {{-- TOMBOL TAMBAH PRODUK (KANAN) --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="/admin/produk/tambah" class="btn btn-success">
            + Tambah Produk
        </a>
    </div>

    <h4>Data Pesanan</h4>

    @if($pesanans->count() == 0)
        <div class="alert alert-warning">
            Belum ada pesanan.
        </div>
    @else
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanans as $p)
                    <tr>
                        <td>{{ $p->nama_pembeli }}</td>
                        <td>{{ $p->alamat }}</td>
                        <td>{{ $p->no_hp }}</td>
                        <td>Rp {{ number_format($p->total_harga,0,',','.') }}</td>
                        <td>{{ $p->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="container mt-4">
    <h4>Data Pesanan</h4>

    @if($pesanans->count() == 0)
        <div class="alert alert-warning">
            Belum ada pesanan.
        </div>
    @else
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanans as $p)
                    <tr>
                        <td>{{ $p->nama_pembeli }}</td>
                        <td>{{ $p->alamat }}</td>
                        <td>{{ $p->no_hp }}</td>
                        <td>Rp {{ number_format($p->total_harga,0,',','.') }}</td>
                        <td>{{ $p->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

</body>
</html>
