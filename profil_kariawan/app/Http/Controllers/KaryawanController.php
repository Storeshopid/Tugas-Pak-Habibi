<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KaryawanController extends Controller
{
    public function index() {
        $karyawan = Karyawan::all();
        return view('index', compact('karyawan'));
    }

    public function store(Request $request) {
        $imageData = $request->foto_data;

        if ($imageData) {
            // Proses konversi gambar dari kamera
            $image = str_replace('data:image/png;base64,', '', $imageData);
            $image = str_replace(' ', '+', $image);
            $imageName = time() . '.png';

            // Simpan ke folder storage/app/public
            Storage::disk('public')->put($imageName, base64_decode($image));

            Karyawan::create([
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'kerajinan' => $request->kerajinan,
                'perilaku' => $request->perilaku ?? '-', // Biar tidak error null
                'catatan' => $request->catatan ?? '-',   // Biar tidak error null
                'foto' => $imageName,
            ]);
        }
        return redirect()->route('karyawan.index');
    }

    public function destroy($id) {
        $data = Karyawan::findOrFail($id);
        if($data->foto) Storage::disk('public')->delete($data->foto);
        $data->delete();
        return redirect()->back();
    }
    public function update(Request $request, $id)
{
    $karyawan = \App\Models\Karyawan::findOrFail($id);
    
    $karyawan->update([
        'nama' => $request->nama,
        'jabatan' => $request->jabatan,
        'kerajinan' => $request->kerajinan,
        'perilaku' => $request->perilaku,
        'catatan' => $request->catatan,
    ]);

    return redirect()->back()->with('success', 'Data berhasil diupdate!');
}
}