<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Major;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::with('major')->get();
        $majors = Major::all();
        return view('classrooms.index', compact('classrooms', 'majors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'tingkat' => 'required|integer',
            'major_id' => 'required|exists:majors,id'
        ]);

        Classroom::create($data);
        return redirect()->back()->with('success', 'Kelas berhasil ditambahkan');
    }

    public function destroy(Classroom $classroom)
    {
        $classroom->delete();
        return redirect()->back()->with('success', 'Kelas dihapus');
    }
}
