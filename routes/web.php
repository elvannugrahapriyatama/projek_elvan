<?php

use App\Http\controllers\produkcontroller;
use App\Http\controllers\kasircontroller;
use App\Http\controllers\pelanggancontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.dashboard');
});

route::get('/kasir',[KasirController::class, 'index'])->name('kasir.index');
route::get('/kasir/tambah',[KasirController::class, 'create'])->name('kasir.create');
route::post('/kasir/simpan',[KasirController::class, 'store'])->name('kasir.store');
route::get('/kasir/edit{id}',[KasirController::class, 'edit'])->name('kasir.edit');
route::post('/kasir/update{id}',[KasirController::class, 'update'])->name('kasir.update');
route::get('/kasir/hapus{id}',[KasirController::class, 'destroy'])->name('kasir.destroy');


route::get('/pelanggan',[PelangganController::class, 'index'])->name('pelanggan.index');
route::get('/pelanggan/tambah',[PelangganController::class, 'create'])->name('pelanggan.create');
route::post('/pelanggan/simpan',[PelangganController::class, 'store'])->name('pelanggan.store');
route::get('/pelanggan/edit{id}',[PelangganController::class, 'edit'])->name('pelanggan.edit');
route::post('/pelanggan/update{id}',[PelangganController::class, 'update'])->name('pelanggan.update');
route::get('/pelanggan/hapus{id}',[PelangganController::class, 'destroy'])->name('pelanggan.destroy');


route::get('/produk',[ProdukController::class, 'index'])->name('produk.index');
route::get('/produk/tambah',[ProdukController::class, 'create'])->name('produk.create');
route::post('/produk/simpan',[ProdukController::class, 'store'])->name('produk.store');
route::get('/produk/edit{id}',[ProdukController::class, 'edit'])->name('produk.edit');
route::post('/produk/update{id}',[ProdukController::class, 'update'])->name('produk.update');
route::get('/produk/hapus{id}',[ProdukController::class, 'destroy'])->name('produk.destroy');

