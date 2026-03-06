<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    public function index()
    {
        // Mengambil semua data mahasiswa dari database
        $matkul = Matkul::all();
        // Mengirim data ke view
        return view('matkul.index', compact('matkul'));
    }

    public function store(Request $request)
    {
        // Validasi data yang diterima dari form
        $validatedData = $request->validate([
            'kode_mk' => 'required|unique:matkuls,kode_mk|max:10',
            'nama_mk' => 'required|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'jurusan' => 'required|max:255',
            'ruangan' => 'nullable|max:255',
            'dosen' => 'nullable|max:255',
        ]);

        // Menyimpan data ke database
        Matkul::create($validatedData);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('matkul.index')->with('success', 'Mata kuliah berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $matkul = Matkul::findOrFail($id);

        $validatedData = $request->validate([
            'kode_mk' => 'required|max:10|unique:matkuls,kode_mk,' . $id,
            'nama_mk' => 'required|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'jurusan' => 'required|max:255',
            'ruangan' => 'nullable|max:255',
            'dosen' => 'nullable|max:255',
        ]);

        $matkul->update($validatedData);

        return redirect()->route('matkul.index')->with('success', 'Mata kuliah berhasil diupdate!');
    }
    public function destroy($id)
    {
        $matkul = Matkul::findOrFail($id);
        $matkul->delete();

        return redirect()->route('matkul.index')->with('success', 'Mata kuliah berhasil dihapus!');
    }
}
