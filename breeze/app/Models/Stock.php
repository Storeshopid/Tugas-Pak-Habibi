<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = [
    'branch_id',
    'item_id',
    'qty',
];

public function branch()
{
    return $this->belongsTo(Branch::class);
}

public function item()
{
    return $this->belongsTo(Item::class);
}
}
