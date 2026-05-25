<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction_item extends Model
{
     protected $table = 'transaction_items';

    protected $fillable = [
        'transaction_id',
        'product_id',
        'harga',
        'qty',
        'subtotal',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}
