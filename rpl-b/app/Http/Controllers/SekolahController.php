<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SekolahController extends Controller
{
    public function school()
    {
        return view('sekolah.school');
    }
}
