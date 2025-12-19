<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3 class="mb-3">Keranjang Belanja</h3>

    <a href="/" class="btn btn-secondary btn-sm mb-3">
        ← Kembali ke Toko
    </a>

    @if(count($keranjang) == 0)
        <div class="alert alert-warning">
            Keranjang masih kosong.
        </div>
    @else
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($keranjang as $id => $item)
                    @php
                        $subtotal = $item['harga'] * $item['qty'];
                        $total += $subtotal;
                    @endphp
                    <tr>
                        <td>{{ $item['nama'] }}</td>
                        <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                        <td>{{ $item['qty'] }}</td>
                        <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST"
      action="/keranjang/hapus/{{ $id }}"
      onsubmit="return confirm('Hapus produk ini?')">
    @csrf
    <button type="submit" class="btn btn-danger btn-sm">
        Hapus
    </button>
</form>
                            </a>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <th colspan="3">Total</th>
                    <th colspan="2">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </th>
                </tr>
            </tbody>
        </table>

        <!-- TOMBOL CHECKOUT -->
        <a href="/checkout" class="btn btn-success">
            Lanjut Checkout
        </a>
    @endif
</div>

</body>
</html>
