<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| MAJORS (Jurusan)
|--------------------------------------------------------------------------
*/
Route::get('/majors', [MajorController::class, 'index'])->name('majors.index');
Route::get('/majors/create', [MajorController::class, 'create'])->name('majors.create');
Route::post('/majors', [MajorController::class, 'store'])->name('majors.store');
Route::delete('/majors/{major}', [MajorController::class, 'destroy'])->name('majors.destroy');

/*
|--------------------------------------------------------------------------
| CLASSROOMS (Kelas)
|--------------------------------------------------------------------------
*/
Route::get('/classrooms', [ClassroomController::class, 'index'])->name('classrooms.index');
Route::get('/classrooms/create', [ClassroomController::class, 'create'])->name('classrooms.create');
Route::post('/classrooms', [ClassroomController::class, 'store'])->name('classrooms.store');
Route::delete('/classrooms/{classroom}', [ClassroomController::class, 'destroy'])->name('classrooms.destroy');

/*
|--------------------------------------------------------------------------
| STUDENTS (Siswa)
|--------------------------------------------------------------------------
*/
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
