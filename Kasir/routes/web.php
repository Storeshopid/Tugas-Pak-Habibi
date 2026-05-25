<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransaksiController;

Route::resource('product', ProductController::class);
Route::get('/transaksi', function (){$products = \App\Models\Product::all();
return view('transaksi.index', compact('products'));})->name('transaksi.index');


// Jalur untuk halaman Kasir
Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
