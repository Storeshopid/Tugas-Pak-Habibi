<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockRequest extends Model
{
    protected $fillable = [
    'request_code',
    'branch_id',
    'requested_by',
    'status',
    'note',
];

public function branch()
{
    return $this->belongsTo(Branch::class);
}

public function user()
{
    return $this->belongsTo(User::class, 'requested_by');
}

public function details()
{
    return $this->hasMany(StockRequestDetail::class);
}
}
