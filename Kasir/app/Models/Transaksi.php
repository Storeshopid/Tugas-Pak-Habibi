<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model {
    protected $fillable = ['kode_transaksi', 'total_harga', 'uang_bayar', 'kembalian', 'kasir'];

    public function details() {
        return $this->hasMany(DetailTransaksi::class);
    }
}