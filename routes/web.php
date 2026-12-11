<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\KeranjangController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

// HALAMAN UTAMA

Route::get('/', function () {
    return view('welcome');
});


// PENGALIHAN SETELAH LOGIN
Route::get('/dashboard', function () {

    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');

})->middleware('auth')->name('dashboard');


// HALAMAN KHUSUS ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/', function () {

            $totalProduk = Product::count();

            $produkTersedia = Product::where('stok', '>', 0)->count();

            $produkHabis = Product::where('stok', 0)->count();

            return view('sb-admin.dashboard', compact(
                'totalProduk',
                'produkTersedia',
                'produkHabis'
            ));

        })->name('dashboard');

        // CRUD Produk
        Route::resource('/produk', ProductController::class);

        // Data Transaksi
        Route::get('/penjualan', [PenjualanController::class, 'index'])
            ->name('penjualan.index');
        Route::get('/laporan-penjualan', [PenjualanController::class, 'laporan'])
            ->name('penjualan.laporan');

    });


// HALAMAN KHUSUS USER / PEMBELI
Route::middleware(['auth', 'role:user'])->group(function () {

    // Beranda User
    Route::get('/beranda', function () {

        $products = Product::latest()->get();

        return view('user.beranda', compact('products'));

    })->name('user.beranda');


    // Menampilkan Keranjang
    Route::get('/keranjang', [KeranjangController::class, 'index'])
        ->name('keranjang.index');


    // Menambahkan Produk ke Keranjang
    Route::post('/keranjang/tambah/{id}', [KeranjangController::class, 'tambah'])
        ->name('keranjang.tambah');


    // Menambah Jumlah Produk di Keranjang
    Route::post('/keranjang/tambah-jumlah/{id}', [KeranjangController::class, 'tambahJumlah'])
        ->name('keranjang.tambahJumlah');


    // Mengurangi Jumlah Produk di Keranjang
    Route::post('/keranjang/kurangi-jumlah/{id}', [KeranjangController::class, 'kurangiJumlah'])
        ->name('keranjang.kurangiJumlah');


    // Menghapus Seluruh Produk dari Keranjang
    Route::delete('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus'])
        ->name('keranjang.hapus');


    // Checkout Pesanan
    Route::post('/checkout', [KeranjangController::class, 'checkout'])
        ->name('keranjang.checkout');

});


// PENGATURAN PROFIL
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// AUTENTIKASI
require __DIR__.'/auth.php';