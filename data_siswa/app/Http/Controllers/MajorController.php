<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Major;

class MajorController extends Controller
{
    public function index()
    {
        $majors = Major::all();
        return view('majors.index', compact('majors'));
    }

    public function create()
    {
        return view('majors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|unique:majors,kode',
            'nama' => 'required'
        ]);

        Major::create($data);

        return redirect()->route('majors.index')
                         ->with('success', 'Jurusan berhasil ditambahkan');
    }

    public function destroy(Major $major)
    {
        $major->delete();
        return redirect()->back()->with('success', 'Jurusan dihapus');
    }
}
