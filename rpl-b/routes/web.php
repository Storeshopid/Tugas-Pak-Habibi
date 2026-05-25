<?php
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Barangcontroller;
use App\Http\Controllers\Pelanggancontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// post
Route::get('posts', [PostController::class, 'index'])->name('posts.index');
Route::get('posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('posts/store', [PostController::class, 'store'])->name('posts.store');

// sekolah
Route::get('sekolah', [SekolahController::class, 'school'])->name('sekolah.school');

// pelanggan
Route::get('pelanggan',[PelangganController::class,'index'])->name('pelanggan.index');
Route::get('pelanggan/create',[PelangganController::class,'create'])->name('pelanggan.create');
Route::post('pelanggan',[PelangganController::class,'store'])->name('pelanggan.store');

// barang
Route::get('barang',[BarangController::class,'index'])->name('barang.index');
Route::get('barang/create',[BarangController::class,'create'])->name('barang.create');
Route::post('barang/store',[BarangController::class,'store'])->name('barang.store');