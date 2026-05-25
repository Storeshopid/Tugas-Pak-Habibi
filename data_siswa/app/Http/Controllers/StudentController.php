<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Major;
use App\Models\Classroom;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['major', 'classroom'])->get();
        $majors = Major::all();
        $classrooms = Classroom::all();

        return view('students.index', compact('students', 'majors', 'classrooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis' => 'required|unique:students,nis',
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'major_id' => 'required|exists:majors,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'alamat' => 'required',
            'no_hp' => 'required',
            'status' => 'required|in:aktif,lulus,pindah,keluar'
        ]);

        Student::create($data);
        return redirect()->back()->with('success', 'Siswa berhasil ditambahkan');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->back()->with('success', 'Siswa dihapus');
    }
}
