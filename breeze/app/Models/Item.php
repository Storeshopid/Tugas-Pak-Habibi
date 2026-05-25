<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
    'code',
    'name',
    'category_id',
    'unit_id',
    'minimum_stock',
    'description',
];

public function category()
{
    return $this->belongsTo(Category::class);
}

public function unit()
{
    return $this->belongsTo(Unit::class);
}

public function stocks()
{
    return $this->hasMany(Stock::class);
}
}
