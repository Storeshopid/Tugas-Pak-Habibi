<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model {
    protected $fillable = ['transaksi_id', 'product_id', 'qty', 'harga_satuan', 'subtotal'];

    public function product() {
        return $this->belongsTo(Product::class);
    }
}