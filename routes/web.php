<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Pesanan;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA (TOKO)
|--------------------------------------------------------------------------
*/
Route::get('/', function (Request $request) {

    $kategoris = Produk::select('kategori')->distinct()->pluck('kategori');

    $query = Produk::query();

    if ($request->filled('search')) {
        $query->where('nama_produk', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('kategori')) {
        $query->where('kategori', $request->kategori);
    }

    $produks = $query->get();

    return view('produk.index', compact('produks', 'kategoris'));
})->name('home');

/*
|--------------------------------------------------------------------------
| LOGIN & LOGOUT
|--------------------------------------------------------------------------
*/
Route::get('/login', fn () => view('auth.login'))->name('login');

Route::post('/login', function (Request $request) {

    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();

        return Auth::user()->role === 'admin'
            ? redirect('/admin/dashboard')
            : redirect('/');
    }

    return back()->with('error', 'Email atau password salah');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN (LOGIN ADMIN SAJA)
|--------------------------------------------------------------------------
*/
Route::middleware('admin')->group(function () {

    Route::get('/admin/dashboard', function () {
        $pesanans = Pesanan::latest()->get();
        return view('admin.dashboard', compact('pesanans'));
    });

    // FORM TAMBAH PRODUK
    Route::get('/admin/produk/tambah', function () {
        return view('admin.produk-tambah');
    });

    // SIMPAN PRODUK
    Route::post('/admin/produk/tambah', function (Request $request) {

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori,
            'harga'       => $request->harga,
            'diskon'      => $request->diskon ?? 0,
        ]);

        return redirect('/')->with('success', 'Produk berhasil ditambahkan');
    });
});

/*
|--------------------------------------------------------------------------
| TAMBAH KE KERANJANG (BEBAS, TANPA LOGIN)
|--------------------------------------------------------------------------
*/
Route::post('/keranjang/tambah/{id}', function ($id) {
    $produk = Produk::findOrFail($id);
    $keranjang = session()->get('keranjang', []);

    if (isset($keranjang[$id])) {
        $keranjang[$id]['qty']++;
    } else {
 $hargaAsli = $produk->harga;
$diskon = $produk->diskon ?? 0;

$hargaAkhir = $diskon > 0
    ? $hargaAsli - ($hargaAsli * $diskon / 100)
    : $hargaAsli;

$keranjang[$id] = [
    'nama'        => $produk->nama_produk,
    'harga_asli'  => $hargaAsli,
    'diskon'      => $diskon,
    'harga'       => $hargaAkhir,
    'qty'         => 1
];
    }

    session()->put('keranjang', $keranjang);

    return back()->with('success', 'Produk ditambahkan ke keranjang');
});

Route::post('/keranjang/hapus/{id}', function ($id) {

    $keranjang = session()->get('keranjang', []);

    if (isset($keranjang[$id])) {
        unset($keranjang[$id]);
        session()->put('keranjang', $keranjang);
    }

    return redirect('/keranjang')->with('success', 'Produk dihapus dari keranjang');
});

/*
|--------------------------------------------------------------------------
| USER / PEMBELI (LOGIN WAJIB)
|--------------------------------------------------------------------------
*/
Route::middleware('user')->group(function () {

    Route::get('/keranjang', function () {
        $keranjang = session()->get('keranjang', []);
        return view('keranjang.index', compact('keranjang'));
    });

    Route::get('/checkout', function () {
        $keranjang = session()->get('keranjang', []);
        return view('checkout.index', compact('keranjang'));
    });

    Route::post('/checkout', function (Request $request) {

        $keranjang = session()->get('keranjang', []);
        $total = 0;

        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        Pesanan::create([
            'nama_pembeli' => $request->nama_pembeli,
            'alamat'       => $request->alamat,
            'no_hp'        => $request->no_hp,
            'total_harga'  => $total,
        ]);

        session()->forget('keranjang');

        return redirect('/')->with('success', 'Pesanan berhasil dibuat');
    });
Route::post('/tes-keranjang/{id}', function ($id) {
    return 'ROUTE OK ID = ' . $id;
});

});
