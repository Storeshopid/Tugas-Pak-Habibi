<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    // Pastikan 'foto' ada di dalam array fillable ini
    protected $fillable = ['nama', 'jabatan', 'kerajinan', 'perilaku', 'catatan', 'foto'];
}