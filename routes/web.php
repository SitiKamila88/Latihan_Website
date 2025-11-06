<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
// Halaman Beranda
Route::get('/', function () {
 return view('beranda');
})->name('beranda');
// Halaman Login
Route::get('/login', function () {
 return view('login');
})->name('login');
// Proses Login
Route::post('/login', function (Request $request) {
 $username = $request->input('username');
 $password = $request->input('password');
 if ($username === 'admin' && $password === '12345') {
 return redirect()->route('produk');
 } else {
 return back()->with('error', 'Username atau Password salah!');
 }
})->name('login.process');
// Halaman Produk Penjualan
Route::get('/produk', function () {
 $produk = [
        ['id' => 1, 'nama' => 'Amethys', 'harga' => 'Rp 70.000', 'foto' => 'images/amethys quartz.jpg', 'deskripsi' => 'Amethys Crystal High Quality'],
        ['id' => 2, 'nama' => 'Rose Quartz', 'harga' => 'Rp 55.000', 'foto' => 'images/rose quartz.jpg', 'deskripsi' => 'Rose Quartz High Quality.'],
        ['id' => 3, 'nama' => 'Emerald Quartz', 'harga' => 'Rp 120.000', 'foto' => 'images/emerald quartz.jpg', 'deskripsi' => 'Emerald High Quality'],

        // ✅ Produk tambahan
        ['id' => 4, 'nama' => 'Black Onyx', 'harga' => 'Rp 60.000', 'foto' => 'images/black onyx quartz.jpg', 'deskripsi' => 'Black Onyx High Quality'],
        ['id' => 5, 'nama' => 'Citrine', 'harga' => 'Rp 45.000', 'foto' => 'images/citrine quartz.jpg', 'deskripsi' => 'Citrine High Quality'],
        ['id' => 6, 'nama' => 'Clear Quartz', 'harga' => 'Rp 46.000', 'foto' => 'images/clear quartz.jpg', 'deskripsi' => 'Clear Quartz High Quality'],
        ['id' => 7, 'nama' => 'Green Jade', 'harga' => 'Rp 65.000', 'foto' => 'images/green jade quartz.jpg', 'deskripsi' => 'Green Jade High Quality'],
        ['id' => 8, 'nama' => 'Lapiz Lazuli', 'harga' => 'Rp 220.000', 'foto' => 'images/lapiz lazuli quartz.jpg', 'deskripsi' => 'Lapiz Lazuli High Quality'],
        ['id' => 9, 'nama' => 'Moon Quartz', 'harga' => 'Rp 78.000', 'foto' => 'images/moon quartz.jpg', 'deskripsi' => 'Moon Quartz High Quality'],
        ['id' => 10, 'nama' => 'Tiger Eye', 'harga' => 'Rp 57.000', 'foto' => 'images/tiger eye quartz.jpg', 'deskripsi' => 'Tiger Eye High Quality'],
    ];
 return view('produk', compact('produk'));
})->name('produk');
// Halaman Detail Pembelian
Route::get('/produk/{id}', function ($id) {
 $produk = [
        ['id' => 1, 'nama' => 'Amethys', 'harga' => 'Rp 70.000', 'foto' => 'images/amethys quartz.jpg', 'deskripsi' => 'Amethys Crystal High Quality'],
        ['id' => 2, 'nama' => 'Rose Quartz', 'harga' => 'Rp 55.000', 'foto' => 'images/rose quartz.jpg', 'deskripsi' => 'Rose Quartz High Quality.'],
        ['id' => 3, 'nama' => 'Emerald Quartz', 'harga' => 'Rp 120.000', 'foto' => 'images/emerald quartz.jpg', 'deskripsi' => 'Emerald High Quality'],

        // ✅ Produk tambahan
        ['id' => 4, 'nama' => 'Black Onyx', 'harga' => 'Rp 60.000', 'foto' => 'images/black onyx quartz.jpg', 'deskripsi' => 'Black Onyx High Quality'],
        ['id' => 5, 'nama' => 'Citrine', 'harga' => 'Rp 45.000', 'foto' => 'images/citrine quartz.jpg', 'deskripsi' => 'Citrine High Quality'],
        ['id' => 6, 'nama' => 'Clear Quartz', 'harga' => 'Rp 46.000', 'foto' => 'images/clear quartz.jpg', 'deskripsi' => 'Clear Quartz High Quality'],
        ['id' => 7, 'nama' => 'Green Jade', 'harga' => 'Rp 65.000', 'foto' => 'images/green jade quartz.jpg', 'deskripsi' => 'Green Jade High Quality'],
        ['id' => 8, 'nama' => 'Lapiz Lazuli', 'harga' => 'Rp 220.000', 'foto' => 'images/lapiz lazuli quartz.jpg', 'deskripsi' => 'Lapiz Lazuli High Quality'],
        ['id' => 9, 'nama' => 'Moon Quartz', 'harga' => 'Rp 78.000', 'foto' => 'images/moon quartz.jpg', 'deskripsi' => 'Moon Quartz High Quality'],
        ['id' => 10, 'nama' => 'Tiger Eye', 'harga' => 'Rp 57.000', 'foto' => 'images/tiger eye quartz.jpg', 'deskripsi' => 'Tiger Eye High Quality'],
    ];
$detail = collect($produk)->firstWhere('id', $id);

    if (!$detail) {
        abort(404, 'Produk tidak ditemukan');
    }

    
    return view('detail', compact('detail'));
})->name('produk.detail');


// Logout
Route::get('/logout', function () {
 return redirect()->route('beranda');
})->name('logout');