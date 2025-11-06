<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// =================== HALAMAN BERANDA ===================
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

// =================== HALAMAN LOGIN ===================
Route::get('/login', function () {
    return view('login');
})->name('login');

// =================== PROSES LOGIN ===================
Route::post('/login', function (Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    if ($username === 'rachmad' && $password === 'toko kendaraan') {
        return redirect()->route('produk')->with('success', 'Login berhasil! Selamat datang, ' . $username);
    } else {
        return back()->with('error', '❌ Username atau Password salah!');
    }
})->name('login.process');

// =================== LOGOUT ===================
Route::get('/logout', function () {
    return redirect()->route('beranda')->with('success', 'Kamu telah logout.');
})->name('logout');

// =================== HALAMAN PRODUK ===================
Route::get('/produk', function () {
    $produk = [
        [
            'id' => 1,
            'nama' => 'Celana Dalam Mahasiswa',
            'harga' => 'Rp 2.500.000',
            'foto' => 'images/molen.jpg',
            'deskripsi' => 'Celana dalam super premium yang bisa tahan 3 hari tanpa dicuci — tetap wangi dan bergaya.'
        ],
        [
            'id' => 2,
            'nama' => 'Pakaian Dalam Mahasiswi',
            'harga' => 'Rp 2.200.000',
            'foto' => 'images/paver.jpg',
            'deskripsi' => 'Pakaian dalam lembut, tidak menembus, dan super nyaman untuk aktivitas kuliah seharian.'
        ],
        [
            'id' => 3,
            'nama' => 'Rucas Mahasiswa/i',
            'harga' => 'Rp 700.000',
            'foto' => 'images/traktor.jpg',
            'deskripsi' => 'Kaos casual elegan yang cocok untuk mahasiswa dan mahasiswi — simple tapi berkelas.'
        ],
        [
            'id' => 4,
            'nama' => 'Celana Jeans Rucas',
            'harga' => 'Rp 900.000',
            'foto' => 'images/ekskavator.jpg',
            'deskripsi' => 'Celana yang membuat kamu terpesona di kampus dan membuat wanita terpanah kalau dipakai pria.'
        ],
        [
            'id' => 5,
            'nama' => 'Topi Anti Stres Mahasiswa',
            'harga' => 'Rp 450.000',
            'foto' => 'images/truck.jpg',
            'deskripsi' => 'Topi anti stres dengan desain unik, cocok dipakai saat deadline tugas menyerang.'
        ],
    ];

    return view('produk', compact('produk'));
})->name('produk');

// =================== DETAIL PRODUK ===================
Route::get('/produk/{id}', function ($id) {
    $produk = [
        1 => ['nama' => 'Truck Molen', 'harga' => 'Rp 2.500.000', 'foto' => 'images/sempakk.jpeg', 'deskripsi' => 'Celana dalam super premium yang bisa tahan 3 hari tanpa dicuci — tetap wangi dan bergaya.'],
        2 => ['nama' => 'Truck Paver', 'harga' => 'Rp 2.200.000', 'foto' => 'images/bra.jpg', 'deskripsi' => 'Pakaian dalam lembut, tidak menembus, dan super nyaman untuk aktivitas kuliah seharian.'],
        3 => ['nama' => 'Traktor', 'harga' => 'Rp 700.000', 'foto' => 'images/rucas.jpg', 'deskripsi' => 'Kaos casual elegan yang cocok untuk mahasiswa dan mahasiswi — simple tapi berkelas.'],
        4 => ['nama' => 'Ekskavator', 'harga' => 'Rp 900.000', 'foto' => 'images/celana.jpg', 'deskripsi' => 'Celana yang membuat kamu terpesona di kampus dan membuat wanita terpanah kalau dipakai pria.'],
        5 => ['nama' => 'Truck Fuso', 'harga' => 'Rp 450.000', 'foto' => 'images/topi.jpg', 'deskripsi' => 'Topi anti stres dengan desain unik, cocok dipakai saat deadline tugas menyerang.'],
    ];

    if (!array_key_exists($id, $produk)) {
        abort(404, 'Produk tidak ditemukan');
    }

    $detail = $produk[$id];
    return view('detail', compact('detail', 'id'));
})->name('produk.detail');

// =================== HALAMAN TRANSAKSI ===================
Route::get('/produk/{id}/beli', function ($id) {
    $produk = [
        1 => ['nama' => 'Celana Dalam Mahasiswa', 'harga' => 2500000, 'foto' => 'images/sempakk.jpeg'],
        2 => ['nama' => 'Pakaian Dalam Mahasiswi', 'harga' => 2200000, 'foto' => 'images/bra.jpg'],
        3 => ['nama' => 'Rucas Mahasiswa/i', 'harga' => 700000, 'foto' => 'images/rucas.jpg'],
        4 => ['nama' => 'Celana Jeans Rucas', 'harga' => 900000, 'foto' => 'images/celana.jpg'],
        5 => ['nama' => 'Topi Anti Stres Mahasiswa', 'harga' => 450000, 'foto' => 'images/topi.jpg'],
    ];

    if (!array_key_exists($id, $produk)) {
        abort(404, 'Produk tidak ditemukan');
    }

    $item = $produk[$id];
    return view('transaksi', compact('item', 'id'));
})->name('produk.beli');

// =================== PROSES TRANSAKSI ===================
Route::post('/produk/{id}/transaksi', function (Request $request, $id) {
    $produk = [
        1 => ['nama' => 'Celana Dalam Mahasiswa', 'harga' => 2500000],
        2 => ['nama' => 'Pakaian Dalam Mahasiswi', 'harga' => 2200000],
        3 => ['nama' => 'Rucas Mahasiswa/i', 'harga' => 700000],
        4 => ['nama' => 'Celana Jeans Rucas', 'harga' => 900000],
        5 => ['nama' => 'Topi Anti Stres Mahasiswa', 'harga' => 450000],
    ];

    if (!array_key_exists($id, $produk)) {
        abort(404, 'Produk tidak ditemukan');
    }

    // Ambil data form transaksi
    $jumlah = (int) $request->input('jumlah', 1);
    $total = $produk[$id]['harga'] * $jumlah;

    $transaksi = [
        'nama_pembeli' => $request->input('nama_pembeli'),
        'alamat' => $request->input('alamat'),
        'metode' => $request->input('metode'),
        'produk' => $produk[$id]['nama'],
        'jumlah' => $jumlah,
        'total' => $total,
    ];

    return view('nota', compact('transaksi'));
})->name('produk.transaksi');

// =================== HALAMAN PEMBAYARAN ===================
Route::get('/pembayaran', function (Request $request) {
    return view('payment');
})->name('pembayaran');

// =================== PROSES PEMBAYARAN ===================
Route::post('/pembayaran/process', function (Request $request) {
    $nama = $request->input('nama_pembeli');
    $metode = $request->input('metode');
    $total = $request->input('total');

    // simulasi status pembayaran
    $status = 'berhasil'; // bisa diubah ke 'gagal' untuk simulasi

    return view('payment-status', compact('nama', 'metode', 'total', 'status'));
})->name('pembayaran.process');
