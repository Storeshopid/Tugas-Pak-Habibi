<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Tabel utama untuk mencatat total belanja
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->integer('total_harga');
            $table->integer('uang_bayar');
            $table->integer('kembalian');
            $table->string('kasir')->default('Admin');
            $table->timestamps();
        });

        // Tabel detail untuk mencatat barang apa saja yang dibeli
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksis')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products'); // Terhubung ke tabel products Anda
            $table->integer('qty');
            $table->integer('harga_satuan');
            $table->integer('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('detail_transaksis');
        Schema::dropIfExists('transaksis');
    }
};