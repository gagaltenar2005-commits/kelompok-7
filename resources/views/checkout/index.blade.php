<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Checkout</h3>

    <a href="/keranjang" class="btn btn-secondary btn-sm mb-3">← Kembali ke Keranjang</a>

    <form method="POST" action="/checkout">
        @csrf

        <div class="mb-2">
            <label>Nama Pembeli</label>
            <input type="text" name="nama_pembeli" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>

        <div class="mb-2">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" required>
        </div>

        <button class="btn btn-success mt-3">
            Proses Checkout
        </button>
    </form>
</div>

</body>
</html>
