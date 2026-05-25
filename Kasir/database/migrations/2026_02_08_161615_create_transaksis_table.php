<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
    $table->id();
    $table->string('kode_transaksi')->unique();
    $table->integer('total_harga');
    $table->integer('uang_bayar');
    $table->integer('kembalian');
    $table->unsignedBigInteger('user_id'); // Siapa kasirnya
    $table->timestamps();
    });

    Schema::create('detail_transaksis', function (Blueprint $table) {
    $table->id();
    $table->foreignId('transaksi_id')->constrained()->onDelete('cascade');
    $table->foreignId('product_id')->constrained();
    $table->integer('qty');
    $table->integer('harga_satuan');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
