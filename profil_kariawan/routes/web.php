<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KaryawanController;

// Halaman Utama
Route::get('/', [KaryawanController::class, 'index'])->name('karyawan.index');

// Tambah Data (Beserta Foto)
Route::post('/tambah', [KaryawanController::class, 'store'])->name('karyawan.store');

// Update Data (Tanpa mengubah foto)
Route::put('/update/{id}', [KaryawanController::class, 'update'])->name('karyawan.update');

// Hapus Data
Route::delete('/hapus/{id}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');